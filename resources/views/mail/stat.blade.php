<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Статистика сайта за день</title>
</head>
<body>
    <h2>Статистика использования сайта за {{ date('d.m.Y') }}</h2>
    <p><strong>Количество просмотров статей:</strong> {{ $articleCount }}</p>
    <p><strong>Количество новых комментариев за сегодня:</strong> {{ $commentCount }}</p>
</body>
</html>
