<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Http\Requests\MessageRequest;

class MessageRequest extends FormRequest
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
            'message' => 'required|string|max:500',
            'conversation_id' => 'required|exists:conversations,id',
            'user_id' => 'required|exists:users,id',
        ];
    }

    public function messages(): array
	{
		return [
            'message.required' => 'Le message ne peut pas être vide.',
            'message.string' => 'Le message doit être une chaîne de caractères.',
            'message.max' => 'Le message ne peut pas dépasser 500 caractères.',

            'conversation_id.required' => 'La conversation est requise.',
            'conversation_id.exists' => 'La conversation spécifiée n\'existe pas.',

            'user_id.required' => 'L\'utilisateur est requis.',
            'user_id.exists' => 'L\'utilisateur spécifié n\'existe pas.',
        ];
	}
    
    public function attributes() : array
    {
        return [
            'message' => 'message',
            'conversation_id' => 'conversation_id',
            'user_id' => 'user_id',
        ];
    }
}
