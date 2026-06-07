<?php

namespace App\Enums;

enum RoomType: string
{
    case Estandar = 'Estandar';
    case Junior   = 'Junior';
    case Suite    = 'Suite';

    public function allowedAccommodations(): array
    {
        return match($this) {
            self::Estandar => [Accommodation::Sencilla, Accommodation::Doble],
            self::Junior   => [Accommodation::Triple, Accommodation::Cuadruple],
            self::Suite    => [Accommodation::Sencilla, Accommodation::Doble, Accommodation::Triple],
        };
    }

    public function allowedAccommodationValues(): array
    {
        return array_map(fn($a) => $a->value, $this->allowedAccommodations());
    }
}
