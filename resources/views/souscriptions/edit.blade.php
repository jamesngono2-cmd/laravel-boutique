@extends('layouts.dashboard')

@section('content')
<div class="container py-6">
    <h2 class="fw-bold mb-4">Modifier la souscription</h2>
    <div class="col-md-8">
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <form action="{{ route('souscriptions.update', $souscription->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="abonnement_id" class="form-label">Abonnement</label>
                        <select name="abonnement_id" class="form-select" required>
                            @foreach ($abonnements as $abonnement)
                            <option value="{{ $abonnement->id }}"
                                {{ $abonnement->id == $souscription->abonnement_id ? 'selected' : '' }}>
                                {{ $abonnement->type }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="boutique_id" class="form-label">boutique</label>
                        <select name="boutique_id" class="form-select" required>
                            @foreach ($boutiques as $boutique)
                            <option value="{{ $boutique->id }}"
                                {{ $boutique->id == $souscription->boutique_id ? 'selected' : '' }}>
                                {{ $boutique->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="start_at" class="form-label">Date de début</label>
                        <input type="date" name="start_at" class="form-control" value="{{ $souscription->start_at }}"
                            required>
                    </div>

                    <div class="mb-3">
                        <label for="end_at" class="form-label">Date de fin</label>
                        <input type="date" name="end_at" class="form-control" value="{{ $souscription->end_at }}"
                            required>
                    </div>

                    <button type="submit" class="btn btn-primary">Mettre à jour</button>
                    <a href="{{ route('souscriptions.index') }}" class="btn btn-secondary">Annuler</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
