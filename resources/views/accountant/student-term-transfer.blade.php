@extends('staff.partials.sidebar_sec')

@section('title', 'Student Term Transfer')

@include('accountant.partials.theme')

@section('content')
<div class="container-fluid accountant-dashboard">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-exchange-alt me-2"></i>Student Term Transfer
                    </h3>
                </div>
                <div class="card-body">
                    <!-- Filters -->
                    <form id="studentTransferFilter">
                        <div class="row">
                            <div class="col-md-3">
                                <label class="form-label small text-muted">Academic Year</label>
                                <select id="filter_academic_year_id" name="academic_year_id" class="form-select">
                                    <option value="">All Years</option>
                                    @foreach($academicYears as $year)
                                        <option value="{{ $year->id }}">{{ $year->year }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small text-muted">Branch</label>
                                <select id="filter_branch_id" name="branch_id" class="form-select">
                                    <option value="">All Branches</option>
                                    @foreach($branches as $branch)
                                        <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small text-muted">Current Term</label>
                                <select id="filter_term_id" name="term_id" class="form-select">
                                    <option value="">All Terms</option>
                                    @foreach($terms as $term)
                                        <option value="{{ $term->id }}">{{ $term->name }} - {{ $term->academicYear->year ?? '' }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">&nbsp;</label>
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-search me-1"></i> Search Students
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Students Table -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">Students to Transfer</h3>
                </div>
                <div class="card-body">
                    <div id="studentsTable">
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-filter fa-2x mb-2"></i>
                            <p>Select filters and click "Search Students" to view students.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Transfer Modal -->
<div class="modal fade" id="transferModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Transfer Student to New Term</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="transferForm">
                    @csrf
                    <input type="hidden" id="transfer_student_id" name="student_id">
                    
                    <div class="mb-3">
                        <label class="form-label">Student</label>
                        <input type="text" id="transfer_student_name" class="form-control" readonly>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Current Term</label>
                        <input type="text" id="transfer_current_term" class="form-control" readonly>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Transfer To Term</label>
                        <select id="transfer_to_term_id" name="to_term_id" class="form-select" required>
                            <option value="">Select Target Term</option>
                            @foreach($terms as $term)
                                <option value="{{ $term->id }}">{{ $term->name }} - {{ $term->academicYear->year ?? '' }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Payment Action</label>
                        <select id="transfer_payment_action" name="payment_action" class="form-select" required>
                            <option value="keep">Keep Payments (No Change)</option>
                            <option value="transfer">Transfer Payments to New Term</option>
                            <option value="delete">Delete All Payments</option>
                        </select>
                        <small class="text-muted">
                            <strong>Keep:</strong> Payments remain as they are.<br>
                            <strong>Transfer:</strong> Move all payments to the new term.<br>
                            <strong>Delete:</strong> Remove all payment records.
                        </small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Notes</label>
                        <textarea id="transfer_notes" name="notes" class="form-control" rows="3" placeholder="Reason for transfer..."></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="executeTransfer()">Transfer Student</button>
            </div>
        </div>
    </div>
</div>

<script>
// Load students for transfer
document.getElementById('studentTransferFilter').addEventListener('submit', function(e) {
    e.preventDefault();
    loadStudents();
});

function loadStudents() {
    const academicYearId = document.getElementById('filter_academic_year_id').value;
    const branchId = document.getElementById('filter_branch_id').value;
    const termId = document.getElementById('filter_term_id').value;
    const tableDiv = document.getElementById('studentsTable');

    tableDiv.innerHTML = '<div class="text-center py-4"><div class="spinner-border text-primary" role="status"></div><p class="mt-2">Loading...</p></div>';

    let url = '/staff/accountant/students-for-transfer';
    const params = new URLSearchParams();
    if (academicYearId) params.append('academic_year_id', academicYearId);
    if (branchId) params.append('branch_id', branchId);
    if (termId) params.append('term_id', termId);
    if (params.toString()) url += '?' + params.toString();

    fetch(url, {
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            if (data.students.length === 0) {
                tableDiv.innerHTML = `
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        No students found for the selected filters.
                    </div>
                `;
            } else {
                let tableHtml = `
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Reg Number</th>
                                    <th>Full Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Branch</th>
                                    <th>Course</th>
                                    <th>Academic Year</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                `;
                data.students.forEach(student => {
                    tableHtml += `
                        <tr>
                            <td><strong>${student.reg_number}</strong></td>
                            <td>${student.full_name}</td>
                            <td>${student.email || 'N/A'}</td>
                            <td>${student.phone || 'N/A'}</td>
                            <td>${student.branch_name}</td>
                            <td>${student.course_name}</td>
                            <td>${student.academic_year}</td>
                            <td>
                                <button class="btn btn-sm btn-primary" onclick="openTransferModal(${student.id}, '${student.full_name}', '${student.reg_number}')">
                                    <i class="fas fa-exchange-alt"></i> Transfer
                                </button>
                            </td>
                        </tr>
                    `;
                });
                tableHtml += `
                            </tbody>
                        </table>
                    </div>
                `;
                tableDiv.innerHTML = tableHtml;
            }
        } else {
            tableDiv.innerHTML = `
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    Error: Failed to load students.
                </div>
            `;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        tableDiv.innerHTML = `
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle me-2"></i>
                Error: Failed to fetch data. Please try again.
            </div>
        `;
    });
}

// Open transfer modal
function openTransferModal(studentId, studentName, regNumber) {
    document.getElementById('transfer_student_id').value = studentId;
    document.getElementById('transfer_student_name').value = studentName + ' (' + regNumber + ')';
    document.getElementById('transfer_current_term').value = document.getElementById('filter_term_id').options[document.getElementById('filter_term_id').selectedIndex].text;
    document.getElementById('transfer_to_term_id').value = '';
    document.getElementById('transfer_payment_action').value = 'keep';
    document.getElementById('transfer_notes').value = '';
    
    const modal = new bootstrap.Modal(document.getElementById('transferModal'));
    modal.show();
}

// Execute transfer
function executeTransfer() {
    const form = document.getElementById('transferForm');
    const formData = new FormData(form);
    
    fetch('/staff/accountant/execute-term-transfer', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Student transferred successfully!');
            bootstrap.Modal.getInstance(document.getElementById('transferModal')).hide();
            loadStudents(); // Refresh the list
        } else {
            alert('Error: ' + (data.message || 'Failed to transfer student'));
        }
    })
    .catch(error => {
        alert('Error: Failed to transfer student');
    });
}
</script>
@endsection
