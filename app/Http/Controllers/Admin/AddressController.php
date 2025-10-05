<?php

namespace App\Http\Controllers\Admin;

use App\Models\Profile;
use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AddressController extends Controller
{
    public function index(Profile $profile)
    {
        $addresses = $profile->addresses()
            ->orderBy('is_primary', 'desc')
            ->orderBy('sort_order')
            ->get()
            ->groupBy('type');
        
        return response()->json($addresses);
    }

    public function store(Request $request, Profile $profile)
    {
        $this->authorize('update', $profile);

        $validated = $request->validate([
            'type' => 'required|string|in:office,home,permanent,correspondence,branch',
            'label' => 'nullable|string|max:255',
            'address_line_1' => 'required|string|max:255',
            'address_line_2' => 'nullable|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'nullable|string|max:100',
            'postal_code' => 'required|string|max:20',
            'country' => 'required|string|max:100',
            'landmark' => 'nullable|string|max:255',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'is_primary' => 'sometimes|boolean',
            'is_active' => 'sometimes|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        DB::transaction(function () use ($profile, $validated) {
            if (isset($validated['is_primary']) && $validated['is_primary']) {
                $profile->addresses()->update(['is_primary' => false]);
            }

            $profile->addresses()->create($validated);
        });

        return response()->json([
            'message' => 'Address added successfully',
            'addresses' => $profile->addresses()->get()
        ], 201);
    }

    public function update(Request $request, Profile $profile, Address $address)
    {
        $this->authorize('update', $profile);

        $validated = $request->validate([
            'type' => 'sometimes|string|in:office,home,permanent,correspondence,branch',
            'label' => 'nullable|string|max:255',
            'address_line_1' => 'sometimes|string|max:255',
            'address_line_2' => 'nullable|string|max:255',
            'city' => 'sometimes|string|max:100',
            'state' => 'nullable|string|max:100',
            'postal_code' => 'sometimes|string|max:20',
            'country' => 'sometimes|string|max:100',
            'landmark' => 'nullable|string|max:255',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'is_primary' => 'sometimes|boolean',
            'is_active' => 'sometimes|boolean',
            'sort_order' => 'sometimes|integer|min:0',
        ]);

        DB::transaction(function () use ($profile, $address, $validated) {
            if (isset($validated['is_primary']) && $validated['is_primary']) {
                $profile->addresses()
                    ->where('id', '!=', $address->id)
                    ->update(['is_primary' => false]);
            }

            $address->update($validated);
        });

        return response()->json([
            'message' => 'Address updated successfully',
            'address' => $address->fresh()
        ]);
    }

    public function destroy(Profile $profile, Address $address)
    {
        $this->authorize('update', $profile);

        if ($profile->addresses()->count() <= 1) {
            return response()->json([
                'message' => 'Cannot delete the only address'
            ], 422);
        }

        $address->delete();

        return response()->json([
            'message' => 'Address deleted successfully'
        ]);
    }

    public function setPrimary(Profile $profile, Address $address)
    {
        $this->authorize('update', $profile);

        DB::transaction(function () use ($profile, $address) {
            $profile->addresses()->update(['is_primary' => false]);
            $address->update(['is_primary' => true]);
        });

        return response()->json([
            'message' => 'Primary address updated successfully',
            'address' => $address->fresh()
        ]);
    }

    public function getByType(Profile $profile, $type)
    {
        if (!in_array($type, Address::getAllowedTypes())) {
            return response()->json([
                'message' => 'Invalid address type'
            ], 422);
        }

        $addresses = $profile->addresses()
            ->where('type', $type)
            ->orderBy('is_primary', 'desc')
            ->orderBy('sort_order')
            ->get();

        return response()->json($addresses);
    }

    public function reorder(Request $request, Profile $profile)
    {
        $this->authorize('update', $profile);

        $request->validate([
            'address_ids' => 'required|array',
            'address_ids.*' => 'exists:addresses,id',
        ]);

        DB::transaction(function () use ($request, $profile) {
            foreach ($request->address_ids as $index => $addressId) {
                $profile->addresses()
                    ->where('id', $addressId)
                    ->update(['sort_order' => $index]);
            }
        });

        return response()->json([
            'message' => 'Addresses reordered successfully'
        ]);
    }
}