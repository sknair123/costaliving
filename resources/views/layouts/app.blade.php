<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="theme-color" content="#0E0E0E">
    <title>@yield('title', 'Costa Living — premium stays in Bangalore')</title>
    <meta name="description" content="@yield('description', 'Serviced apartments, hotel rooms and colive spaces in Bangalore. Stay Beyond Ordinary with Costa Living.')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <x-header />
    @yield('content')
    <x-footer />
</body>
</html>
