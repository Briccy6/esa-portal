@extends('admin.layout')

@section('title', 'Marks Coverage Report')

@section('content')
<div class="container-fluid py-4">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="page-title">
                            <i class="bi bi-bar-chart-fill text-primary me-3"></i>
                            Marks Coverage Report
                        </h1>
                        <p class="page-subtitle">View which lessons have marks recorded (test/exam) and which are missing</p>
                    </div>
                    <div class="header-actions">
                        <a href="{{ route('admin.report') }}" class="btn btn-outline-secondary btn-lg">
                            <i class="bi bi-arrow-left me-2"></i>Back to Reports
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stats-card stats-primary">
                <div class="stats-icon">
                    <i class="bi bi-journal-bookmark"></i>
                </div>
                <div class="stats-content">
                    <h3 class="stats-number">{{ $totalLessons }}</h3>
                    <p class="stats-label">Total Lessons</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stats-card stats-success">
                <div class="stats-icon">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div class="stats-content">
                    <h3 class="stats-number">{{ $lessonsWithMarks }}</h3>
                    <p class="stats-label">With Marks</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stats-card stats-warning">
                <div class="stats-icon">
                    <i class="bi bi-exclamation-circle"></i>
                </div>
                <div class="stats-content">
                    <h3 class="stats-number">{{ $lessonsMissingMarks }}</h3>
                    <p class="stats-label">Missing Marks</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <div class="stats-card stats-info">
                <div class="stats-icon">
                    <i class="bi bi-percent"></i>
                </div>
                <div class="stats-content">
                    <h3 class="stats-number">{{ $coveragePercentage }}%</h3>
                    <p class="stats-label">Coverage</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="filters-card">
                <form method="GET" action="{{ route('admin.marks-coverage') }}">
                    <div class="row g-3">
                        <div class="col-md-2">
                            <label class="form-label">Branch</label>
                            <select name="branch_id" class="form-control search-input">
                                <option value="">All Branches</option>
                                @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}" @selected($branchId == $branch->id)>{{ $branch->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Course</label>
                            <select name="course_id" class="form-control search-input">
                                <option value="">All Courses</option>
                                @foreach($courses as $course)
                                    <option value="{{ $course->id }}" @selected($courseId == $course->id)>{{ $course->course_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Academic Year</label>
                            <select name="academic_year_id" class="form-control search-input">
                                <option value="">All Years</option>
                                @foreach($academicYears as $year)
                                    <option value="{{ $year->id }}" @selected($academicYearId == $year->id)>{{ $year->year }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Term</label>
                            <select name="term_id" class="form-control search-input">
                                <option value="">All Terms</option>
                                @foreach($terms as $term)
                                    <option value="{{ $term->id }}" @selected($termId == $term->id)>{{ $term->name }} ({{ $term->academicYear->year ?? '' }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">&nbsp;</label>
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-filter me-1"></i>Apply Filters
                            </button>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">&nbsp;</label>
                            <a href="{{ route('admin.marks-coverage') }}" class="btn btn-outline-secondary w-100">
                                <i class="bi bi-arrow-clockwise me-1"></i>Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Coverage Data -->
    <div class="row">
        <div class="col-12">
            @if(empty($coverageData))
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    No data found for the selected filters. Try adjusting your filters.
                </div>
            @else
                @foreach($coverageData as $termKey => $termData)
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="bi bi-calendar-event me-2"></i>
                                {{ $termData['term']->name }} - {{ $termData['term']->academicYear->year ?? 'Unknown Year' }}
                            </h5>
                        </div>
                        <div class="card-body">
                            @foreach($termData['courses'] as $courseKey => $courseData)
                                <div class="mb-4">
                                    <h6 class="text-primary mb-3">
                                        <i class="bi bi-book me-2"></i>{{ $courseData['course']->course_name }}
                                    </h6>
                                    @foreach($courseData['branches'] as $branchKey => $branchData)
                                        <div class="card mb-3">
                                            <div class="card-header py-2">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <span class="fw-semibold">
                                                        <i class="bi bi-building me-2"></i>{{ $branchData['branch']->name }}
                                                    </span>
                                                    <span class="badge bg-secondary">{{ count($branchData['lessons']) }} Lessons</span>
                                                </div>
                                            </div>
                                            <div class="card-body p-2">
                                                <div class="table-responsive">
                                                    <table class="table table-sm table-hover mb-0">
                                                        <thead>
                                                            <tr>
                                                                <th>Lesson</th>
                                                                <th>Teacher</th>
                                                                <th>Students</th>
                                                                <th>Test Marks</th>
                                                                <th>Exam Marks</th>
                                                                <th>Assignment Marks</th>
                                                                <th>Status</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach($branchData['lessons'] as $lessonKey => $lessonData)
                                                                <tr>
                                                                    <td>{{ $lessonData['lesson']->title }}</td>
                                                                    <td>
                                                                        @if(!empty($lessonData['teachers']))
                                                                            {{ collect($lessonData['teachers'])->pluck('teacher_name')->implode(', ') }}
                                                                        @else
                                                                            <span class="text-muted">Unassigned</span>
                                                                        @endif
                                                                    </td>
                                                                    <td>{{ $lessonData['student_count'] }}</td>
                                                                    <td class="text-center">
                                                                        @if($lessonData['has_test_marks'])
                                                                            <span class="badge bg-success">
                                                                                <i class="bi bi-check"></i> Recorded
                                                                            </span>
                                                                        @else
                                                                            <span class="badge bg-danger">
                                                                                <i class="bi bi-x"></i> Missing
                                                                            </span>
                                                                        @endif
                                                                    </td>
                                                                    <td class="text-center">
                                                                        @if($lessonData['has_exam_marks'])
                                                                            <span class="badge bg-success">
                                                                                <i class="bi bi-check"></i> Recorded
                                                                            </span>
                                                                        @else
                                                                            <span class="badge bg-danger">
                                                                                <i class="bi bi-x"></i> Missing
                                                                            </span>
                                                                        @endif
                                                                    </td>
                                                                    <td class="text-center">
                                                                        @if($lessonData['has_assignment_marks'])
                                                                            <span class="badge bg-success">
                                                                                <i class="bi bi-check"></i> Recorded
                                                                            </span>
                                                                        @else
                                                                            <span class="badge bg-secondary">
                                                                                <i class="bi bi-dash"></i> None
                                                                            </span>
                                                                        @endif
                                                                    </td>
                                                                    <td class="text-center">
                                                                        @if($lessonData['status'] === 'recorded')
                                                                            <span class="badge bg-success">Complete</span>
                                                                        @else
                                                                            <span class="badge bg-warning">Incomplete</span>
                                                                        @endif
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</div>
@endsection
