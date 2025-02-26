<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Laravel\Sanctum\HasApiTokens;


class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable , HasRoles, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'f_name',
        'address',
        'b_date',
        'ind_conf',
        'ph_number',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function collections()
    {
        return $this->hasMany(Collection::class, 'user_id');
    }

    public function avisDonnes()
	{
		return $this->hasMany(Avis::class, 'user_id');
	}

	public function avisRecus()
	{
		return $this->hasMany(Avis::class, 'cible_id');
	}	

    public function objets()
    {
        return $this->hasMany(Objet::class, 'user_id');
    }

	public function trocsProposes()
	{
		return $this->hasMany(Troc::class, 'proposeur_id');
	}

	public function trocsRecus()
	{
		return $this->hasMany(Troc::class, 'receveur_id');
	}

    public function conversations()
    {
        return $this->belongsToMany(Conversation::class, 'user_conversation', 'user_id', 'conversation_id');
    }

    public function messages()
    {
        return $this->hasMany(Message::class, 'user_id');
    }
	
	function amis()
	{
		return $this->belongsToMany(User::class, 'amis', 'user_id', 'ami_id')
					->withPivot('statut')
					->withTimestamps();
	}

	public function demandesAmis()
	{
		return $this->belongsToMany(User::class, 'amis', 'ami_id', 'user_id')
					->withPivot('statut')
					->withTimestamps();
	}
	
	public function getFormattedPhoneNumber()
	{
    // Exemple de formatage simple
		return preg_replace('/(\d{2})(?=\d)/', '$1 ', $this->ph_number); // Ajoute des espaces tous les 2 chiffres
	}

}
