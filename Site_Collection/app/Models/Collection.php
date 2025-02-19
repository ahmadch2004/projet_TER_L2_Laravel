<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\User;
use App\Models\Objet;

class Collection extends Model
{
    use HasFactory;

    protected $table = 'collections';

    protected $fillable = [
        'nom_collection',
        'visibilite',
        'id_objet',
		'id_user',
    ];

	public function utilisateur(){
        return $this->belongsTo(User::class, 'id_user');
    }

	public function objets() : BelongsToMany {
        return $this->belongsToMany(Objet::class);
    }
}
