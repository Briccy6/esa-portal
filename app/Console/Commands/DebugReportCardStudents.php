<?php

namespace App\Console\Commands;

use App\Models\Student;
use App\Models\Branch;
use App\Models\Course;
use App\Models\AcademicYear;
use App\Models\Term;
use Illuminate\Console\Command;

class DebugReportCardStudents extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'report-cards:debug-students
                            {--branch= : Filter by branch name or ID}
                            {--course= : Filter by course name or ID}
                            {--year= : Filter by academic year}
                            {--term= : Filter by term name or ID}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Debug which students would be selected for report card generation';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('═══ Report Card Student Debug Tool ═══');
        $this->newLine();

        // Get filter values
        $branchFilter = $this->option('branch');
        $courseFilter = $this->option('course');
        $yearFilter = $this->option('year');
        $termFilter = $this->option('term');

        // Display available options if no filters provided
        if (!$branchFilter && !$courseFilter && !$yearFilter) {
            $this->info('Available branches:');
            $branches = Branch::orderBy('name')->get(['id', 'name']);
            foreach ($branches as $branch) {
                $this->line("  {$branch->id}: {$branch->name}");
            }
            $this->newLine();

            $this->info('Available courses:');
            $courses = Course::orderBy('course_name')->get(['id', 'course_name']);
            foreach ($courses as $course) {
                $this->line("  {$course->id}: {$course->course_name}");
            }
            $this->newLine();

            $this->info('Available academic years:');
            $years = AcademicYear::orderBy('year', 'desc')->get(['id', 'year']);
            foreach ($years as $year) {
                $this->line("  {$year->id}: {$year->year}");
            }
            $this->newLine();

            $this->info('Available terms:');
            $terms = Term::with('academicYear')->orderBy('start_date', 'desc')->get(['id', 'name', 'academic_year_id']);
            foreach ($terms as $term) {
                $this->line("  {$term->id}: {$term->name} ({$term->academicYear->year ?? 'N/A'})");
            }
            $this->newLine();

            $this->warn('Please provide at least one filter. Example:');
            $this->line('  php artisan report-cards:debug-students --branch="Kigali" --course="MCB" --year="2026-2027"');
            return;
        }

        // Build query
        $query = Student::with(['branch', 'course', 'academicYear', 'enrollmentTerm']);

        // Apply filters
        if ($branchFilter) {
            if (is_numeric($branchFilter)) {
                $query->where('branch_id', $branchFilter);
            } else {
                $query->whereHas('branch', fn($q) => $q->where('name', 'like', "%{$branchFilter}%"));
            }
        }

        if ($courseFilter) {
            if (is_numeric($courseFilter)) {
                $query->where('course_id', $courseFilter);
            } else {
                $query->whereHas('course', fn($q) => $q->where('course_name', 'like', "%{$courseFilter}%"));
            }
        }

        if ($yearFilter) {
            if (is_numeric($yearFilter)) {
                $query->where('academic_year_id', $yearFilter);
            } else {
                $query->whereHas('academicYear', fn($q) => $q->where('year', 'like', "%{$yearFilter}%"));
            }
        }

        if ($termFilter) {
            if (is_numeric($termFilter)) {
                $query->where('enrollment_term_id', $termFilter);
            } else {
                $query->whereHas('enrollmentTerm', fn($q) => $q->where('name', 'like', "%{$termFilter}%"));
            }
        }

        $students = $query->get();

        $this->info("Found {$students->count()} student(s) matching criteria:");
        $this->newLine();

        if ($students->isEmpty()) {
            $this->warn('No students found with the given filters.');
            $this->newLine();
            $this->info('Try running without filters to see all students:');
            $this->line('  php artisan report-cards:debug-students');
            return;
        }

        $this->table(
            ['ID', 'Name', 'Reg Number', 'Branch', 'Course', 'Academic Year', 'Enrollment Term'],
            $students->map(function ($student) {
                return [
                    $student->id,
                    $student->full_name,
                    $student->reg_number,
                    $student->branch->name ?? 'N/A',
                    $student->course->course_name ?? 'N/A',
                    $student->academicYear->year ?? 'N/A',
                    $student->enrollmentTerm ? $student->enrollmentTerm->name : 'Not set',
                ];
            })->toArray()
        );

        $this->newLine();
        $this->info('Student Details:');
        $this->newLine();

        foreach ($students as $student) {
            $this->line("━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━");
            $this->line("ID: {$student->id}");
            $this->line("Name: {$student->full_name}");
            $this->line("Reg Number: {$student->reg_number}");
            $this->line("Branch ID: {$student->branch_id} ({$student->branch->name ?? 'N/A'})");
            $this->line("Course ID: {$student->course_id} ({$student->course->course_name ?? 'N/A'})");
            $this->line("Academic Year ID: {$student->academic_year_id} ({$student->academicYear->year ?? 'N/A'})");
            $this->line("Enrollment Term ID: {$student->enrollment_term_id} ({$student->enrollmentTerm ? $student->enrollmentTerm->name : 'Not set'})");
            $this->newLine();
        }

        $this->newLine();
        $this->info('To generate report cards for these students, use the web interface with:');
        $this->line("  Branch: {$students->first()->branch->name ?? 'N/A'}");
        $this->line("  Course: {$students->first()->course->course_name ?? 'N/A'}");
        $this->line("  Academic Year: {$students->first()->academicYear->year ?? 'N/A'}");
    }
}
