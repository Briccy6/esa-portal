<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Add module_id and included_lessons columns to report_card_subjects.
     */
    public function up(): void
    {
        Schema::table('report_card_subjects', function (Blueprint $table) {
            // Add module_id (nullable) for RTB courses
            $table->unsignedBigInteger('module_id')->nullable()->after('lesson_id');
            $table->foreign('module_id')->references('id')->on('modules')->onDelete('set null');

            // Add included_lessons (JSON) to store lesson list with their test percentages
            $table->json('included_lessons')->nullable()->after('module_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('report_card_subjects', function (Blueprint $table) {
            $table->dropForeign(['module_id']);
            $table->dropColumn(['module_id', 'included_lessons']);
        });
    }
};
