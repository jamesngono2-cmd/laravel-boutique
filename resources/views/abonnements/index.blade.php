@extends('layouts.app')

@section('content')
<div class="container py-6">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Liste des plan d'abonnements</h2>
        <a href="{{ route('abonnements.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Ajouter un plan</a>
    </div>

    <div class="card">
        <table class="table table-hover align-middle">
            <thead class="table-light">

                <tr>
                    <th>#</th>
                    <th>Type</th>
                    <th>Description</th>
                    <th>Durée (jours)</th>
                    <th>Prix (FCFA)</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($abonnements as $index => $abonnement)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $abonnement->type }}</td>
                    <td>{{ $abonnement->description }}</td>
                    <td>{{ $abonnement->duration }}</td>
                    <td>{{ number_format($abonnement->price, 0, ',', ' ') }}</td>
                    <td class="text-nowrap">
                        <!-- Voir -->
                        <a href="{{ route('abonnements.show', $abonnement->id) }}" class="btn btn-sm btn-info"
                            title="Voir">
                            <i class="fas fa-eye"></i>
                        </a>

                        <!-- Modifier -->
                        <a href="{{ route('abonnements.edit', $abonnement->id) }}" class="btn btn-sm btn-warning"
                            title="Modifier">
                            <i class="fas fa-edit"></i>
                        </a>

                        <!-- Supprimer -->
                        <form action="{{ route('abonnements.destroy', $abonnement->id) }}" method="POST"
                            class="d-inline" onsubmit="return confirm('Confirmer la suppression ?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" title="Supprimer">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">Aucun abonnement trouvé.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
