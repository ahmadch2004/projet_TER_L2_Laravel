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
        'collection_id_proposeur',
        'collection_id_receveur',
    ];


    public function Proposeur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'proposeur_id');
    }

    public function Receveur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'receveur_id');
    }

    public function objets(): BelongsToMany
    {
        return $this->belongsToMany(Objet::class, 'objet_troc', 'troc_id', 'objet_id');
    }

    public function objetsProposeur()
    {
        return $this->belongsToMany(Objet::class, 'objet_troc', 'troc_id', 'objet_id')
                    ->where('collection_id', $this->collection_id_proposeur);
    }

    public function objetsReceveur()
    {
        return $this->belongsToMany(Objet::class, 'objet_troc', 'troc_id', 'objet_id')
                    ->where('collection_id', $this->collection_id_receveur);
    }
}
