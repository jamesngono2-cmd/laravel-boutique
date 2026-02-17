@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Ajouter un produit</h2>

    {{-- Affichage des erreurs globales --}}
    @if($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- Formulaire --}}
    <form action="{{ isset($boutique) ? route('boutiques.produits.store', $boutique->id) : route('produits.store') }}" method="POST" enctype= "multipart/form-data">
        @csrf
        @include('produits.form')
    </form>
</div>
@endsection
