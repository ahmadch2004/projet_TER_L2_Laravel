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
            'conversation_id' => 'required|exists:conversations,id',
            'proposeur_id' => 'required|exists:users,id',
            'receveur_id' => 'required|exists:users,id',
            'collection_id_proposeur' => 'required|exists:collections,id',
            'collection_id_receveur' => 'required|exists:collections,id',
            'objets_proposeur' => 'required|array',
            'objets_receveur' => 'required|array',
        ];
    }

    public function attributes()
    {
        return [
            'objets_proposeur' => 'objets proposés par vous',
            'objets_receveur' => 'objets proposés par l\'utilisateur B',
            'conversation_id' => 'ID de la conversation',
            'collection_id_proposeur' => 'ID de votre collection',
            'collection_id_receveur' => 'ID de la collection de l\'utilisateur B',
            'receveur_id' => 'utilisateur B',
        ];
    }
}
