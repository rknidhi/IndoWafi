<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    use HasFactory;

    protected $fillable = [
        'profile_id', 'type', 'label', 'address_line_1', 'address_line_2', 'city',
        'state', 'postal_code', 'country', 'landmark', 'latitude', 'longitude',
        'is_primary', 'is_active', 'sort_order'
    ];

    protected $casts = [
        'is_primary' => 'boolean',
        'is_active' => 'boolean',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    const TYPE_OFFICE = 'office';
    const TYPE_HOME = 'home';
    const TYPE_PERMANENT = 'permanent';
    const TYPE_CORRESPONDENCE = 'correspondence';
    const TYPE_BRANCH = 'branch';

    public static function getAllowedTypes(): array
    {
        return [self::TYPE_OFFICE, self::TYPE_HOME, self::TYPE_PERMANENT, self::TYPE_CORRESPONDENCE, self::TYPE_BRANCH];
    }

    public function profile()
    {
        return $this->belongsTo(Profile::class);
    }

    public function getFullAddressAttribute(): string
    {
        $address = $this->address_line_1;
        if ($this->address_line_2) $address .= ', ' . $this->address_line_2;
        $address .= ', ' . $this->city;
        if ($this->state) $address .= ', ' . $this->state;
        $address .= ', ' . $this->postal_code . ', ' . $this->country;
        return $address;
    }

    public function getShortAddressAttribute(): string
    {
        $address = $this->city;
        if ($this->state) $address .= ', ' . $this->state;
        return $address . ', ' . $this->country;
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