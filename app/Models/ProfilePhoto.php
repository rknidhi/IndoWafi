<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfilePhoto extends Model
{
    use HasFactory;

    protected $fillable = [
        'profile_id', 'type', 'category', 'file_path', 'file_name', 'file_size',
        'mime_type', 'description', 'sort_order', 'is_active', 'is_primary'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_primary' => 'boolean',
    ];

    const TYPE_SIGNATURE = 'signature';
    const TYPE_SHOULDER_PHOTO = 'shoulder_photo';
    const TYPE_INDIVIDUAL = 'individual';
    const TYPE_PORTFOLIO = 'portfolio';

    public static function getAllowedTypes(): array
    {
        return [self::TYPE_SIGNATURE, self::TYPE_SHOULDER_PHOTO, self::TYPE_INDIVIDUAL, self::TYPE_PORTFOLIO];
    }

    public function profile()
    {
        return $this->belongsTo(Profile::class);
    }

    public function getFileSizeInMbAttribute()
    {
        return round($this->file_size / (1024 * 1024), 2);
    }

    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopePrimary($query)
    {
        return $query->where('is_primary', true);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}