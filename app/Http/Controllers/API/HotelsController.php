<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\HotelRequest;
use App\Models\Hotels;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Throwable;

class HotelsController extends Controller
{
    public function get(): JsonResponse
    {
        try {
            return response()->json(
                Hotels::paginate(15),
                200
            );
        } catch (Throwable $e) {
            Log::error('Error obteniendo hoteles', [
                'error'     => $e->getMessage(),
                'exception' => $e,
            ]);

            return response()->json([
                'message' => 'Error interno del servidor'
            ], 500);
        }
    }

    public function create(HotelRequest $request): JsonResponse
    {
        try {
            $hotel = Hotels::create(
                $request->validated()
            );

            return response()->json(
                $hotel,
                201
            );
        } catch (Throwable $e) {
            Log::error('Error creando hotel', [
                'error'     => $e->getMessage(),
                'exception' => $e,
            ]);

            return response()->json([
                'message' => 'Error interno del servidor'
            ], 500);
        }
    }

    public function getByID(int $id): JsonResponse
    {
        try {
            $hotel = Hotels::findOrFail($id);

            return response()->json(
                $hotel,
                200
            );
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Hotel no encontrado'
            ], 404);
        } catch (Throwable $e) {
            Log::error('Error obteniendo hotel', [
                'error'     => $e->getMessage(),
                'exception' => $e,
            ]);

            return response()->json([
                'message' => 'Error interno del servidor'
            ], 500);
        }
    }

    public function update(HotelRequest $request, int $id): JsonResponse
    {
        try {
            $hotel = Hotels::findOrFail($id);

            $hotel->update(
                $request->validated()
            );

            return response()->json(
                $hotel,
                200
            );
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Hotel no encontrado'
            ], 404);
        } catch (Throwable $e) {
            Log::error('Error actualizando hotel', [
                'error'     => $e->getMessage(),
                'exception' => $e,
            ]);

            return response()->json([
                'message' => 'Error interno del servidor'
            ], 500);
        }
    }

    public function delete(int $id): JsonResponse
    {
        try {
            $hotel = Hotels::findOrFail($id);

            $hotel->delete();

            return response()->json([
                'message' => 'Hotel eliminado correctamente'
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Hotel no encontrado'
            ], 404);
        } catch (Throwable $e) {
            Log::error('Error eliminando hotel', [
                'error'     => $e->getMessage(),
                'exception' => $e,
            ]);

            return response()->json([
                'message' => 'Error interno del servidor'
            ], 500);
        }
    }
}
