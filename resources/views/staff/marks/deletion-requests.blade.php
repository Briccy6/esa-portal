@extends('staff.layout')

@section('title', 'Mark Deletion Requests')

@section('content')
<div class="container-fluid py-4">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="page-title">
                            <i class="bi bi-trash text-danger me-3"></i>
                            Mark Deletion Requests
                        </h1>
                        <p class="page-subtitle">Review and approve/reject teacher mark deletion requests</p>
                    </div>
                    <div class="header-actions">
                        <a href="{{ route('dos.marks.index') }}" class="btn btn-outline-secondary btn-lg">
                            <i class="bi bi-arrow-left me-2"></i>Back to Marks
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Deletions Table -->
    <div class="row">
        <div class="col-12">
            <div class="table-card">
                <div class="table-header">
                    <h5 class="table-title">
                        <i class="bi bi-clock-history me-2"></i>Pending Deletion Requests
                    </h5>
                    <div class="table-actions">
                        <span class="badge bg-primary">{{ $pendingDeletions->count() }} Requests</span>
                    </div>
                </div>
                
                @if($pendingDeletions->isEmpty())
                    <div class="card-body text-center py-5">
                        <i class="bi bi-check-circle text-success" style="font-size: 3rem;"></i>
                        <h5 class="mt-3">No Pending Deletion Requests</h5>
                        <p class="text-muted">All mark deletion requests have been processed.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-header-custom">
                                <tr>
                                    <th>Requested At</th>
                                    <th>Student</th>
                                    <th>Course</th>
                                    <th>Branch</th>
                                    <th>Lesson</th>
                                    <th>Assessment</th>
                                    <th>Mark Value</th>
                                    <th>Requested By</th>
                                    <th>Reason</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pendingDeletions as $mark)
                                    <tr>
                                        <td>{{ $mark->requested_deletion_at ? $mark->requested_deletion_at->format('Y-m-d H:i') : 'N/A' }}</td>
                                        <td>
                                            <strong>{{ $mark->student->full_name ?? 'N/A' }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $mark->student->reg_number ?? 'N/A' }}</small>
                                        </td>
                                        <td>{{ $mark->course->course_name ?? 'N/A' }}</td>
                                        <td>{{ $mark->branch->name ?? 'N/A' }}</td>
                                        <td>{{ $mark->lesson->title ?? 'N/A' }}</td>
                                        <td>
                                            <span class="badge @if($mark->assessment_type == 'exam') bg-primary @else bg-info @endif">
                                                {{ ucfirst($mark->assessment_type) }}
                                            </span>
                                        </td>
                                        <td class="text-end fw-semibold">
                                            {{ $mark->value }}/{{ $mark->marks_out_of ?? 100 }}
                                        </td>
                                        <td>{{ $mark->requestedByTeacher->name ?? 'N/A' }}</td>
                                        <td>
                                            @if($mark->deletion_reason)
                                                <small>{{ $mark->deletion_reason }}</small>
                                            @else
                                                <span class="text-muted">No reason provided</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <button type="button"
                                                        class="btn btn-sm btn-success"
                                                        onclick="approveDeletion({{ $mark->id }})"
                                                        title="Approve Deletion">
                                                    <i class="bi bi-check-circle"></i> Approve
                                                </button>
                                                <button type="button"
                                                        class="btn btn-sm btn-danger"
                                                        onclick="rejectDeletion({{ $mark->id }})"
                                                        title="Reject Deletion">
                                                    <i class="bi bi-x-circle"></i> Reject
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
function approveDeletion(markId) {
    if (!confirm('Are you sure you want to approve this deletion request? The mark will be permanently removed from the system.')) {
        return;
    }

    fetch('{{ route("dos.marks.approve-deletion") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            mark_id: markId
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            window.location.reload();
        } else {
            alert('Error: ' + (data.message || 'Failed to approve deletion'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error: Failed to approve deletion. Please try again.');
    });
}

function rejectDeletion(markId) {
    const reason = prompt('Please provide a reason for rejecting this deletion request:');
    
    if (!reason) {
        alert('A rejection reason is required.');
        return;
    }

    fetch('{{ route("dos.marks.reject-deletion") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            mark_id: markId,
            rejection_reason: reason
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            window.location.reload();
        } else {
            alert('Error: ' + (data.message || 'Failed to reject deletion'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error: Failed to reject deletion. Please try again.');
    });
}
</script>
@endsection
