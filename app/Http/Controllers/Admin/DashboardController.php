<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Major;
use App\Models\Partner;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'partnersCount' => Partner::count(),
            'activePartnersCount' => Partner::where('is_active', true)->count(),
            'categoriesCount' => Category::count(),
            'majorsCount' => Major::count(),
            'recentPartners' => Partner::with(['category', 'majors'])->latest()->take(5)->get(),
        ]);
    }
}
