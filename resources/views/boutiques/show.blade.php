@extends('layouts.app')

@section('title', 'Détails de la boutique')

@section('content')
<div class="container">
    <h2>Détails de la boutique</h2>

    <div class="card">
        <div class="card-body">
            <h4 class="card-title">{{ $boutique->nom }}</h4>
            <p><strong>Adresse :</strong> {{ $boutique->adresse ?? 'Non renseignée' }}</p>
            <p><strong>Description :</strong> {{ $boutique->description ?? 'Aucune description' }}</p>
            <p><strong>Propriétaire :</strong> {{ $boutique->user->name ?? 'Inconnu' }}</p>
            <p><strong>Créée le :</strong> {{ $boutique->created_at->format('d/m/Y') }}</p>
        </div>
    </div>

    <div class="mt-3">
        <a href="{{ route('boutiques.index') }}" class="btn btn-secondary">Retour</a>
        <a href="{{ route('boutiques.edit', $boutique->id) }}" class="btn btn-primary">Modifier</a>
    </div>
    <a href="{{ route('boutiques.produits.create', $boutique->id) }}" class="btn btn-primary mb-3">
        Ajouter un produit
    </a>

    <h3>Produits de la boutique</h3>
    <table class="table">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prix</th>
                <th>Quantité</th>
            </tr>
        </thead>
        <tbody>
            @foreach($boutique->produits as $produit)
            <tr>
                <td>{{ $produit->nom }}</td>
                <td>{{ $produit->prix }}</td>
                <td>{{ $produit->quantite }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection
