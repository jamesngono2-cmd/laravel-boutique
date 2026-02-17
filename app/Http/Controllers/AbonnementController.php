<?php

namespace App\Http\Controllers;

use App\Models\Abonnement;
use Illuminate\Http\Request;

class AbonnementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $abonnements = Abonnement::all();
        return view('dashboard.abonnements.index', compact('abonnements'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.abonnements.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|string',
            'description' => 'nullable|string',
            'duration' => 'required|integer',
            'price' => 'required|numeric',
        ]);

        Abonnement::create($request->all());
        return redirect()->route('abonnements.index')->with('success', 'Ajout réussi');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $abonnement = Abonnement::findOrFail($id);
        return view('dashboard.abonnements.show', compact('abonnement'));
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Abonnement $abonnement)
    {
        return view('dashboard.abonnements.edit', compact('abonnement'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Abonnement $abonnement)
    {
        $request->validate([
            'type' => 'required|string',
            'description' => 'nullable|string',
            'duration' => 'required|integer',
            'price' => 'required|numeric',
        ]);

        $abonnement->update($request->all());
        return redirect()->route('abonnements.index')->with('success', 'Mise à jour réussie');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Abonnement $abonnement)
    {
        $abonnement->delete();
        return redirect()->route('abonnements.index')->with('success', 'Supprimé avec succès');
    }
}
