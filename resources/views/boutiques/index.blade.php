@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Liste des boutiques</h2>

    {{-- Message de succès --}}
    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    {{-- Bouton Ajouter --}}
    <div class="mb-3">
        <a href="{{ route('boutiques.create') }}" class="btn btn-primary">
            Ajouter une boutique
        </a>
    </div>

    {{-- Tableau des boutiques --}}
    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Nom</th>
                    <th>Localisation</th>
                    <th>Description</th>
                    <th>Date de création</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($boutiques as $boutique)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $boutique->name }}</td>
                    <td>{{ $boutique->localisation }}</td>
                    <td>{{ Str::limit($boutique->description, 50) }}</td>
                    <td>{{ $boutique->created_at->format('d/m/Y') }}</td>
                    <td class="text-center">
                        <a href="{{ route('boutiques.show', $boutique->id) }}" class="btn btn-info btn-sm">Voir</a>
                        <a href="{{ route('boutiques.edit', $boutique->id) }}" class="btn btn-warning btn-sm">Modifier</a>

                        <form action="{{ route('boutiques.destroy', $boutique->id) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette boutique ?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Supprimer</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">Aucune boutique trouvée.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}

</div>
@endsection
