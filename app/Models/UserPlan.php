<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'plan_id', 'payment_mode', 'amount_paid', 'transaction_id',
        'status', 'purchase_date', 'activated_at', 'expires_at', 'payment_details'
    ];

    protected $casts = [
        'purchase_date' => 'datetime',
        'activated_at' => 'datetime',
        'expires_at' => 'datetime',
        'amount_paid' => 'decimal:2',
        'payment_details' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    public function isActive()
    {
        return $this->status === 'active' && $this->expires_at->isFuture();
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active')->where('expires_at', '>', now());
    }

    protected static function booted()
    {
        static::creating(function ($subscription) {
            if ($subscription->activated_at) {
                $subscription->expires_at = Carbon::parse($subscription->activated_at)->addDays(365);
            }
        });
    }

}