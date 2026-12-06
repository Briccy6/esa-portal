<?php

namespace Tests\Unit;

use App\Support\StudentPaymentTranscript;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class StudentPaymentTranscriptAcademicYearTest extends TestCase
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

    public function test_registration_payment_aliases_are_summed_once_within_the_selected_academic_year(): void
    {
        DB::table('terms')->insert([
            ['id' => 1, 'academic_year_id' => 2026],
            ['id' => 2, 'academic_year_id' => 2025],
        ]);
        DB::table('student_transactions')->insert([
            ['student_id' => 42, 'term_id' => 1, 'type' => 'registration', 'status' => 'successful', 'amount' => 4000],
            ['student_id' => 42, 'term_id' => 1, 'type' => 'registration_fee', 'status' => 'paid', 'amount' => 6000],
            ['student_id' => 42, 'term_id' => 2, 'type' => 'registration_fee', 'status' => 'paid', 'amount' => 10000],
            ['student_id' => 42, 'term_id' => 1, 'type' => 'registration_fee', 'status' => 'pending', 'amount' => 5000],
        ]);

        $paidAmount = StudentPaymentTranscript::paidSumForTypeInAcademicYear(42, 'registration', 2026);

        $this->assertSame(10000.0, $paidAmount);
    }
}
