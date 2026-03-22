<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>@yield('title', 'Restau Darkom')</title>
        <link rel="stylesheet" href="css/header.css" type="text/css">
        <link rel="stylesheet" href="css/hero.css" type="text/css">
        <link rel="stylesheet" href="css/about.css" type="text/css">
        <link rel="stylesheet" href="css/menu.css" type="text/css">
        <link rel="stylesheet" href="css/features.css" type="text/css">
        <link rel="stylesheet" href="css/break.css" type="text/css">
        <link rel="stylesheet" href="css/contact.css" type="text/css">
        <link rel="stylesheet" href="css/footer.css" type="text/css">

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

            .scroll-to-top-button {
                position: fixed;
                right: 30px;
                bottom: 20px;
                width: 40px;
                height: 40px;
                background-color: #dc0e0e;
                color: #fff;
                border-radius: 50%;
                text-align: center;
                line-height: 40px;
                cursor: pointer;
                opacity: 0.7;
                transition: opacity 0.3s;
                z-index: 9999999;
                justify-content: center;
                align-items: center;
                display: none;
            }

            .scroll-to-top-button:hover {
                opacity: 1;
            }

            @media (max-width: 665px) {
                .scroll-to-top-button {
                    right: 10px;
                    bottom: 10px;
                }
            }
        </style>

    </head>
    <body>
        <button id="scrollToTopButton" class="scroll-to-top-button" title="Scroll to Top">
            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" class="bi bi-arrow-up-short" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M8 12a.5.5 0 0 0 .5-.5V5.707l2.146 2.147a.5.5 0 0 0 .708-.708l-3-3a.5.5 0 0 0-.708 0l-3 3a.5.5 0 1 0 .708.708L7.5 5.707V11.5a.5.5 0 0 0 .5.5z"/>
            </svg>
        </button>

        @include('components.header')

        @yield('content')

        @include('components.contact')

        @include('components.footer')
        @livewireScripts
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var scrollToTopButton = document.getElementById('scrollToTopButton');

                // Show the scroll-to-top button when scrolling down
                window.addEventListener('scroll', function() {
                    if (window.pageYOffset > 100) {
                        scrollToTopButton.style.display = 'flex';
                    } else {
                        scrollToTopButton.style.display = 'none';
                    }
                });

                // Scroll to top smoothly when the button is clicked
                scrollToTopButton.addEventListener('click', function() {
                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });
                });
            });
        </script>
    </body>
</html>
