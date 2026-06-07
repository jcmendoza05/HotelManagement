<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\HotelRoomRequest;
use App\Models\HotelRoom;
use App\Models\Hotels;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Throwable;

class HotelRoomsController extends Controller
{
    public function get(int $hotelId): JsonResponse
    {
        try {
            $hotel = Hotels::findOrFail($hotelId);

            return response()->json(
                $hotel->rooms()->paginate(15),
                200
            );
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Hotel no encontrado'
            ], 404);
        } catch (Throwable $e) {
            Log::error('Error obteniendo habitaciones', [
                'error'     => $e->getMessage(),
                'exception' => $e,
            ]);

            return response()->json([
                'message' => 'Error interno del servidor'
            ], 500);
        }
    }

    public function create(HotelRoomRequest $request, int $hotelId): JsonResponse
    {
        try {
            $hotel = Hotels::findOrFail($hotelId);

            $room = $hotel->rooms()->create(
                $request->validated()
            );

            return response()->json(
                $room,
                201
            );
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Hotel no encontrado'
            ], 404);
        } catch (Throwable $e) {
            Log::error('Error creando habitación', [
                'error'     => $e->getMessage(),
                'exception' => $e,
            ]);

            return response()->json([
                'message' => 'Error interno del servidor'
            ], 500);
        }
    }

    public function getByID(int $hotelId, int $roomId): JsonResponse
    {
        try {
            $hotel = Hotels::findOrFail($hotelId);
            $room  = $hotel->rooms()->findOrFail($roomId);

            return response()->json(
                $room,
                200
            );
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Habitación no encontrada'
            ], 404);
        } catch (Throwable $e) {
            Log::error('Error obteniendo habitación', [
                'error'     => $e->getMessage(),
                'exception' => $e,
            ]);

            return response()->json([
                'message' => 'Error interno del servidor'
            ], 500);
        }
    }

    public function update(HotelRoomRequest $request, int $hotelId, int $roomId): JsonResponse
    {
        try {
            $hotel = Hotels::findOrFail($hotelId);
            $room  = $hotel->rooms()->findOrFail($roomId);

            $room->update(
                $request->validated()
            );

            return response()->json(
                $room,
                200
            );
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Habitación no encontrada'
            ], 404);
        } catch (Throwable $e) {
            Log::error('Error actualizando habitación', [
                'error'     => $e->getMessage(),
                'exception' => $e,
            ]);

            return response()->json([
                'message' => 'Error interno del servidor'
            ], 500);
        }
    }

    public function delete(int $hotelId, int $roomId): JsonResponse
    {
        try {
            $hotel = Hotels::findOrFail($hotelId);
            $room  = $hotel->rooms()->findOrFail($roomId);

            $room->delete();

            return response()->json([
                'message' => 'Habitación eliminada correctamente'
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Habitación no encontrada'
            ], 404);
        } catch (Throwable $e) {
            Log::error('Error eliminando habitación', [
                'error'     => $e->getMessage(),
                'exception' => $e,
            ]);

            return response()->json([
                'message' => 'Error interno del servidor'
            ], 500);
        }
    }
}
