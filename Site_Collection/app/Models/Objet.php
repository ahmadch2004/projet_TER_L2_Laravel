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
        'image',
        'statut_auth',
        'unicite',
        'collection_id',
    ];

    protected $attributes = [
        'statut_auth' => 0,
        'unicite' => 0,
    ];


	public function collection(): BelongsTo
	{
		return $this->belongsTo(Collection::class, 'collection_id');
	}

}
