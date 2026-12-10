<?php

namespace App\Http\Requests\Categoria;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Reglas para crear (POST) y actualizar (PUT/PATCH) categorías. */
class CategoriaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('categoria');

        return [
            'nombre' => ['required', 'string', 'max:100', Rule::unique('categorias', 'nombre')->ignore($id)],
            'descripcion' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
