<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\CategoryApiResource;
use App\Models\Category;

class CategoryApiController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('packages')->latest()->get();

        return CategoryApiResource::collection($categories);
    }

    public function show($slug)
    {
        $category = Category::where('slug', $slug)
            ->withCount('packages')
            ->with(['bonuses', 'packages.city', 'packages.kitchen', 'packages.tiers'])
            ->firstOrFail();

        return new CategoryApiResource($category);
    }
}
