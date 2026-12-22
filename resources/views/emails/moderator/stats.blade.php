<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Статистика для модератора</title>
</head>
<body style="margin: 0; padding: 24px; background-color: #f3f4f6; color: #1f2937; font-family: Arial, sans-serif;">
    <div style="max-width: 640px; margin: 0 auto; padding: 24px; background-color: #ffffff; border-radius: 12px;">
        <p style="margin-top: 0; color: #6b7280;">Fresh News · отчёт для модератора</p>
        <h1 style="margin-bottom: 16px; font-size: 24px;">Статистика просмотров и комментариев</h1>

        <h2 style="margin-bottom: 12px; font-size: 20px;">Просмотры статей по URL</h2>
        @if ($viewsByUrl->isEmpty())
            <p style="color: #6b7280;">Просмотров статей пока не зафиксировано.</p>
        @else
            <table style="width: 100%; border-collapse: collapse; margin-bottom: 24px;">
                <thead>
                    <tr>
                        <th style="text-align: left; padding: 8px; border-bottom: 2px solid #e5e7eb;">URL</th>
                        <th style="text-align: right; padding: 8px; border-bottom: 2px solid #e5e7eb;">Просмотров</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($viewsByUrl as $view)
                        <tr>
                            <td style="padding: 8px; border-bottom: 1px solid #e5e7eb; word-break: break-all;">{{ $view->url }}</td>
                            <td style="padding: 8px; border-bottom: 1px solid #e5e7eb; text-align: right;">{{ $view->views_count }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        <h2 style="margin-bottom: 12px; font-size: 20px;">Комментарии, добавленные сегодня</h2>
        <p style="font-size: 18px; font-weight: bold;">{{ $todayCommentsCount }}</p>
    </div>
</body>
</html>
