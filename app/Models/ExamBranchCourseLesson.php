<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamBranchCourseLesson extends Model
{
    protected $table = 'exam_branch_course_lesson_pivot';

    protected $fillable = [
        'exam_id',
        'branch_id',
        'course_id',
        'lesson_id',
    ];

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }
}
