<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>タスク編集</title>
</head>
<body>

    <h1>タスク編集</h1>

    <form action="{{ route('tasks.update', $task) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label>カテゴリー</label>
            <select name="category_id">
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id', $task->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label>タイトル</label>
            <input type="text" name="title" value="{{ old('title', $task->title) }}">
        </div>

        <div>
            <label>説明</label>
            <textarea name="description">{{ old('description', $task->description) }}</textarea>
        </div>

        <div>
            <label>優先度</label>
            <select name="priority">
                <option value="1" {{ old('priority', $task->priority) == 1 ? 'selected' : '' }}>低</option>
                <option value="2" {{ old('priority', $task->priority) == 2 ? 'selected' : '' }}>中</option>
                <option value="3" {{ old('priority', $task->priority) == 3 ? 'selected' : '' }}>高</option>
            </select>
        </div>

        <button type="submit">
            更新
        </button>
    </form>

    <a href="{{ route('tasks.index') }}">戻る</a>

</body>
</html>