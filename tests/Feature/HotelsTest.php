<?php

namespace Tests\Feature;

use App\Models\Hotels;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HotelsTest extends TestCase
{
    use RefreshDatabase;

    private function hotelData(array $overrides = []): array
    {
        return array_merge([
            'name'      => 'Decameron Cartagena',
            'address'   => 'Calle 23 58-25',
            'city'      => 'Cartagena',
            'nit'       => '12345678-9',
            'max_rooms' => 42,
        ], $overrides);
    }

    public function test_can_list_hotels(): void
    {
        Hotels::create($this->hotelData());

        $this->getJson('/api/v1/hotels')
            ->assertStatus(200)
            ->assertJsonFragment(['name' => 'Decameron Cartagena']);
    }

    public function test_list_returns_paginated_response(): void
    {
        $this->getJson('/api/v1/hotels')
            ->assertStatus(200)
            ->assertJsonStructure(['data', 'total', 'per_page', 'current_page']);
    }

    public function test_can_create_hotel(): void
    {
        $this->postJson('/api/v1/hotels', $this->hotelData())
            ->assertStatus(201)
            ->assertJsonFragment(['nit' => '12345678-9']);

        $this->assertDatabaseHas('hotels', ['nit' => '12345678-9']);
    }

    public function test_cannot_create_hotel_with_duplicate_nit(): void
    {
        Hotels::create($this->hotelData());

        $this->postJson('/api/v1/hotels', $this->hotelData(['name' => 'Otro Hotel']))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['nit']);
    }

    public function test_create_requires_all_fields(): void
    {
        $this->postJson('/api/v1/hotels', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'address', 'city', 'nit', 'max_rooms']);
    }

    public function test_max_rooms_must_be_at_least_one(): void
    {
        $this->postJson('/api/v1/hotels', $this->hotelData(['max_rooms' => 0]))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['max_rooms']);
    }

    public function test_can_get_hotel_by_id(): void
    {
        $hotel = Hotels::create($this->hotelData());

        $this->getJson("/api/v1/hotels/{$hotel->id}")
            ->assertStatus(200)
            ->assertJsonFragment(['id' => $hotel->id]);
    }

    public function test_get_hotel_returns_404_when_not_found(): void
    {
        $this->getJson('/api/v1/hotels/999')
            ->assertStatus(404)
            ->assertJsonFragment(['message' => 'Hotel no encontrado']);
    }

    public function test_can_update_hotel(): void
    {
        $hotel = Hotels::create($this->hotelData());

        $this->putJson("/api/v1/hotels/{$hotel->id}", $this->hotelData(['max_rooms' => 100]))
            ->assertStatus(200)
            ->assertJsonFragment(['max_rooms' => 100]);
    }

    public function test_update_allows_same_nit_on_same_hotel(): void
    {
        $hotel = Hotels::create($this->hotelData());

        $this->putJson("/api/v1/hotels/{$hotel->id}", $this->hotelData(['name' => 'Nuevo Nombre']))
            ->assertStatus(200);
    }

    public function test_update_rejects_nit_already_used_by_another_hotel(): void
    {
        Hotels::create($this->hotelData(['nit' => '11111111-1']));
        $hotel = Hotels::create($this->hotelData(['nit' => '22222222-2']));

        $this->putJson("/api/v1/hotels/{$hotel->id}", $this->hotelData(['nit' => '11111111-1']))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['nit']);
    }

    public function test_update_returns_404_when_not_found(): void
    {
        $this->putJson('/api/v1/hotels/999', $this->hotelData())
            ->assertStatus(404);
    }

    public function test_can_delete_hotel(): void
    {
        $hotel = Hotels::create($this->hotelData());

        $this->deleteJson("/api/v1/hotels/{$hotel->id}")
            ->assertStatus(200)
            ->assertJsonFragment(['message' => 'Hotel eliminado correctamente']);

        $this->assertDatabaseMissing('hotels', ['id' => $hotel->id]);
    }

    public function test_delete_returns_404_when_not_found(): void
    {
        $this->deleteJson('/api/v1/hotels/999')
            ->assertStatus(404);
    }

    public function test_id_cannot_be_mass_assigned(): void
    {
        $response = $this->postJson('/api/v1/hotels', $this->hotelData(['id' => 999]));

        $response->assertStatus(201);
        $this->assertNotEquals(999, $response->json('id'));
    }
}
