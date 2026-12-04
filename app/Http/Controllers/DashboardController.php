<?php
namespace App\Http\Controllers;

use App\Models\Visit;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $totalPlaces    = $user->places()->count();
        $totalWishlist  = $user->places()->where('status', 'wishlist')->count();
        $totalVisited   = $user->places()->where('status', 'dikunjungi')->count();
        $totalCost      = $user->places()->where('status', 'wishlist')->sum('estimated_cost');

        $latestPlaces = $user->places()->with('category')->latest()->take(5)->get();

        return view('dashboard', compact(
            'totalPlaces', 'totalWishlist', 'totalVisited', 'totalCost', 'latestPlaces'
        ));
    }
}