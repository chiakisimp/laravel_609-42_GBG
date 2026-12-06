<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>609-42</title>
</head>
<body>
<h2>Редактировать партию №{{ $game->id }}</h2>

@if ($errors->any())
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form method="POST" action="/game/update/{{ $game->id }}">
    @csrf

    <label>Игрок за белых:</label>
    <input type="text" name="white_name"
           value="{{ old('white_name', $game->white_name) }}" required>
    <br><br>

    <label>Игрок за чёрных:</label>
    <input type="text" name="black_name"
           value="{{ old('black_name', $game->black_name) }}" required>
    <br><br>

    <label>Дата и время начала:</label>
    <input type="datetime-local" name="start"
           value="{{ old('start', $game->start->format('Y-m-d\TH:i')) }}"
           required>
    <br><br>

    <label>Победитель:</label>
    <input type="text" name="winner"
           value="{{ old('winner', $game->winner) }}" required>
    <br><br>

    <button type="submit">Сохранить изменения</button>
</form>

<a href="/game">Назад к списку партий</a>
</body>
</html>
