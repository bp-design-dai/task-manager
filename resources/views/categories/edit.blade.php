<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>カテゴリー編集</title>
</head>
<body>

    <h1>カテゴリー編集</h1>

    <form action="{{ route('categories.update', $category) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label>カテゴリー名</label>
            <input type="text" name="name" value="{{ old('name', $category->name) }}">
        </div>

        @error('name')
            <p style="color: red;">{{ $message }}</p>
        @enderror

        <button type="submit">
            更新
        </button>
    </form>

    <a href="{{ route('categories.index') }}">
        戻る
    </a>

</body>
</html>