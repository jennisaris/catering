<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\CityApiResource;
use App\Models\City;

class CityApiController extends Controller
{
    public function index()
    {
        $cities = City::withCount('packages')->latest()->get();

        return CityApiResource::collection($cities);
    }
}
