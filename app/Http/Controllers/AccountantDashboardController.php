<?php

namespace App\Http\Controllers;

use App\Services\AccountantDashboardService;
use App\Services\OptionalFeeResponseAnalytics;
use Illuminate\Http\Request;
use App\Services\AcademicYearContext;
use App\Models\Student;
use App\Models\StudentTransaction;
use App\Models\StudentTermTransfer;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\StudentListExport;

class AccountantDashboardController extends Controller
{
    protected $service;

    /**
     * Display outstanding fees page
     */
    public function outstandingFees(Request $request)
    {
        $staff = auth()->guard('staff')->user();
        $staffBranches = $staff->branches;

        $academicYears = \App\Models\AcademicYear::orderBy('year', 'desc')->get();
        $branches = $staffBranches;
        $courses = \App\Models\Course::orderBy('course_name')->get();
        $terms = \App\Models\Term::with('academicYear')->orderBy('start_date', 'desc')->get();

        $selectedAcademicYear = AcademicYearContext::selected();
        $academicYearId = $selectedAcademicYear?->id;

        return view('accountant.outstanding-fees', compact(
            'academicYears',
            'branches',
            'courses',
            'terms',
            'academicYearId'
        ));
    }

    /**
     * Get outstanding fees data (AJAX)
     */
    public function getOutstandingFees(Request $request)
    {
        $staff = auth()->guard('staff')->user();
        $staffBranches = $staff->branches;

        $branchId = $request->get('branch_id');
        $courseId = $request->get('course_id');
        $termId = $request->get('term_id');
        $academicYearId = $request->get('academic_year_id') ?? AcademicYearContext::selectedId();

        // Get accountant's assigned branches
        $accountantBranches = $staffBranches->pluck('id')->toArray();

        $query = \App\Models\Student::with(['branch', 'course'])
            ->whereIn('branch_id', $accountantBranches);

        if ($academicYearId) {
            $query->where('academic_year_id', $academicYearId);
        }

        if ($branchId) {
            $query->where('branch_id', $branchId);
        }

        if ($courseId) {
            $query->where('course_id', $courseId);
        }

        $students = $query->get();

        // Calculate fees for each student
        $studentsWithFees = $students->map(function($student) use ($termId) {
            if (!$student->branch_id) {
                return null;
            }

            $paymentStatus = \App\Services\FeePaymentService::getPaymentStatus($student, $termId ? [$termId] : null);

            // Skip fully sponsored students
            if ($paymentStatus['is_fully_sponsored'] ?? false) {
                return null;
            }

            $totalFees = $paymentStatus['required_fees'];
            $paidAmount = $paymentStatus['total_paid'];
            $remainingAmount = $paymentStatus['outstanding'];

            // Only include students with outstanding balance
            if ($remainingAmount <= 0) {
                return null;
            }

            return [
                'id' => $student->id,
                'reg_number' => $student->reg_number,
                'full_name' => $student->full_name,
                'email' => $student->email,
                'phone' => $student->phone,
                'branch_name' => $student->branch->name ?? 'N/A',
                'course_name' => $student->course->course_name ?? 'N/A',
                'shift' => $student->shift,
                'total_fees' => $totalFees,
                'paid_amount' => $paidAmount,
                'remaining_amount' => $remainingAmount,
                'payment_percentage' => $paymentStatus['payment_percentage'],
            ];
        })->filter()->values();

        return response()->json([
            'success' => true,
            'count' => $studentsWithFees->count(),
            'students' => $studentsWithFees,
        ]);
    }

    /**
     * Display student term transfer page
     */
    public function studentTermTransfer(Request $request)
    {
        $academicYears = \App\Models\AcademicYear::orderBy('year', 'desc')->get();
        $branches = auth()->guard('staff')->user()->branches;
        $terms = \App\Models\Term::with('academicYear')->orderBy('start_date', 'desc')->get();

        return view('accountant.student-term-transfer', compact(
            'academicYears',
            'branches',
            'terms'
        ));
    }

    /**
     * Get students for term transfer (AJAX)
     */
    public function getStudentsForTransfer(Request $request)
    {
        $branchId = $request->get('branch_id');
        $termId = $request->get('term_id');
        $academicYearId = $request->get('academic_year_id');

        $query = Student::with(['branch', 'course', 'academicYear', 'enrollmentTerm'])
            ->whereIn('branch_id', auth()->guard('staff')->user()->branches->pluck('id'));

        if ($branchId) {
            $query->where('branch_id', $branchId);
        }

        if ($termId) {
            $query->where('academic_year_id', \App\Models\Term::find($termId)->academic_year_id);
        }

        if ($academicYearId) {
            $query->where('academic_year_id', $academicYearId);
        }

        $students = $query->get();

        return response()->json([
            'success' => true,
            'students' => $students->map(function($student) {
                return [
                    'id' => $student->id,
                    'course_id' => $student->course_id,
                    'reg_number' => $student->reg_number,
                    'full_name' => $student->full_name,
                    'email' => $student->email,
                    'phone' => $student->phone,
                    'branch_name' => $student->branch->name ?? 'N/A',
                    'course_name' => $student->course->course_name ?? 'N/A',
                    'academic_year' => $student->academicYear->year ?? 'N/A',
                    'enrollment_term' => $student->enrollmentTerm ? $student->enrollmentTerm->name : 'N/A',
                ];
            }),
        ]);
    }

    /**
     * Get student payment transcript for details modal
     */
    public function getStudentPaymentTranscript($studentId)
    {
        try {
            $student = Student::with(['branch', 'course', 'academicYear'])->findOrFail($studentId);
            
            // Get payment status using FeePaymentService
            $paymentStatus = \App\Services\FeePaymentService::getPaymentStatus($student);
            
            // Get transaction history
            $transactions = StudentTransaction::where('student_id', $student->id)
                ->whereIn('status', ['successful', 'paid', 'completed'])
                ->with('term')
                ->orderBy('paid_at', 'desc')
                ->get();
            
            $rows = [];
            foreach ($transactions as $transaction) {
                $rows[] = [
                    'date' => $transaction->paid_at ? $transaction->paid_at->format('Y-m-d') : 'N/A',
                    'label' => $this->getTransactionLabel($transaction->type),
                    'paid' => $transaction->amount,
                ];
            }
            
            return response()->json([
                'success' => true,
                'student' => [
                    'full_name' => $student->full_name,
                    'reg_number' => $student->reg_number,
                ],
                'total_expected' => $paymentStatus['required_fees'] ?? 0,
                'total_paid' => $paymentStatus['total_paid'] ?? 0,
                'remaining' => $paymentStatus['outstanding'] ?? 0,
                'rows' => $rows,
            ]);
        } catch (\Exception $e) {
            \Log::error('Error loading student payment transcript', [
                'student_id' => $studentId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to load student details: ' . $e->getMessage(),
            ], 500);
        }
    }
    
    /**
     * Get user-friendly label for transaction type
     */
    private function getTransactionLabel($type)
    {
        $labels = [
            'school_fee' => 'School / Tuition Fee',
            'tuition_fee' => 'Tuition Fee',
            'practical_fee' => 'Practical Fee',
            'trip_fee' => 'Trip Fee',
            'registration' => 'Registration Fee',
            'registration_fee' => 'Registration Fee',
            'student_card' => 'Student Card Fee',
        ];
        
        return $labels[$type] ?? ucfirst(str_replace('_', ' ', $type));
    }

    /**
     * Export student list by course
     */
    public function exportStudentList(Request $request)
    {
        $staff = auth()->guard('staff')->user();
        $staffBranches = $staff->branches;

        $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'course_ids' => 'required|array',
            'course_ids.*' => 'exists:courses,id',
            'academic_year_id' => 'nullable|exists:academic_years,id',
        ]);

        $branchId = $request->branch_id;
        $courseIds = $request->course_ids;
        $academicYearId = $request->academic_year_id;

        // Verify the accountant has access to this branch
        if (!$staffBranches->contains('id', $branchId)) {
            return back()->with('error', 'You do not have access to this branch.');
        }

        $courses = \App\Models\Course::whereIn('id', $courseIds)->get();

        $fileName = 'student_list_' . now()->format('Y-m-d_His') . '.xlsx';

        return Excel::download(
            new StudentListExport($courses, $branchId, $academicYearId),
            $fileName
        );
    }

    /**
     * Execute student term transfer
     */
    public function executeTermTransfer(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'to_term_id' => 'required|exists:terms,id',
            'payment_action' => 'required|in:keep,delete,transfer',
            'notes' => 'nullable|string',
        ]);

        $student = Student::findOrFail($request->student_id);
        $toTerm = \App\Models\Term::findOrFail($request->to_term_id);
        $paymentAction = $request->payment_action;
        $notes = $request->notes;

        // Get current term
        $fromTerm = \App\Models\Term::where('academic_year_id', $student->academic_year_id)
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->first();

        if (!$fromTerm) {
            return response()->json([
                'success' => false,
                'message' => 'Could not determine current term for student.',
            ], 400);
        }

        DB::beginTransaction();
        try {
            // Update student's academic year to match the new term
            $student->academic_year_id = $toTerm->academic_year_id;
            $student->save();

            // Handle payments based on action
            if ($paymentAction === 'delete') {
                // Delete all transactions for the student
                StudentTransaction::where('student_id', $student->id)->delete();
            } elseif ($paymentAction === 'transfer') {
                // Update term_id on all transactions to the new term
                StudentTransaction::where('student_id', $student->id)
                    ->update(['term_id' => $toTerm->id]);
            }
            // If 'keep', do nothing with payments

            // Record the transfer
            StudentTermTransfer::create([
                'student_id' => $student->id,
                'from_term_id' => $fromTerm->id,
                'to_term_id' => $toTerm->id,
                'transferred_by' => auth()->guard('staff')->id(),
                'payment_action' => $paymentAction,
                'notes' => $notes,
                'transferred_at' => now(),
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Student transferred successfully.',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to transfer student: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the accountant dashboard
     */
    public function index(Request $request)
    {
        $staff = auth()->guard('staff')->user();
        $staffBranches = $staff->branches;

        // Auto-select the accountant's first assigned branch if no branch filter is provided
        $branchId = $request->get('branch_id');
        if (!$branchId && $staffBranches && $staffBranches->count() > 0) {
            $branchId = $staffBranches->first()->id;
        }

        $filters = [
            'academic_year_id' => $request->get('academic_year_id') ?? AcademicYearContext::selectedId(),
            'branch_id' => $branchId,
            'term_id' => $request->get('term_id'),
            'start_date' => $request->get('start_date'),
            'end_date' => $request->get('end_date'),
            'staff_id' => $staff->id,
        ];

        $this->service = new AccountantDashboardService($filters);

        $kpiData = $this->service->getKpiData();
        $chartData = $this->service->getChartData();
        $recentPayments = $this->service->getRecentPayments(10);
        $topOutstanding = $this->service->getTopOutstandingBalances(10);
        $recentExpenses = $this->service->getRecentExpenses(10);

        // Get filter options - only show accountant's assigned branches
        $academicYears = \App\Models\AcademicYear::orderBy('year', 'desc')->get();
        $branches = $staffBranches; // Only show assigned branches
        $terms = \App\Models\Term::with('academicYear')->orderBy('start_date', 'desc')->get();
        $selectedAcademicYear = AcademicYearContext::selected();

        // Student statistics data
        $selectedAcademicYear = AcademicYearContext::selected();
        $academicYearId = $selectedAcademicYear?->id;

        // Students by shift in each branch
        $studentsByShiftInBranch = \App\Models\Student::select('branches.name as branch_name', 'shift', \DB::raw('count(*) as total'))
            ->join('branches', 'students.branch_id', '=', 'branches.id')
            ->when($academicYearId, fn($q) => $q->where('academic_year_id', $academicYearId))
            ->when($filters['branch_id'], fn($q) => $q->where('branch_id', $filters['branch_id']))
            ->groupBy('branches.id', 'branches.name', 'shift')
            ->orderBy('branches.name')
            ->orderBy('shift')
            ->get();

        // Students with completed profiles for each branch
        $studentsWithCompletedProfileByBranch = \App\Models\Student::select('branches.name as branch_name', \DB::raw('count(*) as total'))
            ->join('branches', 'students.branch_id', '=', 'branches.id')
            ->whereNotNull('email')
            ->whereNotNull('phone')
            ->whereNotNull('sex')
            ->whereNotNull('identification_type')
            ->whereNotNull('id_number')
            ->where('email', '!=', '')
            ->where('phone', '!=', '')
            ->where('sex', '!=', '')
            ->where('identification_type', '!=', '')
            ->where('id_number', '!=', '')
            ->when($academicYearId, fn($q) => $q->where('academic_year_id', $academicYearId))
            ->when($filters['branch_id'], fn($q) => $q->where('branch_id', $filters['branch_id']))
            ->groupBy('branches.id', 'branches.name')
            ->orderBy('total', 'desc')
            ->get();

        // Students by branch for calculations
        $studentsByBranch = \App\Models\Student::select('branches.name as branch_name', \DB::raw('count(*) as total'))
            ->join('branches', 'students.branch_id', '=', 'branches.id')
            ->when($academicYearId, fn($q) => $q->where('academic_year_id', $academicYearId))
            ->when($filters['branch_id'], fn($q) => $q->where('branch_id', $filters['branch_id']))
            ->groupBy('branches.id', 'branches.name')
            ->orderBy('total', 'desc')
            ->get();

        // Profile completion by course and shift
        $profileCompletionByCourseShift = \App\Models\Student::select(
                'courses.course_name as course_name',
                'shift',
                \DB::raw('count(*) as total'),
                \DB::raw('SUM(CASE WHEN email IS NOT NULL AND email != "" AND phone IS NOT NULL AND phone != "" AND sex IS NOT NULL AND sex != "" AND identification_type IS NOT NULL AND identification_type != "" AND id_number IS NOT NULL AND id_number != "" THEN 1 ELSE 0 END) as completed')
            )
            ->join('courses', 'students.course_id', '=', 'courses.id')
            ->when($academicYearId, fn($q) => $q->where('students.academic_year_id', $academicYearId))
            ->when($filters['branch_id'], fn($q) => $q->where('students.branch_id', $filters['branch_id']))
            ->groupBy('courses.id', 'courses.course_name', 'shift')
            ->orderBy('courses.course_name')
            ->orderBy('shift')
            ->get();

        // Students who fully paid their fees
        $fullyPaidStudents = \App\Models\Student::whereHas('transactions', function($query) use ($academicYearId) {
            $query->where('status', 'successful');
        })
            ->when($academicYearId, fn($q) => $q->where('academic_year_id', $academicYearId))
            ->when($filters['branch_id'], fn($q) => $q->where('branch_id', $filters['branch_id']))
            ->count();

        // Students who did not pay anything
        $studentsWithNoPayment = \App\Models\Student::whereDoesntHave('transactions', function($query) use ($academicYearId) {
            $query->where('status', 'successful');
        })
            ->when($academicYearId, fn($q) => $q->where('academic_year_id', $academicYearId))
            ->when($filters['branch_id'], fn($q) => $q->where('branch_id', $filters['branch_id']))
            ->count();

        // Students by Course in Branch
        $studentsByCourseInBranch = \App\Models\Student::select(
                'branches.name as branch_name',
                'courses.course_name as course_name',
                \DB::raw('count(*) as total')
            )
            ->join('branches', 'students.branch_id', '=', 'branches.id')
            ->join('courses', 'students.course_id', '=', 'courses.id')
            ->when($academicYearId, fn($q) => $q->where('students.academic_year_id', $academicYearId))
            ->when($filters['branch_id'], fn($q) => $q->where('students.branch_id', $filters['branch_id']))
            ->groupBy('branches.id', 'branches.name', 'courses.id', 'courses.course_name')
            ->orderBy('branches.name')
            ->orderBy('total', 'desc')
            ->get();

        // Expenses by Branch
        $expensesByBranch = \App\Models\Expense::select('branches.name as branch_name', \DB::raw('sum(expenses.amount) as total'))
            ->leftJoin('branches', 'expenses.paid_by', '=', 'branches.id')
            ->when($academicYearId, function($q) use ($academicYearId) {
                $q->where(function($query) use ($academicYearId) {
                    $query->whereHas('term', function($termQuery) use ($academicYearId) {
                        $termQuery->where('academic_year_id', $academicYearId);
                    })->orWhereBetween('expense_date', [
                        \Carbon\Carbon::createFromDate(intval($academicYearId) - 1, 8, 1)->format('Y-m-d'),
                        \Carbon\Carbon::createFromDate(intval($academicYearId) + 1, 7, 31)->format('Y-m-d')
                    ]);
                });
            })
            ->when($filters['branch_id'], fn($q) => $q->where('paid_by', $filters['branch_id']))
            ->groupBy('branches.id', 'branches.name')
            ->orderBy('total', 'desc')
            ->get();

        $dashboardBranchIds = $branches->pluck('id')->map(fn ($id) => (int) $id)->all();
        if ($dashboardBranchIds === []) {
            $dashboardBranchIds = \App\Models\Branch::query()->pluck('id')->map(fn ($id) => (int) $id)->all();
        }

        $optionalFeeResponseSummary = app(OptionalFeeResponseAnalytics::class)->byCourse(
            !empty($filters['academic_year_id']) ? (int) $filters['academic_year_id'] : null,
            $dashboardBranchIds,
            $filters['branch_id'] ? (int) $filters['branch_id'] : null
        );

        return view('accountant.dashboard', compact(
            'kpiData',
            'chartData',
            'recentPayments',
            'topOutstanding',
            'recentExpenses',
            'academicYears',
            'branches',
            'terms',
            'selectedAcademicYear',
            'filters',
            'studentsByShiftInBranch',
            'studentsWithCompletedProfileByBranch',
            'studentsByBranch',
            'profileCompletionByCourseShift',
            'fullyPaidStudents',
            'studentsWithNoPayment',
            'studentsByCourseInBranch',
            'expensesByBranch',
            'optionalFeeResponseSummary'
        ));
    }

    /**
     * JSON endpoint for chart data (AJAX updates)
     */
    public function chartData(Request $request)
    {
        $filters = [
            'academic_year_id' => $request->get('academic_year_id'),
            'branch_id' => $request->get('branch_id'),
            'term_id' => $request->get('term_id'),
            'start_date' => $request->get('start_date'),
            'end_date' => $request->get('end_date'),
            'staff_id' => auth()->guard('staff')->id(),
        ];

        $service = new AccountantDashboardService($filters);
        $data = $service->getChartData();

        return response()->json($data);
    }

    public function optionalFeeResponseData(Request $request)
    {
        $staff = auth()->guard('staff')->user();
        $branchIds = $staff->branches->pluck('id')->map(fn ($id) => (int) $id)->all();
        if ($branchIds === []) {
            $branchIds = \App\Models\Branch::query()->pluck('id')->map(fn ($id) => (int) $id)->all();
        }

        $filters = $request->validate([
            'academic_year_id' => 'nullable|integer|exists:academic_years,id',
            'branch_id' => 'nullable|integer',
        ]);

        $summary = app(OptionalFeeResponseAnalytics::class)->byCourse(
            !empty($filters['academic_year_id']) ? (int) $filters['academic_year_id'] : null,
            $branchIds,
            !empty($filters['branch_id']) ? (int) $filters['branch_id'] : null
        );

        return response()->json($summary);
    }

    /**
     * JSON endpoint for KPI data (AJAX updates)
     */
    public function kpiData(Request $request)
    {
        $filters = [
            'academic_year_id' => $request->get('academic_year_id'),
            'branch_id' => $request->get('branch_id'),
            'term_id' => $request->get('term_id'),
            'start_date' => $request->get('start_date'),
            'end_date' => $request->get('end_date'),
            'staff_id' => auth()->guard('staff')->id(),
        ];

        $service = new AccountantDashboardService($filters);
        $data = $service->getKpiData();

        return response()->json($data);
    }

    /**
     * Display receipts list
     */
    public function receipts(Request $request)
    {
        $query = \App\Models\StudentTransaction::with(['student', 'student.course', 'student.branch']);

        // Filter by student
        if ($request->filled('student_id')) {
            $query->where('student_id', $request->student_id);
        }

        // Filter by date range
        if ($request->filled('start_date')) {
            $query->where('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $transactions = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('accountant.receipts.index', compact('transactions'));
    }

    /**
     * Show receipt details
     */
    public function receiptShow($transactionId)
    {
        $transaction = \App\Models\StudentTransaction::with(['student', 'student.course', 'student.branch', 'term'])
            ->findOrFail($transactionId);

        return view('accountant.receipts.show', compact('transaction'));
    }

    /**
     * Print receipt as PDF
     */
    public function receiptPrint($transactionId)
    {
        $transaction = \App\Models\StudentTransaction::with(['student', 'student.course', 'student.branch', 'term'])
            ->findOrFail($transactionId);

        $pdf = \PDF::loadView('accountant.receipts.print', compact('transaction'))
            ->setPaper('a4')
            ->setOption('margin-top', '10mm')
            ->setOption('margin-bottom', '10mm')
            ->setOption('margin-left', '10mm')
            ->setOption('margin-right', '10mm');

        return $pdf->download('receipt_' . $transaction->tx_ref . '.pdf');
    }

    /**
     * Filter students by payment percentage
     */
    public function filterByPaymentPercentage(Request $request)
    {
        $percentage = $request->input('percentage', 50);
        $branchId = $request->input('branch_id');
        $courseId = $request->input('course_id');

        $query = \App\Models\Student::with(['branch', 'course', 'transactions']);

        // Apply academic year filter
        $selectedAcademicYear = AcademicYearContext::selected();
        if ($selectedAcademicYear) {
            $query->where('academic_year_id', $selectedAcademicYear->id);
        }

        // Apply branch filter
        if ($branchId) {
            $query->where('branch_id', $branchId);
        }

        // Apply course filter
        if ($courseId) {
            $query->where('course_id', $courseId);
        }

        $students = $query->get();

        $filteredStudents = collect();

        foreach ($students as $student) {
            // Skip students without course_id or academic_year_id - they won't have fee calculations
            if (!$student->course_id || !$student->academic_year_id) {
                \Log::debug('Skipping student without required data', [
                    'student_id' => $student->id,
                    'branch_id' => $student->branch_id,
                    'course_id' => $student->course_id,
                    'academic_year_id' => $student->academic_year_id
                ]);
                continue;
            }
            
            // Use FeePaymentService to get accurate payment status
            $paymentStatus = \App\Services\FeePaymentService::getPaymentStatus($student);
            
            $totalFees = $paymentStatus['required_fees'];
            $paidAmount = $paymentStatus['total_paid'];
            $paymentPercentage = $paymentStatus['payment_percentage'];

            \Log::debug('Student payment status', [
                'student_id' => $student->id,
                'student_name' => $student->full_name,
                'branch_id' => $student->branch_id,
                'course_id' => $student->course_id,
                'total_fees' => $totalFees,
                'paid_amount' => $paidAmount,
                'payment_percentage' => $paymentPercentage
            ]);

            // Check if student meets the threshold (at least the specified percentage)
            // Also ensure they have required fees set (not 0)
            if ($paymentPercentage >= $percentage && $totalFees > 0) {
                $filteredStudents->push([
                    'id' => $student->id,
                    'name' => $student->full_name,
                    'reg_number' => $student->reg_number,
                    'email' => $student->email,
                    'phone' => $student->phone,
                    'branch' => $student->branch->name ?? 'N/A',
                    'course' => $student->course->course_name ?? 'N/A',
                    'shift' => $student->shift ?? 'N/A',
                    'paid_amount' => $paidAmount,
                    'total_fees' => $totalFees,
                    'remaining' => max(0, $totalFees - $paidAmount),
                    'payment_percentage' => round($paymentPercentage, 2),
                ]);
            }
        }

        return response()->json([
            'success' => true,
            'count' => $filteredStudents->count(),
            'students' => $filteredStudents,
        ]);
    }

    /**
     * Get no payment students by branch
     */
    public function noPaymentStudents(Request $request)
    {
        $staff = auth()->guard('staff')->user();
        $staffBranches = $staff->branches;

        // Auto-select the accountant's first assigned branch if no branch filter is provided
        $branchId = $request->get('branch_id');
        if (!$branchId && $staffBranches && $staffBranches->count() > 0) {
            $branchId = $staffBranches->first()->id;
        }

        $academicYearId = AcademicYearContext::selectedId();

        // Get accountant's assigned branches
        $accountantBranches = $staffBranches->pluck('id')->toArray();

        // Get all students (not filtering by transactions first)
        $query = \App\Models\Student::with(['branch', 'course', 'transactions'])
            ->whereIn('branch_id', $accountantBranches);

        if ($academicYearId) {
            $query->where('academic_year_id', $academicYearId);
        }

        if ($branchId) {
            $query->where('branch_id', $branchId);
        }

        $students = $query->get();

        // Calculate fees for each student using FeePaymentService
        $studentsWithFees = $students->map(function($student) {
            // Skip students without branch_id - they won't have fee calculations
            if (!$student->branch_id) {
                return null;
            }

            // Use FeePaymentService to get accurate payment status
            $paymentStatus = \App\Services\FeePaymentService::getPaymentStatus($student);

            // Skip fully sponsored students (100% scholarship with no trip fee)
            if ($paymentStatus['is_fully_sponsored'] ?? false) {
                return null;
            }

            $totalFees = $paymentStatus['required_fees'];
            $paidAmount = $paymentStatus['total_paid'];
            $remainingAmount = $paymentStatus['outstanding'];

            // Only include students who have outstanding balance (not fully paid)
            if ($remainingAmount <= 0) {
                return null;
            }

            return [
                'id' => $student->id,
                'reg_number' => $student->reg_number,
                'full_name' => $student->full_name,
                'email' => $student->email,
                'phone' => $student->phone,
                'branch' => $student->branch,
                'course' => $student->course,
                'shift' => $student->shift,
                'total_fees' => $totalFees,
                'paid_amount' => $paidAmount,
                'remaining_amount' => $remainingAmount,
            ];
        })->filter(); // Remove null values

        return response()->json([
            'success' => true,
            'count' => $studentsWithFees->count(),
            'students' => $studentsWithFees->values(), // Ensure it's a proper array
        ]);
    }

    /**
     * Export no payment students to CSV
     */
    public function exportNoPaymentStudents(Request $request)
    {
        $staff = auth()->guard('staff')->user();
        $staffBranches = $staff->branches;

        // Auto-select the accountant's first assigned branch if no branch filter is provided
        $branchId = $request->get('branch_id');
        if (!$branchId && $staffBranches && $staffBranches->count() > 0) {
            $branchId = $staffBranches->first()->id;
        }

        $academicYearId = AcademicYearContext::selectedId();

        // Get accountant's assigned branches
        $accountantBranches = $staffBranches->pluck('id')->toArray();

        $query = \App\Models\Student::with(['branch', 'course', 'transactions'])
            ->whereDoesntHave('transactions', function($query) use ($academicYearId) {
                $query->where('status', 'successful');
            })
            ->whereIn('branch_id', $accountantBranches);

        if ($academicYearId) {
            $query->where('academic_year_id', $academicYearId);
        }

        if ($branchId) {
            $query->where('branch_id', $branchId);
        }

        $students = $query->get();

        // Calculate fees for each student
        $studentsWithFees = $students->map(function($student) use ($academicYearId) {
            // Get total fees from course term fees
            $totalFees = 0;
            if ($student->course) {
                $currentTerm = \App\Models\Term::where('academic_year_id', $student->academic_year_id)
                    ->where('start_date', '<=', now())
                    ->where('end_date', '>=', now())
                    ->first();

                if ($currentTerm) {
                    $courseTermFee = \App\Models\CourseTermFee::where('course_id', $student->course_id)
                        ->where('term_id', $currentTerm->id)
                        ->where('is_active', true)
                        ->first();

                    if ($courseTermFee) {
                        $totalFees = $courseTermFee->total_fees;
                    }
                }
            }

            // Get total paid amount
            $paidAmount = $student->transactions()
                ->where('status', 'successful')
                ->whereHas('term', fn ($q) => $q->where('academic_year_id', $student->academic_year_id))
                ->sum('amount');

            // Calculate remaining amount
            $remainingAmount = $totalFees - $paidAmount;

            return [
                'reg_number' => $student->reg_number,
                'full_name' => $student->full_name,
                'email' => $student->email,
                'phone' => $student->phone,
                'branch_name' => $student->branch->name ?? 'N/A',
                'course_name' => $student->course->course_name ?? 'N/A',
                'shift' => $student->shift ?? 'N/A',
                'total_fees' => $totalFees,
                'paid_amount' => $paidAmount,
                'remaining_amount' => $remainingAmount,
            ];
        });

        $filename = 'no_payment_students_' . date('Y-m-d') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($studentsWithFees) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Reg Number', 'Full Name', 'Email', 'Phone', 'Branch', 'Course', 'Shift', 'Total Fees (RWF)', 'Paid Amount (RWF)', 'Remaining Amount (RWF)']);

            foreach ($studentsWithFees as $student) {
                fputcsv($file, [
                    $student['reg_number'],
                    $student['full_name'],
                    $student['email'] ?? 'N/A',
                    $student['phone'] ?? 'N/A',
                    $student['branch_name'],
                    $student['course_name'],
                    $student['shift'] ?? 'N/A',
                    number_format($student['total_fees'], 0),
                    number_format($student['paid_amount'], 0),
                    number_format($student['remaining_amount'], 0),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Get students below payment percentage
     */
    public function studentsBelowPaymentPercentage(Request $request)
    {
        $staff = auth()->guard('staff')->user();
        $staffBranches = $staff->branches;

        // Auto-select the accountant's first assigned branch if no branch filter is provided
        $branchId = $request->get('branch_id');
        if (!$branchId && $staffBranches && $staffBranches->count() > 0) {
            $branchId = $staffBranches->first()->id;
        }

        $percentage = $request->get('percentage', 50);
        $academicYearId = AcademicYearContext::selectedId();

        // Get accountant's assigned branches
        $accountantBranches = $staffBranches->pluck('id')->toArray();

        $query = \App\Models\Student::with(['branch', 'course', 'transactions'])
            ->whereIn('branch_id', $accountantBranches);

        if ($academicYearId) {
            $query->where('academic_year_id', $academicYearId);
        }

        if ($branchId) {
            $query->where('branch_id', $branchId);
        }

        $students = $query->get();

        $filteredStudents = collect();

        foreach ($students as $student) {
            // Get total paid amount for this academic year
            $paidAmount = $student->transactions()
                ->where('status', 'successful')
                ->whereHas('term', fn ($q) => $q->where('academic_year_id', $student->academic_year_id))
                ->sum('amount');

            // Get the student's total fees (from course term fees)
            $totalFees = 0;
            if ($student->course) {
                $currentTerm = \App\Models\Term::where('academic_year_id', $student->academic_year_id)
                    ->where('start_date', '<=', now())
                    ->where('end_date', '>=', now())
                    ->first();

                if ($currentTerm) {
                    $courseTermFee = \App\Models\CourseTermFee::where('course_id', $student->course_id)
                        ->where('term_id', $currentTerm->id)
                        ->where('is_active', true)
                        ->first();

                    if ($courseTermFee) {
                        $totalFees = $courseTermFee->total_fees;
                    }
                }
            }

            // Calculate payment percentage
            if ($totalFees > 0) {
                $paymentPercentage = ($paidAmount / $totalFees) * 100;
            } elseif ($paidAmount > 0) {
                $paymentPercentage = 100;
                $totalFees = $paidAmount;
            } else {
                $paymentPercentage = 0;
            }

            // Include students below the threshold
            if ($paymentPercentage < $percentage) {
                $filteredStudents->push([
                    'id' => $student->id,
                    'reg_number' => $student->reg_number,
                    'full_name' => $student->full_name,
                    'email' => $student->email,
                    'phone' => $student->phone,
                    'branch' => $student->branch,
                    'course' => $student->course,
                    'shift' => $student->shift,
                    'total_fees' => $totalFees,
                    'paid_amount' => $paidAmount,
                    'remaining_amount' => $totalFees - $paidAmount,
                    'payment_percentage' => round($paymentPercentage, 2),
                    'is_blocked' => $student->is_blocked,
                ]);
            }
        }

        return response()->json([
            'success' => true,
            'count' => $filteredStudents->count(),
            'students' => $filteredStudents,
        ]);
    }

    /**
     * Block student
     */
    public function blockStudent(Request $request)
    {
        $studentId = $request->get('student_id');
        $reason = $request->get('reason', 'Insufficient fee payment');

        $student = \App\Models\Student::findOrFail($studentId);
        $student->is_blocked = true;
        $student->block_reason = $reason;
        $student->blocked_at = now();
        $student->save();

        return response()->json([
            'success' => true,
            'message' => 'Student has been blocked successfully.',
        ]);
    }

    /**
     * Unblock student
     */
    public function unblockStudent(Request $request)
    {
        $studentId = $request->get('student_id');

        $student = \App\Models\Student::findOrFail($studentId);
        $student->is_blocked = false;
        $student->block_reason = null;
        $student->blocked_at = null;
        $student->save();

        return response()->json([
            'success' => true,
            'message' => 'Student has been unblocked successfully.',
        ]);
    }

    /**
     * Export students below payment percentage to CSV
     */
    public function exportStudentsBelowPercentage(Request $request)
    {
        $percentage = $request->get('percentage', 50);
        $branchId = $request->get('branch_id');
        $academicYearId = AcademicYearContext::selectedId();

        // Get accountant's assigned branches
        $accountantBranches = auth()->guard('staff')->user()->branches->pluck('id')->toArray();

        $query = \App\Models\Student::with(['branch', 'course', 'transactions'])
            ->whereIn('branch_id', $accountantBranches);

        if ($academicYearId) {
            $query->where('academic_year_id', $academicYearId);
        }

        if ($branchId) {
            $query->where('branch_id', $branchId);
        }

        $students = $query->get();

        $filteredStudents = collect();

        foreach ($students as $student) {
            $paidAmount = $student->transactions()
                ->where('status', 'successful')
                ->whereHas('term', fn ($q) => $q->where('academic_year_id', $student->academic_year_id))
                ->sum('amount');

            $totalFees = 0;
            if ($student->course) {
                $currentTerm = \App\Models\Term::where('academic_year_id', $student->academic_year_id)
                    ->where('start_date', '<=', now())
                    ->where('end_date', '>=', now())
                    ->first();

                if ($currentTerm) {
                    $courseTermFee = \App\Models\CourseTermFee::where('course_id', $student->course_id)
                        ->where('term_id', $currentTerm->id)
                        ->where('is_active', true)
                        ->first();

                    if ($courseTermFee) {
                        $totalFees = $courseTermFee->total_fees;
                    }
                }
            }

            if ($totalFees > 0) {
                $paymentPercentage = ($paidAmount / $totalFees) * 100;
            } elseif ($paidAmount > 0) {
                $paymentPercentage = 100;
                $totalFees = $paidAmount;
            } else {
                $paymentPercentage = 0;
            }

            if ($paymentPercentage < $percentage) {
                $filteredStudents->push([
                    'reg_number' => $student->reg_number,
                    'full_name' => $student->full_name,
                    'email' => $student->email,
                    'phone' => $student->phone,
                    'branch_name' => $student->branch->name ?? 'N/A',
                    'course_name' => $student->course->course_name ?? 'N/A',
                    'shift' => $student->shift ?? 'N/A',
                    'total_fees' => $totalFees,
                    'paid_amount' => $paidAmount,
                    'remaining_amount' => $totalFees - $paidAmount,
                    'payment_percentage' => round($paymentPercentage, 2),
                    'is_blocked' => $student->is_blocked,
                ]);
            }
        }

        $filename = 'students_below_' . $percentage . '_percent_' . date('Y-m-d') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($filteredStudents) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Reg Number', 'Full Name', 'Email', 'Phone', 'Branch', 'Course', 'Shift', 'Total Fees (RWF)', 'Paid Amount (RWF)', 'Remaining Amount (RWF)', 'Payment %', 'Blocked Status']);

            foreach ($filteredStudents as $student) {
                fputcsv($file, [
                    $student['reg_number'],
                    $student['full_name'],
                    $student['email'] ?? 'N/A',
                    $student['phone'] ?? 'N/A',
                    $student['branch_name'],
                    $student['course_name'],
                    $student['shift'] ?? 'N/A',
                    number_format($student['total_fees'], 0),
                    number_format($student['paid_amount'], 0),
                    number_format($student['remaining_amount'], 0),
                    $student['payment_percentage'] . '%',
                    $student['is_blocked'] ? 'Yes' : 'No',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Find duplicate students based on name, phone, email, or registration number
     */
    public function findDuplicateStudents(Request $request)
    {
        try {
            $branchId = $request->get('branch_id');
            $query = \App\Models\Student::with(['branch', 'course']);

            if ($branchId) {
                $query->where('branch_id', $branchId);
            }

            $allStudents = $query->get();

            // Group students by potential duplicate criteria
            $duplicates = [];

            // Group by name (case-insensitive)
            $byName = $allStudents->groupBy(function ($student) {
                return strtolower(trim($student->full_name));
            });
            foreach ($byName as $name => $students) {
                if ($students->count() > 1) {
                    $studentsData = $this->formatStudentsWithPaymentInfo($students);
                    $duplicates[] = [
                        'match_criteria' => 'Name: ' . $name,
                        'students' => $studentsData,
                    ];
                }
            }

            // Group by phone
            $byPhone = $allStudents->whereNotNull('phone')->where('phone', '!=', '')
                ->groupBy(function ($student) {
                    return preg_replace('/[^0-9]/', '', $student->phone);
                });
            foreach ($byPhone as $phone => $students) {
                if ($students->count() > 1) {
                    // Check if this group is already in duplicates (to avoid duplicates in results)
                    $existingIds = collect($duplicates)->pluck('students')->flatten()->pluck('id')->toArray();
                    $newStudents = $students->whereNotIn('id', $existingIds);
                    if ($newStudents->count() > 1) {
                        $studentsData = $this->formatStudentsWithPaymentInfo($newStudents);
                        $duplicates[] = [
                            'match_criteria' => 'Phone: ' . $phone,
                            'students' => $studentsData,
                        ];
                    }
                }
            }

            // Group by email
            $byEmail = $allStudents->whereNotNull('email')->where('email', '!=', '')
                ->groupBy(function ($student) {
                    return strtolower(trim($student->email));
                });
            foreach ($byEmail as $email => $students) {
                if ($students->count() > 1) {
                    $existingIds = collect($duplicates)->pluck('students')->flatten()->pluck('id')->toArray();
                    $newStudents = $students->whereNotIn('id', $existingIds);
                    if ($newStudents->count() > 1) {
                        $studentsData = $this->formatStudentsWithPaymentInfo($newStudents);
                        $duplicates[] = [
                            'match_criteria' => 'Email: ' . $email,
                            'students' => $studentsData,
                        ];
                    }
                }
            }

            // Group by registration number
            $byRegNumber = $allStudents->whereNotNull('reg_number')->where('reg_number', '!=', '')
                ->groupBy(function ($student) {
                    return strtolower(trim($student->reg_number));
                });
            foreach ($byRegNumber as $regNumber => $students) {
                if ($students->count() > 1) {
                    $existingIds = collect($duplicates)->pluck('students')->flatten()->pluck('id')->toArray();
                    $newStudents = $students->whereNotIn('id', $existingIds);
                    if ($newStudents->count() > 1) {
                        $studentsData = $this->formatStudentsWithPaymentInfo($newStudents);
                        $duplicates[] = [
                            'match_criteria' => 'Reg Number: ' . $regNumber,
                            'students' => $studentsData,
                        ];
                    }
                }
            }

            return response()->json([
                'success' => true,
                'duplicates' => $duplicates,
            ]);

        } catch (\Exception $e) {
            \Log::error('findDuplicateStudents error', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Format students with payment information
     */
    private function formatStudentsWithPaymentInfo($students)
    {
        return $students->map(function ($student) {
            $totalPaid = \App\Models\StudentTransaction::where('student_id', $student->id)
                ->whereIn('status', ['successful', 'paid', 'completed'])
                ->sum('amount');

            return [
                'id' => $student->id,
                'reg_number' => $student->reg_number,
                'full_name' => $student->full_name,
                'email' => $student->email,
                'phone' => $student->phone,
                'branch' => $student->branch ? ['id' => $student->branch->id, 'name' => $student->branch->name] : null,
                'course' => $student->course ? ['id' => $student->course->id, 'course_name' => $student->course->course_name] : null,
                'total_paid' => (float) $totalPaid,
                'created_at' => $student->created_at ? $student->created_at->format('Y-m-d H:i:s') : null,
            ];
        })->values()->toArray();
    }

    /**
     * Delete a student record and all related data
     */
    public function deleteStudent(Request $request)
    {
        try {
            $request->validate([
                'student_id' => 'required|exists:students,id',
            ]);

            $student = \App\Models\Student::findOrFail($request->student_id);

            // Use database transaction for safe deletion
            \DB::beginTransaction();

            try {
                // Log what we're about to delete
                $transactionsCount = \App\Models\StudentTransaction::where('student_id', $student->id)->count();
                $marksCount = \App\Models\Mark::where('student_id', $student->id)->count();
                $attendanceCount = \App\Models\Attendance::where('student_id', $student->id)->count();

                \Log::info('Deleting student with related records', [
                    'student_id' => $student->id,
                    'student_name' => $student->full_name,
                    'reg_number' => $student->reg_number,
                    'transactions_count' => $transactionsCount,
                    'marks_count' => $marksCount,
                    'attendance_count' => $attendanceCount,
                    'deleted_by' => auth('staff') ? auth('staff')->user()->id : (auth('accountant') ? auth('accountant')->user()->id : null),
                ]);

                // Delete payment transactions
                \App\Models\StudentTransaction::where('student_id', $student->id)->delete();

                // Delete marks
                \App\Models\Mark::where('student_id', $student->id)->delete();

                // Delete attendance records
                \App\Models\Attendance::where('student_id', $student->id)->delete();

                // Delete report cards
                \App\Models\ReportCard::where('student_id', $student->id)->delete();

                // Delete student card
                if ($student->studentCard) {
                    $student->studentCard->delete();
                }

                // Delete the student
                $student->delete();

                \DB::commit();

                $message = "Student deleted successfully. ";
                if ($transactionsCount > 0) {
                    $message .= "Removed {$transactionsCount} payment transaction(s). ";
                }
                if ($marksCount > 0) {
                    $message .= "Removed {$marksCount} mark(s). ";
                }
                if ($attendanceCount > 0) {
                    $message .= "Removed {$attendanceCount} attendance record(s). ";
                }

                return response()->json([
                    'success' => true,
                    'message' => $message,
                ]);

            } catch (\Exception $e) {
                \DB::rollBack();
                throw $e;
            }

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $e->errors(),
            ], 422);

        } catch (\Exception $e) {
            \Log::error('deleteStudent error', [
                'student_id' => $request->student_id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get scholarship students (students with discount > 0)
     */
    public function scholarshipStudents(Request $request)
    {
        try {
            $branchId = $request->get('branch_id');
            $academicYearId = $request->get('academic_year_id');
            $discountFilter = $request->get('discount_filter'); // 'all', 'partial', 'full'

            $query = \App\Models\Student::with(['branch', 'course', 'academicYear'])
                ->where('discount', '>', 0);

            if ($branchId) {
                $query->where('branch_id', $branchId);
            }

            if ($academicYearId) {
                $query->where('academic_year_id', $academicYearId);
            }

            if ($discountFilter === 'partial') {
                $query->where('discount', '>', 0)->where('discount', '<', 100);
            } elseif ($discountFilter === 'full') {
                $query->where('discount', '>=', 100);
            }

            $students = $query->orderBy('discount', 'desc')->get();

            // Calculate payment info for each student
            $studentsWithInfo = $students->map(function ($student) {
                $totalPaid = \App\Models\StudentTransaction::where('student_id', $student->id)
                    ->whereIn('status', ['successful', 'paid', 'completed'])
                    ->sum('amount');

                // Get expected fees based on discount
                $course = $student->course;
                $expectedFees = 0;
                if ($course) {
                    $term = \App\Models\Term::where('academic_year_id', $student->academic_year_id)
                        ->where('start_date', '<=', now())
                        ->where('end_date', '>=', now())
                        ->first();

                    if ($term) {
                        $termFees = $course->getFeesForTermAndBranch($term->id, $student->branch_id);
                        if ($termFees) {
                            $discountPct = (float) ($student->discount ?? 0);
                            $tuition = (float) ($termFees->tuition_fee ?? 0);
                            $practical = (float) ($termFees->practical_fee ?? 0);
                            $trip = (float) ($termFees->trip_fee ?? 0);
                            $registration = (float) ($termFees->registration_fee ?? 0);

                            if ($discountPct >= 100) {
                                $netTuition = 0;
                                $netPractical = 0;
                                $netTrip = $trip;
                            } elseif ($discountPct > 0) {
                                $netTuition = $tuition - ($tuition * ($discountPct / 100));
                                $netPractical = $practical;
                                $netTrip = $trip;
                            } else {
                                $netTuition = $tuition;
                                $netPractical = $practical;
                                $netTrip = $trip;
                            }

                            $expectedFees = $registration + $netTuition + $netPractical + $netTrip + 2000; // + student card fee
                        }
                    }
                }

                return [
                    'id' => $student->id,
                    'reg_number' => $student->reg_number,
                    'full_name' => $student->full_name,
                    'email' => $student->email,
                    'phone' => $student->phone,
                    'discount' => (float) $student->discount,
                    'branch' => $student->branch ? ['id' => $student->branch->id, 'name' => $student->branch->name] : null,
                    'course' => $student->course ? ['id' => $student->course->id, 'course_name' => $student->course->course_name] : null,
                    'academic_year' => $student->academicYear ? ['id' => $student->academicYear->id, 'year' => $student->academicYear->year] : null,
                    'total_paid' => (float) $totalPaid,
                    'expected_fees' => $expectedFees,
                    'remaining' => max(0, $expectedFees - $totalPaid),
                    'discount_type' => $student->discount >= 100 ? 'Full Scholarship' : 'Partial Scholarship',
                    'shift' => $student->shift,
                    'created_at' => $student->created_at ? $student->created_at->format('Y-m-d') : null,
                ];
            });

            return response()->json([
                'success' => true,
                'students' => $studentsWithInfo,
                'count' => $studentsWithInfo->count(),
            ]);

        } catch (\Exception $e) {
            \Log::error('scholarshipStudents error', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Export scholarship students to CSV
     */
    public function exportScholarshipStudents(Request $request)
    {
        try {
            $branchId = $request->get('branch_id');
            $academicYearId = $request->get('academic_year_id');
            $discountFilter = $request->get('discount_filter');

            $query = \App\Models\Student::with(['branch', 'course', 'academicYear'])
                ->where('discount', '>', 0);

            if ($branchId) {
                $query->where('branch_id', $branchId);
            }

            if ($academicYearId) {
                $query->where('academic_year_id', $academicYearId);
            }

            if ($discountFilter === 'partial') {
                $query->where('discount', '>', 0)->where('discount', '<', 100);
            } elseif ($discountFilter === 'full') {
                $query->where('discount', '>=', 100);
            }

            $students = $query->orderBy('discount', 'desc')->get();

            $filename = 'scholarship_students_' . date('Y-m-d') . '.csv';
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ];

            $callback = function() use ($students) {
                $file = fopen('php://output', 'w');
                fputcsv($file, ['Reg Number', 'Full Name', 'Email', 'Phone', 'Branch', 'Course', 'Discount %', 'Type', 'Expected Fees (RWF)', 'Paid (RWF)', 'Remaining (RWF)', 'Shift', 'Created At']);

                foreach ($students as $student) {
                    $totalPaid = \App\Models\StudentTransaction::where('student_id', $student->id)
                        ->whereIn('status', ['successful', 'paid', 'completed'])
                        ->sum('amount');

                    $course = $student->course;
                    $expectedFees = 0;
                    if ($course) {
                        $term = \App\Models\Term::where('academic_year_id', $student->academic_year_id)
                            ->where('start_date', '<=', now())
                            ->where('end_date', '>=', now())
                            ->first();

                        if ($term) {
                            $termFees = $course->getFeesForTermAndBranch($term->id, $student->branch_id);
                            if ($termFees) {
                                $discountPct = (float) ($student->discount ?? 0);
                                $tuition = (float) ($termFees->tuition_fee ?? 0);
                                $practical = (float) ($termFees->practical_fee ?? 0);
                                $trip = (float) ($termFees->trip_fee ?? 0);
                                $registration = (float) ($termFees->registration_fee ?? 0);

                                if ($discountPct >= 100) {
                                    $netTuition = 0;
                                    $netPractical = 0;
                                    $netTrip = $trip;
                                } elseif ($discountPct > 0) {
                                    $netTuition = $tuition - ($tuition * ($discountPct / 100));
                                    $netPractical = $practical;
                                    $netTrip = $trip;
                                } else {
                                    $netTuition = $tuition;
                                    $netPractical = $practical;
                                    $netTrip = $trip;
                                }

                                $expectedFees = $registration + $netTuition + $netPractical + $netTrip + 2000;
                            }
                        }
                    }

                    $discountType = $student->discount >= 100 ? 'Full Scholarship' : 'Partial Scholarship';
                    $remaining = max(0, $expectedFees - $totalPaid);

                    fputcsv($file, [
                        $student->reg_number ?? 'N/A',
                        $student->full_name,
                        $student->email ?? 'N/A',
                        $student->phone ?? 'N/A',
                        $student->branch->name ?? 'N/A',
                        $student->course->course_name ?? 'N/A',
                        number_format($student->discount, 2),
                        $discountType,
                        number_format($expectedFees, 0),
                        number_format($totalPaid, 0),
                        number_format($remaining, 0),
                        $student->shift ?? 'N/A',
                        $student->created_at ? $student->created_at->format('Y-m-d') : 'N/A',
                    ]);
                }

                fclose($file);
            };

            return response()->stream($callback, 200, $headers);

        } catch (\Exception $e) {
            \Log::error('exportScholarshipStudents error', [
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', 'Failed to export scholarship students: ' . $e->getMessage());
        }
    }

    /**
     * Update student's enrollment term
     */
    public function updateEnrollmentTerm(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'enrollment_term_id' => 'required|exists:terms,id',
        ]);

        $student = Student::findOrFail($request->student_id);
        $term = \App\Models\Term::findOrFail($request->enrollment_term_id);

        DB::beginTransaction();
        try {
            $student->enrollment_term_id = $term->id;
            $student->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Student enrollment term updated successfully.',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to update enrollment term: ' . $e->getMessage(),
            ], 500);
        }
    }
}
