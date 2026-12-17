<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    @vite('resources/css/app.css')
</head>

<body>

    <header>
        <h1>@yield('title', 'Movies')</h1>
        <img src={{ asset('img/image.png') }} style="width: 1300px; height: 200px;" alt="Header of the page">
    </header>

    @yield('content')

    <footer>
        <h1>@yield('title2', 'Footer')</h1>
        <img src={{ asset('img/image.png') }} style="width: 1300px; height: 200px; " alt="Footer of the page">
    </footer>

</body>

</html>
