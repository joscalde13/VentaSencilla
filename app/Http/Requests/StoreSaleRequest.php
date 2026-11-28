<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSaleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_name' => ['required', 'string', 'max:150'],
            'quantity' => ['required', 'integer', 'min:1', 'max:1000000'],
            'delivery_date' => ['required', 'date_format:Y-m-d'],
            'hour' => ['required', 'integer', 'between:1,12'],
            'minute' => ['required', 'integer', 'between:0,59'],
            'period' => ['required', Rule::in(['AM', 'PM'])],
            'delivery_place' => ['required', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'customer_name.required' => 'Escribe el nombre del cliente.',
            'customer_name.string' => 'Escribe un nombre de cliente válido.',
            'customer_name.max' => 'El nombre del cliente no puede superar 150 caracteres.',
            'quantity.required' => 'Escribe la cantidad.',
            'quantity.integer' => 'La cantidad debe ser un número entero.',
            'quantity.min' => 'La cantidad debe ser al menos 1.',
            'quantity.max' => 'La cantidad no puede superar 1,000,000.',
            'delivery_date.required' => 'Selecciona la fecha de entrega.',
            'delivery_date.date_format' => 'Selecciona una fecha de entrega válida.',
            'hour.required' => 'Selecciona la hora.',
            'hour.integer' => 'Selecciona una hora válida.',
            'hour.between' => 'Selecciona una hora válida.',
            'minute.required' => 'Selecciona los minutos.',
            'minute.integer' => 'Selecciona minutos válidos.',
            'minute.between' => 'Selecciona minutos válidos.',
            'period.required' => 'Selecciona AM o PM.',
            'period.in' => 'Selecciona AM o PM.',
            'delivery_place.required' => 'Escribe el lugar de entrega.',
            'delivery_place.string' => 'Escribe un lugar de entrega válido.',
            'delivery_place.max' => 'El lugar de entrega no puede superar 255 caracteres.',
        ];
    }
}
