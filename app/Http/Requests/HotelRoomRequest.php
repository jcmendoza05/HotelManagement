<?php

namespace App\Http\Requests;

use App\Enums\Accommodation;
use App\Enums\RoomType;
use App\Models\HotelRoom;
use App\Models\Hotels;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class HotelRoomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'room_type'     => ['required', new Enum(RoomType::class)],
            'accommodation' => ['required', new Enum(Accommodation::class)],
            'quantity'      => 'required|integer|min:1',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $this->validateAccommodationForType($validator);

            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $this->validateUniqueCombo($validator);
            $this->validateRoomCapacity($validator);
        });
    }

    private function validateAccommodationForType($validator): void
    {
        $roomType      = RoomType::from($this->room_type);
        $accommodation = Accommodation::from($this->accommodation);
        $allowed       = $roomType->allowedAccommodationValues();

        if (!in_array($accommodation->value, $allowed)) {
            $validator->errors()->add(
                'accommodation',
                "La acomodación '{$accommodation->value}' no es válida para el tipo '{$roomType->value}'. Permitidas: " . implode(', ', $allowed) . '.'
            );
        }
    }

    private function validateUniqueCombo($validator): void
    {
        $hotelId = $this->route('hotelId');
        $roomId  = $this->route('roomId');

        $exists = HotelRoom::where('hotel_id', $hotelId)
            ->where('room_type', $this->room_type)
            ->where('accommodation', $this->accommodation)
            ->when($roomId, fn($q) => $q->where('id', '!=', $roomId))
            ->exists();

        if ($exists) {
            $validator->errors()->add(
                'accommodation',
                "Ya existe la combinación '{$this->room_type} - {$this->accommodation}' para este hotel."
            );
        }
    }

    private function validateRoomCapacity($validator): void
    {
        $hotel = Hotels::find($this->route('hotelId'));

        if (!$hotel) {
            return;
        }

        $roomId       = $this->route('roomId');
        $currentTotal = HotelRoom::where('hotel_id', $hotel->id)
            ->when($roomId, fn($q) => $q->where('id', '!=', $roomId))
            ->sum('quantity');

        $available = $hotel->max_rooms - $currentTotal;

        if ($this->quantity > $available) {
            $validator->errors()->add(
                'quantity',
                "La cantidad supera el máximo permitido para este hotel. Disponible: {$available}."
            );
        }
    }
}
