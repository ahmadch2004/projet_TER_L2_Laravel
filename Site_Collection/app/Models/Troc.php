<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Troc extends Model
{
    use HasFactory;

    protected $fillable = [
        'proposeur_id',
        'receveur_id',
        'statut',
        'troc_date',
    ];


    public function utilisateurPropose(): BelongsTo
    {
        return $this->belongsTo(User::class, 'proposeur_id');
    }


    public function utilisateurRecoit(): BelongsTo
    {
        return $this->belongsTo(User::class, 'receveur_id');
    }

    public function objets(): BelongsToMany
    {
        return $this->belongsToMany(Objet::class, 'objet_troc', 'id_troc', 'id_objet');
    }
}
