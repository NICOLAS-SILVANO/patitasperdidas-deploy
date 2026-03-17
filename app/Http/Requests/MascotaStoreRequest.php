<?php

namespace App\Http\Requests;

use App\Enums\EspecieMascota;
use App\Enums\SexoMascota;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MascotaStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:100'],
            'especie' => ['required', Rule::enum(EspecieMascota::class)],
            'raza' => ['required', 'string', 'max:100'],
            'color_primario' => ['required', 'string', 'max:80'],
            'color_secundario' => ['nullable', 'string', 'max:200'],
            'sexo' => ['required', Rule::enum(SexoMascota::class)],
            'foto_principal' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];
    }

    /**
     * Custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'foto_principal.required' => 'Debes subir al menos una foto de tu mascota.',
            'foto_principal.image' => 'El archivo debe ser una imagen válida.',
            'foto_principal.mimes' => 'La foto debe ser JPG, JPEG, PNG o WEBP.',
            'foto_principal.max' => 'La foto no puede superar los 5MB.',
        ];
    }
}
