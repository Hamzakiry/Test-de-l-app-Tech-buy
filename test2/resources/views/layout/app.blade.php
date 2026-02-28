<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title >produit</title>
    @yield(title)
</head>
<body>
    <div class="">
         <h2>liste de produit</h2>

    </div>
<div class="container">
    <div class="card">
        <a href=" {{ route("produit.index") }}"></a>

    </div>
@yield(content)
</div>


</body>
</html>