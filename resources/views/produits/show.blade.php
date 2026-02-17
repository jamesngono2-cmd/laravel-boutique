@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Détails du produit</h2>

    <div class="card">
        <div class="card-body">
            <h3 class="card-title">{{ $produit->nom }}</h3>
            <p><strong>Prix :</strong> {{ number_format($produit->prix, 2, ',', ' ') }} F CFA</p>
            <p><strong>Remise :</strong> {{ number_format($produit->remise ?? 0, 2, ',', ' ') }} %</p>
            <p><strong>Quantité :</strong> {{ $produit->quantite }}</p>
            <p><strong>Description :</strong><br> {!! nl2br(e($produit->description)) !!}</p>
            <p><strong>Catégorie :</strong> {{ $produit->categorie->nom ?? 'Non défini' }}</p>
            <p><strong>Boutique :</strong> {{ $produit->boutique->nom ?? 'Non définie' }}</p>

            <a href="{{ route('produits.index') }}" class="btn btn-secondary mt-3">Retour à la liste</a>
            @can('update', $produit)
            <a href="{{ route('produits.edit', $produit) }}" class="btn btn-warning mt-3">Modifier</a>
            @endcan
        </div>
    </div>
</div>
@endsection
