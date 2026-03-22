<header class="header">
    <nav class="nav">
        <x-application-logo />
        <ul class="navitems">
            <li><a href="{{url('/')}}" class=" active">Home</a></li>
            <li><a href="#about" class="">About</a></li>
            <li><a href="#menu" class="">Menu</a></li>
            <li><a href="#contact" class="">Contact us</a></li>
        </ul>
        <label id="checker" for="check">
            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor" class="bi bi-list" viewBox="0 0 16 16">
                <path fill-rule="evenodd" d="M2.5 12a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5z"/>
            </svg>
        </label>
        @auth
                @if(auth()->user()->type === 'admin')
                    <!-- When The admin authenticated -->
                    <ul>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="adminDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            {{auth()->user()->name}}
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="adminDropdown">
                            <li><a class="dropdown-item" href="{{route('dashboard')}}">Dashboard</a></li>
                            <li><a class="dropdown-item" href="{{route('profile.index')}}">Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form class="dropdown-item" method="POST" action="{{ route('logoutI') }}">
                                    @csrf
                                    <button type="submit">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
                @endif
            @endauth
    </nav>
    <input type="checkbox" name="check" id="check">
    <ul class="check">
        <li><a href="{{url('/')}}" class="">Home</a></li>
        <li><a href="#about" class="">About</a></li>
        <li><a href="#res_menu" class="">Menu</a></li>
        <li><a href="#contact" class="">Contact us</a></li>
        @auth
        @if(auth()->user()->type === 'admin')
            <!-- When the admin is authenticated -->
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="adminDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    {{auth()->user()->name}}
                </a>
                <ul class="dropdown-menu" aria-labelledby="adminDropdown">
                    <li><a class="dropdown-item" href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li><a class="dropdown-item" href="{{ route('profile.index') }}">Profile</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form class="dropdown-item" method="POST" action="{{ route('logoutI') }}">
                            @csrf
                            <button type="submit">Logout</button>
                        </form>
                    </li>
                </ul>
            </li>
        @endif
        @endauth
    </ul>
</header>
