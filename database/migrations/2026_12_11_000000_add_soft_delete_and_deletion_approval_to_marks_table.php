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
        Schema::table('marks', function (Blueprint $table) {
            // Check if columns already exist before adding (for production safety)
            if (!Schema::hasColumn('marks', 'deleted_at')) {
                $table->softDeletes()->after('exam_date');
            }
            
            if (!Schema::hasColumn('marks', 'requested_deletion_at')) {
                $table->timestamp('requested_deletion_at')->nullable()->after('deleted_at');
            }
            
            if (!Schema::hasColumn('marks', 'requested_deletion_by')) {
                $table->unsignedBigInteger('requested_deletion_by')->nullable()->after('requested_deletion_at');
            }
            
            if (!Schema::hasColumn('marks', 'deletion_approved_at')) {
                $table->timestamp('deletion_approved_at')->nullable()->after('requested_deletion_by');
            }
            
            if (!Schema::hasColumn('marks', 'deletion_approved_by')) {
                $table->unsignedBigInteger('deletion_approved_by')->nullable()->after('deletion_approved_at');
            }
            
            if (!Schema::hasColumn('marks', 'deletion_reason')) {
                $table->text('deletion_reason')->nullable()->after('deletion_approved_by');
            }
            
            if (!Schema::hasColumn('marks', 'deletion_rejection_reason')) {
                $table->text('deletion_rejection_reason')->nullable()->after('deletion_reason');
            }
            
            // Foreign key for requested_deletion_by (teacher) - only if column exists and doesn't have FK
            if (Schema::hasColumn('marks', 'requested_deletion_by')) {
                $foreignExists = collect(DB::select("SELECT * FROM information_schema.key_column_usage WHERE table_name = 'marks' AND column_name = 'requested_deletion_by' AND constraint_name IS NOT NULL"))->isNotEmpty();
                if (!$foreignExists) {
                    $table->foreign('requested_deletion_by')->references('id')->on('teachers')->onDelete('set null');
                }
            }
            
            // Foreign key for deletion_approved_by (DOS/admin) - only if column exists and doesn't have FK
            if (Schema::hasColumn('marks', 'deletion_approved_by')) {
                $foreignExists = collect(DB::select("SELECT * FROM information_schema.key_column_usage WHERE table_name = 'marks' AND column_name = 'deletion_approved_by' AND constraint_name IS NOT NULL"))->isNotEmpty();
                if (!$foreignExists) {
                    $table->foreign('deletion_approved_by')->references('id')->on('staff')->onDelete('set null');
                }
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('marks', function (Blueprint $table) {
            $table->dropForeign(['requested_deletion_by']);
            $table->dropForeign(['deletion_approved_by']);
            
            $table->dropColumn([
                'deleted_at',
                'requested_deletion_at',
                'requested_deletion_by',
                'deletion_approved_at',
                'deletion_approved_by',
                'deletion_reason',
                'deletion_rejection_reason',
            ]);
        });
    }
};
