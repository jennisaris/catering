<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\CateringPackageApiResource;
use App\Models\CateringPackage;
use Illuminate\Http\Request;

class CateringPackageApiController extends Controller
{
    public function index(Request $request)
    {
        $query = CateringPackage::with(['city', 'category', 'kitchen', 'tiers']);

        if ($request->has('city_id') && !empty($request->city_id)) {
            $query->where('city_id', $request->city_id);
        } elseif ($request->has('city_slug') && !empty($request->city_slug)) {
            $query->whereHas('city', function ($q) use ($request) {
                $q->where('slug', $request->city_slug);
            });
        }

        if ($request->has('category_id') && !empty($request->category_id)) {
            $query->where('category_id', $request->category_id);
        } elseif ($request->has('category_slug') && !empty($request->category_slug)) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category_slug);
            });
        }

        if ($request->has('is_popular')) {
            $query->where('is_popular', filter_var($request->is_popular, FILTER_VALIDATE_BOOLEAN));
        }

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('about', 'like', "%{$search}%");
            });
        }

        $packages = $query->latest()->get();

        return CateringPackageApiResource::collection($packages);
    }

    public function show($slug)
    {
        $package = CateringPackage::where('slug', $slug)
            ->with([
                'city',
                'category',
                'kitchen',
                'photos',
                'bonuses.category',
                'tiers.benefits',
                'testimonials'
            ])
            ->firstOrFail();

        return new CateringPackageApiResource($package);
    }
}
