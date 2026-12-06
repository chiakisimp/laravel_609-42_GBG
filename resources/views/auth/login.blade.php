<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>609-42</title>
</head>
<body>
<h1>Вход в систему</h1>

@if ($errors->any())
    <p style="color: red;">
        {{ $errors->first() }}
    </p>
@endif

<form method="POST" action="{{ route('login.authenticate') }}">
    @csrf

    <div>
        <label for="email">E-mail:</label>
        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email') }}"
            required
        >
    </div>

    <div>
        <label for="password">Пароль:</label>
        <input
            type="password"
            id="password"
            name="password"
            required
        >
    </div>

    <button type="submit">Войти</button>
</form>
</body>
</html>
