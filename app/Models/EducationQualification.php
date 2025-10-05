<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EducationQualification extends Model
{
    use HasFactory;

    protected $fillable = [
        'profile_id', 'degree', 'institution', 'field_of_study', 'graduation_year',
        'gpa', 'description', 'is_certification', 'sort_order'
    ];

    protected $casts = [
        'is_certification' => 'boolean',
    ];

    public function profile()
    {
        return $this->belongsTo(Profile::class);
    }
}