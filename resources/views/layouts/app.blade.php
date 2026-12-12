<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Учебные группы')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('groups.index') }}">Учебные группы</a>

        <div class="d-flex align-items-center gap-3">
            @auth
                <a class="link-light text-decoration-none" href="{{ route('groups.index') }}">Группы</a>
                <a class="link-light text-decoration-none" href="{{ route('profile') }}">Профиль</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">Выйти</button>
                </form>
            @else
                <a class="link-light text-decoration-none" href="{{ route('login') }}">Вход</a>
                <a class="link-light text-decoration-none" href="{{ route('register') }}">Регистрация</a>
            @endauth
        </div>
    </div>
</nav>

<main class="container pb-5">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @yield('content')
</main>
</body>
</html>
