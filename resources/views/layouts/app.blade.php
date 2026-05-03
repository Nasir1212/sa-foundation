<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    {{-- Font Awesome CSS --}}
    <link href="https://site-assets.fontawesome.com/releases/v7.0.1/css/all.css" rel="stylesheet">
    
    {{-- Vite CSS & JS --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .navbar-light .navbar-nav .nav-link {

    font-size: 1.2rem;
}
    </style>
</head>
<body>

    @include('partials.header')


    @yield('content')

    @include('partials.footer')

</body>
</html>