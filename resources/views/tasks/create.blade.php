<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>タスク作成</title>
</head>
<body>

    <h1>タスク作成</h1>

    <form action="{{ route('tasks.store') }}" method="POST">
        @csrf

        <div>
            <label>カテゴリー</label>
            <select name="category_id">
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label>タイトル</label>
            <input type="text" name="title" value="{{ old('title') }}">
        </div>

        <div>
            <label>説明</label>
            <textarea name="description">{{ old('description') }}</textarea>
        </div>

        <div>
            <label>優先度</label>
            <select name="priority">
                <option value="1">低</option>
                <option value="2">中</option>
                <option value="3">高</option>
            </select>
        </div>

        <button type="submit">
            作成
        </button>
    </form>

    <a href="{{ route('tasks.index') }}">戻る</a>

</body>
</html>