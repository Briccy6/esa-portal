<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class StudentMarksTemplateExport implements FromArray, WithHeadings, WithStyles
{
    protected $students;

    public function __construct(array $students)
    {
        $this->students = $students;
    }

    public function array(): array
    {
        $data = [];
        
        foreach ($this->students as $student) {
            $data[] = [
                $student['student_id'],
                $student['reg_number'],
                $student['full_name'],
                $student['course_id'],
                $student['course_name'],
                $student['branch_id'],
                $student['branch_name'],
                $student['lesson_id'],
                $student['lesson_title'],
                $student['term_id'],
                $student['term_name'],
                '', // Mark Value (to be filled)
                '', // Assessment Type (test/exam/assignment)
                '', // Marks Out Of (for tests)
            ];
        }
        
        return $data;
    }

    public function headings(): array
    {
        return [
            'Student ID',
            'Registration Number',
            'Full Name',
            'Course ID',
            'Course Name',
            'Branch ID',
            'Branch Name',
            'Lesson ID',
            'Lesson Title',
            'Term ID',
            'Term Name',
            'Mark Value',
            'Assessment Type (test/exam/assignment)',
            'Marks Out Of (for tests only)',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
