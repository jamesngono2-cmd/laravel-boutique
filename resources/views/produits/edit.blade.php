@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Modifier le produit</h2>

    {{-- Affichage des erreurs --}}
    @if($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('produits.update', $produit) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @include('produits.form')
        <a href="{{ route('produits.index') }}" class="btn btn-secondary ms-2">Retour à la liste</a>

    </form>
</div>
@endsection
