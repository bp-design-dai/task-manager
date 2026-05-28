<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>カテゴリー作成</title>
</head>
<body>

    <h1>カテゴリー作成</h1>

    <form action="{{ route('categories.store') }}" method="POST">
        @csrf

        <div>
            <label>カテゴリー名</label>
            <input type="text" name="name" value="{{ old('name') }}">
        </div>

        @error('name')
            <p style="color: red;">{{ $message }}</p>
        @enderror

        <button type="submit">
            作成
        </button>
    </form>

    <a href="{{ route('categories.index') }}">
        戻る
    </a>

</body>
</html>