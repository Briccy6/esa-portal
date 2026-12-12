@extends('admin.layout')

@section('title', 'Generate Random Marks')

@section('styles')
@include('admin.modules._module-styles')
<style>
.module-random-panel{overflow:visible}
.module-multiselect{position:relative}
.module-multiselect-trigger{height:46px;display:flex;align-items:center;justify-content:space-between;gap:12px;padding:0 13px;border:1px solid var(--mp-border);border-radius:9px;background:#fbfcfb;color:var(--mp-ink);cursor:pointer;list-style:none}
.module-multiselect-trigger::-webkit-details-marker{display:none}
.module-multiselect[open] .module-multiselect-trigger{border-color:#719889;box-shadow:0 0 0 3px rgba(49,93,77,.11)}
.module-multiselect-menu{position:absolute;top:calc(100% + 6px);right:0;left:0;z-index:5;max-height:270px;overflow:auto;padding:6px;border:1px solid var(--mp-border);border-radius:10px;background:#fff;box-shadow:0 12px 28px rgba(27,59,45,.15)}
.module-multiselect-option{display:flex;align-items:center;gap:10px;padding:10px;border-radius:7px;color:var(--mp-ink);cursor:pointer}
.module-multiselect-option:hover{background:#f2f6f3}
.module-multiselect-option input{width:16px;height:16px;margin:0;accent-color:var(--mp-primary);flex:0 0 auto}
.module-multiselect-option-copy{display:grid;gap:2px}
.module-multiselect-option-copy small{color:var(--mp-muted);font-size:11px}
.module-multiselect-empty{margin:0;padding:10px;color:var(--mp-muted);font-size:13px}
.module-selected-items{display:flex;flex-wrap:wrap;gap:6px;margin-top:8px}
.module-selected-chip{display:inline-flex;align-items:center;max-width:100%;padding:5px 9px;border-radius:999px;background:#edf4f0;color:var(--mp-primary);font-size:12px;font-weight:700}
.module-multiselect-help{display:block;margin-top:6px;color:var(--mp-muted);font-size:12px}
@media(max-width:767px){.module-multiselect-menu{max-height:220px}}
</style>
@endsection

@section('content')
@php
    $selectedCourseIds = array_map('strval', (array) old('course_id', $courseIds ?? []));
    $selectedLessonIds = array_map('strval', (array) old('lesson_id', []));
@endphp
<div class="module-page">
    <header class="module-hero">
        <div class="module-hero-copy">
            <div class="module-eyebrow">Academic Management</div>
            <h1>Generate Random Marks</h1>
            <p>Create test marks for a selected lesson and student group</p>
        </div>
        <div class="module-actions"><a href="{{ route('admin.modules.index') }}" class="module-btn module-btn-outline"><i class="fas fa-arrow-left"></i>Back to Modules</a></div>
    </header>

    @if($errors->any())<div class="alert alert-danger"><strong>Please correct the following:</strong><ul class="mb-0 mt-2">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

    <section class="module-panel module-random-panel">
        <div class="module-panel-header"><h2><i class="fas fa-shuffle me-2 text-success"></i>Mark Generation</h2></div>
        <form method="POST" action="{{ route('admin.modules.generate-random-marks') }}">
            @csrf
            <div class="module-form-body">
                <div class="module-warning"><i class="fas fa-triangle-exclamation"></i><span><strong>Important:</strong> Random marks are generated only for students who do not already have marks for the selected lessons. This action cannot be undone.</span></div>
                <div class="module-random-grid">
                    <div class="module-form-group wide">
                        <label id="course_label">Courses</label>
                        <details class="module-multiselect" id="course_dropdown">
                            <summary class="module-multiselect-trigger" aria-labelledby="course_label" aria-required="true">
                                <span id="course_summary">Select courses</span><i class="fas fa-chevron-down" aria-hidden="true"></i>
                            </summary>
                            <div class="module-multiselect-menu" id="course_options" role="group" aria-labelledby="course_label">
                                @forelse($courses as $course)
                                    <label class="module-multiselect-option">
                                        <input type="checkbox" name="course_id[]" value="{{ $course->id }}" @checked(in_array((string) $course->id, $selectedCourseIds, true))>
                                        <span class="module-multiselect-option-copy">{{ $course->course_name }}</span>
                                    </label>
                                @empty
                                    <p class="module-multiselect-empty">No courses available.</p>
                                @endforelse
                            </div>
                        </details>
                        <div class="module-selected-items" id="course_selected" aria-live="polite"></div>
                        <small class="module-multiselect-help">Select one or more courses from the dropdown.</small>
                    </div>
                    <div class="module-form-group">
                        <label for="branch_id">Branch</label>
                        <select class="form-select" id="branch_id" name="branch_id" required>
                            <option value="">Select branch</option>
                            @foreach($branches as $branch)<option value="{{ $branch->id }}" @selected($branchId == $branch->id)>{{ $branch->name }}</option>@endforeach
                        </select>
                    </div>
                    <div class="module-form-group">
                        <label for="term_id">Term</label>
                        <select class="form-select" id="term_id" name="term_id" required>
                            <option value="">Select term</option>
                            @foreach($terms as $term)<option value="{{ $term->id }}" @selected($termId == $term->id)>{{ $term->name }} - {{ $term->academicYear->year ?? '' }}</option>@endforeach
                        </select>
                    </div>
                    <div class="module-form-group wide">
                        <label id="lesson_label">Lessons</label>
                        <details class="module-multiselect" id="lesson_dropdown">
                            <summary class="module-multiselect-trigger" aria-labelledby="lesson_label" aria-required="true">
                                <span id="lesson_summary">Select courses first</span><i class="fas fa-chevron-down" aria-hidden="true"></i>
                            </summary>
                            <div class="module-multiselect-menu" id="lesson_options" role="group" aria-labelledby="lesson_label">
                                @forelse($lessons as $lesson)
                                    <label class="module-multiselect-option">
                                        <input type="checkbox" name="lesson_id[]" value="{{ $lesson->id }}" data-course-id="{{ $lesson->course_id }}" data-course-name="{{ $lesson->course->course_name ?? 'Course' }}" @checked(in_array((string) $lesson->id, $selectedLessonIds, true))>
                                        <span class="module-multiselect-option-copy">{{ $lesson->title }}<small>{{ $lesson->course->course_name ?? 'Course' }}</small></span>
                                    </label>
                                @empty
                                    <p class="module-multiselect-empty">Select courses to see available lessons.</p>
                                @endforelse
                            </div>
                        </details>
                        <div class="module-selected-items" id="lesson_selected" aria-live="polite"></div>
                        <small class="module-multiselect-help">Select one or more lessons from the chosen courses.</small>
                    </div>
                    <div class="module-form-group"><label for="min_mark">Minimum Mark</label><input type="number" class="form-control" id="min_mark" name="min_mark" min="0" value="{{ old('min_mark') }}" required></div>
                    <div class="module-form-group"><label for="max_mark">Maximum Mark</label><input type="number" class="form-control" id="max_mark" name="max_mark" min="0" value="{{ old('max_mark') }}" required></div>
                    <div class="module-form-group"><label for="marks_out_of">Marks Out Of</label><input type="number" class="form-control" id="marks_out_of" name="marks_out_of" min="1" value="{{ old('marks_out_of') }}" required></div>
                </div>
            </div>
            <div class="module-form-footer">
                <a href="{{ route('admin.modules.index') }}" class="module-btn module-btn-ghost">Cancel</a>
                <button type="submit" class="module-btn module-btn-green" onclick="return confirm('Generate random marks? This cannot be undone.')"><i class="fas fa-shuffle"></i>Generate Marks</button>
            </div>
        </form>
    </section>
</div>

<script>
const courseOptions = document.getElementById('course_options');
const lessonOptions = document.getElementById('lesson_options');
let lessonLoadRequest = 0;

function getSelectedOptions(container) {
    return Array.from(container.querySelectorAll('input[type="checkbox"]:checked'));
}

function renderSelected(containerId, summaryId, options, placeholder, noun) {
    const container = document.getElementById(containerId);
    const summary = document.getElementById(summaryId);
    container.replaceChildren();

    if (options.length === 0) {
        summary.textContent = placeholder;
        return;
    }

    summary.textContent = `${options.length} ${noun} selected`;
    options.forEach(option => {
        const chip = document.createElement('span');
        chip.className = 'module-selected-chip';
        chip.textContent = option.dataset.title || option.closest('label').querySelector('.module-multiselect-option-copy').childNodes[0].textContent.trim();
        if (option.dataset.courseName) {
            chip.textContent += ` · ${option.dataset.courseName}`;
        }
        container.appendChild(chip);
    });
}

function syncSelectionDisplays() {
    renderSelected('course_selected', 'course_summary', getSelectedOptions(courseOptions), 'Select courses', 'courses');
    renderSelected('lesson_selected', 'lesson_summary', getSelectedOptions(lessonOptions), 'Select lessons', 'lessons');
}

function addLessonOption(lesson, selectedLessonIds) {
    const label = document.createElement('label');
    label.className = 'module-multiselect-option';

    const checkbox = document.createElement('input');
    checkbox.type = 'checkbox';
    checkbox.name = 'lesson_id[]';
    checkbox.value = lesson.id;
    checkbox.dataset.courseId = lesson.course_id;
    checkbox.dataset.courseName = lesson.course_name;
    checkbox.dataset.title = lesson.title;
    checkbox.checked = selectedLessonIds.includes(String(lesson.id));

    const copy = document.createElement('span');
    copy.className = 'module-multiselect-option-copy';
    const title = document.createElement('span');
    title.textContent = lesson.title;
    const course = document.createElement('small');
    course.textContent = lesson.course_name;
    copy.append(title, course);
    label.append(checkbox, copy);
    lessonOptions.appendChild(label);
}

function loadLessons() {
    const requestId = ++lessonLoadRequest;
    const selectedCourses = getSelectedOptions(courseOptions).map(option => option.value);
    const selectedLessonIds = getSelectedOptions(lessonOptions).map(option => option.value);
    lessonOptions.replaceChildren();

    if (selectedCourses.length === 0) {
        const empty = document.createElement('p');
        empty.className = 'module-multiselect-empty';
        empty.textContent = 'Select courses to see available lessons.';
        lessonOptions.appendChild(empty);
        syncSelectionDisplays();
        return;
    }

    const params = new URLSearchParams();
    selectedCourses.forEach(courseId => params.append('course_ids[]', courseId));

    const loading = document.createElement('p');
    loading.className = 'module-multiselect-empty';
    loading.textContent = 'Loading lessons...';
    lessonOptions.appendChild(loading);
    syncSelectionDisplays();

    fetch(`{{ route('admin.modules.get-lessons-for-courses') }}?${params.toString()}`, {
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`Lesson request failed (${response.status}).`);
        }
        return response.json();
    })
    .then(data => {
        if (requestId !== lessonLoadRequest) {
            return;
        }
        lessonOptions.replaceChildren();
        if (data.success && Array.isArray(data.lessons) && data.lessons.length > 0) {
            data.lessons.forEach(lesson => addLessonOption(lesson, selectedLessonIds));
        } else {
            const empty = document.createElement('p');
            empty.className = 'module-multiselect-empty';
            empty.textContent = 'No lessons found for the selected courses.';
            lessonOptions.appendChild(empty);
        }
        syncSelectionDisplays();
    })
    .catch(error => {
        if (requestId !== lessonLoadRequest) {
            return;
        }
        console.error('Error loading lessons:', error);
        lessonOptions.replaceChildren();
        const errorMessage = document.createElement('p');
        errorMessage.className = 'module-multiselect-empty';
        errorMessage.textContent = 'Lessons could not be loaded. Please change the selected courses or try again.';
        lessonOptions.appendChild(errorMessage);
    });
}

courseOptions.addEventListener('change', loadLessons);
lessonOptions.addEventListener('change', syncSelectionDisplays);
syncSelectionDisplays();
</script>
@endsection
