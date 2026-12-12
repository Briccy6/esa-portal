@extends('staff.partials.sidebar_sec')

@section('title', 'Student Term Transfer')

@include('accountant.partials.theme')

@push('styles')
<style>
.st-page{--st-ink:#18352b;--st-primary:#0f766e;--st-primary-dark:#115e59;--st-muted:#718078;--st-border:#dfe8e2;padding:8px}
.st-hero,.st-filter,.st-panel{border:1px solid var(--st-border);border-radius:16px;background:#fff;box-shadow:0 10px 30px rgba(27,59,45,.07)}
.st-hero{position:relative;display:flex;min-height:150px;align-items:center;justify-content:space-between;overflow:hidden;margin-bottom:18px;padding:26px 30px;color:#fff;background:radial-gradient(circle at 84% 18%,rgba(211,168,79,.2),transparent 23%),linear-gradient(130deg,#172f27,#315d4d 72%,#3d765f)}
.st-hero:after{position:absolute;right:-55px;bottom:-105px;width:230px;height:230px;border:34px solid rgba(255,255,255,.06);border-radius:50%;content:""}
.st-hero-copy{position:relative;z-index:1}.st-eyebrow{margin-bottom:7px;color:#dce8e1;font-size:12px;font-weight:800;letter-spacing:.12em;text-transform:uppercase}
.st-hero h1{margin:0 0 7px;color:#fff;font-size:clamp(26px,3vw,36px);font-weight:700}.st-hero p{margin:0;color:#d2ded7}.st-hero-icon{position:relative;z-index:1;display:grid;width:58px;height:58px;place-items:center;border:1px solid rgba(255,255,255,.25);border-radius:16px;background:rgba(255,255,255,.1);font-size:24px}
.st-filter{margin-bottom:18px;padding:18px}.st-filter-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr)) 150px;gap:12px;align-items:end}
.st-field label{display:block;margin:0 0 7px;color:var(--st-ink);font-size:13px;font-weight:800}
.st-field .form-select,.st-search-control{height:44px;border:1px solid var(--st-border);border-radius:9px;background-color:#fbfcfb;color:var(--st-ink);font-size:14px}
.st-field .form-select:focus,.st-search-control:focus{border-color:#719889;box-shadow:0 0 0 3px rgba(15,118,110,.11)}
.st-search-button{height:44px;border:0;border-radius:9px;background:var(--st-primary);font-weight:800}.st-search-button:hover{background:var(--st-primary-dark)}
.st-panel{overflow:hidden}.st-panel-header{display:flex;min-height:66px;align-items:center;justify-content:space-between;gap:12px;padding:15px 20px;border-bottom:1px solid var(--st-border)}
.st-panel-header h2{margin:0;color:var(--st-ink);font-size:17px;font-weight:800}.st-count{display:inline-flex;min-height:30px;align-items:center;padding:0 11px;border-radius:999px;background:#edf4f0;color:var(--st-primary);font-size:12px;font-weight:800;white-space:nowrap}
.st-toolbar{display:grid;grid-template-columns:minmax(220px,1fr) minmax(180px,.5fr) 140px;gap:12px;padding:15px 18px;border-bottom:1px solid #edf1ee;background:#fbfcfb}
.st-search-wrap{position:relative}.st-search-wrap i{position:absolute;top:50%;left:13px;transform:translateY(-50%);color:#829087}.st-search-control{width:100%;padding:9px 12px 9px 38px}
.st-toolbar .form-select{height:44px;border:1px solid var(--st-border);border-radius:9px;background-color:#fff;color:var(--st-ink)}
.st-table-wrap{width:100%;overflow-x:auto}.st-table{min-width:880px;margin:0;border-collapse:separate;border-spacing:0}
.st-table thead th{padding:12px 13px;border:0;background:#f4f7f5;color:#68776f;font-size:10px;font-weight:800;letter-spacing:.05em;text-transform:uppercase;white-space:nowrap}
.st-table tbody td{padding:13px;border:0;border-bottom:1px solid #edf1ee;background:#fff;color:#405247;vertical-align:middle;font-size:13px}
.st-table tbody tr:last-child td{border-bottom:0}.st-table tbody tr:hover td{background:#fbfdfb}.st-reg{color:var(--st-primary);font-weight:800}.st-name{color:var(--st-ink);font-weight:700}
.st-actions{display:flex;min-width:190px;gap:6px}.st-actions .btn{border-radius:7px;font-size:11px;font-weight:700;white-space:nowrap}
.st-actions .btn-primary{background:var(--st-primary);border-color:var(--st-primary)}.st-actions .btn-primary:hover{background:var(--st-primary-dark)}
.st-actions .btn-info{background:#2563a6;border-color:#2563a6;color:#fff}
.st-empty,.st-loading{padding:48px 20px;text-align:center;color:var(--st-muted)}.st-empty i{display:block;margin-bottom:10px;font-size:28px}.st-empty p{margin:0}
.st-pagination{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:13px 18px;border-top:1px solid #edf1ee}.st-page-info{color:var(--st-muted);font-size:12px}
.st-page-buttons{display:flex;flex-wrap:wrap;justify-content:flex-end;gap:5px}.st-page-button{min-width:34px;height:34px;border:1px solid var(--st-border);border-radius:7px;background:#fff;color:var(--st-ink);font-size:12px;font-weight:700}
.st-page-button:hover,.st-page-button.active{border-color:var(--st-primary);background:var(--st-primary);color:#fff}.st-page-button:disabled{opacity:.45;cursor:not-allowed}
@media(max-width:850px){.st-filter-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.st-toolbar{grid-template-columns:1fr 1fr}.st-search-wrap{grid-column:1/-1}}
@media(max-width:575px){.st-page{padding:0}.st-hero{min-height:135px;padding:22px 18px;border-radius:13px}.st-hero-icon{width:46px;height:46px;font-size:19px}.st-filter{padding:14px}.st-filter-grid,.st-toolbar{grid-template-columns:1fr}.st-search-wrap{grid-column:auto}.st-panel-header{padding:14px}.st-toolbar{padding:12px}.st-pagination{align-items:flex-start;flex-direction:column}.st-page-buttons{justify-content:flex-start}}
</style>
@endpush

@section('content')
<div class="container-fluid accountant-module st-page">
    <header class="st-hero">
        <div class="st-hero-copy">
            <div class="st-eyebrow">Student Administration</div>
            <h1>Student Term Transfer</h1>
            <p>Find students, review their enrollment, and manage term transfers.</p>
        </div>
        <span class="st-hero-icon"><i class="fas fa-right-left"></i></span>
    </header>

    <section class="st-filter">
        <form id="studentTransferFilter">
            <div class="st-filter-grid">
                <div class="st-field">
                    <label for="filter_academic_year_id">Academic Year</label>
                    <select id="filter_academic_year_id" name="academic_year_id" class="form-select">
                        <option value="">All years</option>
                        @foreach($academicYears as $year)
                            <option value="{{ $year->id }}">{{ $year->year }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="st-field">
                    <label for="filter_branch_id">Branch</label>
                    <select id="filter_branch_id" name="branch_id" class="form-select">
                        <option value="">All branches</option>
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="st-field">
                    <label for="filter_term_id">Current Term</label>
                    <select id="filter_term_id" name="term_id" class="form-select">
                        <option value="">All terms</option>
                        @foreach($terms as $term)
                            <option value="{{ $term->id }}">{{ $term->name }} - {{ $term->academicYear->year ?? '' }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary st-search-button">
                    <i class="fas fa-magnifying-glass me-2"></i>Search Students
                </button>
            </div>
        </form>
    </section>

    <section class="st-panel">
        <header class="st-panel-header">
            <h2><i class="fas fa-users me-2 text-primary"></i>Students to Transfer</h2>
            <span class="st-count" id="studentCount" aria-live="polite">0 students</span>
        </header>
        <div class="st-toolbar d-none" id="studentListTools">
            <div class="st-search-wrap">
                <i class="fas fa-search" aria-hidden="true"></i>
                <input type="search" id="studentLiveSearch" class="st-search-control" placeholder="Search name, registration, phone..." aria-label="Search all students">
            </div>
            <select id="studentCourseFilter" class="form-select" aria-label="Filter by course">
                <option value="">All courses</option>
            </select>
            <select id="studentPageSize" class="form-select" aria-label="Students per page">
                <option value="10">10 per page</option>
                <option value="25">25 per page</option>
                <option value="50">50 per page</option>
            </select>
        </div>
        <div id="studentsTable" aria-live="polite">
            <div class="st-empty"><i class="fas fa-filter"></i><p>Select filters and search to view students.</p></div>
        </div>
        <nav class="st-pagination d-none" id="studentPagination" aria-label="Student list pagination">
            <span class="st-page-info" id="studentPageInfo"></span>
            <div class="st-page-buttons" id="studentPageButtons"></div>
        </nav>
    </section>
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

<!-- Update Enrollment Term Modal -->
<div class="modal fade" id="enrollmentTermModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Update Enrollment Term</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="enrollmentTermForm">
                    @csrf
                    <input type="hidden" id="enrollment_term_student_id" name="student_id">

                    <div class="mb-3">
                        <label class="form-label">Student</label>
                        <input type="text" id="enrollment_term_student_name" class="form-control" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Current Enrollment Term</label>
                        <input type="text" id="enrollment_term_current" class="form-control" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">New Enrollment Term</label>
                        <select id="enrollment_term_new_id" name="enrollment_term_id" class="form-select" required>
                            <option value="">Select New Term</option>
                            @foreach($terms as $term)
                                <option value="{{ $term->id }}">{{ $term->name }} - {{ $term->academicYear->year ?? '' }}</option>
                            @endforeach
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="executeEnrollmentTermUpdate()">Update Term</button>
            </div>
        </div>
    </div>
</div>

<script>
const studentTable = document.getElementById('studentsTable');
const studentCourseFilter = document.getElementById('studentCourseFilter');
const studentLiveSearch = document.getElementById('studentLiveSearch');
const studentPageSize = document.getElementById('studentPageSize');
let transferStudents = [];
let transferPage = 1;
let transferRequest = 0;

document.getElementById('studentTransferFilter').addEventListener('submit', function(event) {
    event.preventDefault();
    loadStudents();
});
studentLiveSearch.addEventListener('input', function() {
    transferPage = 1;
    renderStudents();
});
studentCourseFilter.addEventListener('change', function() {
    transferPage = 1;
    renderStudents();
});
studentPageSize.addEventListener('change', function() {
    transferPage = 1;
    renderStudents();
});
document.getElementById('studentPageButtons').addEventListener('click', function(event) {
    const button = event.target.closest('[data-page]');
    if (!button || button.disabled) return;
    transferPage = Number(button.dataset.page);
    renderStudents();
});
studentTable.addEventListener('click', function(event) {
    const button = event.target.closest('[data-action]');
    if (!button) return;
    const student = transferStudents.find(function(item) {
        return String(item.id) === button.dataset.studentId;
    });
    if (!student) return;
    if (button.dataset.action === 'transfer') {
        openTransferModal(student);
    } else if (button.dataset.action === 'enrollment-term') {
        openEnrollmentTermModal(student);
    }
});

function loadStudents() {
    const tableDiv = document.getElementById('studentsTable');
    const requestId = ++transferRequest;
    const params = new URLSearchParams();
    const academicYearId = document.getElementById('filter_academic_year_id').value;
    const branchId = document.getElementById('filter_branch_id').value;
    const termId = document.getElementById('filter_term_id').value;

    if (academicYearId) params.append('academic_year_id', academicYearId);
    if (branchId) params.append('branch_id', branchId);
    if (termId) params.append('term_id', termId);

    document.getElementById('studentListTools').classList.add('d-none');
    document.getElementById('studentPagination').classList.add('d-none');
    tableDiv.innerHTML = '<div class="st-loading"><div class="spinner-border text-success" role="status"></div><p class="mt-3 mb-0">Loading students...</p></div>';

    const url = '/staff/accountant/students-for-transfer' + (params.toString() ? '?' + params.toString() : '');
    fetch(url, {
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(function(response) {
        if (!response.ok) throw new Error('Failed to load students');
        return response.json();
    })
    .then(function(data) {
        if (requestId !== transferRequest) return;
        if (!data.success || !Array.isArray(data.students)) throw new Error('Invalid student response');

        const selectedCourse = studentCourseFilter.value;
        transferStudents = data.students;
        updateCourseOptions(selectedCourse);
        transferPage = 1;
        document.getElementById('studentListTools').classList.toggle('d-none', transferStudents.length === 0);
        renderStudents();
    })
    .catch(function(error) {
        if (requestId !== transferRequest) return;
        console.error('Failed to load students for transfer:', error);
        document.getElementById('studentCount').textContent = 'Unable to load';
        tableDiv.innerHTML = '<div class="st-empty text-danger"><i class="fas fa-triangle-exclamation"></i><p>Could not load students. Please try again.</p></div>';
    });
}

function updateCourseOptions(selectedCourse) {
    const courses = new Map();
    transferStudents.forEach(function(student) {
        if (student.course_id && student.course_name) {
            courses.set(String(student.course_id), student.course_name);
        }
    });

    const options = Array.from(courses.entries()).sort(function(a, b) {
        return a[1].localeCompare(b[1]);
    });
    studentCourseFilter.innerHTML = '<option value="">All courses</option>' + options.map(function(course) {
        return '<option value="' + escapeHtml(course[0]) + '">' + escapeHtml(course[1]) + '</option>';
    }).join('');
    if (courses.has(selectedCourse)) studentCourseFilter.value = selectedCourse;
}

function getVisibleStudents() {
    const query = studentLiveSearch.value.trim().toLocaleLowerCase();
    const courseId = studentCourseFilter.value;

    return transferStudents.filter(function(student) {
        if (courseId && String(student.course_id) !== courseId) return false;
        if (!query) return true;

        const searchableText = [
            student.reg_number,
            student.full_name,
            student.email,
            student.phone,
            student.branch_name,
            student.course_name,
            student.academic_year,
            student.enrollment_term
        ].join(' ').toLocaleLowerCase();
        return searchableText.includes(query);
    });
}

function renderStudents() {
    const visibleStudents = getVisibleStudents();
    const pageSize = Number(studentPageSize.value);
    const pageCount = Math.max(1, Math.ceil(visibleStudents.length / pageSize));
    transferPage = Math.min(Math.max(transferPage, 1), pageCount);
    const startIndex = (transferPage - 1) * pageSize;
    const pageStudents = visibleStudents.slice(startIndex, startIndex + pageSize);
    const countLabel = visibleStudents.length === transferStudents.length
        ? visibleStudents.length + ' students'
        : visibleStudents.length + ' of ' + transferStudents.length + ' students';

    document.getElementById('studentCount').textContent = countLabel;
    if (!transferStudents.length) {
        studentTable.innerHTML = '<div class="st-empty"><i class="fas fa-user-slash"></i><p>No students found for the selected filters.</p></div>';
        document.getElementById('studentPagination').classList.add('d-none');
        return;
    }

    if (!visibleStudents.length) {
        studentTable.innerHTML = '<div class="st-empty"><i class="fas fa-magnifying-glass"></i><p>No students match your search or course filter.</p></div>';
        document.getElementById('studentPagination').classList.add('d-none');
        return;
    }

    let rows = '';
    pageStudents.forEach(function(student) {
        const studentId = escapeHtml(String(student.id));
        rows += '<tr>' +
            '<td><span class="st-reg">' + escapeHtml(student.reg_number || 'N/A') + '</span></td>' +
            '<td><span class="st-name">' + escapeHtml(student.full_name || 'N/A') + '</span></td>' +
            '<td>' + escapeHtml(student.email || 'N/A') + '</td>' +
            '<td>' + escapeHtml(student.phone || 'N/A') + '</td>' +
            '<td>' + escapeHtml(student.branch_name || 'N/A') + '</td>' +
            '<td>' + escapeHtml(student.course_name || 'N/A') + '</td>' +
            '<td>' + escapeHtml(student.academic_year || 'N/A') + '</td>' +
            '<td><div class="st-actions">' +
                '<button type="button" class="btn btn-sm btn-primary" data-action="transfer" data-student-id="' + studentId + '"><i class="fas fa-right-left me-1"></i>Transfer</button>' +
                '<button type="button" class="btn btn-sm btn-info" data-action="enrollment-term" data-student-id="' + studentId + '"><i class="fas fa-pen-to-square me-1"></i>Update Term</button>' +
            '</div></td>' +
            '</tr>';
    });

    studentTable.innerHTML = '<div class="st-table-wrap"><table class="table st-table"><thead><tr>' +
        '<th>Reg Number</th><th>Full Name</th><th>Email</th><th>Phone</th><th>Branch</th><th>Course</th><th>Academic Year</th><th>Actions</th>' +
        '</tr></thead><tbody>' + rows + '</tbody></table></div>';
    renderPagination(visibleStudents.length, pageSize, pageCount, startIndex);
}

function renderPagination(total, pageSize, pageCount, startIndex) {
    const pagination = document.getElementById('studentPagination');
    const buttonContainer = document.getElementById('studentPageButtons');
    document.getElementById('studentPageInfo').textContent =
        'Showing ' + (startIndex + 1) + '–' + Math.min(startIndex + pageSize, total) + ' of ' + total;

    const buttons = [
        {label: '«', page: 1, title: 'First page'},
        {label: '‹', page: transferPage - 1, title: 'Previous page'}
    ];
    const firstPage = Math.max(1, Math.min(transferPage - 2, pageCount - 4));
    const lastPage = Math.min(pageCount, firstPage + 4);
    for (let page = firstPage; page <= lastPage; page++) {
        buttons.push({label: String(page), page: page, title: 'Page ' + page, active: page === transferPage});
    }
    buttons.push(
        {label: '›', page: transferPage + 1, title: 'Next page'},
        {label: '»', page: pageCount, title: 'Last page'}
    );

    buttonContainer.innerHTML = buttons.map(function(button) {
        return '<button type="button" class="st-page-button' + (button.active ? ' active' : '') +
            '" data-page="' + button.page + '" title="' + button.title + '"' +
            (button.active ? ' aria-current="page"' : '') +
            (button.page < 1 || button.page > pageCount || button.active ? ' disabled' : '') +
            '>' + button.label + '</button>';
    }).join('');
    pagination.classList.toggle('d-none', pageCount <= 1);
}

function escapeHtml(value) {
    return String(value).replace(/[&<>"']/g, function(character) {
        return {'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'}[character];
    });
}

// Open transfer modal
function openTransferModal(student) {
    document.getElementById('transfer_student_id').value = student.id;
    document.getElementById('transfer_student_name').value = student.full_name + ' (' + student.reg_number + ')';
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
            loadStudents();
        } else {
            alert('Error: ' + (data.message || 'Failed to transfer student'));
        }
    })
    .catch(error => {
        alert('Error: Failed to transfer student');
    });
}

// Open enrollment term update modal
function openEnrollmentTermModal(student) {
    document.getElementById('enrollment_term_student_id').value = student.id;
    document.getElementById('enrollment_term_student_name').value = student.full_name + ' (' + student.reg_number + ')';
    document.getElementById('enrollment_term_current').value = student.enrollment_term || 'Not set';
    document.getElementById('enrollment_term_new_id').value = '';

    const modal = new bootstrap.Modal(document.getElementById('enrollmentTermModal'));
    modal.show();
}

// Execute enrollment term update
function executeEnrollmentTermUpdate() {
    const form = document.getElementById('enrollmentTermForm');
    const formData = new FormData(form);

    fetch('/staff/accountant/update-enrollment-term', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Enrollment term updated successfully!');
            bootstrap.Modal.getInstance(document.getElementById('enrollmentTermModal')).hide();
            loadStudents();
        } else {
            alert('Error: ' + (data.message || 'Failed to update enrollment term'));
        }
    })
    .catch(error => {
        alert('Error: Failed to update enrollment term');
    });
}
</script>
@endsection
