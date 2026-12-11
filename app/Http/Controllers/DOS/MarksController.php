<?php

namespace App\Http\Controllers\DOS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Branch;
use App\Models\Exam;
use App\Models\Mark;
use App\Models\Student;
use App\Models\Lesson;
use App\Models\Grade;
use App\Models\LessonBranchCourse;
use App\Models\Term;
use App\Support\AssessmentMarkMath;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MarksController extends Controller
{
    public function index(Request $request)
    {
        $courses = Course::query()->select('id', 'course_name')->get();
        $branches = Branch::query()->select('id', 'name')->get();
        $exams = Exam::query()->select('id', 'title')->get();
        $lessons = Lesson::query()->select('id', 'title')->get();
        $terms = Term::query()->select('id', 'name')->orderBy('name')->get();
        
        // Get marks and group them by lesson and date
        $query = Mark::query()
            ->select([
                'id',
                'student_id',
                'course_id',
                'branch_id',
                'exam_id',
                'lesson_id',
                'assignment_id',
                'term_id',
                'assessment_type',
                'test_date',
                'exam_date',
                'value',
                'marks_out_of',
            ])
            ->with([
                'student:id,full_name,reg_number',
                'course:id,course_name',
                'branch:id,name',
                'lesson:id,title',
                'term:id,name',
                'exam:id,title',
                'assignment:id,title,due_at',
            ])
            ->when($request->course_id, fn($q) => $q->where('course_id', $request->course_id))
            ->when($request->branch_id, fn($q) => $q->where('branch_id', $request->branch_id))
            ->when($request->exam_id, fn($q) => $q->where('exam_id', $request->exam_id))
            ->when($request->lesson_id, fn($q) => $q->where('lesson_id', $request->lesson_id))
            ->when($request->term_id, fn($q) => $q->where('term_id', $request->term_id))
            ->when($request->assessment_type, fn($q) => $q->where('assessment_type', $request->assessment_type))
            ->when($request->student_search, function($q) use ($request) {
                $q->whereHas('student', function($q2) use ($request) {
                    $q2->where('full_name', 'like', '%'.$request->student_search.'%')
                       ->orWhere('id', $request->student_search);
                });
            })
            ->orderBy('course_id')
            ->orderBy('term_id')
            ->orderBy('lesson_id')
            ->orderBy('test_date')
            ->orderBy('student_id');

        $allMarks = $query->get();
        $markSessions = $allMarks
            ->groupBy(function (Mark $mark) {
                $assessmentSession = match ($mark->assessment_type) {
                    'test' => ['test_date' => $mark->test_date],
                    'exam' => $mark->exam_id
                        ? ['exam_id' => $mark->exam_id]
                        : ['exam_date' => $mark->exam_date],
                    'assignment' => $mark->assignment_id
                        ? ['assignment_id' => $mark->assignment_id]
                        : ['test_date' => $mark->test_date, 'exam_date' => $mark->exam_date],
                    default => [
                        'test_date' => $mark->test_date,
                        'exam_date' => $mark->exam_date,
                        'exam_id' => $mark->exam_id,
                        'assignment_id' => $mark->assignment_id,
                    ],
                };

                return serialize([
                    $mark->course_id,
                    $mark->branch_id,
                    $mark->term_id,
                    $mark->lesson_id,
                    $mark->assessment_type,
                    $assessmentSession,
                ]);
            })
            ->map(function ($marks) {
                $representative = $marks->first();
                $date = match ($representative->assessment_type) {
                    'test' => $representative->test_date,
                    'exam' => $representative->exam_date,
                    'assignment' => $representative->assignment?->due_at?->toDateString()
                        ?? $representative->test_date
                        ?? $representative->exam_date,
                    default => $representative->test_date ?? $representative->exam_date,
                };

                return [
                    'representative' => $representative,
                    'marks' => $marks->values(),
                    'date' => $date,
                    'average' => round((float) $marks->avg(
                        fn (Mark $mark) => $mark->normalized_value
                    ), 1),
                ];
            })
            ->values();

        $stats = [
            'total_marks' => $allMarks->count(),
            'exam_marks' => $allMarks->where('assessment_type', 'exam')->count(),
            'test_marks' => $allMarks->whereIn('assessment_type', ['test', 'assignment'])->count(),
            'average_score' => $allMarks->avg('value'),
            'highest_score' => $allMarks->max('value'),
            'lowest_score' => $allMarks->min('value'),
            'assignment_marks' => $allMarks->where('assessment_type', 'assignment')->count(),
        ];

        return view('staff.marks.index', compact(
            'markSessions',
            'courses',
            'branches',
            'exams',
            'lessons',
            'terms',
            'stats'
        ));
    }

    public function show($id)
    {
        $mark = Mark::with(['student.course', 'student.branch', 'student.academicYear', 'course', 'branch', 'exam', 'lesson', 'grade', 'term'])->findOrFail($id);

        $teacherAssignment = LessonBranchCourse::with('teacher')
            ->where('lesson_id', $mark->lesson_id)
            ->where('branch_id', $mark->branch_id)
            ->where('course_id', $mark->course_id)
            ->first();

        $teacherName = $teacherAssignment?->teacher?->name ?? 'Unassigned';

        $sessionMarksQuery = Mark::with(['student', 'lesson', 'term', 'assignment'])
            ->where('course_id', $mark->course_id)
            ->where('branch_id', $mark->branch_id)
            ->where('assessment_type', $mark->assessment_type);

        if ($mark->lesson_id) {
            $sessionMarksQuery->where('lesson_id', $mark->lesson_id);
        } else {
            $sessionMarksQuery->whereNull('lesson_id');
        }

        if ($mark->term_id) {
            $sessionMarksQuery->where('term_id', $mark->term_id);
        } else {
            $sessionMarksQuery->whereNull('term_id');
        }

        if ($mark->assessment_type === 'test') {
            $this->whereNullableDate($sessionMarksQuery, 'test_date', $mark->test_date);
        } elseif ($mark->assessment_type === 'assignment') {
            if ($mark->assignment_id) {
                $sessionMarksQuery->where('assignment_id', $mark->assignment_id);
            } else {
                $sessionMarksQuery->whereNull('assignment_id');
                $this->whereNullableDate($sessionMarksQuery, 'test_date', $mark->test_date);
                $this->whereNullableDate($sessionMarksQuery, 'exam_date', $mark->exam_date);
            }
        } elseif ($mark->exam_id) {
            $sessionMarksQuery->where('exam_id', $mark->exam_id);
        } else {
            $sessionMarksQuery->whereNull('exam_id');
            $this->whereNullableDate($sessionMarksQuery, 'exam_date', $mark->exam_date);
        }

        $sessionMarks = $sessionMarksQuery->orderBy('student_id')->get();

        $availableLessons = LessonBranchCourse::with(['lesson', 'teacher'])
            ->where('course_id', $mark->course_id)
            ->where('branch_id', $mark->branch_id)
            ->get();

        $terms = Term::orderBy('name')->get();

        return view('staff.marks.show', compact('mark', 'sessionMarks', 'teacherName', 'availableLessons', 'terms'));
    }

    public function destroy($id)
    {
        try {
            $mark = Mark::findOrFail($id);
            
            // Log the deletion for audit purposes
            \Log::info('Mark deleted by DOS', [
                'mark_id' => $mark->id,
                'student_id' => $mark->student_id,
                'student_name' => $mark->student->full_name ?? 'Unknown',
                'course_id' => $mark->course_id,
                'course_name' => $mark->course->course_name ?? 'Unknown',
                'lesson_id' => $mark->lesson_id,
                'lesson_title' => $mark->lesson->title ?? 'Unknown',
                'assessment_type' => $mark->assessment_type,
                'value' => $mark->value,
                'deleted_by' => auth('staff')->user()->id,
                'deleted_by_name' => auth('staff')->user()->name,
                'deleted_at' => now()
            ]);
            
            $mark->delete();
            
            return redirect()->route('dos.marks.index')
                ->with('success', 'Mark deleted successfully. Student: ' . ($mark->student->full_name ?? 'Unknown') . 
                    ', Course: ' . ($mark->course->course_name ?? 'Unknown') . 
                    ', Value: ' . $mark->value . 
                    ($mark->assessment_type === 'test' ? '/' . $mark->marks_out_of : ''));
                    
        } catch (\Exception $e) {
            \Log::error('Failed to delete mark', [
                'mark_id' => $id,
                'error' => $e->getMessage(),
                'deleted_by' => auth('staff')->user()->id
            ]);
            
            return redirect()->route('dos.marks.index')
                ->with('error', 'Failed to delete mark: ' . $e->getMessage());
        }
    }

    public function update(Request $request, Mark $mark)
    {
        $maximumValue = (int) ($mark->marks_out_of ?? 100);
        $data = $request->validate([
            'value' => ['required', 'integer', 'min:0', 'max:' . $maximumValue],
            'lesson_id' => 'nullable|exists:lessons,id',
            'term_id' => 'nullable|exists:terms,id',
            'test_date' => 'nullable|date',
        ]);

        if (!empty($data['lesson_id'])) {
            $isValidAssignment = LessonBranchCourse::where('lesson_id', $data['lesson_id'])
                ->where('course_id', $mark->course_id)
                ->where('branch_id', $mark->branch_id)
                ->exists();

            if (!$isValidAssignment) {
                return response()->json([
                    'success' => false,
                    'message' => 'Selected lesson is not assigned to this course/branch.'
                ], 422);
            }
        }

        $mark->update([
            'value' => (int)$data['value'],
            'lesson_id' => $data['lesson_id'] ?? $mark->lesson_id,
            'term_id' => $data['term_id'] ?? $mark->term_id,
            'test_date' => ($mark->assessment_type === 'test') ? ($data['test_date'] ?? $mark->test_date) : $mark->test_date,
            'status' => 'updated',
        ]);

        if ($request->expectsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Mark updated successfully.');
    }

    public function bulkDelete(Request $request)
    {
        $data = $request->validate([
            'scope' => 'required|in:student,lesson_date,student_lesson_date',
            'student_id' => 'required_if:scope,student,student_lesson_date|integer|exists:students,id',
            'course_id' => 'required_if:scope,lesson_date,student_lesson_date|integer|exists:courses,id',
            'branch_id' => 'required_if:scope,lesson_date,student_lesson_date|integer|exists:branches,id',
            'lesson_id' => 'required_if:scope,lesson_date,student_lesson_date|integer|exists:lessons,id',
            'term_id' => 'nullable|integer',
            'assessment_type' => 'required_if:scope,lesson_date,student_lesson_date|in:test,exam,assignment',
            'test_date' => 'nullable|date',
            'exam_date' => 'nullable|date',
            'exam_id' => 'nullable|integer',
            'assignment_id' => 'nullable|integer',
        ]);

        $q = Mark::query();

        if ($data['scope'] === 'student') {
            $q->where('student_id', $data['student_id']);
        } else {
            $q->where('course_id', $data['course_id'])
                ->where('branch_id', $data['branch_id'])
                ->where('lesson_id', $data['lesson_id'])
                ->where('assessment_type', $data['assessment_type']);

            if (! empty($data['term_id'])) {
                $q->where('term_id', $data['term_id']);
            } else {
                $q->whereNull('term_id');
            }

            if ($data['assessment_type'] === 'test') {
                $this->whereNullableDate($q, 'test_date', $data['test_date'] ?? null);
            } elseif ($data['assessment_type'] === 'exam') {
                if (! empty($data['exam_id'])) {
                    $q->where('exam_id', $data['exam_id']);
                } else {
                    $q->whereNull('exam_id');
                    $this->whereNullableDate($q, 'exam_date', $data['exam_date'] ?? null);
                }
            } elseif (! empty($data['assignment_id'])) {
                $q->where('assignment_id', $data['assignment_id']);
            } else {
                $q->whereNull('assignment_id');
                $this->whereNullableDate($q, 'test_date', $data['test_date'] ?? null);
                $this->whereNullableDate($q, 'exam_date', $data['exam_date'] ?? null);
            }

            if ($data['scope'] === 'student_lesson_date') {
                $q->where('student_id', $data['student_id']);
            }
        }

        $deleted = $q->delete();
        \Log::info('DOS deleted marks', [
            'scope' => $data['scope'],
            'deleted_count' => $deleted,
            'course_id' => $data['course_id'] ?? null,
            'branch_id' => $data['branch_id'] ?? null,
            'lesson_id' => $data['lesson_id'] ?? null,
            'term_id' => $data['term_id'] ?? null,
            'assessment_type' => $data['assessment_type'] ?? null,
            'test_date' => $data['test_date'] ?? null,
            'exam_date' => $data['exam_date'] ?? null,
            'exam_id' => $data['exam_id'] ?? null,
            'assignment_id' => $data['assignment_id'] ?? null,
            'deleted_by' => Auth::guard('staff')->id(),
        ]);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'deleted' => $deleted]);
        }

        return back()->with('success', "Deleted {$deleted} mark record(s).");
    }

    private function whereNullableDate($query, string $column, ?string $date): void
    {
        if ($date) {
            $query->whereDate($column, $date);
        } else {
            $query->whereNull($column);
        }
    }

    public function studentReport(Request $request)
    {
        try {
            // Handle both GET and POST requests
            $studentId = $request->input('student_id');
            
            if (!$studentId) {
                return back()->with('error', 'Student ID is required');
            }

            $request->merge(['student_id' => $studentId]);
            
            $request->validate([
                'student_id' => 'required|exists:students,id',
                'course_id' => 'nullable|exists:courses,id',
                'term' => 'nullable|string',
            ]);

            \Log::info('Student Report Request:', [
                'student_id' => $request->student_id,
                'course_id' => $request->course_id,
                'term' => $request->term,
                'method' => $request->method(),
            ]);

            $student = Student::with(['course', 'branch', 'academicYear'])->findOrFail($request->student_id);
            
            \Log::info('Student found:', [
                'student_id' => $student->id,
                'student_name' => $student->full_name,
                'course_id' => $student->course_id,
                'branch_id' => $student->branch_id,
            ]);

            // Fetch lessons from lesson_branch_course pivot table based on student's branch and course
            $lessons = \App\Models\LessonBranchCourse::with('lesson')
                ->where('branch_id', $student->branch_id)
                ->where('course_id', $student->course_id)
                ->get()
                ->pluck('lesson');

            \Log::info('Lessons found from pivot:', [
                'lessons_count' => $lessons->count(),
                'lesson_ids' => $lessons->pluck('id')->toArray(),
            ]);
            
            // Query marks for this student with lesson and term relationships
            $query = Mark::with(['course', 'exam', 'lesson', 'grade', 'term'])
                ->where('student_id', $student->id)
                ->where('branch_id', $student->branch_id)
                ->where('course_id', $student->course_id)
                ->when($request->course_id, fn($q) => $q->where('course_id', $request->course_id))
                ->when($request->term, fn($q) => $q->where('term', $request->term))
                ->orderBy('created_at', 'desc');

            $marks = $query->get();
            
            \Log::info('Marks found:', [
                'marks_count' => $marks->count(),
            ]);
            
            // Calculate statistics
            $stats = [
                'total_assessments' => $marks->count(),
                'average_score' => $marks->whereNotNull('value')->avg('value'),
                'highest_score' => $marks->max('value'),
                'lowest_score' => $marks->min('value'),
                'exam_count' => $marks->where('assessment_type', 'exam')->count(),
                'test_count' => $marks->whereIn('assessment_type', ['test', 'assignment'])->count(),
            ];

            // Group by course for better organization
            $marksByCourse = $marks->groupBy('course_id');

            // Calculate term averages and annual summary
            $marksByTerm = $marks->groupBy(function($mark) {
                return $mark->term ? $mark->term->name : 'Unassigned';
            });

            $termAverages = [];
            $termSummaries = [];
            $allTermAverages = [];

            foreach ($marksByTerm as $termName => $termMarks) {
                $termAverage = $termMarks->whereNotNull('value')->avg('value');
                $termAverages[$termName] = round($termAverage, 2);
                $allTermAverages[] = $termAverage;

                $termSummaries[$termName] = [
                    'count' => $termMarks->count(),
                    'average' => round($termAverage, 2),
                    'exam_count' => $termMarks->where('assessment_type', 'exam')->count(),
                    'test_count' => $termMarks->whereIn('assessment_type', ['test', 'assignment'])->count(),
                    'highest' => $termMarks->max('value'),
                    'lowest' => $termMarks->min('value'),
                ];
            }

            // Calculate annual average
            $annualAverage = count($allTermAverages) > 0 ? round(array_sum($allTermAverages) / count($allTermAverages), 2) : 0;

            $stats['annual_average'] = $annualAverage;
            $stats['term_averages'] = $termAverages;
            $stats['term_summaries'] = $termSummaries;

            \Log::info('Term averages calculated:', [
                'term_count' => count($termAverages),
                'annual_average' => $annualAverage,
                'term_averages' => $termAverages,
            ]);

            return view('staff.marks.student-report', compact('student', 'marks', 'marksByCourse', 'stats', 'lessons'));
            
        } catch (\Exception $e) {
            \Log::error('Student Report Error:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            return back()->with('error', 'Failed to generate student report: ' . $e->getMessage());
        }
    }

    public function classReport(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'branch_id' => 'required|exists:branches,id',
            'exam_id' => 'nullable|exists:exams,id',
        ]);

        $course = Course::findOrFail($request->course_id);
        $branch = Branch::findOrFail($request->branch_id);
        
        $query = Mark::with(['student', 'grade'])
            ->where('course_id', $course->id)
            ->where('branch_id', $branch->id)
            ->when($request->exam_id, fn($q) => $q->where('exam_id', $request->exam_id));

        $marks = $query->get();
        
        // Get all students in this course and branch
        $students = Student::where('course_id', $course->id)
                          ->where('branch_id', $branch->id)
                          ->orderBy('full_name')
                          ->get();

        // ========================================================================
        // Calculate average marks per student and rank them
        // ========================================================================
        $studentPerformance = [];
        
        foreach ($students as $student) {
            $studentMarks = $marks->where('student_id', $student->id);
            
            if ($studentMarks->isNotEmpty()) {
                $totalMarks = 0;
                $totalCount = 0;
                $grades = [];
                
                foreach ($studentMarks as $mark) {
                    // Convert each mark to percentage if needed
                    $markOutOf = $mark->marks_out_of ?? 100;
                    $percentage = ($mark->value / $markOutOf) * 100;
                    $totalMarks += $percentage;
                    $totalCount++;
                    
                    if ($mark->grade) {
                        $grades[] = $mark->grade->name;
                    }
                }
                
                $avgMarks = $totalCount > 0 ? $totalMarks / $totalCount : 0;
                $primaryGrade = !empty($grades) ? $grades[0] : '-';
                
                $studentPerformance[] = (object)[
                    'student' => $student,
                    'student_id' => $student->id,
                    'total_marks' => $studentMarks->sum('value'),
                    'average_marks' => $avgMarks,
                    'marks_count' => $totalCount,
                    'grade' => $primaryGrade,
                    'pass_status' => $avgMarks >= 50 ? 'Pass' : 'Fail',
                ];
            } else {
                // Student with no marks
                $studentPerformance[] = (object)[
                    'student' => $student,
                    'student_id' => $student->id,
                    'total_marks' => 0,
                    'average_marks' => 0,
                    'marks_count' => 0,
                    'grade' => '-',
                    'pass_status' => 'N/A',
                ];
            }
        }
        
        // Sort by average marks in descending order (highest first)
        usort($studentPerformance, function($a, $b) {
            return $b->average_marks <=> $a->average_marks;
        });

        // Class statistics
        $allAverages = array_filter(array_map(fn($p) => $p->average_marks, $studentPerformance), fn($v) => $v > 0);
        $stats = [
            'total_students' => $students->count(),
            'students_with_marks' => count(array_filter($studentPerformance, fn($p) => $p->marks_count > 0)),
            'average_score' => !empty($allAverages) ? array_sum($allAverages) / count($allAverages) : 0,
            'highest_score' => !empty($allAverages) ? max($allAverages) : 0,
            'lowest_score' => !empty($allAverages) ? min($allAverages) : 0,
            'pass_rate' => count(array_filter($studentPerformance, fn($p) => $p->pass_status === 'Pass')) / max(1, count($studentPerformance)) * 100,
        ];

        // Grade distribution
        $gradeDistribution = collect($studentPerformance)
            ->groupBy('grade')
            ->map(function($group) {
                return $group->count();
            });

        return view('staff.marks.class-report', compact('course', 'branch', 'studentPerformance', 'students', 'stats', 'gradeDistribution'));
    }

    public function reportCard(Request $request)
    {
        // Handle GET request - show the form
        if ($request->isMethod('get')) {
            $students = Student::with(['course', 'branch'])->get();
            return view('staff.marks.tvet-report-form', compact('students'));
        }
        
        // Handle POST request - generate the report card
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'term' => 'nullable|string',
            'academic_year' => 'nullable|string',
        ]);

        $student = Student::with(['course', 'branch', 'academicYear'])->findOrFail($request->student_id);
        
        // Resolve student passport photo to base64 for consistency with admin template
        $studentPhotoBase64 = null;
        $studentPhotoMime   = 'image/jpeg';

        if ($student->passport_photo) {
            $photoPath = $student->passport_photo;

            // If it's already a full URL (e.g. stored on S3 / external)
            if (filter_var($photoPath, FILTER_VALIDATE_URL)) {
                try {
                    $imageData = file_get_contents($photoPath);
                    if ($imageData !== false) {
                        $studentPhotoMime   = mime_content_type('data://application/octet-stream;base64,' . base64_encode($imageData)) ?? 'image/jpeg';
                        $studentPhotoBase64 = base64_encode($imageData);
                    }
                } catch (\Exception $e) {
                    \Log::warning('Could not load remote student photo: ' . $e->getMessage());
                }
            } else {
                // Local file — resolve absolute path
                // Strip leading slash if present, then resolve via storage or public
                $localPath = public_path($photoPath);

                if (!file_exists($localPath)) {
                    // Try storage path
                    $localPath = storage_path('app/public/' . ltrim($photoPath, '/'));
                }

                if (file_exists($localPath)) {
                    $imageData = file_get_contents($localPath);
                    $ext = strtolower(pathinfo($localPath, PATHINFO_EXTENSION));
                    $studentPhotoMime   = match($ext) {
                        'png'  => 'image/png',
                        'gif'  => 'image/gif',
                        'webp' => 'image/webp',
                        default => 'image/jpeg',
                    };
                    $studentPhotoBase64 = base64_encode($imageData);
                }
            }
        }

        // Create a mock report card object for TVET template
        $reportCard = new \stdClass();
        $reportCard->student = $student;
        $reportCard->course = $student->course;
        $reportCard->academicYear = (object)['year' => $request->academic_year ?? date('Y') . '-' . (date('Y') + 1)];
        $reportCard->term = (object)['term' => $request->term ?? 'Current Term'];
        
        // ============================================================================
        // Get lessons from lesson_branch_course for this student's branch and course
        // ============================================================================
        $lessonBranchCourses = LessonBranchCourse::with('lesson')
            ->where('branch_id', $student->branch_id)
            ->where('course_id', $student->course_id)
            ->get();
        // Get marks for these lessons
        $marksQuery = Mark::with(['course', 'exam', 'lesson', 'grade'])
            ->where('student_id', $student->id)
            ->whereIn('lesson_id', $lessonBranchCourses->pluck('lesson_id'));
        
        // If term is provided, find the term ID and filter
        if ($request->term) {
            $term = \App\Models\Term::where('name', $request->term)->first();
            if ($term) {
                $marksQuery->where('term_id', $term->id);
            }
        }
        
        $marks = $marksQuery->orderBy('created_at', 'asc')->get();

        // Group marks by lesson and create subjects structure
        $subjects = collect();
        $lessonMarksGrouped = $marks->groupBy('lesson_id');
        
        foreach ($lessonMarksGrouped as $lessonId => $lessonMarks) {
            $lesson = $lessonMarks->first()->lesson;
            if ($lesson) {
                $subject = new \stdClass();
                $subject->lesson_id = $lessonId;
                $subject->subject_name = $lesson->title;
                $subject->subject_code = $lesson->code ?? strtoupper(substr($lesson->title, 0, 3));
                $subject->credits = 3;
                
                // Tests: pool to one score out of 100 (sum marks / sum max * 100)
                $testMarks = $lessonMarks->whereIn('assessment_type', ['test', 'assignment']);
                $subject->test_average = $testMarks->isNotEmpty()
                    ? AssessmentMarkMath::pooledTestPercentFromMarks($testMarks)
                    : 0;

                // Exam: each row on its scale → % then mean (matches report card generation)
                $examMarks = $lessonMarks->where('assessment_type', 'exam');
                $subject->exam_mark = AssessmentMarkMath::aggregatedExamPercentFromMarks($examMarks);

                // Lesson total: (test + exam) / 2 when both exist (TVET trainee report)
                $subject->total_mark = AssessmentMarkMath::combinedLessonPercent(
                    (float) $subject->test_average,
                    (float) $subject->exam_mark
                );
                $subject->total_mark = min(100, $subject->total_mark);
                
                // Determine grade based on TVET standards
                if ($subject->total_mark >= 73) {
                    $subject->grade = 'A'; // Distinction
                } elseif ($subject->total_mark >= 60) {
                    $subject->grade = 'B'; // Credit  
                } elseif ($subject->total_mark >= 50) {
                    $subject->grade = 'C'; // Pass
                } else {
                    $subject->grade = 'NYC'; // Not Yet Competent
                }
                
                $subjects->push($subject);
            }
        }
        
        $reportCard->subjects = $subjects;
        
        // ================================================================
        // Calculate student position/ranking in the class
        // ================================================================
        // Get all students in the same course and branch
        $classStudents = Student::where('course_id', $student->course_id)
            ->where('branch_id', $student->branch_id)
            ->get();
        
        $totalStudents = $classStudents->count();
        $studentPosition = 1; // Default position
        
        if ($totalStudents > 1) {
            // Calculate average marks for each student in the class
            $studentAverages = [];
            foreach ($classStudents as $classStudent) {
                $classStudentMarksQuery = Mark::with('lesson')
                    ->where('student_id', $classStudent->id)
                    ->whereIn('lesson_id', $lessonBranchCourses->pluck('lesson_id'));
                
                // If term is provided, find the term ID and filter
                if ($request->term) {
                    $term = \App\Models\Term::where('name', $request->term)->first();
                    if ($term) {
                        $classStudentMarksQuery->where('term_id', $term->id);
                    }
                }
                
                $classStudentMarks = $classStudentMarksQuery->get();
                
                // Calculate average for this student
                $classStudentTotal = 0;
                $classStudentCount = 0;
                
                $classStudentLessonMarks = $classStudentMarks->groupBy('lesson_id');
                foreach ($classStudentLessonMarks as $clessonId => $clessonMarks) {
                    $ctestMarks = $clessonMarks->whereIn('assessment_type', ['test', 'assignment']);
                    $ctestAvg = $ctestMarks->isNotEmpty()
                        ? AssessmentMarkMath::pooledTestPercentFromMarks($ctestMarks)
                        : 0;

                    $cexamMarks = $clessonMarks->where('assessment_type', 'exam');
                    $cexamValue = AssessmentMarkMath::aggregatedExamPercentFromMarks($cexamMarks);

                    $lessonTotal = AssessmentMarkMath::combinedLessonPercent((float) $ctestAvg, (float) $cexamValue);
                    $lessonTotal = min(100, $lessonTotal);
                    $classStudentTotal += $lessonTotal;
                    $classStudentCount++;
                }
                
                $studentAverages[$classStudent->id] = $classStudentCount > 0 ? $classStudentTotal / $classStudentCount : 0;
            }
            
            // Sort students by average (highest first) and find this student's position
            arsort($studentAverages);
            $studentPosition = array_search($student->id, array_keys($studentAverages)) + 1;
        }
        
        // Calculate totals
        $reportCard->total_marks = $subjects->sum('total_mark');
        $reportCard->average_marks = $subjects->isNotEmpty() ? $subjects->avg('total_mark') : 0;
        $reportCard->class_position = $studentPosition;
        $reportCard->total_students = $totalStudents;
        
        // Get school information
        $schoolInfo = \App\Models\SchoolInformation::getActive();

        return view('staff.marks.tvet-report', compact('reportCard', 'schoolInfo', 'studentPhotoBase64', 'studentPhotoMime'));
    }

    private function calculatePassRate($marks)
    {
        if ($marks->isEmpty()) return 0;
        
        $passingMarks = $marks->filter(function($mark) {
            return $mark->value >= ($mark->marks_out_of * 0.5); // 50% pass rate
        });
        
        return ($passingMarks->count() / $marks->count()) * 100;
    }

    private function getBestSubject($marks)
    {
        $courseAverages = $marks->groupBy('course_id')->map(function($courseMarks) {
            return $courseMarks->whereNotNull('value')->avg('value');
        });
        
        return $courseAverages->max();
    }

    private function getNeedsImprovement($marks)
    {
        $courseAverages = $marks->groupBy('course_id')->map(function($courseMarks) {
            return $courseMarks->whereNotNull('value')->avg('value');
        });

        return $courseAverages->min();
    }

    /**
     * View pending mark deletion requests
     */
    public function deletionRequests(Request $request)
    {
        $staff = auth('staff')->user();
        
        $query = Mark::with(['student', 'course', 'branch', 'lesson', 'term', 'requestedByTeacher'])
            ->withPendingDeletion()
            ->orderBy('requested_deletion_at', 'desc');

        // Filter by branch if staff is not admin
        if ($staff->role !== 'admin' && $staff->branch_id) {
            $query->where('branch_id', $staff->branch_id);
        }

        $pendingDeletions = $query->get();

        return view('staff.marks.deletion-requests', compact('pendingDeletions'));
    }

    /**
     * Approve a mark deletion request
     */
    public function approveDeletion(Request $request)
    {
        $staff = auth('staff')->user();
        
        $validated = $request->validate([
            'mark_id' => 'required|exists:marks,id',
        ]);

        $mark = Mark::findOrFail($validated['mark_id']);

        // Check if this is a pending deletion
        if (!$mark->requested_deletion_at || $mark->deletion_approved_at) {
            return response()->json([
                'success' => false,
                'message' => 'This mark does not have a pending deletion request.',
            ], 400);
        }

        // Check branch permission
        if ($staff->role !== 'admin' && $staff->branch_id && $mark->branch_id !== $staff->branch_id) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to approve this deletion.',
            ], 403);
        }

        // Approve and perform soft delete
        $mark->approveDeletion($staff->id);

        \Log::info('Mark deletion approved by DOS', [
            'mark_id' => $mark->id,
            'approved_by' => $staff->id,
            'student_id' => $mark->student_id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Mark deletion approved and removed from the system.',
        ]);
    }

    /**
     * Reject a mark deletion request
     */
    public function rejectDeletion(Request $request)
    {
        $staff = auth('staff')->user();
        
        $validated = $request->validate([
            'mark_id' => 'required|exists:marks,id',
            'rejection_reason' => 'required|string|max:500',
        ]);

        $mark = Mark::findOrFail($validated['mark_id']);

        // Check if this is a pending deletion
        if (!$mark->requested_deletion_at || $mark->deletion_approved_at) {
            return response()->json([
                'success' => false,
                'message' => 'This mark does not have a pending deletion request.',
            ], 400);
        }

        // Check branch permission
        if ($staff->role !== 'admin' && $staff->branch_id && $mark->branch_id !== $staff->branch_id) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to reject this deletion.',
            ], 403);
        }

        // Reject and restore if soft deleted
        $mark->rejectDeletion($staff->id, $validated['rejection_reason']);

        \Log::info('Mark deletion rejected by DOS', [
            'mark_id' => $mark->id,
            'rejected_by' => $staff->id,
            'rejection_reason' => $validated['rejection_reason'],
            'student_id' => $mark->student_id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Mark deletion rejected. The mark remains in the system.',
        ]);
    }
}
