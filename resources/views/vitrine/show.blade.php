@extends('vitrine.templates.root')

@section('title', 'Accueil')
@section('head-custom')
<!-- Vendor styles -->
<link rel="stylesheet" href="/vitrine/vendor/swiper/swiper-bundle.min.css">
<link rel="stylesheet" href="/vitrine/vendor/simplebar/simplebar.min.css">
@endsection

@section('script-custom')
<!-- Vendor scripts -->
<script src="/vitrine/vendor/swiper/swiper-bundle.min.js"></script>
<script src="/vitrine/vendor/simplebar/simplebar.min.js"></script>
@endsection
@section('content')
<div class="container py-5">
    <div class="row">
        {{-- Image --}}
        <img src="{{ $produit->image ? asset('storage/' . $produit->image) : asset('images/placeholder.jpg') }}"
            class="img-fluid" alt="{{ $produit->nom }}"
            style="max-width: 50%; height: 50%; object-fit: contain;">


        {{-- Infos produit --}}
        <div class="col-md-6">
            <h1>{{ $produit->nom }}</h1>
            <p class="text-muted">
                {{ $produit->categorie->nom ?? 'Sans catégorie' }} |
                {{ $produit->boutique->nom ?? 'Boutique inconnue' }}
            </p>

            {{-- Prix --}}
            <h3>
                @if($produit->remise > 0)
                <span class="text-danger fw-bold">
                    {{ number_format($produit->prix - ($produit->prix * $produit->remise / 100), 2) }} €
                </span>
                <small class="text-muted text-decoration-line-through">
                    {{ number_format($produit->prix, 2) }} XAF
                </small>
                @else
                {{ number_format($produit->prix, 2) }} XAF
                @endif
            </h3>

            {{-- Description --}}
            <p class="mt-4">{{ $produit->description }}</p>

            {{-- Stock --}}
            <p>
                <strong>Stock :</strong>
                {{ $produit->quantite > 0 ? $produit->quantite . ' disponibles' : 'Rupture' }}
            </p>

            {{-- Bouton --}}
            <a href="#" class="btn btn-success btn-lg">Ajouter au panier</a>
        </div>
    </div>
</div>
@endsection
