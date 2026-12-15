<?php

namespace App\Imports;

use App\Models\Mark;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\BeforeSheet;

class BulkMarksImport implements WithEvents, WithHeadingRow
{
    protected $created = 0;
    protected $skipped = 0;
    protected $failed = 0;
    protected $errors = [];
    protected $branchId;
    protected $termId;
    protected $assessmentType;
    protected $marksOutOf;
    protected $examId;
    protected $teacherId;
    protected $testDate;
    protected $examDate;
    protected $previewMode = false;

    public function __construct($branchId = null, $termId = null, $assessmentType = null, $marksOutOf = null, $examId = null, $teacherId = null, $testDate = null, $examDate = null)
    {
        $this->branchId = $branchId;
        $this->termId = $termId;
        $this->assessmentType = $assessmentType;
        $this->marksOutOf = $marksOutOf;
        $this->examId = $examId;
        $this->teacherId = $teacherId;
        $this->testDate = $testDate;
        $this->examDate = $examDate;
    }

    public function setPreviewMode($mode = true)
    {
        $this->previewMode = $mode;
    }

    public function registerEvents(): array
    {
        return [
            BeforeSheet::class => function (BeforeSheet $event) {
                // Process each sheet as it's loaded
                $sheet = $event->sheet;
                $rows = $sheet->toCollection();
                $this->processSheet($rows, $sheet->getTitle());
            },
        ];
    }

    public function collection(Collection $rows)
    {
        // This is called for the first sheet, but we handle all sheets in BeforeSheet event
        // So we can leave this empty or use it as a fallback
    }

    public function getResult()
    {
        return [
            'created' => $this->created,
            'skipped' => $this->skipped,
            'failed' => $this->failed,
            'errors' => $this->errors,
        ];
    }

    protected function processSheet(Collection $rows, $sheetName = null)
    {
        // Get headers
        $headers = $rows->first();
        if (!$headers) {
            return; // Empty sheet
        }
        $headerKeys = array_keys($headers->toArray());

        // Extract lesson/module columns from headers (columns starting with "mark_-_")
        // Laravel Excel slug converts "Mark - " to "mark_-_"
        $markColumns = [];
        foreach ($headerKeys as $key) {
            if (strpos($key, 'mark_-_') === 0 || strpos($key, 'mark - ') === 0) {
                $markColumns[] = $key;
            }
        }

        // Process data rows (no longer skipping first row with slice(1))
        // WithHeadingRow already skips the header row
        foreach ($rows as $row) {
            $rowArray = $row->toArray();

            try {
                // Validate required fields
                if (empty($rowArray['student_id'])) {
                    $this->failed++;
                    $this->errors[] = "Row skipped: Missing student_id";
                    continue;
                }

                $studentId = $rowArray['student_id'];

                // Get course_id from student's enrollment
                $student = \App\Models\Student::find($studentId);
                if (!$student) {
                    $this->failed++;
                    $this->errors[] = "Student ID {$studentId}: Student not found";
                    continue;
                }
                $courseId = $student->course_id;

                // Process each mark column (lesson/module)
                foreach ($markColumns as $column) {
                    $markValue = $rowArray[$column] ?? null;

                    // Skip if no mark value
                    if ($markValue === null || $markValue === '') {
                        continue;
                    }

                    // Extract lesson/module ID from column header
                    // Pattern: "mark_-_lesson_title_(id_xxx)" or "mark_-_module_name_(id_xxx)"
                    $lessonId = null;
                    $moduleId = null;

                    // Try to extract ID from pattern like "(id: 123)" or "(id:123)"
                    if (preg_match('/\(id:\s*(\d+)\)/i', $column, $matches)) {
                        $id = (int) $matches[1];

                        // Determine if it's a lesson or module by checking if the name exists
                        $lesson = \App\Models\Lesson::find($id);
                        if ($lesson) {
                            $lessonId = $id;
                        } else {
                            $module = \App\Models\Module::find($id);
                            if ($module) {
                                $moduleId = $id;
                            }
                        }
                    }

                    // Fallback: try to find by name if ID extraction failed
                    if (!$lessonId && !$moduleId) {
                        $markName = preg_replace('/^mark_-_|^mark - /i', '', $column);
                        $markName = preg_replace('/\s*\(id:\s*\d+\)/i', '', $markName);
                        $markName = trim($markName);

                        $lesson = \App\Models\Lesson::where('title', $markName)->first();
                        if ($lesson) {
                            $lessonId = $lesson->id;
                        } else {
                            $module = \App\Models\Module::where('name', $markName)->first();
                            if ($module) {
                                $moduleId = $module->id;
                            }
                        }
                    }

                    // Skip if neither lesson nor module found
                    if (!$lessonId && !$moduleId) {
                        $this->failed++;
                        $this->errors[] = "Student ID {$studentId}: Could not find lesson or module from column '{$column}'";
                        continue;
                    }

                    // Validate teacher assignment to this lesson/module
                    $isAssigned = false;
                    if ($lessonId) {
                        $isAssigned = \App\Models\LessonBranchCourse::where('teacher_id', $this->teacherId)
                            ->where('lesson_id', $lessonId)
                            ->where('branch_id', $this->branchId)
                            ->where('course_id', $courseId)
                            ->exists();
                    } elseif ($moduleId) {
                        // For modules, check if teacher is assigned to any lesson in this module
                        $module = \App\Models\Module::find($moduleId);
                        if ($module) {
                            $lessonIds = $module->lessons()->pluck('lessons.id');
                            $isAssigned = \App\Models\LessonBranchCourse::where('teacher_id', $this->teacherId)
                                ->whereIn('lesson_id', $lessonIds)
                                ->where('branch_id', $this->branchId)
                                ->where('course_id', $courseId)
                                ->exists();
                        }
                    }

                    if (!$isAssigned) {
                        $this->failed++;
                        $this->errors[] = "Student ID {$studentId}: You are not assigned to " . ($lessonId ? "lesson {$lessonId}" : "module {$moduleId}") . " in this course and branch";
                        continue;
                    }

                    // Validate mark value is numeric and within range
                    if (!is_numeric($markValue)) {
                        $this->failed++;
                        $this->errors[] = "Student ID {$studentId}: Invalid mark value '{$markValue}' for column '{$column}'";
                        continue;
                    }

                    $markValue = (float) $markValue;

                    // Validate mark is not negative
                    if ($markValue < 0) {
                        $this->failed++;
                        $this->errors[] = "Student ID {$studentId}: Mark cannot be negative (value: {$markValue})";
                        continue;
                    }

                    // Validate mark does not exceed maximum
                    $maximum = $this->assessmentType === 'exam' ? 100 : ($this->marksOutOf ?? 100);
                    if ($markValue > $maximum) {
                        $this->failed++;
                        $this->errors[] = "Student ID {$studentId}: Mark {$markValue} exceeds maximum of {$maximum}";
                        continue;
                    }

                    // Check if mark already exists
                    $duplicateCheck = Mark::where('student_id', $studentId)
                        ->where('course_id', $courseId)
                        ->where('branch_id', $this->branchId)
                        ->where('term_id', $this->termId)
                        ->where('assessment_type', $this->assessmentType);

                    if ($moduleId) {
                        $duplicateCheck->where('module_id', $moduleId);
                    } else {
                        $duplicateCheck->where('lesson_id', $lessonId);
                    }

                    $existingMark = $duplicateCheck->first();

                    if ($existingMark) {
                        $this->skipped++;
                        continue;
                    }

                    // Create mark
                    $markData = [
                        'student_id' => $studentId,
                        'lesson_id' => $lessonId,
                        'course_id' => $courseId,
                        'branch_id' => $this->branchId,
                        'term_id' => $this->termId,
                        'assessment_type' => $this->assessmentType,
                        'value' => $markValue,
                        'module_id' => $moduleId,
                    ];

                    // Add test-specific fields
                    if ($this->assessmentType === 'test') {
                        $markData['marks_out_of'] = $this->marksOutOf;
                        $markData['test_date'] = $this->testDate ?: now();
                    }

                    // Add exam-specific fields
                    if ($this->assessmentType === 'exam') {
                        $markData['marks_out_of'] = 100; // Exams are always out of 100
                        $markData['exam_date'] = $this->examDate ?: now();
                        if ($this->examId) {
                            $markData['exam_id'] = $this->examId;
                        }
                    }

                    // Only create marks if not in preview mode
                    if (!$this->previewMode) {
                        Mark::create($markData);
                    }
                    $this->created++;

                }

            } catch (\Exception $e) {
                $this->failed++;
                $studentId = isset($rowArray['student_id']) ? $rowArray['student_id'] : 'unknown';
                $this->errors[] = "Student ID {$studentId}: " . $e->getMessage();
            }
        }
    }
}
