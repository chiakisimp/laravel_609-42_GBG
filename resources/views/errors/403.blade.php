<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>609-42</title>
</head>
<body>
<h1>Ошибка 403</h1>

<h2>Доступ запрещён!</h2>

<p>
    {{ $exception->getMessage() ?: 'У вас недостаточно прав для доступа к этой странице.' }}
</p>

<a href="/game">Вернуться к списку партий</a>
</body>
</html>
