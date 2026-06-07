<?php

namespace App\Http\Controllers\API;

use App\Enums\Accommodation;
use App\Enums\RoomType;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class CatalogsController extends Controller
{
    public function roomTypes(): JsonResponse
    {
        $types = array_map(fn($type) => [
            'value'                  => $type->value,
            'allowed_accommodations' => $type->allowedAccommodationValues(),
        ], RoomType::cases());

        return response()->json($types, 200);
    }

    public function accommodations(): JsonResponse
    {
        return response()->json(
            array_map(fn($acc) => $acc->value, Accommodation::cases()),
            200
        );
    }
}
