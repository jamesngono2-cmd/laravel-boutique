<?php

namespace App\Http\Controllers;

use App\Models\Boutique;
use App\Models\Categorie;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProduitController extends Controller
{
    // Liste des produits
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            $produits = Produit::all();
        } elseif ($user->role === 'vendor') {
            $produits = Produit::where('user_id', $user->id)->get();
        } else {
            $produits = Produit::all();
        }

        return view('produits.index', compact('produits'));
    }

    // Formulaire création générale
    public function create()
    {
        $categories = Categorie::all();
        $boutiques = Boutique::all();

        return view('produits.create', compact('categories', 'boutiques'));
    }

    // Création depuis une boutique spécifique
    public function createFromBoutique($boutique_id)
    {
        $boutique = Boutique::findOrFail($boutique_id);
        $categories = Categorie::all();

        return view('produits.create', compact('boutique', 'categories'));
    }

    // Enregistrement produit général
    public function store(Request $request)
    {
        return $this->saveProduit($request);
    }

    // Enregistrement produit depuis boutique
    public function storeFromBoutique(Request $request, $boutique_id)
    {
        $request->merge(['boutique_id' => $boutique_id]);
        return $this->saveProduit($request);
    }

    // Méthode centrale pour créer ou mettre à jour un produit
    private function saveProduit(Request $request, Produit $produit = null)
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prix' => 'required|numeric|min:0',
            'quantite' => 'required|integer|min:0',
            'remise' => 'nullable|numeric|min:0|max:100',
            'description' => 'nullable|string',
            'categorie_id' => 'required|exists:categories,id',
            'boutique_id' => 'required|exists:boutiques,id',
            'image' => 'nullable|image|max:2048', // <= 2 Mo
        ]);

        $validated['user_id'] = Auth::id();

        // Gestion de l'image
        if ($request->hasFile('image')) {
            // Supprimer l’ancienne image si édition
            if ($produit && $produit->image && \Storage::disk('public')->exists($produit->image)) {
                \Storage::disk('public')->delete($produit->image);
            }
            $validated['image'] = $request->file('image')->store('produits', 'public');
        }

        if ($produit) {
            $produit->update($validated);
            $message = 'Produit modifié avec succès.';
        } else {
            Produit::create($validated);
            $message = 'Produit ajouté avec succès.';
        }

        return redirect()->route('produits.index')->with('success', $message);
    }

    // Affichage d’un produit
    public function show(Produit $produit)
    {
        return view('produits.show', compact('produit'));
    }

    // Formulaire édition
    public function edit(Produit $produit)
    {
        $this->authorizeAccess($produit);

        $categories = Categorie::all();
        $boutique = $produit->boutique;

        return view('produits.edit', compact('produit', 'categories', 'boutique'));
    }

    // Mise à jour
    public function update(Request $request, Produit $produit)
    {
        $this->authorizeAccess($produit);
        return $this->saveProduit($request, $produit);
    }

    // Suppression
    public function destroy(Produit $produit)
    {
        $this->authorizeAccess($produit);

        if ($produit->image && \Storage::disk('public')->exists($produit->image)) {
            \Storage::disk('public')->delete($produit->image);
        }

        $produit->delete();

        return redirect()->route('produits.index')->with('success', 'Produit supprimé avec succès.');
    }

    // Vérification d’accès
    private function authorizeAccess(Produit $produit)
    {
        if (Auth::user()->role !== 'admin' && Auth::id() !== $produit->user_id) {
            abort(403, 'Accès non autorisé.');
        }
    }
}
