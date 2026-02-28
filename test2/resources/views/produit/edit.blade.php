@extends(title)
@extends(content)


<form action="{{ route('produit.update', $produit->id) }}" method="POST">
    
@csrf
    @method('PUT')

    <div>
        <label>Nom</label>
        <input type="text" name="nom" value="{{ old('nom', $produit->nom) }}" required>
    </div>

    <div>
        <label>category</label>
        <input type="text" name="category" value="{{ old('category', $produit->category) }}" required>
    </div>

 
    <div>
        <a href="{{ route('produits.index') }}">
            Retour
        </a>
        <button type="submit">
            Mettre à jour
        </button>
    </div>
</form>
