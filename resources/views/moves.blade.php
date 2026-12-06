<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>609-42</title>
</head>
<body>
<h2>Список шахматных ходов</h2>

<a href="/move/create">Добавить ход</a>

<table border="1">
    <thead>
    <tr>
        <td>ID</td>
        <td>Партия</td>
        <td>Начальная клетка</td>
        <td>Конечная клетка</td>
        <td>Время с начала партии (сек.)</td>
        <td>Цвет ходящего</td>
        <td>Действия</td>
    </tr>
    </thead>

    <tbody>
    @foreach($moves as $move)
        <tr>
            <td>{{ $move->id }}</td>

            <td>
                {{ $move->game->white_name }}
                VS
                {{ $move->game->black_name }}
            </td>

            <td>
                {{ trim($move->source->letter) . $move->source->digit }}
            </td>

            <td>
                {{ trim($move->dest->letter) . $move->dest->digit }}
            </td>

            <td>{{ $move->time_since_start }}</td>

            <td>
                {{ $move->color ? 'Белые' : 'Чёрные' }}
            </td>

            <td>
                <a href="/move/edit/{{ $move->id }}">
                    Редактировать
                </a>

                <form method="POST"
                      action="/move/delete/{{ $move->id }}"
                      style="display:inline">
                    @csrf
                    <button type="submit"
                            onclick="return confirm('Удалить ход?')">
                        Удалить
                    </button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
</body>
</html>
