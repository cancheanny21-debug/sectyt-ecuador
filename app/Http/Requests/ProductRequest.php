<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    protected function prepareForValidation(): void
    {
        $emptyAsNull = [];

        foreach (['description', 'scale', 'material', 'frequency', 'control_range', 'features'] as $field) {
            if ($this->input($field) === '') {
                $emptyAsNull[$field] = null;
            }
        }

        $this->merge([
            'name' => trim((string) $this->input('name')),
            'brand' => trim((string) $this->input('brand')),
            'model' => trim((string) $this->input('model')),
            ...$emptyAsNull,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $productId = $this->route('product')?->id;

        return [
            'name' => ['required', 'string', 'min:3', 'max:150'],
            'brand' => ['required', 'string', 'min:2', 'max:100'],
            'model' => [
                'required',
                'string',
                'max:100',
                Rule::unique('products', 'model')
                    ->where(fn ($query) => $query->where('brand', $this->input('brand')))
                    ->ignore($productId),
            ],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'description' => ['nullable', 'string', 'max:2000'],
            'price' => ['required', 'numeric', 'gt:0', 'decimal:0,2'],
            'stock' => ['required', 'integer', 'min:0'],
            'scale' => ['nullable', 'string', 'max:50'],
            'material' => ['nullable', 'string', 'max:255'],
            'frequency' => ['nullable', 'string', 'max:50'],
            'control_range' => ['nullable', 'string', 'max:100'],
            'features' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'is_active' => ['required', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'nombre',
            'brand' => 'marca',
            'model' => 'modelo',
            'category_id' => 'categoría',
            'description' => 'descripción',
            'price' => 'precio',
            'stock' => 'stock',
            'scale' => 'escala',
            'material' => 'material',
            'frequency' => 'frecuencia',
            'control_range' => 'alcance del control',
            'features' => 'características',
            'image' => 'imagen',
            'is_active' => 'estado',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'El nombre es obligatorio.',
            'name.min' => 'El nombre debe tener al menos 3 caracteres.',
            'brand.required' => 'La marca es obligatoria.',
            'model.required' => 'El modelo es obligatorio.',
            'model.unique' => 'Ya existe un producto con esta marca y modelo.',
            'category_id.required' => 'Seleccione una categoría.',
            'category_id.exists' => 'La categoría seleccionada no existe.',
            'price.required' => 'El precio es obligatorio.',
            'price.gt' => 'El precio debe ser mayor que cero.',
            'price.decimal' => 'El precio debe tener como máximo dos decimales.',
            'stock.required' => 'El stock es obligatorio.',
            'stock.min' => 'El stock no puede ser negativo.',
            'image.image' => 'El archivo debe ser una imagen.',
            'image.mimes' => 'La imagen debe ser JPG, JPEG, PNG o WEBP.',
            'image.max' => 'La imagen no debe superar 5 MB.',
        ];
    }
}
