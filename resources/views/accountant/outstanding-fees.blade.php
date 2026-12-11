@extends('staff.partials.sidebar_sec')

@section('title', 'Outstanding Fees')

@include('accountant.partials.theme')

@push('styles')
<style>
    .outstanding-fees-page .kpi-card { transition: transform .2s ease, box-shadow .2s ease; }
    .outstanding-fees-page .kpi-card:hover { transform: translateY(-3px); box-shadow: 0 10px 24px rgba(15, 23, 42, .1); }
</style>
@endpush

@section('content')
<div class="container-fluid accountant-dashboard">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-money-bill-wave me-2"></i>Outstanding Fees
                    </h3>
                </div>
                <div class="card-body">
                    <!-- Filters -->
                    <form id="outstandingFeesFilter">
                        <div class="row">
                            <div class="col-md-3">
                                <label class="form-label small text-muted">Academic Year</label>
                                <select id="academic_year_id" name="academic_year_id" class="form-select">
                                    <option value="">All Years</option>
                                    @foreach($academicYears as $year)
                                        <option value="{{ $year->id }}" {{ $academicYearId == $year->id ? 'selected' : '' }}>{{ $year->year }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small text-muted">Branch</label>
                                <select id="branch_id" name="branch_id" class="form-select">
                                    <option value="">All Branches</option>
                                    @foreach($branches as $branch)
                                        <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small text-muted">Course</label>
                                <select id="course_id" name="course_id" class="form-select">
                                    <option value="">All Courses</option>
                                    @foreach($courses as $course)
                                        <option value="{{ $course->id }}">{{ $course->course_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small text-muted">Term</label>
                                <select id="term_id" name="term_id" class="form-select">
                                    <option value="">All Terms</option>
                                    @foreach($terms as $term)
                                        <option value="{{ $term->id }}">{{ $term->name }}{{ $term->academicYear ? ' - ' . $term->academicYear->year : '' }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search me-1"></i> Search
                                </button>
                                <button type="reset" class="btn btn-secondary">
                                    <i class="fas fa-redo me-1"></i> Reset
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Outstanding Fees Table -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Students with Outstanding Fees</h3>
                    <div class="badge bg-primary" id="studentCount">0 students</div>
                </div>
                <div class="card-body">
                    <div id="outstandingFeesTable">
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-filter fa-2x mb-2"></i>
                            <p>Select filters and click "Search" to view students with outstanding fees.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Student Details Modal -->
<div class="modal fade" id="studentDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Student Payment Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="studentDetailsContent">
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Record Cash Payment Modal -->
<div class="modal fade" id="recordPaymentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Record Cash Payment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="recordPaymentForm">
                    @csrf
                    <input type="hidden" id="paymentStudentId" name="student_id">
                    
                    <div class="mb-3">
                        <label class="form-label">Student</label>
                        <input type="text" id="paymentStudentName" class="form-control" readonly>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Remaining Balance</label>
                        <input type="text" id="paymentRemainingBalance" class="form-control" readonly>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Amount (RWF)</label>
                        <input type="number" id="paymentAmount" name="amount" class="form-control" required min="1">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Payment Type</label>
                        <select id="paymentType" name="type" class="form-select" required>
                            <option value="school_fee">School / Tuition Fee</option>
                            <option value="practical_fee">Practical Fee</option>
                            <option value="trip_fee">Trip Fee</option>
                            <option value="registration">Registration Fee</option>
                            <option value="student_card">Student Card Fee</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Term</label>
                        <select id="paymentTerm" name="term_id" class="form-select" required>
                            <option value="">Select Term</option>
                            @foreach($terms as $term)
                                <option value="{{ $term->id }}">{{ $term->name }} - {{ $term->academicYear->year ?? '' }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Notes</label>
                        <textarea id="paymentNotes" name="notes" class="form-control" rows="2"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="submitPayment()">Record Payment</button>
            </div>
        </div>
    </div>
</div>

<script>
// Load outstanding fees
document.getElementById('outstandingFeesFilter').addEventListener('submit', function(e) {
    e.preventDefault();
    loadOutstandingFees();
});

function loadOutstandingFees() {
    const academicYearId = document.getElementById('academic_year_id').value;
    const branchId = document.getElementById('branch_id').value;
    const courseId = document.getElementById('course_id').value;
    const termId = document.getElementById('term_id').value;
    const tableDiv = document.getElementById('outstandingFeesTable');

    tableDiv.innerHTML = '<div class="text-center py-4"><div class="spinner-border text-primary" role="status"></div><p class="mt-2">Loading...</p></div>';

    let url = '/staff/accountant/outstanding-fees/data';
    const params = new URLSearchParams();
    if (academicYearId) params.append('academic_year_id', academicYearId);
    if (branchId) params.append('branch_id', branchId);
    if (courseId) params.append('course_id', courseId);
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
            document.getElementById('studentCount').textContent = data.count + ' students';
            
            if (data.students.length === 0) {
                tableDiv.innerHTML = `
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        No students with outstanding fees found for the selected filters.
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
                                    <th>Total Fees (RWF)</th>
                                    <th>Paid (RWF)</th>
                                    <th>Remaining (RWF)</th>
                                    <th>Payment %</th>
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
                            <td>${number_format(student.total_fees)}</td>
                            <td>${number_format(student.paid_amount)}</td>
                            <td class="text-danger fw-bold">${number_format(student.remaining_amount)}</td>
                            <td>
                                <div class="progress" style="height: 20px;">
                                    <div class="progress-bar ${student.payment_percentage >= 100 ? 'bg-success' : student.payment_percentage >= 50 ? 'bg-warning' : 'bg-danger'}" 
                                         role="progressbar" style="width: ${Math.min(student.payment_percentage, 100)}%">
                                        ${Math.round(student.payment_percentage)}%
                                    </div>
                                </div>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-info" onclick="viewStudentDetails(${student.id})">
                                    <i class="fas fa-eye"></i> Details
                                </button>
                                <button class="btn btn-sm btn-success" onclick="openPaymentModal(${student.id}, '${student.full_name}', ${student.remaining_amount})">
                                    <i class="fas fa-money-bill"></i> Pay Cash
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

// View student details
function viewStudentDetails(studentId) {
    const modal = new bootstrap.Modal(document.getElementById('studentDetailsModal'));
    const contentDiv = document.getElementById('studentDetailsContent');
    
    contentDiv.innerHTML = '<div class="text-center py-4"><div class="spinner-border text-primary" role="status"></div></div>';
    modal.show();
    
    fetch(`/staff/accountant/student-payment-transcript/${studentId}`, {
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            let html = `
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Student:</strong> ${data.student.full_name}<br>
                        <strong>Reg Number:</strong> ${data.student.reg_number}<br>
                        <strong>Course:</strong> ${data.student.course?.course_name || 'N/A'}<br>
                        <strong>Branch:</strong> ${data.student.branch?.name || 'N/A'}
                    </div>
                    <div class="col-md-6">
                        <strong>Total Fees:</strong> ${number_format(data.total_expected)} RWF<br>
                        <strong>Total Paid:</strong> ${number_format(data.total_paid)} RWF<br>
                        <strong>Remaining:</strong> ${number_format(data.remaining)} RWF
                    </div>
                </div>
                <h6 class="fw-bold mb-3">Payment History</h6>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Type</th>
                                <th>Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
            `;
            if (data.rows && data.rows.length > 0) {
                data.rows.forEach(row => {
                    html += `
                        <tr>
                            <td>${row.date || 'N/A'}</td>
                            <td>${row.label}</td>
                            <td>${number_format(row.paid)} RWF</td>
                            <td><span class="badge bg-success">Paid</span></td>
                        </tr>
                    `;
                });
            } else {
                html += '<tr><td colspan="4" class="text-center">No payment history found</td></tr>';
            }
            html += `
                        </tbody>
                    </table>
                </div>
            `;
            contentDiv.innerHTML = html;
        } else {
            contentDiv.innerHTML = `
                <div class="alert alert-danger">
                    Failed to load student details.
                </div>
            `;
        }
    })
    .catch(error => {
        contentDiv.innerHTML = `
            <div class="alert alert-danger">
                Error loading student details.
            </div>
        `;
    });
}

// Open payment modal
function openPaymentModal(studentId, studentName, remainingBalance) {
    document.getElementById('paymentStudentId').value = studentId;
    document.getElementById('paymentStudentName').value = studentName;
    document.getElementById('paymentRemainingBalance').value = number_format(remainingBalance) + ' RWF';
    document.getElementById('paymentAmount').value = '';
    document.getElementById('paymentNotes').value = '';
    
    const modal = new bootstrap.Modal(document.getElementById('recordPaymentModal'));
    modal.show();
}

// Submit payment
function submitPayment() {
    const form = document.getElementById('recordPaymentForm');
    const formData = new FormData(form);
    
    fetch('/staff/accountant/record-cash-payment', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Payment recorded successfully!');
            bootstrap.Modal.getInstance(document.getElementById('recordPaymentModal')).hide();
            loadOutstandingFees(); // Refresh the list
        } else {
            alert('Error: ' + (data.message || 'Failed to record payment'));
        }
    })
    .catch(error => {
        alert('Error: Failed to record payment');
    });
}

// Helper function for number formatting
function number_format(num) {
    return new Intl.NumberFormat('en-US', { maximumFractionDigits: 0 }).format(num);
}
</script>
@endsection
