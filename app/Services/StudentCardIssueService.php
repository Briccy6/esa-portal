<?php

namespace App\Services;

use App\Models\Student;
use App\Models\StudentCard;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use DomainException;
use Throwable;

class StudentCardIssueService
{
    public function __construct(
        private readonly StudentCardEligibilityService $eligibilityService
    ) {
    }

    public function issue(Student $student, string $actorName): StudentCard
    {
        $eligibility = $this->eligibilityService->check($student);
        if (!$eligibility['eligible']) {
            throw new DomainException($eligibility['message']);
        }

        if (StudentCard::where('student_id', $student->id)->exists()) {
            throw new DomainException('A student card has already been generated for this student.');
        }

        $student->loadMissing(['course', 'branch', 'academicYear']);

        $card = StudentCard::create([
            'student_id' => $student->id,
            'reg_number' => $student->reg_number,
            'course' => $student->course?->course_name ?? '',
            'branch' => $student->branch?->name ?? '',
            'passport_photo' => $this->storedPassportPhoto($student),
            'qr_code' => null,
            'verification_url' => null,
            'academic_year' => $student->academicYear?->year ?? (string) date('Y'),
            'card_generated_by' => $actorName,
            'generated_at' => now(),
        ]);

        try {
            $this->refreshVerificationQr($card);
        } catch (Throwable $exception) {
            $card->delete();
            throw $exception;
        }

        return $card->fresh('student');
    }

    public function refreshVerificationQr(StudentCard $card): void
    {
        $verificationUrl = URL::signedRoute(
            'public.student-card.verify',
            ['studentCard' => $card->id]
        );

        $qrSvg = \QrCode::size(220)
            ->margin(1)
            ->errorCorrection('H')
            ->encoding('UTF-8')
            ->generate($verificationUrl);

        $card->forceFill([
            'verification_url' => $verificationUrl,
            'qr_code' => 'data:image/svg+xml;base64,' . base64_encode((string) $qrSvg),
        ])->save();
    }

    private function storedPassportPhoto(Student $student): ?string
    {
        $photoValue = $student->passport_photo;
        if (!$photoValue) {
            return null;
        }

        if (str_starts_with($photoValue, 'data:image/')) {
            return $photoValue;
        }

        if (strlen($photoValue) < 500 && Storage::disk('public')->exists($photoValue)) {
            try {
                return base64_encode(Storage::disk('public')->get($photoValue));
            } catch (Throwable $exception) {
                Log::warning('Could not read passport photo for student card', [
                    'student_id' => $student->id,
                    'path' => $photoValue,
                    'error' => $exception->getMessage(),
                ]);

                return null;
            }
        }

        return strlen($photoValue) >= 500 ? $photoValue : null;
    }
}
