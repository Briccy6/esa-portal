@extends('admin.layout')

@section('title', 'Lesson Term Assignments')

@section('styles')
<style>
    .term-page {
        --term-primary: #315d4d;
        --term-primary-dark: #24483b;
        --term-gold: #d3a84f;
        --term-ink: #1f3028;
        --term-muted: #718078;
        --term-border: #dde5df;
        --term-surface: #ffffff;
        padding: 24px;
    }

    .term-hero,
    .term-filter-card,
    .term-table-card {
        background: var(--term-surface);
        border: 1px solid var(--term-border);
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(27, 59, 45, 0.07);
    }

    .term-hero {
        min-height: 150px;
        margin-bottom: 20px;
        overflow: hidden;
        color: #fff;
        background:
            radial-gradient(circle at 82% 20%, rgba(211, 168, 79, 0.18), transparent 22%),
            linear-gradient(135deg, #172f27 0%, #315d4d 72%, #3d765f 100%);
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 28px 32px;
        position: relative;
    }

    .term-hero::after {
        content: "";
        position: absolute;
        right: -55px;
        bottom: -95px;
        width: 230px;
        height: 230px;
        border: 34px solid rgba(255, 255, 255, 0.055);
        border-radius: 50%;
    }

    .term-hero-copy,
    .term-back {
        position: relative;
        z-index: 1;
    }

    .term-eyebrow {
        margin-bottom: 7px;
        color: #dce8e1;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.12em;
        text-transform: uppercase;
    }

    .term-hero h1 {
        margin: 0 0 7px;
        color: #fff;
        font-family: 'Newsreader', serif;
        font-size: clamp(28px, 3vw, 40px);
        line-height: 1;
    }

    .term-hero p {
        margin: 0;
        color: #d2ded7;
    }

    .term-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        min-height: 44px;
        padding: 10px 16px;
        border: 1px solid rgba(255, 255, 255, 0.24);
        border-radius: 10px;
        color: #fff;
        text-decoration: none;
        background: rgba(255, 255, 255, 0.08);
        backdrop-filter: blur(8px);
    }

    .term-back:hover {
        color: #fff;
        background: rgba(255, 255, 255, 0.14);
    }

    .term-filter-card {
        margin-bottom: 20px;
        padding: 18px;
    }

    .term-filter-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr)) 170px;
        gap: 14px;
        align-items: end;
    }

    .term-field label {
        display: block;
        margin: 0 0 7px;
        color: var(--term-ink);
        font-size: 13px;
        font-weight: 700;
    }

    .term-field .form-select,
    .term-field .form-control {
        height: 46px;
        border: 1px solid var(--term-border);
        border-radius: 9px;
        color: var(--term-ink);
        background-color: #fbfcfb;
        font-size: 14px;
    }

    .term-field .form-select:focus,
    .term-field .form-control:focus {
        border-color: #719889;
        box-shadow: 0 0 0 3px rgba(49, 93, 77, 0.11);
    }

    .term-filter-button {
        height: 46px;
        border: 0;
        border-radius: 9px;
        background: var(--term-primary);
        color: #fff;
        font-weight: 700;
    }

    .term-filter-button:hover {
        background: var(--term-primary-dark);
        color: #fff;
    }

    .term-table-card {
        overflow: hidden;
    }

    .term-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        min-height: 68px;
        padding: 16px 20px;
        border-bottom: 1px solid var(--term-border);
    }

    .term-card-header h2 {
        margin: 0;
        color: var(--term-ink);
        font-size: 17px;
        font-weight: 800;
    }

    .term-count {
        display: inline-flex;
        align-items: center;
        height: 30px;
        padding: 0 10px;
        border-radius: 999px;
        background: #edf3ef;
        color: var(--term-primary);
        font-size: 12px;
        font-weight: 800;
    }

    .term-table {
        margin: 0;
        border-collapse: separate;
        border-spacing: 0;
    }

    .term-table thead th {
        padding: 13px 18px;
        border: 0;
        background: #f7f9f7;
        color: #66756d;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.055em;
        text-transform: uppercase;
    }

    .term-table tbody td {
        height: 76px;
        padding: 14px 18px;
        border: 0;
        border-bottom: 1px solid #edf1ee;
        color: #405247;
        vertical-align: middle;
        background: #fff;
        font-size: 14px;
    }

    .term-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .term-lesson-name {
        color: var(--term-ink);
        font-weight: 800;
    }

    .term-subject-icon {
        width: 38px;
        height: 38px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 38px;
        border-radius: 10px;
        background: #edf4f0;
        color: var(--term-primary);
        font-size: 15px;
    }

    .term-badge {
        display: inline-flex;
        max-width: 100%;
        align-items: center;
        gap: 6px;
        padding: 7px 9px;
        border-radius: 7px;
        background: #e8f4ef;
        color: #315d4d;
        font-size: 12px;
        font-weight: 800;
    }

    .term-badge.empty {
        background: #f1f3f2;
        color: #7a8580;
    }

    .term-badge i {
        font-size: 10px;
    }

    .term-manage-button {
        min-height: 38px;
        border: 1px solid #cbdad2;
        border-radius: 8px;
        padding: 8px 12px;
        background: #fff;
        color: var(--term-primary);
        font-size: 13px;
        font-weight: 800;
    }

    .term-manage-button:hover {
        border-color: var(--term-primary);
        background: var(--term-primary);
        color: #fff;
    }

    .term-empty {
        padding: 54px 20px;
        text-align: center;
        color: var(--term-muted);
    }

    .term-mobile-list {
        display: none;
    }

    #termModal .modal-dialog {
        max-width: 520px;
    }

    #termModal .modal-content {
        border: 0;
        border-radius: 16px;
        box-shadow: 0 24px 70px rgba(20, 42, 32, 0.24);
        overflow: hidden;
    }

    .term-modal-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        padding: 20px 22px 16px;
        border-bottom: 1px solid var(--term-border);
    }

    .term-modal-header h5 {
        margin: 0;
        color: var(--term-ink);
        font-size: 19px;
        font-weight: 800;
    }

    .term-modal-header p {
        margin: 4px 0 0;
        color: var(--term-muted);
        font-size: 13px;
    }

    .term-modal-body {
        padding: 20px 22px;
    }

    .term-modal-lesson {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 18px;
        padding: 13px;
        border: 1px solid var(--term-border);
        border-radius: 10px;
        background: #fafbfa;
    }

    .term-modal-lesson .term-subject-icon {
        width: 42px;
        height: 42px;
    }

    .term-modal-lesson-label {
        display: block;
        color: var(--term-muted);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.05em;
        text-transform: uppercase;
    }

    #modalLessonTitle {
        color: var(--term-ink);
        font-size: 15px;
        font-weight: 800;
    }

    .term-options-title {
        margin-bottom: 9px;
        color: var(--term-ink);
        font-size: 13px;
        font-weight: 800;
    }

    .term-options {
        display: grid;
        gap: 8px;
    }

    .term-option {
        position: relative;
    }

    .term-option input {
        position: absolute;
        opacity: 0;
    }

    .term-option label {
        min-height: 54px;
        display: flex;
        align-items: center;
        gap: 11px;
        margin: 0;
        padding: 11px 12px;
        border: 1px solid var(--term-border);
        border-radius: 9px;
        color: var(--term-ink);
        cursor: pointer;
        background: #fff;
        transition: 0.16s ease;
    }

    .term-option label::before {
        content: "";
        width: 18px;
        height: 18px;
        flex: 0 0 18px;
        border: 2px solid #bdc9c2;
        border-radius: 5px;
        background: #fff;
    }

    .term-option input:checked + label {
        border-color: #86a798;
        background: #eff6f2;
        color: var(--term-primary-dark);
        font-weight: 800;
    }

    .term-option input:checked + label::before {
        border: 5px solid var(--term-primary);
    }

    .term-note {
        display: flex;
        gap: 9px;
        margin: 16px 0 0;
        padding: 12px;
        border: 1px solid #cfe1d7;
        border-radius: 9px;
        background: #f2f7f4;
        color: #5d7569;
        font-size: 12px;
        line-height: 1.5;
    }

    .term-modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding: 14px 22px;
        border-top: 1px solid var(--term-border);
        background: #fbfcfb;
    }

    .term-modal-footer button {
        min-height: 44px;
        border-radius: 9px;
        padding: 9px 16px;
        font-weight: 800;
    }

    .term-cancel {
        border: 1px solid var(--term-border);
        background: #fff;
        color: #59685f;
    }

    .term-save {
        border: 1px solid var(--term-primary);
        background: var(--term-primary);
        color: #fff;
    }

    @media (max-width: 991px) {
        .term-filter-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .term-filter-button {
            width: 100%;
        }
    }

    @media (max-width: 767px) {
        .term-page {
            padding: 12px;
        }

        .term-hero {
            min-height: 172px;
            align-items: flex-start;
            flex-direction: column;
            gap: 18px;
            padding: 24px 20px;
            border-radius: 14px;
        }

        .term-back {
            width: 100%;
            justify-content: center;
        }

        .term-filter-card {
            padding: 14px;
        }

        .term-filter-grid {
            grid-template-columns: 1fr;
        }

        .term-card-header {
            min-height: 58px;
            padding: 14px 16px;
        }

        .term-table-responsive {
            display: none;
        }

        .term-mobile-list {
            display: grid;
            gap: 10px;
            padding: 12px;
            background: #f7f9f7;
        }

        .term-mobile-card {
            border: 1px solid var(--term-border);
            border-radius: 12px;
            background: #fff;
            padding: 14px;
        }

        .term-mobile-top {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .term-mobile-card h3 {
            margin: 0;
            color: var(--term-ink);
            font-size: 15px;
            font-weight: 800;
        }

        .term-mobile-meta {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin: 13px 0;
            padding: 11px 0;
            border-top: 1px solid #edf1ee;
            border-bottom: 1px solid #edf1ee;
        }

        .term-mobile-meta span {
            display: block;
        }

        .term-mobile-label {
            margin-bottom: 3px;
            color: #8b9891;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .term-mobile-value {
            color: #405247;
            font-size: 12px;
            line-height: 1.35;
        }

        .term-mobile-action {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .term-mobile-action .term-manage-button {
            flex: 0 0 auto;
        }

        #termModal.modal {
            align-items: flex-end;
        }

        #termModal .modal-dialog {
            width: 100%;
            max-width: none;
            margin: 0;
        }

        #termModal .modal-content {
            max-height: 92vh;
            border-radius: 18px 18px 0 0;
        }

        .term-modal-header,
        .term-modal-body,
        .term-modal-footer {
            padding-left: 16px;
            padding-right: 16px;
        }

        .term-modal-body {
            overflow-y: auto;
        }

        .term-modal-footer {
            display: grid;
            grid-template-columns: 1fr 1fr;
            position: sticky;
            bottom: 0;
        }
    }
</style>
@endsection

@section('content')
<div class="term-page">
    <header class="term-hero">
        <div class="term-hero-copy">
            <div class="term-eyebrow">Academic Management</div>
            <h1>Lesson Term Assignments</h1>
            <p>Organize lessons across the academic calendar</p>
        </div>
        <a href="{{ route('admin.lessons.index') }}" class="term-back">
            <i class="fas fa-arrow-left"></i>
            <span>Back to Lessons</span>
        </a>
    </header>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-circle-check me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="term-filter-card">
        <form method="GET" action="{{ route('admin.lessons.term-assignments') }}">
            <div class="term-filter-grid">
                <div class="term-field">
                    <label for="branch_id">Branch</label>
                    <select name="branch_id" id="branch_id" class="form-select">
                        <option value="">All branches</option>
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}" @selected($branchId == $branch->id)>{{ $branch->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="term-field">
                    <label for="course_id">Course</label>
                    <select name="course_id" id="course_id" class="form-select">
                        <option value="">All courses</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}" @selected($courseId == $course->id)>{{ $course->course_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="term-field">
                    <label for="academic_year_id">Academic Year</label>
                    <select name="academic_year_id" id="academic_year_id" class="form-select">
                        <option value="">All academic years</option>
                        @foreach($academicYears as $year)
                            <option value="{{ $year->id }}" @selected($academicYearId == $year->id)>{{ $year->year }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="term-filter-button">
                    <i class="fas fa-sliders me-2"></i>Apply Filters
                </button>
            </div>
        </form>
    </div>

    <section class="term-table-card">
        <div class="term-card-header">
            <h2><i class="fas fa-calendar-days me-2 text-success"></i>Lesson assignments</h2>
            <span class="term-count">{{ count($lessonTermData) }} {{ count($lessonTermData) === 1 ? 'lesson' : 'lessons' }}</span>
        </div>

        <div class="table-responsive term-table-responsive">
            <table class="table term-table">
                <thead>
                    <tr>
                        <th>Lesson</th>
                        <th>Branch</th>
                        <th>Course</th>
                        <th>Teacher</th>
                        <th>Current terms</th>
                        <th class="text-end">Action</th>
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
                            $termNames = !empty($currentTerms)
                                ? \App\Models\Term::whereIn('id', $currentTerms)->pluck('name')->implode(', ')
                                : '';
                        @endphp
                        @if($lesson && $branch && $course)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="term-subject-icon"><i class="fas fa-book-open"></i></span>
                                        <span class="term-lesson-name">{{ $lesson->title }}</span>
                                    </div>
                                </td>
                                <td>{{ $branch->name }}</td>
                                <td>{{ $course->course_name }}</td>
                                <td>{{ $teacherName ?: 'Unassigned' }}</td>
                                <td>
                                    @if($termNames)
                                        <span class="term-badge"><i class="fas fa-circle"></i>{{ $termNames }}</span>
                                    @else
                                        <span class="term-badge empty">No terms assigned</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <button type="button"
                                            class="term-manage-button"
                                            data-bs-toggle="modal"
                                            data-bs-target="#termModal"
                                            data-lesson-id="{{ $lesson->id }}"
                                            data-lesson-title="{{ $lesson->title }}"
                                            data-current-terms="{{ implode(',', $currentTerms) }}">
                                        <i class="fas fa-calendar-check me-1"></i>Manage
                                    </button>
                                </td>
                            </tr>
                        @endif
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="term-empty">
                                    <i class="fas fa-filter-circle-xmark fs-3 d-block mb-2"></i>
                                    No lesson assignments match the selected filters.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="term-mobile-list">
            @forelse($lessonTermData as $data)
                @php
                    $assignment = $data['assignment'];
                    $lesson = $assignment->lesson;
                    $branch = $assignment->branch;
                    $course = $assignment->course;
                    $currentTerms = $data['current_terms'];
                    $termNames = !empty($currentTerms)
                        ? \App\Models\Term::whereIn('id', $currentTerms)->pluck('name')->implode(', ')
                        : '';
                @endphp
                @if($lesson && $branch && $course)
                    <article class="term-mobile-card">
                        <div class="term-mobile-top">
                            <span class="term-subject-icon"><i class="fas fa-book-open"></i></span>
                            <h3>{{ $lesson->title }}</h3>
                        </div>
                        <div class="term-mobile-meta">
                            <div>
                                <span class="term-mobile-label">Branch</span>
                                <span class="term-mobile-value">{{ $branch->name }}</span>
                            </div>
                            <div>
                                <span class="term-mobile-label">Course</span>
                                <span class="term-mobile-value">{{ $course->course_name }}</span>
                            </div>
                        </div>
                        <div class="term-mobile-action">
                            @if($termNames)
                                <span class="term-badge"><i class="fas fa-circle"></i>{{ $termNames }}</span>
                            @else
                                <span class="term-badge empty">No terms assigned</span>
                            @endif
                            <button type="button"
                                    class="term-manage-button"
                                    data-bs-toggle="modal"
                                    data-bs-target="#termModal"
                                    data-lesson-id="{{ $lesson->id }}"
                                    data-lesson-title="{{ $lesson->title }}"
                                    data-current-terms="{{ implode(',', $currentTerms) }}">
                                Manage
                            </button>
                        </div>
                    </article>
                @endif
            @empty
                <div class="term-empty">
                    <i class="fas fa-filter-circle-xmark fs-3 d-block mb-2"></i>
                    No lesson assignments match the selected filters.
                </div>
            @endforelse
        </div>
    </section>
</div>

<div class="modal fade" id="termModal" tabindex="-1" aria-labelledby="termModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="term-modal-header">
                <div>
                    <h5 id="termModalTitle">Manage Lesson Terms</h5>
                    <p>Choose when this lesson should be taught</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="termAssignmentForm" method="POST" action="{{ route('admin.lessons.update-term-assignments') }}">
                @csrf
                <div class="term-modal-body">
                    <input type="hidden" name="lesson_id" id="modalLessonId">
                    <input type="hidden" name="branch_id" value="{{ $branchId }}">
                    <input type="hidden" name="course_id" value="{{ $courseId }}">

                    <div class="term-modal-lesson">
                        <span class="term-subject-icon"><i class="fas fa-book-open"></i></span>
                        <div>
                            <span class="term-modal-lesson-label">Selected lesson</span>
                            <div id="modalLessonTitle"></div>
                        </div>
                    </div>

                    <div class="term-options-title">Select terms</div>
                    <div class="term-options">
                        @foreach($terms as $term)
                            <div class="term-option">
                                <input class="term-checkbox"
                                       type="checkbox"
                                       name="term_ids[]"
                                       value="{{ $term->id }}"
                                       id="term_{{ $term->id }}">
                                <label for="term_{{ $term->id }}">
                                    <span>
                                        {{ $term->name }}
                                        @if($term->academicYear)
                                            <small class="text-muted d-block">{{ $term->academicYear->year }}</small>
                                        @endif
                                    </span>
                                </label>
                            </div>
                        @endforeach
                    </div>

                    <div class="term-note">
                        <i class="fas fa-circle-info mt-1"></i>
                        <span>A lesson may be assigned to more than one term. Changes apply immediately after saving.</span>
                    </div>
                </div>
                <div class="term-modal-footer">
                    <button type="button" class="term-cancel" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="term-save" id="saveTermAssignment">
                        <i class="fas fa-check me-2"></i>Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const termModal = document.getElementById('termModal');

    termModal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        const lessonId = button.dataset.lessonId;
        const lessonTitle = button.dataset.lessonTitle;
        const currentTerms = (button.dataset.currentTerms || '').split(',').filter(Boolean);

        document.getElementById('modalLessonId').value = lessonId;
        document.getElementById('modalLessonTitle').textContent = lessonTitle;

        document.querySelectorAll('.term-checkbox').forEach(function(checkbox) {
            checkbox.checked = currentTerms.includes(checkbox.value);
        });
    });

    document.getElementById('saveTermAssignment').addEventListener('click', async function() {
        const button = this;
        const form = document.getElementById('termAssignmentForm');
        button.disabled = true;
        button.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Saving';

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: new FormData(form)
            });

            if (!response.ok) {
                throw new Error('Request failed');
            }

            window.location.reload();
        } catch (error) {
            console.error(error);
            button.disabled = false;
            button.innerHTML = '<i class="fas fa-check me-2"></i>Save Changes';
            alert('Could not save the term assignments. Please try again.');
        }
    });
});
</script>
@endsection
