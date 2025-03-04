<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ObjetRequest extends FormRequest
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
            'nom_objet' => ['required', 'max:30'],
            'description_objet' => ['required', 'max:200'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'], // mais obligatoire dans x_form(edit/create)
            'statut_auth' => ['nullable', 'boolean'],
            'unicite' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
	{
		return [
            'nom_objet.required' => 'Le nom de l\'objet est requis.',
            'nom_objet.max' => 'Le nom de l\'objet ne peut pas dépasser 30 caractères.',

            'description_objet.required' => 'La description de l\'objet est requise.',
            'description_objet.max' => 'La description de l\'objet ne peut pas dépasser 200 caractères.',

            'image.image' => 'Le fichier téléchargé doit être une image.',
            'image.mimes' => 'L\'image doit être de type jpeg, png, jpg ou gif.',
            'image.max' => 'L\'image ne doit pas dépasser 2 Mo.',
        ];
	}
    
    public function attributes() : array
    {
        return [
            'nom_objet' => 'nom_objet',
            'description_objet' => 'description_objet',
            'image' => 'image',
            'statut_auth' => 'statut_auth',
            'unicite' => 'unicite',
        ];
    }
}
