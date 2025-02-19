<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Objet extends Model
{
    use HasFactory;

	protected $fillable = [
        'nom_objet',
        'description_objet',
        'statut_auth',
        'unicite',
        'id_collection',
        'id_user',
    ];

    public function utilisateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }

	public function collection() : BelongsTo {
        return $this->belongsTo(Collection::class);
    }

    public function avis() : HasMany
    {
        return $this->hasMany(Avis::class, 'id_objet');
    }

}
