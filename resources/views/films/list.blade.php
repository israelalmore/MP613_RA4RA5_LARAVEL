@extends('films.master')

@section('content')
    <h1>{{ $subtitle }}</h1>

    @if (empty($films))
        <h3> Hay {{ $count }} peliculas en la cartelera!</h3>
    @else
        <div align="center">
            <table border="1">
                <tr>
                    @foreach ($films as $film)
                        @foreach (array_keys($film) as $key)
                            <th>{{ $key }}</th>
                        @endforeach
                    @break
                @endforeach
            </tr>

            @foreach ($films as $film)
                <tr>
                    <td>{{ $film['name'] }}</td>
                    <td>{{ $film['year'] }}</td>
                    <td>{{ $film['genre'] }}</td>
                    <td><img src={{ $film['img_url'] }} referrerpolicy="no-referrer"
                            style="width: 100px; heigth: 120px;" /></td>
                    <td>{{ $film['country'] }}</td>
                    <td>{{ $film['duration'] }}</td>

                </tr>
            @endforeach
        </table>
    </div>
@endif
@endsection
