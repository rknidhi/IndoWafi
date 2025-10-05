<?php

namespace App\Http\Controllers\Admin;

use App\Models\UserPlan;
use App\Models\Plan;
use App\Helpers\PlanHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserPlanController extends Controller
{
    public function index(Request $request)
    {
        $userPlans = $request->user()->userPlans()
            ->with('plan')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($userPlans);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'plan_id' => 'required|exists:plans,id',
            'payment_mode' => 'required|string|in:online,card,bank_transfer,wallet',
            'transaction_id' => 'nullable|string|max:255',
            'payment_details' => 'nullable|array',
        ]);

        $plan = Plan::findOrFail($validated['plan_id']);

        DB::transaction(function () use ($request, $plan, $validated) {
            $request->user()->userPlans()
                ->where('status', 'active')
                ->update(['status' => 'expired']);

            $userPlan = $request->user()->userPlans()->create([
                'plan_id' => $plan->id,
                'payment_mode' => $validated['payment_mode'],
                'amount_paid' => $plan->price,
                'transaction_id' => $validated['transaction_id'] ?? null,
                'status' => 'active',
                'purchase_date' => now(),
                'activated_at' => now(),
                'expires_at' => PlanHelper::calculateRenewalDate($plan->duration_days),
                'payment_details' => $validated['payment_details'] ?? null,
            ]);

            return $userPlan;
        });

        return response()->json([
            'message' => 'Plan activated successfully',
            'user_plan' => $request->user()->activePlan
        ], 201);
    }

    public function activePlan(Request $request)
    {
        $activePlan = $request->user()->activePlan;

        return response()->json([
            'active_plan' => $activePlan,
            'features' => PlanHelper::getUserPlanFeatures($request->user())
        ]);
    }

    public function history(Request $request)
    {
        $planHistory = $request->user()->userPlans()
            ->with('plan')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return response()->json($planHistory);
    }
}