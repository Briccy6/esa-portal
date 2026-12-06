<?php

namespace App\Services;

use App\Models\Student;
use App\Models\StudentTransaction;

class StudentCardEligibilityService
{
    public function check(Student $student): array
    {
        $student->loadMissing('course');

        $missingProfileFields = $student->missingProfileFields();
        $cardFee = $student->course
            ? (float) $student->course->getFeeSnapshotForBranchAndAcademicYear(
                $student->branch_id,
                $student->academic_year_id
            )->student_card_fee
            : 2000.0;

        $paidQuery = StudentTransaction::query()
            ->where('student_id', $student->id)
            ->where('type', 'student_card')
            ->whereIn('status', ['successful', 'paid']);

        if ($student->academic_year_id) {
            $paidQuery->whereHas('term', function ($query) use ($student) {
                $query->where('academic_year_id', $student->academic_year_id);
            });
            $paidAmount = round((float) $paidQuery->sum('amount'), 2);
        } else {
            $paidAmount = 0.0;
        }

        $amountDue = round(max(0, $cardFee - $paidAmount), 2);
        $profileComplete = $missingProfileFields === [];
        $paymentComplete = $amountDue <= 0;
        $reasons = [];

        if (!$profileComplete) {
            $reasons[] = 'profile';
        }

        if (!$paymentComplete) {
            $reasons[] = 'payment';
        }

        return [
            'eligible' => $profileComplete && $paymentComplete,
            'profile_complete' => $profileComplete,
            'payment_complete' => $paymentComplete,
            'missing_profile_fields' => $missingProfileFields,
            'card_fee' => $cardFee,
            'paid_amount' => $paidAmount,
            'amount_due' => $amountDue,
            'reason' => implode('_and_', $reasons),
            'message' => $this->eligibilityMessage($missingProfileFields, $amountDue),
        ];
    }

    private function eligibilityMessage(array $missingProfileFields, float $amountDue): string
    {
        $messages = [];

        if ($missingProfileFields !== []) {
            $messages[] = 'The student profile is incomplete.';
        }

        if ($amountDue > 0) {
            $messages[] = 'The student card fee has an outstanding balance of '
                . number_format($amountDue, 2) . ' RWF.';
        }

        return $messages === []
            ? 'The student meets the student card requirements.'
            : implode(' ', $messages);
    }
}
