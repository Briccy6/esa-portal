@extends('staff.partials.sidebar_sec')

@section('title', 'Student Card Eligibility')

@include('accountant.partials.theme')

@section('content')
<style>
    .card-eligibility-page {
        --card-ink: #17243b;
        --card-muted: #748094;
        --card-accent: #d26c4f;
        max-width: 1480px;
        margin: 0 auto;
        color: var(--card-ink);
    }
    .card-eligibility-hero {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 1.5rem;
        padding: clamp(1.35rem, 3.5vw, 2.2rem);
        margin-bottom: 1.15rem;
        border-radius: 20px;
        background:
            radial-gradient(circle at 85% 12%, rgba(210,108,79,.2), transparent 25%),
            linear-gradient(125deg, #14233a, #1b3851 72%, #22545b 120%);
        color: #fff;
        box-shadow: 0 16px 34px rgba(23,36,59,.14);
    }
    .card-eligibility-eyebrow { display: block; margin-bottom: .55rem; color: #efb69f; font-size: .66rem; font-weight: 800; letter-spacing: .14em; text-transform: uppercase; }
    .card-eligibility-hero h1 { margin: 0; color: #fff; font-size: clamp(1.5rem, 3vw, 2.1rem); font-weight: 800; letter-spacing: -.035em; }
    .card-eligibility-hero p { max-width: 650px; margin: .5rem 0 0; color: rgba(242,246,250,.75); font-size: .84rem; }
    .card-eligibility-total { min-width: 132px; padding: .8rem 1rem; border: 1px solid rgba(255,255,255,.15); border-radius: 11px; background: rgba(255,255,255,.075); }
    .card-eligibility-total strong { display: block; color: #fff; font-size: 1.45rem; font-weight: 800; font-variant-numeric: tabular-nums; }
    .card-eligibility-total span { display: block; margin-top: .2rem; color: rgba(242,246,250,.72); font-size: .68rem; font-weight: 700; }
    .card-eligibility-stats { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: .75rem; margin-bottom: 1rem; }
    .card-eligibility-stat { display: flex; align-items: center; gap: .8rem; min-width: 0; padding: .9rem 1rem; border: 1px solid #e6e9ee; border-radius: 13px; background: #fff; box-shadow: 0 5px 18px rgba(23,36,59,.035); }
    .card-eligibility-stat__icon { display: grid; width: 38px; height: 38px; flex: 0 0 38px; place-items: center; border-radius: 11px; background: #edf6f3; color: #26734b; }
    .card-eligibility-stat--profile .card-eligibility-stat__icon { background: #fff4e8; color: #a76b18; }
    .card-eligibility-stat--payment .card-eligibility-stat__icon { background: #eff3fb; color: #315d9c; }
    .card-eligibility-stat strong { display: block; color: var(--card-ink); font-size: 1.15rem; line-height: 1.1; }
    .card-eligibility-stat span { display: block; margin-top: .2rem; color: var(--card-muted); font-size: .68rem; font-weight: 700; }
    .card-eligibility-toolbar { display: flex; flex-direction: column; gap: .75rem; padding: .9rem 1rem; margin-bottom: .8rem; border: 1px solid #e6e9ee; border-radius: 13px; background: #fff; }
    .card-eligibility-toolbar__main { display: flex; align-items: center; justify-content: space-between; gap: 1rem; }
    .card-eligibility-search { display: flex; width: min(100%, 520px); gap: .5rem; }
    .card-eligibility-search .form-control { min-height: 42px; border-color: #dfe4eb; border-radius: 9px; font-size: .82rem; }
    .card-eligibility-search .btn { min-height: 42px; padding: .55rem .85rem; border-radius: 9px; background: #205f62; color: #fff; font-size: .76rem; font-weight: 800; }
    .card-eligibility-count { color: var(--card-muted); font-size: .72rem; white-space: nowrap; }
    .card-eligibility-bulk { display: flex; align-items: center; justify-content: space-between; gap: .75rem; padding-top: .75rem; border-top: 1px solid #edf0f3; }
    .card-eligibility-bulk__note { color: var(--card-muted); font-size: .69rem; }
    .card-eligibility-bulk__actions { display: flex; flex-wrap: wrap; gap: .5rem; }
    .card-eligibility-bulk__actions .btn { min-height: 39px; border-radius: 8px; font-size: .7rem; font-weight: 800; }
    .card-eligibility-bulk__generate { background: #205f62; border-color: #205f62; color: #fff; }
    .card-eligibility-bulk__remind { border-color: #c97b48; color: #9a532b; }
    .card-eligibility-panel { overflow: hidden; border: 1px solid #e6e9ee; border-radius: 16px; background: #fff; box-shadow: 0 7px 24px rgba(23,36,59,.05); }
    .card-eligibility-table-wrap { overflow-x: auto; }
    .card-eligibility-table { width: 100%; margin: 0; border-collapse: separate; border-spacing: 0; }
    .card-eligibility-table th { padding: .75rem .85rem; border-bottom: 1px solid #e9edf1; background: #fbfcfd; color: #818b9b; font-size: .62rem; font-weight: 800; letter-spacing: .07em; text-align: left; text-transform: uppercase; white-space: nowrap; }
    .card-eligibility-table td { padding: .9rem .85rem; border-bottom: 1px solid #edf0f3; color: #48566c; font-size: .75rem; vertical-align: top; }
    .card-eligibility-table tbody tr:last-child td { border-bottom: 0; }
    .card-eligibility-student { min-width: 175px; }
    .card-eligibility-student strong { display: block; color: #22314a; font-size: .79rem; font-weight: 800; }
    .card-eligibility-student span, .card-eligibility-meta { display: block; margin-top: .2rem; color: #738096; font-size: .68rem; overflow-wrap: anywhere; }
    .card-eligibility-status { display: inline-flex; align-items: center; gap: .35rem; padding: .32rem .55rem; border-radius: 999px; font-size: .64rem; font-weight: 800; white-space: nowrap; }
    .card-eligibility-status--ready { background: #e7f5ed; color: #26734b; }
    .card-eligibility-status--blocked { background: #fff4dc; color: #97610d; }
    .card-eligibility-missing { max-width: 245px; margin: .4rem 0 0; padding-left: 1rem; color: #748094; font-size: .67rem; }
    .card-eligibility-missing li + li { margin-top: .15rem; }
    .card-eligibility-amount { color: #263650; font-variant-numeric: tabular-nums; white-space: nowrap; }
    .card-eligibility-amount--due { color: #a44f35; font-weight: 800; }
    .card-eligibility-action { min-width: 140px; }
    .card-eligibility-action .btn { min-height: 36px; border-radius: 8px; font-size: .68rem; font-weight: 800; white-space: nowrap; }
    .card-eligibility-action .btn-success { background: #205f62; border-color: #205f62; }
    .card-eligibility-notified { display: block; margin-top: .35rem; color: #748094; font-size: .64rem; }
    .card-eligibility-empty { padding: 3.5rem 1.25rem; text-align: center; }
    .card-eligibility-empty__icon { display: grid; width: 54px; height: 54px; place-items: center; margin: 0 auto .8rem; border: 1px solid #dfece7; border-radius: 16px; background: #f1f8f4; color: #37815e; font-size: 1.2rem; }
    .card-eligibility-empty h2 { margin: 0; color: var(--card-ink); font-size: 1.02rem; font-weight: 800; }
    .card-eligibility-empty p { max-width: 420px; margin: .4rem auto 0; color: var(--card-muted); font-size: .8rem; }
    .card-eligibility-pagination { padding: .85rem 1rem; border-top: 1px solid #edf0f3; }
    @media (max-width: 950px) {
        .card-eligibility-table thead { display: none; }
        .card-eligibility-table, .card-eligibility-table tbody, .card-eligibility-table tr, .card-eligibility-table td { display: block; width: 100%; }
        .card-eligibility-table tr { padding: .35rem .85rem; border-bottom: 1px solid #e9edf1; }
        .card-eligibility-table tbody tr:last-child { border-bottom: 0; }
        .card-eligibility-table td { display: grid; grid-template-columns: minmax(105px, 30%) minmax(0, 1fr); gap: .75rem; padding: .55rem 0; border: 0; }
        .card-eligibility-table td::before { content: attr(data-label); color: #818b9b; font-size: .61rem; font-weight: 800; letter-spacing: .05em; text-transform: uppercase; }
        .card-eligibility-action { min-width: 0; }
    }
    @media (max-width: 680px) {
        .card-eligibility-page { padding-right: .25rem; padding-left: .25rem; }
        .card-eligibility-hero { align-items: flex-start; flex-direction: column; padding: 1.2rem; border-radius: 16px; }
        .card-eligibility-total { display: flex; align-items: baseline; gap: .55rem; width: 100%; }
        .card-eligibility-total strong { font-size: 1.2rem; }
        .card-eligibility-total span { margin-top: 0; }
        .card-eligibility-stats { gap: .45rem; }
        .card-eligibility-stat { align-items: flex-start; flex-direction: column; gap: .5rem; padding: .65rem; }
        .card-eligibility-stat__icon { width: 32px; height: 32px; flex-basis: 32px; }
        .card-eligibility-stat strong { font-size: 1rem; }
        .card-eligibility-stat span { font-size: .62rem; }
        .card-eligibility-toolbar { gap: .65rem; padding: .75rem; }
        .card-eligibility-toolbar__main { align-items: stretch; flex-direction: column; gap: .55rem; }
        .card-eligibility-search { width: 100%; }
        .card-eligibility-count { text-align: left; }
        .card-eligibility-bulk { align-items: stretch; flex-direction: column; gap: .55rem; }
        .card-eligibility-bulk__actions { display: grid; grid-template-columns: 1fr; }
        .card-eligibility-bulk__actions .btn { width: 100%; }
        .card-eligibility-panel { border-radius: 13px; }
    }
    @media (max-width: 430px) {
        .card-eligibility-stats { grid-template-columns: 1fr; }
        .card-eligibility-stat { align-items: center; flex-direction: row; }
        .card-eligibility-table tr { padding-right: .7rem; padding-left: .7rem; }
        .card-eligibility-table td { grid-template-columns: 90px minmax(0, 1fr); gap: .5rem; }
        .card-eligibility-missing { max-width: 100%; }
    }
</style>

<main class="container-fluid py-4 card-eligibility-page">
    <header class="card-eligibility-hero">
        <div>
            <span class="card-eligibility-eyebrow">Finance workspace · Student identity</span>
            <h1>Student card eligibility</h1>
            <p>Review students without a card, confirm their profile and fee status, then issue a card or send a dashboard and email reminder.</p>
        </div>
        <div class="card-eligibility-total" aria-label="Students without a generated card">
            <strong>{{ number_format($students->total()) }}</strong>
            <span>Cards not generated</span>
        </div>
    </header>

    @foreach(['success' => 'success', 'warning' => 'warning', 'error' => 'danger'] as $messageKey => $alertType)
        @if(session($messageKey))
            <div class="alert alert-{{ $alertType }} alert-dismissible fade show" role="alert">
                {{ session($messageKey) }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
    @endforeach

    <section class="card-eligibility-stats" aria-label="Eligibility summary for this page">
        <div class="card-eligibility-stat">
            <span class="card-eligibility-stat__icon"><i class="fa-solid fa-id-card" aria-hidden="true"></i></span>
            <div><strong>{{ number_format($summary['eligible']) }}</strong><span>Ready to issue · this page</span></div>
        </div>
        <div class="card-eligibility-stat card-eligibility-stat--profile">
            <span class="card-eligibility-stat__icon"><i class="fa-solid fa-user-pen" aria-hidden="true"></i></span>
            <div><strong>{{ number_format($summary['profile_incomplete']) }}</strong><span>Profile incomplete · this page</span></div>
        </div>
        <div class="card-eligibility-stat card-eligibility-stat--payment">
            <span class="card-eligibility-stat__icon"><i class="fa-solid fa-receipt" aria-hidden="true"></i></span>
            <div><strong>{{ number_format($summary['payment_due']) }}</strong><span>Fee outstanding · this page</span></div>
        </div>
    </section>

    <section class="card-eligibility-toolbar" aria-label="Search and bulk actions for unissued student cards">
        <div class="card-eligibility-toolbar__main">
            <form class="card-eligibility-search" method="GET" action="{{ route('staff.accountant.student-cards.index') }}">
                <label class="visually-hidden" for="cardStudentSearch">Search by name, registration number, or email</label>
                <input id="cardStudentSearch" class="form-control" type="search" name="search"
                       value="{{ request('search') }}" placeholder="Name, registration number, or email">
                <button type="submit" class="btn"><i class="fa-solid fa-magnifying-glass me-1" aria-hidden="true"></i>Search</button>
            </form>
            <span class="card-eligibility-count">Showing {{ $students->firstItem() ?? 0 }}–{{ $students->lastItem() ?? 0 }} of {{ number_format($students->total()) }}</span>
        </div>
        <div class="card-eligibility-bulk">
            <span class="card-eligibility-bulk__note">Actions apply to all matching students across every page.</span>
            <div class="card-eligibility-bulk__actions">
                <form method="POST" action="{{ route('staff.accountant.student-cards.generate-eligible') }}"
                      onsubmit="return confirm('Generate cards for all eligible students without a card across every page? Students with incomplete profiles or unpaid fees will be skipped.')">
                    @csrf
                    @if(request('search'))
                        <input type="hidden" name="search" value="{{ request('search') }}">
                    @endif
                    <button type="submit" class="btn card-eligibility-bulk__generate">
                        <i class="fa-solid fa-id-card me-1" aria-hidden="true"></i>Generate all eligible cards
                    </button>
                </form>
                <form method="POST" action="{{ route('staff.accountant.student-cards.notify-pending') }}"
                      onsubmit="return confirm('Send a dashboard reminder and email to every matching student who still has an incomplete profile or card-fee balance? This applies across every page.')">
                    @csrf
                    @if(request('search'))
                        <input type="hidden" name="search" value="{{ request('search') }}">
                    @endif
                    <button type="submit" class="btn btn-outline-secondary card-eligibility-bulk__remind">
                        <i class="fa-solid fa-paper-plane me-1" aria-hidden="true"></i>Remind all students with pending requirements
                    </button>
                </form>
            </div>
        </div>
    </section>

    <section class="card-eligibility-panel" aria-label="Students awaiting card issuance">
        @if($students->isEmpty())
            <div class="card-eligibility-empty">
                <span class="card-eligibility-empty__icon"><i class="fa-solid fa-circle-check" aria-hidden="true"></i></span>
                <h2>{{ request('search') ? 'No matching students' : 'All student cards are up to date' }}</h2>
                <p>{{ request('search') ? 'Try another name, registration number, or email address.' : 'There are no students waiting for a card right now.' }}</p>
            </div>
        @else
            <div class="card-eligibility-table-wrap">
                <table class="card-eligibility-table">
                    <thead>
                        <tr>
                            <th scope="col">Student</th>
                            <th scope="col">Course and branch</th>
                            <th scope="col">Profile</th>
                            <th scope="col">Card fee</th>
                            <th scope="col">Eligibility</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $student)
                            @php
                                $eligibility = $student->card_eligibility;
                                $notice = $student->activeStudentCardActionNotice;
                            @endphp
                            <tr>
                                <td data-label="Student">
                                    <div class="card-eligibility-student">
                                        <strong>{{ $student->full_name }}</strong>
                                        <span>{{ $student->reg_number ?: 'No registration number' }}</span>
                                        <span>{{ $student->email ?: 'No email address' }}</span>
                                    </div>
                                </td>
                                <td data-label="Course and branch">
                                    <span>{{ $student->course?->course_name ?? 'Course not assigned' }}</span>
                                    <span class="card-eligibility-meta">{{ $student->branch?->name ?? 'Branch not assigned' }} · {{ $student->academicYear?->year ?? 'Academic year not assigned' }}</span>
                                </td>
                                <td data-label="Profile">
                                    @if($eligibility['profile_complete'])
                                        <span class="card-eligibility-status card-eligibility-status--ready"><i class="fa-solid fa-check" aria-hidden="true"></i>Complete</span>
                                    @else
                                        <span class="card-eligibility-status card-eligibility-status--blocked"><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>Needs update</span>
                                        <ul class="card-eligibility-missing">
                                            @foreach($eligibility['missing_profile_fields'] as $field)
                                                <li>{{ $field }}</li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </td>
                                <td data-label="Card fee">
                                    <span class="card-eligibility-amount">Fee: {{ number_format($eligibility['card_fee'], 0) }} RWF</span>
                                    <span class="card-eligibility-meta">Paid: {{ number_format($eligibility['paid_amount'], 0) }} RWF</span>
                                    <span class="card-eligibility-amount {{ $eligibility['amount_due'] > 0 ? 'card-eligibility-amount--due' : '' }}">
                                        Due: {{ number_format($eligibility['amount_due'], 0) }} RWF
                                    </span>
                                </td>
                                <td data-label="Eligibility">
                                    @if($eligibility['eligible'])
                                        <span class="card-eligibility-status card-eligibility-status--ready"><i class="fa-solid fa-check" aria-hidden="true"></i>Ready to issue</span>
                                    @else
                                        <span class="card-eligibility-status card-eligibility-status--blocked"><i class="fa-solid fa-lock" aria-hidden="true"></i>Requirements pending</span>
                                    @endif
                                </td>
                                <td data-label="Action">
                                    <div class="card-eligibility-action">
                                        @if($eligibility['eligible'])
                                            <form method="POST" action="{{ route('staff.accountant.student-cards.generate', $student) }}"
                                                  onsubmit="return confirm('Generate this student card now?')">
                                                @csrf
                                                <button type="submit" class="btn btn-success w-100">
                                                    <i class="fa-solid fa-id-card me-1" aria-hidden="true"></i>Generate card
                                                </button>
                                            </form>
                                        @else
                                            <form method="POST" action="{{ route('staff.accountant.student-cards.notify', $student) }}">
                                                @csrf
                                                <button type="submit" class="btn btn-outline-dark w-100">
                                                    <i class="fa-solid fa-paper-plane me-1" aria-hidden="true"></i>
                                                    {{ $notice?->email_sent_at ? 'Send reminder again' : 'Notify student' }}
                                                </button>
                                            </form>
                                            @if($notice)
                                                <span class="card-eligibility-notified">
                                                    Popup active · {{ $notice->email_sent_at ? 'Email sent ' . $notice->email_sent_at->diffForHumans() : 'Email not sent' }}
                                                </span>
                                            @endif
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($students->hasPages())
                <div class="card-eligibility-pagination">{{ $students->links() }}</div>
            @endif
        @endif
    </section>
</main>
@endsection
