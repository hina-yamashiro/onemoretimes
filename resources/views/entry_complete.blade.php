<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"
            integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
        <link rel="stylesheet" href="css/recruit_info.css">
        <link rel="icon" href="img/icon2.png">
        <title>one more times</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>応募完了 - one more times</title>
</head>
<header id="page-header">
                    <br><br>
                    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
                        <div class="container-fluid d-flex flex-row align-items-center">
                            <a href="index.html" class="navbar-brand">
                                <img src="img/icon_siro2.png" alt="" width="70" height="35" class="d-inline-blocks">
                                　退職代行引き留め　one more times </a>
                            <button class="navbar-toggler mb-3 d-md-none" type="button" id="menuToggle">
                                <span class="navbar-toggler-icon"></span>
                            </button>
                            <div class="side-menu ms-auto" id="sideMenu">
                                <ul class="navbar-nav flex-column flex-md-row ms-md-auto text-center">
    <li class="nav-item">
        <a href="/"
           class="nav-link {{ request()->is('/') ? 'active' : '' }}">
           ホーム
        </a>
    </li>

    <li class="nav-item">
        <a href="/company_info"
           class="nav-link {{ request()->is('company_info') ? 'active' : '' }}">
           会社情報
        </a>
    </li>

    <li class="nav-item">
        <a href="/business"
           class="nav-link {{ request()->is('business') ? 'active' : '' }}">
           業務内容
        </a>
    </li>

    <li class="nav-item">
        <a href="/recruit_info"
           class="nav-link {{ request()->is('recruit_info') ? 'active' : '' }}">
           採用情報
        </a>
    </li>

    <li class="nav-item">
        <a href="/information"
           class="nav-link {{ request()->is('information') ? 'active' : '' }}">
           お知らせ
        </a>
    </li>

    <li class="nav-item">
        <a href="/contact"
           class="nav-link {{ request()->is('contact') ? 'active' : '' }}">
           お問い合わせ
        </a>
    </li>
</ul>
                            </div>
                            <div class="overlay" id="overlay"></div>
                        </div>
                    </nav>
                    <!-- ヘッダー -->
                    <br><br>
                </header>
<body style="padding-top: 60px;">

<div class="container text-center my-5">
    <h1 class="mb-4">応募が完了しました</h1>
    <p>この度はご応募いただき誠にありがとうございます。<br>
    担当者より後日ご連絡させていただきます。</p>

    <div class="mt-4">
        <a href="/" class="btn btn-primary px-4 py-2" style="border-radius: 30px;">ホームへ戻る</a>
    </div>
</div>

<footer class="bg-dark text-white text-center p-4 mt-5">
    <p>Copyright © 2023 one more times</p>
    <p>この会社はフィクションです。</p>
</footer>

</body>
</html>