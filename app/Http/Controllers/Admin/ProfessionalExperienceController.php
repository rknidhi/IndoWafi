<?php

namespace App\Http\Controllers\Admin;

use App\Models\Profile;
use App\Models\ProfessionalExperience;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProfessionalExperienceController extends Controller
{
    public function index(Profile $profile)
    {
        $experiences = $profile->experiences()
            ->orderBy('start_date', 'desc')
            ->orderBy('sort_order')
            ->get();

        return response()->json($experiences);
    }

    public function store(Request $request, Profile $profile)
    {
        $this->authorize('update', $profile);

        $validated = $request->validate([
            'job_title' => 'required|string|max:255',
            'company' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after:start_date',
            'is_current' => 'sometimes|boolean',
            'responsibilities' => 'required|string|max:2000',
            'achievements' => 'nullable|string|max:1000',
            'team_size' => 'nullable|integer|min:0',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $experience = $profile->experiences()->create($validated);

        return response()->json([
            'message' => 'Experience added successfully',
            'experience' => $experience
        ], 201);
    }

    public function update(Request $request, Profile $profile, ProfessionalExperience $experience)
    {
        $this->authorize('update', $profile);

        $validated = $request->validate([
            'job_title' => 'sometimes|string|max:255',
            'company' => 'sometimes|string|max:255',
            'start_date' => 'sometimes|date',
            'end_date' => 'nullable|date|after:start_date',
            'is_current' => 'sometimes|boolean',
            'responsibilities' => 'sometimes|string|max:2000',
            'achievements' => 'nullable|string|max:1000',
            'team_size' => 'nullable|integer|min:0',
            'sort_order' => 'sometimes|integer|min:0',
        ]);

        $experience->update($validated);

        return response()->json([
            'message' => 'Experience updated successfully',
            'experience' => $experience->fresh()
        ]);
    }

    public function destroy(Profile $profile, ProfessionalExperience $experience)
    {
        $this->authorize('update', $profile);

        $experience->delete();

        return response()->json([
            'message' => 'Experience deleted successfully'
        ]);
    }

    public function reorder(Request $request, Profile $profile)
    {
        $this->authorize('update', $profile);

        $request->validate([
            'experience_ids' => 'required|array',
            'experience_ids.*' => 'exists:professional_experiences,id',
        ]);

        DB::transaction(function () use ($request, $profile) {
            foreach ($request->experience_ids as $index => $experienceId) {
                $profile->experiences()
                    ->where('id', $experienceId)
                    ->update(['sort_order' => $index]);
            }
        });

        return response()->json([
            'message' => 'Experiences reordered successfully'
        ]);
    }
}