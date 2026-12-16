<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Lesson;
use App\Models\Mark;
use App\Models\Student;
use App\Models\Branch;
use App\Models\Course;
use App\Models\Term;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\StudentMarksTemplateExport;
use App\Imports\BulkMarksImport;
use Illuminate\Support\Facades\DB;

class MarksController extends Controller
{

public function index()
{
    $teacher = auth('teacher')->user();
    
    // Get branches where this teacher has lesson assignments (from lesson_branch_course pivot)
    $branches = \App\Models\Branch::whereHas('lessonBranchCourses', function($query) use ($teacher) {
        $query->where('teacher_id', $teacher->id);
    })->with(['lessonBranchCourses' => function($query) use ($teacher) {
        $query->where('teacher_id', $teacher->id);
    }])->get();
    
    // Get all terms for term selection
    $terms = \App\Models\Term::orderBy('name')->get();
    
    return view('teacher.marks.index', compact('branches', 'terms'));
}

    public function create(Lesson $lesson)
    {
        // You can fetch students for this lesson here if needed
        return view('teacher.marks.create', compact('lesson'));
    }

    public function store(Request $request)
    {
        // DEBUG: Log all incoming request data
        \Log::info('MarksController::store - Incoming Request Data', [
            'teacher_id' => auth('teacher')->user()?->id,
            'branch_id' => $request->branch_id,
            'course_id' => $request->course_id,
            'lesson_id' => $request->lesson_id,
            'term_id' => $request->term_id,
            'assessment_type' => $request->assessment_type,
            'students_count' => count($request->students ?? []),
            'marks_count' => count($request->marks ?? []),
            'all_request_data' => $request->all()
        ]);

        $validator = \Validator::make($request->all(), [
            'course_id'       => 'required|exists:courses,id',
            'branch_id'       => 'required|exists:branches,id',
            'lesson_id'       => 'required_without:module_id|exists:lessons,id',
            'module_id'       => 'nullable|exists:modules,id',
            'term_id'         => 'required|exists:terms,id',
            'assessment_type' => 'required|in:test,exam',
            'exam_id'         => 'nullable|exists:exams,id', // Optional now
            'marks_out_of'    => 'required_if:assessment_type,test|numeric|min:1',
            'test_date'       => 'required_if:assessment_type,test|date',
            'exam_date'       => 'nullable|date', // Optional for exam type
            'students'        => 'required|array',
            'students.*'      => 'exists:students,id',
            'marks'           => 'required|array',
            'marks.*.value'   => 'required|numeric|min:0',
        ]);

        // Additional validation to ensure term exists and is valid
        if ($request->term_id) {
            $termExists = \App\Models\Term::where('id', $request->term_id)->exists();
            if (!$termExists) {
                \Log::error('Term not found', ['term_id' => $request->term_id]);
                return response()->json([
                    'success' => false,
                    'message' => 'Selected term does not exist',
                    'debug' => "Term ID {$request->term_id} not found in database",
                    'errors' => ['term_id' => ['The selected term is invalid']]
                ], 422);
            }
        }

        // Ensure term_id is not null or zero
        if (!$request->term_id || $request->term_id == 0) {
            \Log::error('Term ID missing or zero', ['term_id' => $request->term_id]);
            return response()->json([
                'success' => false,
                'message' => 'Term selection is required',
                'debug' => "Term ID is empty or zero: " . ($request->term_id ?? 'null'),
                'errors' => ['term_id' => ['Please select a valid term for recording marks']]
            ], 422);
        }

        if ($validator->fails()) {
            \Log::error('Validation failed', [
                'errors' => $validator->errors()->toArray(),
                'request_data' => $request->all()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'debug' => 'Validation errors detected',
                'errors' => $validator->errors()
            ], 422);
        }

        $isModuleExam = $request->assessment_type === 'exam' && $request->module_id;
        $teacherAssignment = $this->teacherAssignedToMarkContext(
            (int) auth('teacher')->id(),
            (int) $request->branch_id,
            (int) $request->course_id,
            $request->lesson_id ? (int) $request->lesson_id : null,
            $isModuleExam ? (int) $request->module_id : null
        );
        if (!$teacherAssignment) {
            return response()->json([
                'success' => false,
                'message' => 'You are not assigned to this lesson/module in this course and branch, or the module does not belong to this course.',
                'errors' => ['lesson_id' => ['Choose a teaching context assigned to you.']],
            ], 403);
        }

        if ($request->assessment_type === 'exam' && $request->exam_id
            && !$this->examMatchesMarkContext(
                (int) $request->exam_id,
                (int) $request->branch_id,
                (int) $request->course_id,
                (int) $request->term_id,
                $request->lesson_id ? (int) $request->lesson_id : null,
                $isModuleExam ? (int) $request->module_id : null
            )) {
            return response()->json([
                'success' => false,
                'message' => 'The selected exam is not assigned to this branch, course, lesson/module, and term.',
                'errors' => ['exam_id' => ['Choose an exam assigned to the selected teaching context.']],
            ], 422);
        }

        try {
            $teacher = auth('teacher')->user();
            $marksCreated = 0;
            $marksFailed = [];
            
            \Log::info('Starting marks creation loop', [
                'teacher_id' => $teacher->id,
                'students_to_process' => $request->students
            ]);
            
            foreach ($request->students as $studentId) {
                $value = $request->marks[$studentId]['value'] ?? null;

                // DEBUG: Log each student processing
                \Log::debug('Processing student mark', [
                    'student_id' => $studentId,
                    'mark_value' => $value,
                    'marks_array' => $request->marks[$studentId] ?? null
                ]);

                // Ensure value is provided
                if ($value === null || $value === '' || !is_numeric($value)) {
                    $errorMsg = "Student ID {$studentId} - No mark value provided (value: " . var_export($value, true) . ")";
                    $marksFailed[] = $errorMsg;
                    \Log::warning('Mark value missing or invalid', ['student_id' => $studentId, 'value' => $value]);
                    continue;
                }

                // Convert to float to allow decimal marks
                $value = (float) $value;

                // Validate mark is not negative
                if ($value < 0) {
                    $errorMsg = "Student ID {$studentId} - Mark cannot be negative (value: {$value})";
                    $marksFailed[] = $errorMsg;
                    \Log::warning('Mark value is negative', ['student_id' => $studentId, 'value' => $value]);
                    continue;
                }
                
                // Validate term_id before creating
                if (!$request->term_id || $request->term_id == 0) {
                    $errorMsg = "Student ID {$studentId} - Invalid term selected (term_id: {$request->term_id})";
                    $marksFailed[] = $errorMsg;
                    \Log::warning('Invalid term ID', ['student_id' => $studentId, 'term_id' => $request->term_id]);
                    continue;
                }

                // Check for duplicate marks - only ONE mark per (student, course, lesson, term, assessment_type)
                // For module-based exam marks, check if a mark already exists for the same module
                $duplicateCheck = Mark::where('student_id', $studentId)
                    ->where('course_id', $request->course_id)
                    ->where('branch_id', $request->branch_id)
                    ->where('term_id', $request->term_id)
                    ->where('assessment_type', $request->assessment_type);

                if ($request->assessment_type === 'exam' && $request->module_id) {
                    // For module-based exams, check if a mark already exists for this module
                    $duplicateCheck->where('module_id', $request->module_id);
                } else {
                    // For lesson-based marks (test or lesson-based exam), check by lesson
                    $duplicateCheck->where('lesson_id', $request->lesson_id);
                }

                $existingMark = $duplicateCheck->first();

                if ($existingMark) {
                    $errorMsg = "Student ID {$studentId} - A mark already exists for this student in this course, lesson, term, and assessment type. Please edit the existing mark instead.";
                    $marksFailed[] = $errorMsg;
                    \Log::warning('Duplicate mark detected', [
                        'student_id' => $studentId,
                        'course_id' => $request->course_id,
                        'lesson_id' => $request->lesson_id,
                        'term_id' => $request->term_id,
                        'assessment_type' => $request->assessment_type,
                        'existing_mark_id' => $existingMark->id
                    ]);
                    continue;
                }
                $createData = [
                    'student_id' => $studentId,
                    'course_id'  => $request->course_id,
                    'branch_id'  => $request->branch_id,
                    'term_id'    => $request->term_id, // Ensure term_id is always set
                    'assessment_type' => $request->assessment_type,
                    'value' => (float)$value,
                    'status' => 'recorded',
                ];

                // Use module_id for RTB courses with exam, lesson_id otherwise
                if ($request->assessment_type === 'exam' && $request->module_id) {
                    $createData['module_id'] = $request->module_id;
                    $createData['lesson_id'] = null; // No lesson for module-based exams
                } else {
                    $createData['lesson_id'] = $request->lesson_id;
                }

                // For exams, always set marks_out_of to 100 (standard exam marks)
                // exam_id and exam_date are now optional
                if ($request->assessment_type === 'exam') {
                    $createData['marks_out_of'] = 100; // Exams are always out of 100
                    if ($request->exam_id) {
                        $createData['exam_id'] = $request->exam_id;
                    }
                    if ($request->exam_date) {
                        $createData['exam_date'] = $request->exam_date;
                    }
                }

                // Only add marks_out_of and test_date if assessment_type is test
                if ($request->assessment_type === 'test') {
                    $createData['marks_out_of'] = $request->marks_out_of;
                    $createData['test_date'] = $request->test_date;
                }

                \Log::debug('Creating mark with data', ['createData' => $createData]);

                try {
                    $mark = Mark::create($createData);
                    $marksCreated++;
                    \Log::info('Mark created successfully', ['mark_id' => $mark->id, 'student_id' => $studentId]);
                } catch (\Exception $e) {
                    $errorMsg = "Student ID {$studentId} - " . $e->getMessage();
                    $marksFailed[] = $errorMsg;
                    \Log::error('Error creating mark', [
                        'student_id' => $studentId,
                        'error' => $e->getMessage(),
                        'trace' => $e->getTraceAsString(),
                        'createData' => $createData
                    ]);
                }
            }
            
            \Log::info('Marks creation completed', [
                'marksCreated' => $marksCreated,
                'marksFailed' => count($marksFailed),
                'failedDetails' => $marksFailed
            ]);
            
            // Refresh report cards with new marks
            if ($marksCreated > 0) {
                $this->refreshReportCardsForMarks(
                    $request->course_id,
                    $request->term_id,
                    $request->students
                );
            }
            
            // Return success if at least one mark was created
            if ($marksCreated > 0) {
                $message = "Marks saved successfully for {$marksCreated} student(s)! Report cards have been updated.";
                if (!empty($marksFailed)) {
                    $message .= " " . count($marksFailed) . " student(s) had issues.";
                }
                
                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'marksCreated' => $marksCreated,
                    'marksFailed' => count($marksFailed)
                ]);
            } else {
                \Log::error('No marks were created', [
                    'students_count' => count($request->students),
                    'failed_count' => count($marksFailed),
                    'failures' => $marksFailed
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'No marks were saved. ' . implode(", ", $marksFailed),
                    'debug' => 'Failed to save any marks - check server logs for details',
                    'errors' => ['marks' => $marksFailed]
                ], 422);
            }
        } catch (\Exception $e) {
            \Log::error('Unexpected error in marks store', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request' => $request->all()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to save marks: ' . $e->getMessage(),
                'debug' => 'Check server logs for full error trace',
                'errors' => ['server' => [$e->getMessage()]]
            ], 500);
        }
    }

    /**
     * Show bulk mark management page
     */
    public function bulkMarks()
    {
        $teacher = auth('teacher')->user();
        
        // Get branches where this teacher has lesson assignments
        $branches = Branch::whereHas('lessonBranchCourses', function($query) use ($teacher) {
            $query->where('teacher_id', $teacher->id);
        })->get();
        
        $terms = Term::with('academicYear')->orderBy('start_date', 'desc')->get();
        
        return view('teacher.marks.bulk', compact('branches', 'terms'));
    }
    

    /**
     * Preview bulk marks from Excel (without importing)
     */
    public function previewBulkMarks(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv',
        ]);

        $branchId = $request->input('branch_id');
        $termId = $request->input('term_id');
        $assessmentType = $request->input('assessment_type');
        $marksOutOf = $request->input('marks_out_of');
        $examId = $request->input('exam_id');
        $testDate = $request->input('test_date');
        $examDate = $request->input('exam_date');
        $teacherId = auth('teacher')->id();

        try {
            // For preview, we need to validate without saving
            // Create a preview-only import that doesn't write to database
            $import = new \App\Imports\BulkMarksImport($branchId, $termId, $assessmentType, $marksOutOf, $examId, $teacherId, $testDate, $examDate);
            $import->setPreviewMode(true);
            Excel::import($import, $request->file('file'));

            $result = $import->getResult();

            return response()->json([
                'success' => true,
                'preview' => $result,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Upload bulk marks from Excel
     */
    public function uploadBulkMarks(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv',
        ]);

        $branchId = $request->input('branch_id');
        $termId = $request->input('term_id');
        $assessmentType = $request->input('assessment_type');
        $marksOutOf = $request->input('marks_out_of');
        $examId = $request->input('exam_id');
        $testDate = $request->input('test_date');
        $examDate = $request->input('exam_date');
        $teacherId = auth('teacher')->id();

        DB::beginTransaction();
        try {
            $import = new \App\Imports\BulkMarksImport($branchId, $termId, $assessmentType, $marksOutOf, $examId, $teacherId, $testDate, $examDate);
            Excel::import($import, $request->file('file'));

            $result = $import->getResult();

            DB::commit();

            $message = "Bulk marks uploaded successfully! {$result['created']} marks created, {$result['skipped']} skipped (already exist), {$result['failed']} failed.";

            if (!empty($result['errors'])) {
                $message .= " Errors: " . implode('; ', array_slice($result['errors'], 0, 5));
                if (count($result['errors']) > 5) {
                    $message .= "...";
                }
            }

            return back()->with('success', $message);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to upload bulk marks: ' . $e->getMessage());
        }
    }

    /**
     * Get lessons for branch (AJAX)
     */
    public function getLessonsForBranch(Request $request)
    {
        $branchId = $request->branch_id;
        $teacher = auth('teacher')->user();
        
        $lessons = Lesson::whereHas('branchCourses', function($query) use ($branchId, $teacher) {
            $query->where('branch_id', $branchId)
                  ->where('teacher_id', $teacher->id);
        })->orderBy('title')->get();
        
        return response()->json([
            'success' => true,
            'lessons' => $lessons->map(function($lesson) {
                return [
                    'id' => $lesson->id,
                    'title' => $lesson->title,
                ];
            }),
        ]);
    }

    public function viewMarks()
    {
        $teacher = auth('teacher')->user();
        
        // Get announcements for teacher layout
        $announcements = app(\App\Services\AnnouncementService::class)->announcementsForCurrentUser(5)->get();
        
        // Get all marks for lessons/branches/courses assigned to this teacher
        // via lesson_branch_course table.
        $marks = Mark::query()
            ->whereExists(function ($q) use ($teacher) {
                $q->selectRaw(1)
                  ->from('lesson_branch_course as lbc')
                  ->whereColumn('lbc.lesson_id', 'marks.lesson_id')
                  ->whereColumn('lbc.branch_id', 'marks.branch_id')
                  ->whereColumn('lbc.course_id', 'marks.course_id')
                  ->where('lbc.teacher_id', $teacher->id);
            })
            // Exclude marks with pending or approved deletion requests (teacher shouldn't see them)
            ->whereNull('requested_deletion_at')
            ->with(['student', 'course', 'branch', 'lesson', 'term', 'assignment', 'exam'])
            ->orderBy('term_id')
            ->orderBy('course_id')
            ->orderBy('lesson_id')
            ->orderByRaw('COALESCE(test_date, exam_date)')
            ->orderBy('student_id')
            ->get();

        // Group marks by term, then by lesson, then by test date
        $groupedMarks = [];
        $students = [];
        
        foreach ($marks as $mark) {
            // Skip marks with missing relationships (orphaned records)
            if (!$mark->student || !$mark->course || !$mark->branch || !$mark->lesson) {
                continue;
            }

            $termId = $mark->term_id ?: 'no-term';

            // Handle term_id = 0 as no-term as well
            if ($mark->term_id == 0 || $mark->term_id === null) {
                $termId = 'no-term';
                $termName = 'No Term Assigned';
            } else {
                $termName = $mark->term ? $mark->term->name : 'Unknown Term';
            }
            $lessonId = $mark->lesson_id;
            $lessonTitle = $mark->lesson->title;
            $assessment = $this->assessmentContext($mark);
            $assessmentKey = implode('-', [
                $assessment['type'],
                $mark->course_id,
                $mark->branch_id,
                $assessment['id'],
            ]);
            $studentId = $mark->student_id;

            // Collect unique students
            if (!isset($students[$studentId])) {
                $students[$studentId] = [
                    'name' => $mark->student->full_name,
                    'course' => $mark->course->abbreviation ?? $mark->course->course_code ?? $mark->course->course_name,
                    'branch' => $mark->branch->name,
                    'reg_number' => $mark->student->reg_number
                ];
            }
            
            // Group by term first
            if (!isset($groupedMarks[$termId])) {
                $groupedMarks[$termId] = [
                    'name' => $termName,
                    'lessons' => []
                ];
            }
            
            // Group by lesson within term
            if (!isset($groupedMarks[$termId]['lessons'][$lessonId])) {
                $groupedMarks[$termId]['lessons'][$lessonId] = [
                    'title' => $lessonTitle,
                    'dates' => [],
                    'date_labels' => [],
                    'students' => []
                ];
            }
            
            // Keep assessments separate across courses and branches, even when dates match.
            if (!isset($groupedMarks[$termId]['lessons'][$lessonId]['dates'][$assessmentKey])) {
                $groupedMarks[$termId]['lessons'][$lessonId]['dates'][$assessmentKey] = [];
                $groupedMarks[$termId]['lessons'][$lessonId]['date_labels'][$assessmentKey] = $assessment['label'];
            }
            
            $groupedMarks[$termId]['lessons'][$lessonId]['dates'][$assessmentKey][$studentId] = $mark;
            $groupedMarks[$termId]['lessons'][$lessonId]['students'][$studentId][$assessmentKey] = $mark;
        }

        // Keep assessment columns in a stable order and place undated assessments last.
        foreach ($groupedMarks as $termId => &$termData) {
            foreach ($termData['lessons'] as $lessonId => &$lessonData) {
                ksort($lessonData['dates']);
            }
        }
        
        // Sort students by name (A-Z by default)
        uasort($students, function($a, $b) {
            return strcasecmp($a['name'], $b['name']);
        });

        return view('teacher.marks.view', compact('groupedMarks', 'students'));
    }

    public function editMarks($markId)
    {
        $teacher = auth('teacher')->user();

        $anchorMark = Mark::findOrFail($markId);
        $this->ensureTeacherCanEditMark($teacher->id, $anchorMark);

        $marks = $this->marksForAssessment($teacher->id, $anchorMark)
            ->with(['student', 'course', 'branch'])
            ->orderBy('student_id')
            ->get();
        $lesson = Lesson::findOrFail($anchorMark->lesson_id);
        $assessmentLabel = $this->assessmentContext($anchorMark)['label'];

        return view('teacher.marks.edit', compact('lesson', 'marks', 'assessmentLabel', 'markId'));
    }

    public function updateMarks(Request $request, $markId)
    {
        $validator = \Validator::make($request->all(), [
            'marks' => 'required|array|min:1',
            'marks.*.value' => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $teacher = auth('teacher')->user();
        $anchorMark = Mark::findOrFail($markId);
        $this->ensureTeacherCanEditMark($teacher->id, $anchorMark);

        $submittedMarks = $validator->validated()['marks'];
        $errors = [];
        $updatedStudentIds = [];
        \DB::transaction(function () use ($teacher, $anchorMark, $submittedMarks, &$errors, &$updatedStudentIds) {
            $assessmentMarks = $this->marksForAssessment($teacher->id, $anchorMark)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($submittedMarks as $submittedMarkId => $markData) {
                $mark = $assessmentMarks->get($submittedMarkId);

                if (!$mark) {
                    $errors["marks.{$submittedMarkId}"][] = 'This mark is not part of the selected assessment.';
                    continue;
                }

                $maximum = (int) ($mark->marks_out_of ?: 100);
                if ((int) $markData['value'] > $maximum) {
                    $errors["marks.{$submittedMarkId}.value"][] = "The mark cannot exceed {$maximum}.";
                }
            }

            if ($errors) {
                return;
            }

            foreach ($submittedMarks as $submittedMarkId => $markData) {
                $mark = $assessmentMarks->get($submittedMarkId);
                $mark->update([
                    'value' => (int) $markData['value'],
                    'status' => 'updated',
                ]);
                $updatedStudentIds[$mark->course_id][$mark->term_id][$mark->student_id] = $mark->student_id;
            }
        });

        if ($errors) {
            return response()->json([
                'success' => false,
                'message' => 'Please correct the invalid marks.',
                'errors' => $errors,
            ], 422);
        }

        foreach ($updatedStudentIds as $courseId => $terms) {
            foreach ($terms as $termId => $studentIds) {
                if ($termId) {
                    $this->refreshReportCardsForMarks($courseId, $termId, array_values($studentIds));
                }
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Marks updated successfully and saved.',
            'updated' => count($submittedMarks),
        ]);
    }

    private function assessmentContext(Mark $mark): array
    {
        if ($mark->assignment_id) {
            return [
                'type' => 'assignment',
                'id' => $mark->assignment_id,
                'label' => $mark->assignment->title ?? 'Assignment',
            ];
        }

        if ($mark->assessment_type === 'exam' || $mark->exam_id) {
            $dateLabel = $mark->exam_date
                ? \Carbon\Carbon::parse($mark->exam_date)->format('M d, Y')
                : null;

            return [
                'type' => 'exam',
                'id' => $mark->exam_id ?: ($mark->exam_date ?: 'no-date'),
                'label' => trim(($mark->exam->title ?? 'Exam') . ($dateLabel ? ' · ' . $dateLabel : '')),
            ];
        }

        $dateLabel = $mark->test_date
            ? \Carbon\Carbon::parse($mark->test_date)->format('M d, Y')
            : null;

        return [
            'type' => 'test',
            'id' => $mark->test_date ?: 'no-date',
            'label' => $dateLabel ? 'Test · ' . $dateLabel : 'Test · No date',
        ];
    }

    private function ensureTeacherCanEditMark(int $teacherId, Mark $mark): void
    {
        $isAssigned = \DB::table('lesson_branch_course')
            ->where('teacher_id', $teacherId)
            ->where('lesson_id', $mark->lesson_id)
            ->where('branch_id', $mark->branch_id)
            ->where('course_id', $mark->course_id)
            ->exists();

        abort_unless($isAssigned, 403);
    }

    private function marksForAssessment(int $teacherId, Mark $anchorMark)
    {
        $query = Mark::query()
            ->where('lesson_id', $anchorMark->lesson_id)
            ->where('branch_id', $anchorMark->branch_id)
            ->where('course_id', $anchorMark->course_id)
            ->whereExists(function ($query) use ($teacherId, $anchorMark) {
                $query->selectRaw(1)
                    ->from('lesson_branch_course as lbc')
                    ->whereColumn('lbc.lesson_id', 'marks.lesson_id')
                    ->whereColumn('lbc.branch_id', 'marks.branch_id')
                    ->whereColumn('lbc.course_id', 'marks.course_id')
                    ->where('lbc.teacher_id', $teacherId)
                    ->where('lbc.lesson_id', $anchorMark->lesson_id)
                    ->where('lbc.branch_id', $anchorMark->branch_id)
                    ->where('lbc.course_id', $anchorMark->course_id);
            });

        if ($anchorMark->term_id === null) {
            $query->whereNull('term_id');
        } else {
            $query->where('term_id', $anchorMark->term_id);
        }

        if ($anchorMark->assignment_id) {
            return $query->where('assignment_id', $anchorMark->assignment_id);
        }

        if ($anchorMark->assessment_type === 'exam' || $anchorMark->exam_id) {
            if ($anchorMark->exam_id) {
                return $query->where('exam_id', $anchorMark->exam_id);
            }

            $query->where('assessment_type', 'exam')->whereNull('exam_id');

            if ($anchorMark->exam_date) {
                return $query->whereDate('exam_date', $anchorMark->exam_date);
            }

            return $query->whereNull('exam_date');
        }

        $query->whereNull('assignment_id')
            ->whereNull('exam_id')
            ->where(function ($query) {
                $query->where('assessment_type', 'test')->orWhereNull('assessment_type');
            });

        if ($anchorMark->test_date) {
            return $query->whereDate('test_date', $anchorMark->test_date);
        }

        return $query->whereNull('test_date');
    }

    /**
     * Download CSV template for marks recording
     */
    public function downloadTemplate(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'branch_id' => 'required|exists:branches,id',
            'course_id' => 'required|array',
            'course_id.*' => 'exists:courses,id',
            'lesson_id' => 'required_without:module_id|array',
            'lesson_id.*' => 'exists:lessons,id',
            'module_id' => 'nullable|array',
            'module_id.*' => 'exists:modules,id',
            'term_id' => 'required|exists:terms,id',
            'assessment_type' => 'required|in:test,exam',
            'marks_out_of' => 'required_if:assessment_type,test|nullable|numeric|min:1',
            'test_date' => 'required_if:assessment_type,test|nullable|date',
            'exam_id' => 'nullable|exists:exams,id',
            'exam_name' => 'nullable|string|max:255',
            'exam_date' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator->errors());
        }

        $teacher = auth('teacher')->user();

        $courseIds = $request->course_id;
        $lessonIds = $request->lesson_id;
        $moduleIds = $request->module_id;

        // Verify teacher is assigned to at least one of the courses/branches
        $assigned = \DB::table('lesson_branch_course')
            ->where('teacher_id', $teacher->id)
            ->where('branch_id', $request->branch_id)
            ->whereIn('course_id', $courseIds)
            ->exists();

        if (!$assigned) {
            return back()->with('error', 'You are not assigned to any of these courses in this branch.');
        }

        // Get students for all selected courses and branch (excluding dismissed students)
        $students = \App\Models\Student::whereIn('course_id', $courseIds)
            ->where('branch_id', $request->branch_id)
            ->notDismissed()
            ->orderBy('full_name')
            ->get(['id', 'full_name', 'reg_number', 'course_id']);

        // Get course, branch, and term info for filename
        $courses = \App\Models\Course::whereIn('id', $courseIds)->get();
        $branch = \App\Models\Branch::find($request->branch_id);
        $term = \App\Models\Term::find($request->term_id);

        // Build context name from multiple lessons/modules
        $contextName = '';
        $contextType = '';

        if ($moduleIds && count($moduleIds) > 0) {
            $modules = \App\Models\Module::whereIn('id', $moduleIds)->get();
            $contextName = $modules->pluck('name')->join(', ');
            $contextType = 'Module';
        } elseif ($lessonIds && count($lessonIds) > 0) {
            $lessons = \App\Models\Lesson::whereIn('id', $lessonIds)->get();
            $contextName = $lessons->pluck('title')->join(', ');
            $contextType = 'Lesson';
        }

        $assessmentType = $request->assessment_type;
        $marksOutOf = $assessmentType === 'test' ? $request->marks_out_of : 100;
        $date = $assessmentType === 'test' ? $request->test_date : $request->exam_date;
        $examId = $assessmentType === 'exam' ? $request->exam_id : null;

        $courseNames = $courses->pluck('course_name')->join(', ');
        $filename = 'marks_template_' . \Illuminate\Support\Str::substr(\Illuminate\Support\Str::slug($courseNames), 0, 50)
            . '_' . \Illuminate\Support\Str::slug($branch->name)
            . '_' . date('Y-m-d') . '.xlsx';

        // Use multi-sheet Excel export
        return Excel::download(
            new \App\Exports\MultiCourseMarksTemplateExport(
                $courseIds,
                $lessonIds ?? [],
                $moduleIds ?? [],
                $request->branch_id,
                $request->term_id,
                $assessmentType,
                $marksOutOf,
                $date,
                $examId,
                $request->exam_name
            ),
            $filename
        );
    }

    /**
     * Upload marks from CSV file (preview only - doesn't save)
     */
    public function uploadMarks(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'csv_file' => 'required|file|mimes:csv,txt',
            'branch_id' => 'required|exists:branches,id',
            'course_id' => 'required|exists:courses,id',
            'lesson_id' => 'required_without:module_id|nullable|exists:lessons,id',
            'module_id' => 'nullable|exists:modules,id',
            'term_id' => 'required|exists:terms,id',
            'assessment_type' => 'required|in:test,exam',
            'marks_out_of' => 'required_if:assessment_type,test|numeric|min:1',
            'test_date' => 'required_if:assessment_type,test|date',
            'exam_id' => 'required_if:assessment_type,exam|exists:exams,id',
            'exam_date' => 'required_if:assessment_type,exam|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $teacher = auth('teacher')->user();

        $isModuleExam = $request->assessment_type === 'exam' && $request->module_id;
        $assigned = $this->teacherAssignedToMarkContext(
            (int) $teacher->id,
            (int) $request->branch_id,
            (int) $request->course_id,
            $request->lesson_id ? (int) $request->lesson_id : null,
            $isModuleExam ? (int) $request->module_id : null
        );

        if (!$assigned) {
            return response()->json([
                'success' => false,
                'message' => 'You are not assigned to this lesson in this course/branch.'
            ], 403);
        }

        if ($request->assessment_type === 'exam' && !$this->examMatchesMarkContext(
            (int) $request->exam_id,
            (int) $request->branch_id,
            (int) $request->course_id,
            (int) $request->term_id,
            $request->lesson_id ? (int) $request->lesson_id : null,
            $isModuleExam ? (int) $request->module_id : null
        )) {
            return response()->json([
                'success' => false,
                'message' => 'The selected exam is not assigned to this branch, course, lesson, and term.',
                'errors' => ['exam_id' => ['Choose an exam assigned to the selected teaching context.']],
            ], 422);
        }

        try {
            $file = $request->file('csv_file');
            $path = $file->getRealPath();
            $rows = array_map('str_getcsv', file($path));

            if (empty($rows)) {
                return response()->json([
                    'success' => false,
                    'message' => 'CSV file is empty'
                ], 400);
            }

            // Skip metadata rows (starting with #) and find the header row
            $headerRow = null;
            $dataStartIndex = 0;

            foreach ($rows as $index => $row) {
                if (empty($row)) continue;
                if (isset($row[0]) && str_starts_with($row[0], '#')) continue;
                if (isset($row[0]) && str_starts_with($row[0], 'Student ID')) {
                    $headerRow = $row;
                    $dataStartIndex = $index + 1;
                    break;
                }
            }

            if (!$headerRow) {
                return response()->json([
                    'success' => false,
                    'message' => 'Could not find header row in CSV. Expected header: Student ID, Registration Number, Student Name, Mark'
                ], 400);
            }

            // Parse column indices
            $studentIdIndex = array_search('Student ID', $headerRow);
            $regNumberIndex = array_search('Registration Number', $headerRow);
            $studentNameIndex = array_search('Student Name', $headerRow);
            $markIndex = array_search('Mark', $headerRow);

            if ($studentIdIndex === false || $markIndex === false) {
                return response()->json([
                    'success' => false,
                    'message' => 'CSV header is missing required columns: Student ID, Mark'
                ], 400);
            }

            $marksCreated = 0;
            $marksFailed = [];
            $marksUpdated = 0;

            // Process data rows
            for ($i = $dataStartIndex; $i < count($rows); $i++) {
                $row = $rows[$i];

                if (empty($row) || count($row) < max($studentIdIndex, $markIndex) + 1) {
                    continue; // Skip empty or malformed rows
                }

                $studentId = trim($row[$studentIdIndex] ?? '');
                $markValue = trim($row[$markIndex] ?? '');

                // Validate student ID
                if (!is_numeric($studentId) || $studentId <= 0) {
                    $marksFailed[] = "Row " . ($i + 1) . ": Invalid Student ID - {$studentId}";
                    continue;
                }

                // Validate mark value
                if ($markValue === '' || !is_numeric($markValue)) {
                    $marksFailed[] = "Row " . ($i + 1) . ": Invalid or missing mark for Student ID {$studentId}";
                    continue;
                }

                $markValue = (float) $markValue;

                // Validate mark is not negative
                if ($markValue < 0) {
                    $marksFailed[] = "Row " . ($i + 1) . ": Mark cannot be negative for Student ID {$studentId}";
                    continue;
                }

                // Check if student exists and is enrolled in this course/branch (excluding dismissed students)
                $student = \App\Models\Student::where('id', $studentId)
                    ->where('course_id', $request->course_id)
                    ->where('branch_id', $request->branch_id)
                    ->notDismissed()
                    ->first();

                if (!$student) {
                    $marksFailed[] = "Row " . ($i + 1) . ": Student ID {$studentId} not found or not enrolled in this course/branch";
                    continue;
                }

                // Prepare mark data
                $createData = [
                    'student_id' => $studentId,
                    'course_id' => $request->course_id,
                    'branch_id' => $request->branch_id,
                    'lesson_id' => $request->lesson_id,
                    'term_id' => $request->term_id,
                    'assessment_type' => $request->assessment_type,
                    'value' => $markValue,
                    'status' => 'recorded',
                ];

                if ($request->assessment_type === 'exam') {
                    $createData['exam_id'] = $request->exam_id;
                    $createData['exam_date'] = $request->exam_date;
                    $createData['marks_out_of'] = 100;
                } else {
                    $createData['marks_out_of'] = $request->marks_out_of;
                    $createData['test_date'] = $request->test_date;
                }

                // Add to preview data instead of saving
                $previewData[] = [
                    'student_id' => $studentId,
                    'student_name' => $student->full_name,
                    'reg_number' => $student->reg_number,
                    'mark' => $markValue,
                    'status' => 'new'
                ];
            }

            return response()->json([
                'success' => true,
                'preview' => true,
                'message' => 'CSV parsed successfully. Please review the marks below before confirming.',
                'marksCount' => count($previewData),
                'marksFailed' => count($marksFailed),
                'failedDetails' => $marksFailed,
                'marks' => $previewData
            ]);

        } catch (\Exception $e) {
            \Log::error('Error uploading marks from CSV', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to upload marks: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Confirm and save marks from CSV preview
     */
    public function confirmUpload(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'marks' => 'required|array',
            'marks.*.student_id' => 'required|exists:students,id',
            'marks.*.mark' => 'required|numeric|min:0',
            'branch_id' => 'required|exists:branches,id',
            'course_id' => 'required|exists:courses,id',
            'lesson_id' => 'required_without:module_id|nullable|exists:lessons,id',
            'module_id' => 'nullable|exists:modules,id',
            'term_id' => 'required|exists:terms,id',
            'assessment_type' => 'required|in:test,exam',
            'marks_out_of' => 'required_if:assessment_type,test|numeric|min:1',
            'test_date' => 'required_if:assessment_type,test|date',
            'exam_id' => 'required_if:assessment_type,exam|exists:exams,id',
            'exam_date' => 'required_if:assessment_type,exam|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $teacher = auth('teacher')->user();

        $isModuleExam = $request->assessment_type === 'exam' && $request->module_id;
        $assigned = $this->teacherAssignedToMarkContext(
            (int) $teacher->id,
            (int) $request->branch_id,
            (int) $request->course_id,
            $request->lesson_id ? (int) $request->lesson_id : null,
            $isModuleExam ? (int) $request->module_id : null
        );

        if (!$assigned) {
            return response()->json([
                'success' => false,
                'message' => 'You are not assigned to this lesson in this course/branch.'
            ], 403);
        }

        if ($request->assessment_type === 'exam' && !$this->examMatchesMarkContext(
            (int) $request->exam_id,
            (int) $request->branch_id,
            (int) $request->course_id,
            (int) $request->term_id,
            $request->lesson_id ? (int) $request->lesson_id : null,
            $isModuleExam ? (int) $request->module_id : null
        )) {
            return response()->json([
                'success' => false,
                'message' => 'The selected exam is not assigned to this branch, course, lesson, and term.',
                'errors' => ['exam_id' => ['Choose an exam assigned to the selected teaching context.']],
            ], 422);
        }

        try {
            $marksCreated = 0;
            $marksUpdated = 0;
            $marksFailed = [];

            foreach ($request->marks as $markData) {
                $studentId = $markData['student_id'];
                $markValue = (float) $markData['mark'];

                // Verify student is enrolled in this course/branch (excluding dismissed students)
                $student = \App\Models\Student::where('id', $studentId)
                    ->where('course_id', $request->course_id)
                    ->where('branch_id', $request->branch_id)
                    ->notDismissed()
                    ->first();

                if (!$student) {
                    $marksFailed[] = "Student ID {$studentId} not found or not enrolled in this course/branch";
                    continue;
                }

                // Prepare mark data
                $createData = [
                    'student_id' => $studentId,
                    'course_id' => $request->course_id,
                    'branch_id' => $request->branch_id,
                    'term_id' => $request->term_id,
                    'assessment_type' => $request->assessment_type,
                    'value' => $markValue,
                    'status' => 'recorded',
                ];

                if ($request->assessment_type === 'exam') {
                    $createData['exam_id'] = $request->exam_id;
                    $createData['exam_date'] = $request->exam_date;
                    $createData['marks_out_of'] = 100;
                    if ($isModuleExam) {
                        $createData['module_id'] = $request->module_id;
                        $createData['lesson_id'] = null;
                    } else {
                        $createData['lesson_id'] = $request->lesson_id;
                    }
                } else {
                    $createData['lesson_id'] = $request->lesson_id;
                    $createData['marks_out_of'] = $request->marks_out_of;
                    $createData['test_date'] = $request->test_date;
                }

                // Check if mark already exists
                $existingMark = Mark::where('student_id', $studentId)
                    ->where('course_id', $request->course_id)
                    ->where('branch_id', $request->branch_id)
                    ->where('term_id', $request->term_id)
                    ->where('assessment_type', $request->assessment_type)
                    ->when($isModuleExam, fn ($query) => $query->where('module_id', $request->module_id))
                    ->when(!$isModuleExam, fn ($query) => $query->where('lesson_id', $request->lesson_id));

                if ($request->assessment_type === 'test') {
                    $existingMark->where('test_date', $request->test_date);
                } else {
                    $existingMark->where('exam_id', $request->exam_id);
                }

                $existingMark = $existingMark->first();

                if ($existingMark) {
                    $existingMark->update([
                        'value' => $markValue,
                        'status' => 'updated'
                    ]);
                    $marksUpdated++;
                } else {
                    Mark::create($createData);
                    $marksCreated++;
                }
            }

            // Refresh report cards if marks were created/updated
            if ($marksCreated > 0 || $marksUpdated > 0) {
                $studentIds = array_column($request->marks, 'student_id');
                $this->refreshReportCardsForMarks($request->course_id, $request->term_id, $studentIds);
            }

            $message = "Marks saved successfully! Created: {$marksCreated}, Updated: {$marksUpdated}";
            if (!empty($marksFailed)) {
                $message .= ". Failed: " . count($marksFailed);
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'marksCreated' => $marksCreated,
                'marksUpdated' => $marksUpdated,
                'marksFailed' => count($marksFailed),
                'failedDetails' => $marksFailed
            ]);

        } catch (\Exception $e) {
            \Log::error('Error confirming marks upload', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to save marks: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Refresh report cards for students after marks are recorded
     * Removes old aggregated mark data and regenerates it from the marks table
     */
    private function refreshReportCardsForMarks($courseId, $termId, $studentIds)
    {
        try {
            $reportCardController = new \App\Http\Controllers\ReportCardController();
            
            // Get the academic year for this term
            $term = \App\Models\Term::find($termId);
            if (!$term) {
                \Log::warning('Term not found for report card refresh', ['term_id' => $termId]);
                return;
            }
            
            // For each student, find and refresh their report cards
            foreach ($studentIds as $studentId) {
                // Find all report cards for this student with the same course, year, and term
                $reportCards = \App\Models\ReportCard::where('student_id', $studentId)
                    ->where('course_id', $courseId)
                    ->where('academic_year_id', $term->academic_year_id)
                    ->where('term_id', $termId)
                    ->get();
                
                foreach ($reportCards as $reportCard) {
                    // Delete old subjects and test marks
                    foreach ($reportCard->subjects as $subject) {
                        $subject->testMarks()->delete();
                        $subject->delete();
                    }
                    
                    // Regenerate the report card data from marks table
                    $reportCardController->generateReportCardData($reportCard);
                    
                    \Log::info('Report card refreshed with new marks', [
                        'report_card_id' => $reportCard->id,
                        'student_id' => $studentId,
                        'course_id' => $courseId,
                        'term_id' => $termId
                    ]);
                }
            }
        } catch (\Exception $e) {
            \Log::error('Error refreshing report cards', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'course_id' => $courseId,
                'term_id' => $termId
            ]);
        }
    }

    /**
     * Request deletion of a mark (teacher action)
     * This creates a deletion request that requires DOS approval
     */
    public function requestDeletion(Request $request)
    {
        $teacher = auth('teacher')->user();
        
        $validated = $request->validate([
            'mark_id' => 'required|exists:marks,id',
            'reason' => 'nullable|string|max:500',
        ]);

        $mark = Mark::with(['lesson', 'lessonBranchCourses'])->findOrFail($validated['mark_id']);

        // Verify the teacher has permission to delete this mark
        $hasPermission = \App\Models\LessonBranchCourse::where('lesson_id', $mark->lesson_id)
            ->where('branch_id', $mark->branch_id)
            ->where('course_id', $mark->course_id)
            ->where('teacher_id', $teacher->id)
            ->exists();

        if (!$hasPermission) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to delete this mark.',
            ], 403);
        }

        // Check if deletion is already requested
        if ($mark->requested_deletion_at) {
            return response()->json([
                'success' => false,
                'message' => 'Deletion has already been requested for this mark.',
            ], 400);
        }

        // Request deletion (this will mark it as pending approval)
        $mark->requestDeletion($teacher->id, $validated['reason']);

        \Log::info('Mark deletion requested by teacher', [
            'mark_id' => $mark->id,
            'teacher_id' => $teacher->id,
            'reason' => $validated['reason'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Deletion request submitted. It will be reviewed by DOS.',
        ]);
    }

    /**
     * Get modules for a lesson (AJAX)
     */
    public function getModulesForLesson(Request $request, $lessonId)
    {
        $lesson = Lesson::with('modules')->findOrFail($lessonId);

        return response()->json([
            'success' => true,
            'modules' => $lesson->modules->map(function($module) {
                return [
                    'id' => $module->id,
                    'name' => $module->name,
                ];
            }),
        ]);
    }

    /**
     * Get modules for a specific course
     */
    public function getModulesForCourse(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
        ]);

        $courseId = $request->course_id;

        // Get modules through course_module_pivot relationship
        $modules = \App\Models\Module::whereHas('courses', function($query) use ($courseId) {
            $query->where('courses.id', $courseId);
        })->orderBy('name')
          ->get();

        return response()->json([
            'success' => true,
            'modules' => $modules->map(function($module) {
                return [
                    'id' => $module->id,
                    'name' => $module->name,
                ];
            }),
        ]);
    }

    private function examMatchesMarkContext(
        int $examId,
        int $branchId,
        int $courseId,
        int $termId,
        ?int $lessonId,
        ?int $moduleId = null
    ): bool {
        $moduleLessonIds = collect();
        if ($moduleId) {
            $module = \App\Models\Module::where('id', $moduleId)
                ->where('course_id', $courseId)
                ->first();
            if (!$module) {
                return false;
            }
            $moduleLessonIds = $module->lessons()->pluck('lessons.id');
        } elseif (!$lessonId) {
            return false;
        }

        return \App\Models\Exam::query()
            ->where('id', $examId)
            ->where('term_id', $termId)
            ->where(function ($query) use ($branchId, $courseId, $lessonId, $moduleId, $moduleLessonIds) {
                $query->whereHas('branchContexts', function ($contextQuery) use ($branchId, $courseId, $lessonId, $moduleId, $moduleLessonIds) {
                    $contextQuery->where('branch_id', $branchId)
                        ->where('course_id', $courseId)
                        ->when($moduleId, fn ($query) => $query->whereIn('lesson_id', $moduleLessonIds))
                        ->when(!$moduleId, fn ($query) => $query->where('lesson_id', $lessonId));
                })->orWhere(function ($legacyQuery) use ($branchId, $courseId, $lessonId, $moduleId, $moduleLessonIds) {
                    $legacyQuery->whereDoesntHave('branchContexts')
                        ->where('branch_id', $branchId)
                        ->whereHas('courses', fn ($query) => $query->where('courses.id', $courseId))
                        ->when($moduleId, function ($query) use ($moduleLessonIds) {
                            $query->whereHas('lessons', fn ($lessonQuery) => $lessonQuery->whereIn('lessons.id', $moduleLessonIds));
                        })
                        ->when(!$moduleId, function ($query) use ($lessonId) {
                            $query->whereHas('lessons', fn ($lessonQuery) => $lessonQuery->where('lessons.id', $lessonId));
                        });
                });
            })
            ->exists();
    }

    private function teacherAssignedToMarkContext(
        int $teacherId,
        int $branchId,
        int $courseId,
        ?int $lessonId,
        ?int $moduleId = null
    ): bool {
        $lessonIds = collect();
        if ($moduleId) {
            $module = \App\Models\Module::where('id', $moduleId)
                ->where('course_id', $courseId)
                ->first();
            if (!$module) {
                return false;
            }
            $lessonIds = $module->lessons()->pluck('lessons.id');
            if ($lessonIds->isEmpty()) {
                return false;
            }
        } elseif (!$lessonId) {
            return false;
        }

        return \App\Models\LessonBranchCourse::query()
            ->where('teacher_id', $teacherId)
            ->where('branch_id', $branchId)
            ->where('course_id', $courseId)
            ->when($moduleId, fn ($query) => $query->whereIn('lesson_id', $lessonIds))
            ->when(!$moduleId, fn ($query) => $query->where('lesson_id', $lessonId))
            ->exists();
    }

    /**
     * Check if a course is RTB trade
     */
    public function isRtbCourse(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
        ]);

        $course = \App\Models\Course::find($request->course_id);

        $courseType = strtolower($course->course_type ?? '');
        $isRtb = str_contains($courseType, 'rtb') || str_contains($courseType, 'trade');

        return response()->json([
            'success' => true,
            'is_rtb' => $isRtb,
            'course_type' => $course->course_type,
        ]);
    }

    /**
     * Get marks for view popup (filtered by branch, term, assessment type)
     */
    public function getMarksForView(Request $request)
    {
        $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'term_id' => 'required|exists:terms,id',
            'assessment_type' => 'required|in:test,exam',
            'course_ids' => 'required|array',
            'course_ids.*' => 'exists:courses,id',
        ]);

        $teacher = auth('teacher')->user();
        $branchId = $request->branch_id;
        $termId = $request->term_id;
        $assessmentType = $request->assessment_type;
        $courseIds = $request->course_ids;

        // Get marks for the selected courses, filtered by teacher assignments
        $marks = Mark::whereIn('course_id', $courseIds)
            ->where('branch_id', $branchId)
            ->where('term_id', $termId)
            ->where('assessment_type', $assessmentType)
            ->where(function ($query) use ($teacher) {
                // For lesson marks: check if teacher is assigned to the lesson
                $query->whereExists(function ($subQuery) use ($teacher) {
                    $subQuery->selectRaw(1)
                        ->from('lesson_branch_course as lbc')
                        ->whereColumn('lbc.lesson_id', 'marks.lesson_id')
                        ->whereColumn('lbc.branch_id', 'marks.branch_id')
                        ->whereColumn('lbc.course_id', 'marks.course_id')
                        ->where('lbc.teacher_id', $teacher->id);
                });
                // For module marks: check if teacher is assigned to any lesson in the module
                $query->orWhere(function ($subQuery) use ($teacher) {
                    $subQuery->whereNotNull('marks.module_id')
                        ->whereExists(function ($existsQuery) use ($teacher) {
                            $existsQuery->selectRaw(1)
                                ->from('lesson_module as lm')
                                ->join('lesson_branch_course as lbc', 'lbc.lesson_id', 'lm.lesson_id')
                                ->whereColumn('lm.module_id', 'marks.module_id')
                                ->whereColumn('lbc.branch_id', 'marks.branch_id')
                                ->whereColumn('lbc.course_id', 'marks.course_id')
                                ->where('lbc.teacher_id', $teacher->id);
                        });
                });
            })
            ->with(['student', 'lesson', 'module', 'course'])
            ->orderBy('student_id')
            ->get();

        // Group by course
        $groupedMarks = [];
        foreach ($marks as $mark) {
            $courseId = $mark->course_id;
            if (!isset($groupedMarks[$courseId])) {
                $groupedMarks[$courseId] = [
                    'course' => $mark->course,
                    'students' => [],
                    'assessments' => [],
                ];
            }

            // Group by student
            $studentId = $mark->student_id;
            if (!isset($groupedMarks[$courseId]['students'][$studentId])) {
                $groupedMarks[$courseId]['students'][$studentId] = [
                    'student' => $mark->student,
                    'marks' => [],
                ];
            }

            // Determine assessment key (lesson or module)
            if ($mark->module_id) {
                $assessmentKey = 'module_' . $mark->module_id;
                $assessmentName = $mark->module ? $mark->module->name : 'Unknown Module';
            } else {
                $assessmentKey = 'lesson_' . $mark->lesson_id;
                $assessmentName = $mark->lesson ? $mark->lesson->title : 'Unknown Lesson';
            }

            // Track unique assessments
            if (!isset($groupedMarks[$courseId]['assessments'][$assessmentKey])) {
                $groupedMarks[$courseId]['assessments'][$assessmentKey] = [
                    'id' => $mark->module_id ?: $mark->lesson_id,
                    'type' => $mark->module_id ? 'module' : 'lesson',
                    'name' => $assessmentName,
                    'marks_out_of' => $mark->marks_out_of ?: 100,
                ];
            }

            // Add mark to student
            $groupedMarks[$courseId]['students'][$studentId]['marks'][$assessmentKey] = [
                'value' => $mark->value,
                'marks_out_of' => $mark->marks_out_of ?: 100,
            ];
        }

        // Convert to indexed arrays for JSON response
        $result = [];
        foreach ($groupedMarks as $courseId => $data) {
            $result[] = [
                'course' => $data['course'],
                'assessments' => array_values($data['assessments']),
                'students' => array_values(array_map(function ($studentData) {
                    return [
                        'student' => $studentData['student'],
                        'marks' => $studentData['marks'],
                    ];
                }, $data['students'])),
            ];
        }

        return response()->json([
            'success' => true,
            'marks' => $result,
        ]);
    }
}
