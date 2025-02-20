<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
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
                'name' => ['required', 'max:30'],
                'f_name' => ['nullable', 'max:30'],
                'b_date' => ['nullable', 'date'], 
                'ph_number' => ['nullable', 'regex:/^(\+33|0)[1-9](\d{2}){4}$/'],
                'address' => ['nullable', 'max:255'],
                'email' => ['required', 'max:100', 'email'],
            ];
    }
    
    public function messages(): array
	{
		return [
			'name.required' => 'Il faut spécifier un nom.',
			'name.max' => 'Le nom ne doit pas contenir plus de 30 caractères.',
        
			'f_name.max' => 'Le prénom ne doit pas contenir plus de 30 caractères.',
        
			'b_date.date' => 'La date de naissance doit être une date valide.',
        
			'ph_number.max' => 'Le numéro de téléphone ne doit pas contenir plus de 30 caractères.',
			'ph_number.regex' => 'Le numéro de téléphone n\'est pas valide.',
			
			'address.max' => 'L\'adresse ne doit pas contenir plus de 255 caractères.',
        
			'email.required' => 'Il faut spécifier une adresse Email.',
			'email.max' => 'L\'adresse Email ne doit pas contenir plus de 100 caractères.',
			'email.email' => 'L\'adresse Email doit être valide.',
		];
	}
    
    public function attributes() : array
    {
        return [
                'name' => 'name',
                'f_name' => 'f_name',
                'b_date' => 'b_date',
                'ph_number' => 'ph_number',
                'address' => 'address',
                'email' => 'email',
            ];
    }
}
