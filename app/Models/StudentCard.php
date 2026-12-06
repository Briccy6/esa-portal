<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class StudentCard extends Model
{
    protected $fillable = [
        'student_id',
        'reg_number',
        'course',
        'branch',
        'passport_photo',
        'qr_code',
        'verification_url',
        'academic_year',
        'card_generated_by',
        'generated_at',
    ];

    protected $casts = [
        'generated_at' => 'datetime',
    ];

    public function getIssuedAtAttribute(): ?Carbon
    {
        return $this->generated_at ?? $this->created_at;
    }

    public function getExpiresAtAttribute(): ?Carbon
    {
        return $this->issued_at?->copy()->addYearNoOverflow();
    }

    public function isExpired(): bool
    {
        $expiresAt = $this->expires_at;

        return !$expiresAt || now()->startOfDay()->gt($expiresAt->copy()->startOfDay());
    }

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }
}
