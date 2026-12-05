@extends('dos.layout')

@section('title', 'Edit Exam')

@section('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
<style>
    .dos-exam-page {
        --exam-ink: #172b4d;
        --exam-accent: #087e8b;
        max-width: 1440px;
        margin: 0 auto;
    }

    .exam-page-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .exam-page-heading h1 {
        color: var(--exam-ink);
        font-size: clamp(1.5rem, 3vw, 2rem);
        font-weight: 750;
        letter-spacing: -0.035em;
        margin: 0;
    }

    .exam-page-heading p {
        color: #64748b;
        margin: .35rem 0 0;
    }

    .exam-eyebrow {
        color: var(--exam-accent);
        font-size: .72rem;
        font-weight: 800;
        letter-spacing: .12em;
        text-transform: uppercase;
    }

    .exam-form-card {
        border: 1px solid #e6edf2;
        border-radius: 1rem;
        box-shadow: 0 14px 36px rgba(23, 43, 77, .07);
    }

    .exam-form-card:hover {
        transform: none;
    }

    .exam-form-card > .card-body {
        padding: clamp(1rem, 2.4vw, 2rem);
    }

    .dos-exam-page .form-label {
        color: var(--exam-ink);
        font-weight: 650;
    }

    .dos-exam-page .form-control,
    .dos-exam-page .form-select {
        min-height: 46px;
        border-color: #d7e0e7;
        border-radius: .7rem;
    }

    .dos-exam-page textarea.form-control {
        min-height: 90px;
    }

    .select2-container {
        width: 100% !important;
    }

    .select2-container--default .select2-selection--multiple {
        min-height: 46px;
        border: 1px solid #d7e0e7;
        border-radius: .7rem;
        padding: .25rem .4rem;
    }

    .select2-container--default.select2-container--focus .select2-selection--multiple {
        border-color: #73b7c0;
        box-shadow: 0 0 0 .2rem rgba(8, 126, 139, .12);
    }

    .select2-container--default .select2-selection--multiple .select2-selection__choice,
    .select2-container--default .select2-results__option {
        max-width: 100%;
        overflow-wrap: anywhere;
    }

    @media (max-width: 575.98px) {
        .exam-page-heading {
            align-items: stretch;
            flex-direction: column;
        }

        .exam-page-heading .btn,
        .exam-form-actions .btn {
            width: 100%;
        }

        .exam-form-actions {
            flex-direction: column-reverse;
            gap: .65rem;
        }
    }
</style>
@endsection

@section('content')
<div class="container-fluid dos-exam-page">
    <div class="row">
        <div class="col-12">
            <div class="exam-page-heading">
                <div>
                    <span class="exam-eyebrow">DOS / Exams</span>
                    <h1><i class="bi bi-pencil-square me-2" aria-hidden="true"></i>Edit exam</h1>
                    <p>Update the exam details and its assigned courses and lessons.</p>
                </div>
                <a href="{{ route('dos.exams.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Back to Exams
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card exam-form-card">
                <div class="card-body">
                    <form id="dos-exam-form" action="{{ route('dos.exams.update', $exam->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="title" class="form-label">Exam Title *</label>
                                    <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                           id="title" name="title" value="{{ old('title', $exam->title) }}" required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="exam_type" class="form-label">Exam Type *</label>
                                    <select class="form-select @error('exam_type') is-invalid @enderror" 
                                            id="exam_type" name="exam_type" required>
                                        <option value="">Select Exam Type</option>
                                        <option value="Quiz" {{ old('exam_type', $exam->exam_type) == 'Quiz' ? 'selected' : '' }}>Quiz</option>
                                        <option value="Midterm" {{ old('exam_type', $exam->exam_type) == 'Midterm' ? 'selected' : '' }}>Midterm</option>
                                        <option value="Final" {{ old('exam_type', $exam->exam_type) == 'Final' ? 'selected' : '' }}>Final Exam</option>
                                        <option value="Assignment" {{ old('exam_type', $exam->exam_type) == 'Assignment' ? 'selected' : '' }}>Assignment</option>
                                    </select>
                                    @error('exam_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="class_date" class="form-label">Exam Date *</label>
                                    <input type="date" class="form-control @error('class_date') is-invalid @enderror" 
                                           id="class_date" name="class_date" value="{{ old('class_date', $exam->class_date->format('Y-m-d')) }}" required>
                                    @error('class_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="total_marks" class="form-label">Total Marks *</label>
                                    <input type="number" class="form-control @error('total_marks') is-invalid @enderror" 
                                           id="total_marks" name="total_marks" value="{{ old('total_marks', $exam->total_marks) }}" min="1" required>
                                    @error('total_marks')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="exam_weight" class="form-label">Exam Weight (%) *</label>
                                    <input type="number" class="form-control @error('exam_weight') is-invalid @enderror" 
                                           id="exam_weight" name="exam_weight" value="{{ old('exam_weight', $exam->exam_weight) }}" min="1" max="100" required>
                                    @error('exam_weight')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="token_cost" class="form-label">Token Cost *</label>
                                    <div class="input-group">
                                        <input type="number" class="form-control @error('token_cost') is-invalid @enderror" 
                                               id="token_cost" name="token_cost" value="{{ old('token_cost', $exam->token_cost ?? 10) }}" min="0" required>
                                        <span class="input-group-text">tokens</span>
                                    </div>
                                    <small class="form-text text-muted">
                                        Set to 10 if left empty (default)
                                    </small>
                                    @error('token_cost')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="branch_id" class="form-label">Branch *</label>
                                    <select class="form-select @error('branch_id') is-invalid @enderror" 
                                            id="branch_id" name="branch_id" required>
                                        <option value="">Select Branch</option>
                                        @foreach($branches as $branch)
                                            <option value="{{ $branch->id }}" {{ old('branch_id', $exam->branch_id) == $branch->id ? 'selected' : '' }}>
                                                {{ $branch->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('branch_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="academic_year_id" class="form-label">Academic Year *</label>
                                    <select class="form-select @error('academic_year_id') is-invalid @enderror" 
                                            id="academic_year_id" name="academic_year_id" required>
                                        <option value="">Select Academic Year</option>
                                        @foreach($academicYears as $year)
                                            <option value="{{ $year->id }}" {{ old('academic_year_id', $exam->academic_year_id) == $year->id ? 'selected' : '' }}>
                                                {{ $year->year }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('academic_year_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="teacher_id" class="form-label">Teacher *</label>
                                    <select class="form-select @error('teacher_id') is-invalid @enderror" 
                                            id="teacher_id" name="teacher_id" required>
                                        <option value="">Select Teacher</option>
                                        @foreach($teachers as $teacher)
                                            <option value="{{ $teacher->id }}" {{ old('teacher_id', $exam->teacher_id) == $teacher->id ? 'selected' : '' }}>
                                                {{ $teacher->teacher_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('teacher_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="term_id" class="form-label">Term *</label>
                                    <select class="form-select @error('term_id') is-invalid @enderror" 
                                            id="term_id" name="term_id" required>
                                        <option value="">Select Term</option>
                                        @foreach($terms as $term)
                                            <option value="{{ $term->id }}" {{ old('term_id', $exam->term_id) == $term->id ? 'selected' : '' }}>
                                                {{ $term->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('term_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="course_ids" class="form-label">Courses *</label>
                                    <select class="form-select @error('course_ids') is-invalid @enderror"
                                            id="course_ids" name="course_ids[]" multiple required
                                            data-ajax-url="{{ route('dos.exams.search.courses') }}"
                                            data-placeholder="Type to search courses">
                                        @foreach($courses->whereIn('id', (array) old('course_ids', $exam->courses->pluck('id')->toArray())) as $course)
                                            <option value="{{ $course->id }}" selected>
                                                {{ $course->course_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="form-text text-muted">Type to search courses in the selected branch. Multiple choices are supported.</small>
                                    @error('course_ids')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="lesson_ids" class="form-label">Lessons *</label>
                                    <select class="form-select @error('lesson_ids') is-invalid @enderror"
                                            id="lesson_ids" name="lesson_ids[]" multiple required
                                            data-ajax-url="{{ route('dos.exams.search.lessons') }}"
                                            data-placeholder="Type to search lessons">
                                        @foreach($lessons->whereIn('id', (array) old('lesson_ids', $exam->lessons->pluck('id')->toArray())) as $lesson)
                                            <option value="{{ $lesson->id }}" selected>
                                                {{ $lesson->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="form-text text-muted">Choose courses first, then type to search their lessons.</small>
                                    @error('lesson_ids')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="3">{{ old('description', $exam->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      id="notes" name="notes" rows="2">{{ old('notes', $exam->notes) }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="exam_password" class="form-label">Exam Password</label>
                            <input type="text" class="form-control @error('exam_password') is-invalid @enderror" 
                                   id="exam_password" name="exam_password" value="{{ old('exam_password', $exam->exam_password) }}" 
                                   placeholder="Leave empty for no password">
                            @error('exam_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between exam-form-actions">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Update Exam
                            </button>
                            <a href="{{ route('dos.exams.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    const branchSelect = $('#branch_id');
    const courseSelect = $('#course_ids');
    const lessonSelect = $('#lesson_ids');
    let resettingSelections = false;

    function remoteOptions(select, extraData) {
        select.select2({
            width: '100%',
            placeholder: select.data('placeholder'),
            minimumInputLength: 1,
            ajax: {
                url: select.data('ajax-url'),
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return Object.assign({
                        term: params.term || '',
                        page: params.page || 1,
                        branch_id: branchSelect.val()
                    }, extraData ? extraData() : {});
                },
                processResults: function (data) {
                    return data;
                }
            }
        });
    }

    remoteOptions(courseSelect);
    remoteOptions(lessonSelect, function () {
        return { course_ids: courseSelect.val() || [] };
    });

    function syncSelectAvailability() {
        courseSelect.prop('disabled', !branchSelect.val());
        lessonSelect.prop('disabled', !branchSelect.val() || !(courseSelect.val() || []).length);
    }

    branchSelect.on('change', function () {
        resettingSelections = true;
        courseSelect.val(null).trigger('change');
        lessonSelect.val(null).trigger('change');
        resettingSelections = false;
        syncSelectAvailability();
    });

    courseSelect.on('change', function () {
        if (!resettingSelections) {
            lessonSelect.val(null).trigger('change');
        }
        syncSelectAvailability();
    });

    lessonSelect.on('select2:select', function (event) {
        const teacherId = event.params.data.teacher_id;
        if (teacherId) {
            $('#teacher_id').val(String(teacherId)).trigger('change');
        }
    });

    // Set default token cost to 10 if empty
    $('#token_cost').on('blur', function() {
        if ($(this).val() === '' || $(this).val() === '0') {
            $(this).val(10);
        }
    });

    // Form validation
    $('form').on('submit', function(e) {
        var tokenCost = parseInt($('#token_cost').val());
        if (isNaN(tokenCost) || tokenCost < 0) {
            e.preventDefault();
            $('#token_cost').val(10);
            alert('Token cost has been set to 10 (default)');
            return false;
        }
    });

    syncSelectAvailability();
});
</script>
@endsection
