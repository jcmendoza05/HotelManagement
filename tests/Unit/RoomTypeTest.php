<?php

namespace Tests\Unit;

use App\Enums\Accommodation;
use App\Enums\RoomType;
use PHPUnit\Framework\TestCase;

class RoomTypeTest extends TestCase
{
    public function test_estandar_only_allows_sencilla_and_doble(): void
    {
        $allowed = RoomType::Estandar->allowedAccommodationValues();

        $this->assertEqualsCanonicalizing(['Sencilla', 'Doble'], $allowed);
    }

    public function test_junior_only_allows_triple_and_cuadruple(): void
    {
        $allowed = RoomType::Junior->allowedAccommodationValues();

        $this->assertEqualsCanonicalizing(['Triple', 'Cuadruple'], $allowed);
    }

    public function test_suite_allows_sencilla_doble_and_triple(): void
    {
        $allowed = RoomType::Suite->allowedAccommodationValues();

        $this->assertEqualsCanonicalizing(['Sencilla', 'Doble', 'Triple'], $allowed);
    }

    public function test_estandar_rejects_triple(): void
    {
        $this->assertNotContains(
            Accommodation::Triple->value,
            RoomType::Estandar->allowedAccommodationValues()
        );
    }

    public function test_estandar_rejects_cuadruple(): void
    {
        $this->assertNotContains(
            Accommodation::Cuadruple->value,
            RoomType::Estandar->allowedAccommodationValues()
        );
    }

    public function test_junior_rejects_sencilla(): void
    {
        $this->assertNotContains(
            Accommodation::Sencilla->value,
            RoomType::Junior->allowedAccommodationValues()
        );
    }

    public function test_junior_rejects_doble(): void
    {
        $this->assertNotContains(
            Accommodation::Doble->value,
            RoomType::Junior->allowedAccommodationValues()
        );
    }

    public function test_suite_rejects_cuadruple(): void
    {
        $this->assertNotContains(
            Accommodation::Cuadruple->value,
            RoomType::Suite->allowedAccommodationValues()
        );
    }

    public function test_all_room_types_are_defined(): void
    {
        $values = array_map(fn($t) => $t->value, RoomType::cases());

        $this->assertEqualsCanonicalizing(['Estandar', 'Junior', 'Suite'], $values);
    }

    public function test_all_accommodations_are_defined(): void
    {
        $values = array_map(fn($a) => $a->value, Accommodation::cases());

        $this->assertEqualsCanonicalizing(['Sencilla', 'Doble', 'Triple', 'Cuadruple'], $values);
    }
}
