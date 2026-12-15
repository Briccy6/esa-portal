<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class StudentListExport implements WithMultipleSheets
{
    protected $courses;
    protected $branchId;
    protected $academicYearId;

    public function __construct($courses, $branchId, $academicYearId = null)
    {
        $this->courses = $courses;
        $this->branchId = $branchId;
        $this->academicYearId = $academicYearId;
    }

    public function sheets(): array
    {
        $sheets = [];

        foreach ($this->courses as $course) {
            $sheets[] = new CourseStudentSheet(
                $course,
                $this->branchId,
                $this->academicYearId
            );
        }

        return $sheets;
    }
}

class CourseStudentSheet implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    protected $course;
    protected $branchId;
    protected $academicYearId;

    public function __construct($course, $branchId, $academicYearId = null)
    {
        $this->course = $course;
        $this->branchId = $branchId;
        $this->academicYearId = $academicYearId;
    }

    public function collection()
    {
        $query = \App\Models\Student::where('course_id', $this->course->id)
            ->where('branch_id', $this->branchId);

        if ($this->academicYearId) {
            $query->where('academic_year_id', $this->academicYearId);
        }

        return $query->orderBy('full_name')
            ->get(['id', 'reg_number', 'full_name', 'sex', 'phone', 'email', 'academic_year_id']);
    }

    public function headings(): array
    {
        return [
            'Student ID',
            'Registration Number',
            'Full Name',
            'Gender',
            'Phone',
            'Email',
            'Academic Year',
        ];
    }

    public function map($student): array
    {
        return [
            $student->id,
            $student->reg_number,
            $student->full_name,
            $student->sex,
            $student->phone,
            $student->email,
            $student->academicYear->year ?? 'N/A',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
            'A' => ['width' => 15],
            'B' => ['width' => 25],
            'C' => ['width' => 30],
            'D' => ['width' => 12],
            'E' => ['width' => 18],
            'F' => ['width' => 30],
            'G' => ['width' => 18],
        ];
    }

    public function title(): string
    {
        // Sanitize sheet name (Excel has restrictions: max 31 chars, no special chars)
        $sheetName = substr($this->course->course_name, 0, 31);
        $sheetName = preg_replace('/[\\/*\[\]:?]/', '', $sheetName);
        $sheetName = trim($sheetName);
        return $sheetName;
    }
}
