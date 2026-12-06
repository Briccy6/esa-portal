<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentCardActionNotice extends Model
{
    protected $fillable = [
        'student_id',
        'reason',
        'missing_profile_fields',
        'amount_due',
        'email_sent_at',
        'resolved_at',
    ];

    protected $casts = [
        'missing_profile_fields' => 'array',
        'amount_due' => 'decimal:2',
        'email_sent_at' => 'datetime',
        'resolved_at' => 'datetime',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
