<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>出勤登録</title>
    <link rel="stylesheet" href="{{ asset('css/attendance.css') }}">
</head>

<body>
    <header class="header">
        <img src="{{ asset('images/logo.svg') }}" alt="COACHTECH" class="logo">

        @auth
            <form method="POST" action="{{ route('logout') }}" class="logout-form">
                @csrf
                <button type="submit" class="logout-link">ログアウト</button>
            </form>
        @endauth
    </header>
    <main class="attendance-page">
        <div class="attendance-card">
            <p class="attendance-status">{{ $status }}</p>
            @if ($status === '勤務外')
                <form action="{{ route('attendance.clockIn') }}" method="POST">
                    @csrf
                    <button type="submit" class="attendance-button">出勤</button>
                </form>
            @elseif ($status === '出勤中')
                <form action="{{ route('attendance.clockOut') }}" method="POST">
                    @csrf
                    <button type="submit" class="attendance-button">退勤</button>
                </form>
                <form method="POST" action="{{ route('attendance.breakStart') }}">
                    @csrf
                    <button type="submit" class="attendance-button">休憩入</button>
                </form>
            @elseif ($status === '休憩中')
                <form method="POST" action="{{ route('attendance.breakEnd') }}">
                    @csrf
                    <button type="submit" class="attendance-button">休憩戻</button>
                </form>
            @endif
            @php
                $week = ['日', '月', '火', '水', '木', '金', '土'];
                $w = $week[now()->dayOfWeek];
            @endphp
            <p class="attendance-date">{{ now()->format('Y年n月j日') }} ({{ $w }})</p>
            <p class="attendance-time">{{ now()->format('H:i') }}</p>
        </div>
    </main>
</body>

</html>
