<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Objet extends Model
{
    use hasfactorie
	
	protected $fillable = [
        'nom_objet',
        'description_objet',
        'statut_auth',
        'unicite',
        'id_collection',
        'id_user',
    ];
	
	public function utilisateur(){
        return $this->belongsTo(User::class);
    }
	
	public function collection() : BelongsTo {
        return $this->belongsTo(Collection::class);
    }
}
