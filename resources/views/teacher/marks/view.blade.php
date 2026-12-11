@extends('teacher.layout')

@section('styles')
<style>
.marks-page {
    --marks-ink: #172a3a;
    --marks-muted: #607283;
    --marks-border: #dce5e9;
    --marks-accent: #087e75;
    --marks-accent-dark: #075d59;
    color: var(--marks-ink);
}

.marks-page,
.marks-page * {
    min-width: 0;
}

.marks-header {
    background: linear-gradient(115deg, #123b45 0%, #087e75 100%);
    color: white;
    padding: 1.75rem 0;
    margin-bottom: 1.5rem;
    border-radius: 16px;
    box-shadow: 0 14px 32px rgba(18, 59, 69, 0.15);
}

.marks-header h4 {
    font-weight: 700;
    margin-bottom: 0.4rem;
    letter-spacing: -0.02em;
}

.marks-header p {
    color: rgba(255, 255, 255, 0.78);
    margin-bottom: 0;
}

.marks-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 8px 26px rgba(23, 42, 58, 0.06);
    border: 1px solid var(--marks-border);
}

.marks-card .card-body {
    padding: 1.5rem;
}

.marks-filters {
    padding: 1.1rem;
    margin-bottom: 1.5rem !important;
    border: 1px solid var(--marks-border);
    border-radius: 12px;
    background: #f7faf9;
}

.marks-filters .form-label {
    color: var(--marks-ink);
    font-size: 0.82rem;
}

.marks-filters .form-control,
.marks-filters .form-select {
    border: 1px solid #ccd9dc;
    border-radius: 9px;
    background-color: #fff;
}

.lesson-section {
    min-width: 0;
}

.lesson-heading {
    gap: 0.75rem;
}

.lesson-heading h4 {
    color: var(--marks-ink) !important;
    font-size: 1.1rem;
    font-weight: 600;
    overflow-wrap: anywhere;
}

.lesson-heading .badge {
    flex-shrink: 0;
    background-color: #e2f4f1 !important;
    color: var(--marks-accent-dark) !important;
}

.marks-table {
    width: 100%;
    min-width: 760px;
    margin-bottom: 0;
    color: var(--marks-ink);
    border-color: var(--marks-border);
}

.marks-table thead th {
    padding: 0.85rem 0.75rem;
    background: #173c46;
    color: #fff;
    border-color: #315660;
    font-size: 0.77rem;
    font-weight: 600;
    letter-spacing: 0.035em;
    white-space: nowrap;
}

.marks-table tbody td {
    padding: 0.8rem 0.75rem;
    vertical-align: middle;
    border-color: var(--marks-border);
    background: #fff;
    overflow-wrap: anywhere;
}

.marks-table tbody tr:hover td {
    background-color: #f3f9f8;
}

.mark-display {
    display: inline-block;
    min-width: 62px;
    padding: 0.4rem 0.65rem;
    border: 1px solid #cce8e3;
    border-radius: 8px;
    background: #e9f6f3;
    color: var(--marks-accent-dark);
    font-weight: 600;
    font-size: 0.83rem;
    text-align: center;
}

.empty-state {
    text-align: center;
    padding: 4rem 2rem;
    background: white;
    border-radius: 14px;
    border: 2px dashed var(--marks-border);
}

.empty-state i {
    color: #9cabad;
    margin-bottom: 1rem;
}

.btn-primary-custom {
    background: var(--marks-accent);
    border: none;
    color: white;
    padding: 0.75rem 1.5rem;
    border-radius: 9px;
    font-weight: 600;
    transition: all 0.2s ease;
}

.btn-primary-custom:hover {
    background: var(--marks-accent-dark);
    box-shadow: 0 8px 15px rgba(8, 126, 117, 0.2);
    color: white;
}

.marks-table-responsive {
    position: relative;
    max-width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    border: 1px solid var(--marks-border);
    border-radius: 12px;
    scrollbar-color: #9ab8b3 #edf4f2;
    scrollbar-width: thin;
}

.marks-table-responsive::-webkit-scrollbar {
    height: 8px;
}

.marks-table-responsive::-webkit-scrollbar-thumb {
    border-radius: 99px;
    background: #9ab8b3;
}

.marks-table-responsive::-webkit-scrollbar-track {
    background: #edf4f2;
}

.marks-table-hint {
    display: flex;
    align-items: center;
    gap: 0.4rem;
    margin: 0.25rem 0 0.65rem;
    color: var(--marks-muted);
    font-size: 0.76rem;
}

.marks-table-hint i {
    color: var(--marks-accent);
}

.student-course-branch {
    display: none;
}

.assessment-header-actions {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.4rem;
}

.mark-edit-link {
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
    padding: 0.2rem 0.4rem;
    border: 1px solid rgba(255, 255, 255, 0.35);
    border-radius: 6px;
    color: #fff;
    font-size: 0.68rem;
    text-decoration: none;
    white-space: nowrap;
}

.mark-edit-link:hover,
.mark-edit-link:focus-visible {
    background: rgba(255, 255, 255, 0.14);
    color: #fff;
}

@media (max-width: 767.98px) {
    .marks-header {
        padding: 1.25rem 0;
        margin-bottom: 1rem;
    }

    .marks-header-content {
        align-items: flex-start !important;
        flex-direction: column;
        gap: 1rem;
    }

    .marks-header .btn {
        width: auto;
        margin: 0;
    }

    .marks-card .card-body {
        padding: 0.85rem;
    }

    .marks-filters {
        padding: 0.85rem;
    }

    .lesson-heading {
        align-items: flex-start !important;
    }

    .lesson-heading h4 {
        font-size: 1rem;
    }

    .marks-table-responsive {
        overflow-x: auto;
        border: 1px solid var(--marks-border);
        border-radius: 10px;
    }

    .marks-table {
        display: table;
        width: max-content;
        min-width: 100%;
        table-layout: auto;
    }

    .marks-table thead {
        display: table-header-group;
    }

    .marks-table tbody {
        display: table-row-group;
    }

    .marks-table tbody tr {
        display: table-row;
    }

    .marks-table tbody td {
        display: table-cell;
        min-width: 84px;
        padding: 0.6rem 0.65rem;
        font-size: 0.78rem;
        white-space: nowrap;
    }

    .marks-table thead th {
        padding: 0.65rem 0.6rem;
        font-size: 0.7rem;
    }

    .marks-table thead tr:first-child th:first-child {
        position: sticky;
        left: 0;
        z-index: 2;
        background: #173c46;
    }

    .marks-table tbody td.student-name-cell {
        position: sticky;
        left: 0;
        z-index: 1;
        width: 150px;
        min-width: 150px;
        max-width: 150px;
        background: #fff;
        box-shadow: 3px 0 8px rgba(23, 42, 58, 0.08);
        white-space: normal;
    }

    .marks-table thead tr:first-child th:nth-child(2),
    .marks-table thead tr:first-child th:nth-child(3),
    .marks-table tbody td:nth-child(2),
    .marks-table tbody td:nth-child(3) {
        display: none;
    }

    .marks-table thead tr:first-child th:not(:first-child) {
        width: 110px;
        min-width: 88px;
        max-width: 110px;
        white-space: normal;
    }

    .marks-table thead tr:nth-child(2) th {
        min-width: 84px;
    }

    .student-course-branch {
        display: block;
        margin-top: 0.2rem;
        color: var(--marks-muted);
        font-size: 0.67rem;
        font-weight: 400;
        line-height: 1.3;
        overflow-wrap: anywhere;
    }

    .assessment-header-actions {
        flex-direction: column;
        gap: 0.25rem;
    }

    .marks-table .mark-display {
        min-width: 56px;
        padding: 0.25rem 0.45rem;
    }

    .empty-state {
        padding: 2.5rem 1rem;
    }
}

@media (max-width: 380px) {
    .marks-header h4 {
        font-size: 1.15rem;
    }
}
</style>
@endsection

@section('content')
<div class="container-fluid marks-page">
    <!-- Header -->
    <div class="marks-header">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center marks-header-content">
                <div>
                    <h4><i class="bi bi-journal-text"></i> Recorded Marks</h4>
                    <p class="mb-0">View and manage student marks across different lessons and assessments</p>
                </div>
                <a href="{{ route('teacher.marks.index') }}" class="btn btn-light">
                    <i class="bi bi-plus-circle"></i> Record New Marks
                </a>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container">
        <div class="marks-card">
            <div class="card-body">
                <!-- Lesson Filter -->
                <div class="row g-3 marks-filters">
                    <div class="col-12 col-md-6 col-xl-3">
                        <label for="student-search" class="form-label fw-bold">Search Student</label>
                        <input type="text" id="student-search" class="form-control" placeholder="Type student name to search...">
                    </div>
                    <div class="col-12 col-md-6 col-xl-3">
                        <label for="course-filter" class="form-label fw-bold">Select Course</label>
                        <select id="course-filter" class="form-select">
                            <option value="">All Courses</option>
                            @php $coursesSeen = []; @endphp
                            @foreach($students as $studentId => $studentInfo)
                                @if(!isset($coursesSeen[$studentInfo['course']]))
                                    @php $coursesSeen[$studentInfo['course']] = true; @endphp
                                    <option value="{{ $studentInfo['course'] }}">{{ $studentInfo['course'] }}</option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-6 col-xl-3">
                        <label for="lesson-filter" class="form-label fw-bold">Select Lesson</label>
                        <select id="lesson-filter" class="form-select">
                            <option value="">All Lessons</option>
                            @foreach($groupedMarks as $termId => $termData)
                                @foreach($termData['lessons'] as $lessonId => $lessonData)
                                    <option value="{{ $lessonId }}">{{ $lessonData['title'] }}</option>
                                @endforeach
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-6 col-xl-3">
                        <label for="term-filter" class="form-label fw-bold">Select Term</label>
                        <select id="term-filter" class="form-select">
                            <option value="">All Terms</option>
                            @foreach($groupedMarks as $termId => $termData)
                                <option value="{{ $termId }}">{{ $termData['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Filtered Lesson Table -->
                <div id="lesson-marks-container">
                    @if(count($groupedMarks) > 0 && count($students) > 0)
                        @foreach($groupedMarks as $termId => $termData)
                            @foreach($termData['lessons'] as $lessonId => $lessonData)
                                <!-- Lesson Section -->
                                <div class="lesson-section mb-4" data-term-id="{{ $termId }}" data-lesson-id="{{ $lessonId }}">
                                    <div class="d-flex justify-content-between align-items-center lesson-heading mb-3">
                                        <h4 class="text-primary mb-0">
                                            <i class="bi bi-journal-text me-2"></i>{{ $lessonData['title'] }}
                                        </h4>
                                        <span class="badge bg-info text-white">{{ $termData['name'] }}</span>
                                    </div>
                            
                                    <p class="marks-table-hint d-md-none">
                                        <i class="bi bi-arrows"></i>
                                        Swipe horizontally to see every mark
                                    </p>
                                    <div class="table-responsive marks-table-responsive" role="region" aria-label="Student marks for {{ $lessonData['title'] }}. Scroll horizontally to view all assessments." tabindex="0">
                                        <table class="table table-bordered table-hover marks-table" aria-label="Student marks for {{ $lessonData['title'] }}">
                                            <caption class="visually-hidden">Student names, courses, branches and marks for {{ $lessonData['title'] }}</caption>
                                            <thead class="table-dark">
                                                <tr>
                                                    <th rowspan="2" class="align-middle">Student Name</th>
                                                    <th rowspan="2" class="align-middle">Course</th>
                                                    <th rowspan="2" class="align-middle">Branch</th>
                                                    @foreach($lessonData['dates'] as $assessmentKey => $dateMarks)
                                                        <th colspan="1" class="text-center">
                                                            <small>{{ $lessonData['date_labels'][$assessmentKey] ?? 'Assessment' }}</small>
                                                        </th>
                                                    @endforeach
                                                </tr>
                                                <tr>
                                                    @foreach($lessonData['dates'] as $assessmentKey => $dateMarks)
                                                        @php $assessmentMark = collect($dateMarks)->first(); @endphp
                                                        <th class="text-center assessment-mark-header">
                                                            <div class="assessment-header-actions">
                                                                <small>Marks</small>
                                                                @if($assessmentMark)
                                                                    <a href="{{ route('teacher.marks.edit', $assessmentMark->id) }}"
                                                                       class="mark-edit-link"
                                                                       aria-label="Edit marks for {{ $lessonData['date_labels'][$assessmentKey] ?? 'assessment' }}">
                                                                        <i class="bi bi-pencil" aria-hidden="true"></i>
                                                                        <span>Edit</span>
                                                                    </a>
                                                                    <button type="button"
                                                                            class="mark-delete-link btn btn-link p-0 ms-2"
                                                                            onclick="requestMarkDeletion({{ $assessmentMark->id }})"
                                                                            aria-label="Request deletion of marks for {{ $lessonData['date_labels'][$assessmentKey] ?? 'assessment' }}">
                                                                        <i class="bi bi-trash" aria-hidden="true"></i>
                                                                        <span>Delete</span>
                                                                    </button>
                                                                @endif
                                                            </div>
                                                        </th>
                                                    @endforeach
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php $lessonStudents = array_intersect_key($students, $lessonData['students']); @endphp
                                                @foreach($lessonStudents as $studentId => $studentInfo)
                                                    <tr>
                                                        <td class="align-middle student-name-cell">
                                                            <strong>{{ $studentInfo['name'] ?? $studentInfo['reg_number'] ?? $studentId }}</strong>
                                                            <small class="student-course-branch">{{ $studentInfo['course'] }} · {{ $studentInfo['branch'] }}</small>
                                                        </td>
                                                        <td class="align-middle">{{ $studentInfo['course'] }}</td>
                                                        <td class="align-middle">{{ $studentInfo['branch'] }}</td>
                                                        
                                                        @foreach($lessonData['dates'] as $assessmentKey => $dateMarks)
                                                            <td class="text-center align-middle">
                                                                @if(isset($lessonData['students'][$studentId][$assessmentKey]))
                                                                    @php
                                                                        $mark = $lessonData['students'][$studentId][$assessmentKey];
                                                                        $originalMark = $mark->value . '/' . ($mark->marks_out_of ?? 100);
                                                                    @endphp
                                                                
                                                                    <div class="mark-display">
                                                                        {{ $originalMark }}
                                                                    </div>
                                                                @else
                                                                    <span class="text-muted">-</span>
                                                                @endif
                                                            </td>
                                                        @endforeach
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endforeach
                        @endforeach
                @else
                    <div class="empty-state m-4">
                        <i class="bi bi-journal-text display-1"></i>
                        <h4 class="mt-4">No marks recorded yet</h4>
                        <p class="text-muted mb-4">Start recording marks for your students to see them here.</p>
                        <a href="{{ route('teacher.marks.index') }}" class="btn btn-primary-custom">
                            <i class="bi bi-plus-circle"></i> Record Marks
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const studentSearch = document.getElementById('student-search');
    const courseFilter = document.getElementById('course-filter');
    const lessonFilter = document.getElementById('lesson-filter');
    const termFilter = document.getElementById('term-filter');
    const lessonSections = document.querySelectorAll('.lesson-section');

    function filterLessons() {
        const searchTerm = studentSearch.value.toLowerCase().trim();
        const selectedCourse = courseFilter.value;
        const selectedLesson = lessonFilter.value;
        const selectedTerm = termFilter.value;

        lessonSections.forEach(section => {
            const sectionTermId = section.getAttribute('data-term-id');
            const sectionLessonId = section.getAttribute('data-lesson-id');

            const termMatch = selectedTerm === '' || sectionTermId === selectedTerm;
            const lessonMatch = selectedLesson === '' || sectionLessonId === selectedLesson;

            // Filter rows by course and search term
            const rows = section.querySelectorAll('tbody tr');
            let hasVisibleRows = false;
            
            rows.forEach(row => {
                const nameCell = row.querySelector('td:nth-child(1)');
                const courseCell = row.querySelector('td:nth-child(2)');
                
                if (nameCell && courseCell) {
                    const studentName = nameCell.textContent.trim().toLowerCase();
                    const courseName = courseCell.textContent.trim();
                    
                    const courseMatch = selectedCourse === '' || courseName === selectedCourse;
                    const searchMatch = searchTerm === '' || studentName.includes(searchTerm);
                    
                    if (courseMatch && searchMatch) {
                        row.style.display = '';
                        hasVisibleRows = true;
                    } else {
                        row.style.display = 'none';
                    }
                }
            });

            // Show/hide section based on filters and whether it has visible rows
            if (termMatch && lessonMatch && hasVisibleRows) {
                section.style.display = 'block';
            } else {
                section.style.display = 'none';
            }
        });
    }

    studentSearch.addEventListener('input', filterLessons);
    courseFilter.addEventListener('change', filterLessons);
    lessonFilter.addEventListener('change', filterLessons);
    termFilter.addEventListener('change', filterLessons);

    function requestMarkDeletion(markId) {
        if (!confirm('Are you sure you want to request deletion of this mark? This will require DOS approval before being permanently removed.')) {
            return;
        }

        const reason = prompt('Please provide a reason for this deletion request (optional):');
        
        fetch('{{ route("teacher.marks.request-deletion") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                mark_id: markId,
                reason: reason || null
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                // Reload the page to reflect the change
                window.location.reload();
            } else {
                alert('Error: ' + (data.message || 'Failed to request deletion'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error: Failed to request deletion. Please try again.');
        });
    }
});
</script>
@endsection
