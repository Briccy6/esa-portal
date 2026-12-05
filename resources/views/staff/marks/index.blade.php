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

            <!-- Main Table Card -->
            <div class="card shadow-sm">
                <div class="card-header bg-gradient-primary text-white py-3">
                    <h5 class="mb-0 fw-semibold">
                        <i class="fas fa-table me-2"></i>
                        Marks Records
                    </h5>
                </div>
                <div class="card-body p-0">
                    @if(count($groupedMarks) > 0 && count($students) > 0)
                        @foreach($groupedMarks as $courseId => $courseData)
                            <div class="p-3 border-bottom">
                                <h5 class="mb-0">
                                    <i class="fas fa-book me-2 text-primary"></i>
                                    {{ $courseData['name'] }}
                                </h5>
                            </div>

                            @foreach($courseData['terms'] as $termId => $termData)
                                <div class="p-3 bg-light border-bottom">
                                    <h6 class="mb-0">
                                        <i class="fas fa-calendar-alt me-2"></i>
                                        Term: {{ $termData['name'] }}
                                    </h6>
                                </div>

                                <div class="table-responsive">
                                    <p class="marks-scroll-note d-xxl-none">
                                        <i class="fas fa-arrows-left-right me-1" aria-hidden="true"></i>
                                        Swipe sideways to see every lesson and mark.
                                    </p>
                                    <div class="table-responsive marks-table-scroll" tabindex="0" role="region" aria-label="Marks table for {{ $termData['name'] }}">
                                    <table class="table table-bordered table-hover marks-table">
                                        <thead class="table-dark">
                                            <tr>
                                                <th rowspan="2" class="align-middle mark-student-col">Student Reg No</th>
                                                <th rowspan="2" class="align-middle mark-branch-col">Branch</th>
                                                @foreach($termData['lessons'] as $lessonId => $lessonData)
                                                    <th colspan="{{ count($lessonData['dates']) }}" class="text-center">
                                                        {{ $lessonData['title'] }}
                                                    </th>
                                                @endforeach
                                            </tr>
                                            <tr>
                                                @foreach($termData['lessons'] as $lessonId => $lessonData)
                                                    @foreach($lessonData['dates'] as $date => $dateMarks)
                                                        <th class="text-center" style="min-width: 170px;">
                                                            @if($date === 'no-date')
                                                                <small>No Date</small>
                                                            @else
                                                                <small>{{ \Carbon\Carbon::parse($date)->format('M d, Y') }}</small>
                                                            @endif
                                                        </th>
                                                    @endforeach
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($students as $studentId => $studentInfo)
                                                @if(($studentInfo['course'] ?? null) !== ($courseData['name'] ?? null))
                                                    @continue
                                                @endif
                                                <tr>
                                                    <td class="align-middle mark-student-col">
                                                        <strong>{{ $studentInfo['reg_number'] ?? $studentId }}</strong>
                                                    </td>
                                                    <td class="align-middle mark-branch-col">{{ $studentInfo['branch'] }}</td>

                                                    @foreach($termData['lessons'] as $lessonId => $lessonData)
                                                        @foreach($lessonData['dates'] as $date => $dateMarks)
                                                            <td class="text-center align-middle">
                                                                @if(isset($lessonData['students'][$studentId][$date]))
                                                                    @php
                                                                        $mark = $lessonData['students'][$studentId][$date];
                                                                        $outOf = $mark->assessment_type === 'test' ? ($mark->marks_out_of ?? 100) : 100;
                                                                        $originalMark = $mark->value . '/' . $outOf;
                                                                        $percentage = $mark->assessment_type === 'test'
                                                                            ? round(($mark->value / $outOf) * 100, 1)
                                                                            : $mark->value;
                                                                    @endphp

                                                                    <div class="fw-bold {{ $percentage >= 50 ? 'text-success' : 'text-danger' }}">
                                                                        {{ $percentage }}%
                                                                    </div>
                                                                    <small class="text-muted d-block">{{ $originalMark }}</small>
                                                                    <div class="mt-2 d-flex justify-content-center gap-1 flex-wrap">
                                                                        <button type="button"
                                                                                class="btn btn-sm btn-outline-primary"
                                                                                onclick="window.location='{{ route('dos.marks.show', $mark->id) }}'">
                                                                            Open
                                                                        </button>
                                                                        <form method="POST" action="{{ route('dos.marks.destroy', $mark->id) }}" onsubmit="return confirm('Delete this mark?')" style="display:inline;">
                                                                            @csrf
                                                                            @method('DELETE')
                                                                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                                                        </form>
                                                                    </div>
                                                                @else
                                                                    <span class="text-muted">-</span>
                                                                @endif
                                                            </td>
                                                        @endforeach
                                                    @endforeach
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    </div>
                                </div>
                            @endforeach
                        @endforeach
                        
                        <!-- Summary Statistics -->
                        <div class="row mt-4">
                            <div class="col-md-12">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h6 class="card-title mb-3">Summary Statistics</h6>
                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="text-center">
                                                    <h5 class="text-primary">{{ count($students) }}</h5>
                                                    <small class="text-muted">Total Students</small>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="text-center">
                                                    <h5 class="text-info">{{ count($groupedMarks) }}</h5>
                                                    <small class="text-muted">Total Lessons</small>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="text-center">
                                                    <h5 class="text-success">
                                                        @php
                                                            $totalDates = 0;
                                                            foreach($groupedMarks as $courseData) {
                                                                foreach(($courseData['terms'] ?? []) as $termData) {
                                                                    foreach(($termData['lessons'] ?? []) as $lessonData) {
                                                                        $totalDates += count($lessonData['dates'] ?? []);
                                                                    }
                                                                }
                                                            }
                                                        @endphp
                                                        {{ $totalDates }}
                                                    </h5>
                                                    <small class="text-muted">Total Test Dates</small>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="text-center">
                                                    <h5 class="text-warning">
                                                        @php
                                                            $totalMarks = 0;
                                                            foreach($students as $studentId => $studentInfo) {
                                                                foreach($groupedMarks as $courseData) {
                                                                    foreach(($courseData['terms'] ?? []) as $termData) {
                                                                        foreach(($termData['lessons'] ?? []) as $lessonData) {
                                                                            foreach(($lessonData['dates'] ?? []) as $date => $dateMarks) {
                                                                                if(isset($lessonData['students'][$studentId][$date])) {
                                                                                    $totalMarks++;
                                                                                }
                                                                            }
                                                                        }
                                                                    }
                                                                }
                                                            }
                                                        @endphp
                                                        {{ $totalMarks }}
                                                    </h5>
                                                    <small class="text-muted">Total Marks Recorded</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    
                    <!-- No Results Message -->
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-search fs-1 text-muted mb-3"></i>
                            <h5 class="text-muted">No marks found</h5>
                            <p class="text-muted mb-0">Try adjusting your search terms or filters</p>
                        </div>
                    @endif
                </div>
            </div>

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
