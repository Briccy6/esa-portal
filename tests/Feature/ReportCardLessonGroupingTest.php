<?php

use App\Http\Controllers\ReportCardController;
use App\Models\AcademicYear;
use App\Models\Branch;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\LessonBranchCourse;
use App\Models\Mark;
use App\Models\Module;
use App\Models\ReportCard;
use App\Models\Student;
use App\Models\Term;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->academicYear = AcademicYear::create([
        'year' => '2026-2027',
        'starting_date' => '2026-01-01',
        'expiry_date' => '2027-01-01',
        'is_ongoing' => true,
    ]);

    $this->branch = Branch::create(['name' => 'Report Card Branch', 'location' => 'Kigali']);
    $this->course = Course::create([
        'course_name' => 'Report Card Course',
        'abbreviation' => 'RCC',
        'course_type' => 'RTB Trade',
        'course_code' => 'RCC-001',
        'registration_fee' => 0,
        'tuition_fee' => 0,
        'practical_fee' => 0,
        'trip_fee' => 0,
    ]);

    $this->term = Term::create([
        'name' => 'Term 1',
        'academic_year_id' => $this->academicYear->id,
        'start_date' => '2026-01-01',
        'end_date' => '2026-03-31',
        'is_active' => true,
    ]);
    $otherTerm = Term::create([
        'name' => 'Term 2',
        'academic_year_id' => $this->academicYear->id,
        'start_date' => '2026-04-01',
        'end_date' => '2026-06-30',
        'is_active' => false,
    ]);

    $this->student = Student::create([
        'full_name' => 'Report Card Student',
        'sex' => 'Female',
        'email' => 'report-card-student@example.com',
        'phone' => '0780000001',
        'branch_id' => $this->branch->id,
        'course_id' => $this->course->id,
        'academic_year_id' => $this->academicYear->id,
        'reg_number' => 'REPORT-CARD-001',
        'password' => bcrypt('password'),
    ]);

    $this->module = Module::create([
        'name' => 'Module One',
        'course_id' => $this->course->id,
        'academic_year_id' => $this->academicYear->id,
    ]);

    $createLesson = function (string $title, Term $term, bool $hasBranchCourse = true) {
        $lesson = Lesson::create([
            'course_id' => $this->course->id,
            'title' => $title,
            'academic_year_id' => $this->academicYear->id,
            'lesson_weight' => 1,
        ]);
        $lesson->terms()->attach($term->id);
        if ($hasBranchCourse) {
            LessonBranchCourse::create([
                'lesson_id' => $lesson->id,
                'branch_id' => $this->branch->id,
                'course_id' => $this->course->id,
            ]);
        }

        return $lesson;
    };

    $this->moduleLessonOne = $createLesson('Module Lesson One', $this->term);
    $this->moduleLessonTwo = $createLesson('Module Lesson Two', $this->term);
    $this->outOfTermLesson = $createLesson('Term Two Lesson', $otherTerm);
    $this->standaloneLesson = $createLesson('Standalone Lesson', $this->term, false);
    $this->module->lessons()->attach([
        $this->moduleLessonOne->id,
        $this->moduleLessonTwo->id,
        $this->outOfTermLesson->id,
    ]);

    foreach ([
        [$this->moduleLessonOne, 12, 20, 'test'],
        [$this->moduleLessonTwo, 16, 20, 'test'],
        [$this->outOfTermLesson, 20, 20, 'test'],
        [$this->standaloneLesson, 15, 30, 'test'],
    ] as [$lesson, $value, $max, $assessmentType]) {
        Mark::create([
            'student_id' => $this->student->id,
            'course_id' => $this->course->id,
            'branch_id' => $this->branch->id,
            'lesson_id' => $lesson->id,
            'term_id' => $this->term->id,
            'assessment_type' => $assessmentType,
            'value' => $value,
            'marks_out_of' => $max,
            'status' => 'recorded',
        ]);
    }

    Mark::create([
        'student_id' => $this->student->id,
        'course_id' => $this->course->id,
        'branch_id' => $this->branch->id,
        'lesson_id' => $this->moduleLessonOne->id,
        'module_id' => $this->module->id,
        'term_id' => $this->term->id,
        'assessment_type' => 'exam',
        'value' => 70,
        'marks_out_of' => 100,
        'status' => 'recorded',
    ]);

    $this->reportCard = ReportCard::create([
        'student_id' => $this->student->id,
        'academic_year_id' => $this->academicYear->id,
        'term_id' => $this->term->id,
        'course_id' => $this->course->id,
    ]);
});

it('groups current-term RTB lessons under their module and includes their marks', function () {
    app(ReportCardController::class)->generateReportCardData($this->reportCard);

    $subjects = $this->reportCard->subjects()->get()->keyBy('subject_name');
    $names = $subjects->keys()->all();

    expect($names)->toHaveCount(2)
        ->toContain('Module One', 'Standalone Lesson')
        ->not->toContain('Module Lesson One', 'Term Two Lesson');
    expect((float) $subjects['Module One']->test_average)->toBe(70.0)
        ->and((float) $subjects['Module One']->exam_mark)->toBe(70.0)
        ->and((float) $subjects['Standalone Lesson']->test_average)->toBe(50.0);
    
    // Verify module_id is stored for module subjects
    expect($subjects['Module One']->module_id)->toBe($this->module->id);
    expect($subjects['Module One']->included_lessons)->not->toBeNull();
    expect(collect($subjects['Module One']->included_lessons)->pluck('lesson_id')->toArray())
        ->toContain($this->moduleLessonOne->id, $this->moduleLessonTwo->id)
        ->not->toContain($this->outOfTermLesson->id);
});

it('keeps REB combination lessons separate even when they belong to a module', function () {
    $this->course->update(['course_type' => 'REB Combination']);

    app(ReportCardController::class)->generateReportCardData($this->reportCard);

    $subjects = $this->reportCard->subjects()->get()->keyBy('subject_name');
    $names = $subjects->keys()->all();

    expect($names)->toHaveCount(3)
        ->toContain('Module Lesson One', 'Module Lesson Two', 'Standalone Lesson')
        ->not->toContain('Module One', 'Term Two Lesson');
    expect((float) $subjects['Module Lesson One']->test_average)->toBe(60.0)
        ->and((float) $subjects['Module Lesson One']->exam_mark)->toBe(70.0)
        ->and((float) $subjects['Module Lesson Two']->test_average)->toBe(80.0);
});

it('lesson not in any module appears as its own row for RTB', function () {
    // This test is already covered by the first test which includes Standalone Lesson
    // Standalone Lesson is not in any module but appears as its own row
    app(ReportCardController::class)->generateReportCardData($this->reportCard);

    $subjects = $this->reportCard->subjects()->get()->keyBy('subject_name');
    
    expect($subjects->has('Standalone Lesson'))->toBeTrue();
    expect($subjects['Standalone Lesson']->module_id)->toBeNull();
    expect($subjects['Standalone Lesson']->included_lessons)->toBeNull();
});
