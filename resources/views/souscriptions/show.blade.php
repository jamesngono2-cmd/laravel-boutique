@extends('layouts.dashboard')

@section('content')
<div class="container py-6">
    <h2 class="fw-bold mb-4">Détails de la souscription</h2>

    <div class="card">
        <div class="card-body">
            <p><strong>Abonnement :</strong> {{ $souscription->abonnement->type }}</p>
            <p><strong>boutique :</strong> {{ $souscription->boutique->name }}</p>
            <p><strong>Date de début :</strong> {{ $souscription->start_at }}</p>
            <p><strong>Date de fin :</strong> {{ $souscription->end_at }}</p>
        </div>
    </div>

    <div class="mt-4">
        <a href="{{ route('souscriptions.edit', $souscription->id) }}" class="btn btn-warning">Modifier</a>
        <a href="{{ route('souscriptions.index') }}" class="btn btn-secondary">Retour</a>
    </div>
</div>
@endsection
