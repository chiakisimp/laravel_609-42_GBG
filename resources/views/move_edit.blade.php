<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>609-42</title>

    <style>
        .is-invalid {
            color: red;
        }
    </style>
</head>
<body>

<h2>Редактирование шахматного хода</h2>

<form method="POST" action="/move/update/{{ $move->id }}">
    @csrf

    <label>Шахматная партия:</label>
    <select name="game_id">
        <option value="">Выберите партию</option>

        @foreach($games as $game)
            <option value="{{ $game->id }}"
                {{ old('game_id', $move->game_id) == $game->id ? 'selected' : '' }}>
                {{ $game->white_name }} VS {{ $game->black_name }}
            </option>
        @endforeach
    </select>

    @error('game_id')
    <div class="is-invalid">{{ $message }}</div>
    @enderror

    <br><br>

    <label>Начальная клетка:</label>
    <select name="src_square_id">
        <option value="">Выберите клетку</option>

        @foreach($squares as $square)
            <option value="{{ $square->id }}"
                {{ old('src_square_id', $move->src_square_id) == $square->id ? 'selected' : '' }}>
                {{ trim($square->letter) . $square->digit }}
            </option>
        @endforeach
    </select>

    @error('src_square_id')
    <div class="is-invalid">{{ $message }}</div>
    @enderror

    <br><br>

    <label>Конечная клетка:</label>
    <select name="dst_square_id">
        <option value="">Выберите клетку</option>

        @foreach($squares as $square)
            <option value="{{ $square->id }}"
                {{ old('dst_square_id', $move->dst_square_id) == $square->id ? 'selected' : '' }}>
                {{ trim($square->letter) . $square->digit }}
            </option>
        @endforeach
    </select>

    @error('dst_square_id')
    <div class="is-invalid">{{ $message }}</div>
    @enderror

    <br><br>

    <label>Время с начала партии (секунды):</label>

    <input
        type="number"
        name="time_since_start"
        min="0"
        value="{{ old('time_since_start', $move->time_since_start) }}"
    >

    @error('time_since_start')
    <div class="is-invalid">{{ $message }}</div>
    @enderror

    <br><br>

    <label>Цвет фигур:</label>

    <select name="color">
        <option value="">Выберите цвет</option>

        <option value="1"
            {{ old('color', (string)(int)$move->color) === '1' ? 'selected' : '' }}>
            Белые
        </option>

        <option value="0"
            {{ old('color', (string)(int)$move->color) === '0' ? 'selected' : '' }}>
            Чёрные
        </option>
    </select>

    @error('color')
    <div class="is-invalid">{{ $message }}</div>
    @enderror

    <br><br>

    <input type="submit" value="Сохранить">

</form>

<br>
<a href="/move">Назад к списку ходов</a>

</body>
</html>
