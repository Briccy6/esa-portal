@extends('admin.layout')

@section('title', 'Create Module')

@section('styles')
@include('admin.modules._module-styles')
@endsection

@section('content')
<div class="module-page">
    <header class="module-hero">
        <div class="module-hero-copy">
            <div class="module-eyebrow">Academic Management</div>
            <h1>Create Module</h1>
            <p>Add a new course module to the academic structure</p>
        </div>
        <div class="module-actions">
            <a href="{{ route('admin.modules.index') }}" class="module-btn module-btn-outline"><i class="fas fa-arrow-left"></i>Back to Modules</a>
        </div>
    </header>

    @if($errors->any())
        <div class="alert alert-danger"><strong>Please correct the following:</strong><ul class="mb-0 mt-2">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif

    <section class="module-panel">
        <div class="module-panel-header"><h2><i class="fas fa-plus-circle me-2 text-success"></i>Module details</h2></div>
        <form method="POST" action="{{ route('admin.modules.store') }}">
            @csrf
            <div class="module-form-body">
                <div class="module-form-grid">
                    <div class="module-form-group full">
                        <label for="name">Module Name</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" placeholder="Enter module name" required>
                    </div>
                    <div class="module-form-group full">
                        <label for="course_ids">Courses</label>
                        <select class="form-select module-course-select" id="course_ids" name="course_ids[]" data-placeholder="Search and select courses" multiple required>
                            @foreach($courses as $course)<option value="{{ $course->id }}" @selected(in_array($course->id, old('course_ids', [])))>{{ $course->course_name }}</option>@endforeach
                        </select>
                        <small class="module-field-hint">Search, then select every course this module belongs to.</small>
                    </div>
                    <div class="module-form-group">
                        <label for="academic_year_id">Academic Year</label>
                        <select class="form-select" id="academic_year_id" name="academic_year_id" required>
                            <option value="">Select academic year</option>
                            @foreach($academicYears as $year)<option value="{{ $year->id }}" @selected(old('academic_year_id') == $year->id)>{{ $year->year }}</option>@endforeach
                        </select>
                    </div>
                </div>
            </div>
            <div class="module-form-footer">
                <a href="{{ route('admin.modules.index') }}" class="module-btn module-btn-ghost">Cancel</a>
                <button type="submit" class="module-btn module-btn-green"><i class="fas fa-check"></i>Create Module</button>
            </div>
        </form>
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
