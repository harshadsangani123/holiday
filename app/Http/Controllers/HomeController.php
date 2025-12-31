<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use Inertia\Inertia;

class HomeController extends Controller
{
    public function index()
    {
        $featuredPlans = Plan::with(['images' => function ($query) {
            $query->orderBy('display_order')->limit(1);
        }])
            ->take(6)
            ->get();

        return Inertia::render('Home', [
            'featuredPlans' => $featuredPlans,
        ]);
    }
}
