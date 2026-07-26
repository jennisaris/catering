<?php

use App\Http\Controllers\Api\CategoryApiController;
use App\Http\Controllers\Api\CateringPackageApiController;
use App\Http\Controllers\Api\CateringSubscriptionApiController;
use App\Http\Controllers\Api\CityApiController;
use App\Http\Controllers\Api\KitchenApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - Catering Backend
|--------------------------------------------------------------------------
*/

Route::get('/cities', [CityApiController::class, 'index']);

Route::get('/categories', [CategoryApiController::class, 'index']);
Route::get('/categories/{slug}', [CategoryApiController::class, 'show']);

Route::get('/kitchens', [KitchenApiController::class, 'index']);

Route::get('/packages', [CateringPackageApiController::class, 'index']);
Route::get('/packages/{slug}', [CateringPackageApiController::class, 'show']);

Route::post('/subscriptions', [CateringSubscriptionApiController::class, 'store']);
Route::post('/subscriptions/check', [CateringSubscriptionApiController::class, 'checkBookingStatus']);
