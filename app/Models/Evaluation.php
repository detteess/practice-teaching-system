<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    use HasFactory;

    protected $fillable = [
        'deployment_id',
        'evaluator_id',
        'evaluation_type',
        'evaluation_date',
        'overall_remarks',
        'status',
    ];

    protected $casts = [
        'evaluation_date' => 'date',
    ];

    public function deployment()
    {
        return $this->belongsTo(
            Deployment::class,
            'deployment_id'
        );
    }

    public function evaluator()
    {
        return $this->belongsTo(
            User::class,
            'evaluator_id'
        );
    }

    public function scores()
    {
        return $this->hasMany(
            EvaluationScore::class,
            'evaluation_id'
        );
    }
}