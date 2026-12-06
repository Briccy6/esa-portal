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
        $request->validate([
            'search' => ['nullable', 'string', 'max:120'],
        ]);

        $query = Student::with([
            'course',
            'branch',
            'academicYear',
            'activeStudentCardActionNotice',
        ])
            ->whereDoesntHave('studentCard')
            ->orderBy('full_name');

        if ($request->filled('search')) {
            $search = trim($request->string('search')->toString());
            $query->where(function ($studentQuery) use ($search) {
                $studentQuery->where('full_name', 'like', '%' . $search . '%')
                    ->orWhere('reg_number', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        $students = $query->paginate(25)->withQueryString();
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
        $student->loadMissing(['course', 'branch', 'academicYear']);

        if ($student->studentCard()->exists()) {
            return back()->with('error', 'This student already has a generated card.');
        }

        $eligibility = $this->eligibilityService->check($student);
        if ($eligibility['eligible']) {
            return back()->with('error', 'This student is eligible for a card and does not need an action notice.');
        }

        $noticeState = DB::transaction(function () use ($student, $eligibility) {
            Student::query()->whereKey($student->id)->lockForUpdate()->firstOrFail();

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

            return $notice;
        });

        if (!filter_var($student->email, FILTER_VALIDATE_EMAIL)) {
            return back()->with(
                'warning',
                'The dashboard notice is saved, but no valid email address is recorded for this student.'
            );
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

            return back()->with(
                'warning',
                'The dashboard popup is saved, but the email could not be sent. Please retry after checking mail delivery.'
            );
        }

        try {
            $noticeState->forceFill(['email_sent_at' => now()])->save();
        } catch (Throwable $exception) {
            Log::error('Student card action email was sent but its delivery time could not be saved', [
                'student_id' => $student->id,
                'notice_id' => $noticeState->id,
                'error' => $exception->getMessage(),
            ]);

            return back()->with(
                'warning',
                'The dashboard popup and email were sent, but email delivery could not be recorded. Please check the email before sending another reminder.'
            );
        }

        return back()->with('success', 'The dashboard popup and email were sent to the student.');
    }
}
