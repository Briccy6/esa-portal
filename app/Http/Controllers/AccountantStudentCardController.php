<?php

namespace App\Http\Controllers;

use App\Mail\StudentCardActionRequiredMail;
use App\Mail\StudentCardGeneratedMail;
use App\Models\Student;
use App\Models\StudentCardActionNotice;
use App\Services\StudentCardEligibilityService;
use App\Services\StudentCardIssueService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class AccountantStudentCardController extends Controller
{
    public function __construct(
        private readonly StudentCardEligibilityService $eligibilityService,
        private readonly StudentCardIssueService $issueService
    ) {
    }

    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:120'],
        ]);
        $search = isset($validated['search']) ? trim($validated['search']) : null;
        $students = $this->studentsWithoutCardQuery($search)
            ->with(['course', 'branch', 'academicYear', 'activeStudentCardActionNotice'])
            ->orderBy('full_name')
            ->paginate(25)
            ->withQueryString();
        $students->getCollection()->each(function (Student $student) {
            $student->setAttribute(
                'card_eligibility',
                $this->eligibilityService->check($student)
            );
        });

        $pageEligibility = $students->getCollection()->pluck('card_eligibility');
        $summary = [
            'eligible' => $pageEligibility->where('eligible', true)->count(),
            'profile_incomplete' => $pageEligibility->where('profile_complete', false)->count(),
            'payment_due' => $pageEligibility->where('payment_complete', false)->count(),
        ];

        return view('accountant.student-cards.index', compact('students', 'summary'));
    }

    public function generateEligible(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:120'],
        ]);
        $search = isset($validated['search']) ? trim($validated['search']) : null;
        $actor = auth('staff')->user() ?? auth('admin')->user();
        $actorName = $actor?->name ?? $actor?->email ?? 'accountant';
        $generated = 0;
        $notEligible = 0;
        $alreadyGenerated = 0;
        $failed = 0;
        $emailFailures = 0;

        $this->studentsWithoutCardQuery($search)
            ->with(['course', 'branch', 'academicYear'])
            ->chunkById(50, function ($students) use (
                $actorName,
                &$generated,
                &$notEligible,
                &$alreadyGenerated,
                &$failed,
                &$emailFailures
            ) {
                foreach ($students as $student) {
                    try {
                        if (!$this->eligibilityService->check($student)['eligible']) {
                            $notEligible++;
                            continue;
                        }
                    } catch (Throwable $exception) {
                        $failed++;
                        Log::error('Bulk student card eligibility check failed', [
                            'student_id' => $student->id,
                            'error' => $exception->getMessage(),
                        ]);
                        continue;
                    }

                    try {
                        $card = DB::transaction(function () use ($student, $actorName) {
                            $lockedStudent = Student::query()
                                ->whereKey($student->id)
                                ->lockForUpdate()
                                ->firstOrFail();

                            if ($lockedStudent->studentCard()->exists()) {
                                return null;
                            }

                            return $this->issueService->issue($lockedStudent, $actorName);
                        });
                    } catch (Throwable $exception) {
                        $failed++;
                        Log::error('Bulk student card issuance failed', [
                            'student_id' => $student->id,
                            'error' => $exception->getMessage(),
                        ]);
                        continue;
                    }

                    if (!$card) {
                        $alreadyGenerated++;
                        continue;
                    }

                    $generated++;

                    try {
                        StudentCardActionNotice::query()
                            ->where('student_id', $student->id)
                            ->whereNull('resolved_at')
                            ->update(['resolved_at' => now()]);
                    } catch (Throwable $exception) {
                        $failed++;
                        Log::error('Bulk student card notice resolution failed', [
                            'student_id' => $student->id,
                            'student_card_id' => $card->id,
                            'error' => $exception->getMessage(),
                        ]);
                    }

                    if (filter_var($student->email, FILTER_VALIDATE_EMAIL)) {
                        try {
                            Mail::to($student->email)->send(new StudentCardGeneratedMail([
                                'student_name' => $student->full_name,
                                'reg_number' => $student->reg_number,
                                'course' => $student->course?->course_name ?? '',
                                'branch' => $student->branch?->name ?? '',
                                'card_generated_date' => now()->format('F j, Y \a\t g:i A'),
                                'generated_by' => $actorName,
                            ]));
                        } catch (Throwable $exception) {
                            $emailFailures++;
                            Log::error('Bulk student card generated email could not be sent', [
                                'student_id' => $student->id,
                                'student_card_id' => $card->id,
                                'email' => $student->email,
                                'error' => $exception->getMessage(),
                            ]);
                        }
                    }
                }
            });

        $message = "{$generated} student card(s) generated.";
        if ($notEligible > 0) {
            $message .= " {$notEligible} student(s) were skipped because their requirements are incomplete.";
        }
        if ($alreadyGenerated > 0) {
            $message .= " {$alreadyGenerated} student(s) already had a card.";
        }
        if ($failed > 0) {
            $message .= " {$failed} operation(s) failed; check the application log.";
        }
        if ($emailFailures > 0) {
            $message .= " Card email failed for {$emailFailures} student(s).";
        }

        $hasWarnings = $failed > 0
            || $emailFailures > 0
            || ($generated === 0 && ($notEligible > 0 || $alreadyGenerated > 0));

        return redirect()
            ->route('staff.accountant.student-cards.index', array_filter(['search' => $search]))
            ->with($hasWarnings ? 'warning' : 'success', $message);
    }

    public function notifyPending(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:120'],
        ]);
        $search = isset($validated['search']) ? trim($validated['search']) : null;
        $counts = [
            'sent' => 0,
            'popup_only' => 0,
            'email_failed' => 0,
            'email_unrecorded' => 0,
            'skipped' => 0,
            'failed' => 0,
        ];

        $this->studentsWithoutCardQuery($search)
            ->with(['course', 'branch', 'academicYear'])
            ->chunkById(50, function ($students) use (&$counts) {
                foreach ($students as $student) {
                    try {
                        $result = $this->createStudentActionNotice($student);
                        if (array_key_exists($result['status'], $counts)) {
                            $counts[$result['status']]++;
                        } else {
                            $counts['skipped']++;
                        }
                    } catch (Throwable $exception) {
                        $counts['failed']++;
                        Log::error('Bulk student card reminder failed', [
                            'student_id' => $student->id,
                            'error' => $exception->getMessage(),
                        ]);
                    }
                }
            });

        $message = "Reminder results: {$counts['sent']} email(s) sent.";
        if ($counts['popup_only'] > 0) {
            $message .= " {$counts['popup_only']} dashboard notice(s) saved without a valid email address.";
        }
        if ($counts['email_failed'] > 0) {
            $message .= " {$counts['email_failed']} dashboard notice(s) saved, but email delivery failed.";
        }
        if ($counts['email_unrecorded'] > 0) {
            $message .= " {$counts['email_unrecorded']} email(s) were sent but could not be recorded; check before retrying.";
        }
        if ($counts['skipped'] > 0) {
            $message .= " {$counts['skipped']} student(s) were skipped because they are already issued or now eligible.";
        }
        if ($counts['failed'] > 0) {
            $message .= " {$counts['failed']} operation(s) failed; check the application log.";
        }

        $hasWarnings = $counts['popup_only'] > 0
            || $counts['email_failed'] > 0
            || $counts['email_unrecorded'] > 0
            || $counts['failed'] > 0;

        return redirect()
            ->route('staff.accountant.student-cards.index', array_filter(['search' => $search]))
            ->with($hasWarnings ? 'warning' : 'success', $message);
    }

    public function generate(Student $student)
    {
        $student->loadMissing(['course', 'branch', 'academicYear']);
        $eligibility = $this->eligibilityService->check($student);

        if (!$eligibility['eligible']) {
            return back()->with('error', $eligibility['message']);
        }

        $actor = auth('staff')->user() ?? auth('admin')->user();
        $actorName = $actor?->name ?? $actor?->email ?? 'accountant';

        try {
            $card = $this->issueService->issue($student, $actorName);
        } catch (\DomainException $exception) {
            return back()->with('error', $exception->getMessage());
        } catch (Throwable $exception) {
            Log::error('Accountant student card issuance failed', [
                'student_id' => $student->id,
                'error' => $exception->getMessage(),
            ]);

            return back()->with('error', 'The student card could not be generated. Please try again.');
        }

        StudentCardActionNotice::query()
            ->where('student_id', $student->id)
            ->whereNull('resolved_at')
            ->update(['resolved_at' => now()]);

        if (filter_var($student->email, FILTER_VALIDATE_EMAIL)) {
            try {
                Mail::to($student->email)->send(new StudentCardGeneratedMail([
                    'student_name' => $student->full_name,
                    'reg_number' => $student->reg_number,
                    'course' => $student->course?->course_name ?? '',
                    'branch' => $student->branch?->name ?? '',
                    'card_generated_date' => now()->format('F j, Y \a\t g:i A'),
                    'generated_by' => $actorName,
                ]));
            } catch (Throwable $exception) {
                Log::error('Student card generated email could not be sent', [
                    'student_id' => $student->id,
                    'student_card_id' => $card->id,
                    'email' => $student->email,
                    'error' => $exception->getMessage(),
                ]);

                return redirect()
                    ->route('staff.accountant.student-cards.index')
                    ->with('warning', 'The card was generated, but the student email could not be sent.');
            }
        }

        return redirect()
            ->route('staff.accountant.student-cards.index')
            ->with('success', 'Student card generated successfully.');
    }

    public function notify(Student $student)
    {
        $result = $this->createStudentActionNotice($student);
        if ($result['status'] === 'already_issued') {
            return back()->with('error', 'This student already has a generated card.');
        }

        if ($result['status'] === 'eligible') {
            return back()->with('error', 'This student is eligible for a card and does not need an action notice.');
        }

        if ($result['status'] === 'popup_only') {
            return back()->with(
                'warning',
                'The dashboard notice is saved, but no valid email address is recorded for this student.'
            );
        }

        if ($result['status'] === 'email_failed') {
            return back()->with(
                'warning',
                'The dashboard popup is saved, but the email could not be sent. Please retry after checking mail delivery.'
            );
        }

        if ($result['status'] === 'email_unrecorded') {
            return back()->with(
                'warning',
                'The dashboard popup and email were sent, but email delivery could not be recorded. Please check the email before sending another reminder.'
            );
        }

        return back()->with('success', 'The dashboard popup and email were sent to the student.');
    }

    private function studentsWithoutCardQuery(?string $search)
    {
        $query = Student::query()
            ->whereDoesntHave('studentCard');

        if ($search !== null && $search !== '') {
            $query->where(function ($studentQuery) use ($search) {
                $studentQuery->where('full_name', 'like', '%' . $search . '%')
                    ->orWhere('reg_number', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        return $query;
    }

    private function createStudentActionNotice(Student $student): array
    {
        $student->loadMissing(['course', 'branch', 'academicYear']);

        if ($student->studentCard()->exists()) {
            return ['status' => 'already_issued'];
        }

        $eligibility = $this->eligibilityService->check($student);
        if ($eligibility['eligible']) {
            return ['status' => 'eligible'];
        }

        $noticeResult = DB::transaction(function () use ($student) {
            $lockedStudent = Student::query()
                ->whereKey($student->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedStudent->studentCard()->exists()) {
                return ['status' => 'already_issued'];
            }

            $eligibility = $this->eligibilityService->check($lockedStudent);
            if ($eligibility['eligible']) {
                return ['status' => 'eligible'];
            }

            $notice = StudentCardActionNotice::query()
                ->where('student_id', $student->id)
                ->whereNull('resolved_at')
                ->latest('id')
                ->lockForUpdate()
                ->first();

            $missingFields = array_values($eligibility['missing_profile_fields']);
            $changed = !$notice
                || $notice->reason !== $eligibility['reason']
                || ($notice->missing_profile_fields ?? []) !== $missingFields
                || abs((float) $notice->amount_due - $eligibility['amount_due']) > 0.01;

            if (!$notice) {
                $notice = new StudentCardActionNotice([
                    'student_id' => $student->id,
                ]);
            }

            $notice->fill([
                'reason' => $eligibility['reason'],
                'missing_profile_fields' => $missingFields,
                'amount_due' => $eligibility['amount_due'],
            ]);

            if ($changed) {
                $notice->email_sent_at = null;
            }

            $notice->save();

            return ['status' => 'notice_saved', 'notice' => $notice];
        });

        if ($noticeResult['status'] !== 'notice_saved') {
            return ['status' => $noticeResult['status']];
        }

        $noticeState = $noticeResult['notice'];
        if (!filter_var($student->email, FILTER_VALIDATE_EMAIL)) {
            return ['status' => 'popup_only'];
        }

        try {
            Mail::to($student->email)->send(
                new StudentCardActionRequiredMail($student, $noticeState)
            );
        } catch (Throwable $exception) {
            Log::error('Student card action email could not be sent', [
                'student_id' => $student->id,
                'notice_id' => $noticeState->id,
                'email' => $student->email,
                'error' => $exception->getMessage(),
            ]);

            return ['status' => 'email_failed'];
        }

        try {
            $noticeState->forceFill(['email_sent_at' => now()])->save();
        } catch (Throwable $exception) {
            Log::error('Student card action email was sent but its delivery time could not be saved', [
                'student_id' => $student->id,
                'notice_id' => $noticeState->id,
                'error' => $exception->getMessage(),
            ]);

            return ['status' => 'email_unrecorded'];
        }

        return ['status' => 'sent'];
    }
}
