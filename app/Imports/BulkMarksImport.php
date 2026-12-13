<?php

namespace App\Imports;

use App\Models\Mark;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class BulkMarksImport implements ToCollection, WithHeadingRow
{
    protected $created = 0;
    protected $skipped = 0;
    protected $failed = 0;
    protected $errors = [];

    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            try {
                // Validate required fields
                if (empty($row['student_id']) || empty($row['mark_value']) || empty($row['assessment_type'])) {
                    $this->failed++;
                    $this->errors[] = "Row skipped: Missing required fields (student_id, mark_value, assessment_type)";
                    continue;
                }

                $studentId = $row['student_id'];
                $courseId = $row['course_id'] ?? null;
                $branchId = $row['branch_id'] ?? null;
                $lessonId = $row['lesson_id'] ?? null;
                $termId = $row['term_id'] ?? null;
                $markValue = $row['mark_value'];
                $assessmentType = strtolower($row['assessment_type']);
                $marksOutOf = $row['marks_out_of'] ?? null;

                // Validate assessment type
                if (!in_array($assessmentType, ['test', 'exam', 'assignment'])) {
                    $this->failed++;
                    $this->errors[] = "Student ID {$studentId}: Invalid assessment type '{$assessmentType}'. Must be test, exam, or assignment.";
                    continue;
                }

                // Check if mark already exists
                $existingMark = Mark::where('student_id', $studentId)
                    ->where('lesson_id', $lessonId)
                    ->where('course_id', $courseId)
                    ->where('branch_id', $branchId)
                    ->where('term_id', $termId)
                    ->where('assessment_type', $assessmentType)
                    ->first();

                if ($existingMark) {
                    $this->skipped++;
                    continue;
                }

                // Create mark
                $markData = [
                    'student_id' => $studentId,
                    'lesson_id' => $lessonId,
                    'course_id' => $courseId,
                    'branch_id' => $branchId,
                    'term_id' => $termId,
                    'assessment_type' => $assessmentType,
                    'value' => $markValue,
                ];

                // Add test-specific fields
                if ($assessmentType === 'test') {
                    $markData['marks_out_of'] = $marksOutOf;
                    $markData['test_date'] = now();
                }

                // Add exam-specific fields
                if ($assessmentType === 'exam') {
                    $markData['exam_date'] = now();
                }

                Mark::create($markData);
                $this->created++;

            } catch (\Exception $e) {
                $this->failed++;
                $studentId = isset($row['student_id']) ? $row['student_id'] : 'unknown';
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
