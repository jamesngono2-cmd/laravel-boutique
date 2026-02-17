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


<!-- Page content -->
<div class="container py-5">
    <h1 class="text-center mb-5">🛍 WELCOME EVERYONE</h1>

    @if($produits->isEmpty())
    <div class="alert alert-info text-center">
        Aucun produit disponible pour le moment.
    </div>
    @else
    <div class="row g-4">
        @foreach($produits as $produit)
        <div class="col-md-4 col-lg-3">
            <div class="card shadow-sm h-100">
                {{-- Image produit --}}
                <img src="{{ $produit->image ? asset('storage/' . $produit->image) : asset('images/placeholder.jpg') }}"
                    class="card-img-top" alt="{{ $produit->nom }}"
                    style="max-width: 100%; height: auto; object-fit: contain;">


                <div class="card-body d-flex flex-column">
                    {{-- Nom --}}
                    <h5 class="card-title">{{ $produit->nom }}</h5>

                    {{-- Prix et remise --}}
                    <p class="card-text mb-1">
                        @if($produit->remise > 0)
                        <span class="text-danger fw-bold">
                            {{ number_format($produit->prix - ($produit->prix * $produit->remise / 100), 2) }} XAF
                        </span>
                        <small class="text-muted text-decoration-line-through">
                            {{ number_format($produit->prix, 2) }} XAF
                        </small>
                        @else
                        <span class="fw-bold">{{ number_format($produit->prix, 2) }} XAF</span>
                        @endif
                    </p>

                    {{-- Catégorie & Boutique --}}
                    <p class="mb-2">
                        <small class="text-muted">
                            {{ $produit->categorie->nom ?? 'Sans catégorie' }} |
                            {{ $produit->boutique->nom ?? 'Boutique inconnue' }}
                        </small>
                    </p>

                    {{-- Bouton --}}
                    <a href="{{ route('vitrine.show', $produit->id) }}"
                        class="btn btn-primary mt-auto">Voir le produit</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>
<form method="POST" action="{{ route('logout') }}" class="d-inline">
    @csrf
    <button type="submit" class="btn btn-outline-secondary btn-sm"
        onclick="event.preventDefault(); this.closest('form').submit();">
        Logout
    </button>
</form>
@endsection
