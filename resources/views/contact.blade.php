<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"
            integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
        <link rel="stylesheet" href="css/contact.css">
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
                            <h1 class="text-center">Contact</h1>
                            <p>お問い合わせ</p>
                        </div>
                    </div>
                </div>
            </section>
        </header>
        <main>
            <section id="contact-form">
                <div class="container pb-5">
                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <div class="card p-4">
                                <div class="card-body">
                                    <p class="fw-bold fs-5 text-center">one more times へのご質問などは下記よりお問い合わせください</p>
                                    <br>
                                    <form action="/contact_insert">
                                        <div class="row mb-3">
                                            <label for="contactType" class="col-sm-2 col-form-label">種類</label>
                                            <div class="col-sm-10">
                                                <select id="contactType" class="form-select">
                                                    <option selected>お問い合わせの種類を選択</option>
                                                    <option value="1">製品について</option>
                                                    <option value="2">サービスについて</option>
                                                    <option value="3">事業提供について</option>
                                                    <option value="4">採用について</option>
                                                    <option value="5">その他</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <label for="inputName" class="col-sm-2 col-form-label">お名前※</label>
                                            <div class="col-sm-10">
                                                <input type="text" class="form-control" id="inputName">
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <label for="inputmail" class="col-sm-2 col-form-label">Email※</label>
                                            <div class="col-sm-10">
                                                <input type="email" class="form-control" id="inputmail"
                                                    placeholder="※半角英数字">
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <label for="inputTel" class="col-sm-2 col-form-label">電話番号</label>
                                            <div class="col-sm-10">
                                                <input type="text" class="form-control" id="inputTel"
                                                    placeholder="※半角数字">
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <label for="inputMessage" class="col-sm-2 col-form-label">メッセージ</label>
                                            <div class="col-sm-10">
                                                <textarea name="" id="inputMessage" cols="30" rows="10"
                                                    class="form-control" placeholder="お問い合わせ内容をご入力ください"></textarea>
                                            </div>
                                        </div>
                                        <br>
                                        <div class="row">
                                            <input type="submit" class="btn btn-outline-dark" value="送信">
                                        </div>
                                    </form>
                                </div>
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
    </body>
</html>