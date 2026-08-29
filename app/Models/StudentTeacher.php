<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentTeacher extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'student_number',
        'first_name',
        'middle_name',
        'last_name',
        'program',
        'major',
        'year_level',
        'contact_number',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function requirementSubmissions()
    {
        return $this->hasMany(RequirementSubmission::class);
    }

    public function deployments()
    {
        return $this->hasMany(Deployment::class);
    }
}