{{-- filepath: resources/views/teacher/dashboard.blade.php --}}
@extends('teacher.layout')

@section('content')
<style>
    :root {
        --primary: #1e40af;
        --primary-light: #3b82f6;
        --text-primary: #1e293b;
        --text-secondary: #64748b;
        --border-color: #e2e8f0;
        --bg-card: #ffffff;
        --bg-hover: #f8fafc;
        --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        --radius-md: 8px;
        --radius-lg: 12px;
    }

    .dashboard-wrapper {
        width: 100%;
        min-width: 0;
        padding: 1.5rem;
        max-width: 1400px;
        margin: 0 auto;
    }

    .welcome-section {
        margin-bottom: 2rem;
    }

    .welcome-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 0.375rem;
    }

    .welcome-subtitle {
        font-size: 0.9375rem;
        color: var(--text-secondary);
        margin: 0;
    }

    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        align-items: stretch;
        gap: 1.25rem;
        width: 100%;
    }

    .dashboard-card {
        min-width: 0;
        background: var(--bg-card);
        border: 1px solid var(--border-color);
        border-radius: var(--radius-lg);
        padding: 1.25rem;
        box-shadow: var(--shadow-sm);
        transition: all 0.2s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .dashboard-card:hover {
        box-shadow: var(--shadow-md);
        transform: translateY(-2px);
        border-color: var(--primary-light);
    }

    .card-icon {
        width: 48px;
        height: 48px;
        border-radius: var(--radius-md);
        background: var(--bg-hover);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1rem;
        font-size: 1.5rem;
        color: var(--primary);
    }

    .card-title {
        font-size: 1rem;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 0.5rem;
    }

    .card-description {
        font-size: 0.875rem;
        color: var(--text-secondary);
        line-height: 1.5;
        margin-bottom: 1rem;
        flex-grow: 1;
    }

    .card-action {
        display: flex;
        flex-wrap: wrap;
        gap: 0.625rem;
        margin-top: auto;
    }

    .btn-card {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        padding: 0.625rem 1rem;
        border-radius: var(--radius-md);
        font-size: 0.875rem;
        font-weight: 500;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: all 0.2s ease;
        min-height: 40px;
        max-width: 100%;
        white-space: normal;
        text-align: center;
    }

    .btn-card-primary {
        background: var(--primary);
        color: #fff;
    }

    .btn-card-primary:hover {
        background: var(--primary-light);
        color: #fff;
        transform: translateY(-1px);
    }

    .btn-card-outline {
        background: transparent;
        color: var(--primary);
        border: 1px solid var(--primary);
    }

    .btn-card-outline:hover {
        background: var(--primary);
        color: #fff;
    }

    /* Salary card special styling */
    .salary-value {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--primary);
        margin: 0.5rem 0;
    }

    @media (min-width: 1500px) {
        .dashboard-grid {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }
    }

    @media (max-width: 1199.98px) {
        .dashboard-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .welcome-title {
            font-size: 1.25rem;
        }

        .welcome-subtitle {
            font-size: 0.875rem;
        }

        .dashboard-card {
            padding: 1rem;
        }

        .card-icon {
            width: 40px;
            height: 40px;
            font-size: 1.25rem;
            margin-bottom: 0.75rem;
        }

        .card-title {
            font-size: 0.9375rem;
        }

        .card-description {
            font-size: 0.8125rem;
        }
    }

    @media (max-width: 575.98px) {
        .dashboard-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="dashboard-wrapper">
    @include('partials.academic-year-banner')

    <div class="welcome-section">
        <h1 class="welcome-title">Welcome, {{ Auth::guard('teacher')->user()->teacher_name ?? 'Teacher' }}!</h1>
        <p class="welcome-subtitle">Manage your classes, exams, and resources from one place.</p>
    </div>

    <section class="teacher-workload" aria-label="Teaching workload counts">
        <article>
            <span>Assigned courses</span>
            <strong>{{ number_format($courses->count()) }}</strong>
            <small>Courses in {{ $selectedAcademicYear->year ?? 'all academic years' }}</small>
        </article>
        <article>
            <span>Enrolled students</span>
            <strong>{{ number_format($assignedStudentCount ?? 0) }}</strong>
            <small>Students enrolled in your assigned courses</small>
        </article>
    </section>

    <div class="dashboard-grid">
        <!-- Marks Card -->
        <div class="dashboard-card">
            <div class="card-icon">
                <i class="bi bi-clipboard-check"></i>
            </div>

            <style>
                .teacher-workload { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .85rem; margin: 0 0 1.25rem; }
                .teacher-workload article { min-width: 0; padding: 1rem 1.1rem; border: 1px solid #dfe8e4; border-radius: 12px; background: linear-gradient(120deg, #fff, #f3f8f6); box-shadow: 0 4px 14px rgba(18,59,69,.04); }
                .teacher-workload span, .teacher-workload strong, .teacher-workload small { display: block; }
                .teacher-workload span { color: #647b82; font-size: .72rem; font-weight: 750; }
                .teacher-workload strong { margin-top: .2rem; color: #123b45; font-size: 1.55rem; line-height: 1.2; }
                .teacher-workload small { margin-top: .2rem; color: #7a8a8e; font-size: .66rem; }
                @media (max-width: 520px) { .teacher-workload { grid-template-columns: 1fr; } }
            </style>
            <h3 class="card-title">Marks</h3>
            <p class="card-description">Insert or view student marks for your assigned courses.</p>
            <div class="card-action">
                <a href="{{ route('teacher.marks.index') }}" class="btn-card btn-card-primary">
                    <i class="bi bi-pencil-square"></i> Manage Marks
                </a>
            </div>
        </div>

        <!-- Exams Card -->
        <div class="dashboard-card">
            <div class="card-icon">
                <i class="bi bi-clipboard-data"></i>
            </div>
            <h3 class="card-title">Exams</h3>
            <p class="card-description">View and manage examinations for your courses.</p>
            <div class="card-action">
                <a href="{{ route('teacher.exams.index') }}" class="btn-card btn-card-primary">
                    <i class="bi bi-list-ul"></i> View Exams
                </a>
            </div>
        </div>

        <!-- Resources Card -->
        <div class="dashboard-card">
            <div class="card-icon">
                <i class="bi bi-cloud-upload"></i>
            </div>
            <h3 class="card-title">Study Resources</h3>
            <p class="card-description">Upload documents, videos, and YouTube links for students.</p>
            <div class="card-action">
                <a href="{{ route('teacher.resources.create') }}" class="btn-card btn-card-primary">
                    <i class="bi bi-upload"></i> Upload Resource
                </a>
            </div>
        </div>

        <!-- Live Classes Card -->
        <div class="dashboard-card">
            <div class="card-icon">
                <i class="bi bi-camera-video"></i>
            </div>
            <h3 class="card-title">Live Classes</h3>
            <p class="card-description">Manage and join your scheduled live classes.</p>
            <div class="card-action">
                <a href="{{ route('teacher.live-classes.index') }}" class="btn-card btn-card-primary">
                    <i class="bi bi-play-circle"></i> Live Classes
                </a>
            </div>
        </div>

        <!-- Courses Card -->
        <div class="dashboard-card">
            <div class="card-icon">
                <i class="bi bi-book"></i>
            </div>
            <h3 class="card-title">Courses</h3>
            <p class="card-description">View your assigned courses and student details.</p>
            <div class="card-action">
                <a href="{{ route('teacher.courses.details') }}" class="btn-card btn-card-primary">
                    <i class="bi bi-info-circle"></i> View Courses
                </a>
            </div>
        </div>

        <!-- Question Banks Card -->
        <div class="dashboard-card">
            <div class="card-icon">
                <i class="bi bi-question-circle"></i>
            </div>
            <h3 class="card-title">Question Banks</h3>
            <p class="card-description">Import and manage questions for your examinations.</p>
            <div class="card-action">
                <a href="{{ route('teacher.question-banks.index') }}" class="btn-card btn-card-primary">
                    <i class="bi bi-database"></i> Manage Banks
                </a>
            </div>
        </div>

        <!-- Lesson Units Card -->
        <div class="dashboard-card">
            <div class="card-icon">
                <i class="bi bi-book-half"></i>
            </div>
            <h3 class="card-title">Lesson Units</h3>
            <p class="card-description">Upload and manage lesson units for your courses.</p>
            <div class="card-action">
                <a href="{{ route('teacher.lesson-units.index') }}" class="btn-card btn-card-primary">
                    <i class="bi bi-folder-open"></i> Manage Units
                </a>
            </div>
        </div>

        <!-- Timetables Card -->
        <div class="dashboard-card">
            <div class="card-icon">
                <i class="bi bi-calendar2-week"></i>
            </div>
            <h3 class="card-title">My Timetables</h3>
            <p class="card-description">View your weekly schedule and class sessions.</p>
            <div class="card-action">
                <a href="{{ route('teacher.timetables.index') }}" class="btn-card btn-card-primary">
                    <i class="bi bi-calendar"></i> View Schedule
                </a>
            </div>
        </div>

        <!-- Salary Card -->
        <div class="dashboard-card">
            <div class="card-icon">
                <i class="bi bi-cash-coin"></i>
            </div>
            <h3 class="card-title">Salary</h3>
            <div class="salary-value" id="salaryAmount" style="display:none;">
                {{ Auth::guard('teacher')->user()->salary ?? 'N/A' }}
            </div>
            <div class="salary-value" id="salaryHidden">******</div>
            <p class="card-description">
                Payment Period: <strong>{{ ucfirst(Auth::guard('teacher')->user()->payment_period ?? 'monthly') }}</strong>
            </p>
            <div class="card-action">
                <button class="btn-card btn-card-outline" id="showSalaryBtn">
                    <i class="bi bi-eye"></i> Show Salary
                </button>
                <button class="btn-card btn-card-outline" onclick="requestAdvance()">
                    <i class="bi bi-arrow-up-circle"></i> Request Advance
                </button>
            </div>
        </div>

        <!-- Pending Payments Card -->
        <div class="dashboard-card">
            <div class="card-icon">
                <i class="bi bi-wallet2"></i>
            </div>
            <h3 class="card-title">Pending Payments</h3>
            <div class="salary-value" id="pendingPaymentsAmount">Loading...</div>
            <p class="card-description">View your pending payments from approved work.</p>
            <div class="card-action">
                <button class="btn-card btn-card-outline" id="showPaymentsBtn">
                    <i class="bi bi-eye"></i> Show Details
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('showSalaryBtn').addEventListener('click', function() {
    document.getElementById('salaryAmount').style.display = 'block';
    document.getElementById('salaryHidden').style.display = 'none';
    this.style.display = 'none';
});

function requestAdvance() {
    alert('Advance request feature coming soon!');
}

// Load pending payments
async function loadPendingPayments() {
    try {
        const response = await fetch('{{ route('teacher.payments.index') }}');
        const data = await response.json();
        
        const pendingAmount = data.remaining || 0;
        const totalAmount = data.total_amount || 0;
        const paidAmount = data.total_paid || 0;
        const count = data.count || 0;
        
        document.getElementById('pendingPaymentsAmount').textContent = 'RWF ' + pendingAmount.toLocaleString();
        
        // Update card description with period info
        const paymentPeriod = '{{ Auth::guard('teacher')->user()->payment_period ?? 'monthly' }}';
        const periodText = paymentPeriod === 'hourly' ? 'Earned but unpaid (hourly)' : 'Approved but unpaid';
        
        document.getElementById('showPaymentsBtn').addEventListener('click', function() {
            alert(`Payment Period: ${paymentPeriod}\nTotal Earned: RWF ${totalAmount.toLocaleString()}\nPaid: RWF ${paidAmount.toLocaleString()}\nRemaining Balance: RWF ${pendingAmount.toLocaleString()}\nPending Records: ${count}`);
        });
    } catch (error) {
        console.error('Error loading pending payments:', error);
        document.getElementById('pendingPaymentsAmount').textContent = 'RWF 0';
    }
}

document.addEventListener('DOMContentLoaded', function() {
    loadPendingPayments();
});
</script>
@endsection
