<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Drop the unique constraint if it exists using raw SQL
        try {
            DB::statement("ALTER TABLE report_card_subjects DROP INDEX IF EXISTS unique_report_subject");
        } catch (\Exception $e) {
            // Index might not exist, continue
        }

        Schema::table('report_card_subjects', function (Blueprint $table) {
            // Make lesson_id nullable to allow course-level assessments
            $table->foreignId('lesson_id')->nullable()->change();

            // Add a new unique constraint that allows null lesson_id
            // This allows one course-level subject per report card (lesson_id = null)
            // plus one subject per lesson
            $table->unique(['report_card_id', 'lesson_id'], 'unique_report_subject_nullable');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('report_card_subjects', function (Blueprint $table) {
            // Drop the nullable unique constraint
            $table->dropUnique('unique_report_subject_nullable');

            // Make lesson_id not nullable again
            $table->foreignId('lesson_id')->nullable(false)->change();

            // Restore the original unique constraint
            $table->unique(['report_card_id', 'lesson_id'], 'unique_report_subject');
        });
    }
};
