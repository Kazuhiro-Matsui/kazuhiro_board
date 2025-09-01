<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>kazuhiro掲示板</title>
    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Font Awesome CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>
<body>
    <nav class="navbar navbar-expand-md navbar-dark bg-dark">
        <div class="container-fluid d-flex flex-column align-items-start">
            <div class="navbar-brand">kazuhiro掲示板</div>
            <ul class="navbar-nav py-auto d-flex flex-row">
                <li class="nav-item">
                    <a href="#" class="text-decoration-none py-2 pe-2">トップ</a>
                </li>
                <li class="nav-item">
                    <a href="#" class="text-decoration-none p-2">プロフィール</a>
                </li>
                <li class="nav-item">
                    <a href="#" class="text-decoration-none p-2">kazuについて</a>
                </li>
                <li class="nav-item">
                    <a href="#" class="text-decoration-none p-2">登録フォーム</a>
                </li>
                <li class="nav-item">
                    <a href="#" class="text-decoration-none p-2">お問い合わせ</a>
                </li>
                <li class="nav-item">
                    <a href="#" class="text-decoration-none p-2">その他</a>
                </li>
            </ul>
        </div>
    </nav>
    <main class="container mt-5">
        @yield('content')
    </main>
    <footer class="text-center mt-4">
        <p>© 2025 kazu_board</p>
    </footer>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    
    <!-- Bootstrap JS (Popper.jsも含むバンドル版) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>