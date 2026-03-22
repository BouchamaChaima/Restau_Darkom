<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>@yield('title', 'Dashboard')</title>
        <link rel="stylesheet" href="css/header.css" type="text/css">
        <link rel="stylesheet" href="css/footer.css" type="text/css">
        <link rel="stylesheet" href="css/dashboard.css" type="text/css">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles

        <style>
            body {
                width: 100%;
                height: fit-content;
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

        <div class="container my-5">
            <div class="row">
                <div class="col-md-4">
                    <h2>Welcome <br>{{$user->name}} </h2>
                </div>
                <div class="col-md-8">
                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <div class="card">
                                <div class="card-header">{{ __('Profile') }}</div>

                                <div class="card-body">
                                    @if (session('success'))
                                        <div class="alert alert-success" role="alert">
                                            {{ session('success') }}
                                        </div>
                                    @endif

                                    <form method="POST" action="{{ route('profile.update') }}">
                                        @csrf
                                        @method('PUT')

                                        <div class="form-group">
                                            <label for="name">{{ __('Name') }}</label>
                                            <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $user->name) }}" required autofocus>
                                            @error('name')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="email">{{ __('Email') }}</label>
                                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email', $user->email) }}" required>
                                            @error('email')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="password">{{ __('Password') }}</label>
                                            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password">
                                            @error('password')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <label for="password-confirm">{{ __('Confirm Password') }}</label>
                                            <input id="password-confirm" type="password" class="form-control" name="password_confirmation">
                                        </div>

                                        <div class="form-group mb-0">
                                            <button type="submit" class="btn btn-primary">{{ __('Update Profile') }}</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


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
