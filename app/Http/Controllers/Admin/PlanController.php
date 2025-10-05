<?php

namespace App\Http\Controllers\Admin;

use App\Models\Plan;
use Illuminate\Http\Request;

class PlanController extends Controller
{
    public function index()
    {
        $plans = Plan::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return response()->json($plans);
    }

    public function show(Plan $plan)
    {
        if (!$plan->is_active) {
            return response()->json([
                'message' => 'Plan not found'
            ], 404);
        }

        return response()->json($plan);
    }
}