<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Achievement extends Model
{
    use HasFactory;

    protected $fillable = [
        'profile_id', 'title', 'type', 'issuing_organization', 'date_received',
        'description', 'link', 'sort_order'
    ];

    protected $casts = [
        'date_received' => 'date',
    ];

    public function profile()
    {
        return $this->belongsTo(Profile::class);
    }
}