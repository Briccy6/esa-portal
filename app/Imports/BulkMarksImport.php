<?php

namespace App\Imports;

use App\Models\Mark;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithTitle;

class BulkMarksImport implements WithMultipleSheets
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

    public function __construct($branchId = null, $termId = null, $assessmentType = null, $marksOutOf = null, $examId = null, $teacherId = null)
    {
        $this->branchId = $branchId;
        $this->termId = $termId;
        $this->assessmentType = $assessmentType;
        $this->marksOutOf = $marksOutOf;
        $this->examId = $examId;
        $this->teacherId = $teacherId;
    }

    public function sheets(): array
    {
        // Return a sheet handler for each sheet
        return [
            new BulkMarksSheetHandler($this),
        ];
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

    public function incrementCreated()
    {
        $this->created++;
    }

    public function incrementSkipped()
    {
        $this->skipped++;
    }

    public function incrementFailed()
    {
        $this->failed++;
    }

    public function addError($error)
    {
        $this->errors[] = $error;
    }
}

class BulkMarksSheetHandler implements ToCollection, WithHeadingRow, WithTitle
{
    protected $import;
    protected $sheetName;

    public function __construct($import)
    {
        $this->import = $import;
    }

    public function title(): string
    {
        return 'Sheet';
    }

    public function collection(Collection $rows)
    {
        $this->import->processSheet($rows, $this->sheetName);
    }

    public function setSheetName($name)
    {
        $this->sheetName = $name;
    }
}

    protected function processSheet(Collection $rows)
    {
        // Get headers
        $headers = $rows->first();
        $headerKeys = array_keys($headers->toArray());

        // Extract lesson/module columns from headers (columns starting with "Mark - ")
        $markColumns = [];
        foreach ($headerKeys as $key) {
            if (strpos($key, 'Mark - ') === 0) {
                $markColumns[] = $key;
            }
        }

        // Process data rows (skip header row)
        $dataRows = $rows->slice(1);

        foreach ($dataRows as $row) {
            $rowArray = $row->toArray();

            try {
                // Validate required fields
                if (empty($rowArray['student_id'])) {
                    $this->failed++;
                    $this->errors[] = "Row skipped: Missing student_id";
                    continue;
                }

                $studentId = $rowArray['student_id'];

                // Get course_id from student's enrollment (not from module)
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

                    // Extract lesson/module name from column header
                    $markName = str_replace('Mark - ', '', $column);

                    // Try to find lesson by name (without course filter for now)
                    $lesson = \App\Models\Lesson::where('title', $markName)->first();

                    // Try to find module by name if not a lesson
                    $module = null;
                    if (!$lesson) {
                        $module = \App\Models\Module::where('name', $markName)->first();
                    }

                    $lessonId = $lesson ? $lesson->id : null;
                    $moduleId = $module ? $module->id : null;

                    // Get course from lesson or module
                    if ($lesson) {
                        $courseId = $lesson->course_id;
                    } elseif ($module && $module->courses->count() > 0) {
                        $courseId = $module->courses->first()->id;
                    }

                    // Skip if neither lesson nor module found
                    if (!$lessonId && !$moduleId) {
                        $this->failed++;
                        $this->errors[] = "Student ID {$studentId}: Could not find lesson or module '{$markName}'";
                        continue;
                    }

                    if (!$courseId) {
                        $this->failed++;
                        $this->errors[] = "Student ID {$studentId}: Could not determine course for '{$markName}'";
                        continue;
                    }

                    // Check if mark already exists (include module_id in duplicate check)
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
                        $markData['test_date'] = now();
                    }

                    // Add exam-specific fields
                    if ($this->assessmentType === 'exam') {
                        $markData['exam_date'] = now();
                        if ($this->examId) {
                            $markData['exam_id'] = $this->examId;
                        }
                    }

                    Mark::create($markData);
                    $this->created++;

                }

            } catch (\Exception $e) {
                $this->failed++;
                $studentId = isset($rowArray['student_id']) ? $rowArray['student_id'] : 'unknown';
                $this->errors[] = "Student ID {$studentId}: " . $e->getMessage();
            }
        }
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
}
