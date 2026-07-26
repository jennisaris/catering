<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\KitchenApiResource;
use App\Models\Kitchen;

class KitchenApiController extends Controller
{
    public function index()
    {
        $kitchens = Kitchen::withCount('packages')->latest()->get();

        return KitchenApiResource::collection($kitchens);
    }
}
