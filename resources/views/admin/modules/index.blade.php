@extends('admin.layout')

@section('title', 'Module Management')

@section('styles')
@include('admin.modules._module-styles')
@endsection

@section('content')
<div class="module-page">
    <header class="module-hero">
        <div class="module-hero-copy">
            <div class="module-eyebrow">Academic Management</div>
            <h1>Module Management</h1>
            <p>Organize lessons into structured course modules</p>
        </div>
        <div class="module-actions">
            <a href="{{ route('admin.modules.create') }}" class="module-btn module-btn-primary">
                <i class="fas fa-plus"></i>Create Module
            </a>
            <a href="{{ route('admin.modules.random-marks') }}" class="module-btn module-btn-outline">
                <i class="fas fa-shuffle"></i>Random Marks
            </a>
        </div>
    </header>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show"><i class="fas fa-circle-check me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    <div class="module-panel module-filter">
        <form method="GET" action="{{ route('admin.modules.index') }}">
            <div class="module-filter-grid">
                <div class="module-field">
                    <label for="course_id">Course</label>
                    <select name="course_id" id="course_id" class="form-select">
                        <option value="">All courses</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}" @selected($courseId == $course->id)>{{ $course->course_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="module-field">
                    <label for="academic_year_id">Academic Year</label>
                    <select name="academic_year_id" id="academic_year_id" class="form-select">
                        <option value="">All academic years</option>
                        @foreach($academicYears as $year)
                            <option value="{{ $year->id }}" @selected($academicYearId == $year->id)>{{ $year->year }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="module-submit"><i class="fas fa-sliders me-2"></i>Apply Filters</button>
            </div>
        </form>
    </div>

    <section class="module-panel">
        <div class="module-panel-header">
            <h2><i class="fas fa-layer-group me-2 text-success"></i>Course modules</h2>
            <span class="module-count">{{ $modules->count() }} {{ $modules->count() === 1 ? 'module' : 'modules' }}</span>
        </div>
        <div class="table-responsive module-table-responsive">
            <table class="table module-table">
                <thead><tr><th>Name</th><th>Courses</th><th>Academic Year</th><th>Lessons</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                    @forelse($modules as $module)
                        <tr>
                            <td><span class="module-name"><span class="module-icon"><i class="fas fa-book"></i></span>{{ $module->name }}</span></td>
                            <td>{{ $module->courses->pluck('course_name')->join(', ') }}</td>
                            <td>{{ $module->academicYear->year }}</td>
                            <td><span class="module-badge"><i class="fas fa-circle fa-2xs"></i>{{ $module->lessons->count() }} {{ $module->lessons->count() === 1 ? 'lesson' : 'lessons' }}</span></td>
                            <td>
                                <div class="module-row-actions">
                                    <a href="{{ route('admin.modules.edit', $module) }}" class="module-btn module-btn-green"><i class="fas fa-pen"></i>Edit</a>
                                    <form action="{{ route('admin.modules.destroy', $module) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="module-btn module-btn-danger" onclick="return confirm('Delete this module?')"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5"><div class="module-empty"><i class="fas fa-layer-group fs-3 d-block mb-2"></i>No modules found. Create one to get started.</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="module-mobile-list">
            @forelse($modules as $module)
                <article class="module-mobile-card">
                    <div class="module-mobile-top"><span class="module-icon"><i class="fas fa-book"></i></span><h3>{{ $module->name }}</h3></div>
                    <div class="module-mobile-meta">
                        <div><span class="module-mobile-label">Courses</span><span class="module-mobile-value">{{ $module->courses->pluck('course_name')->join(', ') }}</span></div>
                        <div><span class="module-mobile-label">Academic Year</span><span class="module-mobile-value">{{ $module->academicYear->year }}</span></div>
                    </div>
                    <div class="module-mobile-action">
                        <span class="module-badge">{{ $module->lessons->count() }} lessons</span>
                        <div class="module-row-actions">
                            <a href="{{ route('admin.modules.edit', $module) }}" class="module-btn module-btn-green"><i class="fas fa-pen"></i>Edit</a>
                            <form action="{{ route('admin.modules.destroy', $module) }}" method="POST">@csrf @method('DELETE')<button type="submit" class="module-btn module-btn-danger" onclick="return confirm('Delete this module?')"><i class="fas fa-trash"></i></button></form>
                        </div>
                    </div>
                </article>
            @empty
                <div class="module-empty">No modules found.</div>
            @endforelse
        </div>
    </section>
</div>
@endsection
