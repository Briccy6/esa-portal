<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithTitle;
use Illuminate\Support\Collection;

class MultiCourseMarksTemplateExport implements WithMultipleSheets
{
    protected $courseIds;
    protected $lessonIds;
    protected $moduleIds;
    protected $branchId;
    protected $termId;
    protected $assessmentType;
    protected $marksOutOf;
    protected $date;
    protected $examId;
    protected $examName;

    public function __construct($courseIds, $lessonIds, $moduleIds, $branchId, $termId, $assessmentType, $marksOutOf, $date, $examId, $examName)
    {
        $this->courseIds = $courseIds;
        $this->lessonIds = $lessonIds;
        $this->moduleIds = $moduleIds;
        $this->branchId = $branchId;
        $this->termId = $termId;
        $this->assessmentType = $assessmentType;
        $this->marksOutOf = $marksOutOf;
        $this->date = $date;
        $this->examId = $examId;
        $this->examName = $examName;
    }

    public function sheets(): array
    {
        $sheets = [];
        $courses = \App\Models\Course::whereIn('id', $this->courseIds)->get();

        foreach ($courses as $course) {
            $sheets[] = new CourseMarksSheet(
                $course,
                $this->lessonIds,
                $this->moduleIds,
                $this->branchId,
                $this->termId,
                $this->assessmentType,
                $this->marksOutOf,
                $this->date,
                $this->examId,
                $this->examName
            );
        }

        return $sheets;
    }
}

class CourseMarksSheet implements \Maatwebsite\Excel\Concerns\FromArray, \Maatwebsite\Excel\Concerns\WithHeadings, \Maatwebsite\Excel\Concerns\WithTitle, \Maatwebsite\Excel\Concerns\WithStyles
{
    protected $course;
    protected $lessonIds;
    protected $moduleIds;
    protected $branchId;
    protected $termId;
    protected $assessmentType;
    protected $marksOutOf;
    protected $date;
    protected $examId;
    protected $examName;

    public function __construct($course, $lessonIds, $moduleIds, $branchId, $termId, $assessmentType, $marksOutOf, $date, $examId, $examName)
    {
        $this->course = $course;
        $this->lessonIds = $lessonIds;
        $this->moduleIds = $moduleIds;
        $this->branchId = $branchId;
        $this->termId = $termId;
        $this->assessmentType = $assessmentType;
        $this->marksOutOf = $marksOutOf;
        $this->date = $date;
        $this->examId = $examId;
        $this->examName = $examName;
    }

    public function title(): string
    {
        // Sanitize sheet name (Excel has restrictions: max 31 chars, no special chars)
        $sheetName = substr($this->course->course_name, 0, 31);
        $sheetName = preg_replace('/[\\/*\[\]:?]/', '', $sheetName);
        // Trim any trailing spaces
        $sheetName = trim($sheetName);
        return $sheetName;
    }

    public function array(): array
    {
        // Get students for this specific course and branch
        $students = \App\Models\Student::where('course_id', $this->course->id)
            ->where('branch_id', $this->branchId)
            ->orderBy('full_name')
            ->get(['id', 'full_name', 'reg_number']);

        // Get lessons for this course through lesson_branch_course (only those that are selected)
        $lessons = \App\Models\Lesson::whereIn('id', $this->lessonIds)
            ->whereHas('branchCourses', function($query) {
                $query->where('course_id', $this->course->id)
                      ->where('branch_id', $this->branchId);
            })
            ->get(['id', 'title']);

        // Get modules for this course through course_module_pivot (only those that are selected)
        $modules = \App\Models\Module::whereHas('courses', function($query) {
            $query->where('courses.id', $this->course->id);
        })->whereIn('id', $this->moduleIds)
          ->get(['id', 'name']);

        $data = [];

        foreach ($students as $student) {
            $row = [
                $student->id,
                $student->reg_number,
                $student->full_name,
            ];

            // Add mark columns for each lesson
            foreach ($lessons as $lesson) {
                $row[] = ''; // Empty mark field for this lesson
            }

            // Add mark columns for each module
            foreach ($modules as $module) {
                $row[] = ''; // Empty mark field for this module
            }

            $data[] = $row;
        }

        return $data;
    }

    public function headings(): array
    {
        $headings = [
            'Student ID',
            'Registration Number',
            'Student Name',
        ];

        // Get lessons for this course through lesson_branch_course
        $lessons = \App\Models\Lesson::whereIn('id', $this->lessonIds)
            ->whereHas('branchCourses', function($query) {
                $query->where('course_id', $this->course->id)
                      ->where('branch_id', $this->branchId);
            })
            ->get(['id', 'title']);

        // Add lesson headings with ID for reliable matching
        foreach ($lessons as $lesson) {
            $headings[] = 'Mark - ' . $lesson->title . ' (ID: ' . $lesson->id . ')';
        }

        // Get modules for this course through course_module_pivot
        $modules = \App\Models\Module::whereHas('courses', function($query) {
            $query->where('courses.id', $this->course->id);
        })->whereIn('id', $this->moduleIds)
          ->get(['id', 'name']);

        // Add module headings with ID for reliable matching
        foreach ($modules as $module) {
            $headings[] = 'Mark - ' . $module->name . ' (ID: ' . $module->id . ')';
        }

        return $headings;
    }

    public function styles(\PhpOffice\PhpSpreadsheet\Worksheet\Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
            'A' => ['width' => 15],
            'B' => ['width' => 25],
            'C' => ['width' => 30],
        ];
    }
}
