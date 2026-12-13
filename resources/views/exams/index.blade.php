@extends('admin.layout')

@section('title', 'Exams Management')

@section('styles')
<style>
.exams-dashboard {
    max-width: 1400px;
    margin: 0 auto;
    padding: 20px;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: white;
    border-radius: 15px;
    padding: 25px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    text-align: center;
    transition: all 0.3s ease;
    border-left: 4px solid #007bff;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
}

.stat-card.primary { border-left-color: #007bff; }
.stat-card.success { border-left-color: #28a745; }
.stat-card.warning { border-left-color: #ffc107; }
.stat-card.danger { border-left-color: #dc3545; }
.stat-card.info { border-left-color: #17a2b8; }

.stat-value {
    font-size: 36px;
    font-weight: bold;
    color: #495057;
    margin-bottom: 10px;
}

.stat-label {
    color: #6c757d;
    font-size: 14px;
}

.exam-table-wrap {
    overflow: visible;
    background: #fff;
    border: 1px solid #e8edf3;
    border-radius: 12px;
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
}

.exam-table-wrap .table {
    min-width: 900px;
}

.exam-table-wrap thead th {
    padding: 14px 16px;
    background: #f7f9fc;
    border-bottom: 1px solid #e8edf3;
    color: #64748b;
    font-size: 0.75rem;
    letter-spacing: 0.04em;
    text-transform: uppercase;
}

.exam-table-wrap tbody td {
    padding: 16px;
    border-color: #edf1f5;
}

.exam-table-wrap tbody tr {
    transition: background-color 0.15s ease;
}

.exam-table-wrap tbody tr:hover {
    background: #fafcff;
}

.exam-table-title {
    color: #172554;
    font-weight: 650;
    text-decoration: none;
}

.exam-table-title:hover {
    color: #2563eb;
}

.exam-contexts {
    min-width: 280px;
}

.exam-context-branch + .exam-context-branch {
    margin-top: 8px;
    padding-top: 8px;
    border-top: 1px solid #edf1f5;
}

.exam-context-branch strong {
    display: inline-flex;
    margin-bottom: 3px;
    color: #334155;
    font-size: 0.83rem;
}

.exam-context-branch .small {
    line-height: 1.45;
}

.exam-context-course {
    display: grid;
    grid-template-columns: minmax(75px, 0.4fr) minmax(110px, 1fr);
    gap: 8px;
    padding: 3px 0 3px 8px;
    color: #475569;
    font-size: 0.78rem;
}

.exam-context-course > span {
    font-weight: 600;
}

.exam-context-course small {
    color: #64748b;
    line-height: 1.4;
}

.branch-assignment-content {
    max-width: 650px;
}

.assignment-options {
    max-height: 190px;
    overflow-y: auto;
    padding: 10px 12px;
    border: 1px solid #dee2e6;
    border-radius: 6px;
}

.assignment-options .form-check + .form-check {
    margin-top: 6px;
}

/* Mobile Responsive Styles */
@media (max-width: 768px) {
    .exams-dashboard {
        padding: 1rem !important;
    }

    .stats-grid {
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 1rem !important;
        margin-bottom: 1.5rem !important;
    }
    
    .stat-card {
        padding: 1.5rem !important;
        border-radius: 0.75rem !important;
    }
    
    .stat-value {
        font-size: 1.75rem !important;
        margin-bottom: 0.5rem !important;
    }
    
    .stat-label {
        font-size: 0.875rem !important;
    }
    
    /* Mobile table styles */
    .table-responsive {
        font-size: 0.875rem !important;
    }
    
    .table th,
    .table td {
        padding: 0.5rem !important;
    }
    
    /* Mobile buttons */
    .btn {
        min-height: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 0.5rem;
    }
    
    .btn-group {
        flex-direction: column !important;
        width: 100% !important;
    }
    
    .btn-group .btn {
        margin-bottom: 0.5rem !important;
    }
}

@media (max-width: 640px) {
    .stats-grid {
        grid-template-columns: 1fr !important;
        gap: 0.75rem !important;
    }
    
    .stat-card {
        padding: 1rem !important;
    }
    
    .stat-value {
        font-size: 1.5rem !important;
    }
    
    .table-responsive {
        font-size: 0.8125rem !important;
    }
    
    .table th,
    .table td {
        padding: 0.375rem !important;
    }
}

/* Touch optimizations */
@media (hover: none) and (pointer: coarse) {
    .stat-card {
        cursor: pointer;
    }
    
    .btn {
        min-height: 44px;
        min-width: 44px;
    }
}

.exam-filters {
    background: white;
    border: 1px solid #e8edf3;
    border-radius: 14px;
    padding: 22px;
    margin-bottom: 20px;
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.045);
}

.exam-filters-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 18px;
}

.exam-filters-heading h3 {
    margin: 0;
    color: #172554;
    font-size: 1rem;
    font-weight: 700;
}

.exam-filters-heading p {
    margin: 4px 0 0;
    color: #64748b;
    font-size: 0.85rem;
}

.exam-filter-actions {
    display: flex;
    gap: 8px;
}

.exam-filter-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(175px, 1fr));
    gap: 14px;
    align-items: end;
}

.exam-filter-field .form-label {
    display: block;
    margin-bottom: 7px;
    color: #475569;
    font-size: 0.78rem;
    font-weight: 700;
}

.exam-search-input {
    position: relative;
}

.exam-search-input > i {
    position: absolute;
    top: 50%;
    left: 13px;
    z-index: 1;
    color: #94a3b8;
    transform: translateY(-50%);
}

.exam-search-input .form-control {
    min-height: 43px;
    padding-left: 36px;
    border-color: #dce3eb;
    border-radius: 9px;
}

.filter-multiselect {
    position: relative;
}

.filter-multiselect > summary {
    display: flex;
    min-height: 43px;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 9px 12px;
    border: 1px solid #dce3eb;
    border-radius: 9px;
    background: #fff;
    color: #334155;
    cursor: pointer;
    font-size: 0.875rem;
    list-style: none;
}

.filter-multiselect > summary::-webkit-details-marker {
    display: none;
}

.filter-multiselect > summary i {
    color: #94a3b8;
    font-size: 0.7rem;
}

.filter-multiselect[open] > summary {
    border-color: #93c5fd;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.filter-multiselect-options {
    position: absolute;
    top: calc(100% + 6px);
    left: 0;
    z-index: 30;
    display: grid;
    width: 100%;
    max-height: 240px;
    gap: 2px;
    overflow-y: auto;
    padding: 7px;
    border: 1px solid #dce3eb;
    border-radius: 10px;
    background: #fff;
    box-shadow: 0 12px 28px rgba(15, 23, 42, 0.14);
}

.filter-multiselect-options label {
    display: flex;
    align-items: flex-start;
    gap: 9px;
    padding: 8px;
    border-radius: 6px;
    color: #334155;
    cursor: pointer;
    font-size: 0.83rem;
}

.filter-multiselect-options label:hover {
    background: #f1f5f9;
}

.filter-multiselect-options input {
    flex: 0 0 auto;
    margin-top: 3px;
    accent-color: #2563eb;
}

.exam-card {
    background: white;
    border-radius: 10px;
    padding: 25px;
    margin-bottom: 20px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    border-left: 4px solid #dee2e6;
}

.exam-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
}

.exam-card.active { border-left-color: #28a745; }
.exam-card.inactive { border-left-color: #dc3545; }
.exam-card.scheduled { border-left-color: #ffc107; }

.exam-header {
    display: flex;
    justify-content: between;
    align-items: start;
    margin-bottom: 15px;
}

.exam-title {
    font-size: 20px;
    font-weight: 600;
    color: #495057;
    margin-bottom: 5px;
}

.exam-meta {
    color: #6c757d;
    font-size: 14px;
}

.exam-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
    gap: 15px;
    margin: 20px 0;
}

.exam-stat {
    text-align: center;
    padding: 10px;
    background: #f8f9fa;
    border-radius: 8px;
}

.exam-stat-value {
    font-size: 18px;
    font-weight: bold;
    color: #007bff;
}

.exam-stat-label {
    font-size: 12px;
    color: #6c757d;
    margin-top: 2px;
}

.exam-actions {
    display: flex;
    gap: 10px;
    margin-top: 15px;
    flex-wrap: wrap;
}

.btn-exam {
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 14px;
    transition: all 0.3s ease;
}

.btn-exam:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
}

.quick-actions {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 15px;
    padding: 30px;
    margin-bottom: 30px;
}

.quick-action-btn {
    background: rgba(255, 255, 255, 0.2);
    border: 2px solid rgba(255, 255, 255, 0.3);
    color: white;
    padding: 15px 25px;
    border-radius: 25px;
    text-decoration: none;
    display: inline-block;
    margin: 10px;
    transition: all 0.3s ease;
}

.quick-action-btn:hover {
    background: rgba(255, 255, 255, 0.3);
    transform: translateY(-2px);
    color: white;
}

.recent-activity {
    background: white;
    border-radius: 10px;
    padding: 25px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.activity-item {
    padding: 15px 0;
    border-bottom: 1px solid #f1f3f4;
    display: flex;
    align-items: center;
}

.activity-item:last-child {
    border-bottom: none;
}

.activity-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 15px;
    font-size: 18px;
}

.activity-icon.exam { background: #e3f2fd; color: #2196f3; }
.activity-icon.question { background: #f3e5f5; color: #9c27b0; }
.activity-icon.result { background: #e8f5e8; color: #4caf50; }
.activity-icon.student { background: #fff3e0; color: #ff9800; }

.activity-content {
    flex: 1;
}

.activity-text {
    color: #495057;
    margin-bottom: 2px;
}

.activity-time {
    color: #6c757d;
    font-size: 12px;
}

@media (max-width: 768px) {
    .exams-dashboard {
        padding: 10px;
    }
    
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
    }
    
    .exam-stats {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .exam-header {
        flex-direction: column;
    }
    
    .exam-actions {
        justify-content: center;
    }

    .exam-filters-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    .exam-filter-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .exam-filter-actions {
        width: 100%;
    }

    .exam-filter-actions .btn {
        flex: 1;
    }
}

@media (max-width: 640px) {
    .exam-filter-grid {
        grid-template-columns: 1fr;
    }

    .exam-filters {
        padding: 16px;
    }

    .exam-context-course {
        grid-template-columns: 1fr;
        gap: 1px;
    }
}
</style>
@endsection

@section('content')
<div class="exams-dashboard">
    <!-- Quick Actions -->
    <div class="quick-actions">
        <h2 class="mb-4"><i class="fas fa-tachometer-alt"></i> Exam Dashboard</h2>
        <div class="row">
            <div class="col-md-6">
                <a href="{{ route('admin.exams.create') }}" class="quick-action-btn">
                    <i class="fas fa-plus"></i> Create New Exam
                </a>
                <a href="{{ route('admin.exams.bulk-upload') }}" class="quick-action-btn" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                    <i class="fas fa-upload"></i> Bulk Upload Questions
                </a>
                <a href="#" class="quick-action-btn" onclick="alert('Question banks not yet implemented')">
                    <i class="fas fa-database"></i> Question Banks
                </a>
            </div>
            <div class="col-md-6">
                <a href="#" class="quick-action-btn" onclick="importQuestions()">
                    <i class="fas fa-upload"></i> Import Questions
                </a>
                <a href="#" class="quick-action-btn" onclick="generateReport()">
                    <i class="fas fa-chart-bar"></i> Reports
                </a>
            </div>
        </div>
    </div>

    <!-- Statistics -->
    <div class="stats-grid">
        <div class="stat-card primary">
            <div class="stat-value">{{ $exams->count() }}</div>
            <div class="stat-label">Total Exams</div>
        </div>
        <div class="stat-card success">
            <div class="stat-value">{{ $exams->where('is_active', true)->count() }}</div>
            <div class="stat-label">Active Exams</div>
        </div>
        <div class="stat-card info">
            <div class="stat-value">{{ \App\Models\ExamAttempt::count() }}</div>
            <div class="stat-label">Total Attempts</div>
        </div>
        <div class="stat-card warning">
            <div class="stat-value">{{ \App\Models\QuestionBank::count() }}</div>
            <div class="stat-label">Question Banks</div>
        </div>
        <div class="stat-card danger">
            <div class="stat-value">{{ \App\Models\StudentAnswer::where('needs_manual_grading', true)->count() }}</div>
            <div class="stat-label">Pending Grading</div>
        </div>
    </div>

    <!-- Filters -->
    @php
        $selectedStatuses = array_map('strval', (array) request()->input('status', []));
        $selectedCourses = array_map('strval', (array) request()->input('course', []));
        $selectedBranches = array_map('strval', (array) request()->input('branch', []));
        $selectedCreators = array_map('strval', (array) request()->input('created_by', []));
    @endphp
    <div class="exam-filters">
        <form method="GET" action="{{ route('admin.exams.index') }}">
            <div class="exam-filters-heading">
                <div>
                    <h3>Find exams</h3>
                    <p>Combine multiple filters to narrow the list.</p>
                </div>
                <div class="exam-filter-actions">
                    <a href="{{ route('admin.exams.index') }}" class="btn btn-light">Clear all</a>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-filter me-1"></i> Apply filters</button>
                </div>
            </div>
            <div class="exam-filter-grid">
                <div class="exam-filter-field exam-search-field">
                    <label for="exam-search" class="form-label">Search</label>
                    <div class="exam-search-input">
                        <i class="fas fa-search" aria-hidden="true"></i>
                        <input id="exam-search" type="search" name="search" class="form-control" placeholder="Title or subject..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="exam-filter-field">
                    <label class="form-label">Status</label>
                    <details class="filter-multiselect" data-placeholder="Any status">
                        <summary><span class="filter-summary-label">Any status</span><i class="fas fa-chevron-down" aria-hidden="true"></i></summary>
                        <div class="filter-multiselect-options">
                            <label><input type="checkbox" name="status[]" value="active" {{ in_array('active', $selectedStatuses, true) ? 'checked' : '' }}> Active</label>
                            <label><input type="checkbox" name="status[]" value="inactive" {{ in_array('inactive', $selectedStatuses, true) ? 'checked' : '' }}> Inactive</label>
                        </div>
                    </details>
                </div>
                <div class="exam-filter-field">
                    <label class="form-label">Course</label>
                    <details class="filter-multiselect" data-placeholder="All courses">
                        <summary><span class="filter-summary-label">All courses</span><i class="fas fa-chevron-down" aria-hidden="true"></i></summary>
                        <div class="filter-multiselect-options">
                            @foreach($courses as $course)
                                <label><input type="checkbox" name="course[]" value="{{ $course->id }}" {{ in_array((string) $course->id, $selectedCourses, true) ? 'checked' : '' }}> {{ $course->course_name }}</label>
                            @endforeach
                        </div>
                    </details>
                </div>
                @if(isset($branches))
                <div class="exam-filter-field">
                    <label class="form-label">Branch</label>
                    <details class="filter-multiselect" data-placeholder="All branches">
                        <summary><span class="filter-summary-label">All branches</span><i class="fas fa-chevron-down" aria-hidden="true"></i></summary>
                        <div class="filter-multiselect-options">
                            @foreach($branches as $branch)
                                <label><input type="checkbox" name="branch[]" value="{{ $branch->id }}" {{ in_array((string) $branch->id, $selectedBranches, true) ? 'checked' : '' }}> {{ $branch->name ?? $branch->branch_name }}</label>
                            @endforeach
                        </div>
                    </details>
                </div>
                @endif
                @if(auth('admin')->check() && isset($admins))
                <div class="exam-filter-field">
                    <label class="form-label">Created by</label>
                    <details class="filter-multiselect" data-placeholder="All creators">
                        <summary><span class="filter-summary-label">All creators</span><i class="fas fa-chevron-down" aria-hidden="true"></i></summary>
                        <div class="filter-multiselect-options">
                            @foreach($admins as $admin)
                                <label><input type="checkbox" name="created_by[]" value="{{ $admin->id }}" {{ in_array((string) $admin->id, $selectedCreators, true) ? 'checked' : '' }}> {{ $admin->first_name }} {{ $admin->last_name }}</label>
                            @endforeach
                        </div>
                    </details>
                </div>
                @endif
            </div>
        </form>
    </div>

    <div class="exam-table-wrap">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Exam</th>
                        <th>Branch assignments</th>
                        <th>Exam date</th>
                        <th>Status</th>
                        <th class="text-nowrap">Marks / Questions</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($exams as $exam)
                        <tr>
                            <td>
                                <a class="exam-table-title" href="{{ route('admin.exams.show', $exam) }}">{{ $exam->title }}</a>
                                <div class="small text-muted">{{ $exam->subject ?: 'No subject' }}</div>
                                @if($exam->createdBy)
                                    <div class="small text-muted">Created by {{ $exam->createdBy->first_name }} {{ $exam->createdBy->last_name }}</div>
                                @endif
                            </td>
                            <td class="exam-contexts">
                                @if($exam->branchContexts->isNotEmpty())
                                    @foreach($exam->branchContexts->groupBy('branch_id') as $branchContexts)
                                        @php
                                            $contextBranch = $branchContexts->first()->branch;
                                        @endphp
                                        <div class="exam-context-branch">
                                            <strong>{{ $contextBranch->name ?? $contextBranch->branch_name ?? 'Branch '.$branchContexts->first()->branch_id }}</strong>
                                            @foreach($branchContexts->groupBy('course_id') as $courseContexts)
                                                @php
                                                    $contextCourse = $courseContexts->first()->course;
                                                    $contextLessons = $courseContexts->pluck('lesson.title')->filter()->unique()->join(', ');
                                                @endphp
                                                <div class="exam-context-course">
                                                    <span>{{ $contextCourse->course_name ?? 'Course '.$courseContexts->first()->course_id }}</span>
                                                    <small>{{ $contextLessons ?: 'No lessons assigned' }}</small>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endforeach
                                @else
                                    <div class="exam-context-branch">
                                        <strong>{{ $exam->branch->name ?? $exam->branch->branch_name ?? 'No branch assigned' }}</strong>
                                        <div class="small text-muted">{{ $exam->courses->pluck('course_name')->join(', ') ?: 'No courses' }}</div>
                                        <div class="small text-muted">{{ $exam->lessons->pluck('title')->join(', ') ?: 'No lessons' }}</div>
                                    </div>
                                @endif
                            </td>
                            <td class="text-nowrap">{{ $exam->class_date?->format('M d, Y') ?? '—' }}</td>
                            <td>
                                <span class="badge {{ $exam->is_active ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $exam->is_active ? 'Active' : 'Inactive' }}
                                </span>
                                @if($exam->is_public)
                                    <div class="small text-primary mt-1">Public</div>
                                @endif
                            </td>
                            <td class="text-nowrap">
                                <div>{{ $exam->total_marks ?? 0 }} marks</div>
                                <div class="small text-muted">{{ $exam->questions->count() }} questions</div>
                            </td>
                            <td class="text-end">
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        Actions
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li><a class="dropdown-item" href="{{ route('admin.exams.show', $exam) }}">View exam</a></li>
                                        <li><a class="dropdown-item" href="{{ route('admin.exams.questions', $exam->id) }}">Manage questions</a></li>
                                        <li><a class="dropdown-item" href="{{ route('admin.exams.preview', $exam->id) }}" target="_blank">Preview</a></li>
                                        {{-- <li><a class="dropdown-item" href="{{ route('admin.exams.results', $exam->id) }}">Results</a></li> --}}
                                        <li><a class="dropdown-item" href="{{ route('admin.exams.edit', $exam) }}">Edit exam</a></li>
                                        @if(auth('admin')->check())
                                            <li><button class="dropdown-item" type="button" onclick="openBranchAssignment({{ $exam->id }}, {{ json_encode($exam->title) }})">Assign to another branch</button></li>
                                        @endif
                                        @if($exam->is_public)
                                            <li><button class="dropdown-item" type="button" onclick="makePrivate({{ $exam->id }})">Make private</button></li>
                                        @else
                                            <li><button class="dropdown-item" type="button" onclick="showMakePublicModal({{ $exam->id }}, {{ json_encode($exam->title) }})">Make public</button></li>
                                        @endif
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form action="{{ route('admin.exams.destroy', $exam) }}" method="POST" onsubmit="return confirm('Delete this exam and its related data?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="dropdown-item text-danger" type="submit">Delete exam</button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="fas fa-inbox fa-2x text-muted mb-3"></i>
                                <div class="fw-semibold">No exams found</div>
                                <div class="text-muted small mb-3">Create an exam to get started.</div>
                                <a href="{{ route('admin.exams.create') }}" class="btn btn-primary btn-sm">Create exam</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if(auth('admin')->check())
    <div id="branchAssignmentModal" class="modal" style="display:none" role="dialog" aria-modal="true" aria-labelledby="branchAssignmentTitle">
        <div class="modal-content branch-assignment-content">
            <form id="branchAssignmentForm" method="POST">
                @csrf
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title" id="branchAssignmentTitle">Assign exam to another branch</h5>
                        <div class="small text-white-50" id="branchAssignmentExamName"></div>
                    </div>
                    <button type="button" class="btn-close" aria-label="Close" onclick="closeBranchAssignment()"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="assignmentBranch" class="form-label">Branch</label>
                        <select id="assignmentBranch" name="branch_id" class="form-select" required>
                            <option value="">Select a branch</option>
                            @foreach($branches as $branch)
                                <option value="{{ $branch->id }}">{{ $branch->name ?? $branch->branch_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Courses</label>
                        <div id="assignmentCourses" class="assignment-options text-muted">Choose a branch first.</div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Lessons</label>
                        <div id="assignmentLessons" class="assignment-options text-muted">Choose one or more courses first.</div>
                    </div>
                    <div id="assignmentError" class="alert alert-danger py-2 d-none" role="alert"></div>
                    <div class="small text-muted">Only lessons assigned to the selected courses in that branch can be added.</div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" onclick="closeBranchAssignment()">Cancel</button>
                    <button type="submit" class="btn btn-primary">Assign exam</button>
                </div>
            </form>
        </div>
    </div>
    @endif

    <!-- Pagination -->
    @if($exams->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $exams->appends(request()->query())->links() }}
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
function importQuestions() {
    // Open import modal or redirect to import page
    alert('Import questions not yet implemented');
}

function generateReport() {
    // Generate comprehensive report
    alert('Report generation not yet implemented');
}

// Auto-refresh for real-time updates
setInterval(function() {
    // Refresh pending grading count - disabled until route is implemented
}, 30000); // Every 30 seconds

// Search functionality
function updateFilterSummary(filter) {
    const selected = Array.from(filter.querySelectorAll('input[type="checkbox"]:checked'))
        .map(function(input) { return input.parentElement.textContent.trim(); });
    const label = filter.querySelector('.filter-summary-label');
    label.textContent = selected.length === 0
        ? filter.dataset.placeholder
        : selected.length === 1 ? selected[0] : selected.length + ' selected';
    filter.title = selected.join(', ');
}

document.querySelectorAll('.filter-multiselect').forEach(function(filter) {
    updateFilterSummary(filter);
    filter.querySelectorAll('input[type="checkbox"]').forEach(function(input) {
        input.addEventListener('change', function() {
            updateFilterSummary(filter);
        });
    });
});

let examSearchTimer;
document.querySelector('input[name="search"]').addEventListener('input', function(e) {
    window.clearTimeout(examSearchTimer);
    if (e.target.value.length > 2 || e.target.value.length === 0) {
        examSearchTimer = window.setTimeout(function() {
            e.target.form.submit();
        }, 500);
    }
});

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    // Ctrl/Cmd + N for new exam
    if ((e.ctrlKey || e.metaKey) && e.key === 'n') {
        e.preventDefault();
        window.location.href = '{{ route("admin.exams.create") }}';
    }
    
    // Ctrl/Cmd + F for search focus
    if ((e.ctrlKey || e.metaKey) && e.key === 'f') {
        e.preventDefault();
        document.querySelector('input[name="search"]').focus();
    }
});

// Smooth animations for stat cards
document.addEventListener('DOMContentLoaded', function() {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    });

    document.querySelectorAll('.stat-card').forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'all 0.6s ease';
        observer.observe(card);
    });
});

let branchAssignmentData = null;

function openBranchAssignment(examId, examTitle) {
    const modal = document.getElementById('branchAssignmentModal');
    const form = document.getElementById('branchAssignmentForm');
    form.action = '{{ route("admin.exams.assign-branch", ["exam" => "__EXAM__"]) }}'.replace('__EXAM__', examId);
    document.getElementById('branchAssignmentExamName').textContent = examTitle;
    document.getElementById('assignmentBranch').value = '';
    document.getElementById('assignmentCourses').textContent = 'Choose a branch first.';
    document.getElementById('assignmentLessons').textContent = 'Choose one or more courses first.';
    document.getElementById('assignmentError').classList.add('d-none');
    branchAssignmentData = null;
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeBranchAssignment() {
    document.getElementById('branchAssignmentModal').style.display = 'none';
    document.body.style.overflow = 'auto';
}

function showAssignmentError(message) {
    const error = document.getElementById('assignmentError');
    error.textContent = message;
    error.classList.remove('d-none');
}

function renderBranchAssignmentCourses() {
    const coursesContainer = document.getElementById('assignmentCourses');
    coursesContainer.innerHTML = '';
    const courses = branchAssignmentData ? branchAssignmentData.courses : [];
    if (!courses.length) {
        coursesContainer.textContent = 'No courses are assigned to this branch.';
        document.getElementById('assignmentLessons').textContent = 'No lessons available.';
        return;
    }

    courses.forEach(function(course) {
        const label = document.createElement('label');
        label.className = 'form-check';
        const checkbox = document.createElement('input');
        checkbox.className = 'form-check-input assignment-course';
        checkbox.type = 'checkbox';
        checkbox.value = course.id;
        checkbox.name = 'course_ids[]';
        checkbox.addEventListener('change', renderBranchAssignmentLessons);
        const text = document.createElement('span');
        text.className = 'form-check-label';
        text.textContent = course.name;
        label.appendChild(checkbox);
        label.appendChild(text);
        coursesContainer.appendChild(label);
    });
    document.getElementById('assignmentLessons').textContent = 'Choose one or more courses first.';
}

function renderBranchAssignmentLessons() {
    const lessonsContainer = document.getElementById('assignmentLessons');
    const selectedCourseIds = Array.from(document.querySelectorAll('.assignment-course:checked')).map(function(input) {
        return String(input.value);
    });
    const previousSelection = new Set(Array.from(document.querySelectorAll('.assignment-lesson:checked')).map(function(input) {
        return String(input.value);
    }));
    const lessonsByCourse = branchAssignmentData ? branchAssignmentData.lessonsByCourse : {};
    const lessons = new Map();
    selectedCourseIds.forEach(function(courseId) {
        (lessonsByCourse[courseId] || []).forEach(function(lesson) {
            lessons.set(String(lesson.id), lesson);
        });
    });

    lessonsContainer.innerHTML = '';
    if (!lessons.size) {
        lessonsContainer.textContent = selectedCourseIds.length ? 'No lessons are assigned to the selected courses.' : 'Choose one or more courses first.';
        return;
    }

    lessons.forEach(function(lesson) {
        const label = document.createElement('label');
        label.className = 'form-check';
        const checkbox = document.createElement('input');
        checkbox.className = 'form-check-input assignment-lesson';
        checkbox.type = 'checkbox';
        checkbox.value = lesson.id;
        checkbox.name = 'lesson_ids[]';
        checkbox.checked = previousSelection.has(String(lesson.id));
        const text = document.createElement('span');
        text.className = 'form-check-label';
        text.textContent = lesson.title;
        label.appendChild(checkbox);
        label.appendChild(text);
        lessonsContainer.appendChild(label);
    });
}

const assignmentBranchSelect = document.getElementById('assignmentBranch');
if (assignmentBranchSelect) assignmentBranchSelect.addEventListener('change', function() {
    const branchId = this.value;
    if (!branchId) {
        branchAssignmentData = null;
        document.getElementById('assignmentCourses').textContent = 'Choose a branch first.';
        document.getElementById('assignmentLessons').textContent = 'Choose one or more courses first.';
        return;
    }

    const urlTemplate = '{{ route("admin.exams.api.lessons-courses", ["branchId" => "__BRANCH__"]) }}';
    fetch(urlTemplate.replace('__BRANCH__', encodeURIComponent(branchId)), {
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
    })
        .then(function(response) {
            if (!response.ok) throw new Error('Unable to load courses and lessons for this branch.');
            return response.json();
        })
        .then(function(data) {
            if (!data.success) throw new Error(data.message || 'Unable to load branch assignments.');
            branchAssignmentData = data;
            renderBranchAssignmentCourses();
        })
        .catch(function(error) {
            branchAssignmentData = null;
            document.getElementById('assignmentCourses').textContent = 'Branch assignments could not be loaded.';
            document.getElementById('assignmentLessons').textContent = '';
            showAssignmentError(error.message);
        });
});

const branchAssignmentForm = document.getElementById('branchAssignmentForm');
if (branchAssignmentForm) branchAssignmentForm.addEventListener('submit', function(event) {
    const selectedCourses = document.querySelectorAll('.assignment-course:checked').length;
    const selectedLessons = document.querySelectorAll('.assignment-lesson:checked').length;
    if (!selectedCourses || !selectedLessons) {
        event.preventDefault();
        showAssignmentError('Select at least one course and one assigned lesson.');
    }
});

const branchAssignmentModal = document.getElementById('branchAssignmentModal');
if (branchAssignmentModal) branchAssignmentModal.addEventListener('click', function(event) {
    if (event.target === this) closeBranchAssignment();
});

// Make Exam Public Modal Functions
function showMakePublicModal(examId, examTitle) {
    const modal = document.getElementById('publicPriceModal');
    const examIdInput = document.getElementById('examId');
    const examTitleSpan = document.getElementById('examTitleModal');
    
    if (!modal || !examIdInput || !examTitleSpan) {
        alert('Error: Required modal elements not found');
        return;
    }
    
    examIdInput.value = examId;
    examTitleSpan.textContent = examTitle;
    
    // Show modal using traditional approach
    modal.style.display = 'block';
    document.body.style.overflow = 'hidden'; // Prevent background scrolling
}

function hideMakePublicModal() {
    const modal = document.getElementById('publicPriceModal');
    if (modal) {
        modal.style.display = 'none';
        document.body.style.overflow = 'auto'; // Restore background scrolling
    }
}

// Close modal when clicking on backdrop
document.addEventListener('click', function(event) {
    const modal = document.getElementById('publicPriceModal');
    if (event.target === modal) {
        hideMakePublicModal();
    }
});

function makePrivate(examId) {
    if (confirm('Are you sure you want to make this exam private? Students will no longer be able to access it publicly.')) {
        fetch(`/admin/exams/${examId}/make-private`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while making the exam private.');
        });
    }
}

function confirmMakePublic() {
    const examId = document.getElementById('examId').value;
    const publicPrice = document.getElementById('publicPrice').value;
    const tokenCost = document.getElementById('tokenCost').value;
    
    // Convert to numbers for proper validation
    const price = parseFloat(publicPrice);
    const tokens = parseInt(tokenCost);
    
    if (isNaN(price) || price < 0) {
        alert('Please enter a valid price (0 or greater).');
        return;
    }
    
    if (isNaN(tokens) || tokens < 0) {
        alert('Please enter a valid token cost (0 or greater).');
        return;
    }
    
    const confirmMessage = price > 0 
        ? `Are you sure you want to make this exam public for $${price}?`
        : 'Are you sure you want to make this exam public for free?';
    
    if (!confirm(confirmMessage)) {
        return;
    }
    
    fetch(`/admin/exams/${examId}/make-public`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            public_price: price,
            token_cost: tokens
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while making the exam public.');
    });
}
</script>

<!-- Make Exam Public Modal -->
<div id="publicPriceModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title">
                <i class="fas fa-globe"></i> Make Exam Public
            </h5>
            <button type="button" class="btn-close" onclick="hideMakePublicModal()"></button>
        </div>
        <div class="modal-body">
            <p>Set the pricing for "<span id="examTitleModal"></span>" to make it publicly available.</p>
            
            <input type="hidden" id="examId" name="examId">
            
            <div class="mb-3">
                <label for="publicPrice" class="form-label">
                    <i class="fas fa-money-bill"></i> Public Price (RWF)
                </label>
                <input type="number" id="publicPrice" name="publicPrice" class="form-control" 
                       placeholder="Enter 0 for free exam" min="0" step="0.01" required>
                <small class="form-text text-muted">Enter 0 to make the exam free, or set a price for paid access</small>
            </div>
            
            <div class="mb-3">
                <label for="tokenCost" class="form-label">
                    <i class="fas fa-coins"></i> Token Cost
                </label>
                <input type="number" id="tokenCost" name="tokenCost" class="form-control" 
                       placeholder="Enter token cost" min="0" value="10">
                <small class="form-text text-muted">Number of tokens required to take this exam</small>
            </div>
            
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i>
                <strong>Important:</strong> Once public, students can access this exam by paying the specified price. 
                Tokens will be automatically deducted from their account when they attempt the exam.
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" onclick="hideMakePublicModal()">
                <i class="fas fa-times"></i> Cancel
            </button>
            <button type="button" class="btn btn-success" onclick="confirmMakePublic()">
                <i class="fas fa-globe"></i> Make Public
            </button>
        </div>
    </div>
</div>

<style>
.modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1050;
}

.modal-content {
    background: white;
    border-radius: 8px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
    max-width: 500px;
    width: 90%;
    max-height: 90vh;
    overflow-y: auto;
}

.modal-header {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    color: white;
    padding: 1rem 1.5rem;
    border-radius: 8px 8px 0 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.modal-title {
    margin: 0;
    font-size: 1.25rem;
    font-weight: 600;
}

.btn-close {
    background: none;
    border: none;
    color: white;
    font-size: 1.5rem;
    cursor: pointer;
    opacity: 0.8;
    transition: opacity 0.2s;
    padding: 0;
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.btn-close:hover {
    opacity: 1;
}

.modal-body {
    padding: 1.5rem;
}

.modal-footer {
    padding: 1rem 1.5rem;
    border-top: 1px solid #dee2e6;
    display: flex;
    gap: 0.5rem;
    justify-content: flex-end;
}
</style>
@endsection