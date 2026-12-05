@extends('admin.layout')

@section('title', 'Copy Fee Structures')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">
                        <i class="bi bi-copy"></i> Copy Course Fee Structures
                    </h4>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i>
                        <strong>How it works:</strong> This will copy all course fee structures from the source term to the target term for the selected branches and courses. Existing fee structures in the target term will be skipped.
                    </div>

                    <form action="{{ route('admin.course.copy-fees') }}" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="from_term_id" class="form-label">Copy From Term *</label>
                                    <select class="form-select" id="from_term_id" name="from_term_id" required>
                                        <option value="">Select Source Term</option>
                                        @foreach($terms as $term)
                                            <option value="{{ $term->id }}" {{ old('from_term_id') == $term->id ? 'selected' : '' }}>
                                                {{ $term->name }} (Academic Year: {{ $term->academic_year->year ?? 'N/A' }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="to_term_id" class="form-label">Copy To Term *</label>
                                    <select class="form-select" id="to_term_id" name="to_term_id" required>
                                        <option value="">Select Target Term</option>
                                        @foreach($terms as $term)
                                            <option value="{{ $term->id }}" {{ old('to_term_id') == $term->id ? 'selected' : '' }}>
                                                {{ $term->name }} (Academic Year: {{ $term->academic_year->year ?? 'N/A' }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Branches *</label>
                            <div class="border p-3 rounded" style="max-height: 300px; overflow-y: auto;">
                                @foreach($branches as $branch)
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox"
                                               id="branch_{{ $branch->id }}"
                                               name="branch_ids[]"
                                               value="{{ $branch->id }}"
                                               checked>
                                        <label class="form-check-label" for="branch_{{ $branch->id }}">
                                            {{ $branch->name }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                            <div class="mt-2">
                                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="toggleAllBranches(true)">
                                    Select All
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="toggleAllBranches(false)">
                                    Deselect All
                                </button>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Courses (Optional - Leave empty to copy all courses)</label>
                            <div class="border p-3 rounded" style="max-height: 300px; overflow-y: auto;">
                                @foreach($courses as $course)
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox"
                                               id="course_{{ $course->id }}"
                                               name="course_ids[]"
                                               value="{{ $course->id }}">
                                        <label class="form-check-label" for="course_{{ $course->id }}">
                                            {{ $course->course_name }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                            <div class="mt-2">
                                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="toggleAllCourses(true)">
                                    Select All
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="toggleAllCourses(false)">
                                    Deselect All
                                </button>
                            </div>
                            <small class="form-text text-muted">If no courses are selected, all courses will be copied.</small>
                        </div>

                        <div class="mb-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-copy"></i> Copy Fee Structures
                            </button>
                            <a href="{{ route('admin.course.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Back to Courses
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleAllBranches(select) {
    const checkboxes = document.querySelectorAll('input[name="branch_ids[]"]');
    checkboxes.forEach(checkbox => {
        checkbox.checked = select;
    });
}

function toggleAllCourses(select) {
    const checkboxes = document.querySelectorAll('input[name="course_ids[]"]');
    checkboxes.forEach(checkbox => {
        checkbox.checked = select;
    });
}

// Prevent selecting same term for both
document.getElementById('from_term_id').addEventListener('change', function() {
    const toTerm = document.getElementById('to_term_id');
    if (toTerm.value === this.value) {
        toTerm.value = '';
    }
});

document.getElementById('to_term_id').addEventListener('change', function() {
    const fromTerm = document.getElementById('from_term_id');
    if (fromTerm.value === this.value) {
        fromTerm.value = '';
    }
});
</script>
@endsection
