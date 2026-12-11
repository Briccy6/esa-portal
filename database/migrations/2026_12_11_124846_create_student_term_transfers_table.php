<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('student_term_transfers')) {
            Schema::create('student_term_transfers', function (Blueprint $table) {
                $table->id();
                $table->foreignId('student_id')->constrained()->onDelete('cascade');
                $table->foreignId('from_term_id')->constrained('terms')->onDelete('cascade');
                $table->foreignId('to_term_id')->constrained('terms')->onDelete('cascade');
                $table->foreignId('transferred_by')->constrained('staff')->onDelete('cascade');
                $table->enum('payment_action', ['keep', 'delete', 'transfer'])->default('keep');
                $table->text('notes')->nullable();
                $table->timestamp('transferred_at');
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_term_transfers');
    }
};
