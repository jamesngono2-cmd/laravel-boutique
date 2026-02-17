@extends('layouts.dashboard')

@section('content')
<div class="container py-6">
    <h2 class="fw-bold mb-4">Détails de l'abonnement</h2>

    <div class="card">
        <div class="card-body">
            <p class="card-text"> <strong>Type :</strong> {{ $abonnement->type }}</p>
            <p class="card-text"><strong>Description :</strong> {{ $abonnement->description }}</p>
            <p class="card-text"><strong>Durée :</strong> {{ $abonnement->duration }} jours</p>
            <p class="card-text"><strong>Prix :</strong> {{ number_format($abonnement->price, 0, ',', ' ') }} FCFA</p>
        </div>
    </div>

    <div class="mt-4">
        <a href="{{ route('abonnements.edit', $abonnement->id) }}" class="btn btn-warning">Modifier</a>
        <a href="{{ route('abonnements.index') }}" class="btn btn-secondary">Retour</a>
    </div>
</div>
@endsection
