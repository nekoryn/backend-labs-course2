<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Новая статья</title>
</head>
<body style="margin: 0; padding: 24px; background-color: #f3f4f6; color: #1f2937; font-family: Arial, sans-serif;">
    <div style="max-width: 640px; margin: 0 auto; padding: 24px; background-color: #ffffff; border-radius: 12px;">
        <p style="margin-top: 0; color: #6b7280;">Fresh News · уведомление для модератора</p>
        <h1 style="margin-bottom: 16px; font-size: 24px;">Добавлена новая статья</h1>
        <h2 style="margin-bottom: 12px; font-size: 20px;">{{ $article->title }}</h2>
        <p style="white-space: pre-wrap; line-height: 1.6;">{{ $article->content }}</p>
        <p style="margin-top: 24px;">
            <a href="{{ route('articles.show', $article) }}" style="display: inline-block; padding: 10px 16px; background-color: #2563eb; color: #ffffff; text-decoration: none; border-radius: 8px;">
                Открыть статью
            </a>
        </p>
    </div>
</body>
</html>
