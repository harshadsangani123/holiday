<?php

namespace App\Http\Controllers;

use App\Models\Amenity;
use App\Models\Plan;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PlanController extends Controller
{
    public function index(Request $request)
    {
        $query = Plan::with(['images' => function ($q) {
            $q->orderBy('display_order')->limit(1);
        }]);

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }

        if ($request->filled('amenities')) {
            $amenityIds = is_array($request->amenities) ? $request->amenities : [$request->amenities];
            $query->whereHas('amenities', function ($q) use ($amenityIds) {
                $q->whereIn('amenities.id', $amenityIds);
            });
        }

        $plans = $query->paginate(12)->withQueryString();

        $amenities = Amenity::all();

        return Inertia::render('Plans/Index', [
            'plans' => $plans,
            'amenities' => $amenities,
            'filters' => $request->only(['min_price', 'max_price', 'location', 'amenities']),
        ]);
    }

    public function show(Plan $plan)
    {
        $plan->load(['images' => function ($q) {
            $q->orderBy('display_order');
        }, 'amenities']);

        return Inertia::render('Plans/Show', [
            'plan' => $plan,
        ]);
    }
}
