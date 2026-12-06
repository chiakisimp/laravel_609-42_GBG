
<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Шахматные партии')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="/game">Chess Database</a>

        <div class="d-flex align-items-center gap-3">
            @guest
                <a href="{{ route('login') }}" class="btn btn-outline-light">
                    Войти
                </a>

                <a href="{{ route('register') }}" class="btn btn-primary">
                    Регистрация
                </a>
            @endguest

            @auth
                <a
                    href="{{ route('profile') }}"
                    class="nav-link text-white"
                >
                    {{ auth()->user()->name }}
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-danger btn-sm" type="submit">
                        Выйти
                    </button>
                </form>
            @endauth
        </div>
    </div>
</nav>

<main class="container py-4">

    {{-- Сообщение об успешном действии --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Сообщение об ошибке --}}
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @yield('content')

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
