<?php

namespace Tests\Unit;

use App\Models\Course;
use App\Models\Student;
use App\Services\StudentCardEligibilityService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class StudentCardEligibilityServiceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('terms', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('academic_year_id');
        });

        Schema::create('student_transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('term_id')->nullable();
            $table->string('type');
            $table->string('status');
            $table->decimal('amount', 12, 2);
        });
    }

    public function test_it_counts_only_successful_card_fee_payments_in_the_students_academic_year(): void
    {
        DB::table('terms')->insert([
            ['id' => 1, 'academic_year_id' => 2026],
            ['id' => 2, 'academic_year_id' => 2025],
        ]);
        DB::table('student_transactions')->insert([
            ['student_id' => 42, 'term_id' => 1, 'type' => 'student_card', 'status' => 'successful', 'amount' => 1500],
            ['student_id' => 42, 'term_id' => 2, 'type' => 'student_card', 'status' => 'successful', 'amount' => 2000],
            ['student_id' => 42, 'term_id' => 1, 'type' => 'student_card', 'status' => 'failed', 'amount' => 500],
        ]);

        $result = app(StudentCardEligibilityService::class)->check($this->student());

        $this->assertSame(1500.0, $result['paid_amount']);
        $this->assertSame(500.0, $result['amount_due']);
        $this->assertTrue($result['profile_complete']);
        $this->assertFalse($result['payment_complete']);
        $this->assertFalse($result['eligible']);
    }

    public function test_it_requires_profile_completion_even_when_the_card_fee_is_paid(): void
    {
        DB::table('terms')->insert(['id' => 1, 'academic_year_id' => 2026]);
        DB::table('student_transactions')->insert([
            'student_id' => 42,
            'term_id' => 1,
            'type' => 'student_card',
            'status' => 'paid',
            'amount' => 2000,
        ]);

        $result = app(StudentCardEligibilityService::class)->check($this->student(['email' => null]));

        $this->assertTrue($result['payment_complete']);
        $this->assertFalse($result['profile_complete']);
        $this->assertContains('Email address', $result['missing_profile_fields']);
        $this->assertFalse($result['eligible']);
    }

    public function test_it_allows_issue_only_after_profile_and_current_year_fee_are_complete(): void
    {
        DB::table('terms')->insert(['id' => 1, 'academic_year_id' => 2026]);
        DB::table('student_transactions')->insert([
            'student_id' => 42,
            'term_id' => 1,
            'type' => 'student_card',
            'status' => 'successful',
            'amount' => 2000,
        ]);

        $result = app(StudentCardEligibilityService::class)->check($this->student());

        $this->assertTrue($result['eligible']);
        $this->assertSame(0.0, $result['amount_due']);
    }

    public function test_it_does_not_count_an_old_payment_without_an_academic_year_assignment(): void
    {
        DB::table('terms')->insert(['id' => 1, 'academic_year_id' => 2025]);
        DB::table('student_transactions')->insert([
            'student_id' => 42,
            'term_id' => 1,
            'type' => 'student_card',
            'status' => 'successful',
            'amount' => 2000,
        ]);

        $result = app(StudentCardEligibilityService::class)->check(
            $this->student(['academic_year_id' => null])
        );

        $this->assertSame(0.0, $result['paid_amount']);
        $this->assertSame(2000.0, $result['amount_due']);
        $this->assertFalse($result['eligible']);
    }

    private function student(array $overrides = []): Student
    {
        $student = new Student();
        $student->forceFill(array_merge([
            'id' => 42,
            'full_name' => 'Test Student',
            'email' => 'student@example.test',
            'phone' => '250700000000',
            'sex' => 'F',
            'passport_photo' => 'profile-photo',
            'passport_photo_verification_status' => 'approved',
            'identification_type' => 'national_id',
            'id_number' => 'ID-42',
            'id_photo' => 'identification-photo',
            'id_photo_verification_status' => 'approved',
            'education_level' => 'secondary',
            'academic_year_id' => 2026,
        ], $overrides));

        $course = new class extends Course
        {
            public function getFeeSnapshotForBranchAndAcademicYear($branchId = null, $academicYearId = null, $termId = null)
            {
                return (object) ['student_card_fee' => 2000];
            }
        };
        $student->setRelation('course', $course);

        return $student;
    }
}
