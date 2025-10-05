<?php

namespace App\Http\Controllers\Admin;

use App\Models\Profile;
use App\Helpers\ProfileHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProfileController extends Controller
{
    public function publicIndex()
    {
        $profiles = Profile::with(['user', 'photos', 'publishedSections'])
            ->where('is_published', true)
            ->latest()
            ->paginate(12);

        return response()->json($profiles);
    }

    public function publicShow($slug)
    {
        $profile = Profile::with([
            'user', 
            'photos', 
            'skills', 
            'experiences', 
            'education', 
            'achievements',
            'addresses',
            'socialLinks' => function($query) {
                $query->where('is_active', true)->orderBy('sort_order');
            },
            'publishedSections'
        ])->where('profile_slug', $slug)
          ->where('is_published', true)
          ->firstOrFail();

        return response()->json($profile);
    }

    public function index(Request $request)
    {
        $profiles = $request->user()->profile()
            ->with(['photos', 'sectionHeadings'])
            ->get();

        return response()->json($profiles);
    }

    public function show(Profile $profile)
    {
        $this->authorize('view', $profile);

        $profile->load([
            'photos', 
            'skills', 
            'experiences', 
            'education', 
            'achievements',
            'addresses',
            'socialLinks',
            'sectionHeadings'
        ]);

        return response()->json($profile);
    }

    public function store(Request $request)
    {
        if ($request->user()->profile) {
            return response()->json([
                'message' => 'You already have a profile'
            ], 422);
        }

        $validated = $request->validate([
            'current_designation' => 'required|string|max:255',
            'organization' => 'required|string|max:255',
            'brief_introduction' => 'required|string|max:500',
            'professional_summary' => 'required|string|max:1000',
            'work_philosophy' => 'nullable|string|max:1000',
            'hobbies_interests' => 'nullable|string|max:500',
            'future_goals' => 'nullable|string|max:500',
            'contact_info' => 'nullable|array',
            'contact_info.email' => 'nullable|email',
            'contact_info.phone' => 'nullable|string|max:20',
            'contact_info.linkedin' => 'nullable|url',
            'contact_info.website' => 'nullable|url',
        ]);

        DB::transaction(function () use ($validated, $request) {
            $profile = $request->user()->profile()->create([
                ...$validated,
                'profile_slug' => ProfileHelper::generateProfileSlug(
                    $request->user()->name, 
                    $request->user()->id
                ),
            ]);

            $profile->initializeDefaultSections();

            if (isset($validated['contact_info'])) {
                $profile->update([
                    'contact_info' => ProfileHelper::validateContactInfo($validated['contact_info'])
                ]);
            }
        });

        return response()->json([
            'message' => 'Profile created successfully',
            'profile' => $request->user()->profile->load('sectionHeadings')
        ], 201);
    }

    public function update(Request $request, Profile $profile)
    {
        $this->authorize('update', $profile);

        $validated = $request->validate([
            'current_designation' => 'sometimes|required|string|max:255',
            'organization' => 'sometimes|required|string|max:255',
            'brief_introduction' => 'sometimes|required|string|max:500',
            'professional_summary' => 'sometimes|required|string|max:1000',
            'work_philosophy' => 'nullable|string|max:1000',
            'hobbies_interests' => 'nullable|string|max:500',
            'future_goals' => 'nullable|string|max:500',
            'contact_info' => 'nullable|array',
            'contact_info.email' => 'nullable|email',
            'contact_info.phone' => 'nullable|string|max:20',
            'contact_info.linkedin' => 'nullable|url',
            'contact_info.website' => 'nullable|url',
            'is_published' => 'sometimes|boolean',
        ]);

        DB::transaction(function () use ($validated, $profile) {
            $profile->update($validated);

            if (isset($validated['contact_info'])) {
                $profile->update([
                    'contact_info' => ProfileHelper::validateContactInfo($validated['contact_info'])
                ]);
            }
        });

        return response()->json([
            'message' => 'Profile updated successfully',
            'profile' => $profile->fresh()
        ]);
    }

    public function destroy(Profile $profile)
    {
        $this->authorize('delete', $profile);

        DB::transaction(function () use ($profile) {
            $profile->delete();
        });

        return response()->json([
            'message' => 'Profile deleted successfully'
        ]);
    }

    public function togglePublish(Profile $profile)
    {
        $this->authorize('update', $profile);

        if (!ProfileHelper::isProfileComplete($profile)) {
            return response()->json([
                'message' => 'Cannot publish incomplete profile'
            ], 422);
        }

        if (!$profile->hasPublishedContent()) {
            return response()->json([
                'message' => 'Cannot publish profile without published sections'
            ], 422);
        }

        $profile->update([
            'is_published' => !$profile->is_published
        ]);

        return response()->json([
            'message' => $profile->is_published ? 'Profile published' : 'Profile unpublished',
            'is_published' => $profile->is_published
        ]);
    }

    public function showWithContentStatus(Profile $profile)
    {
        $this->authorize('view', $profile);

        $profile->load(['sectionHeadings']);
        
        $sectionsWithContent = $profile->sectionHeadings->map(function ($section) {
            return [
                ...$section->toArray(),
                'has_content' => $section->hasContent(),
                'content_count' => $section->content_count,
            ];
        });

        return response()->json([
            'profile' => $profile,
            'sections' => $sectionsWithContent
        ]);
    }
}