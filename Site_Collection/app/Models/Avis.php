<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Avis extends Model
{
    use HasFactory;

    protected $table = 'avis';

    protected $fillable = [
        'id_user',
        'id_user_cible',
        'id_objet',
        'note',
        'commentaire',
    ];

    public function utilisateur()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function utilisateurCible()
    {
        return $this->belongsTo(User::class, 'id_user_cible');
    }

    public function objet()
    {
        return $this->belongsTo(Objet::class, 'id_objet');
    }
}
