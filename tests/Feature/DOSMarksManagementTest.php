<?php

use App\Models\AcademicYear;
use App\Models\Branch;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Mark;
use App\Models\Staff;
use App\Models\Student;
use App\Models\Term;
use App\Models\Teacher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->dos = Staff::create([
        'name' => 'DOS Marks Manager',
        'role' => 'DOS',
        'email' => 'dos.marks@example.com',
        'password' => bcrypt('password'),
    ]);

    $year = AcademicYear::create([
        'year' => '2026-2027',
        'starting_date' => '2026-01-01',
        'expiry_date' => '2027-01-01',
        'is_ongoing' => true,
    ]);

    $this->branch = Branch::create(['name' => 'DOS Marks Branch', 'location' => 'Kigali']);
    $this->otherBranch = Branch::create(['name' => 'Other Marks Branch', 'location' => 'Kigali']);
    $this->course = Course::create([
        'course_name' => 'DOS Marks Course',
        'abbreviation' => 'DMC',
        'course_type' => 'Science',
        'course_code' => 'DMC-001',
        'registration_fee' => 0,
        'tuition_fee' => 0,
        'practical_fee' => 0,
        'trip_fee' => 0,
    ]);
    $this->term = Term::create([
        'name' => 'Term 1',
        'academic_year_id' => $year->id,
        'start_date' => '2026-01-01',
        'end_date' => '2026-03-31',
        'is_active' => true,
    ]);
    $teacher = Teacher::create([
        'teacher_name' => 'DOS Marks Teacher',
        'teacher_id_number' => 'DOS-MARK-T001',
        'id_number' => 'DOS-MARK-ID001',
        'telephone' => '0780000002',
        'email' => 'dos.marks.teacher@example.com',
        'department' => 'Training',
        'employment_type' => 'Permanent',
        'level_of_education' => 'Bachelor',
        'salary' => 0,
        'password' => bcrypt('password'),
    ]);
    $this->lesson = Lesson::create([
        'teacher_id' => $teacher->id,
        'title' => 'Algebra',
        'max_test_marks' => 20,
        'max_exam_marks' => 100,
    ]);

    foreach ([$this->branch, $this->otherBranch] as $branch) {
        DB::table('lesson_branch_course')->insert([
            'lesson_id' => $this->lesson->id,
            'branch_id' => $branch->id,
            'course_id' => $this->course->id,
            'teacher_id' => $teacher->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    $studentIndex = 0;
    $createStudent = function (Branch $branch, string $regNumber) use ($year, &$studentIndex): Student {
        $studentIndex++;

        return Student::create([
            'full_name' => 'Student ' . $studentIndex,
            'sex' => 'Female',
            'email' => 'dos.marks.student.' . $studentIndex . '@example.com',
            'phone' => '07800000' . $studentIndex,
            'branch_id' => $branch->id,
            'course_id' => $this->course->id,
            'reg_number' => $regNumber,
            'password' => bcrypt('password'),
            'academic_year_id' => $year->id,
        ]);
    };
    $createTestMark = function (Student $student, string $date): Mark {
        return Mark::create([
            'student_id' => $student->id,
            'course_id' => $student->course_id,
            'branch_id' => $student->branch_id,
            'lesson_id' => $this->lesson->id,
            'term_id' => $this->term->id,
            'assessment_type' => 'test',
            'value' => 12,
            'marks_out_of' => 20,
            'test_date' => $date,
            'status' => 'recorded',
        ]);
    };

    $this->targetStudent = $createStudent($this->branch, 'DOS-MARK-001');
    $this->otherDateStudent = $createStudent($this->branch, 'DOS-MARK-002');
    $this->otherBranchStudent = $createStudent($this->otherBranch, 'DOS-MARK-003');
    $this->targetMark = $createTestMark($this->targetStudent, '2026-03-10');
    $this->otherDateMark = $createTestMark($this->otherDateStudent, '2026-03-11');
    $this->otherBranchMark = $createTestMark($this->otherBranchStudent, '2026-03-10');

    $this->actingAs($this->dos, 'staff');
});

it('shows editable lesson sessions and deletes only the selected branch and date', function () {
    $this->get(route('dos.marks.index'))
        ->assertOk()
        ->assertSee('Lesson mark sessions')
        ->assertSee('3 sessions')
        ->assertSee('Edit session marks')
        ->assertSee('Delete entire session');

    $this->get(route('dos.marks.show', $this->targetMark))
        ->assertOk()
        ->assertSee('Edit marks for this lesson session')
        ->assertSee('Delete all 1 session mark');

    $this->putJson(route('dos.marks.update', $this->targetMark), [
        'value' => 21,
        'lesson_id' => $this->lesson->id,
        'term_id' => $this->term->id,
        'test_date' => '2026-03-10',
    ])->assertUnprocessable();

    $this->assertDatabaseHas('marks', [
        'id' => $this->targetMark->id,
        'value' => 12,
    ]);

    $this->putJson(route('dos.marks.update', $this->targetMark), [
        'value' => 17,
        'lesson_id' => $this->lesson->id,
        'term_id' => $this->term->id,
        'test_date' => '2026-03-10',
    ])->assertOk()
        ->assertJsonPath('success', true);

    $this->postJson(route('dos.marks.bulk-delete'), [
        'scope' => 'student_lesson_date',
        'course_id' => $this->course->id,
        'branch_id' => $this->branch->id,
        'lesson_id' => $this->lesson->id,
        'term_id' => $this->term->id,
        'assessment_type' => 'test',
        'test_date' => '2026-03-10',
    ])->assertUnprocessable();

    $this->post(route('dos.marks.bulk-delete'), [
        'scope' => 'lesson_date',
        'course_id' => $this->course->id,
        'branch_id' => $this->branch->id,
        'lesson_id' => $this->lesson->id,
        'term_id' => $this->term->id,
        'assessment_type' => 'test',
        'test_date' => '2026-03-10',
    ])->assertRedirect();

    $this->assertDatabaseMissing('marks', ['id' => $this->targetMark->id]);
    $this->assertDatabaseHas('marks', ['id' => $this->otherDateMark->id]);
    $this->assertDatabaseHas('marks', ['id' => $this->otherBranchMark->id]);
});
