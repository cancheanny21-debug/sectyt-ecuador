<?php

namespace App\Http\Requests;

use App\Models\Sale;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    protected function prepareForValidation(): void
    {
        $lines = collect($this->input('lines', []))
            ->filter(fn ($line) => filled($line['product_id'] ?? null))
            ->map(fn ($line) => [
                'product_id' => (int) $line['product_id'],
                'quantity' => (int) ($line['quantity'] ?? 0),
            ])
            ->values()
            ->all();

        $this->merge([
            'payment_method' => trim((string) $this->input('payment_method')),
            'lines' => $lines,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'customer_id' => ['required', 'integer', 'exists:customers,id'],
            'payment_method' => ['required', Rule::in(Sale::PAYMENT_METHODS)],
            'lines' => ['required', 'array', 'min:1'],
            'lines.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'lines.*.quantity' => ['required', 'integer', 'min:1'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'customer_id.required' => 'Seleccione un cliente.',
            'customer_id.exists' => 'El cliente no está registrado.',
            'payment_method.required' => 'Seleccione el método de pago declarado.',
            'payment_method.in' => 'El método de pago no es válido.',
            'lines.required' => 'Agregue al menos un producto.',
            'lines.min' => 'Agregue al menos un producto.',
            'lines.*.quantity.min' => 'La cantidad mínima es 1.',
        ];
    }
}
