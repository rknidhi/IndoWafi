<?php

namespace App\Http\Controllers\Admin;

use App\Models\Profile;
use App\Models\EducationQualification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EducationQualificationController extends Controller
{
    public function index(Profile $profile)
    {
        $education = $profile->education()
            ->orderBy('graduation_year', 'desc')
            ->orderBy('sort_order')
            ->get();

        return response()->json($education);
    }

    public function store(Request $request, Profile $profile)
    {
        $this->authorize('update', $profile);

        $validated = $request->validate([
            'degree' => 'required|string|max:255',
            'institution' => 'required|string|max:255',
            'field_of_study' => 'nullable|string|max:255',
            'graduation_year' => 'nullable|integer|min:1900|max:' . (date('Y') + 5),
            'gpa' => 'nullable|numeric|min:0|max:4.0',
            'description' => 'nullable|string|max:1000',
            'is_certification' => 'sometimes|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $education = $profile->education()->create($validated);

        return response()->json([
            'message' => 'Education qualification added successfully',
            'education' => $education
        ], 201);
    }

    public function update(Request $request, Profile $profile, EducationQualification $education)
    {
        $this->authorize('update', $profile);

        $validated = $request->validate([
            'degree' => 'sometimes|string|max:255',
            'institution' => 'sometimes|string|max:255',
            'field_of_study' => 'nullable|string|max:255',
            'graduation_year' => 'nullable|integer|min:1900|max:' . (date('Y') + 5),
            'gpa' => 'nullable|numeric|min:0|max:4.0',
            'description' => 'nullable|string|max:1000',
            'is_certification' => 'sometimes|boolean',
            'sort_order' => 'sometimes|integer|min:0',
        ]);

        $education->update($validated);

        return response()->json([
            'message' => 'Education qualification updated successfully',
            'education' => $education->fresh()
        ]);
    }

    public function destroy(Profile $profile, EducationQualification $education)
    {
        $this->authorize('update', $profile);

        $education->delete();

        return response()->json([
            'message' => 'Education qualification deleted successfully'
        ]);
    }

    public function reorder(Request $request, Profile $profile)
    {
        $this->authorize('update', $profile);

        $request->validate([
            'education_ids' => 'required|array',
            'education_ids.*' => 'exists:education_qualifications,id',
        ]);

        DB::transaction(function () use ($request, $profile) {
            foreach ($request->education_ids as $index => $educationId) {
                $profile->education()
                    ->where('id', $educationId)
                    ->update(['sort_order' => $index]);
            }
        });

        return response()->json([
            'message' => 'Education qualifications reordered successfully'
        ]);
    }
}