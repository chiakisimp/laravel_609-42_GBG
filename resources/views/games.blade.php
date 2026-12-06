
<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>609-42</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
@guest
    <a href="{{ route('login') }}" class="btn btn-primary">
        Войти
    </a>
@endguest

@auth
    <span>Вы вошли как: {{ auth()->user()->name }}</span>

    <form method="POST" action="/logout" style="display: inline;">
        @csrf
        <button type="submit" class="btn btn-danger">
            Выйти
        </button>
    </form>
@endauth

<h2>Список шахматных партий</h2>

@auth
    @if (auth()->user()->is_admin)
        <a href="/game/create">Добавить партию</a>
    @endif
@endauth

@if (session('success'))
    <p>{{ session('success') }}</p>
@endif

<form method="GET" action="{{ url('/game') }}">
    <label for="per_page">Количество партий на странице:</label>

    <select name="per_page" id="per_page">
        @foreach($allowedPerPage as $option)
            <option value="{{ $option }}"
                {{ (int) $perPage === $option ? 'selected' : '' }}>
                {{ $option }}
            </option>
        @endforeach
    </select>

    <button type="submit">Применить</button>
</form>

<table border="1">
    <thead>
    <tr>
        <th>ID</th>
        <th>Белые</th>
        <th>Чёрные</th>
        <th>Действия</th>
    </tr>
    </thead>

    <tbody>
    @forelse($games as $game)
        <tr>
            <td>{{ $game->id }}</td>
            <td>{{ $game->white_name }}</td>
            <td>{{ $game->black_name }}</td>
            <td>
                <a href="/game/{{ $game->id }}">Просмотр</a>

                @auth
                    @if (auth()->user()->is_admin)
                        <a href="/game/edit/{{ $game->id }}">Редактировать</a>

                        <form method="POST"
                              action="/game/delete/{{ $game->id }}"
                              style="display:inline;">
                            @csrf
                            <button type="submit"
                                    onclick="return confirm('Удалить эту партию?')">
                                Удалить
                            </button>
                        </form>
                    @endif
                @endauth
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="3">Партий пока нет.</td>
        </tr>
    @endforelse
    </tbody>
</table>

<div class="mt-3">
    {{ $games->onEachSide(1)->links('pagination::bootstrap-5') }}
</div>
</body>
</html>
