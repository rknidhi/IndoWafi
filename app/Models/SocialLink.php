<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SocialLink extends Model
{
    use HasFactory;

    protected $fillable = [
        'profile_id',
        'platform',
        'url',
        'display_text',
        'icon',
        'color',
        'click_count',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    const PLATFORM_WEBSITE = 'website';
    const PLATFORM_FACEBOOK = 'facebook';
    const PLATFORM_LINKEDIN = 'linkedin';
    const PLATFORM_TWITTER = 'twitter';
    const PLATFORM_INSTAGRAM = 'instagram';
    const PLATFORM_GITHUB = 'github';
    const PLATFORM_YOUTUBE = 'youtube';
    const PLATFORM_DRIBBBLE = 'dribbble';
    const PLATFORM_BEHANCE = 'behance';
    const PLATFORM_MEDIUM = 'medium';
    const PLATFORM_STACKOVERFLOW = 'stackoverflow';
    const PLATFORM_WHATSAPP = 'whatsapp';
    const PLATFORM_TELEGRAM = 'telegram';
    const PLATFORM_SKYPE = 'skype';

    public static function getAllowedPlatforms(): array
    {
        return [
            self::PLATFORM_WEBSITE,
            self::PLATFORM_FACEBOOK,
            self::PLATFORM_LINKEDIN,
            self::PLATFORM_TWITTER,
            self::PLATFORM_INSTAGRAM,
            self::PLATFORM_GITHUB,
            self::PLATFORM_YOUTUBE,
            self::PLATFORM_DRIBBBLE,
            self::PLATFORM_BEHANCE,
            self::PLATFORM_MEDIUM,
            self::PLATFORM_STACKOVERFLOW,
            self::PLATFORM_WHATSAPP,
            self::PLATFORM_TELEGRAM,
            self::PLATFORM_SKYPE,
        ];
    }

    public static function getPlatformDefaults(): array
    {
        return [
            self::PLATFORM_WEBSITE => [
                'display_text' => 'Website',
                'icon' => 'globe',
                'color' => '#3B82F6',
            ],
            self::PLATFORM_FACEBOOK => [
                'display_text' => 'Facebook',
                'icon' => 'facebook',
                'color' => '#1877F2',
            ],
            self::PLATFORM_LINKEDIN => [
                'display_text' => 'LinkedIn',
                'icon' => 'linkedin',
                'color' => '#0A66C2',
            ],
            self::PLATFORM_TWITTER => [
                'display_text' => 'Twitter',
                'icon' => 'twitter',
                'color' => '#1DA1F2',
            ],
            self::PLATFORM_INSTAGRAM => [
                'display_text' => 'Instagram',
                'icon' => 'instagram',
                'color' => '#E4405F',
            ],
            self::PLATFORM_GITHUB => [
                'display_text' => 'GitHub',
                'icon' => 'github',
                'color' => '#181717',
            ],
            self::PLATFORM_YOUTUBE => [
                'display_text' => 'YouTube',
                'icon' => 'youtube',
                'color' => '#FF0000',
            ],
            self::PLATFORM_DRIBBBLE => [
                'display_text' => 'Dribbble',
                'icon' => 'dribbble',
                'color' => '#EA4C89',
            ],
            self::PLATFORM_BEHANCE => [
                'display_text' => 'Behance',
                'icon' => 'behance',
                'color' => '#1769FF',
            ],
            self::PLATFORM_MEDIUM => [
                'display_text' => 'Medium',
                'icon' => 'medium',
                'color' => '#000000',
            ],
            self::PLATFORM_STACKOVERFLOW => [
                'display_text' => 'Stack Overflow',
                'icon' => 'stack-overflow',
                'color' => '#F58025',
            ],
            self::PLATFORM_WHATSAPP => [
                'display_text' => 'WhatsApp',
                'icon' => 'whatsapp',
                'color' => '#25D366',
            ],
            self::PLATFORM_TELEGRAM => [
                'display_text' => 'Telegram',
                'icon' => 'telegram',
                'color' => '#26A5E4',
            ],
            self::PLATFORM_SKYPE => [
                'display_text' => 'Skype',
                'icon' => 'skype',
                'color' => '#00AFF0',
            ],
        ];
    }

    public function profile()
    {
        return $this->belongsTo(Profile::class);
    }

    public function getPlatformDefaultsAttribute(): array
    {
        return self::getPlatformDefaults()[$this->platform] ?? [];
    }

    public function getDisplayTextAttribute($value): string
    {
        return $value ?? $this->platform_defaults['display_text'] ?? ucfirst($this->platform);
    }

    public function getIconAttribute($value): string
    {
        return $value ?? $this->platform_defaults['icon'] ?? 'link';
    }

    public function getColorAttribute($value): string
    {
        return $value ?? $this->platform_defaults['color'] ?? '#6B7280';
    }

    public function validateUrl(): bool
    {
        $patterns = [
            self::PLATFORM_WEBSITE => '/^https?:\/\/.+/',
            self::PLATFORM_FACEBOOK => '/^(https?:\/\/)?(www\.)?facebook\.com\/.+/',
            self::PLATFORM_LINKEDIN => '/^(https?:\/\/)?(www\.)?linkedin\.com\/(in|company)\/.+/',
            self::PLATFORM_TWITTER => '/^(https?:\/\/)?(www\.)?twitter\.com\/.+/',
            self::PLATFORM_INSTAGRAM => '/^(https?:\/\/)?(www\.)?instagram\.com\/.+/',
            self::PLATFORM_GITHUB => '/^(https?:\/\/)?(www\.)?github\.com\/.+/',
            self::PLATFORM_YOUTUBE => '/^(https?:\/\/)?(www\.)?youtube\.com\/(channel\/|c\/|user\/|@).+/',
        ];

        $pattern = $patterns[$this->platform] ?? '/^https?:\/\/.+/';
        return (bool) preg_match($pattern, $this->url);
    }

    public function incrementClickCount(): void
    {
        $this->increment('click_count');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByPlatform($query, $platform)
    {
        return $query->where('platform', $platform);
    }
}