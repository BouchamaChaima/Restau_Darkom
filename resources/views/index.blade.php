<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>@yield('title', 'Restau Darkom')</title>
        <link rel="stylesheet" href="../css/header.css" type="text/css">
        <link rel="stylesheet" href="../css/footer.css" type="text/css">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles

        <style>
            body {
                width: 100%;
                height: 200vh;
                overflow-x: hidden;
                background-color: #fff;
            }

            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }
        </style>

    </head>
    <body>

        @yield('content')

        @livewireScripts
        </body>
</html>
