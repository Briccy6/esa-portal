<?php

use App\Models\AcademicYear;
use App\Models\Branch;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Mark;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Term;
use Illuminate\Support\Facades\DB;

beforeEach(function () {
    $this->teacher = Teacher::create([
        'teacher_name' => 'Marks Teacher',
        'teacher_id_number' => 'T-MARKS-001',
        'id_number' => 'ID-MARKS-001',
        'telephone' => '0780000000',
        'email' => 'marks.teacher@example.com',
        'department' => 'Training',
        'employment_type' => 'Permanent',
        'level_of_education' => 'Bachelor',
        'salary' => 0,
        'password' => bcrypt('password'),
    ]);

    $year = AcademicYear::create([
        'year' => '2026-2027',
        'starting_date' => '2026-01-01',
        'expiry_date' => '2027-01-01',
        'is_ongoing' => true,
    ]);

    $branch = Branch::create([
        'name' => 'Marks Test Branch',
        'location' => 'Kigali',
    ]);

    $course = Course::create([
        'course_name' => 'Marks Test Course',
        'abbreviation' => 'MTC',
        'course_type' => 'Science',
        'course_code' => 'MTC-001',
        'registration_fee' => 0,
        'tuition_fee' => 0,
        'practical_fee' => 0,
        'trip_fee' => 0,
    ]);

    $term = Term::create([
        'name' => 'Marks Test Term',
        'academic_year_id' => $year->id,
        'start_date' => '2026-01-01',
        'end_date' => '2026-03-31',
        'is_active' => true,
    ]);

    $student = Student::create([
        'full_name' => 'Marks Test Student',
        'sex' => 'Female',
        'email' => 'marks.student@example.com',
        'phone' => '0780000001',
        'branch_id' => $branch->id,
        'course_id' => $course->id,
        'reg_number' => 'MTC-001',
        'password' => bcrypt('password'),
        'academic_year_id' => $year->id,
    ]);

    $lesson = Lesson::create([
        'teacher_id' => $this->teacher->id,
        'course_id' => $course->id,
        'title' => 'Marks Test Lesson',
        'max_test_marks' => 20,
        'max_exam_marks' => 100,
    ]);

    DB::table('lesson_branch_course')->insert([
        'lesson_id' => $lesson->id,
        'branch_id' => $branch->id,
        'course_id' => $course->id,
        'teacher_id' => $this->teacher->id,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->mark = Mark::create([
        'student_id' => $student->id,
        'course_id' => $course->id,
        'branch_id' => $branch->id,
        'lesson_id' => $lesson->id,
        'term_id' => $term->id,
        'assessment_type' => 'test',
        'value' => 12,
        'marks_out_of' => 20,
        'test_date' => '2026-03-10',
        'status' => 'recorded',
    ]);

    $this->examMark = Mark::create([
        'student_id' => $student->id,
        'course_id' => $course->id,
        'branch_id' => $branch->id,
        'lesson_id' => $lesson->id,
        'term_id' => $term->id,
        'assessment_type' => 'exam',
        'value' => 76,
        'marks_out_of' => 100,
        'exam_date' => '2026-03-20',
        'status' => 'recorded',
    ]);

    $this->actingAs($this->teacher, 'teacher');
});

it('shows recorded marks and offers an edit action', function () {
    $this->get(route('teacher.marks.view'))
        ->assertOk()
        ->assertSee('12/20')
        ->assertSee('Exam · Mar 20, 2026')
        ->assertSee('76/100')
        ->assertSee(route('teacher.marks.edit', $this->mark->id), false);

    $this->get(route('teacher.marks.edit', $this->mark->id))
        ->assertOk()
        ->assertSee('Edit Test · Mar 10, 2026');
});

it('validates and saves corrected marks for the assigned assessment', function () {
    $url = route('teacher.marks.update', $this->mark->id);

    $this->putJson($url, [
        'marks' => [$this->mark->id => ['value' => 21]],
    ])->assertUnprocessable();

    $this->assertDatabaseHas('marks', [
        'id' => $this->mark->id,
        'value' => 12,
    ]);

    $this->putJson($url, [
        'marks' => [$this->mark->id => ['value' => 17]],
    ])->assertOk()
        ->assertJsonPath('success', true);

    $this->assertDatabaseHas('marks', [
        'id' => $this->mark->id,
        'value' => 17,
        'status' => 'updated',
    ]);

    $this->get(route('teacher.marks.view'))
        ->assertOk()
        ->assertSee('17/20');
});
