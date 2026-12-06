@extends('dos.layout')

@section('title', 'Marks Management')

@section('styles')
<style>
    .dos-marks-page {
        max-width: 1440px;
        margin: 0 auto;
        min-width: 0;
    }

    .dos-marks-heading {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 1rem;
    }

    .dos-marks-heading h1 {
        color: #172b4d;
        font-size: clamp(1.45rem, 3vw, 2rem);
        font-weight: 750;
        letter-spacing: -.035em;
    }

    .dos-marks-page .card:hover {
        transform: none;
    }

    .dos-marks-stat {
        min-height: 126px;
        border-radius: .9rem;
    }

    .dos-marks-stat .card-body {
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .marks-table-scroll {
        max-width: 100%;
        overscroll-behavior-inline: contain;
        -webkit-overflow-scrolling: touch;
    }

    .marks-table {
        min-width: 680px;
        margin-bottom: 0;
    }

    .marks-table th,
    .marks-table td {
        vertical-align: middle;
        white-space: nowrap;
    }

    .marks-table .mark-student-col {
        position: sticky;
        left: 0;
        width: 150px;
        min-width: 150px;
        max-width: 150px;
        z-index: 2;
        background: #fff;
    }

    .marks-table .mark-branch-col {
        min-width: 125px;
    }

    .marks-table thead .mark-student-col,
    .marks-table thead .mark-branch-col {
        z-index: 4;
        background: #212529;
    }

    .marks-scroll-note {
        color: #53677d;
        font-size: .82rem;
        padding: .65rem .85rem;
        margin: 0;
        background: #eff7f8;
        border-bottom: 1px solid #dcebed;
    }

    .dos-mark-sessions {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(min(100%, 480px), 1fr));
        gap: 1rem;
        padding: 1rem;
    }

    .dos-mark-session {
        min-width: 0;
        overflow: hidden;
        border: 1px solid #e1e8ef;
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 7px 22px rgba(20, 43, 69, .06);
    }

    .dos-mark-session__header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 1rem;
        padding: 1.1rem 1.15rem .95rem;
        border-bottom: 1px solid #edf1f5;
        background: linear-gradient(120deg, #fff, #f7fafc);
    }

    .dos-mark-session__copy { min-width: 0; }
    .dos-mark-session__eyebrow {
        margin: 0 0 .3rem;
        color: #718198;
        font-size: .67rem;
        font-weight: 800;
        letter-spacing: .1em;
        text-transform: uppercase;
    }

    .dos-mark-session__title {
        margin: 0;
        color: #172b4d;
        font-size: 1.05rem;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .dos-mark-session__meta {
        display: flex;
        flex-wrap: wrap;
        gap: .4rem .8rem;
        margin-top: .55rem;
        color: #5e6e82;
        font-size: .73rem;
    }

    .dos-mark-session__meta span { display: inline-flex; align-items: center; gap: .35rem; }
    .dos-mark-session__type {
        flex: 0 0 auto;
        padding: .38rem .6rem;
        border-radius: 999px;
        background: #eaf2ff;
        color: #2456a6;
        font-size: .68rem;
        font-weight: 800;
        text-transform: capitalize;
    }

    .dos-mark-session__summary {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .75rem;
        padding: .75rem 1.15rem;
        background: #fbfcfd;
    }

    .dos-mark-session__summary span {
        color: #718198;
        font-size: .7rem;
    }

    .dos-mark-session__summary strong {
        display: block;
        color: #223b5c;
        font-size: .9rem;
    }

    .dos-mark-session__records {
        margin: 0 1.15rem .9rem;
        border-top: 1px solid #edf1f5;
    }

    .dos-mark-session__records summary {
        padding: .7rem 0;
        color: #315b91;
        cursor: pointer;
        font-size: .76rem;
        font-weight: 750;
    }

    .dos-mark-session__student {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .75rem;
        padding: .6rem .7rem;
        border-top: 1px solid #f0f3f6;
    }

    .dos-mark-session__student-copy { min-width: 0; }
    .dos-mark-session__student-name {
        display: block;
        color: #25364b;
        font-size: .75rem;
        font-weight: 750;
        overflow-wrap: anywhere;
    }

    .dos-mark-session__student-id {
        display: block;
        margin-top: .1rem;
        color: #8995a5;
        font-size: .65rem;
    }

    .dos-mark-session__score {
        flex: 0 0 auto;
        color: #1d5e43;
        font-size: .78rem;
        font-weight: 850;
        font-variant-numeric: tabular-nums;
        text-align: right;
    }

    .dos-mark-session__score small {
        display: block;
        color: #8591a0;
        font-size: .62rem;
        font-weight: 650;
    }

    .dos-mark-session__actions {
        display: flex;
        flex-wrap: wrap;
        gap: .55rem;
        padding: .85rem 1.15rem 1rem;
        border-top: 1px solid #edf1f5;
    }

    .dos-mark-session__actions .btn { min-height: 40px; }

    @media (max-width: 575.98px) {
        .dos-marks-page.container-fluid {
            padding-left: .5rem;
            padding-right: .5rem;
        }

        .dos-marks-heading {
            flex-direction: column;
        }

        .dos-marks-heading .badge {
            white-space: normal;
        }

        .dos-marks-stat {
            min-height: 112px;
        }

        .dos-marks-page .card-body {
            padding: .9rem;
        }

        .dos-marks-page .modal-dialog {
            margin: .5rem;
        }

        .dos-marks-page .modal-footer {
            flex-wrap: wrap;
        }

        .dos-mark-sessions { grid-template-columns: minmax(0, 1fr); padding: .7rem; }
        .dos-mark-session__header { padding: .9rem; }
        .dos-mark-session__summary { padding: .65rem .9rem; }
        .dos-mark-session__records { margin-right: .9rem; margin-left: .9rem; }
        .dos-mark-session__actions { flex-direction: column; padding: .75rem .9rem .9rem; }
        .dos-mark-session__actions .btn,
        .dos-mark-session__actions form,
        .dos-mark-session__actions form .btn { width: 100%; }
    }
</style>
@endsection

@section('content')
<div class="container-fluid mt-4 dos-marks-page">
    <div class="row">
        <div class="col-12">
            <!-- Header Section -->
            <div class="dos-marks-heading mb-4">
                <div>
                    <h1 class="fw-bold mb-1">
                        <i class="fas fa-chart-line me-2 text-primary"></i>
                        Marks Management & Reports
                    </h1>
                    <p class="text-muted mb-0">View student marks, generate reports, and monitor academic performance</p>
                </div>
                <div>
                    <div class="badge bg-light text-dark fs-6">
                        <i class="fas fa-clipboard-check me-1 text-success"></i>
                        {{ $stats['total_marks'] }} Total Records
                    </div>
                </div>
            </div>

            <!-- Alert Messages -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Quick Stats Cards -->
            <div class="row mb-4">
                <div class="col-6 col-md-4 col-xl-2">
                    <div class="card border-0 bg-gradient-primary text-white">
                        <div class="card-body text-center">
                            <i class="fas fa-list-alt fs-2 mb-2"></i>
                            <h5 class="fw-bold">{{ $stats['total_marks'] }}</h5>
                            <small>Total Marks</small>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-xl-2">
                    <div class="card border-0 bg-gradient-info text-white">
                        <div class="card-body text-center">
                            <i class="fas fa-file-alt fs-2 mb-2"></i>
                            <h5 class="fw-bold">{{ $stats['exam_marks'] }}</h5>
                            <small>Exams</small>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-xl-2">
                    <div class="card border-0 bg-gradient-warning text-white">
                        <div class="card-body text-center">
                            <i class="fas fa-pencil-alt fs-2 mb-2"></i>
                            <h5 class="fw-bold">{{ $stats['test_marks'] }}</h5>
                            <small>Tests</small>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-xl-2">
                    <div class="card border-0 bg-gradient-success text-white">
                        <div class="card-body text-center">
                            <i class="fas fa-chart-bar fs-2 mb-2"></i>
                            <h5 class="fw-bold">{{ number_format($stats['average_score'], 1) }}</h5>
                            <small>Average Score</small>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-xl-2">
                    <div class="card border-0 bg-gradient-success text-white">
                        <div class="card-body text-center">
                            <i class="fas fa-arrow-up fs-2 mb-2"></i>
                            <h5 class="fw-bold">{{ $stats['highest_score'] }}</h5>
                            <small>Highest</small>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-xl-2">
                    <div class="card border-0 bg-gradient-danger text-white">
                        <div class="card-body text-center">
                            <i class="fas fa-arrow-down fs-2 mb-2"></i>
                            <h5 class="fw-bold">{{ $stats['lowest_score'] }}</h5>
                            <small>Lowest</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Search and Filter Section -->
            <div class="card shadow-sm mb-4">
                <div class="card-body py-3">
                    <form method="GET" action="{{ route('dos.marks.index') }}">
                        <div class="row g-2 align-items-center">
                            <div class="col-12 col-sm-6 col-xl-2">
                                <select name="course_id" class="form-select" id="courseFilter">
                                    <option value="">All Courses</option>
                                    @foreach($courses as $course)
                                        <option value="{{ $course->id }}" {{ request('course_id') == $course->id ? 'selected' : '' }}>
                                            {{ $course->course_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-sm-6 col-xl-2">
                                <select name="term_id" class="form-select" id="termFilter">
                                    <option value="">All Terms</option>
                                    @foreach($terms as $term)
                                        <option value="{{ $term->id }}" {{ request('term_id') == $term->id ? 'selected' : '' }}>
                                            {{ $term->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-sm-6 col-xl-2">
                                <select name="lesson_id" class="form-select" id="lessonFilter">
                                    <option value="">All Lessons</option>
                                    @foreach($lessons as $lesson)
                                        <option value="{{ $lesson->id }}" {{ request('lesson_id') == $lesson->id ? 'selected' : '' }}>
                                            {{ $lesson->title ?? $lesson->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-sm-6 col-xl-2">
                                <select name="branch_id" class="form-select" id="branchFilter">
                                    <option value="">All Branches</option>
                                    @foreach($branches as $branch)
                                        <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>
                                            {{ $branch->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-sm-6 col-xl-2">
                                <select name="assessment_type" class="form-select" id="assessmentFilter">
                                    <option value="">All Types</option>
                                    <option value="exam" {{ request('assessment_type') == 'exam' ? 'selected' : '' }}>Exams</option>
                                    <option value="test" {{ request('assessment_type') == 'test' ? 'selected' : '' }}>Tests</option>
                                    <option value="assignment" {{ request('assessment_type') == 'assignment' ? 'selected' : '' }}>Assignments</option>
                                </select>
                            </div>
                            <div class="col-12 col-sm-6 col-xl-2">
                                <select name="exam_id" class="form-select" id="examFilter">
                                    <option value="">All Exams</option>
                                    @foreach($exams as $exam)
                                        <option value="{{ $exam->id }}" {{ request('exam_id') == $exam->id ? 'selected' : '' }}>
                                            {{ $exam->title }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-sm-6 col-xl-2">
                                <input type="text" 
                                       name="student_search" 
                                       class="form-control"
                                       placeholder="Search student..."
                                       value="{{ request('student_search') }}">
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-12 text-end">
                                <button type="submit" class="btn btn-primary btn-sm">
                                    <i class="fas fa-filter me-1"></i> Apply Filters
                                </button>
                                <a href="{{ route('dos.marks.index') }}" class="btn btn-secondary btn-sm">
                                    <i class="fas fa-times me-1"></i> Clear
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <h6 class="text-dark fw-semibold mb-3">
                                <i class="fas fa-tools me-2"></i>Reports & Tools
                            </h6>
                            <div class="d-flex gap-2 flex-wrap">
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#studentReportModal">
                                    <i class="fas fa-user-graduate me-1"></i> Student Report
                                </button>
                                <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#classReportModal">
                                    <i class="fas fa-users me-1"></i> Class Report
                                </button>
                                <a href="{{ route('dos.report-cards.index') }}" class="btn btn-success">
                                    <i class="fas fa-id-card me-1"></i> View Report Cards
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <section class="card shadow-sm">
                <header class="card-header bg-gradient-primary text-white py-3">
                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
                        <div>
                            <h5 class="mb-1 fw-semibold"><i class="fas fa-layer-group me-2"></i>Lesson mark sessions</h5>
                            <small class="opacity-75">Each session is scoped to its course, branch, lesson, term and assessment date.</small>
                        </div>
                        <span class="badge bg-white text-primary">{{ $markSessions->count() }} sessions</span>
                    </div>
                </header>

                @if($markSessions->isNotEmpty())
                    <div class="dos-mark-sessions">
                        @foreach($markSessions as $session)
                            @php
                                $representative = $session['representative'];
                                $recordCount = $session['marks']->count();
                                $sessionType = $representative->assessment_type;
                                $dateLabel = $session['date']
                                    ? \Carbon\Carbon::parse($session['date'])->format('M d, Y')
                                    : 'Date not recorded';
                                $assessmentTitle = $sessionType === 'exam'
                                    ? ($representative->exam?->title ?? 'Exam')
                                    : ($sessionType === 'assignment'
                                        ? ($representative->assignment?->title ?? 'Assignment')
                                        : ucfirst($sessionType ?? 'Assessment'));
                            @endphp
                            <article class="dos-mark-session">
                                <header class="dos-mark-session__header">
                                    <div class="dos-mark-session__copy">
                                        <p class="dos-mark-session__eyebrow">
                                            {{ $representative->course?->course_name ?? 'Course not recorded' }}
                                            · {{ $representative->branch?->name ?? 'Branch not recorded' }}
                                        </p>
                                        <h3 class="dos-mark-session__title">{{ $representative->lesson?->title ?? 'Lesson not linked' }}</h3>
                                        <div class="dos-mark-session__meta">
                                            <span><i class="fas fa-calendar-alt" aria-hidden="true"></i>{{ $representative->term?->name ?? 'Term not recorded' }}</span>
                                            <span><i class="fas fa-clock" aria-hidden="true"></i>{{ $dateLabel }}</span>
                                            <span><i class="fas fa-clipboard-check" aria-hidden="true"></i>{{ $assessmentTitle }}</span>
                                        </div>
                                    </div>
                                    <span class="dos-mark-session__type">{{ $sessionType ?? 'Assessment' }}</span>
                                </header>

                                <div class="dos-mark-session__summary">
                                    <span><strong>{{ $recordCount }}</strong> student {{ $recordCount === 1 ? 'mark' : 'marks' }}</span>
                                    <span><strong>{{ number_format($session['average'], 1) }}%</strong> session average</span>
                                </div>

                                <details class="dos-mark-session__records">
                                    <summary>View recorded marks</summary>
                                    @foreach($session['marks'] as $record)
                                        @php
                                            $outOf = $record->marks_out_of ?? 100;
                                        @endphp
                                        <div class="dos-mark-session__student">
                                            <div class="dos-mark-session__student-copy">
                                                <span class="dos-mark-session__student-name">{{ $record->student?->full_name ?? 'Unknown student' }}</span>
                                                <span class="dos-mark-session__student-id">{{ $record->student?->reg_number ?? ('ID ' . $record->student_id) }}</span>
                                            </div>
                                            <span class="dos-mark-session__score">
                                                {{ $record->value ?? '-' }}/{{ $outOf }}
                                                <small>{{ number_format((float) $record->normalized_value, 1) }}%</small>
                                            </span>
                                        </div>
                                    @endforeach
                                </details>

                                <div class="dos-mark-session__actions">
                                    <a href="{{ route('dos.marks.show', $representative->id) }}" class="btn btn-primary">
                                        <i class="fas fa-pen-to-square me-1" aria-hidden="true"></i>Edit session marks
                                    </a>
                                    @if($representative->lesson_id && in_array($sessionType, ['test', 'exam', 'assignment'], true))
                                        <form method="POST" action="{{ route('dos.marks.bulk-delete') }}"
                                              onsubmit="return confirm('Delete {{ $recordCount }} {{ $recordCount === 1 ? 'mark' : 'marks' }} in this lesson session? This cannot be undone.');">
                                            @csrf
                                            <input type="hidden" name="scope" value="lesson_date">
                                            <input type="hidden" name="course_id" value="{{ $representative->course_id }}">
                                            <input type="hidden" name="branch_id" value="{{ $representative->branch_id }}">
                                            <input type="hidden" name="lesson_id" value="{{ $representative->lesson_id }}">
                                            <input type="hidden" name="term_id" value="{{ $representative->term_id }}">
                                            <input type="hidden" name="assessment_type" value="{{ $sessionType }}">
                                            @if($sessionType === 'test')
                                                <input type="hidden" name="test_date" value="{{ $representative->test_date }}">
                                            @elseif($sessionType === 'exam')
                                                <input type="hidden" name="exam_id" value="{{ $representative->exam_id }}">
                                                <input type="hidden" name="exam_date" value="{{ $representative->exam_date }}">
                                            @else
                                                <input type="hidden" name="assignment_id" value="{{ $representative->assignment_id }}">
                                                <input type="hidden" name="test_date" value="{{ $representative->test_date }}">
                                                <input type="hidden" name="exam_date" value="{{ $representative->exam_date }}">
                                            @endif
                                            <button type="submit" class="btn btn-outline-danger">
                                                <i class="fas fa-trash-alt me-1" aria-hidden="true"></i>Delete entire session
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5 px-3">
                        <i class="fas fa-folder-open fs-1 text-muted mb-3" aria-hidden="true"></i>
                        <h5 class="text-muted">No lesson marks found</h5>
                        <p class="text-muted mb-0">Adjust the filters or clear them to see other sessions.</p>
                    </div>
                @endif
            </section>

            <!-- Student Report Modal -->
            <div class="modal fade" id="studentReportModal" tabindex="-1" aria-labelledby="studentReportModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title" id="studentReportModalLabel">
                                <i class="fas fa-user-graduate me-2"></i>Generate Student Report
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('dos.marks.student-report') }}">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label">Student *</label>
                            <select name="student_id" class="form-select" required>
                                <option value="">Select Student</option>
                                @foreach(\App\Models\Student::orderBy('full_name')->get() as $student)
                                    <option value="{{ $student->id }}">{{ $student->full_name }} (ID: {{ $student->id }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Course (Optional)</label>
                            <select name="course_id" class="form-select">
                                <option value="">All Courses</option>
                                @foreach($courses as $course)
                                    <option value="{{ $course->id }}">{{ $course->course_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <label class="form-label">Term (Optional)</label>
                            <input type="text" name="term" class="form-control" placeholder="e.g., Term 1">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-file-alt me-1"></i> Generate Report
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Class Report Modal -->
<div class="modal fade" id="classReportModal" tabindex="-1" aria-labelledby="classReportModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title" id="classReportModalLabel">
                    <i class="fas fa-users me-2"></i>Generate Class Report
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('dos.marks.class-report') }}">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label">Course *</label>
                            <select name="course_id" class="form-select" required>
                                <option value="">Select Course</option>
                                @foreach($courses as $course)
                                    <option value="{{ $course->id }}">{{ $course->course_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Branch *</label>
                            <select name="branch_id" class="form-select" required>
                                <option value="">Select Branch</option>
                                @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <label class="form-label">Exam (Optional)</label>
                            <select name="exam_id" class="form-select">
                                <option value="">All Exams</option>
                                @foreach($exams as $exam)
                                    <option value="{{ $exam->id }}">{{ $exam->title }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-info">
                        <i class="fas fa-chart-bar me-1"></i> Generate Report
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Custom Styles -->
<style>
    .bg-gradient-primary {
        background: linear-gradient(135deg, #007bff, #0056b3);
    }
    
    .bg-gradient-info {
        background: linear-gradient(135deg, #17a2b8, #117a8b);
    }
    
    .bg-gradient-warning {
        background: linear-gradient(135deg, #ffc107, #e0a800);
    }
    
    .bg-gradient-success {
        background: linear-gradient(135deg, #28a745, #1e7e34);
    }
    
    .bg-gradient-danger {
        background: linear-gradient(135deg, #dc3545, #c82333);
    }
    
    .mark-row {
        transition: all 0.2s ease;
    }
    
    .mark-row:hover {
        background-color: #f8f9fa;
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    .score-value {
        font-size: 1.1rem;
    }
    
    @media (max-width: 768px) {
        .table-responsive {
            font-size: 0.875rem;
        }
        
        .btn-group .btn {
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
        }
        
        .badge {
            font-size: 0.75rem !important;
            padding: 0.25rem 0.5rem !important;
        }
    }
</style>

<!-- JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-close modals after form submission
    const forms = document.querySelectorAll('#studentReportModal form, #classReportModal form');
    forms.forEach(form => {
        form.addEventListener('submit', function() {
            const modal = this.closest('.modal');
            const modalInstance = bootstrap.Modal.getInstance(modal);
            modalInstance.hide();
        });
    });
});

function generateStudentReport(studentId) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '{{ route("dos.marks.student-report") }}';
    
    const csrfToken = document.createElement('input');
    csrfToken.type = 'hidden';
    csrfToken.name = '_token';
    csrfToken.value = '{{ csrf_token() }}';
    
    const studentInput = document.createElement('input');
    studentInput.type = 'hidden';
    studentInput.name = 'student_id';
    studentInput.value = studentId;
    
    form.appendChild(csrfToken);
    form.appendChild(studentInput);
    document.body.appendChild(form);
    form.submit();
}
</script>
@endsection

<style>
.mark-display {
    font-size: 0.85rem;
}

.badge-sm {
    font-size: 0.7rem;
    padding: 0.2rem 0.4rem;
}

.table th {
    vertical-align: middle;
}

.table td {
    vertical-align: middle;
}

.table-bordered {
    border: 1px solid #dee2e6;
}

.table-bordered th,
.table-bordered td {
    border: 1px solid #dee2e6;
}

.table-dark {
    background-color: #343a40 !important;
}

.table-dark th {
    border-color: #454d55 !important;
    color: #fff;
}
</style>
