<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\CatalogsController;
use App\Http\Controllers\API\HotelRoomsController;
use App\Http\Controllers\API\HotelsController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('v1/hotels')->group(function () {
    Route::get('/', [HotelsController::class, 'get']);
    Route::post('/', [HotelsController::class, 'create']);
    Route::get('/{id}', [HotelsController::class, 'getByID'])->whereNumber('id');
    Route::put('/{id}', [HotelsController::class, 'update'])->whereNumber('id');
    Route::delete('/{id}', [HotelsController::class, 'delete'])->whereNumber('id');

    Route::prefix('/{hotelId}/rooms')->whereNumber('hotelId')->group(function () {
        Route::get('/', [HotelRoomsController::class, 'get']);
        Route::post('/', [HotelRoomsController::class, 'create']);
        Route::get('/{roomId}', [HotelRoomsController::class, 'getByID'])->whereNumber('roomId');
        Route::put('/{roomId}', [HotelRoomsController::class, 'update'])->whereNumber('roomId');
        Route::delete('/{roomId}', [HotelRoomsController::class, 'delete'])->whereNumber('roomId');
    });
});

Route::prefix('v1/catalogs')->group(function () {
    Route::get('/room-types', [CatalogsController::class, 'roomTypes']);
    Route::get('/accommodations', [CatalogsController::class, 'accommodations']);
});
