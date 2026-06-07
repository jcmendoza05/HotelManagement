<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Hotels extends Model
{
    protected $table = 'hotels';
    protected $fillable = [
        'name',
        'address',
        'city',
        'nit',
        'max_rooms',
    ];

    public function rooms(): HasMany
    {
        return $this->hasMany(HotelRoom::class, 'hotel_id');
    }
}
