@extends('layouts.dashboard')

@section('content')
<div class="container py-6">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Liste des souscriptions</h2>
        <a href="{{ route('souscriptions.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Ajouter une souscription</a>
    </div>

    <div class="card">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Abonnement</th>
                    <th>boutique</th>
                    <th>Début</th>
                    <th>Fin</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($souscriptions as $index => $souscription)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $souscription->abonnement->type }}</td>
                    <td>{{ $souscription->boutique->name }}</td>
                    <td>{{ $souscription->start_at }}</td>
                    <td>{{ $souscription->end_at }}</td>
                    <td>
                        <a href="{{ route('souscriptions.show', $souscription->id) }}" class="btn btn-sm btn-info">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('souscriptions.edit', $souscription->id) }}" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('souscriptions.destroy', $souscription->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Confirmer la suppression ?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">Aucune souscription trouvée.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
