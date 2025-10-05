<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'description', 'price', 'duration_days', 'features',
        'max_signature_photos', 'max_shoulder_photos', 'max_individual_photos', 'max_portfolio_photos',
        'max_photo_size_mb', 'is_active', 'sort_order'
    ];

    protected $casts = [
        'features' => 'array',
        'price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function userPlans()
    {
        return $this->hasMany(UserPlan::class);
    }

    public function getPhotoSizeLimitInBytesAttribute()
    {
        return $this->max_photo_size_mb * 1024 * 1024;
    }

    public function getMaxPhotosByType($type): int
    {
        $typeField = 'max_' . $type . '_photos';
        return $this->$typeField ?? 0;
    }

    public function getAllPhotoLimits(): array
    {
        return [
            'signature' => $this->max_signature_photos,
            'shoulder_photo' => $this->max_shoulder_photos,
            'individual' => $this->max_individual_photos,
            'portfolio' => $this->max_portfolio_photos,
        ];
    }
}
