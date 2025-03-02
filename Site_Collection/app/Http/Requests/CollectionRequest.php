<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CollectionRequest extends FormRequest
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
            'nom_collection' => ['required', 'max:30'],
            'visibilite' => ['nullable', 'boolean'],
            'objet_id' => ['nullable', 'exists:objets,id'],
            ];
    }

    public function messages(): array
	{
		return [
			'nom_collection.required' => 'Il faut spécifier un nom.',
			'nom_collection.max' => 'Le nom ne doit pas contenir plus de 30 caractères.',
		];
	}
    
    public function attributes() : array
    {
        return [
            'nom_collection' => 'nom_collection',
            'visibilite' => 'visibilite',
            ];
    }
}
