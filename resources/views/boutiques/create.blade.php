@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Ajouter une boutique</h2>

    @if($errors->any())
    <div class="alert alert-danger">
        <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
    @endif

    <form action="{{ route('boutiques.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Nom</label>
            <input type="text" name="name" class="form-control" required value="{{ old('name') }}">
        </div>

        <div class="mb-3">
            <label>Localisation</label>
            <input type="text" name="localisation" class="form-control" required value="{{ old('localisation') }}">
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" rows="4" class="form-control">{{ old('description') }}</textarea>
        </div>

        <button class="btn btn-success">Valider</button>
        <a href="{{ route('boutiques.index') }}" class="btn btn-secondary ms-2">Annuler</a>
    </form>
</div>
@endsection
