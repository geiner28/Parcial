<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCategoryRequest extends FormRequest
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
            'name' => [
                'sometimes',
                'required',
                'string',
                'max:100',
                'unique:categories,name,' . $this->category->id
            ],
            'description' => [
                'nullable',
                'string',
                'max:1000'
            ],
            'priority' => [
                'nullable',
                'integer',
                'min:0',
                'max:100'
            ],
            'estado' => [
                'sometimes',
                'required',
                'boolean'
            ],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'name.required' => 'El nombre de la categoría es obligatorio',
            'name.unique' => 'Ya existe una categoría con ese nombre',
            'name.max' => 'El nombre no puede exceder 100 caracteres',
            'estado.required' => 'El estado es obligatorio',
            'estado.boolean' => 'El estado debe ser verdadero o falso',
            'priority.integer' => 'La prioridad debe ser un número entero',
            'priority.min' => 'La prioridad debe ser mayor o igual a 0',
            'priority.max' => 'La prioridad no puede exceder 100',
        ];
    }
}
