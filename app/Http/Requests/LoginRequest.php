<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    // Si falla la validacion vuelve al formulario correcto y con su propio grupo de errores.
    protected $redirect = '/acceso#iniciar';
    protected $errorBag = 'login';

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['correo' => mb_strtolower((string) $this->input('correo'))]);
    }

    public function rules(): array
    {
        return [
            'correo' => ['required', 'email', 'max:100'],
            'password' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'correo.required' => 'Escribe tu correo electrónico.',
            'correo.email' => 'Escribe un correo válido.',
            'password.required' => 'Escribe tu contraseña.',
        ];
    }
}
