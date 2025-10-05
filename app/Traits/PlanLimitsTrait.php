<?php

namespace App\Traits;

use App\Models\ProfilePhoto;

trait PlanLimitsTrait
{
    public function canUploadMorePhotosByType($user, string $type): bool
    {
        $activePlan = $user->activePlan;
        if (!$activePlan) return $type === 'signature' || $type === 'shoulder_photo';

        $plan = $activePlan->plan;
        $currentPhotosCount = $user->profile->photos()->where('type', $type)->count();
        $maxAllowed = $plan->getMaxPhotosByType($type);

        return $currentPhotosCount < $maxAllowed;
    }

    public function getRemainingPhotoUploadsByType($user, string $type): int
    {
        $activePlan = $user->activePlan;
        if (!$activePlan) return 0;

        $plan = $activePlan->plan;
        $currentPhotosCount = $user->profile->photos()->where('type', $type)->count();
        $maxAllowed = $plan->getMaxPhotosByType($type);

        return max(0, $maxAllowed - $currentPhotosCount);
    }

    public function getPhotoUsageSummary($user): array
    {
        $activePlan = $user->activePlan;
        if (!$activePlan) return [];

        $plan = $activePlan->plan;
        $summary = [];

        foreach (ProfilePhoto::getAllowedTypes() as $type) {
            $currentCount = $user->profile->photos()->where('type', $type)->count();
            $maxAllowed = $plan->getMaxPhotosByType($type);

            $summary[$type] = [
                'current' => $currentCount,
                'max' => $maxAllowed,
                'remaining' => max(0, $maxAllowed - $currentCount),
                'percentage' => $maxAllowed > 0 ? round(($currentCount / $maxAllowed) * 100, 2) : 0,
            ];
        }

        return $summary;
    }

    public function getMaxPhotoSize($user): int
    {
        $activePlan = $user->activePlan;
        return $activePlan ? $activePlan->plan->photo_size_limit_in_bytes : 2 * 1024 * 1024;
    }

    public function hasAccessToPhotoType($user, string $type): bool
    {
        $activePlan = $user->activePlan;
        if (!$activePlan) return in_array($type, ['signature', 'shoulder_photo']);

        return $activePlan->plan->getMaxPhotosByType($type) > 0;
    }
}