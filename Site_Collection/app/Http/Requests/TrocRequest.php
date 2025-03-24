<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TrocRequest extends FormRequest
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
            'conversation_id' => 'required|exists:conversations,id',
            'proposeur_id' => 'required|exists:users,id',
            'receveur_id' => 'required|exists:users,id',
            'collection_id_proposeur' => 'required|exists:collections,id',
            'collection_id_receveur' => 'required|exists:collections,id',
            'objets_proposeur' => 'required|array|min:1',
            'objets_receveur' => 'required|array|min:1',

        ];
    }

    public function messages(): array
    {
        return [
            'objets_proposeur.required' => 'Vous devez sélectionner au moins un objet à proposer.',
            'objets_proposeur.min' => 'Vous devez proposer au moins un objet.',
            'objets_receveur.required' => 'Vous devez sélectionner au moins un objet en retour.',
            'objets_receveur.min' => 'Vous devez accepter au moins un objet en échange.',
        ];
    }

    public function attributes(): array
    {
        return [
            'conversation_id' => 'conversation_id',
            'proposeur_id' => 'proposeur_id',
            'receveur_id' => 'receveur_id',
            'collection_id_proposeur' => 'collection_id_proposeur',
            'collection_id_receveur' => 'collection_id_receveur',
            'objets_proposeur' => 'objets_proposeur',
            'objets_receveur' => 'objets_receveur',
        ];
    }
}
