<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>タスク詳細</title>
</head>
<body>

    <h1>タスク詳細</h1>

    <p>ID: {{ $task->id }}</p>
    <p>タイトル: {{ $task->title }}</p>
    <p>カテゴリー: {{ $task->category->name }}</p>
    <p>優先度: {{ $task->priority_label }}</p>
    <p>説明: {{ $task->description }}</p>

    @can('update', $task)
        <a href="{{ route('tasks.edit', $task) }}">編集</a>
    @endcan


    @can('delete', $task)
        <form action="{{ route('tasks.destroy', $task) }}" method="POST">
            @csrf
            @method('DELETE')

            <button type="submit">
                削除
            </button>
        </form>
    @endcan

    <a href="{{ route('tasks.index') }}">戻る</a>

</body>
</html>