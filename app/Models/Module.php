<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    protected $fillable = ['name', 'academic_year_id'];

    public function courses()
    {
        return $this->belongsToMany(Course::class, 'course_module_pivot');
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function lessons()
    {
        return $this->belongsToMany(Lesson::class, 'lesson_module');
    }
}
