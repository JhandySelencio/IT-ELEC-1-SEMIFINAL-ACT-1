<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profiles - @yield('title')</title>
    @vite('resources/css/style.css')
</head>
<body>
    <div class="displayCon">
        <header>
            <h1>Advanced Blade Templating & Components Activity</h1>
        </header>
        <div id="overHeadCon2">
            <div class="sidebar">
                @section('sidebar')
                    <h3>Navigation</h3>
                    <ul>
                        <li><a href="{{ route('users.index') }}">User List</a></li>
                    </ul>
                @show
            </div>
            <main class="main-content">
                @yield('content')
            </main>
        </div>
    </div>
    @stack('scripts')
</body>
</html>