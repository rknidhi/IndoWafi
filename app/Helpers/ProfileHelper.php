<?php

namespace App\Helpers;

use App\Models\User;
use Illuminate\Support\Str;

class ProfileHelper
{
    public static function generateProfileSlug($name, $userId): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $counter = 1;

        while (\App\Models\Profile::where('profile_slug', $slug)
            ->where('user_id', '!=', $userId)
            ->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    public static function validateContactInfo($contactInfo): array
    {
        $validated = [];

        if (isset($contactInfo['email'])) {
            $validated['email'] = filter_var($contactInfo['email'], FILTER_VALIDATE_EMAIL) 
                ? $contactInfo['email'] 
                : null;
        }

        if (isset($contactInfo['phone'])) {
            $validated['phone'] = preg_match('/^\+?[\d\s\-\(\)]{10,}$/', $contactInfo['phone']) 
                ? $contactInfo['phone'] 
                : null;
        }

        if (isset($contactInfo['linkedin'])) {
            $validated['linkedin'] = filter_var($contactInfo['linkedin'], FILTER_VALIDATE_URL) 
                ? $contactInfo['linkedin'] 
                : null;
        }

        if (isset($contactInfo['website'])) {
            $validated['website'] = filter_var($contactInfo['website'], FILTER_VALIDATE_URL) 
                ? $contactInfo['website'] 
                : null;
        }

        return $validated;
    }

    public static function isProfileComplete($profile): bool
    {
        $requiredFields = [
            'current_designation',
            'organization',
            'brief_introduction',
            'professional_summary',
        ];

        foreach ($requiredFields as $field) {
            if (empty($profile->$field)) {
                return false;
            }
        }

        return $profile->photos()->count() > 0 && $profile->skills()->count() > 0;
    }

    public static function getPhotoStatistics($profile): array
    {
        $stats = [];
        
        foreach (['signature', 'shoulder_photo', 'individual', 'portfolio'] as $type) {
            $stats[$type] = [
                'count' => $profile->photos()->where('type', $type)->count(),
                'active' => $profile->photos()->where('type', $type)->where('is_active', true)->count(),
            ];
        }

        return $stats;
    }
}