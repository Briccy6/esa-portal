@extends('admin.layout')

@section('title', 'Scholarship Students')

@section('content')
<div class="container-fluid py-4">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="page-title">
                            <i class="bi bi-percent text-warning me-3"></i>
                            Scholarship Students
                        </h1>
                        <p class="page-subtitle">View students with discounts/scholarships and their payment status</p>
                    </div>
                    <div class="header-actions">
                        <a href="{{ route('admin.students.index') }}" class="btn btn-outline-secondary btn-lg">
                            <i class="bi bi-arrow-left me-2"></i>Back to Students
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="filters-card">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Branch</label>
                        <select id="branchFilter" class="form-control" onchange="loadScholarshipStudents()">
                            <option value="">All Branches</option>
                            @foreach(\App\Models\Branch::orderBy('name')->get() as $branch)
                                <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Academic Year</label>
                        <select id="academicYearFilter" class="form-control" onchange="loadScholarshipStudents()">
                            <option value="">All Years</option>
                            @foreach(\App\Models\AcademicYear::orderBy('year', 'desc')->get() as $year)
                                <option value="{{ $year->id }}">{{ $year->year }} ({{ ucfirst($year->status) }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Discount Type</label>
                        <select id="discountFilter" class="form-control" onchange="loadScholarshipStudents()">
                            <option value="all">All Discounts</option>
                            <option value="partial">Partial (<100%)</option>
                            <option value="full">Full Scholarship (100%)</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">&nbsp;</label>
                        <button class="btn btn-success w-100" onclick="exportScholarshipStudents()">
                            <i class="bi bi-download me-2"></i>Export CSV
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scholarship Students Table -->
    <div class="row">
        <div class="col-12">
            <div class="table-card">
                <div class="table-header">
                    <h5 class="table-title">
                        <i class="bi bi-table me-2"></i>Scholarship Students List
                    </h5>
                    <div class="table-actions">
                        <span id="studentCount" class="badge bg-primary">0 Students</span>
                    </div>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-header-custom">
                            <tr>
                                <th>Reg Number</th>
                                <th>Full Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Branch</th>
                                <th>Course</th>
                                <th>Discount %</th>
                                <th>Type</th>
                                <th>Expected Fees (RWF)</th>
                                <th>Paid (RWF)</th>
                                <th>Remaining (RWF)</th>
                                <th>Shift</th>
                            </tr>
                        </thead>
                        <tbody id="scholarshipTableBody">
                            <tr>
                                <td colspan="12" class="text-center py-4">
                                    <div class="spinner-border text-primary" role="status"></div>
                                    <p class="mt-2">Loading...</p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function number_format(num) {
    return new Intl.NumberFormat('en-US', { maximumFractionDigits: 0 }).format(num);
}

function loadScholarshipStudents() {
    const branchId = document.getElementById('branchFilter').value;
    const academicYearId = document.getElementById('academicYearFilter').value;
    const discountFilter = document.getElementById('discountFilter').value;
    const tbody = document.getElementById('scholarshipTableBody');
    const countBadge = document.getElementById('studentCount');

    tbody.innerHTML = '<tr><td colspan="12" class="text-center py-4"><div class="spinner-border text-primary" role="status"></div><p class="mt-2">Loading...</p></td></tr>';

    let url = '/admin/scholarship-students?';
    if (branchId) url += 'branch_id=' + branchId + '&';
    if (academicYearId) url += 'academic_year_id=' + academicYearId + '&';
    if (discountFilter) url += 'discount_filter=' + discountFilter;

    fetch(url, {
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            countBadge.textContent = data.count + ' Students';
            
            if (data.students.length === 0) {
                tbody.innerHTML = '<tr><td colspan="12" class="text-center py-4"><p class="text-muted">No scholarship students found for the selected filters.</p></td></tr>';
            } else {
                let html = '';
                data.students.forEach(student => {
                    const discountBadge = student.discount >= 100 
                        ? '<span class="badge bg-success">Full Scholarship</span>' 
                        : '<span class="badge bg-warning text-dark">Partial</span>';
                    
                    html += `
                        <tr>
                            <td><strong>${student.reg_number || 'N/A'}</strong></td>
                            <td>${student.full_name}</td>
                            <td>${student.email || 'N/A'}</td>
                            <td>${student.phone || 'N/A'}</td>
                            <td>${student.branch ? student.branch.name : 'N/A'}</td>
                            <td>${student.course ? student.course.course_name : 'N/A'}</td>
                            <td class="text-end fw-semibold">${number_format(student.discount)}%</td>
                            <td>${discountBadge}</td>
                            <td class="text-end">${number_format(student.expected_fees)}</td>
                            <td class="text-end text-success">${number_format(student.total_paid)}</td>
                            <td class="text-end text-danger fw-semibold">${number_format(student.remaining)}</td>
                            <td><span class="badge bg-info">${student.shift || 'N/A'}</span></td>
                        </tr>
                    `;
                });
                tbody.innerHTML = html;
            }
        } else {
            tbody.innerHTML = '<tr><td colspan="12" class="text-center py-4 text-danger">Error: ' + (data.message || 'Failed to load data') + '</td></tr>';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        tbody.innerHTML = '<tr><td colspan="12" class="text-center py-4 text-danger">Error: Failed to fetch data. Please try again.</td></tr>';
    });
}

function exportScholarshipStudents() {
    const branchId = document.getElementById('branchFilter').value;
    const academicYearId = document.getElementById('academicYearFilter').value;
    const discountFilter = document.getElementById('discountFilter').value;
    
    let url = '/admin/scholarship-students/export?';
    if (branchId) url += 'branch_id=' + branchId + '&';
    if (academicYearId) url += 'academic_year_id=' + academicYearId + '&';
    if (discountFilter) url += 'discount_filter=' + discountFilter;
    
    window.location.href = url;
}

// Load on page load
document.addEventListener('DOMContentLoaded', function() {
    loadScholarshipStudents();
});
</script>
@endsection
