@extends('admin.layout')

@section('title', 'Edit Module')

@section('styles')
@include('admin.modules._module-styles')
@endsection

@section('content')
<div class="module-page">
    <header class="module-hero">
        <div class="module-hero-copy">
            <div class="module-eyebrow">Academic Management</div>
            <h1>Edit Module</h1>
            <p>Update module details and lesson assignments</p>
        </div>
        <div class="module-actions"><a href="{{ route('admin.modules.index') }}" class="module-btn module-btn-outline"><i class="fas fa-arrow-left"></i>Back to Modules</a></div>
    </header>

    @if(session('success'))<div class="alert alert-success alert-dismissible fade show"><i class="fas fa-circle-check me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif
    @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

    <section class="module-panel mb-4">
        <div class="module-panel-header"><h2><i class="fas fa-pen-to-square me-2 text-success"></i>{{ $module->name }}</h2></div>
        <form method="POST" action="{{ route('admin.modules.update', $module) }}">
            @csrf @method('PUT')
            <div class="module-form-body">
                <div class="module-form-grid">
                    <div class="module-form-group full"><label for="name">Module Name</label><input type="text" class="form-control" id="name" name="name" value="{{ old('name', $module->name) }}" required></div>
                    <div class="module-form-group full">
                        <label for="course_ids">Courses</label>
                        <select class="form-select module-course-select" id="course_ids" name="course_ids[]" data-placeholder="Search and select courses" multiple required>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}" {{ in_array($course->id, old('course_ids', $module->courses->pluck('id')->toArray())) ? 'selected' : '' }}>{{ $course->course_name }}</option>
                            @endforeach
                        </select>
                        <small class="module-field-hint">Search, then select every course this module belongs to.</small>
                    </div>
                    <div class="module-form-group">
                        <label for="academic_year_id">Academic Year</label>
                        <select class="form-select" id="academic_year_id" name="academic_year_id" required>@foreach($academicYears as $year)<option value="{{ $year->id }}" @selected(old('academic_year_id', $module->academic_year_id) == $year->id)>{{ $year->year }}</option>@endforeach</select>
                    </div>
                </div>
            </div>
            <div class="module-form-footer"><a href="{{ route('admin.modules.index') }}" class="module-btn module-btn-ghost">Cancel</a><button type="submit" class="module-btn module-btn-green"><i class="fas fa-check"></i>Update Module</button></div>
        </form>
    </section>

    <section class="module-panel">
        <div class="module-panel-header"><h2><i class="fas fa-book-open me-2 text-success"></i>Lessons in this Module</h2><span class="module-count">{{ $module->lessons->count() }} lessons</span></div>
        <div class="module-form-body">
            <div class="module-lesson-list">
                @forelse($module->lessons as $lesson)
                    <div class="module-lesson-row">
                        <span><i class="fas fa-book-open me-2 text-success"></i>{{ $lesson->title }}</span>
                        <form action="{{ route('admin.modules.remove-lesson', [$module, $lesson]) }}" method="POST">@csrf @method('DELETE')<button type="submit" class="module-btn module-btn-danger" onclick="return confirm('Remove this lesson from the module?')"><i class="fas fa-trash me-1"></i>Remove</button></form>
                    </div>
                @empty
                    <div class="module-empty">No lessons assigned to this module yet.</div>
                @endforelse
            </div>

            @if($availableLessons->count() > 0)
                <form method="POST" action="{{ route('admin.modules.add-lesson', $module) }}" class="mt-3">
                    @csrf
                    <div class="module-random-grid" style="grid-template-columns:minmax(0,1fr) 170px">
                        <div class="module-form-group"><label for="lesson_id">Add a lesson</label><select name="lesson_id" id="lesson_id" class="form-select" required><option value="">Select lesson</option>@foreach($availableLessons as $lesson)<option value="{{ $lesson->id }}">{{ $lesson->title }}</option>@endforeach</select></div>
                        <div class="module-form-group"><label>&nbsp;</label><button type="submit" class="module-submit w-100"><i class="fas fa-plus me-2"></i>Add Lesson</button></div>
                    </div>
                </form>
            @else
                <div class="module-warning mt-3"><i class="fas fa-circle-info"></i><span>All available lessons for this course and academic year are already in this module.</span></div>
            @endif
        </div>
    </section>
</div>
@endsection

@section('scripts')
<script>
$(function () {
    $('#course_ids').select2({
        width: '100%',
        closeOnSelect: false,
        placeholder: $('#course_ids').data('placeholder')
    });
});
</script>
@endsection
