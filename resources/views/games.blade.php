
<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>609-42</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<h2>Список шахматных партий</h2>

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
    </tr>
    </thead>

    <tbody>
    @forelse($games as $game)
        <tr>
            <td>{{ $game->id }}</td>
            <td>{{ $game->white_name }}</td>
            <td>{{ $game->black_name }}</td>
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
