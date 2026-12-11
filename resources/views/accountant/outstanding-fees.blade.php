@extends('staff.partials.sidebar_sec')

@section('title', 'Outstanding Fees')

@include('accountant.partials.theme')

@push('styles')
<style>
.of-page{--of-primary:#0f766e;--of-dark:#115e59;--of-ink:#1f3028;--of-muted:#718078;--of-border:#dde5df;padding:8px}
.of-hero,.of-panel,.of-filter,.of-stat{background:#fff;border:1px solid var(--of-border);border-radius:16px;box-shadow:0 10px 30px rgba(27,59,45,.07)}
.of-hero{min-height:150px;margin-bottom:20px;overflow:hidden;color:#fff;background:radial-gradient(circle at 82% 20%,rgba(211,168,79,.18),transparent 22%),linear-gradient(135deg,#172f27 0%,#315d4d 72%,#3d765f 100%);display:flex;align-items:center;justify-content:space-between;padding:28px 32px;position:relative}
.of-hero:after{content:"";position:absolute;right:-55px;bottom:-95px;width:230px;height:230px;border:34px solid rgba(255,255,255,.055);border-radius:50%}
.of-hero-copy{position:relative;z-index:1}.of-eyebrow{margin-bottom:7px;color:#dce8e1;font-size:12px;font-weight:800;letter-spacing:.12em;text-transform:uppercase}
.of-hero h1{margin:0 0 7px;color:#fff;font-family:'Newsreader',serif;font-size:clamp(28px,3vw,40px);line-height:1}
.of-hero p{margin:0;color:#d2ded7}
.of-stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;margin-bottom:20px}
.of-stat{display:flex;align-items:center;gap:12px;padding:17px}
.of-stat-icon{width:44px;height:44px;display:flex;align-items:center;justify-content:center;flex:0 0 44px;border-radius:11px;background:#edf4f0;color:var(--of-primary);font-size:17px}
.of-stat strong{display:block;color:var(--of-ink);font-size:21px;line-height:1}.of-stat span{display:block;margin-top:6px;color:var(--of-muted);font-size:12px;font-weight:700}
.of-filter{margin-bottom:20px;padding:18px}.of-filter-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr)) 130px 130px;gap:12px;align-items:end}
.of-field label{display:block;margin:0 0 7px;color:var(--of-ink);font-size:13px;font-weight:800}
.of-field .form-select{height:46px;border:1px solid var(--of-border);border-radius:9px;background:#fbfcfb;color:var(--of-ink);font-size:14px}
.of-field .form-select:focus{border-color:#719889;box-shadow:0 0 0 3px rgba(15,118,110,.11)}
.of-filter-button,.of-reset-button{height:46px;border-radius:9px;font-weight:800}
.of-filter-button{border:0;background:var(--of-primary);color:#fff}.of-filter-button:hover{background:var(--of-dark);color:#fff}
.of-reset-button{border:1px solid var(--of-border);background:#fff;color:#59685f}.of-reset-button:hover{border-color:#b7c5bd;color:var(--of-ink)}
.of-panel{overflow:hidden}.of-panel-header{min-height:68px;display:flex;align-items:center;justify-content:space-between;padding:16px 20px;border-bottom:1px solid var(--of-border)}
.of-panel-header h2{margin:0;color:var(--of-ink);font-size:17px;font-weight:800}.of-count{height:30px;display:inline-flex;align-items:center;padding:0 10px;border-radius:999px;background:#edf3ef;color:var(--of-primary);font-size:12px;font-weight:800}
.of-loading,.of-empty{padding:54px 20px;text-align:center;color:var(--of-muted)}.of-empty i{display:block;margin-bottom:10px;font-size:28px}
.of-table{margin:0;border-collapse:separate;border-spacing:0}.of-table thead th{padding:11px 13px;border:0;background:#f7f9f7;color:#66756d;font-size:10px;font-weight:800;letter-spacing:.04em;text-transform:uppercase;white-space:nowrap}
.of-table tbody td{height:72px;padding:12px 13px;border:0;border-bottom:1px solid #edf1ee;background:#fff;color:#405247;vertical-align:middle;font-size:13px}
.of-table tbody tr:last-child td{border-bottom:0}.of-reg{color:var(--of-primary);font-weight:800}.of-name{color:var(--of-ink);font-weight:800}
.of-amount{font-weight:800}.of-amount.remaining{color:#b54c52}.of-progress{min-width:92px}.of-progress-track{height:7px;overflow:hidden;border-radius:999px;background:#edf1ee}.of-progress-bar{height:100%;border-radius:999px;background:#dc9b32}.of-progress-bar.high{background:#34775a}.of-progress-bar.low{background:#b54c52}.of-progress-label{display:block;margin-top:4px;color:var(--of-muted);font-size:11px;font-weight:800}
.of-actions{display:flex;gap:6px;justify-content:flex-end}.of-action{min-height:38px;display:inline-flex;align-items:center;justify-content:center;gap:6px;border-radius:8px;padding:7px 9px;font-size:12px;font-weight:800;text-decoration:none;cursor:pointer}
.of-details{border:1px solid #b9d7ce;background:#edf7f3;color:var(--of-primary)}.of-details:hover{background:var(--of-primary);color:#fff}
.of-pay{border:1px solid var(--of-primary);background:var(--of-primary);color:#fff}.of-pay:hover{background:var(--of-dark);color:#fff}
.of-mobile-list{display:none}
#studentDetailsModal .modal-dialog,#recordPaymentModal .modal-dialog{max-width:620px}
#studentDetailsModal .modal-content,#recordPaymentModal .modal-content{border:0;border-radius:16px;overflow:hidden;box-shadow:0 24px 70px rgba(20,42,32,.24)}
.of-modal-header{display:flex;align-items:flex-start;justify-content:space-between;padding:20px 22px 16px;border-bottom:1px solid var(--of-border)}
.of-modal-header h5{margin:0;color:var(--of-ink);font-size:19px;font-weight:800}.of-modal-header p{margin:4px 0 0;color:var(--of-muted);font-size:13px}
.of-modal-body{padding:20px 22px}.of-modal-footer{display:flex;justify-content:flex-end;gap:10px;padding:14px 22px;border-top:1px solid var(--of-border);background:#fbfcfb}
.of-modal-footer button{min-height:44px;border-radius:9px;padding:9px 16px;font-weight:800}.of-cancel{border:1px solid var(--of-border);background:#fff;color:#59685f}.of-save{border:1px solid var(--of-primary);background:var(--of-primary);color:#fff}
.of-form-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px}.of-form-grid .full{grid-column:1/-1}.of-form-group label{display:block;margin-bottom:7px;color:var(--of-ink);font-size:13px;font-weight:800}.of-form-group .form-control,.of-form-group .form-select{height:46px;border:1px solid var(--of-border);border-radius:9px}.of-form-group textarea.form-control{height:auto;min-height:80px}
@media(max-width:991px){.of-stats{grid-template-columns:1fr 1fr}.of-filter-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:767px){
.of-page{padding:0}.of-hero{min-height:172px;align-items:flex-start;flex-direction:column;gap:18px;padding:24px 20px;border-radius:14px}
.of-stats{grid-template-columns:1fr;gap:8px}.of-stat{padding:13px}.of-filter{padding:14px}.of-filter-grid{grid-template-columns:1fr}.of-panel-header{min-height:58px;padding:14px 16px}
.of-desktop-table{display:none}.of-mobile-list{display:grid;gap:10px;padding:12px;background:#f7f9f7}.of-mobile-card{border:1px solid var(--of-border);border-radius:12px;background:#fff;padding:14px}
.of-mobile-top{display:flex;align-items:flex-start;justify-content:space-between;gap:10px}.of-mobile-card h3{margin:3px 0 0;color:var(--of-ink);font-size:15px;font-weight:800}
.of-mobile-meta{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin:12px 0;padding:11px 0;border-top:1px solid #edf1ee;border-bottom:1px solid #edf1ee}.of-mobile-label{display:block;margin-bottom:3px;color:#8b9891;font-size:10px;font-weight:800;letter-spacing:.05em;text-transform:uppercase}.of-mobile-value{color:#405247;font-size:12px}
.of-mobile-bottom{display:flex;align-items:flex-end;justify-content:space-between;gap:8px}.of-mobile-bottom .of-progress{width:45%}.of-actions{flex-wrap:wrap}
#studentDetailsModal,#recordPaymentModal{align-items:flex-end}#studentDetailsModal .modal-dialog,#recordPaymentModal .modal-dialog{width:100%;max-width:none;margin:0}#studentDetailsModal .modal-content,#recordPaymentModal .modal-content{max-height:92vh;border-radius:18px 18px 0 0}.of-modal-header,.of-modal-body,.of-modal-footer{padding-left:16px;padding-right:16px}.of-modal-body{overflow-y:auto}.of-modal-footer{display:grid;grid-template-columns:1fr 1fr}.of-modal-footer button{width:100%}.of-form-grid{grid-template-columns:1fr}.of-form-grid .full{grid-column:auto}
}
</style>
@endpush

@section('content')
<div class="accountant-module of-page">
    <header class="of-hero">
        <div class="of-hero-copy"><div class="of-eyebrow">Finance Management</div><h1>Outstanding Fees</h1><p>Review balances and record student payments</p></div>
    </header>

    <div class="of-stats">
        <div class="of-stat"><span class="of-stat-icon"><i class="fas fa-users"></i></span><div><strong id="summaryStudents">0</strong><span>Students</span></div></div>
        <div class="of-stat"><span class="of-stat-icon"><i class="fas fa-coins"></i></span><div><strong id="summaryRequired">RWF 0</strong><span>Total Fees</span></div></div>
        <div class="of-stat"><span class="of-stat-icon"><i class="fas fa-circle-exclamation"></i></span><div><strong id="summaryRemaining">RWF 0</strong><span>Remaining Balance</span></div></div>
    </div>

    <div class="of-filter">
        <form id="outstandingFeesFilter">
            <div class="of-filter-grid">
                <div class="of-field"><label for="academic_year_id">Academic Year</label><select id="academic_year_id" name="academic_year_id" class="form-select"><option value="">All years</option>@foreach($academicYears as $year)<option value="{{ $year->id }}" @selected($academicYearId == $year->id)>{{ $year->year }}</option>@endforeach</select></div>
                <div class="of-field"><label for="branch_id">Branch</label><select id="branch_id" name="branch_id" class="form-select"><option value="">All branches</option>@foreach($branches as $branch)<option value="{{ $branch->id }}">{{ $branch->name }}</option>@endforeach</select></div>
                <div class="of-field"><label for="course_id">Course</label><select id="course_id" name="course_id" class="form-select"><option value="">All courses</option>@foreach($courses as $course)<option value="{{ $course->id }}">{{ $course->course_name }}</option>@endforeach</select></div>
                <div class="of-field"><label for="term_id">Term</label><select id="term_id" name="term_id" class="form-select"><option value="">All terms</option>@foreach($terms as $term)<option value="{{ $term->id }}">{{ $term->name }}{{ $term->academicYear ? ' - ' . $term->academicYear->year : '' }}</option>@endforeach</select></div>
                <button type="submit" class="of-filter-button"><i class="fas fa-magnifying-glass me-2"></i>Search</button>
                <button type="reset" class="of-reset-button"><i class="fas fa-arrow-rotate-left me-2"></i>Reset</button>
            </div>
        </form>
    </div>

    <section class="of-panel">
        <div class="of-panel-header"><h2><i class="fas fa-file-invoice-dollar me-2 text-success"></i>Students with Outstanding Fees</h2><span class="of-count" id="studentCount">0 students</span></div>
        <div id="outstandingFeesTable"><div class="of-empty"><i class="fas fa-filter-circle-dollar"></i>Select filters and search to view outstanding balances.</div></div>
    </section>
</div>

<div class="modal fade" id="studentDetailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg"><div class="modal-content">
        <div class="of-modal-header"><div><h5>Student Payment Details</h5><p>Fees and payment history</p></div><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="of-modal-body" id="studentDetailsContent"><div class="of-loading"><div class="spinner-border text-success"></div></div></div>
    </div></div>
</div>

<div class="modal fade" id="recordPaymentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
        <div class="of-modal-header"><div><h5>Record Cash Payment</h5><p>Add an approved cash transaction</p></div><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <form id="recordPaymentForm">
            @csrf
            <div class="of-modal-body">
                <input type="hidden" id="paymentStudentId" name="student_id">
                <div class="of-form-grid">
                    <div class="of-form-group full"><label for="paymentStudentName">Student</label><input type="text" id="paymentStudentName" class="form-control" readonly></div>
                    <div class="of-form-group full"><label for="paymentRemainingBalance">Remaining Balance</label><input type="text" id="paymentRemainingBalance" class="form-control" readonly></div>
                    <div class="of-form-group"><label for="paymentAmount">Amount (RWF)</label><input type="number" id="paymentAmount" name="amount" class="form-control" required min="1"></div>
                    <div class="of-form-group"><label for="paymentType">Payment Type</label><select id="paymentType" name="type" class="form-select" required><option value="school_fee">School / Tuition Fee</option><option value="practical_fee">Practical Fee</option><option value="trip_fee">Trip Fee</option><option value="registration">Registration Fee</option><option value="student_card">Student Card Fee</option></select></div>
                    <div class="of-form-group full"><label for="paymentTerm">Term</label><select id="paymentTerm" name="term_id" class="form-select" required><option value="">Select term</option>@foreach($terms as $term)<option value="{{ $term->id }}">{{ $term->name }} - {{ $term->academicYear->year ?? '' }}</option>@endforeach</select></div>
                    <div class="of-form-group full"><label for="paymentNotes">Notes</label><textarea id="paymentNotes" name="notes" class="form-control" rows="2"></textarea></div>
                </div>
            </div>
            <div class="of-modal-footer"><button type="button" class="of-cancel" data-bs-dismiss="modal">Cancel</button><button type="button" class="of-save" onclick="submitPayment()">Record Payment</button></div>
        </form>
    </div></div>
</div>

<script>
document.getElementById('outstandingFeesFilter').addEventListener('submit', function(e){e.preventDefault();loadOutstandingFees();});
document.getElementById('outstandingFeesFilter').addEventListener('reset', function(){setTimeout(function(){loadOutstandingFees();},0);});

function loadOutstandingFees(){
    const tableDiv=document.getElementById('outstandingFeesTable');
    tableDiv.innerHTML='<div class="of-loading"><div class="spinner-border text-success"></div><p class="mt-3 mb-0">Loading outstanding balances...</p></div>';
    const params=new URLSearchParams();
    ['academic_year_id','branch_id','course_id','term_id'].forEach(function(id){const value=document.getElementById(id).value;if(value)params.append(id,value);});
    fetch('/staff/accountant/outstanding-fees/data'+(params.toString()?'?'+params.toString():''),{headers:{'Accept':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').getAttribute('content')}})
    .then(function(response){return response.json();})
    .then(function(data){
        if(!data.success)throw new Error('Failed to load students');
        document.getElementById('studentCount').textContent=data.count+' '+(data.count===1?'student':'students');
        const required=data.students.reduce((sum,s)=>sum+Number(s.total_fees||0),0);
        const remaining=data.students.reduce((sum,s)=>sum+Number(s.remaining_amount||0),0);
        document.getElementById('summaryStudents').textContent=data.count;
        document.getElementById('summaryRequired').textContent='RWF '+number_format(required);
        document.getElementById('summaryRemaining').textContent='RWF '+number_format(remaining);
        if(!data.students.length){tableDiv.innerHTML='<div class="of-empty"><i class="fas fa-circle-check"></i>No students have outstanding fees for the selected filters.</div>';return;}
        let html='<div class="of-desktop-table"><div class="table-responsive"><table class="table of-table"><thead><tr><th>Reg Number</th><th>Full Name</th><th>Email</th><th>Phone</th><th>Branch</th><th>Course</th><th>Total Fees</th><th>Paid</th><th>Remaining</th><th>Progress</th><th class="text-end">Actions</th></tr></thead><tbody>';
        let mobile='<div class="of-mobile-list">';
        data.students.forEach(function(s){
            const percentage=Math.min(Math.max(Number(s.payment_percentage||0),0),100);
            const progressClass=percentage>=100?'high':percentage>=50?'':'low';
            html+='<tr><td><span class="of-reg">'+s.reg_number+'</span></td><td><span class="of-name">'+(s.full_name||'N/A')+'</span></td><td>'+ (s.email||'N/A')+'</td><td>'+ (s.phone||'N/A')+'</td><td>'+s.branch_name+'</td><td>'+s.course_name+'</td><td class="of-amount">'+number_format(s.total_fees)+' RWF</td><td class="of-amount">'+number_format(s.paid_amount)+' RWF</td><td class="of-amount remaining">'+number_format(s.remaining_amount)+' RWF</td><td><div class="of-progress"><div class="of-progress-track"><div class="of-progress-bar '+progressClass+'" style="width:'+percentage+'%"></div></div><span class="of-progress-label">'+Math.round(percentage)+'%</span></div></td><td><div class="of-actions"><button type="button" class="of-action of-details" onclick="viewStudentDetails('+s.id+')"><i class="fas fa-eye"></i>Details</button><button type="button" class="of-action of-pay" onclick="openPaymentModal('+s.id+',\''+escapeQuotes(s.full_name)+'\', '+s.remaining_amount+')"><i class="fas fa-money-bill"></i>Pay Cash</button></div></td></tr>';
            mobile+='<article class="of-mobile-card"><div class="of-mobile-top"><div><span class="of-reg">'+s.reg_number+'</span><h3>'+ (s.full_name||'N/A')+'</h3></div><span class="of-count">'+Math.round(percentage)+'%</span></div><div class="of-mobile-meta"><div><span class="of-mobile-label">Branch</span><span class="of-mobile-value">'+s.branch_name+'</span></div><div><span class="of-mobile-label">Course</span><span class="of-mobile-value">'+s.course_name+'</span></div><div><span class="of-mobile-label">Paid</span><span class="of-mobile-value">'+number_format(s.paid_amount)+' RWF</span></div><div><span class="of-mobile-label">Remaining</span><span class="of-mobile-value text-danger">'+number_format(s.remaining_amount)+' RWF</span></div></div><div class="of-mobile-bottom"><div class="of-progress"><div class="of-progress-track"><div class="of-progress-bar '+progressClass+'" style="width:'+percentage+'%"></div></div></div><div class="of-actions"><button type="button" class="of-action of-details" onclick="viewStudentDetails('+s.id+')"><i class="fas fa-eye"></i></button><button type="button" class="of-action of-pay" onclick="openPaymentModal('+s.id+',\''+escapeQuotes(s.full_name)+'\', '+s.remaining_amount+')"><i class="fas fa-money-bill"></i>Pay</button></div></div></article>';
        });
        html+='</tbody></table></div></div>'+mobile+'</div>';
        tableDiv.innerHTML=html;
    })
    .catch(function(){tableDiv.innerHTML='<div class="of-empty"><i class="fas fa-triangle-exclamation"></i>Failed to load outstanding fees. Please try again.</div>';});
}

function viewStudentDetails(studentId){
    const modal=new bootstrap.Modal(document.getElementById('studentDetailsModal'));const content=document.getElementById('studentDetailsContent');
    content.innerHTML='<div class="of-loading"><div class="spinner-border text-success"></div></div>';modal.show();
    fetch(`/staff/accountant/student-payment-transcript/${studentId}`,{headers:{'Accept':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').getAttribute('content')}})
    .then(r=>r.json()).then(data=>{
        if(!data.success){content.innerHTML='<div class="alert alert-danger mb-0">Failed to load student details.</div>';return;}
        let rows=(data.rows&&data.rows.length)?data.rows.map(row=>'<tr><td>'+ (row.date||'N/A')+'</td><td>'+row.label+'</td><td>'+number_format(row.paid)+' RWF</td><td><span class="of-count">Paid</span></td></tr>').join(''):'<tr><td colspan="4" class="text-center py-4 text-muted">No payment history found</td></tr>';
        content.innerHTML='<div class="of-mobile-meta"><div><span class="of-mobile-label">Student</span><span class="of-mobile-value">'+data.student.full_name+'</span></div><div><span class="of-mobile-label">Reg Number</span><span class="of-mobile-value">'+data.student.reg_number+'</span></div><div><span class="of-mobile-label">Total Fees</span><span class="of-mobile-value">'+number_format(data.total_expected)+' RWF</span></div><div><span class="of-mobile-label">Remaining</span><span class="of-mobile-value text-danger">'+number_format(data.remaining)+' RWF</span></div></div><h6 class="fw-bold mb-3">Payment History</h6><div class="table-responsive"><table class="table of-table"><thead><tr><th>Date</th><th>Type</th><th>Amount</th><th>Status</th></tr></thead><tbody>'+rows+'</tbody></table></div>';
    }).catch(()=>{content.innerHTML='<div class="alert alert-danger mb-0">Error loading student details.</div>';});
}

function openPaymentModal(studentId,studentName,remainingBalance){
    document.getElementById('paymentStudentId').value=studentId;document.getElementById('paymentStudentName').value=studentName;document.getElementById('paymentRemainingBalance').value=number_format(remainingBalance)+' RWF';document.getElementById('paymentAmount').value='';document.getElementById('paymentNotes').value='';
    new bootstrap.Modal(document.getElementById('recordPaymentModal')).show();
}
function submitPayment(){
    const form=document.getElementById('recordPaymentForm');
    fetch('/staff/accountant/record-cash-payment',{method:'POST',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').getAttribute('content')},body:new FormData(form)})
    .then(r=>r.json()).then(data=>{
        if(data.success){bootstrap.Modal.getInstance(document.getElementById('recordPaymentModal')).hide();loadOutstandingFees();}
        else alert('Error: '+(data.message||'Failed to record payment'));
    }).catch(()=>alert('Error: Failed to record payment'));
}
function number_format(num){return new Intl.NumberFormat('en-US',{maximumFractionDigits:0}).format(Number(num||0));}
function escapeQuotes(value){return String(value||'').replace(/\\/g,'\\\\').replace(/'/g,"\\'").replace(/"/g,'&quot;');}
</script>
@endsection
