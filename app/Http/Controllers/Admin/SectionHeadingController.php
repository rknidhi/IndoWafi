<?php

namespace App\Http\Controllers\Admin;

use App\Models\Profile;
use App\Models\SectionHeading;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SectionHeadingController extends Controller
{
    public function index(Profile $profile)
    {
        $sections = $profile->sectionHeadings()
            ->orderBy('sort_order')
            ->get();

        return response()->json($sections);
    }

    public function show(Profile $profile, SectionHeading $sectionHeading)
    {
        $this->authorize('view', $profile);

        return response()->json($sectionHeading);
    }

    public function store(Request $request, Profile $profile)
    {
        $this->authorize('update', $profile);

        $validated = $request->validate([
            'section_key' => 'required|string|max:255|unique:section_headings,section_key,NULL,id,profile_id,' . $profile->id,
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'icon' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:7',
            'sort_order' => 'nullable|integer|min:0',
            'is_published' => 'sometimes|boolean',
            'is_active' => 'sometimes|boolean',
        ]);

        $section = $profile->sectionHeadings()->create($validated);

        return response()->json([
            'message' => 'Section heading created successfully',
            'section' => $section
        ], 201);
    }

    public function update(Request $request, Profile $profile, SectionHeading $sectionHeading)
    {
        $this->authorize('update', $profile);

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string|max:500',
            'icon' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:7',
            'sort_order' => 'sometimes|integer|min:0',
            'is_published' => 'sometimes|boolean',
            'is_active' => 'sometimes|boolean',
        ]);

        $sectionHeading->update($validated);

        return response()->json([
            'message' => 'Section heading updated successfully',
            'section' => $sectionHeading->fresh()
        ]);
    }

    public function destroy(Profile $profile, SectionHeading $sectionHeading)
    {
        $this->authorize('update', $profile);

        $defaultSections = array_column(SectionHeading::getDefaultSections(), 'section_key');
        if (in_array($sectionHeading->section_key, $defaultSections)) {
            return response()->json([
                'message' => 'Cannot delete default sections'
            ], 422);
        }

        $sectionHeading->delete();

        return response()->json([
            'message' => 'Section heading deleted successfully'
        ]);
    }

    public function togglePublish(Profile $profile, SectionHeading $sectionHeading)
    {
        $this->authorize('update', $profile);

        $sectionHeading->update([
            'is_published' => !$sectionHeading->is_published
        ]);

        return response()->json([
            'message' => $sectionHeading->is_published ? 'Section published' : 'Section unpublished',
            'is_published' => $sectionHeading->is_published
        ]);
    }

    public function toggleActive(Profile $profile, SectionHeading $sectionHeading)
    {
        $this->authorize('update', $profile);

        $sectionHeading->update([
            'is_active' => !$sectionHeading->is_active
        ]);

        return response()->json([
            'message' => $sectionHeading->is_active ? 'Section activated' : 'Section deactivated',
            'is_active' => $sectionHeading->is_active
        ]);
    }

    public function reorder(Request $request, Profile $profile)
    {
        $this->authorize('update', $profile);

        $request->validate([
            'section_ids' => 'required|array',
            'section_ids.*' => 'exists:section_headings,id',
        ]);

        DB::transaction(function () use ($request, $profile) {
            foreach ($request->section_ids as $index => $sectionId) {
                $profile->sectionHeadings()
                    ->where('id', $sectionId)
                    ->update(['sort_order' => $index]);
            }
        });

        return response()->json([
            'message' => 'Sections reordered successfully'
        ]);
    }

    public function resetToDefault(Profile $profile)
    {
        $this->authorize('update', $profile);

        DB::transaction(function () use ($profile) {
            $profile->sectionHeadings()->delete();
            $profile->initializeDefaultSections();
        });

        return response()->json([
            'message' => 'Sections reset to default successfully',
            'sections' => $profile->sectionHeadings()->get()
        ]);
    }

    public function getPublished(Profile $profile)
    {
        $sections = $profile->publishedSections()->get();

        return response()->json($sections);
    }

    public function getByKey(Profile $profile, $key)
    {
        $section = $profile->sectionHeadings()->where('section_key', $key)->first();

        if (!$section) {
            return response()->json([
                'message' => 'Section not found'
            ], 404);
        }

        return response()->json($section);
    }

    public function getWithContentStatus(Profile $profile)
    {
        $sections = $profile->sectionHeadings()
            ->orderBy('sort_order')
            ->get()
            ->map(function ($section) {
                return [
                    ...$section->toArray(),
                    'has_content' => $section->hasContent(),
                    'content_count' => $section->content_count,
                ];
            });

        return response()->json($sections);
    }
}