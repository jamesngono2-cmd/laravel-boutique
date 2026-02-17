<?php

namespace App\Policies;

use App\Models\Produit;
use App\Models\User;

class ProduitPolicy
{
    public function viewAny(User $user)
    {
        return true; // Tous peuvent voir la liste
    }

    public function view(User $user, Produit $produit)
    {
        return true; // Tous peuvent voir un produit
    }

    public function create(User $user)
    {
        return in_array($user->role, ['admin', 'vendor']);
    }

    public function update(User $user, Produit $produit)
    {
        return $user->role === 'admin' || $user->id === $produit->user_id;
    }

    public function delete(User $user, Produit $produit)
    {
        return $user->role === 'admin' || $user->id === $produit->user_id;
    }
}
