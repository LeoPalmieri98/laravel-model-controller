<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        @vite(['resources/sass/app.scss', 'resources/js/app.js'])
        <title>Movies-DB</title>

<h1 class="text-black text-white bg-primary">Movies</h1>

<div class="card-body d-flex flex-column">

@foreach ($movies as $movie)
    
        <h5 class="card-title fw-bold text-uppercase">{{ $movie->title }}</h5>
        

        <h6 class="card-subtitle mb-3 text-muted">{{ $movie->director }}</h6>
        <h6 class="card-subtitle mb-3 text-muted">{{ $movie->genre }}</h6>

        <p class="card-text mb-4">
            <strong>Data:</strong> {{ $movie->release_year }}
        </p>
    
    </div>
@endforeach