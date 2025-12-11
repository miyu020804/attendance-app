<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>会員登録</title>
    <link rel="stylesheet" href="{{ asset('css/auth/register.css') }}">
</head>

<body class="auth auth--register">
    <header class="auth-header">
        <a href="{{ url('/') }}" class="auth-header__logo">
            <img src="{{ asset('images/logo.svg') }}" alt="COACHTECH ロゴ">
        </a>
    </header>
    <h1>会員登録</h1>
    <main class="auth-main">
        <section class="auth-card">
            <!--@if ($errors->any())
                <div class="alert alert--error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif -->
            <form method="POST" action="{{ route('register') }}" class="form form--register" novalidate>
                @csrf
                <div class="form-row">
                    <label for="name">名前</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required
                        autocomplete="name" autofocus>
                    @error('name')
                        <p class="form-error">{{ $message }}
                        </p>
                    @enderror
                </div>
                <div class="form-row">
                    <label for="email">メールアドレス</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required
                        autocomplete="email">
                    @error('email')
                        <p class="form-error">{{ $message }}
                        </p>
                    @enderror
                </div>
                <div class="form-row">
                    <label for="password">パスワード</label>
                    <input id="password" type="password" name="password" required autocomplete="new-password">
                    @error('password')
                        <p class="form-error">{{ $message }}
                        </p>
                    @enderror
                </div>
                <div class="form-row">
                    <label for="password_confirmation">パスワード確認</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required
                        autocomplete="new-password">
                    @error('password_confirmation')
                        <p class="form-error">{{ $message }}
                        </p>
                    @enderror
                </div>
                <div class="form-actions">
                    <button type="submit" class="button button--primary">登録する</button>
                </div>
                <div class="form-sub">
                    <a href="{{ route('login') }}" class="custom-login-link">ログインはこちら</a>
                </div>
            </form>
        </section>
    </main>
</body>

</html>
