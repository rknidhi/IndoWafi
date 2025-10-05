<?php
// routes/api.php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProfilePhotoController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\SectionHeadingController;
use App\Http\Controllers\SocialLinkController;
use App\Http\Controllers\CoreSkillController;
use App\Http\Controllers\ProfessionalExperienceController;
use App\Http\Controllers\EducationQualificationController;
use App\Http\Controllers\AchievementController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\UserPlanController;
use Illuminate\Http\Request;

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user()->load(['profile', 'activePlan.plan']);
    });

    Route::apiResource('profiles', ProfileController::class);
    Route::post('profiles/{profile}/publish', [ProfileController::class, 'togglePublish']);
    Route::get('profiles/{profile}/content-status', [ProfileController::class, 'showWithContentStatus']);
    
    Route::prefix('profiles/{profile}')->group(function () {
        Route::apiResource('photos', ProfilePhotoController::class);
        Route::get('photos/type/{type}', [ProfilePhotoController::class, 'getByType']);
        Route::get('photos/usage/summary', [ProfilePhotoController::class, 'usageSummary']);
        Route::post('photos/reorder', [ProfilePhotoController::class, 'reorder']);
    });

    Route::prefix('profiles/{profile}')->group(function () {
        Route::apiResource('addresses', AddressController::class);
        Route::get('addresses/type/{type}', [AddressController::class, 'getByType']);
        Route::post('addresses/{address}/set-primary', [AddressController::class, 'setPrimary']);
        Route::post('addresses/reorder', [AddressController::class, 'reorder']);
    });

    Route::prefix('profiles/{profile}')->group(function () {
        Route::apiResource('sections', SectionHeadingController::class);
        Route::get('sections/published', [SectionHeadingController::class, 'getPublished']);
        Route::get('sections/key/{key}', [SectionHeadingController::class, 'getByKey']);
        Route::get('sections/with-content', [SectionHeadingController::class, 'getWithContentStatus']);
        Route::post('sections/{section}/publish', [SectionHeadingController::class, 'togglePublish']);
        Route::post('sections/{section}/activate', [SectionHeadingController::class, 'toggleActive']);
        Route::post('sections/reorder', [SectionHeadingController::class, 'reorder']);
        Route::post('sections/reset-default', [SectionHeadingController::class, 'resetToDefault']);
    });

    Route::prefix('profiles/{profile}')->group(function () {
        Route::apiResource('social-links', SocialLinkController::class);
        Route::get('social-links/platform/{platform}', [SocialLinkController::class, 'getByPlatform']);
        Route::get('social-links/active', [SocialLinkController::class, 'getActiveLinks']);
        Route::post('social-links/{socialLink}/activate', [SocialLinkController::class, 'toggleActive']);
        Route::post('social-links/{socialLink}/track-click', [SocialLinkController::class, 'trackClick']);
        Route::post('social-links/reorder', [SocialLinkController::class, 'reorder']);
        Route::post('social-links/bulk-update', [SocialLinkController::class, 'bulkUpdate']);
    });

    Route::apiResource('profiles.skills', CoreSkillController::class)->except(['show']);
    Route::post('profiles/{profile}/skills/reorder', [CoreSkillController::class, 'reorder']);

    Route::apiResource('profiles.experiences', ProfessionalExperienceController::class)->except(['show']);
    Route::post('profiles/{profile}/experiences/reorder', [ProfessionalExperienceController::class, 'reorder']);

    Route::apiResource('profiles.education', EducationQualificationController::class)->except(['show']);
    Route::post('profiles/{profile}/education/reorder', [EducationQualificationController::class, 'reorder']);

    Route::apiResource('profiles.achievements', AchievementController::class)->except(['show']);
    Route::post('profiles/{profile}/achievements/reorder', [AchievementController::class, 'reorder']);

    Route::get('plans', [PlanController::class, 'index']);
    Route::get('plans/{plan}', [PlanController::class, 'show']);
    
    Route::get('user/plans', [UserPlanController::class, 'index']);
    Route::post('user/plans', [UserPlanController::class, 'store']);
    Route::get('user/plans/active', [UserPlanController::class, 'activePlan']);
    Route::get('user/plans/history', [UserPlanController::class, 'history']);
});

Route::get('public/profiles', [ProfileController::class, 'publicIndex']);
Route::get('public/profiles/{slug}', [ProfileController::class, 'publicShow']);