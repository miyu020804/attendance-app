<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ログイン</title>
    <link rel="stylesheet" href="{{ asset('css/admin-login.css') }}">
</head>

<header class="header">
    <img src="{{ asset('images/logo.svg') }}" alt="アプリロゴ" class="logo">
</header>

<main>
    <div class="login-container">
        <h1>管理者ログイン</h1>
        <form method="POST" action="{{ route('login.store') }}">
            @csrf
            <label for="email">メールアドレス</label>
            <input type="email" name="email" value="{{ old('email') }}">
            @error('email')
                <p class="form-error">{{ $message }}</p>
            @enderror

            <label for="password">パスワード</label>
            <input type="password" name="password">
            @error('password')
                <p class="form-error">{{ $message }}</p>
            @enderror

            @error('login')
                <p class="form-error">{{ $message }}</p>
            @enderror

            <button type="submit">管理者ログインする</button>
        </form>
    </div>
</main>
</body>

</html>
