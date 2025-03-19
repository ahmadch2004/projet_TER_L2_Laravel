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
    public function rules()
    {
        return [
            'objets_a_proposer' => 'required|array', // Les objets que l'utilisateur A veut échanger
            'objets_a_proposer.*' => 'exists:objets,id',  // Assurer que les objets existent dans la base de données
            'objets_receveur' => 'required|array', // Les objets que l'utilisateur B veut échanger
            'objets_receveur.*' => 'exists:objets,id',  // Assurer que les objets existent dans la base de données
            'conversation_id' => 'required|exists:conversations,id', // L'ID de la conversation
            'collection_id_proposeur' => 'required|exists:collections,id',  // ID de la collection de l'utilisateur A
            'collection_id_receveur' => 'required|exists:collections,id',  // ID de la collection de l'utilisateur B
            'receveur_id' => 'required|exists:users,id', // L'utilisateur B auquel l'échange est destiné
        ];
    }

    public function attributes()
    {
        return [
            'objets_a_proposer' => 'objets proposés par vous',
            'objets_receveur' => 'objets proposés par l\'utilisateur B',
            'conversation_id' => 'ID de la conversation',
            'collection_id_proposeur' => 'ID de votre collection',
            'collection_id_receveur' => 'ID de la collection de l\'utilisateur B',
            'receveur_id' => 'utilisateur B',
        ];
    }
}
