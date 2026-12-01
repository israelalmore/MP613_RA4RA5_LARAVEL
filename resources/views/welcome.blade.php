<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movies List</title>

    <!-- Add Bootstrap CSS link -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    @vite('resources/css/app.css')

    <!-- Include any additional stylesheets or scripts here -->
</head>

<body class="container">

    <header>
        <h1> Cabecera de la página </h1>
        <img src={{ asset('img/image.png') }} style="width: 1300px; height: 200px;" alt="Header of the page">
    </header>

    <h1 class="mt-4">Lista de Peliculas</h1>
    <ul>
        <li><a href=/filmout/oldFilms>Pelis antiguas</a></li>
        <li><a href=/filmout/newFilms>Pelis nuevas</a></li>
        <li><a href=/filmout/filmsByYear>Pelis por año</a></li>
        <li><a href=/filmout/filmsByGenre>Pelis por genero</a></li>
        <li><a href=/filmout/sortByYear>Pelis ordenadas de mayor a menor año</a></li>
        <li><a href=/filmout/countFilms>Contador de pelis</a></li>
    </ul>

    <h1 class="mt-4">Añadir Peliculas</h1>

    @if (!empty($error))
        <h3 style="color:red"> {{ $error }}!</h3>
    @endif

    <form method="POST" action="{{ route('createFilm') }}">
        {{ csrf_field() }}

        <label for="filmName">Nombre</label><br>
        <input type="text" id="name" name="name" placeholder="Ice Age"><br>

        <label for="year">Año</label><br>
        <input type="number" id="year" name="year" placeholder="2014"><br>

        <label for="genre">Género</label><br>
        <select name="genre">
            <option value="">Selecciona un género</option>
            <option value="Accion">Acción</option>
            <option value="Comedia">Comedia</option>
            <option value="Drama">Drama</option>
            <option value="Ciencia Ficcion">Ciencia Ficción</option>
        </select>

        <br> <br>

        <label for="country">País</label><br>
        <input type="text" id="contry" name="country" placeholder="España"><br>

        <label for="duration">Duración</label><br>
        <input type="number" id="duration" name="duration" placeholder="120"><br>

        <label for="image">Imagen URL</label><br>
        <input type="text" id="url" name="url"><br>

        <br>
        <input type="submit" value="Enviar">
    </form>

    <footer>
        <h1> Footer de la página </h1>
        <img src={{ asset('img/image.png') }} style="width: 1300px; height: 200px;" alt="Header of the page">
    </footer>
    <!-- Add Bootstrap JS and Popper.js (required for Bootstrap) -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>

    <!-- Include any additional HTML or Blade directives here -->

</body>

</html>
