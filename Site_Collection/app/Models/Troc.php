<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Troc extends Model
{
    use HasFactory;

    protected $table = 'trocs';

    protected $fillable = [
        'id_user_propose',
        'id_user_recoit',
        'statut',
    ];


    public function utilisateurPropose(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user_propose');
    }


    public function utilisateurRecoit(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user_recoit');
    }

    public function objets(): BelongsToMany
    {
        return $this->belongsToMany(Objet::class, 'impliquer', 'id_troc', 'id_objet');
    }
}
