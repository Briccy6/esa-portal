@extends('teacher.layout')

@push('styles')
<style>
.edit-marks-page {
    min-width: 0;
}

.edit-marks-header {
    flex-wrap: wrap;
    gap: 0.75rem;
}

.edit-marks-title {
    min-width: 0;
    margin: 0;
    overflow-wrap: anywhere;
}

.edit-marks-actions {
    gap: 0.75rem;
}

.edit-marks-actions .btn {
    min-width: 120px;
}

.mark-input {
    min-width: 88px;
}

@media (max-width: 575.98px) {
    .edit-marks-page .card-body {
        padding: 0.85rem;
    }

    .edit-marks-header {
        align-items: flex-start !important;
    }

    .edit-marks-title {
        width: 100%;
        font-size: 1.05rem;
    }

    .edit-marks-actions {
        align-items: stretch !important;
        flex-direction: column-reverse;
    }

    .edit-marks-actions .btn {
        width: 100%;
    }
}
</style>
@endpush

@section('content')
<div class="container-fluid py-4 edit-marks-page">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center edit-marks-header">
                    <h4 class="edit-marks-title">Edit {{ $assessmentLabel }} · {{ $lesson->title }}</h4>
                    <a href="{{ route('teacher.marks.view') }}" class="btn btn-light btn-sm">
                        <i class="bi bi-arrow-left"></i> Back to Marks
                    </a>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i>
                        <strong>Assessment:</strong> {{ $assessmentLabel }}
                    </div>

                    <form id="editMarksForm" method="POST" action="{{ route('teacher.marks.update', $markId) }}">
                        @csrf
                        @method('PUT')
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Student Name</th>
                                        <th>Course</th>
                                        <th>Original Mark</th>
                                        <th>Normalized (100%)</th>
                                        <th>New Mark</th>
                                        <th>Max Mark</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        // Sort marks by student name (A-Z)
                                        $sortedMarks = $marks->sortBy(function($mark) {
                                            return $mark->student->full_name ?? '';
                                        });
                                    @endphp
                                    @foreach($sortedMarks as $mark)
                                        <tr>
                                            <td>{{ $mark->student->full_name ?? 'N/A' }}</td>
                                            <td>{{ $mark->course->course_name ?? 'N/A' }}</td>
                                            <td>
                                                <span class="text-muted">{{ $mark->value }}/{{ $mark->marks_out_of }}</span>
                                            </td>
                                            <td><strong>{{ $mark->normalized_percentage }}</strong></td>
                                            <td>
                                                <input type="number" 
                                                       name="marks[{{ $mark->id }}][value]" 
                                                       value="{{ old('marks.' . $mark->id . '.value', $mark->value) }}"
                                                       class="form-control mark-input" 
                                                       min="0" 
                                                       max="{{ $mark->marks_out_of ?: 100 }}"
                                                       step="1"
                                                       required>
                                            </td>
                                            <td>
                                                <span class="badge bg-secondary">{{ $mark->marks_out_of ?: 100 }}</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-4 edit-marks-actions">
                            <a href="{{ route('teacher.marks.view') }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle"></i> Cancel
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-save"></i> Update Marks
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('editMarksForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    var form = e.target;
    var formData = new FormData(form);
    var submitBtn = form.querySelector('button[type="submit"]');
    var originalText = submitBtn.innerHTML;
    
    // Show loading state
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Updating...';
    
    fetch(form.action, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: formData
    })
    .then(function (response) {
        return response.json().then(function (data) {
            if (!response.ok || !data.success) {
                var validationMessages = data.errors ? Object.values(data.errors).flat().join(' ') : '';
                throw new Error(validationMessages || data.message || 'Failed to update marks.');
            }
            return data;
        });
    })
    .then(function (data) {
        var alertDiv = document.createElement('div');
        alertDiv.className = 'alert alert-success';
        alertDiv.textContent = data.message;
        form.parentElement.insertBefore(alertDiv, form);
        setTimeout(function () {
            window.location.href = '{{ route("teacher.marks.view") }}';
        }, 1500);
    })
    .catch(function (error) {
        var alertDiv = document.createElement('div');
        alertDiv.className = 'alert alert-danger';
        alertDiv.textContent = error.message || 'An error occurred while updating marks.';
        form.parentElement.insertBefore(alertDiv, form);
    }).finally(function () {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
    });
});

// Live validation for mark inputs
document.addEventListener('DOMContentLoaded', function() {
    var markInputs = document.querySelectorAll('.mark-input');
    
    markInputs.forEach(function(input) {
        var errorSpan = document.createElement('span');
        errorSpan.className = 'text-danger small d-block mt-1';
        errorSpan.style.display = 'none';
        input.parentNode.appendChild(errorSpan);

        input.addEventListener('input', function() {
            var max = Number(input.getAttribute('max'));
            var value = Number(input.value);
            
            if (input.value === '') {
                input.classList.add('is-invalid');
                errorSpan.textContent = 'Enter a mark.';
                errorSpan.style.display = 'block';
            } else if (!Number.isInteger(value)) {
                input.classList.add('is-invalid');
                errorSpan.textContent = 'Enter a whole number.';
                errorSpan.style.display = 'block';
            } else if (value < 0 || value > max) {
                input.classList.add('is-invalid');
                errorSpan.textContent = `Enter a mark from 0 to ${max}.`;
                errorSpan.style.display = 'block';
            } else {
                input.classList.remove('is-invalid');
                errorSpan.textContent = '';
                errorSpan.style.display = 'none';
            }
        });
    });
});
</script>
@endsection
