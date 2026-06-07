<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class HotelRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('id');

        return [
            'name'      => 'required|string|max:255',
            'address'   => 'required|string|max:255',
            'city'      => 'required|string|max:255',
            'nit'       => ['required', 'string', 'max:100', Rule::unique('hotels', 'nit')->ignore($id)],
            'max_rooms' => 'required|integer|min:1',
        ];
    }
}
