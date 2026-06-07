<?php

namespace App\Models;

use App\Enums\Accommodation;
use App\Enums\RoomType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HotelRoom extends Model
{
    protected $table = 'hotel_rooms';

    protected $fillable = [
        'hotel_id',
        'room_type',
        'accommodation',
        'quantity',
    ];

    protected $casts = [
        'room_type'     => RoomType::class,
        'accommodation' => Accommodation::class,
    ];

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotels::class, 'hotel_id');
    }
}
