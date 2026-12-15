<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Copy existing modules.course_id values into course_module_pivot,
     * then make course_id nullable in modules table.
     */
    public function up(): void
    {
        // Check if modules table has course_id column
        if (!Schema::hasColumn('modules', 'course_id')) {
            return; // Column already removed or doesn't exist
        }

        // Check if course_module_pivot table exists
        if (!Schema::hasTable('course_module_pivot')) {
            return; // Pivot table doesn't exist yet
        }

        // Copy existing course_id values to pivot table (safe to run twice)
        // Only copy rows that don't already exist in the pivot
        DB::statement("
            INSERT IGNORE INTO course_module_pivot (module_id, course_id, created_at, updated_at)
            SELECT id, course_id, NOW(), NOW()
            FROM modules
            WHERE course_id IS NOT NULL
            AND NOT EXISTS (
                SELECT 1 FROM course_module_pivot
                WHERE course_module_pivot.module_id = modules.id
                AND course_module_pivot.course_id = modules.course_id
            )
        ");

        // Make course_id nullable in modules table
        Schema::table('modules', function (Blueprint $table) {
            $table->unsignedBigInteger('course_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     * Restore course_id as not nullable (requires data in pivot).
     */
    public function down(): void
    {
        // This is a destructive reverse - only run if you're sure
        // In production, you'd need to restore course_id from pivot first
        Schema::table('modules', function (Blueprint $table) {
            $table->unsignedBigInteger('course_id')->nullable(false)->change();
        });
    }
};
