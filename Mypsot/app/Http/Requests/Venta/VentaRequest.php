<?php

namespace App\Http\Requests\Venta;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Una venta exige al menos un producto. El precio no viene del cliente:
 * se toma del producto al momento de registrar la venta.
 */
class VentaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        // El formulario web puede enviar filas vacías; se descartan.
        $items = collect($this->input('items', []))
            ->filter(fn ($i) => is_array($i) && ($i['producto_id'] ?? '') !== '')
            ->values()
            ->all();
        $this->merge(['items' => $items]);
    }

    public function rules(): array
    {
        return [
            'cliente_id' => ['nullable', 'integer', Rule::exists('clientes', 'id')->whereNull('deleted_at')],
            'fecha' => ['nullable', 'date'],
            'items' => ['required', 'array', 'min:1', 'max:100'],
            'items.*.producto_id' => ['required', 'integer', 'distinct', Rule::exists('productos', 'id')->whereNull('deleted_at')],
            'items.*.cantidad' => ['required', 'integer', 'min:1', 'max:100000'],
        ];
    }

    public function messages(): array
    {
        return [
            'items.required' => 'Agregue al menos un producto.',
            'items.min' => 'Agregue al menos un producto.',
            'items.*.producto_id.distinct' => 'No repita el mismo producto; aumente la cantidad.',
        ];
    }
}
