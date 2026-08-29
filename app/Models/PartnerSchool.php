<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PartnerSchool extends Model
{
    use HasFactory;

    protected $fillable = [
        'school_name',
        'school_type',
        'address',
        'contact_person',
        'contact_number',
        'email',
        'status',
    ];

    public function deployments()
    {
        return $this->hasMany(Deployment::class);
    }
}