<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Major;
use App\Models\Partner;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PartnerController extends Controller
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

        return view('partners.index', compact(
            'partners',
            'categories',
            'majors',
            'search',
            'categoryId',
            'majorId'
        ));
    }

    public function show(Partner $partner): View
    {
        abort_unless($partner->is_active, 404);

        $partner->loadMissing(['category', 'majors']);

        return view('partners.show', compact('partner'));
    }
}
