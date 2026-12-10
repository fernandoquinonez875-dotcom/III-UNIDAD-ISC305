<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Parámetros comunes de todo listado: búsqueda, página, tamaño y papelera.
 * Cada entidad agrega sus filtros en filtros().
 */
abstract class ListadoRequest extends FormRequest
{
    public const POR_PAGINA = [10, 15, 25, 50];

    public function authorize(): bool
    {
        return true; // Todo usuario autenticado comparte acceso (no hay roles).
    }

    public function rules(): array
    {
        return array_merge([
            'q' => ['nullable', 'string', 'max:100'],
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'in:'.implode(',', self::POR_PAGINA)],
            'papelera' => ['nullable', 'boolean'],
        ], $this->filtros());
    }

    protected function filtros(): array
    {
        return [];
    }

    public function criterios(): array
    {
        $datos = $this->validated();
        $datos['per_page'] = (int) ($datos['per_page'] ?? 15);
        $datos['papelera'] = $this->boolean('papelera');

        return $datos;
    }
}
