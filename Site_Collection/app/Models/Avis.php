<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Avis extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'cible_id',
        'troc_id',
        'note',
        'commentaire',
    ];

    public function utilisateur()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function utilisateurCible()
    {
        return $this->belongsTo(User::class, 'cible_id');
    }

    public function objet()
    {
        return $this->belongsTo(Troc::class, 'troc_id');
    }
}
