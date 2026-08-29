<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Deployment extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_teacher_id',
        'partner_school_id',
        'teacher_id',
        'deployment_date',
        'end_date',
        'status',
        'remarks',
    ];

    protected $casts = [
        'deployment_date' => 'date',
        'end_date' => 'date',
    ];

    public function studentTeacher()
    {
        return $this->belongsTo(StudentTeacher::class);
    }

    public function partnerSchool()
    {
        return $this->belongsTo(PartnerSchool::class);
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    public function evaluations()
    {
        return $this->hasMany(Evaluation::class);
    }
}