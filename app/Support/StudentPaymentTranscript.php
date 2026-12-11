<?php

namespace App\Support;

use App\Models\SchoolInformation;
use App\Models\Student;
use App\Models\StudentTransaction;
use App\Models\CourseTermBranchFee;
use App\Models\Term;
use App\Support\OptionalFeeBilling;

class StudentPaymentTranscript
{
    public const STUDENT_CARD_FEE = 2000;

    /**
     * Group fee payments by type and term for detailed breakdown
     */
    public static function feeRowsWithTerms(Student $student): array
    {
        $student->loadMissing(['course', 'branch', 'academicYear', 'studentCard']);
        $course = $student->course;

        // Use the active/first term for the student's academic year
        $term = null;
        if ($course && $student->academic_year_id) {
            $term = $course->getActiveTermForAcademicYear($student->academic_year_id);
            if (!$term) {
                $term = Term::where('academic_year_id', $student->academic_year_id)
                            ->orderBy('start_date', 'asc')
                            ->first();
            }
        }

        $termFees = null;
        if ($course) {
            $termFees = $course->getFeeSnapshotForBranchAndAcademicYear(
                $student->branch_id,
                $student->academic_year_id,
                $term?->id
            );
        }

        if (!$termFees && $course) {
            // Fallback to legacy fee structure
            $termFees = $course->getLegacyFees();
        }

        $registration = $termFees->registration_fee ?? 0;
        $tuition        = $termFees->tuition_fee ?? 0;
        $practical      = $termFees->practical_fee ?? 0;
        $trip           = $termFees->trip_fee ?? 0;
        if ($course && $term && $student->branch_id) {
            $branchFee = CourseTermBranchFee::query()
                ->where('course_id', $course->id)
                ->where('branch_id', $student->branch_id)
                ->where('term_id', $term->id)
                ->where('is_active', true)
                ->first();

            if ($branchFee) {
                $payableAmounts = OptionalFeeBilling::payableAmounts($student, $branchFee);
                $practical = $payableAmounts['practical'];
                $trip = $payableAmounts['trip'];
            }
        }
        $discountPct    = (float) ($student->discount ?? 0);

        // New discount logic:
        // - 100% discount: Tuition = 0, Practical = 0, Registration = 0, Student card = 0
        //   Trip = 0 if not assigned, or full amount if assigned
        // - Partial discount (<100%): Tuition discounted by percentage, Practical = full, Trip = full
        //   Registration and student card are always full for partial scholarship
        if ($discountPct >= 100) {
            $netTuition   = 0;
            $netPractical = 0;
            $netRegistration = 0; // Registration fee covered for full scholarship
            $netStudentCard = 0; // Student card fee covered for full scholarship
            $netTrip      = $trip; // Trip fee not discounted for 100% scholarship
        } else if ($discountPct > 0) {
            $netTuition   = $tuition - ($tuition * ($discountPct / 100));
            $netPractical = $practical; // Practical not discounted for partial scholarship
            $netRegistration = $registration; // Registration not discounted for partial scholarship
            $netStudentCard = (float) self::STUDENT_CARD_FEE; // Student card not discounted for partial scholarship
            $netTrip      = $trip; // Trip not discounted for partial scholarship
        } else {
            $netTuition   = $tuition;
            $netPractical = $practical;
            $netRegistration = $registration;
            $netStudentCard = (float) self::STUDENT_CARD_FEE;
            $netTrip      = $trip;
        }

        $feeTypes = [
            ['label' => 'Registration fee', 'type' => 'registration', 'expected' => $netRegistration],
            ['label' => 'Tuition (school fee)', 'type' => 'school_fee', 'expected' => $netTuition],
            ['label' => 'Practical fee', 'type' => 'practical_fee', 'expected' => $netPractical],
            ['label' => 'Trip fee', 'type' => 'trip_fee', 'expected' => $netTrip],
            ['label' => 'Student card', 'type' => 'student_card', 'expected' => $netStudentCard],
        ];

        $rows = [];
        
        // Get all transactions grouped by type and term
        foreach ($feeTypes as $feeType) {
            $transactions = StudentTransaction::query()
                ->where('student_id', $student->id)
                ->whereIn('type', self::transactionTypesForFeeType($feeType['type']))
                ->with('term')
                ->whereIn('status', ['successful', 'paid', 'completed'])
                ->orderBy('paid_at')
                ->get();

            if ($transactions->isEmpty()) {
                // No transactions for this fee type, show expected amount with no term
                $rows[] = [
                    'label'    => $feeType['label'],
                    'type'     => $feeType['type'],
                    'expected' => round($feeType['expected'], 2),
                    'paid'     => 0.00,
                    'balance'  => round($feeType['expected'], 2),
                    'term_name' => 'No Term',
                    'term'     => null,
                ];
            } else {
                // Group transactions by term for this fee type
                $termGroups = [];
                foreach ($transactions as $transaction) {
                    $term = $transaction->term;
                    $termKey = $term ? $term->id : 'no-term';
                    $termName = $term ? $term->name : 'No Term';
                    
                    if (!isset($termGroups[$termKey])) {
                        $termGroups[$termKey] = [
                            'term' => $term,
                            'term_name' => $termName,
                            'paid' => 0,
                            'count' => 0
                        ];
                    }
                    
                    $termGroups[$termKey]['paid'] += $transaction->amount;
                    $termGroups[$termKey]['count']++;
                }
                
                // Create a row for each term group
                foreach ($termGroups as $termGroup) {
                    $paid = round($termGroup['paid'], 2);
                    $balance = round(max(0, $feeType['expected'] - $paid), 2);
                    
                    $label = $feeType['label'];
                    if ($termGroup['count'] > 1) {
                        $label .= ' (' . $termGroup['count'] . ' payments)';
                    }
                    
                    $rows[] = [
                        'label'    => $label,
                        'type'     => $feeType['type'],
                        'expected' => round($feeType['expected'], 2),
                        'paid'     => $paid,
                        'balance'  => $balance,
                        'term_name' => $termGroup['term_name'],
                        'term'     => $termGroup['term'],
                    ];
                }
            }
        }

        return $rows;
    }

    /** @var array<int, array{label: string, type: string, expected: float, paid: float, balance: float}> */
    public static function feeRows(Student $student): array
    {
        $student->loadMissing(['course', 'branch', 'academicYear', 'studentCard']);
        $course = $student->course;

        // Use the active/first term for the student's academic year
        $term = null;
        if ($course && $student->academic_year_id) {
            $term = $course->getActiveTermForAcademicYear($student->academic_year_id);
            if (!$term) {
                $term = Term::where('academic_year_id', $student->academic_year_id)
                            ->orderBy('start_date', 'asc')
                            ->first();
            }
        }

        $termFees = null;
        if ($course) {
            $termFees = $course->getFeeSnapshotForBranchAndAcademicYear(
                $student->branch_id,
                $student->academic_year_id,
                $term?->id
            );
        }
        
        if (!$termFees && $course) {
            // Fallback to legacy fee structure
            $termFees = $course->getLegacyFees();
        }

        $registration = $termFees->registration_fee ?? 0;
        $tuition        = $termFees->tuition_fee ?? 0;
        $practical      = $termFees->practical_fee ?? 0;
        $trip           = $termFees->trip_fee ?? 0;
        if ($course && $term && $student->branch_id) {
            $branchFee = CourseTermBranchFee::query()
                ->where('course_id', $course->id)
                ->where('branch_id', $student->branch_id)
                ->where('term_id', $term->id)
                ->where('is_active', true)
                ->first();

            if ($branchFee) {
                $payableAmounts = OptionalFeeBilling::payableAmounts($student, $branchFee);
                $practical = $payableAmounts['practical'];
                $trip = $payableAmounts['trip'];
            }
        }
        $discountPct    = (float) ($student->discount ?? 0);

        // New discount logic:
        // - 100% discount: Tuition = 0, Practical = 0, Trip = full amount (not discounted)
        // - Partial discount (<100%): Tuition discounted by percentage, Practical = full, Trip = full
        if ($discountPct >= 100) {
            $netTuition   = 0;
            $netPractical = 0;
            $netTrip      = $trip; // Trip fee not discounted for 100% scholarship
        } else if ($discountPct > 0) {
            $netTuition   = $tuition - ($tuition * ($discountPct / 100));
            $netPractical = $practical; // Practical not discounted for partial scholarship
            $netTrip      = $trip; // Trip not discounted for partial scholarship
        } else {
            $netTuition   = $tuition;
            $netPractical = $practical;
            $netTrip      = $trip;
        }

        $types = [
            ['label' => 'Registration fee', 'type' => 'registration', 'expected' => $registration],
            ['label' => 'Tuition (school fee)', 'type' => 'school_fee', 'expected' => $netTuition],
            ['label' => 'Practical fee', 'type' => 'practical_fee', 'expected' => $netPractical],
            ['label' => 'Trip fee', 'type' => 'trip_fee', 'expected' => $netTrip],
            ['label' => 'Student card', 'type' => 'student_card', 'expected' => (float) self::STUDENT_CARD_FEE],
        ];

        $rows = [];
        foreach ($types as $row) {
            $paid = self::paidSumForType($student->id, $row['type']);
            $exp  = round($row['expected'], 2);
            $pd   = round((float) $paid, 2);
            $bal  = round(max(0, $exp - $pd), 2);
            $rows[] = [
                'label'    => $row['label'],
                'type'     => $row['type'],
                'expected' => $exp,
                'paid'     => $pd,
                'balance'  => $bal,
            ];
        }

        return $rows;
    }

    public static function paidSumForType(int $studentId, string $type): float
    {
        return (float) StudentTransaction::query()
            ->where('student_id', $studentId)
            ->whereIn('type', self::transactionTypesForFeeType($type))
            ->whereIn('status', ['successful', 'paid', 'completed'])
            ->sum('amount');
    }

    public static function paidSumForTypeInAcademicYear(
        int $studentId,
        string $type,
        int $academicYearId
    ): float {
        return (float) StudentTransaction::query()
            ->where('student_id', $studentId)
            ->whereIn('type', self::transactionTypesForFeeType($type))
            ->whereIn('status', ['successful', 'paid', 'completed'])
            ->whereHas('term', function ($query) use ($academicYearId) {
                $query->where('academic_year_id', $academicYearId);
            })
            ->sum('amount');
    }

    private static function transactionTypesForFeeType(string $feeType): array
    {
        if (in_array($feeType, ['registration', 'registration_fee'], true)) {
            return ['registration', 'registration_fee'];
        }

        if ($feeType === 'school_fee') {
            return ['school_fee', 'tuition_fee', 'tuition'];
        }

        if ($feeType === 'practical_fee') {
            return ['practical_fee', 'practical'];
        }

        if ($feeType === 'trip_fee') {
            return ['trip_fee', 'trip'];
        }

        if ($feeType === 'student_card') {
            return ['student_card', 'studentcard'];
        }

        return [$feeType];
    }

    public static function totalPaidRecorded(int $studentId): float
    {
        return (float) StudentTransaction::query()
            ->where('student_id', $studentId)
            ->whereIn('status', ['successful', 'paid', 'completed'])
            ->sum('amount');
    }

    /**
     * Group transactions by term for better transcript organization
     */
    public static function groupTransactionsByTerm(Student $student): array
    {
        $transactions = StudentTransaction::query()
            ->where('student_id', $student->id)
            ->with('term')
            ->orderByDesc('paid_at')
            ->orderByDesc('created_at')
            ->get();

        $grouped = [];
        foreach ($transactions as $transaction) {
            $term = $transaction->term;
            $termKey = $term ? $term->id : 'no-term';
            $termName = $term ? $term->name : 'No Term';
            
            if (!isset($grouped[$termKey])) {
                $grouped[$termKey] = [
                    'term' => $term,
                    'term_name' => $termName,
                    'transactions' => [],
                    'total_paid' => 0
                ];
            }
            
            $grouped[$termKey]['transactions'][] = $transaction;
            if (in_array($transaction->status, ['successful', 'paid', 'completed'])) {
                $grouped[$termKey]['total_paid'] += $transaction->amount;
            }
        }

        return $grouped;
    }

    /**
     * @return array{feeRows: array, feeRowsWithTerms: array, totalExpected: float, totalPaid: float, totalOutstanding: float, discountPct: float, discountAmount: float, transactions: \Illuminate\Support\Collection, school: ?\App\Models\SchoolInformation, termGroups: array}
     */
    public static function build(Student $student): array
    {
        $student->loadMissing(['course', 'branch', 'academicYear', 'studentCard']);
        $feeRows = self::feeRows($student);
        $feeRowsWithTerms = self::feeRowsWithTerms($student);

        $totalExpected      = round((float) collect($feeRows)->sum('expected'), 2);
        $totalPaidFeeTypes  = round((float) collect($feeRows)->sum('paid'), 2);
        $totalOutstanding   = round(max(0, $totalExpected - $totalPaidFeeTypes), 2);
        $totalPaidAllTypes  = round(self::totalPaidRecorded($student->id), 2);

        $discountPct = (float) ($student->discount ?? 0);
        $course      = $student->course;
        $term = null;
        $termFees = null;

        if ($course) {
            $term = $course->getActiveTermForAcademicYear($student->academic_year_id);
            if (!$term) {
                $term = Term::where('academic_year_id', $student->academic_year_id)
                    ->orderBy('start_date', 'asc')
                    ->first();
            }

            $termFees = $course->getFeeSnapshotForBranchAndAcademicYear(
                $student->branch_id,
                $student->academic_year_id,
                $term?->id
            );

            if (!$termFees) {
                $termFees = $course->getLegacyFees();
            }
        }

        // Calculate discount amount based on new logic:
        // - 100% discount: Tuition + Practical discounted
        // - Partial discount: Only Tuition discounted
        if ($discountPct >= 100) {
            $discountable = (float) ($termFees->tuition_fee ?? 0) + (float) ($termFees->practical_fee ?? 0);
        } else {
            $discountable = (float) ($termFees->tuition_fee ?? 0);
        }
        $discountAmount = ($discountPct > 0 && $discountable > 0)
            ? round($discountable * ($discountPct / 100), 2)
            : 0.0;

        $transactions = StudentTransaction::query()
            ->where('student_id', $student->id)
            ->with('term')
            ->orderByDesc('paid_at')
            ->orderByDesc('created_at')
            ->get();

        // Group transactions by term
        $termGroups = self::groupTransactionsByTerm($student);

        return [
            'student'            => $student,
            'feeRows'            => $feeRows,
            'feeRowsWithTerms'   => $feeRowsWithTerms,
            'totalExpected'      => $totalExpected,
            'totalPaid'          => $totalPaidFeeTypes,
            'totalPaidAllTypes'  => $totalPaidAllTypes,
            'totalOutstanding'   => $totalOutstanding,
            'discountPct'        => $discountPct,
            'discountAmount'     => $discountAmount,
            'transactions'       => $transactions,
            'termGroups'         => $termGroups,
            'school'             => SchoolInformation::getActive(),
        ];
    }
}
