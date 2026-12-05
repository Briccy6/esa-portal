<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('announcements', 'academic_year_id')) {
            Schema::table('announcements', function (Blueprint $table) {
                $table->foreignId('academic_year_id')
                    ->nullable()
                    ->after('id')
                    ->constrained('academic_years')
                    ->nullOnDelete();
            });
        }

        if (Schema::hasColumn('announcements', 'audience')) {
            Schema::table('announcements', function (Blueprint $table) {
                $table->string('audience', 32)->default('all')->change();
            });
        }

        if (! Schema::hasTable('announcement_attachments')) {
            Schema::create('announcement_attachments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('announcement_id')->constrained()->cascadeOnDelete();
                $table->string('path');
                $table->string('original_name');
                $table->string('mime_type', 127)->nullable();
                $table->unsignedBigInteger('size')->default(0);
                $table->timestamps();
                $table->index(['announcement_id', 'created_at']);
            });
        }

        if (! Schema::hasTable('announcement_reads')) {
            Schema::create('announcement_reads', function (Blueprint $table) {
                $table->id();
                $table->foreignId('announcement_id')->constrained()->cascadeOnDelete();
                $table->string('guard_name', 32);
                $table->unsignedBigInteger('recipient_id');
                $table->timestamp('read_at')->useCurrent();
                $table->timestamps();
                $table->unique(['announcement_id', 'guard_name', 'recipient_id'], 'announcement_reads_recipient_unique');
                $table->index(['guard_name', 'recipient_id', 'read_at'], 'announcement_reads_recipient_read_at_index');
            });
        }

        if (Schema::hasTable('student_announcement_reads')) {
            DB::table('student_announcement_reads')
                ->select(['id', 'announcement_id', 'student_id', 'read_at'])
                ->orderBy('id')
                ->chunk(500, function ($reads) {
                    $rows = $reads->map(function ($read) {
                        return [
                            'announcement_id' => $read->announcement_id,
                            'guard_name' => 'student',
                            'recipient_id' => $read->student_id,
                            'read_at' => $read->read_at,
                            'created_at' => $read->read_at,
                            'updated_at' => $read->read_at,
                        ];
                    })->all();

                    DB::table('announcement_reads')->insertOrIgnore($rows);
                });
        }

        if (Schema::hasTable('academic_years')) {
            $today = now()->toDateString();
            $activeYearId = DB::table('academic_years')
                ->whereDate('starting_date', '<=', $today)
                ->whereDate('expiry_date', '>=', $today)
                ->orderByDesc('starting_date')
                ->value('id');

            if ($activeYearId) {
                DB::table('announcements')
                    ->whereNull('academic_year_id')
                    ->update(['academic_year_id' => $activeYearId]);
            }
        }
    }

    public function down(): void
    {
        $legacyAudiences = ['public', 'students', 'teachers', 'admin', 'all'];
        if (
            Schema::hasColumn('announcements', 'audience')
            && DB::table('announcements')->whereNotIn('audience', $legacyAudiences)->exists()
        ) {
            throw new \RuntimeException(
                'Map announcements to a legacy audience before rolling back the expanded audience schema.'
            );
        }

        if (Schema::hasColumn('announcements', 'audience')) {
            Schema::table('announcements', function (Blueprint $table) {
                $table->enum('audience', ['public', 'students', 'teachers', 'admin', 'all'])->change();
            });
        }

        Schema::dropIfExists('announcement_reads');
        Schema::dropIfExists('announcement_attachments');

        if (Schema::hasColumn('announcements', 'academic_year_id')) {
            Schema::table('announcements', function (Blueprint $table) {
                $table->dropConstrainedForeignId('academic_year_id');
            });
        }
    }
};
