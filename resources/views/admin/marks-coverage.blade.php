@extends('admin.layout')

@section('title', 'Marks Coverage Report')

@section('styles')
<style>
.coverage-page{--cv-primary:#315d4d;--cv-dark:#24483b;--cv-ink:#1f3028;--cv-muted:#718078;--cv-border:#dde5df;padding:24px}
.coverage-hero,.coverage-panel,.coverage-filter,.coverage-stat{background:#fff;border:1px solid var(--cv-border);border-radius:16px;box-shadow:0 10px 30px rgba(27,59,45,.07)}
.coverage-hero{min-height:150px;margin-bottom:20px;overflow:hidden;color:#fff;background:radial-gradient(circle at 82% 20%,rgba(211,168,79,.18),transparent 22%),linear-gradient(135deg,#172f27 0%,#315d4d 72%,#3d765f 100%);display:flex;align-items:center;justify-content:space-between;padding:28px 32px;position:relative}
.coverage-hero:after{content:"";position:absolute;right:-55px;bottom:-95px;width:230px;height:230px;border:34px solid rgba(255,255,255,.055);border-radius:50%}
.coverage-hero-copy,.coverage-back{position:relative;z-index:1}
.coverage-eyebrow{margin-bottom:7px;color:#dce8e1;font-size:12px;font-weight:800;letter-spacing:.12em;text-transform:uppercase}
.coverage-hero h1{margin:0 0 7px;color:#fff;font-family:'Newsreader',serif;font-size:clamp(28px,3vw,40px);line-height:1}
.coverage-hero p{margin:0;color:#d2ded7}
.coverage-back{min-height:44px;display:inline-flex;align-items:center;gap:8px;padding:10px 16px;border:1px solid rgba(255,255,255,.28);border-radius:9px;background:rgba(255,255,255,.08);color:#fff;text-decoration:none;font-size:13px;font-weight:800}
.coverage-back:hover{background:rgba(255,255,255,.16);color:#fff}
.coverage-stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin-bottom:20px}
.coverage-stat{display:flex;align-items:center;gap:13px;padding:17px}
.coverage-stat-icon{width:44px;height:44px;display:flex;align-items:center;justify-content:center;flex:0 0 44px;border-radius:11px;background:#edf4f0;color:var(--cv-primary);font-size:17px}
.coverage-stat.warning .coverage-stat-icon{background:#fff3dc;color:#a77a25}
.coverage-stat.success .coverage-stat-icon{background:#e7f3ec;color:#34775a}
.coverage-stat.coverage .coverage-stat-icon{background:#eef1fa;color:#586a9a}
.coverage-stat strong{display:block;color:var(--cv-ink);font-size:25px;line-height:1}
.coverage-stat span{display:block;margin-top:6px;color:var(--cv-muted);font-size:12px;font-weight:700}
.coverage-filter{margin-bottom:20px;padding:18px}
.coverage-filter-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr)) 150px 150px;gap:12px;align-items:end}
.coverage-field label{display:block;margin:0 0 7px;color:var(--cv-ink);font-size:13px;font-weight:800}
.coverage-field .form-select{height:46px;border:1px solid var(--cv-border);border-radius:9px;background:#fbfcfb;color:var(--cv-ink);font-size:14px}
.coverage-field .form-select:focus{border-color:#719889;box-shadow:0 0 0 3px rgba(49,93,77,.11)}
.coverage-filter-button,.coverage-reset-button{height:46px;border-radius:9px;font-weight:800;text-decoration:none}
.coverage-filter-button{border:0;background:var(--cv-primary);color:#fff}
.coverage-filter-button:hover{background:var(--cv-dark);color:#fff}
.coverage-reset-button{display:flex;align-items:center;justify-content:center;border:1px solid var(--cv-border);background:#fff;color:#59685f}
.coverage-reset-button:hover{border-color:#b7c5bd;color:var(--cv-ink)}
.coverage-panel{overflow:hidden}
.coverage-empty{padding:54px 20px;text-align:center;color:var(--cv-muted)}
.coverage-term{border-bottom:1px solid var(--cv-border)}
.coverage-term:last-child{border-bottom:0}
.coverage-term-header{min-height:64px;display:flex;align-items:center;justify-content:space-between;padding:14px 20px;background:#fbfcfb;border-bottom:1px solid var(--cv-border)}
.coverage-term-header h2{margin:0;color:var(--cv-ink);font-size:16px;font-weight:800}
.coverage-count{height:30px;display:inline-flex;align-items:center;padding:0 10px;border-radius:999px;background:#edf3ef;color:var(--cv-primary);font-size:12px;font-weight:800}
.coverage-course{padding:18px 20px 6px}
.coverage-course-title{display:flex;align-items:center;gap:9px;margin:0 0 12px;color:var(--cv-primary);font-size:14px;font-weight:800}
.coverage-group{margin-bottom:14px;border:1px solid var(--cv-border);border-radius:12px;overflow:hidden}
.coverage-group-header{min-height:48px;display:flex;align-items:center;justify-content:space-between;padding:10px 13px;background:#f7f9f7;border-bottom:1px solid var(--cv-border)}
.coverage-group-header strong{color:var(--cv-ink);font-size:13px}
.coverage-table{margin:0;border-collapse:separate;border-spacing:0}
.coverage-table thead th{padding:10px 13px;border:0;background:#fff;color:#66756d;font-size:10px;font-weight:800;letter-spacing:.04em;text-transform:uppercase}
.coverage-table tbody td{height:58px;padding:11px 13px;border:0;border-top:1px solid #edf1ee;background:#fff;color:#405247;vertical-align:middle;font-size:13px}
.coverage-lesson-name{color:var(--cv-ink);font-weight:800}
.coverage-mark{display:inline-flex;align-items:center;gap:5px;padding:6px 8px;border-radius:7px;font-size:11px;font-weight:800;white-space:nowrap}
.coverage-mark.recorded{background:#e7f3ec;color:#34775a}
.coverage-mark.missing{background:#fdebec;color:#b54c52}
.coverage-mark.none{background:#f1f3f2;color:#7a8580}
.coverage-status{display:inline-flex;align-items:center;padding:6px 8px;border-radius:999px;font-size:11px;font-weight:800}
.coverage-status.complete{background:#dff1e7;color:#34775a}
.coverage-status.incomplete{background:#fff1cf;color:#9a7629}
.coverage-mobile-list{display:none}
@media(max-width:991px){.coverage-stats{grid-template-columns:repeat(2,minmax(0,1fr))}.coverage-filter-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:767px){
.coverage-page{padding:12px}
.coverage-hero{min-height:172px;align-items:flex-start;flex-direction:column;gap:18px;padding:24px 20px;border-radius:14px}
.coverage-back{width:100%;justify-content:center}
.coverage-stats{grid-template-columns:1fr 1fr;gap:8px}
.coverage-stat{padding:13px 10px;gap:9px}
.coverage-stat-icon{width:38px;height:38px;flex-basis:38px}
.coverage-stat strong{font-size:21px}
.coverage-filter{padding:14px}
.coverage-filter-grid{grid-template-columns:1fr}
.coverage-course{padding:14px 12px 2px}
.coverage-term-header{padding:12px 14px}
.coverage-course-title{font-size:13px}
.coverage-group-header{padding:9px 12px}
.coverage-desktop-table{display:none}
.coverage-mobile-list{display:grid;gap:8px;padding:10px;background:#f7f9f7}
.coverage-mobile-row{border:1px solid var(--cv-border);border-radius:10px;background:#fff;padding:12px}
.coverage-mobile-row h3{margin:0 0 10px;color:var(--cv-ink);font-size:14px;font-weight:800}
.coverage-mobile-meta{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:10px;color:#405247;font-size:12px}
.coverage-mobile-marks{display:flex;flex-wrap:wrap;gap:6px}
}
</style>
@endsection

@section('content')
<div class="coverage-page">
    <header class="coverage-hero">
        <div class="coverage-hero-copy">
            <div class="coverage-eyebrow">Reports &amp; Analytics</div>
            <h1>Marks Coverage Report</h1>
            <p>Review test, exam, and assignment mark completeness</p>
        </div>
        <a href="{{ route('admin.report') }}" class="coverage-back"><i class="fas fa-arrow-left"></i>Back to Reports</a>
    </header>

    <div class="coverage-stats">
        <div class="coverage-stat"><span class="coverage-stat-icon"><i class="fas fa-book-open"></i></span><div><strong>{{ $totalLessons }}</strong><span>Total Lessons</span></div></div>
        <div class="coverage-stat success"><span class="coverage-stat-icon"><i class="fas fa-circle-check"></i></span><div><strong>{{ $lessonsWithMarks }}</strong><span>With Marks</span></div></div>
        <div class="coverage-stat warning"><span class="coverage-stat-icon"><i class="fas fa-circle-exclamation"></i></span><div><strong>{{ $lessonsMissingMarks }}</strong><span>Missing Marks</span></div></div>
        <div class="coverage-stat coverage"><span class="coverage-stat-icon"><i class="fas fa-percent"></i></span><div><strong>{{ $coveragePercentage }}%</strong><span>Coverage</span></div></div>
    </div>

    <div class="coverage-filter">
        <form method="GET" action="{{ route('admin.marks-coverage') }}">
            <div class="coverage-filter-grid">
                <div class="coverage-field"><label for="branch_id">Branch</label><select name="branch_id" id="branch_id" class="form-select"><option value="">All branches</option>@foreach($branches as $branch)<option value="{{ $branch->id }}" @selected($branchId == $branch->id)>{{ $branch->name }}</option>@endforeach</select></div>
                <div class="coverage-field"><label for="course_id">Course</label><select name="course_id" id="course_id" class="form-select"><option value="">All courses</option>@foreach($courses as $course)<option value="{{ $course->id }}" @selected($courseId == $course->id)>{{ $course->course_name }}</option>@endforeach</select></div>
                <div class="coverage-field"><label for="academic_year_id">Academic Year</label><select name="academic_year_id" id="academic_year_id" class="form-select"><option value="">All years</option>@foreach($academicYears as $year)<option value="{{ $year->id }}" @selected($academicYearId == $year->id)>{{ $year->year }}</option>@endforeach</select></div>
                <div class="coverage-field"><label for="term_id">Term</label><select name="term_id" id="term_id" class="form-select"><option value="">All terms</option>@foreach($terms as $term)<option value="{{ $term->id }}" @selected($termId == $term->id)>{{ $term->name }} ({{ $term->academicYear->year ?? '' }})</option>@endforeach</select></div>
                <button type="submit" class="coverage-filter-button"><i class="fas fa-sliders me-2"></i>Apply Filters</button>
                <a href="{{ route('admin.marks-coverage') }}" class="coverage-reset-button"><i class="fas fa-arrow-rotate-left me-2"></i>Reset</a>
            </div>
        </form>
    </div>

    <section class="coverage-panel">
        @if(empty($coverageData))
            <div class="coverage-empty"><i class="fas fa-chart-column fs-3 d-block mb-2"></i>No coverage data found for the selected filters.</div>
        @else
            @foreach($coverageData as $termData)
                <div class="coverage-term">
                    <div class="coverage-term-header">
                        <h2><i class="fas fa-calendar-days me-2 text-success"></i>{{ $termData['term']->name }} <span class="text-muted fw-normal">/ {{ $termData['term']->academicYear->year ?? 'Unknown year' }}</span></h2>
                        @php $termLessonCount = collect($termData['courses'])->sum(fn($course) => collect($course['branches'])->sum(fn($branch) => count($branch['lessons']))); @endphp
                        <span class="coverage-count">{{ $termLessonCount }} lessons</span>
                    </div>
                    @foreach($termData['courses'] as $courseData)
                        <div class="coverage-course">
                            <h3 class="coverage-course-title"><i class="fas fa-graduation-cap"></i>{{ $courseData['course']->course_name }}</h3>
                            @foreach($courseData['branches'] as $branchData)
                                <div class="coverage-group">
                                    <div class="coverage-group-header"><strong><i class="fas fa-building-columns me-2 text-success"></i>{{ $branchData['branch']->name }}</strong><span class="coverage-count">{{ count($branchData['lessons']) }} lessons</span></div>
                                    <div class="coverage-desktop-table">
                                        <div class="table-responsive">
                                            <table class="table coverage-table">
                                                <thead><tr><th>Lesson</th><th>Teacher</th><th>Students</th><th>Test Marks</th><th>Exam Marks</th><th>Assignment Marks</th><th>Status</th></tr></thead>
                                                <tbody>
                                                    @foreach($branchData['lessons'] as $lessonData)
                                                        @php $teacherNames = collect($lessonData['teachers'])->pluck('teacher_name')->filter()->implode(', '); @endphp
                                                        <tr>
                                                            <td><span class="coverage-lesson-name">{{ $lessonData['lesson']->title }}</span></td>
                                                            <td>{{ $teacherNames ?: 'Unassigned' }}</td>
                                                            <td>{{ $lessonData['student_count'] }}</td>
                                                            <td><span class="coverage-mark {{ $lessonData['has_test_marks'] ? 'recorded' : 'missing' }}"><i class="fas fa-{{ $lessonData['has_test_marks'] ? 'check' : 'xmark' }}"></i>{{ $lessonData['has_test_marks'] ? 'Recorded' : 'Missing' }}</span></td>
                                                            <td><span class="coverage-mark {{ $lessonData['has_exam_marks'] ? 'recorded' : 'missing' }}"><i class="fas fa-{{ $lessonData['has_exam_marks'] ? 'check' : 'xmark' }}"></i>{{ $lessonData['has_exam_marks'] ? 'Recorded' : 'Missing' }}</span></td>
                                                            <td><span class="coverage-mark {{ $lessonData['has_assignment_marks'] ? 'recorded' : 'none' }}"><i class="fas fa-{{ $lessonData['has_assignment_marks'] ? 'check' : 'minus' }}"></i>{{ $lessonData['has_assignment_marks'] ? 'Recorded' : 'None' }}</span></td>
                                                            <td><span class="coverage-status {{ $lessonData['status'] === 'recorded' ? 'complete' : 'incomplete' }}">{{ $lessonData['status'] === 'recorded' ? 'Complete' : 'Incomplete' }}</span></td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="coverage-mobile-list">
                                        @foreach($branchData['lessons'] as $lessonData)
                                            @php $teacherNames = collect($lessonData['teachers'])->pluck('teacher_name')->filter()->implode(', '); @endphp
                                            <article class="coverage-mobile-row">
                                                <h3>{{ $lessonData['lesson']->title }}</h3>
                                                <div class="coverage-mobile-meta"><div><span class="text-muted d-block">Teacher</span>{{ $teacherNames ?: 'Unassigned' }}</div><div><span class="text-muted d-block">Students</span>{{ $lessonData['student_count'] }}</div></div>
                                                <div class="coverage-mobile-marks">
                                                    <span class="coverage-mark {{ $lessonData['has_test_marks'] ? 'recorded' : 'missing' }}"><i class="fas fa-{{ $lessonData['has_test_marks'] ? 'check' : 'xmark' }}"></i>Test {{ $lessonData['has_test_marks'] ? 'recorded' : 'missing' }}</span>
                                                    <span class="coverage-mark {{ $lessonData['has_exam_marks'] ? 'recorded' : 'missing' }}"><i class="fas fa-{{ $lessonData['has_exam_marks'] ? 'check' : 'xmark' }}"></i>Exam {{ $lessonData['has_exam_marks'] ? 'recorded' : 'missing' }}</span>
                                                    <span class="coverage-status {{ $lessonData['status'] === 'recorded' ? 'complete' : 'incomplete' }}">{{ $lessonData['status'] === 'recorded' ? 'Complete' : 'Incomplete' }}</span>
                                                </div>
                                            </article>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            @endforeach
        @endif
    </section>
</div>
@endsection
