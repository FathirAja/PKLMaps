<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Major;
use App\Models\Partner;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $partnersCount = Partner::where('is_active', true)->count();
        $categoriesCount = Category::where('is_active', true)->count();
        $majorsCount = Major::where('is_active', true)->count();

        $latestPartners = Partner::query()
            ->where('is_active', true)
            ->with('category:id,name,slug')
            ->latest()
            ->take(4)
            ->get();

        $mapMarkers = Partner::query()
            ->where('is_active', true)
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->latest('updated_at')
            ->take(8)
            ->get(['id', 'name', 'slug', 'address', 'latitude', 'longitude'])
            ->filter(fn ($partner) => is_numeric($partner->latitude) && is_numeric($partner->longitude))
            ->map(fn ($partner) => [
                'name' => $partner->name,
                'latitude' => (float) $partner->latitude,
                'longitude' => (float) $partner->longitude,
                'url' => route('partners.show', $partner->slug),
            ])
            ->values();

        return view('home', compact(
            'partnersCount',
            'categoriesCount',
            'majorsCount',
            'latestPartners',
            'mapMarkers'
        ));
    }
}
