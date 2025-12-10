<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
<div class="container py-3">
    <div class="row">
        <div class="col-md-12">
            <h1>Laravel Media Manage</h1>
        </div>
    </div>
    <div class="row mt-4">
        @foreach($posts as $post)
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">{{ $post->title }}</h5>
                        @include('layouts.display-media', ['page' => $post])
                        <p class="card-text">
                            {!! $post->description !!}
                        </p>
                       
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
</body>
</html>