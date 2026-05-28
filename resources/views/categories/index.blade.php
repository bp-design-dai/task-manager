<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>カテゴリー一覧</title>
</head>
<body>

    <h1>カテゴリー一覧</h1>

    <a href="{{ route('categories.create') }}">
        カテゴリー作成
    </a>

    @if (session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    @if (session('error'))
        <p style="color: red;">
            {{ session('error') }}
        </p>
    @endif

    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>カテゴリー名</th>
            <th>タスク数</th>
            <th>操作</th>
        </tr>

        @foreach ($categories as $category)
            <tr>
                <td>{{ $category->id }}</td>
                <td>{{ $category->name }}</td>
                <td>{{ $category->tasks_count }}</td>
                <td>
                    <a href="{{ route('categories.show', $category) }}">
                        詳細
                    </a>

                    <a href="{{ route('categories.edit', $category) }}">
                        編集
                    </a>

                    <form action="{{ route('categories.destroy', $category) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')

                        <button type="submit">
                            削除
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach

    </table>

</body>
</html>