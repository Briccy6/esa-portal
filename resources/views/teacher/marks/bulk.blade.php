@extends('teacher.layout')

@section('title', 'Bulk Mark Management')

@push('styles')
<style>
    .bulk-marks-page {
        --bulk-ink: #132d36;
        --bulk-muted: #60747c;
        --bulk-border: #e2eaed;
        --bulk-surface: #fff;
        --bulk-subtle: #f5f8f9;
        --bulk-accent: #087e75;
        --bulk-accent-dark: #075e59;
        color: var(--bulk-ink);
    }

    .bulk-marks-page .bulk-hero {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.5rem;
        overflow: hidden;
        margin-bottom: 1.25rem;
        padding: clamp(1.5rem, 3vw, 2.5rem);
        border-radius: 20px;
        background: linear-gradient(118deg, #102f37 0%, #145c61 100%);
        color: #fff;
    }

    .bulk-marks-page .bulk-hero::after {
        position: absolute;
        right: 7%;
        bottom: -110px;
        width: 250px;
        height: 250px;
        border: 1px solid rgba(255, 255, 255, .12);
        border-radius: 50%;
        content: "";
    }

    .bulk-marks-page .bulk-eyebrow {
        margin-bottom: .65rem;
        color: #a7e4dc;
        font-size: .72rem;
        font-weight: 800;
        letter-spacing: .13em;
        text-transform: uppercase;
    }

    .bulk-marks-page .bulk-hero h1 {
        margin: 0 0 .45rem;
        color: #fff;
        font-size: clamp(1.55rem, 3vw, 2.15rem);
        font-weight: 800;
        letter-spacing: -.04em;
    }

    .bulk-marks-page .bulk-hero p {
        max-width: 700px;
        margin: 0;
        color: rgba(255, 255, 255, .76);
    }

    .bulk-marks-page .bulk-hero-icon {
        z-index: 1;
        display: grid;
        width: 76px;
        height: 76px;
        flex: 0 0 76px;
        place-items: center;
        border: 1px solid rgba(255, 255, 255, .2);
        border-radius: 20px;
        background: rgba(255, 255, 255, .1);
        color: #c8fff2;
        font-size: 2rem;
    }

    .bulk-marks-page .bulk-breadcrumb {
        margin: 0 0 1.25rem;
        color: var(--bulk-muted);
        font-size: .88rem;
    }

    .bulk-marks-page .bulk-breadcrumb a {
        color: var(--bulk-accent-dark);
        font-weight: 700;
        text-decoration: none;
    }

    .bulk-marks-page .bulk-panel {
        height: 100%;
        overflow: hidden;
        border: 1px solid var(--bulk-border);
        border-radius: 16px;
        background: var(--bulk-surface);
        box-shadow: 0 8px 28px rgba(18, 45, 54, .055);
    }

    .bulk-marks-page .bulk-panel-header {
        display: flex;
        align-items: flex-start;
        gap: .9rem;
        padding: 1.25rem 1.4rem;
        border-bottom: 1px solid var(--bulk-border);
        background: #fff;
    }

    .bulk-marks-page .bulk-panel-icon {
        display: grid;
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        place-items: center;
        border-radius: 12px;
        background: #e8f5f3;
        color: var(--bulk-accent-dark);
        font-size: 1.1rem;
    }

    .bulk-marks-page .bulk-panel-header h2 {
        margin: 0 0 .2rem;
        color: var(--bulk-ink);
        font-size: 1.05rem;
        font-weight: 800;
    }

    .bulk-marks-page .bulk-panel-header p {
        margin: 0;
        color: var(--bulk-muted);
        font-size: .84rem;
    }

    .bulk-marks-page .bulk-panel-body {
        padding: 1.4rem;
    }

    .bulk-marks-page .bulk-step {
        display: flex;
        align-items: flex-start;
        gap: .8rem;
        margin-bottom: 1.1rem;
    }

    .bulk-marks-page .bulk-step-number {
        display: grid;
        width: 32px;
        height: 32px;
        flex: 0 0 32px;
        place-items: center;
        border-radius: 10px;
        background: #e8f5f3;
        color: var(--bulk-accent-dark);
        font-size: .78rem;
        font-weight: 800;
    }

    .bulk-marks-page .bulk-step h3 {
        margin: .05rem 0 .2rem;
        color: var(--bulk-ink);
        font-size: .96rem;
        font-weight: 800;
    }

    .bulk-marks-page .bulk-step p {
        margin: 0;
        color: var(--bulk-muted);
        font-size: .82rem;
    }

    .bulk-marks-page .bulk-divider {
        margin: 1.35rem 0;
        border-color: var(--bulk-border);
        opacity: 1;
    }

    .bulk-marks-page .form-label {
        margin-bottom: .45rem;
        color: var(--bulk-ink);
        font-size: .82rem;
        font-weight: 750;
    }

    .bulk-marks-page .form-control,
    .bulk-marks-page .form-select {
        min-height: 46px;
        border: 1px solid #d6e1e4;
        border-radius: 10px;
        color: var(--bulk-ink);
        font-size: .9rem;
    }

    .bulk-marks-page .form-control:focus,
    .bulk-marks-page .form-select:focus {
        border-color: var(--bulk-accent);
        box-shadow: 0 0 0 3px rgba(8, 126, 117, .12);
    }

    .bulk-marks-page .select2-container {
        width: 100% !important;
    }

    .bulk-marks-page .select2-container--default .select2-selection--multiple {
        min-height: 46px;
        padding: 5px 8px;
        border: 1px solid #d6e1e4;
        border-radius: 10px;
        background: #fff;
    }

    .bulk-marks-page .select2-container--default.select2-container--focus .select2-selection--multiple {
        border-color: var(--bulk-accent);
        box-shadow: 0 0 0 3px rgba(8, 126, 117, .12);
    }

    .bulk-marks-page .select2-container--default .select2-selection--multiple .select2-selection__rendered {
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
        padding: 0;
    }

    .bulk-marks-page .select2-container--default .select2-selection--multiple .select2-selection__choice {
        margin: 2px 0;
        padding: 4px 8px;
        border: 1px solid #cce5df;
        border-radius: 7px;
        background: #edf8f5;
        color: var(--bulk-accent-dark);
        font-size: .78rem;
    }

    .bulk-marks-page .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
        margin-right: 5px;
        color: var(--bulk-accent-dark);
    }

    .bulk-marks-page .select2-dropdown {
        overflow: hidden;
        border-color: #d6e1e4;
        border-radius: 10px;
        box-shadow: 0 12px 28px rgba(18, 45, 54, .12);
    }

    .bulk-marks-page .select2-search--dropdown .select2-search__field {
        min-height: 38px;
        border: 1px solid #d6e1e4;
        border-radius: 7px;
    }

    .bulk-marks-page .select2-results__option {
        padding: .6rem .8rem;
        color: var(--bulk-ink);
        font-size: .86rem;
    }

    .bulk-marks-page .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background: var(--bulk-accent);
    }

    .bulk-marks-page .form-hint {
        display: block;
        margin-top: .42rem;
        color: var(--bulk-muted);
        font-size: .78rem;
    }

    .bulk-marks-page .bulk-field-tools {
        display: flex;
        gap: .45rem;
        margin-top: .55rem;
    }

    .bulk-marks-page .bulk-field-tools .btn {
        padding: .25rem .55rem;
        border-color: var(--bulk-border);
        border-radius: 7px;
        color: var(--bulk-muted);
        font-size: .75rem;
        font-weight: 700;
    }

    .bulk-marks-page .bulk-field-tools .btn:hover {
        border-color: #b7d9d4;
        background: #eff8f6;
        color: var(--bulk-accent-dark);
    }

    .bulk-marks-page .selection-feedback {
        display: flex;
        align-items: flex-start;
        gap: .55rem;
        margin-top: 1rem;
        padding: .75rem .9rem;
        border: 1px solid #dce9ec;
        border-radius: 10px;
        background: var(--bulk-subtle);
        color: var(--bulk-muted);
        font-size: .82rem;
    }

    .bulk-marks-page .selection-feedback[data-tone="error"] {
        border-color: #f0c7c7;
        background: #fff5f5;
        color: #9e3131;
    }

    .bulk-marks-page .selection-feedback[data-tone="success"] {
        border-color: #c4e7d8;
        background: #f0fbf6;
        color: #176345;
    }

    .bulk-marks-page .selection-summary {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .75rem;
        margin-top: 1.15rem;
        padding: .9rem 1rem;
        border: 1px solid var(--bulk-border);
        border-radius: 11px;
        background: var(--bulk-subtle);
        color: var(--bulk-muted);
        font-size: .82rem;
    }

    .bulk-marks-page .selection-summary strong {
        color: var(--bulk-ink);
        font-weight: 750;
        text-align: right;
    }

    .bulk-marks-page .assessment-fields {
        padding: 1rem;
        border: 1px solid var(--bulk-border);
        border-radius: 12px;
        background: #fbfcfd;
    }

    .bulk-marks-page [hidden] {
        display: none !important;
    }

    .bulk-marks-page .bulk-submit {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-top: 1.3rem;
        padding-top: 1.15rem;
        border-top: 1px solid var(--bulk-border);
    }

    .bulk-marks-page .bulk-submit .btn {
        min-height: 46px;
        padding: .65rem 1.15rem;
        border: 0;
        border-radius: 10px;
        background: var(--bulk-accent);
        font-weight: 750;
    }

    .bulk-marks-page .bulk-submit .btn:hover {
        background: var(--bulk-accent-dark);
    }

    .bulk-marks-page .upload-dropzone {
        padding: 1.25rem;
        border: 1px dashed #b9cdd2;
        border-radius: 12px;
        background: var(--bulk-subtle);
    }

    .bulk-marks-page .upload-icon {
        display: grid;
        width: 48px;
        height: 48px;
        margin-bottom: .85rem;
        place-items: center;
        border-radius: 14px;
        background: #e8f5f3;
        color: var(--bulk-accent-dark);
        font-size: 1.3rem;
    }

    .bulk-marks-page .upload-file-name {
        overflow: hidden;
        margin-top: .65rem;
        color: var(--bulk-muted);
        font-size: .78rem;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .bulk-marks-page .upload-submit {
        min-height: 46px;
        margin-top: 1rem;
        border-radius: 10px;
        background: var(--bulk-ink);
        font-weight: 750;
    }

    .bulk-marks-page .upload-submit:hover {
        background: #204751;
    }

    .bulk-marks-page .upload-actions {
        display: flex !important;
        gap: 0.5rem !important;
        margin-top: 1rem !important;
        flex-wrap: wrap;
    }

    .bulk-marks-page .upload-actions .btn {
        flex: 1;
        min-width: 120px;
    }

    .bulk-marks-page .workflow-list {
        display: grid;
        gap: .9rem;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .bulk-marks-page .workflow-list li {
        display: flex;
        align-items: flex-start;
        gap: .7rem;
        color: var(--bulk-muted);
        font-size: .82rem;
        line-height: 1.5;
    }

    .bulk-marks-page .workflow-list i {
        margin-top: .08rem;
        color: var(--bulk-accent);
    }

    .bulk-marks-page .bulk-help {
        margin-top: 1rem;
        border: 1px solid var(--bulk-border);
        border-radius: 12px;
        background: #fff;
    }

    .bulk-marks-page .bulk-help summary {
        padding: .9rem 1rem;
        color: var(--bulk-ink);
        cursor: pointer;
        font-size: .84rem;
        font-weight: 750;
    }

    .bulk-marks-page .bulk-help ol {
        margin: 0;
        padding: 0 1.2rem 1rem 2.25rem;
        color: var(--bulk-muted);
        font-size: .8rem;
        line-height: 1.7;
    }

    @media (max-width: 767.98px) {
        .bulk-marks-page .bulk-hero {
            align-items: flex-start;
            padding: 1.4rem;
        }

        .bulk-marks-page .bulk-hero-icon {
            width: 52px;
            height: 52px;
            flex-basis: 52px;
            border-radius: 14px;
            font-size: 1.4rem;
        }

        .bulk-marks-page .bulk-panel-body {
            padding: 1rem;
        }

        .bulk-marks-page .selection-summary,
        .bulk-marks-page .bulk-submit {
            align-items: flex-start;
            flex-direction: column;
        }

        .bulk-marks-page .bulk-submit .btn {
            width: 100%;
        }
    }
</style>
@endpush

@section('content')
<div class="bulk-marks-page container-fluid py-3">
    <header class="bulk-hero">
        <div>
            <div class="bulk-eyebrow">Teacher workspace · Assessments</div>
            <h1>Bulk mark management</h1>
            <p>Create a workbook for several courses and lessons, enter marks once, then upload it for processing.</p>
        </div>
        <div class="bulk-hero-icon" aria-hidden="true">
            <i class="bi bi-file-earmark-spreadsheet"></i>
        </div>
    </header>

    <nav class="bulk-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('teacher.dashboard') }}">Dashboard</a>
        <span class="mx-2">/</span>
        <a href="{{ route('teacher.marks.index') }}">Marks</a>
        <span class="mx-2">/</span>
        <span aria-current="page">Bulk management</span>
    </nav>

    @if($errors->any())
        <div class="alert alert-danger" role="alert">
            <strong>We could not prepare the template.</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success" role="status">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
    @endif

    <div class="row g-4 align-items-stretch">
        <div class="col-xl-8">
            <section class="bulk-panel">
                <div class="bulk-panel-header">
                    <div class="bulk-panel-icon" aria-hidden="true"><i class="bi bi-sliders2"></i></div>
                    <div>
                        <h2>Build your marks template</h2>
                        <p>Choose the teaching group and assessment before downloading the workbook.</p>
                    </div>
                </div>

                <div class="bulk-panel-body">
                    <form action="{{ route('teacher.marks.download-template') }}" method="GET" id="bulk-template-form">
                        <section aria-labelledby="bulk-scope-heading">
                            <div class="bulk-step">
                                <span class="bulk-step-number">01</span>
                                <div>
                                    <h3 id="bulk-scope-heading">Choose your teaching group</h3>
                                    <p>Select a branch, term, then one or more courses.</p>
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label" for="branch_id">Branch</label>
                                    <select class="form-select" id="branch_id" name="branch_id" required>
                                        <option value="">Select a branch</option>
                                        @foreach($branches as $branch)
                                            <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="term_id">Academic term</label>
                                    <select class="form-select" id="term_id" name="term_id" required>
                                        <option value="">Select a term</option>
                                        @foreach($terms as $term)
                                            <option value="{{ $term->id }}">{{ $term->name }} · {{ $term->academicYear->year ?? '' }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-12">
                                    <div class="d-flex align-items-center justify-content-between gap-2">
                                        <label class="form-label mb-0" for="course_id">Course(s)</label>
                                        <div class="bulk-field-tools mt-0">
                                            <button type="button" class="btn btn-sm btn-outline-secondary" data-select-all="course_id">Select all</button>
                                            <button type="button" class="btn btn-sm btn-outline-secondary" data-clear-selection="course_id">Clear</button>
                                        </div>
                                    </div>
                                    <select class="form-select bulk-multi-select" id="course_id" name="course_id[]" multiple
                                            data-placeholder="Search and select one or more courses" disabled>
                                    </select>
                                    <small class="form-hint">Search the list and choose all courses to include. Each selected course gets its own worksheet.</small>
                                </div>

                                <div class="col-12">
                                    <div id="selectionFeedback" class="selection-feedback" role="status" aria-live="polite">
                                        <i class="bi bi-info-circle" aria-hidden="true"></i>
                                        <span>Select a branch to load the courses assigned to you.</span>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <hr class="bulk-divider">

                        <section aria-labelledby="bulk-assessment-heading">
                            <div class="bulk-step">
                                <span class="bulk-step-number">02</span>
                                <div>
                                    <h3 id="bulk-assessment-heading">Choose what you are assessing</h3>
                                    <p>Pick a lesson or RTB module, then set the assessment details.</p>
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label" for="assessment_type">Assessment type</label>
                                    <select class="form-select" id="assessment_type" name="assessment_type" required>
                                        <option value="">Select test or exam</option>
                                        <option value="test">Test</option>
                                        <option value="exam">Exam</option>
                                    </select>
                                </div>

                                <div class="col-md-6" id="lessonField" hidden>
                                    <div class="d-flex align-items-center justify-content-between gap-2">
                                        <label class="form-label mb-0" for="lesson_id">Lesson(s)</label>
                                        <div class="bulk-field-tools mt-0">
                                            <button type="button" class="btn btn-sm btn-outline-secondary" data-select-all="lesson_id">Select all</button>
                                            <button type="button" class="btn btn-sm btn-outline-secondary" data-clear-selection="lesson_id">Clear</button>
                                        </div>
                                    </div>
                                    <select class="form-select bulk-multi-select" id="lesson_id" name="lesson_id[]" multiple
                                            data-placeholder="Search and select one or more lessons" disabled>
                                    </select>
                                    <small class="form-hint">For regular courses and tests, select one or more lessons.</small>
                                </div>

                                <div class="col-md-6" id="moduleField" hidden>
                                    <div class="d-flex align-items-center justify-content-between gap-2">
                                        <label class="form-label mb-0" for="module_id">RTB module(s)</label>
                                        <div class="bulk-field-tools mt-0">
                                            <button type="button" class="btn btn-sm btn-outline-secondary" data-select-all="module_id">Select all</button>
                                            <button type="button" class="btn btn-sm btn-outline-secondary" data-clear-selection="module_id">Clear</button>
                                        </div>
                                    </div>
                                    <select class="form-select bulk-multi-select" id="module_id" name="module_id[]" multiple
                                            data-placeholder="Search and select one or more modules" disabled>
                                    </select>
                                    <small class="form-hint">For RTB exams, choose the module(s) being assessed.</small>
                                </div>
                            </div>

                            <div class="assessment-fields mt-3" id="assessmentDetails" hidden>
                                <div class="row g-3">
                                    <div class="col-md-6" id="testFields" hidden>
                                        <label class="form-label" for="marks_out_of">Maximum mark</label>
                                        <input type="number" class="form-control" id="marks_out_of" name="marks_out_of" min="1" placeholder="For example, 20">
                                        <small class="form-hint">Enter the maximum possible mark for this test.</small>
                                    </div>

                                    <div class="col-md-6" id="testDateField" hidden>
                                        <label class="form-label" for="test_date">Test date</label>
                                        <input type="date" class="form-control" id="test_date" name="test_date">
                                    </div>

                                    <div class="col-md-6" id="examNameField" hidden>
                                        <label class="form-label" for="exam_name">Exam name <span class="text-muted fw-normal">(optional)</span></label>
                                        <input type="text" class="form-control" id="exam_name" name="exam_name" maxlength="255" placeholder="For example, Midterm Exam">
                                    </div>

                                    <div class="col-md-6" id="examIdField" hidden>
                                        <label class="form-label" for="exam_id">Existing exam <span class="text-muted fw-normal">(optional)</span></label>
                                        <select class="form-select" id="exam_id" name="exam_id">
                                            <option value="">No existing exam selected</option>
                                        </select>
                                        <small class="form-hint">Choose an existing exam or enter a new name.</small>
                                    </div>

                                    <div class="col-md-6" id="examDateField" hidden>
                                        <label class="form-label" for="exam_date">Exam date <span class="text-muted fw-normal">(optional)</span></label>
                                        <input type="date" class="form-control" id="exam_date" name="exam_date">
                                    </div>
                                </div>
                            </div>

                            <div class="selection-summary" aria-live="polite">
                                <span><i class="bi bi-check2-circle me-1" aria-hidden="true"></i> Template selection</span>
                                <strong id="selectionSummary">Choose a branch, term, course and assessment.</strong>
                            </div>

                            <div class="bulk-submit">
                                <span class="form-hint m-0">Your workbook will include the selected students and mark columns.</span>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-download me-2" aria-hidden="true"></i>Download workbook
                                </button>
                            </div>
                        </section>
                    </form>
                </div>
            </section>
        </div>

        <aside class="col-xl-4">
            <div class="d-flex flex-column gap-4 h-100">
                <section class="bulk-panel">
                    <div class="bulk-panel-header">
                        <div class="bulk-panel-icon" aria-hidden="true"><i class="bi bi-cloud-arrow-up"></i></div>
                        <div>
                            <h2>Upload completed workbook</h2>
                            <p>Submit the template after entering marks for your students.</p>
                        </div>
                    </div>
                    <div class="bulk-panel-body">
                        <form action="{{ route('teacher.marks.upload-bulk-marks') }}" method="POST" enctype="multipart/form-data" id="uploadForm">
                            @csrf
                            <input type="hidden" name="branch_id" id="upload_branch_id">
                            <input type="hidden" name="term_id" id="upload_term_id">
                            <input type="hidden" name="assessment_type" id="upload_assessment_type">
                            <input type="hidden" name="marks_out_of" id="upload_marks_out_of">
                            <input type="hidden" name="exam_id" id="upload_exam_id">
                            <input type="hidden" name="test_date" id="upload_test_date">
                            <input type="hidden" name="exam_date" id="upload_exam_date">
                            <label class="form-label" for="file">Excel or CSV file</label>
                            <div class="upload-dropzone">
                                <div class="upload-icon" aria-hidden="true"><i class="bi bi-file-earmark-arrow-up"></i></div>
                                <input type="file" class="form-control" id="file" name="file" accept=".xlsx,.xls,.csv" required>
                                <div class="upload-file-name" id="uploadFileName">Choose the filled workbook from your device.</div>
                            </div>
                            <small class="form-hint">Accepted formats: .xlsx, .xls and .csv</small>
                            <div class="upload-actions">
                                <button type="button" class="btn btn-outline-primary" id="previewBtn">
                                    <i class="bi bi-eye me-2" aria-hidden="true"></i>Preview marks
                                </button>
                                <button type="submit" class="btn btn-dark upload-submit">
                                    <i class="bi bi-upload me-2" aria-hidden="true"></i>Upload marks
                                </button>
                            </div>
                        </form>
                    </div>
                    <div id="previewResults" class="bulk-panel-body mt-3" hidden>
                        <div class="bulk-panel-header">
                            <div class="bulk-panel-icon" aria-hidden="true"><i class="bi bi-table"></i></div>
                            <div>
                                <h2>Preview Results</h2>
                                <p>Review the marks before importing</p>
                            </div>
                        </div>
                        <div class="bulk-panel-body">
                            <div id="previewContent"></div>
                            <div class="d-flex gap-2 mt-3">
                                <button type="button" class="btn btn-secondary" id="cancelPreview">Cancel</button>
                                <button type="button" class="btn btn-success" id="confirmUpload">
                                    <i class="bi bi-check me-2" aria-hidden="true"></i>Confirm & Upload
                                </button>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="bulk-panel">
                    <div class="bulk-panel-header">
                        <div class="bulk-panel-icon" aria-hidden="true"><i class="bi bi-list-check"></i></div>
                        <div>
                            <h2>Simple workflow</h2>
                            <p>Keep the workbook and upload settings together.</p>
                        </div>
                    </div>
                    <div class="bulk-panel-body">
                        <ol class="workflow-list">
                            <li><i class="bi bi-1-circle-fill" aria-hidden="true"></i><span>Choose your branch, term and one or more courses.</span></li>
                            <li><i class="bi bi-2-circle-fill" aria-hidden="true"></i><span>Select the lessons or RTB modules and set the assessment details.</span></li>
                            <li><i class="bi bi-3-circle-fill" aria-hidden="true"></i><span>Download the workbook, enter marks and save it without changing its headings.</span></li>
                            <li><i class="bi bi-4-circle-fill" aria-hidden="true"></i><span>Upload the completed file. Each selected course is listed on its own worksheet.</span></li>
                        </ol>
                        <details class="bulk-help">
                            <summary>Tips for multi-course templates</summary>
                            <ol>
                                <li>Use the course and lesson search fields to find selections quickly.</li>
                                <li>Use “Select all” only when every listed course, lesson or module should be included.</li>
                                <li>Do not rename the student columns or worksheet headings.</li>
                                <li>For mixed course types, select lessons for regular courses and modules for RTB exams.</li>
                            </ol>
                        </details>
                    </div>
                </section>

                <section class="bulk-panel">
                    <div class="bulk-panel-header">
                        <div class="bulk-panel-icon" aria-hidden="true"><i class="bi bi-eye"></i></div>
                        <div>
                            <h2>View existing marks</h2>
                            <p>Review marks you've already recorded for this teaching context.</p>
                        </div>
                    </div>
                    <div class="bulk-panel-body">
                        <button type="button" class="btn btn-primary w-100" id="viewMarksBtn">
                            <i class="bi bi-table me-2" aria-hidden="true"></i>View marks
                        </button>
                    </div>
                </section>
            </div>
        </aside>
    </div>
</div>

<!-- View Marks Modal -->
<div class="modal fade" id="viewMarksModal" tabindex="-1" aria-labelledby="viewMarksModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewMarksModalLabel">View Marks</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="viewMarksContent">
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
(() => {
    const branchSelect = document.getElementById('branch_id');
    const termSelect = document.getElementById('term_id');
    const courseSelect = document.getElementById('course_id');
    const lessonSelect = document.getElementById('lesson_id');
    const moduleSelect = document.getElementById('module_id');
    const assessmentSelect = document.getElementById('assessment_type');
    const templateForm = document.getElementById('bulk-template-form');
    const feedback = document.getElementById('selectionFeedback');
    const summary = document.getElementById('selectionSummary');
    const uploadInput = document.getElementById('file');
    let courseRequestId = 0;
    let lessonRequestId = 0;
    let moduleRequestId = 0;
    let isRtbCourse = false;
    let hasRegularCourse = false;

    // Initialize Select2 for multi-selects if available
    if (window.jQuery && window.jQuery.fn.select2) {
        window.jQuery('.bulk-multi-select').select2({
            placeholder: 'Search and select options',
            width: '100%',
            closeOnSelect: false,
            dropdownParent: window.jQuery('.bulk-panel-body')
        });
    }

    // Function to copy context from template form to upload form
    function copyContextToUploadForm() {
        document.getElementById('upload_branch_id').value = branchSelect.value;
        document.getElementById('upload_term_id').value = termSelect.value;
        document.getElementById('upload_assessment_type').value = assessmentSelect.value;
        document.getElementById('upload_marks_out_of').value = document.getElementById('marks_out_of')?.value || '';
        document.getElementById('upload_exam_id').value = document.getElementById('exam_id')?.value || '';
        document.getElementById('upload_test_date').value = document.getElementById('test_date')?.value || '';
        document.getElementById('upload_exam_date').value = document.getElementById('exam_date')?.value || '';
    }

    function showFeedback(message, tone = 'info') {
        feedback.dataset.tone = tone;
        feedback.querySelector('span').textContent = message;
        feedback.querySelector('i').className = tone === 'error'
            ? 'bi bi-exclamation-circle'
            : tone === 'success'
                ? 'bi bi-check-circle'
                : 'bi bi-info-circle';
    }

    async function fetchJson(url) {
        const response = await fetch(url, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        const payload = await response.json().catch(() => null);

        if (!response.ok) {
            throw new Error(payload?.message || payload?.error || 'The server could not load the requested options.');
        }

        return payload;
    }

    function setEmptyOption(select, message) {
        select.innerHTML = '<option value="" disabled selected>' + message + '</option>';
        select.disabled = true;
        // Update Select2 if it's initialized
        if (window.jQuery && window.jQuery.fn.select2) {
            const $select = window.jQuery(select);
            $select.select2('destroy');
            $select.select2({
                theme: 'bootstrap-5',
                width: '100%',
                placeholder: select.dataset.placeholder || 'Search and select options',
                closeOnSelect: false
            });
        }
    }

    function clearSelection(select) {
        Array.from(select.options).forEach(option => {
            option.selected = false;
        });
        // Update Select2 if it's initialized
        if (window.jQuery && window.jQuery.fn.select2) {
            window.jQuery(select).trigger('change');
        }
    }

    function selectedCourses() {
        return Array.from(courseSelect.selectedOptions);
    }

    function selectedCourseIds() {
        return selectedCourses().map(option => option.value).filter(Boolean);
    }

    function updateSummary() {
        const courses = selectedCourses().map(option => option.textContent.trim());
        const term = termSelect.options[termSelect.selectedIndex]?.textContent.trim();
        const assessment = assessmentSelect.value;
        const lessonCount = Array.from(lessonSelect.selectedOptions).filter(option => option.value).length;
        const moduleCount = Array.from(moduleSelect.selectedOptions).filter(option => option.value).length;
        const parts = [];

        if (courses.length) parts.push(`${courses.length} course${courses.length === 1 ? '' : 's'}`);
        if (termSelect.value && term) parts.push(term);
        if (assessment) parts.push(assessment === 'test' ? 'Test' : 'Exam');
        if (lessonCount) parts.push(`${lessonCount} lesson${lessonCount === 1 ? '' : 's'}`);
        if (moduleCount) parts.push(`${moduleCount} module${moduleCount === 1 ? '' : 's'}`);

        summary.textContent = parts.length ? parts.join(' · ') : 'Choose a branch, term, course and assessment.';
    }

    function resetTargets() {
        setEmptyOption(lessonSelect, 'Select courses to load lessons');
        setEmptyOption(moduleSelect, 'Select courses to load modules');
    }

    async function loadCourses() {
        const branchId = branchSelect.value;
        const requestId = ++courseRequestId;
        setEmptyOption(courseSelect, branchId ? 'Loading assigned courses…' : 'Select a branch first');
        resetTargets();

        if (!branchId) {
            isRtbCourse = false;
            hasRegularCourse = false;
            updateAssessmentFields();
            updateSummary();
            showFeedback('Select a branch to load the courses assigned to you.');
            return;
        }

        showFeedback('Loading your assigned courses…');

        try {
            const courses = await fetchJson(`/api/teacher/branch/${encodeURIComponent(branchId)}/courses`);
            if (requestId !== courseRequestId) return;
            if (!Array.isArray(courses)) {
                throw new Error('The course list returned an unexpected response.');
            }

            // Clear existing options
            courseSelect.innerHTML = '';

            if (!courses.length) {
                courseSelect.innerHTML = '<option value="" disabled selected>No assigned courses found</option>';
                courseSelect.disabled = true;
                showFeedback('No courses are assigned to you in this branch.', 'error');
                // Update Select2 if it's initialized
                if (window.jQuery && window.jQuery.fn.select2) {
                    const $courseSelect = window.jQuery(courseSelect);
                    $courseSelect.select2('destroy');
                    $courseSelect.select2({
                        theme: 'bootstrap-5',
                        width: '100%',
                        placeholder: courseSelect.dataset.placeholder || 'Search and select one or more courses',
                        closeOnSelect: false
                    });
                }
                return;
            }

            courseSelect.disabled = false;

            // Add course options
            courses.forEach(course => {
                const label = course.course_code
                    ? `${course.course_name} · ${course.course_code}`
                    : course.course_name;
                const option = new Option(label, course.id);
                option.dataset.courseType = course.course_type || '';
                courseSelect.add(option);
            });

            // Update Select2 if it's initialized - properly sync the new options
            if (window.jQuery && window.jQuery.fn.select2) {
                const $courseSelect = window.jQuery(courseSelect);
                // Destroy and reinitialize Select2 to properly load the new options
                $courseSelect.select2('destroy');
                $courseSelect.select2({
                    theme: 'bootstrap-5',
                    width: '100%',
                    placeholder: courseSelect.dataset.placeholder || 'Search and select one or more courses',
                    closeOnSelect: false
                });
            }

            showFeedback(`${courses.length} assigned course${courses.length === 1 ? '' : 's'} loaded. Select one or more to continue.`, 'success');
        } catch (error) {
            if (requestId !== courseRequestId) return;
            courseSelect.innerHTML = '<option value="" disabled selected>Courses could not be loaded</option>';
            courseSelect.disabled = true;
            showFeedback(error.message, 'error');
            // Update Select2 if it's initialized
            if (window.jQuery && window.jQuery.fn.select2) {
                const $courseSelect = window.jQuery(courseSelect);
                $courseSelect.select2('destroy');
                $courseSelect.select2({
                    theme: 'bootstrap-5',
                    width: '100%',
                    placeholder: courseSelect.dataset.placeholder || 'Search and select one or more courses',
                    closeOnSelect: false
                });
            }
        }

        updateAssessmentFields();
        updateSummary();
    }

    function updateCourseTypes() {
        const types = selectedCourses().map(option => (option.dataset.courseType || '').toLowerCase());
        isRtbCourse = types.some(type => type.includes('rtb') || type.includes('trade'));
        hasRegularCourse = types.some(type => !type.includes('rtb') && !type.includes('trade'));
    }

    async function loadLessons() {
        const branchId = branchSelect.value;
        const courseIds = selectedCourseIds();
        const requestId = ++lessonRequestId;

        if (!branchId || !courseIds.length) {
            setEmptyOption(lessonSelect, 'Select courses to load lessons');
            return;
        }

        setEmptyOption(lessonSelect, 'Loading lessons…');
        const query = new URLSearchParams();
        courseIds.forEach(courseId => query.append('course_ids[]', courseId));
        if (termSelect.value) query.set('term_id', termSelect.value);

        try {
            const lessons = await fetchJson(`/api/teacher/branch/${encodeURIComponent(branchId)}/courses/lessons?${query.toString()}`);
            if (requestId !== lessonRequestId) return;
            if (!Array.isArray(lessons)) {
                throw new Error('The lesson list returned an unexpected response.');
            }

            lessonSelect.replaceChildren();
            const courseNames = new Map(selectedCourses().map(option => [option.value, option.textContent.trim()]));
            lessons.forEach(lesson => {
                const lessonCourses = (lesson.course_ids || courseIds)
                    .map(courseId => courseNames.get(String(courseId)))
                    .filter(Boolean);
                const label = lessonCourses.length
                    ? `${lesson.title} · ${lessonCourses.join(', ')}`
                    : lesson.title;
                lessonSelect.add(new Option(label, lesson.id));
            });

            if (!lessons.length) {
                setEmptyOption(lessonSelect, 'No lessons found for these courses');
                showFeedback('No lessons were found for the selected branch, courses and term.', 'error');
                return;
            }

            lessonSelect.disabled = false;
            // Update Select2 if it's initialized - properly sync the new options
            if (window.jQuery && window.jQuery.fn.select2) {
                const $lessonSelect = window.jQuery(lessonSelect);
                $lessonSelect.select2('destroy');
                $lessonSelect.select2({
                    theme: 'bootstrap-5',
                    width: '100%',
                    placeholder: lessonSelect.dataset.placeholder || 'Search and select one or more lessons',
                    closeOnSelect: false
                });
            }
            showFeedback(`${lessons.length} lesson${lessons.length === 1 ? '' : 's'} available for this selection.`, 'success');
        } catch (error) {
            if (requestId !== lessonRequestId) return;
            lessonSelect.innerHTML = '<option value="" disabled selected>Lessons could not be loaded</option>';
            lessonSelect.disabled = true;
            showFeedback(error.message, 'error');
            // Update Select2 if it's initialized
            if (window.jQuery && window.jQuery.fn.select2) {
                const $lessonSelect = window.jQuery(lessonSelect);
                $lessonSelect.select2('destroy');
                $lessonSelect.select2({
                    theme: 'bootstrap-5',
                    width: '100%',
                    placeholder: lessonSelect.dataset.placeholder || 'Search and select one or more lessons',
                    closeOnSelect: false
                });
            }
        }
    }

    async function loadModules() {
        const courseIds = selectedCourseIds();
        const requestId = ++moduleRequestId;

        if (!courseIds.length) {
            setEmptyOption(moduleSelect, 'Select courses to load modules');
            return;
        }

        setEmptyOption(moduleSelect, 'Loading modules…');

        try {
            const results = await Promise.all(courseIds.map(async courseId => {
                const query = new URLSearchParams({ course_id: courseId });
                const result = await fetchJson(`/teacher/marks/get-modules-for-course?${query.toString()}`);
                if (!result.success || !Array.isArray(result.modules)) {
                    throw new Error('The module list returned an unexpected response.');
                }
                return result.modules.map(module => ({
                    ...module,
                    courseName: selectedCourses().find(option => option.value === courseId)?.textContent.trim()
                }));
            }));

            if (requestId !== moduleRequestId) return;

            const modules = new Map();
            results.flat().forEach(module => {
                const existing = modules.get(String(module.id));
                if (existing && module.courseName && !existing.courseNames.includes(module.courseName)) {
                    existing.courseNames.push(module.courseName);
                } else if (!existing) {
                    modules.set(String(module.id), {
                        ...module,
                        courseNames: module.courseName ? [module.courseName] : []
                    });
                }
            });

            moduleSelect.replaceChildren();
            modules.forEach(module => {
                const courseLabel = module.courseNames.length ? ` · ${module.courseNames.join(', ')}` : '';
                moduleSelect.add(new Option(`${module.name}${courseLabel}`, module.id));
            });

            if (!modules.size) {
                setEmptyOption(moduleSelect, 'No modules found for these courses');
                showFeedback('No RTB modules were found for the selected courses.', 'error');
                return;
            }

            moduleSelect.disabled = false;
            // Update Select2 if it's initialized - properly sync the new options
            if (window.jQuery && window.jQuery.fn.select2) {
                const $moduleSelect = window.jQuery(moduleSelect);
                $moduleSelect.select2('destroy');
                $moduleSelect.select2({
                    theme: 'bootstrap-5',
                    width: '100%',
                    placeholder: moduleSelect.dataset.placeholder || 'Search and select one or more modules',
                    closeOnSelect: false
                });
            }
            showFeedback(`${modules.size} module${modules.size === 1 ? '' : 's'} available for this selection.`, 'success');
        } catch (error) {
            if (requestId !== moduleRequestId) return;
            moduleSelect.innerHTML = '<option value="" disabled selected>Modules could not be loaded</option>';
            moduleSelect.disabled = true;
            showFeedback(error.message, 'error');
            // Update Select2 if it's initialized
            if (window.jQuery && window.jQuery.fn.select2) {
                const $moduleSelect = window.jQuery(moduleSelect);
                $moduleSelect.select2('destroy');
                $moduleSelect.select2({
                    theme: 'bootstrap-5',
                    width: '100%',
                    placeholder: moduleSelect.dataset.placeholder || 'Search and select one or more modules',
                    closeOnSelect: false
                });
            }
        }
    }

    async function loadExams() {
        const courseIds = selectedCourseIds();
        const termId = termSelect.value;
        const branchId = branchSelect.value;
        const examSelect = document.getElementById('exam_id');

        if (!courseIds.length || !termId || !branchId) {
            examSelect.innerHTML = '<option value="" disabled selected>Select courses, branch and term first</option>';
            return;
        }

        examSelect.innerHTML = '<option value="" disabled selected>Loading exams…</option>';

        try {
            // Load exams for all selected courses in the selected branch and term
            const results = await Promise.all(courseIds.map(async courseId => {
                const query = new URLSearchParams({ course_id: courseId, term_id: termId, branch_id: branchId });
                const result = await fetchJson(`/api/course/${encodeURIComponent(courseId)}/exams?${query.toString()}`);
                if (!Array.isArray(result)) {
                    throw new Error('The exam list returned an unexpected response.');
                }
                return result.map(exam => ({
                    ...exam,
                    courseName: selectedCourses().find(option => option.value === courseId)?.textContent.trim()
                }));
            }));

            examSelect.innerHTML = '<option value="">No existing exam selected</option>';

            const examMap = new Map();
            results.flat().forEach(exam => {
                const existing = examMap.get(String(exam.id));
                if (existing && exam.courseName && !existing.courseNames.includes(exam.courseName)) {
                    existing.courseNames.push(exam.courseName);
                } else if (!existing) {
                    examMap.set(String(exam.id), {
                        ...exam,
                        courseNames: exam.courseName ? [exam.courseName] : []
                    });
                }
            });

            examMap.forEach(exam => {
                const courseLabel = exam.courseNames.length ? ` · ${exam.courseNames.join(', ')}` : '';
                const option = new Option(`${exam.title}${courseLabel}`, exam.id);
                // Format date to yyyy-MM-dd
                const examDate = exam.class_date ? exam.class_date.split('T')[0] : '';
                option.dataset.examDate = examDate;
                option.dataset.lessonIds = exam.lesson_ids ? JSON.stringify(exam.lesson_ids) : '[]';
                examSelect.add(option);
            });

            if (!examMap.size) {
                const noExamsOption = new Option('No exams found for these courses', '');
                noExamsOption.disabled = true;
                examSelect.add(noExamsOption);
            }
        } catch (error) {
            examSelect.innerHTML = '<option value="" disabled selected>Exams could not be loaded</option>';
            console.error('Error loading exams:', error);
        }
    }

    function updateAssessmentFields() {
        const type = assessmentSelect.value;
        const hasCourses = selectedCourseIds().length > 0;
        const showLessons = hasCourses && (type === 'test' || !isRtbCourse || hasRegularCourse);
        const showModules = hasCourses && type === 'exam' && isRtbCourse;

        document.getElementById('lessonField').hidden = !showLessons;
        document.getElementById('moduleField').hidden = !showModules;
        document.getElementById('assessmentDetails').hidden = !type;
        document.getElementById('testFields').hidden = type !== 'test';
        document.getElementById('testDateField').hidden = type !== 'test';
        document.getElementById('examNameField').hidden = type !== 'exam';
        document.getElementById('examIdField').hidden = type !== 'exam';
        document.getElementById('examDateField').hidden = type !== 'exam';

        document.getElementById('marks_out_of').required = type === 'test';
        document.getElementById('test_date').required = type === 'test';
        if (showLessons) {
            loadLessons();
        } else {
            ++lessonRequestId;
            setEmptyOption(lessonSelect, 'Select courses to load lessons');
        }

        if (showModules) {
            loadModules();
        } else {
            ++moduleRequestId;
            setEmptyOption(moduleSelect, 'Select courses to load modules');
        }

        // Load exams when exam type is selected
        if (type === 'exam' && hasCourses) {
            loadExams();
        }

        updateSummary();
    }

    function focusMultiSelect(select) {
        if (window.jQuery && window.jQuery.fn.select2 && window.jQuery(select).hasClass('select2-hidden-accessible')) {
            window.jQuery(select).select2('open');
        } else {
            select.focus();
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        if (!window.jQuery || !window.jQuery.fn.select2) return;

        window.jQuery('.bulk-marks-page .bulk-multi-select').each(function () {
            window.jQuery(this).select2({
                theme: 'bootstrap-5',
                width: '100%',
                placeholder: this.dataset.placeholder,
                closeOnSelect: false
            });
        });
    });

    // Use jQuery for Select2 elements, native for regular selects
    if (window.jQuery && window.jQuery.fn.select2) {
        window.jQuery(branchSelect).on('change', loadCourses);
        window.jQuery(courseSelect).on('change', () => {
            updateCourseTypes();
            clearSelection(lessonSelect);
            clearSelection(moduleSelect);
            updateAssessmentFields();
        });
        window.jQuery(termSelect).on('change', () => {
            clearSelection(lessonSelect);
            clearSelection(moduleSelect);
            updateAssessmentFields();
        });
        window.jQuery(assessmentSelect).on('change', updateAssessmentFields);
        window.jQuery(lessonSelect).on('change', () => {
            updateSummary();
            // Reload exams when lessons change if exam type is selected
            if (assessmentSelect.value === 'exam') {
                loadExams();
            }
        });
        window.jQuery(moduleSelect).on('change', updateSummary);
    } else {
        // Fallback to native event listeners if Select2 is not available
        branchSelect.addEventListener('change', loadCourses);
        courseSelect.addEventListener('change', () => {
            updateCourseTypes();
            clearSelection(lessonSelect);
            clearSelection(moduleSelect);
            updateAssessmentFields();
        });
        termSelect.addEventListener('change', () => {
            clearSelection(lessonSelect);
            clearSelection(moduleSelect);
            updateAssessmentFields();
        });
        assessmentSelect.addEventListener('change', updateAssessmentFields);
        lessonSelect.addEventListener('change', () => {
            updateSummary();
            // Reload exams when lessons change if exam type is selected
            if (assessmentSelect.value === 'exam') {
                loadExams();
            }
        });
        moduleSelect.addEventListener('change', updateSummary);
    }

    // Auto-fill exam date and auto-select lessons when exam is selected
    const examSelect = document.getElementById('exam_id');
    if (examSelect) {
        examSelect.addEventListener('change', () => {
            const selectedOption = examSelect.selectedOptions[0];
            if (selectedOption && selectedOption.dataset.examDate) {
                const examDateInput = document.getElementById('exam_date');
                if (examDateInput) {
                    examDateInput.value = selectedOption.dataset.examDate;
                }
            }

            // Auto-select lessons from the exam
            if (selectedOption && selectedOption.dataset.lessonIds) {
                try {
                    const lessonIds = JSON.parse(selectedOption.dataset.lessonIds);
                    if (Array.isArray(lessonIds) && lessonIds.length > 0) {
                        // Clear current selection
                        Array.from(lessonSelect.options).forEach(option => {
                            option.selected = false;
                        });
                        // Select lessons from the exam
                        lessonIds.forEach(lessonId => {
                            const option = lessonSelect.querySelector(`option[value="${lessonId}"]`);
                            if (option) {
                                option.selected = true;
                            }
                        });
                        lessonSelect.dispatchEvent(new Event('change', { bubbles: true }));
                        showFeedback(`Auto-selected ${lessonIds.length} lesson(s) from the exam.`, 'success');
                    }
                } catch (e) {
                    console.error('Error parsing lesson IDs:', e);
                }
            }
        });
    }

    document.querySelectorAll('[data-select-all], [data-clear-selection]').forEach(button => {
        button.addEventListener('click', () => {
            const selectId = button.dataset.selectAll || button.dataset.clearSelection;
            const select = document.getElementById(selectId);
            const shouldSelectAll = button.hasAttribute('data-select-all');

            Array.from(select.options).forEach(option => {
                option.selected = shouldSelectAll && !option.disabled && Boolean(option.value);
            });
            select.dispatchEvent(new Event('change', { bubbles: true }));
        });
    });

    templateForm.addEventListener('submit', event => {
        const courseIds = selectedCourseIds();
        const type = assessmentSelect.value;
        const hasLesson = Array.from(lessonSelect.selectedOptions).some(option => option.value);
        const hasModule = Array.from(moduleSelect.selectedOptions).some(option => option.value);
        const examId = document.getElementById('exam_id').value;

        if (!courseIds.length) {
            event.preventDefault();
            showFeedback('Select at least one course before downloading the workbook.', 'error');
            focusMultiSelect(courseSelect);
            return;
        }

        // For tests, lessons are required
        if (type === 'test' && !hasLesson) {
            event.preventDefault();
            showFeedback('Select the lesson(s) required for the test.', 'error');
            focusMultiSelect(lessonSelect);
            return;
        }

        // For exams, lessons are optional if an exam is selected (exams have their own lessons)
        if (type === 'exam' && !examId && !hasLesson && !hasModule) {
            event.preventDefault();
            showFeedback('Select an existing exam or choose lesson(s)/module(s) for the new exam.', 'error');
            focusMultiSelect(isRtbCourse && !hasRegularCourse ? moduleSelect : lessonSelect);
            return;
        }
    });

    uploadInput.addEventListener('change', () => {
        const fileName = uploadInput.files && uploadInput.files.length
            ? uploadInput.files[0].name
            : 'Choose the filled workbook from your device.';
        document.getElementById('uploadFileName').textContent = fileName;
    });

    // Preview functionality
    const previewBtn = document.getElementById('previewBtn');
    const previewResults = document.getElementById('previewResults');
    const previewContent = document.getElementById('previewContent');
    const cancelPreviewBtn = document.getElementById('cancelPreview');
    const confirmUploadBtn = document.getElementById('confirmUpload');
    const uploadForm = document.getElementById('uploadForm');

    if (previewBtn) {
        previewBtn.addEventListener('click', async () => {
            if (!uploadInput.files || !uploadInput.files.length) {
                showFeedback('Please select a file to preview first.', 'error');
                return;
            }

            // Check if required context is selected
            if (!branchSelect.value || !termSelect.value || !assessmentSelect.value || selectedCourseIds().length === 0) {
                showFeedback('Please select a branch, term, course(s), and assessment type before previewing.', 'error');
                return;
            }

            // Copy context from template form to upload form
            copyContextToUploadForm();

            const formData = new FormData();
            formData.append('file', uploadInput.files[0]);
            formData.append('branch_id', document.getElementById('upload_branch_id').value);
            formData.append('term_id', document.getElementById('upload_term_id').value);
            formData.append('assessment_type', document.getElementById('upload_assessment_type').value);
            formData.append('marks_out_of', document.getElementById('upload_marks_out_of').value);
            formData.append('exam_id', document.getElementById('upload_exam_id').value);
            formData.append('test_date', document.getElementById('upload_test_date').value);
            formData.append('exam_date', document.getElementById('upload_exam_date').value);

            previewBtn.disabled = true;
            previewBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Loading...';

            try {
                const response = await fetch('/teacher/marks/preview-bulk-marks', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    }
                });

                const result = await response.json();

                if (result.success) {
                    const preview = result.preview;
                    const previewData = preview.preview_data || {};
                    const sheetNames = Object.keys(previewData);

                    let contentHtml = '';

                    if (sheetNames.length > 0) {
                        // Create sections for each sheet
                        sheetNames.forEach((sheetName, index) => {
                            const sheetMarks = previewData[sheetName].marks || [];

                            let tableHtml = '';
                            if (sheetMarks.length > 0) {
                                tableHtml = `
                                    <div class="table-responsive mt-3">
                                        <h5 class="font-bold">${sheetName}</h5>
                                        <table class="table table-striped table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Student</th>
                                                    <th>Reg Number</th>
                                                    <th>Assessment</th>
                                                    <th>Mark</th>
                                                    <th>Out Of</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                ${sheetMarks.map(mark => `
                                                    <tr>
                                                        <td>${mark.student_name}</td>
                                                        <td>${mark.student_reg_number}</td>
                                                        <td>${mark.column}</td>
                                                        <td>${mark.value}</td>
                                                        <td>${mark.marks_out_of || '—'}</td>
                                                    </tr>
                                                `).join('')}
                                            </tbody>
                                        </table>
                                    </div>
                                `;
                            } else {
                                tableHtml = `
                                    <div class="mt-3">
                                        <h5 class="font-bold">${sheetName}</h5>
                                        <p class="text-muted">No marks to preview in this sheet.</p>
                                    </div>
                                `;
                            }

                            contentHtml += tableHtml;
                        });
                    }

                    previewContent.innerHTML = `
                        <div class="alert alert-info">
                            <strong>Preview Summary:</strong><br>
                            • Will create: ${preview.created} marks<br>
                            • Will skip: ${preview.skipped} marks (already exist)<br>
                            • Failed: ${preview.failed} marks
                        </div>
                        ${preview.errors && preview.errors.length > 0 ? `
                        <div class="alert alert-warning mt-2">
                            <strong>Errors:</strong><br>
                            <ul class="mb-0 mt-2">
                                ${preview.errors.map(err => `<li>${err}</li>`).join('')}
                            </ul>
                        </div>
                        ` : ''}
                        ${sheetNames.length > 0 ? `
                        <div class="mt-3 border p-3 rounded">
                            <h4 class="mb-3">Preview Data (${sheetNames.length} sheets)</h4>
                            ${contentHtml}
                        </div>
                        ` : ''}
                        ${preview.created > 0 ? `
                        <div class="alert alert-success mt-2">
                            <strong>Ready to import ${preview.created} marks.</strong> Click "Confirm & Upload" to proceed.
                        </div>
                        ` : ''}
                    `;
                    previewResults.hidden = false;
                } else {
                    showFeedback('Failed to preview: ' + (result.error || 'Unknown error'), 'error');
                }
            } catch (error) {
                showFeedback('Failed to preview: ' + error.message, 'error');
            } finally {
                previewBtn.disabled = false;
                previewBtn.innerHTML = '<i class="bi bi-eye me-2"></i>Preview marks';
            }
        });
    }

    if (cancelPreviewBtn) {
        cancelPreviewBtn.addEventListener('click', () => {
            previewResults.hidden = true;
        });
    }

    if (confirmUploadBtn) {
        confirmUploadBtn.addEventListener('click', () => {
            copyContextToUploadForm();
            uploadForm.submit();
        });
    }

    // Also copy context when uploading directly without preview
    uploadForm.addEventListener('submit', (e) => {
        // Check if required context is selected
        if (!branchSelect.value || !termSelect.value || !assessmentSelect.value || selectedCourseIds().length === 0) {
            e.preventDefault();
            showFeedback('Please select a branch, term, course(s), and assessment type before uploading.', 'error');
            return;
        }
        copyContextToUploadForm();
    });

    // View marks functionality
    const viewMarksBtn = document.getElementById('viewMarksBtn');
    const viewMarksModal = document.getElementById('viewMarksModal');
    const viewMarksContent = document.getElementById('viewMarksContent');

    if (viewMarksBtn && viewMarksModal) {
        viewMarksBtn.addEventListener('click', async () => {
            const courseIds = selectedCourseIds();
            const branchId = branchSelect.value;
            const termId = termSelect.value;
            const assessmentType = assessmentSelect.value;

            if (!courseIds.length) {
                showFeedback('Select at least one course to view marks.', 'error');
                return;
            }
            if (!branchId || !termId || !assessmentType) {
                showFeedback('Select branch, term, and assessment type to view marks.', 'error');
                return;
            }

            // Show modal with loading state
            if (window.bootstrap && window.bootstrap.Modal) {
                const modal = new window.bootstrap.Modal(viewMarksModal);
                modal.show();
            }

            viewMarksContent.innerHTML = `
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2 text-muted">Loading marks...</p>
                </div>
            `;

            try {
                const response = await fetch('/teacher/marks/get-marks-for-view', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    },
                    body: JSON.stringify({
                        branch_id: branchId,
                        term_id: termId,
                        assessment_type: assessmentType,
                        course_ids: courseIds
                    })
                });

                const result = await response.json();

                if (result.success && result.marks && result.marks.length > 0) {
                    renderViewMarks(result.marks);
                } else {
                    viewMarksContent.innerHTML = `
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            No marks found for the selected criteria.
                        </div>
                    `;
                }
            } catch (error) {
                viewMarksContent.innerHTML = `
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        Failed to load marks: ${error.message}
                    </div>
                `;
            }
        });
    }

    function renderViewMarks(marksData) {
        let html = '<ul class="nav nav-tabs" id="viewMarksTabs" role="tablist">';

        // Create tabs for each course
        marksData.forEach((courseData, index) => {
            const isActive = index === 0 ? 'active' : '';
            const isShow = index === 0 ? 'show active' : '';
            html += `
                <li class="nav-item" role="presentation">
                    <button class="nav-link ${isActive}" id="course-${index}-tab" data-bs-toggle="tab" data-bs-target="#course-${index}" type="button" role="tab">${courseData.course.course_name}</button>
                </li>
            `;
        });

        html += '</ul>';
        html += '<div class="tab-content mt-3" id="viewMarksTabContent">';

        // Create tab content for each course
        marksData.forEach((courseData, index) => {
            const isShow = index === 0 ? 'show active' : '';
            html += `
                <div class="tab-pane fade ${isShow}" id="course-${index}" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-sm">
                            <thead>
                                <tr>
                                    <th>Reg Number</th>
                                    <th>Student Name</th>
            `;

            // Add assessment columns
            courseData.assessments.forEach(assessment => {
                html += `<th>${assessment.name}<br><small class="text-muted">/ ${assessment.marks_out_of}</small></th>`;
            });

            html += `
                                </tr>
                            </thead>
                            <tbody>
            `;

            // Add student rows
            courseData.students.forEach(studentData => {
                html += `
                    <tr>
                        <td>${studentData.student.reg_number}</td>
                        <td>${studentData.student.full_name}</td>
                `;

                // Add mark cells
                courseData.assessments.forEach(assessment => {
                    const mark = studentData.marks[`lesson_${assessment.id}`] || studentData.marks[`module_${assessment.id}`];
                    if (mark) {
                        html += `<td>${mark.value}/${mark.marks_out_of}</td>`;
                    } else {
                        html += `<td class="text-muted">—</td>`;
                    }
                });

                html += `
                    </tr>
                `;
            });

            html += `
                            </tbody>
                        </table>
                    </div>
                </div>
            `;
        });

        html += '</div>';
        viewMarksContent.innerHTML = html;
    }

    resetTargets();
    updateSummary();
})();
</script>
@endsection
