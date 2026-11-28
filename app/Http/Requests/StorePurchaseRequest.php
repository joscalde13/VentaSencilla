<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePurchaseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'product_name' => ['required', 'string', 'max:150'],
            'quantity' => ['required', 'integer', 'min:1', 'max:1000000'],
            'unit_price' => ['required', 'regex:/^(?:0|[1-9][0-9]{0,5})(?:\.[0-9]{1,2})?$/'],
            'purchase_date' => ['required', 'date_format:Y-m-d'],
        ];
    }

    public function messages(): array
    {
        return [
            'product_name.required' => 'Escribe el nombre del producto.',
            'product_name.string' => 'Escribe un nombre de producto válido.',
            'product_name.max' => 'El nombre del producto no puede superar 150 caracteres.',
            'quantity.required' => 'Escribe la cantidad.',
            'quantity.integer' => 'La cantidad debe ser un número entero.',
            'quantity.min' => 'La cantidad debe ser al menos 1.',
            'quantity.max' => 'La cantidad no puede superar 1,000,000.',
            'unit_price.required' => 'Escribe el precio unitario.',
            'unit_price.regex' => 'Escribe un precio entre 0 y 999999.99, con hasta dos decimales.',
            'purchase_date.required' => 'Selecciona la fecha de compra.',
            'purchase_date.date_format' => 'Selecciona una fecha de compra válida.',
        ];
    }
}
