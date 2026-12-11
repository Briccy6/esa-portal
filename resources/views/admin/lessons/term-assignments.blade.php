@extends('admin.layout')

@section('title', 'Lesson Term Assignments')

@section('content')
<div class="container-fluid py-4">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="page-title">
                            <i class="bi bi-calendar-event text-primary me-3"></i>
                            Lesson Term Assignments
                        </h1>
                        <p class="page-subtitle">Shift lessons between terms as needed</p>
                    </div>
                    <div class="header-actions">
                        <a href="{{ route('admin.lessons.index') }}" class="btn btn-outline-secondary btn-lg">
                            <i class="bi bi-arrow-left me-2"></i>Back to Lessons
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="filters-card">
                <form method="GET" action="{{ route('admin.lessons.term-assignments') }}">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Branch</label>
                            <select name="branch_id" class="form-control search-input">
                                <option value="">All Branches</option>
                                @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}" @selected($branchId == $branch->id)>{{ $branch->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Course</label>
                            <select name="course_id" class="form-control search-input">
                                <option value="">All Courses</option>
                                @foreach($courses as $course)
                                    <option value="{{ $course->id }}" @selected($courseId == $course->id)>{{ $course->course_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Academic Year</label>
                            <select name="academic_year_id" class="form-control search-input">
                                <option value="">All Years</option>
                                @foreach($academicYears as $year)
                                    <option value="{{ $year->id }}" @selected($academicYearId == $year->id)>{{ $year->year }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">&nbsp;</label>
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-filter me-1"></i>Apply Filters
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Lesson Assignments Table -->
    <div class="row">
        <div class="col-12">
            <div class="table-card">
                <div class="table-header">
                    <h5 class="table-title">
                        <i class="bi bi-list me-2"></i>Lesson Term Assignments
                    </h5>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-header-custom">
                            <tr>
                                <th>Lesson</th>
                                <th>Branch</th>
                                <th>Course</th>
                                <th>Teacher</th>
                                <th>Current Terms</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($lessonTermData as $data)
                                @php
                                    $assignment = $data['assignment'];
                                    $currentTerms = $data['current_terms'];
                                    $teacherName = $data['teacher_name'];
                                    $lesson = $assignment->lesson;
                                    $branch = $assignment->branch;
                                    $course = $assignment->course;
                                @endphp
                                @if($lesson && $branch && $course)
                                <tr>
                                    <td><strong>{{ $lesson->title }}</strong></td>
                                    <td>{{ $branch->name }}</td>
                                    <td>{{ $course->course_name }}</td>
                                    <td>{{ $teacherName ?? 'Unassigned' }}</td>
                                    <td>
                                        @if(!empty($currentTerms))
                                            @php
                                                $termNames = \App\Models\Term::whereIn('id', $currentTerms)->pluck('name')->implode(', ');
                                            @endphp
                                            <span class="badge bg-info">{{ $termNames }}</span>
                                        @else
                                            <span class="badge bg-secondary">No terms assigned</span>
                                        @endif
                                    </td>
                                    <td>
                                        <button type="button" 
                                                class="btn btn-sm btn-primary"
                                                data-bs-toggle="modal" 
                                                data-bs-target="#termModal"
                                                data-lesson-id="{{ $lesson->id }}"
                                                data-lesson-title="{{ $lesson->title }}"
                                                data-current-terms="{{ implode(',', $currentTerms) }}">
                                            <i class="bi bi-pencil"></i> Manage Terms
                                        </button>
                                    </td>
                                </tr>
                                @endif
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <p class="text-muted">No lesson assignments found for the selected filters.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Term Assignment Modal -->
<div class="modal fade" id="termModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Manage Lesson Terms</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="termAssignmentForm" method="POST" action="{{ route('admin.lessons.update-term-assignments') }}">
                    @csrf
                    <input type="hidden" name="lesson_id" id="modalLessonId">
                    <input type="hidden" name="branch_id" value="{{ $branchId }}">
                    <input type="hidden" name="course_id" value="{{ $courseId }}">
                    
                    <div class="mb-3">
                        <label class="form-label">Lesson</label>
                        <input type="text" class="form-control" id="modalLessonTitle" readonly>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Select Terms</label>
                        <div class="p-3 bg-light rounded">
                            @foreach($terms as $term)
                                <div class="form-check mb-2">
                                    <input class="form-check-input term-checkbox" 
                                           type="checkbox" 
                                           name="term_ids[]" 
                                           value="{{ $term->id }}"
                                           id="term_{{ $term->id }}">
                                    <label class="form-check-label" for="term_{{ $term->id }}">
                                        {{ $term->name }} ({{ $term->academicYear->year ?? '' }})
                                    </label>
                                </div>
                            @endforeach
                        </div>
                        <small class="text-muted">Select the terms where this lesson should be taught.</small>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Note:</strong> Lessons can be taught in multiple terms. Shift lessons between terms as needed for your curriculum.
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="submitTermAssignment()">Save Changes</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle modal show event
    const termModal = document.getElementById('termModal');
    termModal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        const lessonId = button.getAttribute('data-lesson-id');
        const lessonTitle = button.getAttribute('data-lesson-title');
        const currentTerms = button.getAttribute('data-current-terms').split(',').filter(t => t);
        
        document.getElementById('modalLessonId').value = lessonId;
        document.getElementById('modalLessonTitle').value = lessonTitle;
        
        // Reset checkboxes
        document.querySelectorAll('.term-checkbox').forEach(checkbox => {
            checkbox.checked = false;
        });
        
        // Check current terms
        currentTerms.forEach(termId => {
            const checkbox = document.getElementById('term_' + termId);
            if (checkbox) {
                checkbox.checked = true;
            }
        });
    });
});

function submitTermAssignment() {
    const form = document.getElementById('termAssignmentForm');
    const formData = new FormData(form);
    
    fetch(form.action, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success || !data.success) {
            // If JSON response or redirect, just reload
            window.location.reload();
        } else {
            window.location.reload();
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error: Failed to update term assignments. Please try again.');
    });
}
</script>
@endsection
