<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="view-transition" content="same-origin">
    <title>@yield('title', 'Recipe Tracker')</title>
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet">
</head>

<body>
    <div class="sidebar">
        @auth
            <img src="{{ asset('images/profile.png') }}" alt="Profile Picture">
            @role('admin')
                <div class="admin-badge">ADMINISTRATOR</div>
            @endrole
            <label>{{ auth()->user()->name }}</label>
            <a href="{{ route('user.basket') }}">
                <button>Ingredient Basket</button>
            </a>
            <a href="{{ route('user.myrecipes') }}">
                <button>My Recipes</button>
            </a>
            <a href="{{ route('user.favourites') }}">
                <button>Favourites</button>
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-button">Log Out</button>
            </form>
        @else
            <a href="{{ route('login') }}">
                <button>Log In</button>
            </a>
        @endauth
    </div>
    <div class="content">
        @yield('content')
    </div>
    @yield('scripts')
</body>
</html>