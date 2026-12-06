<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_card_action_notices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->string('reason', 32);
            $table->json('missing_profile_fields')->nullable();
            $table->decimal('amount_due', 12, 2)->default(0);
            $table->timestamp('email_sent_at')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();

            $table->index(['student_id', 'resolved_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_card_action_notices');
    }
};
