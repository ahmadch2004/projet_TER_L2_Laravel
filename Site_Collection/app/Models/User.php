<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;


class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable , HasRoles;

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
		'Indice_confiance', //Pourquoi il y'a 2 indice confiance ???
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
        return $this->hasMany(Collection::class, 'id_user');
    }

    public function avisDonnes()
    {
        return $this->hasMany(Avis::class, 'id_user');
    }

    public function avisRecus()
    {
        return $this->hasMany(Avis::class, 'id_user_cible');
    }

    public function objets()
    {
        return $this->hasMany(Objet::class, 'id_user');
    }

    public function trocsProposes()
    {
        return $this->hasMany(Troc::class, 'id_user_propose');
    }

    public function trocsRecus()
    {
        return $this->hasMany(Troc::class, 'id_user_recoit');
    }

    public function conversations()
    {
        return $this->belongsToMany(Conversation::class, 'participe', 'id_user', 'id_conversation');
    }

    public function messages()
    {
        return $this->hasMany(Message::class, 'id_user');
    }


}
