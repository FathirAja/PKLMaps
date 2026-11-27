<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Major;
use App\Models\Partner;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MapController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get(['id', 'name', 'slug']);
        $majors = Major::where('is_active', true)->orderBy('name')->get(['id', 'name', 'code']);

        $search = trim((string) $request->query('search', ''));
        $categoryId = $request->query('category');
        $majorId = $request->query('major');

        $query = Partner::query()
            ->where('is_active', true)
            ->with(['category:id,name,slug', 'majors:id,name,code']);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%");
            });
        }

        if (!empty($categoryId)) {
            $query->where(function ($q) use ($categoryId) {
                if (is_numeric($categoryId)) {
                    $q->where('category_id', $categoryId);
                } else {
                    $q->whereHas('category', fn ($c) => $c->where('slug', $categoryId));
                }
            });
        }

        if (!empty($majorId)) {
            $query->whereHas('majors', function ($q) use ($majorId) {
                if (is_numeric($majorId)) {
                    $q->where('majors.id', $majorId);
                } else {
                    $q->where('majors.code', $majorId);
                }
            });
        }

        $partners = $query->orderBy('name')->get();

        $markers = $partners->filter(function ($partner) {
            return !is_null($partner->latitude)
                && !is_null($partner->longitude)
                && is_numeric($partner->latitude)
                && is_numeric($partner->longitude)
                && $partner->latitude >= -90 && $partner->latitude <= 90
                && $partner->longitude >= -180 && $partner->longitude <= 180;
        })->map(function ($partner) {
            return [
                'id' => $partner->id,
                'name' => $partner->name,
                'slug' => $partner->slug,
                'category' => $partner->category?->name ?? 'Umum',
                'address' => $partner->address,
                'latitude' => (float) $partner->latitude,
                'longitude' => (float) $partner->longitude,
                'logo' => $partner->logo ? asset('storage/' . $partner->logo) : null,
                'profile_url' => route('partners.show', $partner->slug),
                'google_maps_url' => "https://www.google.com/maps/search/?api=1&query={$partner->latitude},{$partner->longitude}",
                'majors' => $partner->majors->pluck('name')->toArray(),
            ];
        })->values();

        return view('map.index', compact(
            'partners',
            'markers',
            'categories',
            'majors',
            'search',
            'categoryId',
            'majorId'
        ));
    }
}
