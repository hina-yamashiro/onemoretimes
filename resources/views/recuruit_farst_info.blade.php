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
    </head>
    <body style="padding-top:0px;">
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
            <section id="info-header">
                <div class="container my-5">
                    <div class="row">
                        <div class="col-md-6 m-auto text-center">
                            <h1 class="text-center">Recruitment information</h1>
                            <p>採用情報</p>
                        </div>
                    </div>
                </div>
            </section>
        </header>
        <main>
            <div class="container my-5">
                <h2 class="text-center mb-4">応募情報入力</h2>
                <form class="mx-auto" style="max-width: 700px;" action="entry_complete.html" method="get">
                    <!-- 基本情報 ------------------------------------------------>
                    <h4 class="mb-3">基本情報</h4>
                    <div class="mb-3">
                        <label class="form-label">氏名（漢字）</label>
                        <input type="text" name="name" class="form-control" placeholder="例：山田 太郎" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">氏名（フリガナ）</label>
                        <input type="text" name="kana" class="form-control" placeholder="例：ヤマダ タロウ" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">生年月日</label>
                        <input type="date" name="birthday" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">性別</label>
                        <select name="gender" class="form-select" required>
                            <option value="">選択してください</option>
                            <option>男性</option>
                            <option>女性</option>
                            <option>その他</option>
                            <option>回答しない</option>
                        </select>
                    </div>

                    <!-- 連絡先 --------------------------------------------->
                    <h4 class="mb-3 mt-4">連絡先</h4>
                    <div class="mb-3">
                        <label class="form-label">メールアドレス</label>
                        <input type="email" name="email" class="form-control" placeholder="例：example@gmail.com" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">電話番号</label>
                        <input type="text" name="tel" class="form-control" placeholder="例：09012345678" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">住所</label>
                        <input type="text" name="address" class="form-control" placeholder="例：沖縄県那覇市◯◯◯" required>
                    </div>

                    <!-- 学歴 --------------------------------------------->
                    <h4 class="mb-3 mt-4">学歴</h4>
                    <div class="mb-3">
                        <label class="form-label">学校名</label>
                        <input type="text" name="school" class="form-control" placeholder="例：沖縄情報専門学校" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">学部・学科</label>
                        <input type="text" name="department" class="form-control" placeholder="例：ITシステム科" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">卒業予定年月</label>
                        <input type="month" name="graduation" class="form-control" required>
                    </div>

                    <!-- 志望動機など ---------------------------------------->
                    <h4 class="mb-3 mt-4">応募内容</h4>
                    <div class="mb-3">
                        <label class="form-label">志望動機</label>
                        <textarea name="motivation" class="form-control" rows="4" placeholder="志望理由をご入力ください" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">自己PR</label>
                        <textarea name="pr" class="form-control" rows="4" placeholder="自己PRをご入力ください"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">プログラミング経験（あれば）</label>
                        <textarea name="experience" class="form-control" rows="3" placeholder="使用した言語や制作物など"></textarea>
                    </div>

                    <!-- 送信 --------------------------------------------------->
                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-primary px-5 py-2" style="border-radius: 30px;" onclick="location.href='/entry_complete'">送信する</button>
                    </div>
                </form>
            </div>
        </main>
        <br><br><br>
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