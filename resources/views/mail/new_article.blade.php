<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Новая статья</title>
</head>
<body style="font-family: Arial, sans-serif; color: #222; line-height: 1.5;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 6px;">
        <h2 style="margin-top: 0;">На сайте добавлена новая статья</h2>
        <p><strong>Дата публикации:</strong> {{ $article->datePublic }}</p>
        <p><strong>Заголовок:</strong> {{ $article->title }}</p>
        @if (!empty($article->shortDesc))
            <p><strong>Краткое описание:</strong> {{ $article->shortDesc }}</p>
        @endif
        <p><strong>Текст статьи:</strong></p>
        <p style="background: #f8f9fa; padding: 12px; border-radius: 4px;">{{ $article->desc }}</p>
        <p style="margin-top: 20px;">
            <a href="{{ url('/article/' . $article->id) }}" style="display: inline-block; padding: 10px 16px; background: #0d6efd; color: #fff; text-decoration: none; border-radius: 4px;">
                Открыть статью
            </a>
        </p>
    </div>
</body>
</html>
