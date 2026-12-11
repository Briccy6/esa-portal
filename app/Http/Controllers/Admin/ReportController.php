<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Staff;
use App\Models\Teacher;
use App\Models\Student;
use App\Models\StudentTransaction;
use App\Models\TeacherDaily;
use App\Models\Expense;
use App\Models\Attendance;
use App\Models\Lesson;
use App\Models\Term;
use App\Models\AcademicYear;
use App\Models\Course;
use App\Models\Branch;
use App\Models\Mark;
use App\Models\LessonBranchCourse;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ExpensesExport;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $adminCount = Admin::count();
        $staffCount = Staff::count();
        $teacherCount = Teacher::count();
        $studentCount = Student::count();
        $paymentTotal = StudentTransaction::sum('amount');

        // Load all terms with academic years for the filter
        $terms = Term::with('academicYear')->orderBy('start_date', 'desc')->get();

        // Student Reports
        $students = Student::with(['course', 'branch'])->latest()->take(10)->get();

        // Teacher Dailies
        $totalDailies = TeacherDaily::count();
        $recentDailies = TeacherDaily::latest()->take(5)->get();

        $from = $request->input('from', \Carbon\Carbon::now()->startOfMonth()->toDateString());
        $to = $request->input('to', \Carbon\Carbon::now()->toDateString());

        // Get selected terms
        $selectedTerms = $request->input('terms', []);
        
        // Apply term filtering if terms are selected
        $termDateRange = null;
        if (!empty($selectedTerms)) {
            $termsData = Term::whereIn('id', $selectedTerms)->get();
            if ($termsData->isNotEmpty()) {
                $minStartDate = $termsData->min('start_date');
                $maxEndDate = $termsData->max('end_date');
                $termDateRange = [
                    'from' => $minStartDate,
                    'to' => $maxEndDate
                ];
            }
        }

        // Use term date range if available, otherwise use form dates
        $queryFrom = $termDateRange ? $termDateRange['from'] : $from;
        $queryTo = $termDateRange ? $termDateRange['to'] : $to;

        // Expenses filtered by date range or terms
        $expensesQuery = Expense::with(['paid_by_staff', 'paid_by_staff.branches']);
        if ($termDateRange) {
            $expensesQuery->whereBetween('expense_date', [$queryFrom, $queryTo]);
        } else {
            $expensesQuery->whereBetween('expense_date', [$queryFrom, $queryTo]);
        }
        $expenses = $expensesQuery->latest()->paginate(20);
        $expenseTotal = $expensesQuery->sum('amount');

        // Attendance by day or range
        $attendanceRecords = Attendance::whereBetween('date', [$queryFrom, $queryTo])->get();

        // Number of hours studied by day
        $hoursByDay = TeacherDaily::selectRaw('date, SUM(hours_studied) as total_hours')
            ->whereBetween('date', [$queryFrom, $queryTo])
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->get();

        // Lessons and activities studied
        $lessonsStudied = TeacherDaily::with(['lesson:id,title', 'course:id,course_name'])
            ->whereBetween('date', [$queryFrom, $queryTo])
            ->get();

        // Transactions and Dailies for the given date range
        $transactions = StudentTransaction::with(['student'])
            ->whereBetween('created_at', [$queryFrom, $queryTo])
            ->latest()
            ->paginate(20);

        $dailies = TeacherDaily::with(['teacher', 'course'])
            ->whereBetween('date', [$queryFrom, $queryTo])
            ->latest()
            ->paginate(20);

        // Pass all variables to the view
        return view('admin.report', compact(
            'adminCount',
            'staffCount',
            'teacherCount',
            'studentCount',
            'paymentTotal',
            'students',
            'totalDailies',
            'recentDailies',
            'expenses',
            'expenseTotal',
            'attendanceRecords',
            'from',
            'to',
            'hoursByDay',
            'lessonsStudied',
            'transactions',
            'dailies',
            'terms'
        ));
    }

    public function exportExpenses(Request $request)
    {
        $from = $request->input('from', \Carbon\Carbon::now()->startOfMonth()->toDateString());
        $to = $request->input('to', \Carbon\Carbon::now()->toDateString());
        
        // Get selected terms
        $selectedTerms = $request->input('terms', []);
        
        // Apply term filtering if terms are selected
        if (!empty($selectedTerms)) {
            $termsData = Term::whereIn('id', $selectedTerms)->get();
            if ($termsData->isNotEmpty()) {
                $from = $termsData->min('start_date');
                $to = $termsData->max('end_date');
            }
        }
        
        return Excel::download(new ExpensesExport($from, $to), 'expenses-report.xlsx');
    }

    /**
     * Marks Coverage Report - Shows which lessons have marks recorded and which are missing
     */
    public function marksCoverage(Request $request)
    {
        $branchId = $request->get('branch_id');
        $courseId = $request->get('course_id');
        $termId = $request->get('term_id');
        $academicYearId = $request->get('academic_year_id');

        // Get filters
        $branches = Branch::orderBy('name')->get();
        $courses = Course::orderBy('course_name')->get();
        $terms = Term::with('academicYear')->orderBy('start_date', 'desc')->get();
        $academicYears = AcademicYear::orderBy('year', 'desc')->get();

        // Get all lesson assignments (course-branch-lesson combinations)
        $lessonAssignments = LessonBranchCourse::with(['lesson', 'course', 'branch'])
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->when($courseId, fn($q) => $q->where('course_id', $courseId))
            ->orderBy('branch_id')
            ->orderBy('course_id')
            ->orderBy('lesson_id')
            ->get();

        // Filter by term if selected - lessons belong to terms through lesson_term pivot
        if ($termId) {
            $lessonAssignments = $lessonAssignments->filter(function ($assignment) use ($termId) {
                // Check if this lesson is assigned to the selected term
                return \DB::table('lesson_term')
                    ->where('lesson_id', $assignment->lesson_id)
                    ->where('term_id', $termId)
                    ->exists();
            });
        }

        // Get all teacher IDs
        $teacherIds = $lessonAssignments->pluck('teacher_id')->filter()->unique();
        $teachers = Teacher::whereIn('id', $teacherIds)->get()->keyBy('id');

        // Group assignments by lesson+course+branch and collect all teachers
        $groupedAssignments = [];
        foreach ($lessonAssignments as $assignment) {
            $key = $assignment->lesson_id . '-' . $assignment->course_id . '-' . $assignment->branch_id;
            if (!isset($groupedAssignments[$key])) {
                $groupedAssignments[$key] = [
                    'assignment' => $assignment,
                    'teachers' => []
                ];
            }
            // Add teacher if exists
            if ($assignment->teacher_id && isset($teachers[$assignment->teacher_id])) {
                $groupedAssignments[$key]['teachers'][] = $teachers[$assignment->teacher_id];
            }
        }

        // Group by term, then by course, then by branch, then by lesson
        $coverageData = [];

        foreach ($groupedAssignments as $key => $data) {
            $assignment = $data['assignment'];
            $teachers = $data['teachers'];
            
            $lesson = $assignment->lesson;
            $course = $assignment->course;
            $branch = $assignment->branch;

            if (!$lesson || !$course || !$branch) {
                continue;
            }

            // For each term, check if marks exist
            $termsToCheck = $termId ? [$termId] : $terms->pluck('id')->toArray();

            foreach ($termsToCheck as $currentTermId) {
                $term = $terms->firstWhere('id', $currentTermId);
                if (!$term) continue;

                // Skip if academic year filter is set and doesn't match
                if ($academicYearId && $term->academic_year_id != $academicYearId) {
                    continue;
                }

                $termKey = $term->academic_year_id . '-' . $currentTermId;
                $courseKey = $course->id;
                $branchKey = $branch->id;
                $lessonKey = $lesson->id;

                // Check for marks in this term for this lesson/course/branch
                $testMarks = Mark::where('lesson_id', $lesson->id)
                    ->where('course_id', $course->id)
                    ->where('branch_id', $branch->id)
                    ->where('term_id', $currentTermId)
                    ->where('assessment_type', 'test')
                    ->whereNull('requested_deletion_at') // Exclude pending deletions
                    ->exists();

                $examMarks = Mark::where('lesson_id', $lesson->id)
                    ->where('course_id', $course->id)
                    ->where('branch_id', $branch->id)
                    ->where('term_id', $currentTermId)
                    ->where('assessment_type', 'exam')
                    ->whereNull('requested_deletion_at')
                    ->exists();

                $assignmentMarks = Mark::where('lesson_id', $lesson->id)
                    ->where('course_id', $course->id)
                    ->where('branch_id', $branch->id)
                    ->where('term_id', $currentTermId)
                    ->where('assessment_type', 'assignment')
                    ->whereNull('requested_deletion_at')
                    ->exists();

                // Count students in this course/branch/term
                $studentCount = Student::where('course_id', $course->id)
                    ->where('branch_id', $branch->id)
                    ->where('academic_year_id', $term->academic_year_id)
                    ->count();

                // Build the data structure
                if (!isset($coverageData[$termKey])) {
                    $coverageData[$termKey] = [
                        'term' => $term,
                        'courses' => []
                    ];
                }

                if (!isset($coverageData[$termKey]['courses'][$courseKey])) {
                    $coverageData[$termKey]['courses'][$courseKey] = [
                        'course' => $course,
                        'branches' => []
                    ];
                }

                if (!isset($coverageData[$termKey]['courses'][$courseKey]['branches'][$branchKey])) {
                    $coverageData[$termKey]['courses'][$courseKey]['branches'][$branchKey] = [
                        'branch' => $branch,
                        'lessons' => []
                    ];
                }

                $coverageData[$termKey]['courses'][$courseKey]['branches'][$branchKey]['lessons'][$lessonKey] = [
                    'lesson' => $lesson,
                    'teachers' => $teachers,
                    'has_test_marks' => $testMarks,
                    'has_exam_marks' => $examMarks,
                    'has_assignment_marks' => $assignmentMarks,
                    'student_count' => $studentCount,
                    'status' => ($testMarks || $examMarks || $assignmentMarks) ? 'recorded' : 'missing'
                ];
            }
        }

        // Calculate statistics
        $totalLessons = 0;
        $lessonsWithMarks = 0;
        $lessonsMissingMarks = 0;

        foreach ($coverageData as $termData) {
            foreach ($termData['courses'] as $courseData) {
                foreach ($courseData['branches'] as $branchData) {
                    foreach ($branchData['lessons'] as $lessonData) {
                        $totalLessons++;
                        if ($lessonData['status'] === 'recorded') {
                            $lessonsWithMarks++;
                        } else {
                            $lessonsMissingMarks++;
                        }
                    }
                }
            }
        }

        $coveragePercentage = $totalLessons > 0 ? round(($lessonsWithMarks / $totalLessons) * 100, 1) : 0;

        return view('admin.marks-coverage', compact(
            'coverageData',
            'branches',
            'courses',
            'terms',
            'academicYears',
            'branchId',
            'courseId',
            'termId',
            'academicYearId',
            'totalLessons',
            'lessonsWithMarks',
            'lessonsMissingMarks',
            'coveragePercentage'
        ));
    }
}