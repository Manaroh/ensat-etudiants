<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // route déjà protégée par middleware admin
    }

    public function rules(): array
    {
        return [
            'apogee'    => ['required', 'string', 'max:30', 'unique:students,apogee'],
            'nom'       => ['required', 'string', 'max:100'],
            'prenom'    => ['required', 'string', 'max:100'],
            'email'     => ['required', 'email', 'max:150', 'unique:students,email'],
            'telephone' => ['nullable', 'string', 'max:30'],
            'photo'     => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
