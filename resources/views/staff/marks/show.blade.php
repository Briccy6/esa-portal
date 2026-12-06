@extends('dos.layout')

@section('content')
@php
    $sessionDeletePayload = [
        'scope' => 'lesson_date',
        'course_id' => $mark->course_id,
        'branch_id' => $mark->branch_id,
        'lesson_id' => $mark->lesson_id,
        'term_id' => $mark->term_id,
        'assessment_type' => $mark->assessment_type,
        'test_date' => $mark->test_date,
        'exam_date' => $mark->exam_date,
        'exam_id' => $mark->exam_id,
        'assignment_id' => $mark->assignment_id,
    ];
    $sessionDate = match ($mark->assessment_type) {
        'test' => $mark->test_date,
        'exam' => $mark->exam_date,
        'assignment' => $mark->assignment?->due_at?->toDateString() ?? $mark->test_date ?? $mark->exam_date,
        default => $mark->test_date ?? $mark->exam_date,
    };
@endphp
<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-12">
            <!-- Header Section -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="text-dark fw-bold mb-1">
                        <i class="fas fa-eye me-2 text-primary"></i>
                        Mark Details
                    </h2>
                    <p class="text-muted mb-0">View detailed information about this mark entry</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('dos.marks.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Back to Marks
                    </a>
                    <button onclick="try { window.print(); } catch(e) { console.error('Print error:', e); alert('Unable to print. Please try again.'); }" class="btn btn-primary">
                        <i class="fas fa-print me-1"></i> Print
                    </a>
                    <form action="{{ route('dos.marks.destroy', $mark->id) }}" 
                          method="POST" 
                          style="display: inline;"
                          onsubmit="return confirm('Are you sure you want to delete this mark?\n\nStudent: {{ $mark->student->full_name ?? 'Unknown' }}\nCourse: {{ $mark->course->course_name ?? 'Unknown' }}\n{{ ucfirst($mark->assessment_type) }}: {{ $mark->value }}{{ $mark->assessment_type === 'test' ? '/' . $mark->marks_out_of : '' }}\n\nThis action cannot be undone!')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash me-1"></i> Delete Mark
                        </button>
                    </form>
                </div>
            </div>

            <!-- Session Marks Management -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">
                    <i class="fas fa-edit me-2"></i>Edit marks for this lesson session
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-3"><strong>Course:</strong> {{ $mark->course->course_name ?? 'N/A' }}</div>
                        <div class="col-md-3"><strong>Branch:</strong> {{ $mark->branch->name ?? 'N/A' }}</div>
                        <div class="col-md-3"><strong>Lesson:</strong> {{ $mark->lesson->title ?? 'N/A' }}</div>
                        <div class="col-md-3"><strong>Teacher:</strong> {{ $teacherName }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-3"><strong>Assessment:</strong> {{ ucfirst($mark->assessment_type) }}</div>
                        <div class="col-md-3"><strong>Term:</strong> {{ $mark->term->name ?? 'N/A' }}</div>
                        <div class="col-md-3">
                            <strong>Date:</strong>
                            {{ $sessionDate ? \Carbon\Carbon::parse($sessionDate)->format('M d, Y') : 'Not recorded' }}
                        </div>
                        <div class="col-md-3"><strong>Total records:</strong> {{ $sessionMarks->count() }}</div>
                    </div>
                    @if($mark->lesson_id && in_array($mark->assessment_type, ['test', 'exam', 'assignment'], true))
                    <div class="mb-3">
                        <button type="button"
                                class="btn btn-sm btn-outline-danger"
                                onclick="dosBulkDelete(@js($sessionDeletePayload), 'Delete this entire lesson session? This cannot be undone.')">
                            <i class="fas fa-trash-alt me-1" aria-hidden="true"></i>Delete all {{ $sessionMarks->count() }} session {{ $sessionMarks->count() === 1 ? 'mark' : 'marks' }}
                        </button>
                    </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-sm table-bordered align-middle dos-session-mark-table">
                            <thead class="table-light">
                                <tr>
                                    <th>Student</th>
                                    <th>Recorded Mark</th>
                                    <th>Lesson</th>
                                    <th>Term</th>
                                    <th>Date</th>
                                    <th style="width:220px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($sessionMarks as $sessionMark)
                                    @php
                                        $sessionMarkDate = match ($sessionMark->assessment_type) {
                                            'test' => $sessionMark->test_date,
                                            'exam' => $sessionMark->exam_date,
                                            'assignment' => $sessionMark->assignment?->due_at?->toDateString()
                                                ?? $sessionMark->test_date
                                                ?? $sessionMark->exam_date,
                                            default => $sessionMark->test_date ?? $sessionMark->exam_date,
                                        };
                                    @endphp
                                    <tr>
                                        <td data-label="Student">
                                            <div class="fw-semibold">{{ $sessionMark->student->full_name ?? 'Unknown' }}</div>
                                            <small class="text-muted">ID: {{ $sessionMark->student_id }}</small>
                                        </td>
                                        <td data-label="Recorded mark">
                                            <div class="d-flex gap-2 align-items-center">
                                                <input type="number" id="value-{{ $sessionMark->id }}" class="form-control form-control-sm" min="0" max="{{ $sessionMark->marks_out_of ?? 100 }}" step="1" value="{{ $sessionMark->value }}" required>
                                                <span class="small text-muted">/ {{ in_array($sessionMark->assessment_type, ['test', 'assignment'], true) ? ($sessionMark->marks_out_of ?? 100) : 100 }}</span>
                                            </div>
                                        </td>
                                        <td data-label="Lesson">
                                            <select id="lesson-{{ $sessionMark->id }}" class="form-select form-select-sm">
                                                @foreach($availableLessons as $lbc)
                                                    <option value="{{ $lbc->lesson_id }}" {{ (int)$sessionMark->lesson_id === (int)$lbc->lesson_id ? 'selected' : '' }}>
                                                        {{ $lbc->lesson?->title ?? ('Lesson '.$lbc->lesson_id) }}
                                                        @if($lbc->teacher)
                                                            - {{ $lbc->teacher->name }}
                                                        @endif
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td data-label="Term">
                                            <select id="term-{{ $sessionMark->id }}" class="form-select form-select-sm">
                                                @foreach($terms as $term)
                                                    <option value="{{ $term->id }}" {{ (int)$sessionMark->term_id === (int)$term->id ? 'selected' : '' }}>
                                                        {{ $term->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td data-label="Date">
                                            @if($sessionMark->assessment_type === 'test')
                                                <input type="date" id="date-{{ $sessionMark->id }}" class="form-control form-control-sm" value="{{ $sessionMark->test_date }}">
                                            @else
                                                <small class="text-muted">{{ $sessionMarkDate ? \Carbon\Carbon::parse($sessionMarkDate)->format('Y-m-d') : 'Not recorded' }}</small>
                                            @endif
                                        </td>
                                        <td data-label="Actions">
                                            <button type="button"
                                                    class="btn btn-sm btn-primary"
                                                    onclick="dosUpdateMark({{ $sessionMark->id }}, '{{ $sessionMark->assessment_type }}')">
                                                Save
                                            </button>
                                            <form method="POST" action="{{ route('dos.marks.destroy', $sessionMark->id) }}" class="d-inline" onsubmit="return confirm('Delete this student mark?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                            </form>
                                            @if($sessionMark->lesson_id && in_array($sessionMark->assessment_type, ['test', 'exam', 'assignment'], true))
                                                <button type="button"
                                                        class="btn btn-sm btn-outline-danger"
                                                        onclick="dosBulkDelete(@js(array_merge($sessionDeletePayload, ['scope' => 'student_lesson_date', 'student_id' => $sessionMark->student_id])), 'Delete this student mark for this lesson session?')">
                                                    Delete student session mark
                                                </button>
                                            @endif
                                            <button type="button"
                                                    class="btn btn-sm btn-danger"
                                                    onclick="dosBulkDelete({ scope: 'student', student_id: {{ $sessionMark->student_id }} }, 'Delete ALL marks for this student across lessons?')">
                                                Del Student All
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Mark Details Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-gradient-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-clipboard-check me-2"></i>Mark Information
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Student Information -->
                        <div class="col-md-6">
                            <h6 class="text-primary fw-semibold mb-3">
                                <i class="fas fa-user-graduate me-2"></i>Student Details
                            </h6>
                            <div class="bg-primary bg-opacity-10 rounded p-3">
                                <div class="row">
                                    <div class="col-md-4 text-center">
                                        <div class="bg-primary bg-opacity-20 rounded-circle p-3 d-inline-block">
                                            <i class="fas fa-user fs-1 text-primary"></i>
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <p class="mb-2"><strong>Name:</strong> {{ $mark->student->full_name ?? 'Unknown' }}</p>
                                        <p class="mb-2"><strong>Student ID:</strong> {{ $mark->student_id }}</p>
                                        <p class="mb-2"><strong>Course:</strong> {{ $mark->student->course->course_name ?? 'N/A' }}</p>
                                        <p class="mb-2"><strong>Branch:</strong> {{ $mark->student->branch->name ?? 'N/A' }}</p>
                                        <p class="mb-0"><strong>Academic Year:</strong> {{ $mark->student->academicYear->year ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Assessment Information -->
                        <div class="col-md-6">
                            <h6 class="text-info fw-semibold mb-3">
                                <i class="fas fa-clipboard me-2"></i>Assessment Details
                            </h6>
                            <div class="bg-info bg-opacity-10 rounded p-3">
                                <div class="row">
                                    <div class="col-md-4 text-center">
                                        <div class="bg-info bg-opacity-20 rounded-circle p-3 d-inline-block">
                                            <i class="fas fa-{{ $mark->assessment_type == 'exam' ? 'file-alt' : 'pencil-alt' }} fs-1 text-info"></i>
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <p class="mb-2"><strong>Type:</strong> 
                                            <span class="badge bg-{{ $mark->assessment_type == 'exam' ? 'primary' : 'secondary' }}">
                                                {{ ucfirst($mark->assessment_type) }}
                                            </span>
                                        </p>
                                        <p class="mb-2"><strong>Course:</strong> {{ $mark->course->course_name ?? 'N/A' }}</p>
                                        <p class="mb-2"><strong>Branch:</strong> {{ $mark->branch->name ?? 'N/A' }}</p>
                                        @if($mark->exam)
                                            <p class="mb-2"><strong>Exam:</strong> {{ $mark->exam->exam_name }}</p>
                                        @endif
                                        @if($mark->lesson)
                                            <p class="mb-0"><strong>Lesson:</strong> {{ $mark->lesson->title }}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Performance Details -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-gradient-success text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-bar me-2"></i>Performance Details
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="bg-success bg-opacity-10 rounded p-3 text-center">
                                        <h3 class="fw-bold text-success">{{ $mark->value ?? 0 }}</h3>
                                        <p class="mb-0">Score Obtained</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="bg-info bg-opacity-10 rounded p-3 text-center">
                                        <h3 class="fw-bold text-info">{{ $mark->marks_out_of ?? '-' }}</h3>
                                        <p class="mb-0">Total Marks</p>
                                    </div>
                                </div>
                            </div>
                            
                            @if($mark->marks_out_of)
                                <div class="mt-3">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="fw-semibold">Percentage</span>
                                        <span class="badge bg-{{ $mark->value >= ($mark->marks_out_of * 0.8) ? 'success' : ($mark->value >= ($mark->marks_out_of * 0.5) ? 'warning' : 'danger') }} fs-6">
                                            {{ number_format(($mark->value / $mark->marks_out_of) * 100, 1) }}%
                                        </span>
                                    </div>
                                    <div class="progress" style="height: 25px;">
                                        <div class="progress-bar bg-{{ $mark->value >= ($mark->marks_out_of * 0.8) ? 'success' : ($mark->value >= ($mark->marks_out_of * 0.5) ? 'warning' : 'danger') }}" 
                                             role="progressbar" 
                                             style="width: {{ min(($mark->value / $mark->marks_out_of) * 100, 100) }}%">
                                            {{ number_format(($mark->value / $mark->marks_out_of) * 100, 1) }}%
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                        
                        <div class="col-md-4">
                            <div class="bg-warning bg-opacity-10 rounded p-3">
                                <h6 class="text-warning fw-semibold mb-3">Performance Status</h6>
                                <div class="text-center">
                                    @if($mark->value >= ($mark->marks_out_of * 0.8))
                                        <i class="fas fa-trophy fs-1 text-success mb-2"></i>
                                        <h5 class="text-success fw-bold">Excellent</h5>
                                        <p class="text-muted mb-0">Outstanding performance!</p>
                                    @elseif($mark->value >= ($mark->marks_out_of * 0.6))
                                        <i class="fas fa-thumbs-up fs-1 text-info mb-2"></i>
                                        <h5 class="text-info fw-bold">Good</h5>
                                        <p class="text-muted mb-0">Above average performance</p>
                                    @elseif($mark->value >= ($mark->marks_out_of * 0.5))
                                        <i class="fas fa-check-circle fs-1 text-warning mb-2"></i>
                                        <h5 class="text-warning fw-bold">Average</h5>
                                        <p class="text-muted mb-0">Satisfactory performance</p>
                                    @else
                                        <i class="fas fa-exclamation-triangle fs-1 text-danger mb-2"></i>
                                        <h5 class="text-danger fw-bold">Needs Improvement</h5>
                                        <p class="text-muted mb-0">Below average performance</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Grade Information -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-gradient-warning text-dark">
                    <h5 class="mb-0">
                        <i class="fas fa-medal me-2"></i>Grade Information
                    </h5>
                </div>
                <div class="card-body">
                    @if($mark->grade)
                        <div class="row">
                            <div class="col-md-4">
                                <div class="bg-warning bg-opacity-10 rounded p-3 text-center">
                                    <h2 class="fw-bold text-warning">{{ $mark->grade->name }}</h2>
                                    <p class="mb-0">Grade Achieved</p>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <h6 class="fw-semibold mb-3">Grade Details</h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <p class="mb-2"><strong>Grade Name:</strong> {{ $mark->grade->name }}</p>
                                        <p class="mb-2"><strong>Description:</strong> {{ $mark->grade->description ?? 'N/A' }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="mb-2"><strong>Min Score:</strong> {{ $mark->grade->min_score ?? 'N/A' }}</p>
                                        <p class="mb-2"><strong>Max Score:</strong> {{ $mark->grade->max_score ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-info-circle text-muted fs-1 mb-3"></i>
                            <h5 class="text-muted">No Grade Assigned</h5>
                            <p class="text-muted mb-0">This mark entry does not have a grade assigned yet.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Additional Information -->
            <div class="card shadow-sm">
                <div class="card-header bg-gradient-secondary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>Additional Information
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="fw-semibold mb-3">Timestamp Information</h6>
                            <div class="bg-secondary bg-opacity-10 rounded p-3">
                                <p class="mb-2"><strong>Created:</strong> {{ $mark->created_at ? $mark->created_at->format('M d, Y h:i A') : 'N/A' }}</p>
                                <p class="mb-2"><strong>Last Updated:</strong> {{ $mark->updated_at ? $mark->updated_at->format('M d, Y h:i A') : 'N/A' }}</p>
                                <p class="mb-2"><strong>Status:</strong> 
                                    <span class="badge bg-success">{{ $mark->status ?? 'Recorded' }}</span>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6 class="fw-semibold mb-3">System Information</h6>
                            <div class="bg-secondary bg-opacity-10 rounded p-3">
                                <p class="mb-2"><strong>Mark ID:</strong> {{ $mark->id }}</p>
                                <p class="mb-2"><strong>Assessment Type:</strong> {{ ucfirst($mark->assessment_type) }}</p>
                                <p class="mb-0"><strong>Record Status:</strong> 
                                    <span class="badge bg-info">Active</span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="card shadow-sm mt-4">
                <div class="card-body text-center">
                    <div class="d-flex gap-2 justify-content-center">
                        <a href="{{ route('dos.marks.student-report', ['student_id' => $mark->student_id]) }}" 
                           class="btn btn-primary">
                            <i class="fas fa-user-graduate me-1"></i> View Student Report
                        </a>
                        <button onclick="try { window.print(); } catch(e) { console.error('Print error:', e); alert('Unable to print. Please try again.'); }" class="btn btn-success">
                            <i class="fas fa-print me-1"></i> Print Details
                        </button>
                        <a href="{{ route('dos.marks.index') }}" class="btn btn-secondary">
                            <i class="fas fa-list me-1"></i> Back to All Marks
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-gradient-primary {
        background: linear-gradient(135deg, #007bff, #0056b3);
    }
    
    .bg-gradient-success {
        background: linear-gradient(135deg, #28a745, #1e7e34);
    }
    
    .bg-gradient-warning {
        background: linear-gradient(135deg, #ffc107, #e0a800);
    }
    
    .bg-gradient-info {
        background: linear-gradient(135deg, #17a2b8, #117a8b);
    }
    
    .bg-gradient-secondary {
        background: linear-gradient(135deg, #6c757d, #545b62);
    }

    @media (max-width: 767.98px) {
        .dos-session-mark-table,
        .dos-session-mark-table tbody,
        .dos-session-mark-table tr,
        .dos-session-mark-table td {
            display: block;
            width: 100%;
        }

        .dos-session-mark-table thead { display: none; }
        .dos-session-mark-table tr {
            margin-bottom: .85rem;
            overflow: hidden;
            border: 1px solid #dfe5ec;
            border-radius: 12px;
            background: #fff;
        }

        .dos-session-mark-table td {
            display: grid;
            grid-template-columns: minmax(82px, .7fr) minmax(0, 1.3fr);
            align-items: center;
            gap: .55rem;
            padding: .65rem .75rem;
            border: 0;
            border-bottom: 1px solid #edf1f5;
        }

        .dos-session-mark-table td::before {
            content: attr(data-label);
            color: #64748b;
            font-size: .68rem;
            font-weight: 800;
        }

        .dos-session-mark-table td:last-child {
            display: flex;
            flex-wrap: wrap;
            gap: .45rem;
            border-bottom: 0;
        }

        .dos-session-mark-table td:last-child::before { flex: 0 0 100%; }
        .dos-session-mark-table td:last-child .btn { flex: 1 1 auto; }
        .dos-session-mark-table .form-control,
        .dos-session-mark-table .form-select { min-width: 0; }
    }
    
    @media print {
        .btn, .d-flex.gap-2, .d-flex.gap-2.justify-content-center {
            display: none !important;
        }
        
        .card {
            break-inside: avoid;
        }
        
        .progress {
            border: 1px solid #dee2e6;
        }
    }
</style>

<script>
async function dosUpdateMark(markId, assessmentType) {
    const value = document.getElementById(`value-${markId}`)?.value;
    const lessonId = document.getElementById(`lesson-${markId}`)?.value;
    const termId = document.getElementById(`term-${markId}`)?.value;
    const testDateEl = document.getElementById(`date-${markId}`);
    const payload = {
        value: value,
        lesson_id: lessonId,
        term_id: termId
    };
    if (assessmentType === 'test' && testDateEl) {
        payload.test_date = testDateEl.value;
    }

    const res = await fetch(`{{ url('/dos/marks') }}/${markId}`, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify(payload)
    });

    const data = await res.json().catch(() => ({}));
    if (!res.ok || !data.success) {
        alert(data.message || 'Failed to update mark.');
        return;
    }
    window.location.reload();
}

async function dosBulkDelete(payload, confirmText) {
    if (!confirm(confirmText)) return;
    const res = await fetch(`{{ route('dos.marks.bulk-delete') }}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify(payload)
    });
    const data = await res.json().catch(() => ({}));
    if (!res.ok || !data.success) {
        alert(data.message || 'Failed to delete marks.');
        return;
    }
    window.location.href = '{{ route('dos.marks.index') }}';
}
</script>
@endsection
