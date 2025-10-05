<?php

namespace App\Http\Controllers\Admin;

use App\Models\Profile;
use App\Models\CoreSkill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CoreSkillController extends Controller
{
    public function index(Profile $profile)
    {
        $skills = $profile->skills()
            ->orderBy('sort_order')
            ->get();

        return response()->json($skills);
    }

    public function store(Request $request, Profile $profile)
    {
        $this->authorize('update', $profile);

        $validated = $request->validate([
            'skill_name' => 'required|string|max:255',
            'skill_type' => 'required|string|in:technical,managerial,leadership,problem_solving,communication',
            'proficiency_level' => 'nullable|string|in:beginner,intermediate,expert',
            'years_of_experience' => 'nullable|integer|min:0',
            'is_certified' => 'sometimes|boolean',
            'certification_name' => 'nullable|string|max:255',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $skill = $profile->skills()->create($validated);

        return response()->json([
            'message' => 'Skill added successfully',
            'skill' => $skill
        ], 201);
    }

    public function update(Request $request, Profile $profile, CoreSkill $skill)
    {
        $this->authorize('update', $profile);

        $validated = $request->validate([
            'skill_name' => 'sometimes|string|max:255',
            'skill_type' => 'sometimes|string|in:technical,managerial,leadership,problem_solving,communication',
            'proficiency_level' => 'nullable|string|in:beginner,intermediate,expert',
            'years_of_experience' => 'nullable|integer|min:0',
            'is_certified' => 'sometimes|boolean',
            'certification_name' => 'nullable|string|max:255',
            'sort_order' => 'sometimes|integer|min:0',
        ]);

        $skill->update($validated);

        return response()->json([
            'message' => 'Skill updated successfully',
            'skill' => $skill->fresh()
        ]);
    }

    public function destroy(Profile $profile, CoreSkill $skill)
    {
        $this->authorize('update', $profile);

        $skill->delete();

        return response()->json([
            'message' => 'Skill deleted successfully'
        ]);
    }

    public function reorder(Request $request, Profile $profile)
    {
        $this->authorize('update', $profile);

        $request->validate([
            'skill_ids' => 'required|array',
            'skill_ids.*' => 'exists:core_skills,id',
        ]);

        DB::transaction(function () use ($request, $profile) {
            foreach ($request->skill_ids as $index => $skillId) {
                $profile->skills()
                    ->where('id', $skillId)
                    ->update(['sort_order' => $index]);
            }
        });

        return response()->json([
            'message' => 'Skills reordered successfully'
        ]);
    }
}