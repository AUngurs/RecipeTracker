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
            <img src="{{ asset('images/profile.png') }}" alt="Profile Picture" class="profile-image">
            @role('admin')
                <div class="admin-badge">{{ __('messages.administrator') }}</div>
            @endrole
            <label>{{ auth()->user()->name }}</label>
            <a href="{{ route('user.basket') }}">
                <button>{{ __('messages.ingredient-basket') }}</button>
            </a>
            <a href="{{ route('user.myrecipes') }}">
                <button>{{ __('messages.my-recipes') }}</button>
            </a>
            <a href="{{ route('user.favourites') }}">
                <button>{{ __('messages.favourites') }}</button>
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-button">{{ __('messages.logout') }}</button>
            </form>
        @else
            <a href="{{ route('login') }}">
                <button>{{ __('messages.login') }}</button>
            </a>
        @endauth
        <form id="language-form" action="{{ route('language') }}" method="POST">
            @csrf
            <div class="flag-container">
                <div class="flag-option" data-value="en">
                    <img src="{{ asset('images/english.png') }}" alt="English" class="flag-image">
                </div>
                <div class="flag-option" data-value="lv">
                    <img src="{{ asset('images/latvian.png') }}" alt="Latvian" class="flag-image">
                </div>
            </div>
            <select name="locale" id="locale-select" style="display: none;">
                <option value="en" {{ session('locale') == 'en' ? 'selected' : '' }}>English</option>
                <option value="lv" {{ session('locale') == 'lv' ? 'selected' : '' }}>Latvian</option>
            </select>
        </form>
    </div>
    <div class="content">
        @yield('content')
    </div>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const flagOptions = document.querySelectorAll('.flag-option');
        const selectElement = document.getElementById('locale-select');
        const currentLocale = selectElement.value;

        function updateFlagDisplay(selectedLocale) {
            flagOptions.forEach(option => {
                if (option.dataset.value === selectedLocale) {
                    option.classList.add('selected');
                } else {
                    option.classList.remove('selected');
                }
            });
        }

        updateFlagDisplay(currentLocale);

        flagOptions.forEach(option => {
            option.addEventListener('click', function () {
                const selectedLocale = this.dataset.value;
                selectElement.value = selectedLocale;
                updateFlagDisplay(selectedLocale);
                document.getElementById('language-form').submit();
            });
        });
    });
    </script>
    @yield('scripts')
</body>
</html>