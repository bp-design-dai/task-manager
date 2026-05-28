<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ユーザー登録</title>
</head>
<body>

    <h1>ユーザー登録</h1>

    <form action="/register" method="POST">
        @csrf

        <div>
            <label>名前</label>
            <input type="text" name="name">
        </div>

        <div>
            <label>メールアドレス</label>
            <input type="email" name="email">
        </div>

        <div>
            <label>パスワード</label>
            <input type="password" name="password">
        </div>

        <div>
            <label>パスワード確認</label>
            <input type="password" name="password_confirmation">
        </div>

        <button type="submit">
            登録
        </button>
    </form>

</body>
</html>