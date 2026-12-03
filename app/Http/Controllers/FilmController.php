<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class FilmController extends Controller
{
    public $title = "CABECERA DE LA WEB(MASTER)";
    public $title2 = "PIE DE PÁGINA(MASTER)";
    public $error = "La pelicula ya existe";

    /**
     * Read films from storage
     */


    public static function readFilms(): array
    {
        $films = Storage::json('/public/films.json');

        return $films;
    }

    /**
     * List films older than input year
     * if year is not infomed 2000 year will be used as criteria
     */
    public function listFilms($year = null, $genre = null)
    {
        $films_filtered = [];

        $subtitle = 'Listado de todas las pelis';
        $films = FilmController::readFilms();

        //if year and genre are null
        if (is_null($year) && is_null($genre))
            return view('films.list', ["films" => $films, "title" => $this->title, "title2" => $this->title2, "subtitle" => $subtitle]);

        //list based on year or genre informed
        foreach ($films as $film) {
            if ((!is_null($year) && is_null($genre)) && $film['year'] == $year) {
                $title = "Listado de todas las pelis filtrado x año";
                $films_filtered[] = $film;
            } else if ((is_null($year) && !is_null($genre)) && strtolower($film['genre']) == strtolower($genre)) {
                $title = "Listado de todas las pelis filtrado x categoria";
                $films_filtered[] = $film;
            } else if (!is_null($year) && !is_null($genre) && strtolower($film['genre']) == strtolower($genre) && $film['year'] == $year) {
                $title = "Listado de todas las pelis filtrado x categoria y año";
                $films_filtered[] = $film;
            }
        }
        return view('films.list', ["films" => $films, "title" => $this->title, "title2" => $this->title2, "subtitle" => $subtitle]);
    }


    /**
     * List films older than input year
     * if year is not infomed 2000 year will be used as criteria
     */
    public function listOldFilms($year = null)
    {
        $old_films = [];
        if (is_null($year)) {
            $year = 2000;
        }

        $subtitle = "Listado de Pelis Antiguas (Antes de $year)";
        $films = FilmController::readFilms();

        foreach ($films as $film) {
            //foreach ($this->datasource as $film) {
            if ($film['year'] < $year) {
                $old_films[] = $film;
            }
        }

        return view('films.list', ['films' => $old_films, 'title' => $this->title, 'subtitle' => $subtitle, 'title2' => $this->title2]);
    }

    /**
     * List films younger than input year
     * if year is not infomed 2000 year will be used as criteria
     */
    public function listNewFilms($year = null)
    {
        $new_films = [];
        if (is_null($year)) {
            $year = 2000;
        }

        $subtitle = "Listado de Pelis Nuevas (Después de $year)";
        $films = FilmController::readFilms();

        foreach ($films as $film) {
            if ($film['year'] >= $year) {
                $new_films[] = $film;
            }
        }

        return view('films.list', ['films' => $new_films, 'title' => $this->title, 'subtitle' => $subtitle, 'title2' => $this->title2]);
    }

    public function listFilmsByYear($year = null)
    {
        $films_filtered = [];

        $subtitle = 'Listado de todas las pelis';
        $films = FilmController::readFilms();

        //if year is null
        if (is_null($year)) {
            return view('films.list', ['films' => $films, 'title' => $this->title, 'title2' => $this->title2, 'subtitle' => $subtitle]);
        }

        //list based on year
        foreach ($films as $film) {
            if (! is_null($year) && $film['year'] == $year) {
                $subtitle = 'Listado de todas las pelis filtradas por año ' . $year;
                $films_filtered[] = $film;
            }
        }

        return view('films.list', ['films' => $films_filtered, 'title' => $this->title, 'title2' => $this->title2, 'subtitle' => $subtitle]);
    }

    public function listFilmsByGenre($genre = null)
    {
        $films_filtered = [];

        $subtitle = 'Listado de todas las pelis';
        $films = FilmController::readFilms();

        //if genre is null
        if (is_null($genre)) {
            return view('films.list', ['films' => $films, 'title' => $this->title, 'title2' => $this->title2, 'subtitle' => $subtitle]);
        }

        //list based on year or genre informed
        foreach ($films as $film) {
            if (! is_null($genre) && strtolower($film['genre']) == strtolower($genre)) {
                $subtitle = 'Listado de todas las pelis filtradas por categoria ' . $genre;
                $films_filtered[] = $film;
            }
        }

        return view('films.list', ['films' => $films_filtered, 'title' => $this->title, 'title2' => $this->title2, 'subtitle' => $subtitle]);
    }

    public function sortFilmsByYear()
    {
        $subtitle = 'Listado de todas las pelis';
        $films = FilmController::readFilms();

        //list sorted on year
        $sortFilms = uasort($films, function ($a, $b) {
            return $b['year'] <=> $a['year'];
        });

        return view('films.list', ['films' => $films, 'title' => $this->title, 'title2' => $this->title2, 'subtitle' => $subtitle]);
    }

    public function countFilms()
    {
        $subtitle = 'Contador de todas las pelis';
        $films = FilmController::readFilms();
        $count = count($films);

        return view('films.count', ['title' => $this->title, 'title2' => $this->title2, 'subtitle' => $subtitle, 'count' => $count]);
    }

    public function isFilm(string $filmName): bool
    {
        //diria q funciona
        $films = FilmController::readFilms();

        foreach ($films as $film) {
            if (! is_null($filmName) && strtolower($film['name']) == strtolower($filmName)) {
                return true;
            }
        }

        return false;
    }

    public function createFilm(Request $request)
    {
        $subtitle = 'Lista de todas las pelis';

        $filmName = $request->input('name');
        $filmYear = $request->input('year');
        $filmGenre = $request->get('genre');
        $filmCountry = $request->input('country');
        $filmDuration = $request->input('duration');
        $filmUrl = $request->input('url');

        if ($this->isFilm($filmName)) {
            return view('welcome', ['error' => $this->error]);
        }

        $filmJson = [
            'name' => $filmName,
            'year' => $filmYear,
            'genre' => $filmGenre,
            'img_url' => $filmUrl,
            'country' => $filmCountry,
            'duration' => $filmDuration,
        ];

        $films = FilmController::readFilms();

        $films[] = $filmJson;

        Storage::disk('public')->put('films.json', json_encode($films, JSON_PRETTY_PRINT));

        return $this->listFilms();
    }
}
