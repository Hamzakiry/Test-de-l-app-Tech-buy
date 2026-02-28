@extends(title)
@extends(content)




<form action="{{ route('produit.index', $produit->id) }}" method="POST">  
@csrf
    <table>
        <thead>

        <th>id</th>
        <th>nom</th>
        <th>prix</th>
        <th>action</th>
        <th></th>
        </thead>
        <tbody>
            @foreach ($produit as $p)
                   <tr>{{$produit->id}}</tr>
                   <tr>{{$produit->nom}}</tr>
                   <tr>{{$produit->prix}}</tr>
                   <tr>{{$produit->action}}</tr>
                     <td class="text-center">
                    <a href="{{ route('produit.edit', $produit->id) }}">
                        Modifier
                    </a>

                    <form action="{{ route('produit.destroy', $produit->id) }}"
                          method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                onclick="return confirm('Confirmer la suppression ?')">
                            Supprimer
                        </button>
                    </form>
                </td>
            </tr>



            @endforeach
         
        </tbody>

       

    </table>

    
</form>
