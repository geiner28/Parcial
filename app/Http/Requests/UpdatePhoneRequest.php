<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePhoneRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'category_id' => [
                'sometimes',
                'required',
                'integer',
                'exists:categories,id'
            ],
            'phone_brand' => [
                'sometimes',
                'required',
                'string',
                'max:100',
                'regex:/^[a-zA-Z\s\-]+$/' // Solo letras, espacios y guiones
            ],
            'phone_model' => [
                'sometimes',
                'required',
                'string',
                'max:150'
            ],
            'barcode' => [
                'sometimes',
                'required',
                'string',
                'max:50',
                'unique:phones,barcode,' . ($this->phone ? $this->phone->id : 'NULL'),
                'regex:/^[A-Z0-9]+$/' // Solo mayúsculas y números
            ],
            'phone_price' => [
                'sometimes',
                'required',
                'numeric',
                'min:0',
                'max:99999999.99' // Precio máximo razonable
            ],
            'phone_display_size' => [
                'sometimes',
                'nullable',
                'integer',
                'min:1',
                'max:20' // Pulgadas máximas razonables
            ],
            'phone_is_smartphone' => [
                'sometimes',
                'required',
                'boolean'
            ]
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'category_id.required' => 'La categoría es obligatoria.',
            'category_id.integer' => 'La categoría debe ser un número entero.',
            'category_id.exists' => 'La categoría seleccionada no existe.',
            
            'phone_brand.required' => 'La marca del teléfono es obligatoria.',
            'phone_brand.string' => 'La marca debe ser una cadena de texto.',
            'phone_brand.max' => 'La marca no puede exceder los 100 caracteres.',
            'phone_brand.regex' => 'La marca solo puede contener letras, espacios y guiones.',
            
            'phone_model.required' => 'El modelo del teléfono es obligatorio.',
            'phone_model.string' => 'El modelo debe ser una cadena de texto.',
            'phone_model.max' => 'El modelo no puede exceder los 150 caracteres.',
            
            'barcode.required' => 'El código de barras es obligatorio.',
            'barcode.string' => 'El código de barras debe ser una cadena de texto.',
            'barcode.max' => 'El código de barras no puede exceder los 50 caracteres.',
            'barcode.unique' => 'Este código de barras ya está registrado.',
            'barcode.regex' => 'El código de barras solo puede contener letras mayúsculas y números.',
            
            'phone_price.required' => 'El precio del teléfono es obligatorio.',
            'phone_price.numeric' => 'El precio debe ser un valor numérico.',
            'phone_price.min' => 'El precio no puede ser negativo.',
            'phone_price.max' => 'El precio excede el valor máximo permitido.',
            
            'phone_display_size.integer' => 'El tamaño de pantalla debe ser un número entero.',
            'phone_display_size.min' => 'El tamaño de pantalla debe ser al menos 1 pulgada.',
            'phone_display_size.max' => 'El tamaño de pantalla no puede exceder las 20 pulgadas.',
            
            'phone_is_smartphone.required' => 'Debe especificar si es un smartphone.',
            'phone_is_smartphone.boolean' => 'El campo smartphone debe ser verdadero o falso.'
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'category_id' => 'categoría',
            'phone_brand' => 'marca',
            'phone_model' => 'modelo',
            'barcode' => 'código de barras',
            'phone_price' => 'precio',
            'phone_display_size' => 'tamaño de pantalla',
            'phone_is_smartphone' => 'es smartphone'
        ];
    }
}
