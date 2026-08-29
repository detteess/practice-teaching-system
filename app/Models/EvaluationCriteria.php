<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EvaluationCriteria extends Model
{
    use HasFactory;

    protected $table = 'evaluation_criteria';

    protected $fillable = [
        'criterion_name',
        'description',
        'category',
        'max_score',
        'status',
    ];

    protected $casts = [
        'max_score' => 'decimal:2',
    ];

    public function scores()
    {
        return $this->hasMany(EvaluationScore::class, 'criterion_id');
    }
}   