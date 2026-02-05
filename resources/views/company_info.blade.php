<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"
            integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
        <link rel="stylesheet" href="css/company_info.css">
        <link rel="icon" href="img/icon2.png">
        <title>one more times</title>
    </head>
    <body style="padding-top: 0px;">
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
            <br><br>
            <section id="info-header">
                <div class="container my-5">
                    <div class="row">
                        <div class="col-md-6 m-auto text-center">
                            <h1 class="text-center">Company Information</h1>
                            <p>会社情報</p>
                        </div>
                    </div>
                </div>
            </section>
        </header>
        <main>
            <section id="office-image">
                <div class="container">
                    <img src="img/ofice.jpg" alt="" class="img-fluid">
                </div>
            </section>
            <br><br>
            <h2 class="information">企業目標</h2><br>
            <h4 class="text-center">退職代行を使うものを引き留める</h4>
            <br><br>
            <section id="top-message">
                <div class="container my-5 text-center">
                    <div class="row mb-5">
                        <div class="col">
                            <h2 class="information">社員紹介</h2>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-4 col-md-6 mb-5">
                            <div class="card">
                                <div class="card-body">
                                    <img src="img/shatyo.png" alt="" class="img-fluid rounded-circle mb-3"
                                        style="width: 200px; height: 200px; object-fit: cover;">
                                    <h3>毛　壱度</h3>
                                    <h4 class="fs-5 text-info">代表取締役社長</h4>
                                    <br>
                                    <h5>入社日 - 2023年4月</h5>
                                    <h5>あきらめずにもう一度</h5>
                                    <!-- 🎯 いいねボタン（社員ID 1） -->
                                    <button class="like-btn" data-id="1">❤️</button>
                                    <span class="like-count" id="like-count-1">0</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 mb-5">
                            <div class="card">
                                <div class="card-body">
                                    <img src="img/kokoni_200.png" alt="" class="img-fluid rounded-circle mb-3"
                                        style="width: 200px; height: 200px; object-fit: cover;">
                                    <h3>戸々似　井手</h3>
                                    <h4 class="fs-5 text-info">社長秘書</h4>
                                    <br>
                                    <h5>入社日 - 2023年4月</h5>
                                    <h5>みなさま一人一人に寄り添います</h5>
                                    <!-- 🎯 いいねボタン（社員ID 1） -->
                                    <button class="like-btn" data-id="1">❤️</button>
                                    <span class="like-count" id="like-count-1">0</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 mb-5">
                            <div class="card">
                                <div class="card-body">
                                    <img src="img/yaruki.png" alt="" class="img-fluid rounded-circle mb-3"
                                        style="width: 200px; height: 200px; object-fit: cover;">
                                    <h3>矢琉気　元気</h3>
                                    <h4 class="fs-5 text-info">一般社員</h4>
                                    <br>
                                    <h5>入社日 - 2024年4月</h5>
                                    <h5>やる気と元気がモットーです！！</h5>
                                    <!-- 🎯 いいねボタン（社員ID 1） -->
                                    <button class="like-btn" data-id="1">❤️</button>
                                    <span class="like-count" id="like-count-1">0</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section id="company-info">
                <div class="container mb-5">
                    <div class="row">
                        <div class="col-md-6">
                            <h3 class="mb-3 fs-4">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor"
                                    class="bi bi-info-circle" viewBox="0 0 16 16">
                                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16" />
                                    <path
                                        d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0" />
                                </svg> 会社概要
                            </h3>
                            <table class="table table-bordered" id="table-info">
                                <tbody>
                                    <tr>
                                        <th>会社名</th>
                                        <th>one more time</th>
                                    </tr>
                                    <tr>
                                        <th>代表者</th>
                                        <th>毛　壱度</th>
                                    </tr>
                                    <tr>
                                        <th>資本金</th>
                                        <th>1,000万円</th>
                                    </tr>
                                    <tr>
                                        <th>設立</th>
                                        <th>2023年4月</th>
                                    </tr>
                                    <tr>
                                        <th>従業員数</th>
                                        <th>4名(2025年4月現在)</th>
                                    </tr>
                                    <tr>
                                        <th>本社住所</th>
                                        <th>〒000-0000 <br> 沖縄県那覇市XXXXXXXX</th>
                                    </tr>
                                    <tr>
                                        <th>事業内容</th>
                                        <th>対話型AI開発、職業紹介、労務関連・仕事に対する無料相談等</th>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h3 class="mb-3 fs-4">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor"
                                    class="bi bi-pin-map" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd"
                                        d="M3.1 11.2a.5.5 0 0 1 .4-.2H6a.5.5 0 0 1 0 1H3.75L1.5 15h13l-2.25-3H10a.5.5 0 0 1 0-1h2.5a.5.5 0 0 1 .4.2l3 4a.5.5 0 0 1-.4.8H.5a.5.5 0 0 1-.4-.8z" />
                                    <path fill-rule="evenodd"
                                        d="M8 1a3 3 0 1 0 0 6 3 3 0 0 0 0-6M4 4a4 4 0 1 1 4.5 3.969V13.5a.5.5 0 0 1-1 0V7.97A4 4 0 0 1 4 3.999z" />
                                </svg> アクセス
                            </h3>
                            <div class="mb-2 ratio ratio-4x3">
                                <iframe
                                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d24430.585335341937!2d127.71170571630799!3d26.220000701709342!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x34e56bfe6cf4db67%3A0xc0899fbab29e4f8b!2z6aaW6YeM5Z-O5YWs5ZyS!5e1!3m2!1sja!2sjp!4v1761023317881!5m2!1sja!2sjp"
                                    width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade">
                                </iframe>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
        <footer id="page-footer" class="bg-dark text-white text-center p-4">
            <div class="container">
                <div class="row">
                    <div class="col">
                        <p>Copyright @ 2023 one more times</p>
                        <p>この会社はフィクションです。</p>
                    </div>
                </div>
            </div>
        </footer>
        <script>
            let lastScroll = 0;

            window.addEventListener("scroll", () => {
                const current = window.scrollY;

                // 下スクロール → ヘッダーを最上部に固定
                if (current > lastScroll && current > 50) {
                    document.body.classList.add("header-fixed");
                }
                // 上スクロール → 広告を再表示させる
                else if (current < lastScroll && current < 80) {
                    document.body.classList.remove("header-fixed");
                }

                lastScroll = current;
            });
        </script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous">
            </script>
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
        <script>
            document.addEventListener("DOMContentLoaded", () => {
                // すべてのボタンを取得
                document.querySelectorAll(".like-btn").forEach(btn => {
                    const employeeId = btn.dataset.id;
                    // 🔹 初期状態（DBの値 + Cookie）を読み込む
                    fetch(`load_likes.php?id=${employeeId}`)
                        .then(res => res.json())
                        .then(data => {
                            document.getElementById(`like-count-${employeeId}`).textContent = data.likes;
                            if (data.liked) {
                                btn.classList.add("liked");
                            }
                        });
                    // 🔹 押したとき（押し直し不可）
                    btn.addEventListener("click", () => {
                        // 既に押しているなら反応しない
                        if (btn.classList.contains("liked")) return;
                        fetch("like.php", {
                            method: "POST",
                            body: new URLSearchParams({ id: employeeId })
                        })
                            .then(res => res.json())
                            .then(data => {
                                // 数値更新
                                document.getElementById(`like-count-${employeeId}`).textContent = data.likes;
                                // ボタンをピンクに
                                btn.classList.add("liked");
                            });
                    });
                });
            });
        </script>
    </body>
</html>