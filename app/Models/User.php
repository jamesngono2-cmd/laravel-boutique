<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Les attributs autorisés pour l’assignation de masse.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * Les attributs masqués lors de la sérialisation.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Les attributs convertis automatiquement.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relations

    public function produits()
    {
        return $this->hasMany(Produit::class);
    }

    public function boutique()
    {
        return $this->hasOne(Boutique::class);
    }

    // Scopes de rôle (optionnels)

    public function scopeAdmins($query)
    {
        return $query->where('role', 'admin');
    }

    public function scopeVendeurs($query)
    {
        return $query->where('role', 'vendor');
    }

    public function scopeClients($query)
    {
        return $query->where('role', 'client');
    }
}
