@extends('dos.layout')

@section('title', 'Create Exam')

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

    .select2-container--default .select2-selection--multiple .select2-selection__choice {
        max-width: 100%;
        overflow-wrap: anywhere;
    }

    .select2-container--default .select2-results__option {
        overflow-wrap: anywhere;
    }

    @media (max-width: 575.98px) {
        .exam-page-heading {
            align-items: stretch;
            flex-direction: column;
        }

        .exam-page-heading .btn {
            width: 100%;
        }

        .exam-form-actions {
            flex-direction: column-reverse;
            gap: .65rem;
        }

        .exam-form-actions .btn {
            width: 100%;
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
                    <h1><i class="bi bi-plus-circle me-2" aria-hidden="true"></i>Create an exam</h1>
                    <p>Set the exam details, choose its classes, and prepare the question source.</p>
                </div>
                <a href="{{ route('dos.exams.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Back to Exams
                </a>
            </div>

            @if(auth('staff')->user()->branches->count() > 0)
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <i class="bi bi-info-circle"></i>
                    <strong>Branch Access:</strong> You can only create exams for courses and lessons in your assigned branches: 
                    <strong>{{ auth('staff')->user()->branches->pluck('branch_name')->implode(', ') }}</strong>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card exam-form-card">
                <div class="card-body">
                    <form id="dos-exam-form" action="{{ route('dos.exams.store') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="title" class="form-label">Exam Title *</label>
                                    <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                           id="title" name="title" value="{{ old('title') }}" required>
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
                                        <option value="Quiz" {{ old('exam_type') == 'Quiz' ? 'selected' : '' }}>Quiz</option>
                                        <option value="Midterm" {{ old('exam_type') == 'Midterm' ? 'selected' : '' }}>Midterm</option>
                                        <option value="Final" {{ old('exam_type') == 'Final' ? 'selected' : '' }}>Final Exam</option>
                                        <option value="Assignment" {{ old('exam_type') == 'Assignment' ? 'selected' : '' }}>Assignment</option>
                                    </select>
                                    @error('exam_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="3">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="exam_weight" class="form-label">Exam Weight (%) *</label>
                                    <input type="number" class="form-control @error('exam_weight') is-invalid @enderror" 
                                           id="exam_weight" name="exam_weight" value="{{ old('exam_weight', 100) }}" 
                                           min="1" max="100" required>
                                    @error('exam_weight')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="total_marks" class="form-label">Total Marks *</label>
                                    <input type="number" class="form-control @error('total_marks') is-invalid @enderror" 
                                           id="total_marks" name="total_marks" value="{{ old('total_marks', 100) }}" 
                                           min="1" required>
                                    @error('total_marks')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="class_date" class="form-label">Exam Date *</label>
                                    <input type="date" class="form-control @error('class_date') is-invalid @enderror" 
                                           id="class_date" name="class_date" value="{{ old('class_date') }}" required>
                                    @error('class_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="branch_id" class="form-label">Branch *</label>
                                    <select class="form-select @error('branch_id') is-invalid @enderror" 
                                            id="branch_id" name="branch_id" required>
                                        <option value="">Select Branch</option>
                                        @foreach($branches as $branch)
                                            <option value="{{ $branch->id }}" {{ old('branch_id') == $branch->id ? 'selected' : '' }}>
                                                {{ $branch->branch_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('branch_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="academic_year_id" class="form-label">Academic Year *</label>
                                    <select class="form-select @error('academic_year_id') is-invalid @enderror" 
                                            id="academic_year_id" name="academic_year_id" required>
                                        <option value="">Select Academic Year</option>
                                        @foreach($academicYears as $year)
                                            <option value="{{ $year->id }}" {{ old('academic_year_id') == $year->id ? 'selected' : '' }}>
                                                {{ $year->year }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('academic_year_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="term_id" class="form-label">Term *</label>
                                    <select class="form-select @error('term_id') is-invalid @enderror" 
                                            id="term_id" name="term_id" required>
                                        <option value="">Select Term</option>
                                        @foreach($terms as $term)
                                            <option value="{{ $term->id }}" {{ old('term_id') == $term->id ? 'selected' : '' }}>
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
                                        @foreach($courses->whereIn('id', (array) old('course_ids', [])) as $course)
                                            <option value="{{ $course->id }}" selected>
                                                {{ $course->course_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="form-text text-muted">Choose a branch, then type to search. You can select multiple courses.</small>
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
                                        @foreach($lessons->whereIn('id', (array) old('lesson_ids', [])) as $lesson)
                                            <option value="{{ $lesson->id }}" selected>
                                                {{ $lesson->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="form-text text-muted">Select one or more courses first, then type to find lessons.</small>
                                    @error('lesson_ids')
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
                                            <option value="{{ $teacher->id }}" {{ old('teacher_id') == $teacher->id ? 'selected' : '' }}>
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
                                    <label for="exam_password" class="form-label">Exam Password</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control @error('exam_password') is-invalid @enderror" 
                                               id="exam_password" name="exam_password" value="{{ old('exam_password', $examPassword) }}" readonly>
                                        <button class="btn btn-outline-secondary" type="button" onclick="generatePassword()">Generate</button>
                                    </div>
                                    <small class="form-text text-muted">Auto-generated password for exam access</small>
                                    @error('exam_password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      id="notes" name="notes" rows="3">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Question Bank Selection -->
                        <div class="card mb-3">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="bi bi-question-circle"></i>
                                    Questions from Question Banks
                                </h5>
                            </div>
                            <div class="card-body">
                                @if($questionBanks->count() > 0)
                                    <div class="row">
                                        <div class="col-md-8">
                                            <label for="question_bank_ids" class="form-label">Select Question Banks</label>
                                            <select name="question_bank_ids[]" id="question_bank_ids" class="form-select" multiple
                                                    data-ajax-url="{{ route('dos.exams.search.question-banks') }}"
                                                    data-placeholder="Type to search question banks">
                                                @foreach($questionBanks->whereIn('id', (array) old('question_bank_ids', [])) as $questionBank)
                                                    <option value="{{ $questionBank->id }}" selected>
                                                        {{ $questionBank->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <small class="form-text text-muted">Choose a branch, then type to search question banks.</small>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="questions_per_bank" class="form-label">Questions per Bank</label>
                                            <input type="number" name="questions_per_bank" id="questions_per_bank" class="form-control" 
                                                   min="1" max="50" value="10">
                                            <small class="form-text text-muted">Random questions per bank</small>
                                        </div>
                                    </div>
                                    <div class="mt-3">
                                        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="previewQuestions()">
                                            <i class="bi bi-eye"></i> Preview Questions
                                        </button>
                                        <div id="questionsPreview" class="mt-3" style="display: none;">
                                            <h6>Questions Preview:</h6>
                                            <div id="questionsList"></div>
                                        </div>
                                    </div>
                                @else
                                    <div class="alert alert-warning">
                                        <i class="bi bi-exclamation-triangle"></i>
                                        <strong>No Question Banks Available</strong>
                                        <p class="mb-0">There are no question banks in the system. You need to create question banks first.</p>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="d-flex justify-content-between exam-form-actions">
                            <a href="{{ route('dos.exams.index') }}" class="btn btn-outline-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Create Exam
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function generatePassword() {
    const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
    let password = '';
    for (let i = 0; i < 8; i++) {
        password += chars.charAt(Math.floor(Math.random() * chars.length));
    }
    document.getElementById('exam_password').value = password;
}

function previewQuestions() {
    const selectedBanks = Array.from(document.getElementById('question_bank_ids').selectedOptions).map(option => option.value);
    const questionsPerBank = document.getElementById('questions_per_bank').value;
    
    if (!selectedBanks || selectedBanks.length === 0) {
        alert('Please select at least one question bank');
        return;
    }
    
    if (!questionsPerBank || questionsPerBank < 1) {
        alert('Please enter a valid number of questions per bank');
        return;
    }
    
    fetch('/exams/preview-questions', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            question_bank_ids: selectedBanks,
            questions_per_bank: parseInt(questionsPerBank)
        })
    })
    .then(response => response.json())
    .then(data => {
        const previewDiv = document.getElementById('questionsPreview');
        const questionsList = document.getElementById('questionsList');
        
        if (data.questions && data.questions.length > 0) {
            let html = '<div class="row">';
            data.questions.forEach((question, index) => {
                html += `
                    <div class="col-md-6 mb-3">
                        <div class="card">
                            <div class="card-body">
                                <h6 class="card-title">Question ${index + 1}</h6>
                                <p class="card-text">${question.text}</p>
                                ${question.options ? '<small class="text-muted"><strong>Options:</strong> ' + question.options + '</small>' : ''}
                                <br><small class="text-muted"><strong>Bank:</strong> ${question.question_bank_name}</small>
                            </div>
                        </div>
                    </div>
                `;
            });
            html += '</div>';
            questionsList.innerHTML = html;
            previewDiv.style.display = 'block';
        } else {
            questionsList.innerHTML = '<p class="text-muted">No questions found in the selected question banks.</p>';
            previewDiv.style.display = 'block';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while previewing questions');
    });
}
</script>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(function () {
    const branchSelect = $('#branch_id');
    const courseSelect = $('#course_ids');
    const lessonSelect = $('#lesson_ids');
    const questionBanks = $('#question_bank_ids');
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
    if (questionBanks.length) {
        remoteOptions(questionBanks);
        questionBanks.prop('disabled', !branchSelect.val());
    }

    function syncSelectAvailability() {
        courseSelect.prop('disabled', !branchSelect.val());
        lessonSelect.prop('disabled', !branchSelect.val() || !(courseSelect.val() || []).length);
    }

    branchSelect.on('change', function () {
        resettingSelections = true;
        courseSelect.val(null).trigger('change');
        lessonSelect.val(null).trigger('change');
        questionBanks.val(null).trigger('change');
        resettingSelections = false;
        syncSelectAvailability();
        questionBanks.prop('disabled', !branchSelect.val());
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

    syncSelectAvailability();
});
</script>
@endsection
