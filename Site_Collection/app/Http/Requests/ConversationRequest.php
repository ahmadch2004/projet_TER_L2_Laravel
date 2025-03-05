<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConversationRequest extends FormRequest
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
            'nom_conv' => 'required|string|max:30',

        ];
    }

    public function messages(): array
	{
		return [
            'nom_conv.required' => 'Le nom ne peut pas être vide.',
            'nom_conv.string' => 'Le nom doit être une chaîne de caractères.',
            'nom_conv.max' => 'Le nom ne peut pas dépasser 30 caractères.',
        ];
	}
    
    public function attributes() : array
    {
        return [
            'nom_conv' => 'nom_conv',
        ];
    }
}
