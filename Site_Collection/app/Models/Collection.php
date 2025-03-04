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

    protected $fillable = [
        'nom_collection',
        'visibilite',
        'objet_id',
		'user_id',
    ];

    protected $attributes = [
        'visibilite' => 0,
    ];

	public function utilisateur(){
        return $this->belongsTo(User::class, 'user_id');
    }

	public function objets(){
        return $this->hasMany(Objet::class);
    }
}
