
@extends(title)
@extends(content)

<form action="{{ route('produit.store') }}" method="POST">
    @csrf

    <div>
        <label>Nom</label>
        <input type="text" name="nom" required>
    </div>

     <div>
        <label>prix</label>
        <input type="text" name="nom" required>
    </div>

     <div>
        <label>category</label>
        <input type="text" name="nom" required>
    </div>


    <button type="submit">
        Enregistrer
    </button>
</form>



