<?php

namespace App\Http\Controllers;

use App\Models\Boutique;
use Illuminate\Http\Request;

class BoutiqueController extends Controller
{
    public function index()
    {
        $boutiques = Boutique::all();
        return view('boutiques.index', compact('boutiques'));
    }

    public function create()
    {
        return view('boutiques.create');
    }

    public function show($id)
    {
        // Récupère la boutique ou renvoie une 404 si elle n'existe pas
        $boutique = \App\Models\Boutique::findOrFail($id);

        // Affiche la vue avec les données
        return view('boutiques.show', compact('boutique'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'localisation' => 'required|string|max:255',
        ]);

        Boutique::create($request->only('name', 'description', 'localisation'));

        return redirect()->route('boutiques.index')->with('success', 'Boutique ajoutée avec succès.');
    }

    public function edit(Boutique $boutique)
    {
        return view('boutiques.edit', compact('boutique'));
    }

    public function update(Request $request, Boutique $boutique)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'localisation' => 'required|string|max:255',
        ]);

        $boutique->update($request->only('name', 'description', 'localisation'));

        return redirect()->route('boutiques.index')->with('success', 'Boutique modifiée avec succès.');
    }

    public function destroy(Boutique $boutique)
    {
        $boutique->delete();

        return redirect()->route('boutiques.index')->with('success', 'Boutique supprimée avec succès.');
    }
}
