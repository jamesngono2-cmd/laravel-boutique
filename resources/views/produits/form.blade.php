@csrf

<div class="mb-3">
    <label for="nom">Nom</label>
    <input type="text" id="nom" name="nom" class="form-control"
        value="{{ old('nom', $produit->nom ?? '') }}" required>
    @error('nom')
    <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="prix">Prix</label>
    <input type="number" id="prix" step="0.01" min="0" name="prix" class="form-control"
        value="{{ old('prix', $produit->prix ?? '') }}" required>
    @error('prix')
    <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="quantite">Quantité</label>
    <input type="number" id="quantite" min="0" name="quantite" class="form-control"
        value="{{ old('quantite', $produit->quantite ?? '') }}" required>
    @error('quantite')
    <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="remise">Remise (%)</label>
    <input type="number" id="remise" step="0.01" min="0" max="100" name="remise" class="form-control"
        value="{{ old('remise', $produit->remise ?? '') }}">
    @error('remise')
    <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="description">Description</label>
    <textarea id="description" name="description" class="form-control" rows="4">{{ old('description', $produit->description ?? '') }}</textarea>
    @error('description')
    <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

{{-- Catégorie --}}
<div class="mb-3">
    <label for="categorie_id">Catégorie</label>
    <select id="categorie_id" name="categorie_id" class="form-control" required>
        <option value="">-- Sélectionner une catégorie --</option>
        @foreach($categories as $categorie)
        <option value="{{ $categorie->id }}" {{ old('categorie_id', $produit->categorie_id ?? '') == $categorie->id ? 'selected' : '' }}>
            {{ $categorie->nom }}
        </option>
        @endforeach
    </select>
    @error('categorie_id')
    <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

{{-- Boutique --}}
@if(isset($boutique))
<input type="hidden" name="boutique_id" value="{{ $boutique->id }}">
<p>Produit ajouté à la boutique : <strong>{{ $boutique->nom }}</strong></p>
@else
<div class="mb-3">
    <label for="boutique_id">Boutique</label>
    <select id="boutique_id" name="boutique_id" class="form-control" required>
        <option value="">-- Sélectionner une boutique --</option>
        @foreach($boutiques as $b)
        <option value="{{ $b->id }}" {{ old('boutique_id', $produit->boutique_id ?? '') == $b->id ? 'selected' : '' }}>
            {{ $b->nom }}
        </option>
        @endforeach
    </select>
    @error('boutique_id')
    <div class="text-danger">{{ $message }}</div>
    @enderror
</div>
@endif

{{-- Image --}}
<div class="mb-3">
    <label for="image">Image du produit</label>
    <input type="file" id="image" name="image" class="form-control" accept="image/*">
    @error('image')
    <div class="text-danger">{{ $message }}</div>
    @enderror

    @if(isset($produit) && $produit->image)
    <p class="mt-2">Image actuelle :</p>
    <img src="{{ asset('storage/' . $produit->image) }}" alt="Image du produit" class="img-thumbnail" style="max-width: 200px;">
    @endif
</div>

<div class="mt-3">
    <button type="submit" class="btn btn-success">Valider</button>
    <a href="{{ route('produits.index') }}" class="btn btn-secondary ms-2">Annuler</a>
</div>
