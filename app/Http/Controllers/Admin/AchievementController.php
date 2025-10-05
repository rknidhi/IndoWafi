<?php

namespace App\Http\Controllers\Admin;

use App\Models\Profile;
use App\Models\Achievement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AchievementController extends Controller
{
    public function index(Profile $profile)
    {
        $achievements = $profile->achievements()
            ->orderBy('date_received', 'desc')
            ->orderBy('sort_order')
            ->get();

        return response()->json($achievements);
    }

    public function store(Request $request, Profile $profile)
    {
        $this->authorize('update', $profile);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|string|in:award,recognition,project,personal,certification',
            'issuing_organization' => 'nullable|string|max:255',
            'date_received' => 'required|date',
            'description' => 'required|string|max:1000',
            'link' => 'nullable|url|max:500',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $achievement = $profile->achievements()->create($validated);

        return response()->json([
            'message' => 'Achievement added successfully',
            'achievement' => $achievement
        ], 201);
    }

    public function update(Request $request, Profile $profile, Achievement $achievement)
    {
        $this->authorize('update', $profile);

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'type' => 'sometimes|string|in:award,recognition,project,personal,certification',
            'issuing_organization' => 'nullable|string|max:255',
            'date_received' => 'sometimes|date',
            'description' => 'sometimes|string|max:1000',
            'link' => 'nullable|url|max:500',
            'sort_order' => 'sometimes|integer|min:0',
        ]);

        $achievement->update($validated);

        return response()->json([
            'message' => 'Achievement updated successfully',
            'achievement' => $achievement->fresh()
        ]);
    }

    public function destroy(Profile $profile, Achievement $achievement)
    {
        $this->authorize('update', $profile);

        $achievement->delete();

        return response()->json([
            'message' => 'Achievement deleted successfully'
        ]);
    }

    public function reorder(Request $request, Profile $profile)
    {
        $this->authorize('update', $profile);

        $request->validate([
            'achievement_ids' => 'required|array',
            'achievement_ids.*' => 'exists:achievements,id',
        ]);

        DB::transaction(function () use ($request, $profile) {
            foreach ($request->achievement_ids as $index => $achievementId) {
                $profile->achievements()
                    ->where('id', $achievementId)
                    ->update(['sort_order' => $index]);
            }
        });

        return response()->json([
            'message' => 'Achievements reordered successfully'
        ]);
    }
}