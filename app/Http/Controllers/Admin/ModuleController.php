<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Module;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\AcademicYear;
use App\Models\Student;
use App\Models\Mark;
use Illuminate\Support\Facades\DB;

class ModuleController extends Controller
{
    /**
     * Display list of modules
     */
    public function index(Request $request)
    {
        $courseId = $request->get('course_id');
        $academicYearId = $request->get('academic_year_id');

        $modules = Module::with(['courses', 'academicYear', 'lessons'])
            ->when($courseId, fn($q) => $q->whereHas('courses', fn($q) => $q->where('courses.id', $courseId)))
            ->when($academicYearId, fn($q) => $q->where('academic_year_id', $academicYearId))
            ->orderBy('name')
            ->get();

        $courses = Course::orderBy('course_name')->get();
        $academicYears = AcademicYear::orderBy('year', 'desc')->get();

        return view('admin.modules.index', compact('modules', 'courses', 'academicYears', 'courseId', 'academicYearId'));
    }

    /**
     * Show form to create a new module
     */
    public function create()
    {
        $courses = Course::orderBy('course_name')->get();
        $academicYears = AcademicYear::orderBy('year', 'desc')->get();
        return view('admin.modules.create', compact('courses', 'academicYears'));
    }

    /**
     * Store a new module
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'course_ids' => 'required|array|min:1',
            'course_ids.*' => 'exists:courses,id',
            'academic_year_id' => 'required|exists:academic_years,id',
        ]);

        // Validate that all selected courses are RTB trade courses
        foreach ($request->course_ids as $courseId) {
            $course = Course::find($courseId);
            if (!$course || !$course->isRtbTrade()) {
                return back()->withInput()
                    ->with('error', 'Modules can only be assigned to RTB trade courses. Course "' . ($course->course_name ?? $courseId) . '" is not an RTB trade course.');
            }
        }

        $module = Module::create([
            'name' => $request->name,
            'academic_year_id' => $request->academic_year_id,
        ]);

        $module->courses()->attach($request->course_ids);

        return redirect()->route('admin.modules.index')
            ->with('success', 'Module created successfully.');
    }

    /**
     * Show form to edit a module
     */
    public function edit(Module $module)
    {
        $courses = Course::orderBy('course_name')->get();
        $academicYears = AcademicYear::orderBy('year', 'desc')->get();
        $module->load('lessons', 'courses');

        // Get available lessons for this module's courses that are not already in this module
        // Include lessons linked through lesson_branch_course pivot table
        $courseIds = $module->courses->pluck('id');
        $availableLessons = Lesson::where(function($query) use ($courseIds) {
                $query->whereIn('course_id', $courseIds)
                    ->orWhereHas('branchCourses', function($q) use ($courseIds) {
                        $q->whereIn('course_id', $courseIds);
                    });
            })
            ->where('academic_year_id', $module->academic_year_id)
            ->whereNotIn('id', $module->lessons->pluck('id'))
            ->orderBy('title')
            ->get();

        return view('admin.modules.edit', compact('module', 'courses', 'academicYears', 'availableLessons'));
    }

    /**
     * Update a module
     */
    public function update(Request $request, Module $module)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'course_ids' => 'required|array|min:1',
            'course_ids.*' => 'exists:courses,id',
            'academic_year_id' => 'required|exists:academic_years,id',
        ]);

        // Validate that all selected courses are RTB trade courses
        foreach ($request->course_ids as $courseId) {
            $course = Course::find($courseId);
            if (!$course || !$course->isRtbTrade()) {
                return back()->withInput()
                    ->with('error', 'Modules can only be assigned to RTB trade courses. Course "' . ($course->course_name ?? $courseId) . '" is not an RTB trade course.');
            }
        }

        $module->update([
            'name' => $request->name,
            'academic_year_id' => $request->academic_year_id,
        ]);

        $module->courses()->sync($request->course_ids);

        return redirect()->route('admin.modules.index')
            ->with('success', 'Module updated successfully.');
    }

    /**
     * Delete a module
     */
    public function destroy(Module $module)
    {
        $module->delete();

        return redirect()->route('admin.modules.index')
            ->with('success', 'Module deleted successfully.');
    }

    /**
     * Add lesson to module
     */
    public function addLesson(Request $request, Module $module)
    {
        $request->validate([
            'lesson_id' => 'required|exists:lessons,id',
        ]);

        // Check if lesson is already in module
        if ($module->lessons()->where('lesson_id', $request->lesson_id)->exists()) {
            return back()->with('error', 'Lesson is already in this module.');
        }

        $module->lessons()->attach($request->lesson_id);

        return back()->with('success', 'Lesson added to module successfully.');
    }

    /**
     * Remove lesson from module
     */
    public function removeLesson(Module $module, Lesson $lesson)
    {
        $module->lessons()->detach($lesson->id);

        return back()->with('success', 'Lesson removed from module successfully.');
    }

    /**
     * Show random mark generation form
     */
    public function randomMarks(Request $request)
    {
        $courseIds = (array) $request->query('course_ids', $request->query('course_id', old('course_id', [])));
        $branchId = $request->get('branch_id');
        $termId = $request->get('term_id');

        $courses = Course::orderBy('course_name')->get();
        $branches = \App\Models\Branch::orderBy('name')->get();
        $terms = \App\Models\Term::with('academicYear')->orderBy('start_date', 'desc')->get();

        $lessons = [];
        if (!empty($courseIds)) {
            $lessons = Lesson::with('course:id,course_name')
                ->whereIn('course_id', $courseIds)
                ->orderBy('title')
                ->get();
        }

        return view('admin.modules.random-marks', compact(
            'courses',
            'branches',
            'terms',
            'lessons',
            'courseIds',
            'branchId',
            'termId'
        ));
    }

    /**
     * Get lessons for multiple courses (AJAX)
     */
    public function getLessonsForCourses(Request $request)
    {
        $courseIds = $request->get('course_ids', []);
        
        if (empty($courseIds)) {
            return response()->json([
                'success' => false,
                'message' => 'No courses selected',
            ]);
        }

        // Get lessons that are associated with any of the selected courses
        // through either direct course_id OR lesson_branch_course pivot table
        $lessons = Lesson::with('course:id,course_name')
            ->where(function($query) use ($courseIds) {
                // Check direct course_id
                $query->whereIn('course_id', $courseIds);
            })->orWhereHas('branchCourses', function($query) use ($courseIds) {
                // Check lesson_branch_course pivot table
                $query->whereIn('course_id', $courseIds);
            })->orderBy('title')
            ->get()
            ->map(function($lesson) {
                return [
                    'id' => $lesson->id,
                    'title' => $lesson->title,
                    'course_id' => $lesson->course_id,
                    'course_name' => $lesson->course->course_name ?? 'Course',
                ];
            });

        return response()->json([
            'success' => true,
            'lessons' => $lessons,
        ]);
    }

    /**
     * Generate random marks for students
     */
    public function generateRandomMarks(Request $request)
    {
        $request->validate([
            'course_id' => 'required|array|min:1',
            'course_id.*' => 'required|integer|distinct|exists:courses,id',
            'branch_id' => 'required|exists:branches,id',
            'term_id' => 'required|exists:terms,id',
            'lesson_id' => 'required|array|min:1',
            'lesson_id.*' => 'required|integer|distinct|exists:lessons,id',
            'min_mark' => 'required|numeric|min:0',
            'max_mark' => 'required|numeric|min:0|gte:min_mark',
            'marks_out_of' => 'required|numeric|min:1',
        ]);

        $courseIds = $request->course_id;
        $branchId = $request->branch_id;
        $termId = $request->term_id;
        $lessonIds = $request->lesson_id;
        $minMark = $request->min_mark;
        $maxMark = $request->max_mark;
        $marksOutOf = $request->input('marks_out_of');

        $term = \App\Models\Term::find($termId);
        $academicYearId = $term->academic_year_id;

        $totalGenerated = 0;

        // Calculate valid date range for test dates (past dates within term)
        $termStartDate = $term->start_date;
        $termEndDate = $term->end_date;
        $today = now()->startOfDay();
        
        // Use the earlier of: term end date or yesterday (to ensure past dates only)
        $maxDate = $termEndDate->lt($today) ? $termEndDate : $today->copy()->subDay();
        
        // If term start is after max date, use term start as fallback
        if ($termStartDate->gt($maxDate)) {
            $maxDate = $termStartDate;
        }

        DB::beginTransaction();
        try {
            $validCombinations = 0;
            
            foreach ($lessonIds as $index => $lessonId) {
                // Get the lesson to check its direct course_id
                $lesson = Lesson::find($lessonId);
                if (!$lesson) {
                    continue;
                }
                
                // Generate a random past date within term range for each lesson
                // Stagger dates by dividing the range and offsetting for each lesson
                $daysInRange = $maxDate->diffInDays($termStartDate);
                
                if ($daysInRange <= 0) {
                    $testDate = $termStartDate;
                } else {
                    // Divide range by number of lessons to stagger dates
                    $lessonCount = count($lessonIds);
                    $segmentSize = max(1, floor($daysInRange / $lessonCount));
                    
                    // Calculate offset for this lesson's segment
                    $segmentStart = $termStartDate->copy()->addDays($index * $segmentSize);
                    $segmentEnd = $termStartDate->copy()->addDays(($index + 1) * $segmentSize);
                    
                    // Ensure segment end doesn't exceed max date
                    if ($segmentEnd->gt($maxDate)) {
                        $segmentEnd = $maxDate;
                    }
                    
                    // Random date within this lesson's segment
                    $randomDaysOffset = rand(0, $segmentEnd->diffInDays($segmentStart));
                    $testDate = $segmentStart->copy()->addDays($randomDaysOffset);
                }
                
                foreach ($courseIds as $courseId) {
                    // Check if this lesson is assigned to this course in this branch
                    // Check both the direct course_id and the lesson_branch_course pivot table
                    $lessonBranchCourse = \App\Models\LessonBranchCourse::where('lesson_id', $lessonId)
                        ->where('course_id', $courseId)
                        ->where('branch_id', $branchId)
                        ->first();
                    
                    // Also check if the lesson's direct course_id matches
                    $directCourseMatch = ($lesson->course_id == $courseId);
                    
                    if (!$lessonBranchCourse && !$directCourseMatch) {
                        // Skip this course-lesson combination if not assigned
                        continue;
                    }
                    
                    $validCombinations++;
                    
                    // Get students in this course/branch/term
                    $students = Student::where('course_id', $courseId)
                        ->where('branch_id', $branchId)
                        ->where('academic_year_id', $academicYearId)
                        ->get();

                    foreach ($students as $student) {
                        // Check if student already has a test mark for this lesson/course/branch/term
                        $existingMark = Mark::where('student_id', $student->id)
                            ->where('lesson_id', $lessonId)
                            ->where('course_id', $courseId)
                            ->where('branch_id', $branchId)
                            ->where('term_id', $termId)
                            ->where('assessment_type', 'test')
                            ->first();

                        // Only generate if no existing mark
                        if (!$existingMark) {
                            // Generate random mark
                            $randomMark = rand($minMark, $maxMark);

                            Mark::create([
                                'student_id' => $student->id,
                                'lesson_id' => $lessonId,
                                'course_id' => $courseId,
                                'branch_id' => $branchId,
                                'term_id' => $termId,
                                'assessment_type' => 'test',
                                'value' => $randomMark,
                                'marks_out_of' => $marksOutOf,
                                'test_date' => $testDate,
                            ]);

                            $totalGenerated++;
                        }
                    }
                }
            }

            DB::commit();

            if ($validCombinations === 0) {
                return back()->with('error', 'No valid lesson-course-branch combinations found. The selected lessons may not be assigned to the selected courses in the selected branch.');
            }

            return back()->with('success', "Random marks generated for {$totalGenerated} students across " . count($courseIds) . " course(s) and " . count($lessonIds) . " lesson(s).");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to generate random marks: ' . $e->getMessage());
        }
    }
}
