<?php

namespace Database\Seeders;

use App\Models\HotelRoom;
use App\Models\Hotels;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $cartagena = Hotels::create([
            'name'      => 'Decameron Cartagena',
            'address'   => 'Calle 23 58-25',
            'city'      => 'Cartagena',
            'nit'       => '12345678-9',
            'max_rooms' => 42,
        ]);

        $cartagena->rooms()->createMany([
            ['room_type' => 'Estandar', 'accommodation' => 'Sencilla', 'quantity' => 25],
            ['room_type' => 'Junior',   'accommodation' => 'Triple',   'quantity' => 12],
            ['room_type' => 'Estandar', 'accommodation' => 'Doble',    'quantity' => 5],
        ]);

        $bocagrande = Hotels::create([
            'name'      => 'Decameron Bocagrande',
            'address'   => 'Carrera 1 # 2-55',
            'city'      => 'Cartagena',
            'nit'       => '98765432-1',
            'max_rooms' => 30,
        ]);

        $bocagrande->rooms()->createMany([
            ['room_type' => 'Suite',  'accommodation' => 'Doble',    'quantity' => 10],
            ['room_type' => 'Junior', 'accommodation' => 'Cuadruple','quantity' => 15],
            ['room_type' => 'Suite',  'accommodation' => 'Triple',   'quantity' => 5],
        ]);

        $medellin = Hotels::create([
            'name'      => 'Decameron Medellín',
            'address'   => 'Avenida El Poblado 43-18',
            'city'      => 'Medellín',
            'nit'       => '11223344-5',
            'max_rooms' => 50,
        ]);

        $medellin->rooms()->createMany([
            ['room_type' => 'Estandar', 'accommodation' => 'Sencilla', 'quantity' => 20],
            ['room_type' => 'Suite',    'accommodation' => 'Sencilla', 'quantity' => 15],
            ['room_type' => 'Junior',   'accommodation' => 'Triple',   'quantity' => 15],
        ]);
    }
}
