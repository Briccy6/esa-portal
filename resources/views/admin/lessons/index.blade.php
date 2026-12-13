@extends('admin.layout')

@section('title', 'Lessons Management')

@push('styles')
<style>
    .lesson-management-page {
        --lesson-ink: #19382d;
        --lesson-muted: #68786e;
        --lesson-border: #e4e9e3;
        --lesson-surface: #fff;
        --lesson-accent: #477b5c;
        --lesson-gold: #e5b968;
        color: var(--lesson-ink);
    }

    .lesson-management-page .lesson-page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.25rem;
        margin-bottom: 1.5rem;
        padding: clamp(1.25rem, 3vw, 2rem);
        border: 1px solid rgba(255,255,255,.1);
        border-radius: 18px;
        background: linear-gradient(120deg, #19382d 0%, #315d4d 100%);
        box-shadow: 0 12px 30px rgba(25,56,45,.13);
        color: #fff;
    }

    .lesson-management-page .lesson-page-header h1 {
        margin: 0 0 .35rem;
        color: #fff;
        font-family: 'Newsreader', Georgia, serif;
        font-size: clamp(1.6rem, 3vw, 2.25rem);
        font-weight: 700;
    }

    .lesson-management-page .lesson-page-header p {
        margin: 0;
        color: rgba(255,255,255,.75);
    }

    .lesson-management-page .lesson-page-header .btn {
        flex: 0 0 auto;
        padding: .75rem 1rem;
        border: 0;
        border-radius: 10px;
        background: var(--lesson-gold);
        color: #19382d;
        font-weight: 750;
    }

    .lesson-management-page .lesson-page-header .btn:hover {
        background: #f0ca7d;
        color: #19382d;
    }

    .lesson-management-page .lesson-filter-card,
    .lesson-management-page .lesson-results-card {
        overflow: hidden;
        border: 1px solid var(--lesson-border);
        border-radius: 16px;
        background: var(--lesson-surface);
        box-shadow: 0 7px 24px rgba(25,56,45,.055);
    }

    .lesson-management-page .lesson-section-heading,
    .lesson-management-page .lesson-results-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1rem 1.25rem;
        border-bottom: 1px solid var(--lesson-border);
        background: #f8faf7;
    }

    .lesson-management-page .lesson-section-heading h2,
    .lesson-management-page .lesson-results-header h2 {
        margin: 0;
        color: var(--lesson-ink);
        font-size: 1rem;
        font-weight: 800;
    }

    .lesson-management-page .lesson-filter-body {
        padding: 1.25rem;
    }

    .lesson-management-page .form-label {
        margin-bottom: .45rem;
        color: var(--lesson-ink);
        font-size: .82rem;
        font-weight: 750;
    }

    .lesson-management-page .form-control,
    .lesson-management-page .form-select {
        min-height: 46px;
        border: 1px solid #dfe5dd;
        border-radius: 9px;
        color: var(--lesson-ink);
    }

    .lesson-management-page .form-control:focus,
    .lesson-management-page .form-select:focus {
        border-color: var(--lesson-accent);
        box-shadow: 0 0 0 3px rgba(71,123,92,.12);
    }

    .lesson-management-page .lesson-search-wrap {
        position: relative;
    }

    .lesson-management-page .lesson-search-wrap > i {
        position: absolute;
        top: 50%;
        left: .9rem;
        z-index: 2;
        color: var(--lesson-muted);
        transform: translateY(-50%);
        pointer-events: none;
    }

    .lesson-management-page .lesson-search-wrap input {
        padding-left: 2.45rem;
    }

    .lesson-management-page .lesson-filter-actions {
        display: flex;
        align-items: center;
        gap: .55rem;
        margin-top: 1rem;
    }

    .lesson-management-page .lesson-filter-actions .btn {
        min-height: 42px;
        padding: .55rem 1rem;
        border-radius: 9px;
        font-weight: 700;
    }

    .lesson-management-page .lesson-filter-actions .btn-primary {
        border-color: var(--lesson-accent);
        background: var(--lesson-accent);
    }

    .lesson-management-page #lessonSearchStatus {
        margin-left: auto;
        color: var(--lesson-muted);
        font-size: .82rem;
    }

    .lesson-management-page .lesson-results-card {
        margin-top: 1.25rem;
    }

    .lesson-management-page .lesson-results-header {
        background: #fff;
    }

    .lesson-management-page .lesson-results-header p {
        margin: .25rem 0 0;
        color: var(--lesson-muted);
        font-size: .82rem;
    }

    .lesson-management-page .lesson-results-count {
        padding: .4rem .7rem;
        border: 1px solid #dce8df;
        border-radius: 999px;
        background: #edf4ef;
        color: var(--lesson-ink);
        font-size: .8rem;
        font-weight: 800;
        white-space: nowrap;
    }

    .lesson-management-page .lesson-table {
        min-width: 760px;
        color: var(--lesson-ink);
    }

    .lesson-management-page .lesson-table thead th {
        padding: .85rem 1rem;
        border-bottom: 1px solid var(--lesson-border);
        background: #f4f7f2;
        color: #52645a;
        font-size: .75rem;
        font-weight: 800;
        letter-spacing: .045em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .lesson-management-page .lesson-table tbody td {
        padding: 1rem;
        border-color: #edf0eb;
        vertical-align: middle;
    }

    .lesson-management-page .lesson-table tbody tr:hover {
        background: #f8faf7;
    }

    .lesson-management-page .lesson-name {
        color: var(--lesson-ink);
        font-weight: 800;
    }

    .lesson-management-page .lesson-meta {
        display: inline-block;
        margin-top: .3rem;
        color: var(--lesson-muted);
        font-size: .76rem;
    }

    .lesson-management-page .lesson-tag,
    .lesson-management-page .lesson-marks {
        display: inline-block;
        max-width: 220px;
        padding: .4rem .65rem;
        border-radius: 7px;
        font-size: .78rem;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .lesson-management-page .lesson-tag-course {
        background: #e9f4ed;
        color: #315d43;
    }

    .lesson-management-page .lesson-tag-branch {
        background: #f2f0e9;
        color: #655b3e;
    }

    .lesson-management-page .lesson-teacher {
        color: #347653;
        font-weight: 700;
    }

    .lesson-management-page .lesson-unassigned {
        color: #9c4545;
        font-size: .82rem;
        font-weight: 700;
    }

    .lesson-management-page .lesson-marks {
        background: #f2f4f1;
        color: var(--lesson-ink);
        white-space: nowrap;
    }

    .lesson-management-page .lesson-actions {
        display: inline-flex;
        gap: .4rem;
    }

    .lesson-management-page .lesson-actions .btn {
        display: grid;
        width: 36px;
        height: 36px;
        place-items: center;
        border-radius: 8px;
    }

    .lesson-management-page .lesson-pagination {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1rem 1.25rem;
        border-top: 1px solid var(--lesson-border);
    }

    .lesson-management-page .lesson-pagination-summary {
        color: var(--lesson-muted);
        font-size: .82rem;
    }

    .lesson-management-page .lesson-pagination .pagination {
        margin: 0;
    }

    .lesson-management-page .lesson-empty-state {
        padding: 3rem 1.25rem;
        text-align: center;
    }

    .lesson-management-page .lesson-empty-icon {
        display: grid;
        width: 54px;
        height: 54px;
        margin: 0 auto .9rem;
        place-items: center;
        border-radius: 16px;
        background: #edf4ef;
        color: var(--lesson-accent);
        font-size: 1.25rem;
    }

    .lesson-management-page .lesson-empty-state h3 {
        margin-bottom: .4rem;
        color: var(--lesson-ink);
        font-size: 1.05rem;
        font-weight: 800;
    }

    .lesson-management-page .lesson-empty-state p {
        margin-bottom: 1rem;
        color: var(--lesson-muted);
    }

    @media (max-width: 767.98px) {
        .lesson-management-page .lesson-page-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .lesson-management-page .lesson-page-header .btn {
            width: 100%;
        }

        .lesson-management-page .lesson-filter-body {
            padding: 1rem;
        }

        .lesson-management-page .lesson-filter-actions {
            flex-wrap: wrap;
        }

        .lesson-management-page #lessonSearchStatus {
            width: 100%;
            margin: .25rem 0 0;
        }

        .lesson-management-page .lesson-pagination {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>
@endpush

@section('content')
<div class="content lesson-management-page">
    <div class="container-fluid px-4 py-4">

        <header class="lesson-page-header">
            <div>
                <h1><i class="fas fa-book me-2" aria-hidden="true"></i>Lessons Management</h1>
                <p>Manage lesson assignments across branches and courses</p>
            </div>
            <a href="{{ route('admin.lessons.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2" aria-hidden="true"></i>Add Lesson Assignment
            </a>
        </header>

        {{-- ── ALERTS ── --}}
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error!</strong>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <section class="lesson-filter-card">
            <div class="lesson-section-heading">
                <h2><i class="fas fa-filter me-2" aria-hidden="true"></i>Find lesson assignments</h2>
            </div>
            <div class="lesson-filter-body">
                <form method="GET" action="{{ route('admin.lessons.index') }}" id="lessonFiltersForm"
                    class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label" for="lessonBranchFilter">Branch</label>
                        <select name="branch_id" id="lessonBranchFilter" class="form-select">
                            <option value="">All Branches</option>
                            @foreach ($branches as $branch)
                                <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>
                                    {{ $branch->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label" for="lessonCourseFilter">Course</label>
                        <select name="course_id" id="lessonCourseFilter" class="form-select">
                            <option value="">All Courses</option>
                            @foreach ($courses as $course)
                                <option value="{{ $course->id }}" {{ request('course_id') == $course->id ? 'selected' : '' }}>
                                    {{ $course->course_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label" for="lessonTeacherFilter">Teacher</label>
                        <select name="teacher_id" id="lessonTeacherFilter" class="form-select">
                            <option value="">All Teachers</option>
                            @foreach ($teachers as $teacher)
                                <option value="{{ $teacher->id }}" {{ request('teacher_id') == $teacher->id ? 'selected' : '' }}>
                                    {{ $teacher->first_name }} {{ $teacher->last_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label" for="lessonSearch">Search lesson</label>
                        <div class="lesson-search-wrap">
                            <i class="fas fa-search" aria-hidden="true"></i>
                            <input type="search" name="search" id="lessonSearch" class="form-control"
                            placeholder="Search lesson title..." autocomplete="off"
                            value="{{ request('search') }}">
                        </div>
                    </div>

                    <div class="lesson-filter-actions col-12">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-filter me-2" aria-hidden="true"></i>Apply filters
                        </button>
                        <a href="{{ route('admin.lessons.index') }}" class="btn btn-secondary">
                            <i class="fas fa-rotate-left me-2" aria-hidden="true"></i>Reset
                        </a>
                        <span id="lessonSearchStatus" role="status" aria-live="polite">
                            Type to search assignments as you go.
                        </span>
                    </div>
                </form>
            </div>
        </section>

        <div id="lessonResults" aria-live="polite">
            @include('admin.lessons._results', ['lessonAssignments' => $lessonAssignments])
        </div>

    </div>
</div>

@push('scripts')
<script>
(() => {
    const form = document.getElementById('lessonFiltersForm');
    const results = document.getElementById('lessonResults');
    const searchInput = document.getElementById('lessonSearch');
    const status = document.getElementById('lessonSearchStatus');
    let debounceTimer;
    let activeRequest;

    async function loadResults(url, updateAddress = true) {
        if (activeRequest) activeRequest.abort();
        activeRequest = new AbortController();
        status.textContent = 'Searching lesson assignments…';

        try {
            const response = await fetch(url, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                signal: activeRequest.signal
            });
            const payload = await response.json();
            if (!response.ok || typeof payload.html !== 'string') {
                throw new Error(payload.message || 'The lesson assignments could not be loaded.');
            }

            results.innerHTML = payload.html;
            if (updateAddress) history.replaceState(null, '', url);
            status.textContent = `${payload.total} lesson assignment${payload.total === 1 ? '' : 's'} found.`;
        } catch (error) {
            if (error.name === 'AbortError') return;
            status.textContent = error.message || 'The lesson assignments could not be loaded. Please try again.';
        }
    }

    function currentFilterUrl() {
        const params = new URLSearchParams(new FormData(form));
        return `${form.action}?${params.toString()}`;
    }

    form.addEventListener('submit', event => {
        event.preventDefault();
        loadResults(currentFilterUrl());
    });

    searchInput.addEventListener('input', () => {
        window.clearTimeout(debounceTimer);
        debounceTimer = window.setTimeout(() => loadResults(currentFilterUrl()), 350);
    });

    form.querySelectorAll('select').forEach(select => {
        select.addEventListener('change', () => loadResults(currentFilterUrl()));
    });

    results.addEventListener('click', event => {
        const link = event.target.closest('.pagination a');
        if (!link) return;
        event.preventDefault();
        loadResults(link.href);
    });
})();
</script>
@endpush
@endsection
