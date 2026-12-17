@extends('films.master')

@extends('films.master')

@section('title', 'Movies List')
@section('title2', 'Footer de la página')
@section('content')

    <h1 class="mt-4">Lista de Peliculas</h1>

    <ul>
        <li><a href="/filmout/oldFilms">Pelis antiguas</a></li>
        <li><a href="/filmout/newFilms">Pelis nuevas</a></li>
        <li><a href="/filmout/filmsByYear">Pelis por año</a></li>
        <li><a href="/filmout/filmsByGenre">Pelis por genero</a></li>
        <li><a href="/filmout/sortByYear">Pelis ordenadas de mayor a menor año</a></li>
        <li><a href="/filmout/countFilms">Contador de pelis</a></li>
    </ul>

    <h1 class="mt-4">Añadir Peliculas</h1>

    @if (!empty($error))
        <h3 style="color:red">{{ $error }}!</h3>
    @endif

    <form method="POST" action="{{ route('film') }}">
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
        <br>

        <label for="country">País</label><br>
        <input type="text" id="contry" name="country" placeholder="España"><br>

        <label for="duration">Duración</label><br>
        <input type="number" id="duration" name="duration" placeholder="120"><br>

        <label for="image">Imagen URL</label><br>
        <input type="text" id="url" name="url"><br>

        <br>
        <input type="submit" value="Enviar">
    </form>

@endsection
