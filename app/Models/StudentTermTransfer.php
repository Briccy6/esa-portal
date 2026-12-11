<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentTermTransfer extends Model
{
    protected $fillable = [
        'student_id',
        'from_term_id',
        'to_term_id',
        'transferred_by',
        'payment_action',
        'notes',
        'transferred_at',
    ];

    protected $casts = [
        'transferred_at' => 'datetime',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function fromTerm()
    {
        return $this->belongsTo(Term::class, 'from_term_id');
    }

    public function toTerm()
    {
        return $this->belongsTo(Term::class, 'to_term_id');
    }

    public function transferredBy()
    {
        return $this->belongsTo(Staff::class, 'transferred_by');
    }
}
