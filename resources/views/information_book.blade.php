<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"
            integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
        <link rel="stylesheet" href="css/style.css">
        <link rel="icon" href="img/icon2.png">
        <title>one more times</title>
    </head>
    <body style="padding-top: 50px;">
        <header id="page-header">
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
        </header>
        <div class="container">> <header>
                <h2 style="margin-top:80px;">お知らせ</h2>
            </header>
            <div class="container">
                <h1>著書『退職代行から社員を守る35の方法』が<br>ビジネス書大賞にノミネートされました</h1>
                <div class="book-image text-center mb-4">
                    <img src="img/book.png" alt="退職代行から社員を守る35の方法 書影" class="img-fluid" style="max-width:280px;">
                </div>
                <p> この度、私の著書『退職代行から社員を守る35の方法』が、<br> 第6回ビジネス書大賞にノミネートされました。<br><br> 本書は、企業が直面する退職代行の課題に対し、
                    社員と会社を守るための具体的な対策や実例をまとめた一冊です。<br> ノミネートという形で評価いただけたことを大変光栄に思っております。<br><br>
                    今後とも、より良い組織づくりに貢献できる情報発信に努めてまいります。 </p>
            </div>
            <footer id="page-footer" class="bg-dark text-white text-center p-4 mt-5">
                <div class="container">
                    <div class="row">
                        <div class="col">
                            <p>Copyright @ 2023 one more times</p>
                            <p>この会社はフィクションです。</p>
                        </div>
                    </div>
                </div>
            </footer>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"
                integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz"
                crossorigin="anonymous"></script>
            <script>
                const menuToggle = document.getElementById('menuToggle');
                const sideMenu = document.getElementById('sideMenu');
                const overlay = document.getElementById('overlay');

                menuToggle.addEventListener('click', () => {
                    sideMenu.classList.toggle('active');
                    overlay.classList.toggle('active');
                });

                overlay.addEventListener('click', () => {
                    sideMenu.classList.remove('active');
                    overlay.classList.remove('active');
                });
            </script>
    </body>
</html>