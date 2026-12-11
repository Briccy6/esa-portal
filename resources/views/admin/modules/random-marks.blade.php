@extends('admin.layout')

@section('title', 'Generate Random Marks')

@section('styles')
@include('admin.modules._module-styles')
@endsection

@section('content')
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

    <section class="module-panel">
        <div class="module-panel-header"><h2><i class="fas fa-shuffle me-2 text-success"></i>Mark Generation</h2></div>
        <form method="POST" action="{{ route('admin.modules.generate-random-marks') }}">
            @csrf
            <div class="module-form-body">
                <div class="module-warning"><i class="fas fa-triangle-exclamation"></i><span><strong>Important:</strong> Random marks are generated only for students who do not already have marks for the selected lesson. This action cannot be undone.</span></div>
                <div class="module-random-grid">
                    <div class="module-form-group">
                        <label for="course_id">Course</label>
                        <select class="form-select" id="course_id" name="course_id" required onchange="loadLessons()">
                            <option value="">Select course</option>
                            @foreach($courses as $course)<option value="{{ $course->id }}" @selected($courseId == $course->id)>{{ $course->course_name }}</option>@endforeach
                        </select>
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
                        <label for="lesson_id">Lesson</label>
                        <select class="form-select" id="lesson_id" name="lesson_id" required>
                            <option value="">Select a course first</option>
                            @foreach($lessons as $lesson)<option value="{{ $lesson->id }}" @selected(old('lesson_id') == $lesson->id)>{{ $lesson->title }}</option>@endforeach
                        </select>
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
function loadLessons() {
    const courseId = document.getElementById('course_id').value;
    if (courseId) {
        // Reload page with selected course
        window.location.href = `{{ route('admin.modules.random-marks') }}?course_id=${courseId}`;
    }
}
</script>
@endsection
