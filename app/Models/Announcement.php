<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    use HasFactory;

    public const AUDIENCES = [
        'all' => 'Everyone',
        'admin' => 'Administrators',
        'staff' => 'All staff',
        'dos' => 'DOS',
        'accountant' => 'Accountant',
        'teachers' => 'Teachers',
        'students' => 'Students',
        'clients' => 'Clients',
        'public' => 'Public website',
    ];

    protected $fillable = [
        'title',
        'audience',
        'content',
        'attachment',
        'sender',
        'academic_year_id',
    ];

    public function reads()
    {
        return $this->hasMany(StudentAnnouncementRead::class);
    }

    public function userReads()
    {
        return $this->hasMany(AnnouncementRead::class);
    }

    public function attachments()
    {
        return $this->hasMany(AnnouncementAttachment::class);
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }
}
