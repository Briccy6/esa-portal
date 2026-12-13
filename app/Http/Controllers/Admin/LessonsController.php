<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LessonBranchCourse;
use App\Models\Lesson;
use App\Models\Branch;
use App\Models\Course;
use App\Models\Teacher;
use App\Models\Term;
use App\Models\AcademicYear;

class LessonsController extends Controller
{
    /**
     * Display a listing of lessons.
     */
    public function index(Request $request)
    {
        $query = LessonBranchCourse::with(['lesson', 'branch', 'course', 'teacher']);

        // Filter by branch
        if ($request->branch_id) {
            $query->where('branch_id', $request->branch_id);
        }

        // Filter by course
        if ($request->course_id) {
            $query->where('course_id', $request->course_id);
        }

        // Filter by teacher
        if ($request->teacher_id) {
            $query->where('teacher_id', $request->teacher_id);
        }

        // Search by lesson title
        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->whereHas('lesson', function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%');
            });
        }

        $lessonAssignments = $query->orderBy('branch_id')
                                   ->orderBy('course_id')
                                   ->orderBy('lesson_id')
                                   ->paginate(20)
                                   ->withQueryString();

        if ($request->expectsJson()) {
            return response()->json([
                'html' => view('admin.lessons._results', compact('lessonAssignments'))->render(),
                'total' => $lessonAssignments->total(),
            ]);
        }

        // Get filter options
        $branches = Branch::orderBy('name')->get();
        $courses = Course::orderBy('course_name')->get();
        $teachers = Teacher::orderBy('teacher_name')->get();

        return view('admin.lessons.index', compact('lessonAssignments', 'branches', 'courses', 'teachers'));
    }

    /**
     * Show the form for creating a new lesson assignment.
     */
    public function create()
    {
        $branches = Branch::orderBy('name')->get();
        $courses = Course::orderBy('course_name')->get();
        $teachers = Teacher::orderBy('teacher_name')->get();
        $lessons = Lesson::orderBy('title')->get();

        return view('admin.lessons.create', compact('branches', 'courses', 'teachers', 'lessons'));
    }

    /**
     * Store a newly created lesson assignment in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'lesson_id' => 'required|exists:lessons,id',
            'branch_id' => 'required|exists:branches,id',
            'course_id' => 'required|exists:courses,id',
            'teacher_id' => 'required|exists:teachers,id',
        ]);

        // Check if assignment already exists
        $existing = LessonBranchCourse::where([
            'lesson_id' => $validated['lesson_id'],
            'branch_id' => $validated['branch_id'],
            'course_id' => $validated['course_id'],
        ])->first();

        if ($existing) {
            return back()->with('error', 'This lesson is already assigned to this course in this branch. You can edit it to change the teacher.');
        }

        $assignment = LessonBranchCourse::create($validated);
        
        $lesson = Lesson::find($validated['lesson_id']);
        $branch = Branch::find($validated['branch_id']);
        $course = Course::find($validated['course_id']);
        $teacher = Teacher::find($validated['teacher_id']);

        return redirect()->route('admin.lessons.index')->with('success', 
            'Lesson assignment created successfully! ' . $lesson->title . ' assigned to ' . 
            $course->course_name . ' in ' . $branch->name . ' branch with ' . 
            $teacher->teacher_name . ' as teacher.');
    }

    /**
     * Display the specified lesson assignment.
     */
    public function show(LessonBranchCourse $lesson)
    {
        $lesson = $lesson->load(['lesson', 'branch', 'course', 'teacher']);
        return view('admin.lessons.show', compact('lesson'));
    }

    /**
     * Show the form for editing the specified lesson assignment.
     */
    public function edit(LessonBranchCourse $lesson)
    {
        $lesson = $lesson->load(['lesson', 'branch', 'course', 'teacher']);
        $branches = Branch::orderBy('name')->get();
        $courses = Course::orderBy('course_name')->get();
        $teachers = Teacher::orderBy('teacher_name')->get();
        $lessons = Lesson::orderBy('title')->get();

        return view('admin.lessons.edit', compact('lesson', 'branches', 'courses', 'teachers', 'lessons'));
    }

    /**
     * Update the specified lesson assignment in storage.
     */
    public function update(Request $request, LessonBranchCourse $lesson)
    {
        $validated = $request->validate([
            'lesson_id' => 'required|exists:lessons,id',
            'branch_id' => 'required|exists:branches,id',
            'course_id' => 'required|exists:courses,id',
            'teacher_id' => 'required|exists:teachers,id',
        ]);

        // Check if assignment already exists with different id
        $existing = LessonBranchCourse::where([
            'lesson_id' => $validated['lesson_id'],
            'branch_id' => $validated['branch_id'],
            'course_id' => $validated['course_id'],
        ])->where('id', '!=', $lesson->id)->first();

        if ($existing) {
            return back()->with('error', 'This lesson is already assigned to this course in this branch with a teacher. Please choose a different combination.');
        }

        $lesson->update($validated);

        return redirect()->route('admin.lessons.index')->with('success', 
            'Lesson assignment updated successfully. ' . 
            $lesson->lesson->title . ' is now taught in ' . $lesson->branch->name . ' under ' . 
            $lesson->course->course_name . ' by ' . $lesson->teacher->teacher_name);
    }

    /**
     * Remove the specified lesson assignment from storage.
     */
    public function destroy(LessonBranchCourse $lesson)
    {
        $lessonTitle = $lesson->lesson->title ?? 'Lesson';
        $courseName = $lesson->course->course_name ?? 'Course';
        $branchName = $lesson->branch->name ?? 'Branch';
        
        $lesson->delete();

        return redirect()->route('admin.lessons.index')->with('success', 
            'Lesson assignment deleted! ' . $lessonTitle . ' has been removed from ' . 
            $courseName . ' in ' . $branchName . ' branch.');
    }

    /**
     * Get lessons for a specific course
     */
    public function getLessonsForCourse(Request $request)
    {
        try {
            $courseId = $request->route('course');
            $lessons = Lesson::where('course_id', $courseId)
                            ->orderBy('title')
                            ->select('id', 'title', 'course_id', 'lesson_weight', 'max_test_marks', 'max_exam_marks')
                            ->get();
            
            return response()->json($lessons);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Unable to fetch lessons'], 500);
        }
    }

    /**
     * Get assigned teachers for a lesson
     */
    public function getTeachersForLesson(Request $request)
    {
        $teachers = Teacher::all();
        return response()->json($teachers);
    }

    /**
     * Show lesson-term assignments for shifting lessons between terms
     */
    public function termAssignments(Request $request)
    {
        $branchId = $request->get('branch_id');
        $courseId = $request->get('course_id');
        $academicYearId = $request->get('academic_year_id');

        // Get filter options
        $branches = Branch::orderBy('name')->get();
        $courses = Course::orderBy('course_name')->get();
        $academicYears = AcademicYear::orderBy('year', 'desc')->get();
        $terms = Term::with('academicYear')->orderBy('start_date', 'desc')->get();

        // Get lesson assignments
        $query = LessonBranchCourse::with(['lesson', 'branch', 'course'])
            ->when($branchId, fn($q) => $q->where('branch_id', $branchId))
            ->when($courseId, fn($q) => $q->where('course_id', $courseId))
            ->orderBy('branch_id')
            ->orderBy('course_id')
            ->orderBy('lesson_id')
            ->get();

        // Load teachers separately and map them
        $teacherIds = $query->pluck('teacher_id')->filter()->unique();
        $teachers = Teacher::whereIn('id', $teacherIds)->get()->keyBy('id');

        // Get current term assignments for each lesson
        $lessonTermData = [];
        $academicYearTermIds = $academicYearId
            ? Term::where('academic_year_id', $academicYearId)->pluck('id')->map(fn ($id) => (int) $id)->all()
            : [];

        foreach ($query as $assignment) {
            $lessonId = $assignment->lesson_id;
            $branchId = $assignment->branch_id;
            $courseId = $assignment->course_id;
            
            // Get current terms for this lesson
            $currentTerms = \DB::table('lesson_term')
                ->where('lesson_id', $lessonId)
                ->pluck('term_id')
                ->toArray();

            if ($academicYearTermIds && !array_intersect($academicYearTermIds, $currentTerms)) {
                continue;
            }

            // Get teacher name directly from teachers table if teacher_id exists
            $teacherName = null;
            if ($assignment->teacher_id && isset($teachers[$assignment->teacher_id])) {
                $teacherName = $teachers[$assignment->teacher_id]->teacher_name;
            }

            $lessonTermData[] = [
                'assignment' => $assignment,
                'current_terms' => $currentTerms,
                'teacher_name' => $teacherName,
            ];
        }

        return view('admin.lessons.term-assignments', compact(
            'lessonTermData',
            'branches',
            'courses',
            'academicYears',
            'terms',
            'branchId',
            'courseId',
            'academicYearId'
        ));
    }

    /**
     * Update lesson-term assignments
     */
    public function updateTermAssignments(Request $request)
    {
        $validated = $request->validate([
            'lesson_id' => 'required|exists:lessons,id',
            'branch_id' => 'required|exists:branches,id',
            'course_id' => 'required|exists:courses,id',
            'term_ids' => 'array',
            'term_ids.*' => 'exists:terms,id',
        ]);

        $lessonId = $validated['lesson_id'];
        $branchId = $validated['branch_id'];
        $courseId = $validated['course_id'];
        $termIds = $validated['term_ids'] ?? [];

        // Remove existing term assignments for this lesson
        \DB::table('lesson_term')->where('lesson_id', $lessonId)->delete();

        // Add new term assignments
        foreach ($termIds as $termId) {
            \DB::table('lesson_term')->insert([
                'lesson_id' => $lessonId,
                'term_id' => $termId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $lesson = Lesson::find($lessonId);
        $termNames = Term::whereIn('id', $termIds)->pluck('name')->implode(', ');

        return back()->with('success', 
            "Lesson '{$lesson->title}' has been assigned to terms: {$termNames}");
    }
}
