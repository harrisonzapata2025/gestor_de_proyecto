<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateParametroRequest extends FormRequest
{
    /**
     * Determina si el usuario está autorizado para hacer esta petición.
     */
    public function authorize(): bool
    {
        // Cambiado a true para permitir la validación.
        // Aquí podrías verificar por Policy o rol:
        // return $this->user()->can('update', Parametro::class);
        return true;
    }

    /**
     * Obtiene las reglas de validación que aplican a la petición.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nombre' => ['sometimes', 'required', 'string', 'max:255'],
            'valor'  => ['sometimes', 'required'],  // Agrega 'string', 'numeric', etc., según corresponda
            // Si tu modelo tiene más campos, añádelos aquí:
            // 'descripcion' => ['nullable', 'string'],
            // 'activo'      => ['boolean'],
        ];
    }

    /**
     * Mensajes de error personalizados (opcional).
     */
    public function messages(): array
    {
        return [
            'nombre.required' => 'El campo nombre es obligatorio cuando se envía.',
            'nombre.max'      => 'El nombre no puede exceder 255 caracteres.',
            'valor.required'  => 'El campo valor es obligatorio cuando se envía.',
        ];
    }

    /**
     * Atributos amigables (opcional).
     */
    public function attributes(): array
    {
        return [
            'nombre' => 'nombre del parámetro',
            'valor'  => 'valor del parámetro',
        ];
    }
}