<?php

namespace App\Http\Controllers\Admin;

use App\Models\Profile;
use App\Models\ProfilePhoto;
use App\Traits\PhotoUploadTrait;
use App\Traits\PlanLimitsTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProfilePhotoController extends Controller
{
    use PhotoUploadTrait, PlanLimitsTrait;

    public function index(Profile $profile)
    {
        $photos = $profile->photos()
            ->orderBy('type')
            ->orderBy('sort_order')
            ->get()
            ->groupBy('type');
        
        return response()->json($photos);
    }

    public function store(Request $request, Profile $profile)
    {
        $this->authorize('update', $profile);

        $validated = $request->validate([
            'photo' => 'required|image|max:10240',
            'type' => 'required|string|in:signature,shoulder_photo,individual,portfolio',
            'category' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'is_primary' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        if (!$this->hasAccessToPhotoType($request->user(), $validated['type'])) {
            return response()->json([
                'message' => 'Your plan does not support ' . $validated['type'] . ' photos'
            ], 403);
        }

        if (!$this->canUploadMorePhotosByType($request->user(), $validated['type'])) {
            return response()->json([
                'message' => ucfirst($validated['type']) . ' photo upload limit reached for your plan'
            ], 403);
        }

        $maxSize = $this->getMaxPhotoSize($request->user());
        if ($request->file('photo')->getSize() > $maxSize) {
            return response()->json([
                'message' => "File size exceeds maximum allowed size of " . ($maxSize / 1024 / 1024) . "MB"
            ], 422);
        }

        DB::transaction(function () use ($request, $profile, $validated, $maxSize) {
            $uploadData = $this->uploadPhoto(
                $request->file('photo'), 
                $validated['type'],
                $validated['category'], 
                $maxSize
            );

            $photoData = [
                ...$uploadData,
                'type' => $validated['type'],
                'category' => $validated['category'],
                'description' => $validated['description'] ?? null,
                'sort_order' => $validated['sort_order'] ?? 0,
                'is_primary' => $validated['is_primary'] ?? false,
            ];

            if ($photoData['is_primary']) {
                ProfilePhoto::where('profile_id', $profile->id)
                    ->where('type', $validated['type'])
                    ->update(['is_primary' => false]);
            }

            $profile->photos()->create($photoData);
        });

        return response()->json([
            'message' => 'Photo uploaded successfully',
            'usage_summary' => $this->getPhotoUsageSummary($request->user())
        ], 201);
    }

    public function update(Request $request, Profile $profile, ProfilePhoto $photo)
    {
        $this->authorize('update', $profile);

        $validated = $request->validate([
            'type' => 'sometimes|string|in:signature,shoulder_photo,individual,portfolio',
            'category' => 'sometimes|string|max:255',
            'description' => 'nullable|string|max:500',
            'is_primary' => 'sometimes|boolean',
            'sort_order' => 'sometimes|integer|min:0',
            'is_active' => 'sometimes|boolean',
        ]);

        DB::transaction(function () use ($photo, $validated, $profile) {
            if (isset($validated['is_primary']) && $validated['is_primary']) {
                ProfilePhoto::where('profile_id', $profile->id)
                    ->where('type', $photo->type)
                    ->update(['is_primary' => false]);
            }

            $photo->update($validated);
        });

        return response()->json([
            'message' => 'Photo updated successfully',
            'photo' => $photo
        ]);
    }

    public function destroy(Profile $profile, ProfilePhoto $photo)
    {
        $this->authorize('update', $profile);

        DB::transaction(function () use ($photo) {
            $this->deletePhotoFile($photo->file_path);
            $photo->delete();
        });

        return response()->json([
            'message' => 'Photo deleted successfully',
            'usage_summary' => $this->getPhotoUsageSummary($profile->user)
        ]);
    }

    public function reorder(Request $request, Profile $profile)
    {
        $this->authorize('update', $profile);

        $request->validate([
            'photo_ids' => 'required|array',
            'photo_ids.*' => 'exists:profile_photos,id',
        ]);

        DB::transaction(function () use ($request, $profile) {
            foreach ($request->photo_ids as $index => $photoId) {
                $profile->photos()
                    ->where('id', $photoId)
                    ->update(['sort_order' => $index]);
            }
        });

        return response()->json([
            'message' => 'Photos reordered successfully'
        ]);
    }

    public function usageSummary(Request $request, Profile $profile)
    {
        $this->authorize('update', $profile);

        return response()->json([
            'usage_summary' => $this->getPhotoUsageSummary($request->user())
        ]);
    }

    public function getByType(Profile $profile, $type)
    {
        if (!in_array($type, ProfilePhoto::getAllowedTypes())) {
            return response()->json([
                'message' => 'Invalid photo type'
            ], 422);
        }

        $photos = $profile->photos()
            ->where('type', $type)
            ->orderBy('sort_order')
            ->get();

        return response()->json($photos);
    }
}