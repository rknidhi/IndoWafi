<?php

namespace App\Http\Controllers\Admin;

use App\Models\Profile;
use App\Models\SocialLink;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SocialLinkController extends Controller
{
    public function index(Profile $profile)
    {
        $socialLinks = $profile->socialLinks()
            ->orderBy('sort_order')
            ->get();

        return response()->json($socialLinks);
    }

    public function show(Profile $profile, SocialLink $socialLink)
    {
        $this->authorize('view', $profile);

        return response()->json($socialLink);
    }

    public function store(Request $request, Profile $profile)
    {
        $this->authorize('update', $profile);

        $validated = $request->validate([
            'platform' => 'required|string|in:' . implode(',', SocialLink::getAllowedPlatforms()),
            'url' => 'required|url|max:500',
            'display_text' => 'nullable|string|max:255',
            'icon' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:7',
            'is_active' => 'sometimes|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $existingLink = $profile->socialLinks()
            ->where('platform', $validated['platform'])
            ->first();

        if ($existingLink) {
            return response()->json([
                'message' => ucfirst($validated['platform']) . ' link already exists for this profile'
            ], 422);
        }

        $socialLink = $profile->socialLinks()->create($validated);

        return response()->json([
            'message' => 'Social link added successfully',
            'social_link' => $socialLink
        ], 201);
    }

    public function update(Request $request, Profile $profile, SocialLink $socialLink)
    {
        $this->authorize('update', $profile);

        $validated = $request->validate([
            'platform' => 'sometimes|string|in:' . implode(',', SocialLink::getAllowedPlatforms()),
            'url' => 'sometimes|url|max:500',
            'display_text' => 'nullable|string|max:255',
            'icon' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:7',
            'is_active' => 'sometimes|boolean',
            'sort_order' => 'sometimes|integer|min:0',
        ]);

        if (isset($validated['platform']) && $validated['platform'] !== $socialLink->platform) {
            $existingLink = $profile->socialLinks()
                ->where('platform', $validated['platform'])
                ->where('id', '!=', $socialLink->id)
                ->first();

            if ($existingLink) {
                return response()->json([
                    'message' => ucfirst($validated['platform']) . ' link already exists for this profile'
                ], 422);
            }
        }

        $socialLink->update($validated);

        return response()->json([
            'message' => 'Social link updated successfully',
            'social_link' => $socialLink->fresh()
        ]);
    }

    public function destroy(Profile $profile, SocialLink $socialLink)
    {
        $this->authorize('update', $profile);

        $socialLink->delete();

        return response()->json([
            'message' => 'Social link deleted successfully'
        ]);
    }

    public function toggleActive(Profile $profile, SocialLink $socialLink)
    {
        $this->authorize('update', $profile);

        $socialLink->update([
            'is_active' => !$socialLink->is_active
        ]);

        return response()->json([
            'message' => $socialLink->is_active ? 'Social link activated' : 'Social link deactivated',
            'is_active' => $socialLink->is_active
        ]);
    }

    public function reorder(Request $request, Profile $profile)
    {
        $this->authorize('update', $profile);

        $request->validate([
            'social_link_ids' => 'required|array',
            'social_link_ids.*' => 'exists:social_links,id',
        ]);

        DB::transaction(function () use ($request, $profile) {
            foreach ($request->social_link_ids as $index => $socialLinkId) {
                $profile->socialLinks()
                    ->where('id', $socialLinkId)
                    ->update(['sort_order' => $index]);
            }
        });

        return response()->json([
            'message' => 'Social links reordered successfully'
        ]);
    }

    public function trackClick(Profile $profile, SocialLink $socialLink)
    {
        $socialLink->incrementClickCount();

        return response()->json([
            'message' => 'Click tracked successfully',
            'click_count' => $socialLink->click_count
        ]);
    }

    public function getByPlatform(Profile $profile, $platform)
    {
        if (!in_array($platform, SocialLink::getAllowedPlatforms())) {
            return response()->json([
                'message' => 'Invalid platform'
            ], 422);
        }

        $socialLink = $profile->socialLinks()
            ->where('platform', $platform)
            ->first();

        if (!$socialLink) {
            return response()->json([
                'message' => ucfirst($platform) . ' link not found'
            ], 404);
        }

        return response()->json($socialLink);
    }

    public function getActiveLinks(Profile $profile)
    {
        $socialLinks = $profile->socialLinks()
            ->active()
            ->orderBy('sort_order')
            ->get();

        return response()->json($socialLinks);
    }

    public function bulkUpdate(Request $request, Profile $profile)
    {
        $this->authorize('update', $profile);

        $request->validate([
            'links' => 'required|array',
            'links.*.platform' => 'required|string|in:' . implode(',', SocialLink::getAllowedPlatforms()),
            'links.*.url' => 'required|url|max:500',
            'links.*.display_text' => 'nullable|string|max:255',
            'links.*.is_active' => 'sometimes|boolean',
        ]);

        DB::transaction(function () use ($request, $profile) {
            $profile->socialLinks()->delete();

            foreach ($request->links as $index => $linkData) {
                $profile->socialLinks()->create([
                    ...$linkData,
                    'sort_order' => $index,
                ]);
            }
        });

        return response()->json([
            'message' => 'Social links updated successfully',
            'social_links' => $profile->socialLinks()->get()
        ]);
    }
}