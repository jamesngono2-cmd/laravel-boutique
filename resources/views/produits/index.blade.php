@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Liste des produits</h2>
    <a href="{{ route('produits.create') }}" class="btn btn-primary mb-3">Ajouter un produit</a>

    @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prix (F CFA)</th>
                <th>Remise (%)</th>
                <th>Quantité</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($produits as $produit)
            <tr>
                <td>{{ $produit->nom }}</td>
                <td>{{ number_format($produit->prix, 2, ',', ' ') }}</td>
                <td>{{ number_format($produit->remise ?? 0, 2, ',', ' ') }}</td>
                <td>
                    @if($produit->quantite > 0)
                    {{ $produit->quantite }}
                    @else
                    <span class="text-danger">Rupture</span>
                    @endif
                </td>
                <td>{{ \Illuminate\Support\Str::limit($produit->description, 50) }}</td>
                <td>
                    <a href="{{ route('produits.edit', $produit) }}" class="btn btn-warning btn-sm">Modifier</a>
                    <form action="{{ route('produits.destroy', $produit) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ce produit ?')" aria-label="Supprimer {{ $produit->nom }}">Supprimer</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
