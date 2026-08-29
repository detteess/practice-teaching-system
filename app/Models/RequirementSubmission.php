<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequirementSubmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_teacher_id',
        'requirement_id',
        'file_path',
        'submitted_at',
        'status',
        'remarks',
    ];

    protected $casts = [
        'submitted_at' => 'date',
    ];

    public function studentTeacher()
    {
        return $this->belongsTo(StudentTeacher::class);
    }

    public function requirement()
    {
        return $this->belongsTo(Requirement::class);
    }
}