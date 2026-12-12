<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Mark extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'student_id',
        'course_id',
        'branch_id',
        'lesson_id',
        'assignment_id',
        'term_id',
        'exam_id',
        'value',
        'grade_id',
        'status',
        'assessment_type',
        'marks_out_of',
        'test_date',
        'exam_date',
        'requested_deletion_at',
        'requested_deletion_by',
        'deletion_approved_at',
        'deletion_approved_by',
        'deletion_reason',
        'deletion_rejection_reason',
        'module_id',
    ];

    public function grade()
    {
        return $this->belongsTo(\App\Models\Grade::class);
    }

    public function student()
    {
        return $this->belongsTo(\App\Models\Student::class);
    }

    public function course()
    {
        return $this->belongsTo(\App\Models\Course::class);
    }

    public function branch()
    {
        return $this->belongsTo(\App\Models\Branch::class);
    }

    public function exam()
    {
        return $this->belongsTo(\App\Models\Exam::class);
    }

    public function lesson()
    {
        return $this->belongsTo(\App\Models\Lesson::class);
    }

    public function module()
    {
        return $this->belongsTo(\App\Models\Module::class);
    }

    public function assignment()
    {
        return $this->belongsTo(\App\Models\LessonAssignment::class, 'assignment_id');
    }

    public function term()
    {
        return $this->belongsTo(\App\Models\Term::class);
    }

    public function requestedByTeacher()
    {
        return $this->belongsTo(\App\Models\Teacher::class, 'requested_deletion_by');
    }

    public function approvedByStaff()
    {
        return $this->belongsTo(\App\Models\Staff::class, 'deletion_approved_by');
    }

    // Scopes
    public function scopeWithPendingDeletion($query)
    {
        return $query->whereNotNull('requested_deletion_at')
            ->whereNull('deletion_approved_at');
    }

    public function scopeWithApprovedDeletion($query)
    {
        return $query->whereNotNull('requested_deletion_at')
            ->whereNotNull('deletion_approved_at');
    }

    public function scopeWithRejectedDeletion($query)
    {
        return $query->whereNotNull('requested_deletion_at')
            ->whereNotNull('deletion_approved_at')
            ->whereNotNull('deletion_rejection_reason');
    }

    // Accessors
    public function getDeletionStatusAttribute()
    {
        if (!$this->requested_deletion_at) {
            return 'none';
        }
        if ($this->deletion_rejection_reason) {
            return 'rejected';
        }
        if ($this->deletion_approved_at) {
            return 'approved';
        }
        return 'pending';
    }

    // Methods for deletion workflow
    public function requestDeletion($teacherId, $reason = null)
    {
        $this->update([
            'requested_deletion_at' => now(),
            'requested_deletion_by' => $teacherId,
            'deletion_reason' => $reason,
        ]);
    }

    public function approveDeletion($staffId)
    {
        $this->update([
            'deletion_approved_at' => now(),
            'deletion_approved_by' => $staffId,
            'deletion_rejection_reason' => null,
        ]);
        // Perform soft delete
        $this->delete();
    }

    public function rejectDeletion($staffId, $rejectionReason)
    {
        $this->update([
            'deletion_approved_at' => now(),
            'deletion_approved_by' => $staffId,
            'deletion_rejection_reason' => $rejectionReason,
        ]);
        // Restore if soft deleted
        if ($this->trashed()) {
            $this->restore();
        }
    }

    // Optional accessors
    public function getGradeNameAttribute()
    {
        return $this->grade?->name;
    }

    public function getValueAttribute($value)
    {
        return $value !== null ? (int)$value : null;
    }

    public function setValueAttribute($value)
    {
        $this->attributes['value'] = $value !== null ? (int)$value : null;
    }

    // Accessor for normalized marks (always out of 100)
    public function getNormalizedValueAttribute()
    {
        if (in_array($this->assessment_type, ['test', 'assignment'], true) && $this->marks_out_of > 0) {
            return round(($this->value / $this->marks_out_of) * 100, 2);
        }
        return $this->value; // Exams are already out of 100
    }

    // Accessor for normalized percentage with % symbol
    public function getNormalizedPercentageAttribute()
    {
        return $this->normalized_value . '%';
    }
}
