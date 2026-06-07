# System Hotels - Backend

API REST para gestión hotelera desarrollada en Laravel 12 con PostgreSQL.

## Tecnologías

- PHP 8.3
- Laravel 12
- PostgreSQL 16
- Laravel Sanctum
- PHPUnit 12

## Requisitos previos

- PHP >= 8.2
- Composer
- PostgreSQL

## Instalación

```bash
git clone <url-del-repositorio>
cd systemHotels_backend

composer install

cp .env.example .env
php artisan key:generate
```

Configurar la base de datos en `.env`:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=systemHotels
DB_USERNAME=tu_usuario
DB_PASSWORD=tu_contraseña
```

### Opción A — Importar el dump (recomendado)

Incluye la estructura completa y datos de ejemplo listos para usar.

```bash
createdb systemHotels
psql -U tu_usuario -d systemHotels -f database/dump.sql
```

### Opción B — Migraciones desde cero

```bash
php artisan migrate
php artisan db:seed
```

## Pruebas

```bash
php artisan test
```

53 tests, 106 assertions.

---

## Diagrama entidad-relación

```mermaid
erDiagram
    hotels {
        bigint id PK
        varchar name
        varchar address
        varchar city
        varchar nit UK
        int max_rooms
        timestamp created_at
        timestamp updated_at
    }

    hotel_rooms {
        bigint id PK
        bigint hotel_id FK
        varchar room_type
        varchar accommodation
        int quantity
        timestamp created_at
        timestamp updated_at
    }

    hotels ||--o{ hotel_rooms : "tiene"
```

## Diagrama de clases

```mermaid
classDiagram
    class Hotels {
        +string name
        +string address
        +string city
        +string nit
        +int max_rooms
        +rooms() HasMany
    }

    class HotelRoom {
        +int hotel_id
        +RoomType room_type
        +Accommodation accommodation
        +int quantity
        +hotel() BelongsTo
    }

    class RoomType {
        <<enumeration>>
        Estandar
        Junior
        Suite
        +allowedAccommodations() array
        +allowedAccommodationValues() array
    }

    class Accommodation {
        <<enumeration>>
        Sencilla
        Doble
        Triple
        Cuadruple
    }

    Hotels "1" --> "0..*" HotelRoom
    HotelRoom --> RoomType
    HotelRoom --> Accommodation
    RoomType --> Accommodation
```

## Flujo de validación al asignar habitación

```mermaid
sequenceDiagram
    actor Cliente
    participant API
    participant HotelRoomRequest
    participant RoomType
    participant DB

    Cliente->>API: POST /api/v1/hotels/{id}/rooms
    API->>HotelRoomRequest: validar campos básicos
    HotelRoomRequest->>RoomType: ¿accommodation permitida para room_type?
    RoomType-->>HotelRoomRequest: retorna acomodaciones válidas

    alt acomodación no permitida
        HotelRoomRequest-->>Cliente: 422
    end

    HotelRoomRequest->>DB: ¿ya existe combo tipo+acomodación en este hotel?

    alt combo duplicado
        HotelRoomRequest-->>Cliente: 422
    end

    HotelRoomRequest->>DB: suma quantity de habitaciones existentes
    
    alt supera max_rooms
        HotelRoomRequest-->>Cliente: 422
    end

    API->>DB: INSERT hotel_rooms
    API-->>Cliente: 201
```

---

## Reglas de negocio

Las acomodaciones válidas dependen del tipo de habitación:

- **Estándar** → Sencilla, Doble
- **Junior** → Triple, Cuádruple
- **Suite** → Sencilla, Doble, Triple

Otras restricciones:
- El NIT de cada hotel debe ser único
- La cantidad total de habitaciones asignadas no puede superar el `max_rooms` del hotel
- No se puede repetir la misma combinación tipo + acomodación dentro del mismo hotel

---

## Endpoints

### Hoteles

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET | `/api/v1/hotels` | Listar hoteles (paginado) |
| POST | `/api/v1/hotels` | Crear hotel |
| GET | `/api/v1/hotels/{id}` | Obtener hotel |
| PUT | `/api/v1/hotels/{id}` | Actualizar hotel |
| DELETE | `/api/v1/hotels/{id}` | Eliminar hotel |

**Body para crear/actualizar:**
```json
{
    "name": "Decameron Cartagena",
    "address": "Calle 23 58-25",
    "city": "Cartagena",
    "nit": "12345678-9",
    "max_rooms": 42
}
```

### Habitaciones

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET | `/api/v1/hotels/{id}/rooms` | Listar habitaciones del hotel |
| POST | `/api/v1/hotels/{id}/rooms` | Asignar habitación |
| GET | `/api/v1/hotels/{id}/rooms/{roomId}` | Obtener habitación |
| PUT | `/api/v1/hotels/{id}/rooms/{roomId}` | Actualizar habitación |
| DELETE | `/api/v1/hotels/{id}/rooms/{roomId}` | Eliminar habitación |

**Body para crear/actualizar:**
```json
{
    "room_type": "Estandar",
    "accommodation": "Sencilla",
    "quantity": 25
}
```

Valores de `room_type`: `Estandar`, `Junior`, `Suite`

Valores de `accommodation`: `Sencilla`, `Doble`, `Triple`, `Cuadruple`

### Catálogos

| Método | Endpoint | Descripción |
|--------|----------|-------------|
| GET | `/api/v1/catalogs/room-types` | Tipos con sus acomodaciones permitidas |
| GET | `/api/v1/catalogs/accommodations` | Todas las acomodaciones |
