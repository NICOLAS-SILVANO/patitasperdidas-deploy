<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nombres' => ['required', 'string', 'max:100'],
            'apellidos' => ['required', 'string', 'max:100'],
            'curp' => ['required', 'string', 'size:18', 'unique:usuarios,curp', 'regex:/^[A-Z]{4}[0-9]{6}[HM][A-Z]{5}[0-9]{2}$/'],
            'correo_electronico' => ['required', 'string', 'email', 'max:150', 'unique:usuarios,correo_electronico'],
            'codigo_postal' => ['required', 'string', 'size:5', 'regex:/^[0-9]{5}$/'],
            'contrasena' => ['required', 'string', 'confirmed', Password::defaults()],
            'foto_perfil' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nombres.required' => 'El nombre es obligatorio.',
            'nombres.max' => 'El nombre no debe exceder 100 caracteres.',
            'apellidos.required' => 'Los apellidos son obligatorios.',
            'apellidos.max' => 'Los apellidos no deben exceder 100 caracteres.',
            'curp.required' => 'El CURP es obligatorio.',
            'curp.size' => 'El CURP debe tener exactamente 18 caracteres.',
            'curp.unique' => 'Este CURP ya está registrado.',
            'curp.regex' => 'El formato del CURP no es válido.',
            'correo_electronico.required' => 'El correo electrónico es obligatorio.',
            'correo_electronico.email' => 'El correo electrónico debe ser una dirección válida.',
            'correo_electronico.unique' => 'Este correo electrónico ya está registrado.',
            'codigo_postal.required' => 'El código postal es obligatorio.',
            'codigo_postal.size' => 'El código postal debe tener 5 dígitos.',
            'codigo_postal.regex' => 'El código postal debe contener solo números.',
            'contrasena.required' => 'La contraseña es obligatoria.',
            'contrasena.confirmed' => 'Las contraseñas no coinciden.',
            'foto_perfil.image' => 'El archivo debe ser una imagen.',
            'foto_perfil.mimes' => 'La imagen debe ser de tipo: jpeg, png, jpg, gif.',
            'foto_perfil.max' => 'La imagen no debe exceder 2MB.',
        ];
    }
}
