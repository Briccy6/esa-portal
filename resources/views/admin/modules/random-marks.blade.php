@extends('admin.layout')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="bi bi-shuffle me-2"></i>Generate Random Test Marks
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.modules.index') }}" class="btn btn-secondary btn-sm">
                            <i class="bi bi-arrow-left"></i> Back to Modules
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <strong>Note:</strong> This will generate random test marks for students who don't already have marks for the selected lesson. The marks will be generated silently without notifying anyone.
                    </div>

                    <form method="POST" action="{{ route('admin.modules.generate-random-marks') }}">
                        @csrf

                        <div class="row">
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="course_id" class="form-label">Course</label>
                                    <select class="form-select" id="course_id" name="course_id" required onchange="loadLessons()">
                                        <option value="">Select Course</option>
                                        @foreach($courses as $course)
                                            <option value="{{ $course->id }}" {{ $courseId == $course->id ? 'selected' : '' }}>
                                                {{ $course->course_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="branch_id" class="form-label">Branch</label>
                                    <select class="form-select" id="branch_id" name="branch_id" required>
                                        <option value="">Select Branch</option>
                                        @foreach($branches as $branch)
                                            <option value="{{ $branch->id }}" {{ $branchId == $branch->id ? 'selected' : '' }}>
                                                {{ $branch->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="term_id" class="form-label">Term</label>
                                    <select class="form-select" id="term_id" name="term_id" required>
                                        <option value="">Select Term</option>
                                        @foreach($terms as $term)
                                            <option value="{{ $term->id }}" {{ $termId == $term->id ? 'selected' : '' }}>
                                                {{ $term->name }} - {{ $term->academicYear->year ?? '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="lesson_id" class="form-label">Lesson</label>
                                    <select class="form-select" id="lesson_id" name="lesson_id" required>
                                        <option value="">Select Course First</option>
                                        @foreach($lessons as $lesson)
                                            <option value="{{ $lesson->id }}">{{ $lesson->title }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="min_mark" class="form-label">Minimum Mark</label>
                                    <input type="number" class="form-control" id="min_mark" name="min_mark" min="0" required>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="max_mark" class="form-label">Maximum Mark</label>
                                    <input type="number" class="form-control" id="max_mark" name="max_mark" min="0" required>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="marks_out_of" class="form-label">Marks Out Of</label>
                                    <input type="number" class="form-control" id="marks_out_of" name="marks_out_of" min="1" required>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label class="form-label">&nbsp;</label>
                                    <button type="submit" class="btn btn-warning w-100" onclick="return confirm('Are you sure you want to generate random marks? This cannot be undone.')">
                                        <i class="bi bi-shuffle"></i> Generate Marks
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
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
