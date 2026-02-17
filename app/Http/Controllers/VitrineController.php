<?php


namespace App\Http\Controllers;

use App\Models\Produit;
use Illuminate\Http\Request;

class VitrineController extends Controller
{
    public function index()
    {
        // On prend uniquement les produits disponibles
        $produits = Produit::with('boutique', 'categorie')
            ->where('quantite', '>', 0)
            ->latest()
            ->get();

        return view('vitrine.index', compact('produits'));
    }

    public function show($id)
    {
        $produit = Produit::with('boutique', 'categorie')->findOrFail($id);
        return view('vitrine.show', compact('produit'));
    }
}
