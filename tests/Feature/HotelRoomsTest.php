<?php

namespace Tests\Feature;

use App\Models\Hotels;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HotelRoomsTest extends TestCase
{
    use RefreshDatabase;

    private Hotels $hotel;

    protected function setUp(): void
    {
        parent::setUp();

        $this->hotel = Hotels::create([
            'name'      => 'Hotel Test',
            'address'   => 'Calle 1',
            'city'      => 'Bogota',
            'nit'       => '11111111-1',
            'max_rooms' => 20,
        ]);
    }

    private function roomData(array $overrides = []): array
    {
        return array_merge([
            'room_type'     => 'Estandar',
            'accommodation' => 'Sencilla',
            'quantity'      => 5,
        ], $overrides);
    }

    // --- CRUD básico ---

    public function test_can_list_rooms_of_hotel(): void
    {
        $this->hotel->rooms()->create($this->roomData());

        $this->getJson("/api/v1/hotels/{$this->hotel->id}/rooms")
            ->assertStatus(200)
            ->assertJsonFragment(['room_type' => 'Estandar']);
    }

    public function test_list_rooms_returns_404_for_nonexistent_hotel(): void
    {
        $this->getJson('/api/v1/hotels/999/rooms')
            ->assertStatus(404);
    }

    public function test_can_create_room(): void
    {
        $this->postJson("/api/v1/hotels/{$this->hotel->id}/rooms", $this->roomData())
            ->assertStatus(201)
            ->assertJsonFragment(['room_type' => 'Estandar', 'accommodation' => 'Sencilla']);
    }

    public function test_can_get_room_by_id(): void
    {
        $room = $this->hotel->rooms()->create($this->roomData());

        $this->getJson("/api/v1/hotels/{$this->hotel->id}/rooms/{$room->id}")
            ->assertStatus(200)
            ->assertJsonFragment(['id' => $room->id]);
    }

    public function test_get_room_returns_404_when_not_found(): void
    {
        $this->getJson("/api/v1/hotels/{$this->hotel->id}/rooms/999")
            ->assertStatus(404);
    }

    public function test_can_update_room(): void
    {
        $room = $this->hotel->rooms()->create($this->roomData());

        $this->putJson("/api/v1/hotels/{$this->hotel->id}/rooms/{$room->id}", $this->roomData(['quantity' => 10]))
            ->assertStatus(200)
            ->assertJsonFragment(['quantity' => 10]);
    }

    public function test_can_delete_room(): void
    {
        $room = $this->hotel->rooms()->create($this->roomData());

        $this->deleteJson("/api/v1/hotels/{$this->hotel->id}/rooms/{$room->id}")
            ->assertStatus(200)
            ->assertJsonFragment(['message' => 'Habitación eliminada correctamente']);

        $this->assertDatabaseMissing('hotel_rooms', ['id' => $room->id]);
    }

    // --- Regla: Estandar solo acepta Sencilla y Doble ---

    public function test_estandar_accepts_sencilla(): void
    {
        $this->postJson("/api/v1/hotels/{$this->hotel->id}/rooms", $this->roomData(['accommodation' => 'Sencilla']))
            ->assertStatus(201);
    }

    public function test_estandar_accepts_doble(): void
    {
        $this->postJson("/api/v1/hotels/{$this->hotel->id}/rooms", $this->roomData(['accommodation' => 'Doble']))
            ->assertStatus(201);
    }

    public function test_estandar_rejects_triple(): void
    {
        $this->postJson("/api/v1/hotels/{$this->hotel->id}/rooms", $this->roomData(['accommodation' => 'Triple']))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['accommodation']);
    }

    public function test_estandar_rejects_cuadruple(): void
    {
        $this->postJson("/api/v1/hotels/{$this->hotel->id}/rooms", $this->roomData(['accommodation' => 'Cuadruple']))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['accommodation']);
    }

    // --- Regla: Junior solo acepta Triple y Cuadruple ---

    public function test_junior_accepts_triple(): void
    {
        $this->postJson("/api/v1/hotels/{$this->hotel->id}/rooms", $this->roomData(['room_type' => 'Junior', 'accommodation' => 'Triple']))
            ->assertStatus(201);
    }

    public function test_junior_accepts_cuadruple(): void
    {
        $this->postJson("/api/v1/hotels/{$this->hotel->id}/rooms", $this->roomData(['room_type' => 'Junior', 'accommodation' => 'Cuadruple']))
            ->assertStatus(201);
    }

    public function test_junior_rejects_sencilla(): void
    {
        $this->postJson("/api/v1/hotels/{$this->hotel->id}/rooms", $this->roomData(['room_type' => 'Junior', 'accommodation' => 'Sencilla']))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['accommodation']);
    }

    public function test_junior_rejects_doble(): void
    {
        $this->postJson("/api/v1/hotels/{$this->hotel->id}/rooms", $this->roomData(['room_type' => 'Junior', 'accommodation' => 'Doble']))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['accommodation']);
    }

    // --- Regla: Suite acepta Sencilla, Doble y Triple ---

    public function test_suite_accepts_sencilla(): void
    {
        $this->postJson("/api/v1/hotels/{$this->hotel->id}/rooms", $this->roomData(['room_type' => 'Suite', 'accommodation' => 'Sencilla']))
            ->assertStatus(201);
    }

    public function test_suite_accepts_doble(): void
    {
        $this->postJson("/api/v1/hotels/{$this->hotel->id}/rooms", $this->roomData(['room_type' => 'Suite', 'accommodation' => 'Doble']))
            ->assertStatus(201);
    }

    public function test_suite_accepts_triple(): void
    {
        $this->postJson("/api/v1/hotels/{$this->hotel->id}/rooms", $this->roomData(['room_type' => 'Suite', 'accommodation' => 'Triple']))
            ->assertStatus(201);
    }

    public function test_suite_rejects_cuadruple(): void
    {
        $this->postJson("/api/v1/hotels/{$this->hotel->id}/rooms", $this->roomData(['room_type' => 'Suite', 'accommodation' => 'Cuadruple']))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['accommodation']);
    }

    // --- Regla: cantidad no supera max_rooms ---

    public function test_cannot_exceed_max_rooms_on_create(): void
    {
        $this->postJson("/api/v1/hotels/{$this->hotel->id}/rooms", $this->roomData(['quantity' => 21]))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['quantity']);
    }

    public function test_capacity_considers_all_existing_rooms(): void
    {
        $this->hotel->rooms()->create($this->roomData(['quantity' => 15]));

        $this->postJson("/api/v1/hotels/{$this->hotel->id}/rooms", $this->roomData(['accommodation' => 'Doble', 'quantity' => 10]))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['quantity']);
    }

    public function test_capacity_allows_exact_max_rooms(): void
    {
        $this->postJson("/api/v1/hotels/{$this->hotel->id}/rooms", $this->roomData(['quantity' => 20]))
            ->assertStatus(201);
    }

    public function test_update_considers_capacity_excluding_own_quantity(): void
    {
        $room = $this->hotel->rooms()->create($this->roomData(['quantity' => 15]));

        $this->putJson("/api/v1/hotels/{$this->hotel->id}/rooms/{$room->id}", $this->roomData(['quantity' => 20]))
            ->assertStatus(200);
    }

    // --- Regla: no duplicar tipo+acomodación por hotel ---

    public function test_cannot_create_duplicate_room_type_and_accommodation(): void
    {
        $this->hotel->rooms()->create($this->roomData());

        $this->postJson("/api/v1/hotels/{$this->hotel->id}/rooms", $this->roomData(['quantity' => 3]))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['accommodation']);
    }

    public function test_same_combo_can_exist_in_different_hotels(): void
    {
        $otherHotel = Hotels::create([
            'name'      => 'Otro Hotel',
            'address'   => 'Cra 5',
            'city'      => 'Medellin',
            'nit'       => '99999999-9',
            'max_rooms' => 30,
        ]);

        $this->hotel->rooms()->create($this->roomData());

        $this->postJson("/api/v1/hotels/{$otherHotel->id}/rooms", $this->roomData())
            ->assertStatus(201);
    }

    public function test_update_allows_keeping_same_combo(): void
    {
        $room = $this->hotel->rooms()->create($this->roomData());

        $this->putJson("/api/v1/hotels/{$this->hotel->id}/rooms/{$room->id}", $this->roomData(['quantity' => 8]))
            ->assertStatus(200);
    }

    // --- Catálogos ---

    public function test_catalogs_room_types_returns_all_types_with_accommodations(): void
    {
        $this->getJson('/api/v1/catalogs/room-types')
            ->assertStatus(200)
            ->assertJsonCount(3)
            ->assertJsonFragment(['value' => 'Estandar'])
            ->assertJsonFragment(['value' => 'Junior'])
            ->assertJsonFragment(['value' => 'Suite']);
    }

    public function test_catalogs_accommodations_returns_all_options(): void
    {
        $this->getJson('/api/v1/catalogs/accommodations')
            ->assertStatus(200)
            ->assertJsonCount(4);
    }
}
