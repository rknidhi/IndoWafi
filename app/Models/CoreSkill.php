<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CoreSkill extends Model
{
    use HasFactory;

    protected $fillable = [
        'profile_id', 'skill_name', 'skill_type', 'proficiency_level',
        'years_of_experience', 'is_certified', 'certification_name', 'sort_order'
    ];

    protected $casts = [
        'is_certified' => 'boolean',
    ];

    public function profile()
    {
        return $this->belongsTo(Profile::class);
    }
}