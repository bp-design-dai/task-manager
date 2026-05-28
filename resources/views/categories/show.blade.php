<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>カテゴリー詳細</title>
</head>
<body>

    <h1>カテゴリー詳細</h1>

    <p>
        ID: {{ $category->id }}
    </p>

    <p>
        カテゴリー名: {{ $category->name }}
    </p>

    <h2>タスク一覧</h2>

    @if ($category->tasks->isEmpty())
        <p>タスクはありません。</p>
    @else
        <ul>
            @foreach ($category->tasks as $task)
                <li>
                    {{ $task->title }}
                </li>
            @endforeach
        </ul>
    @endif

    <a href="{{ route('categories.edit', $category) }}">
        編集
    </a>

    <a href="{{ route('categories.index') }}">
        戻る
    </a>

</body>
</html>