<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegistroRequest extends FormRequest
{
    protected $redirect = '/acceso#registro';
    protected $errorBag = 'registro';

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'correo' => mb_strtolower((string) $this->input('correo')),
            // "300 123 4567" -> "3001234567"
            'telefono' => preg_replace('/[\s\-().]/', '', (string) $this->input('telefono')),
        ]);
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:50'],
            'correo' => ['required', 'email:rfc', 'max:100', 'unique:usuario,correo'],
            'telefono' => ['required', 'regex:/^\+?[0-9]{7,14}$/'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->mixedCase()->numbers()],
            'terminos' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'Escribe tu nombre completo.',
            'nombre.max' => 'El nombre no puede pasar de 50 caracteres.',
            'correo.required' => 'Escribe tu correo electrónico.',
            'correo.email' => 'Escribe un correo válido.',
            'correo.unique' => 'Ya existe una cuenta con ese correo.',
            'telefono.required' => 'Escribe tu teléfono.',
            'telefono.regex' => 'Escribe un teléfono válido (solo números, entre 7 y 14 dígitos).',
            'password.required' => 'Crea una contraseña.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
            'password.min' => 'La contraseña debe tener mínimo 8 caracteres.',
            'password.letters' => 'La contraseña debe incluir letras.',
            'password.mixed' => 'La contraseña debe tener mayúsculas y minúsculas.',
            'password.numbers' => 'La contraseña debe incluir al menos un número.',
            'terminos.accepted' => 'Debes aceptar los términos y la política de privacidad.',
        ];
    }
}
