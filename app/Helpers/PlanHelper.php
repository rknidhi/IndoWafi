<?php

namespace App\Helpers;

use App\Models\User;

class PlanHelper
{
    public static function calculateRenewalDate($planDurationDays): \Carbon\Carbon
    {
        return now()->addDays($planDurationDays);
    }

    public static function hasActivePlan($user): bool
    {
        return $user->activePlan !== null;
    }

    public static function getUserPlanFeatures($user): array
    {
        $activePlan = $user->activePlan;
        return $activePlan ? $activePlan->plan->features ?? [] : ['basic_profile', 'signature_photo', 'shoulder_photo'];
    }

    public static function canAccessFeature($user, $feature): bool
    {
        return in_array($feature, self::getUserPlanFeatures($user));
    }
}