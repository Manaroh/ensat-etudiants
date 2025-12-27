<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // route déjà protégée par middleware admin
    }

    public function rules(): array
    {
        $studentId = $this->route('student')?->id; // Student model binding

        return [
            'apogee'    => ['required', 'string', 'max:30', "unique:students,apogee,$studentId"],
            'nom'       => ['required', 'string', 'max:100'],
            'prenom'    => ['required', 'string', 'max:100'],
            'email'     => ['required', 'email', 'max:150', "unique:students,email,$studentId"],
            'telephone' => ['nullable', 'string', 'max:30'],
            'photo'     => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
