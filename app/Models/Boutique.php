<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Boutique extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description', 'localisation'];

    public function produits()
    {
        return $this->hasMany(Produit::class);
    }

    public function scopeLocaliseA($query, string $ville)
    {
        return $query->where('localisation', $ville);
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}
