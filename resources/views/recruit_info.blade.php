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
            <h2 class="information">募集要項</h2><br><br>
            <div style="display: flex; justify-content: center; align-items: center;">
                <table style="text-align: left; border-collapse: collapse;">
                    <tr>
                        <td style="padding: 4px 20px;">職種</td>
                        <td>ネット事業</td>
                    </tr>
                    <tr>
                        <td style="padding: 4px 20px;">雇用形態</td>
                        <td>正社員</td>
                    </tr>
                    <tr>
                        <td style="padding: 4px 20px;">仕事内容</td>
                        <td>職業紹介　転職相談・面談　履歴書・職務経歴書作成・面接指導　データ集計・資料作成　労務関連、仕事に対する無料相談など</td>
                    </tr>
                    <tr>
                        <td style="padding: 4px 20px;">給与・賞与・諸手当</td>
                        <td>歩合制</td>
                    </tr>
                    <tr>
                        <td style="padding: 4px 20px;">勤務地</td>
                        <td>沖縄県那覇市壷川30-50-3　※リモートワーク可能</td>
                    </tr>
                    <tr>
                        <td style="padding: 4px 20px;">勤務時間</td>
                        <td>フレックスタイム制(コアタイム無し)</td>
                    </tr>
                    <tr>
                        <td style="padding: 4px 20px;">就業場所</td>
                        <td>自宅勤務または事務所勤務</td>
                    </tr>
                    <tr>
                        <td style="padding: 4px 20px;">休日・休暇</td>
                        <td>完全週休3日制(土日水)</td>
                    </tr>
                    <tr>
                        <td style="padding: 4px 20px;">待遇・福利厚生</td>
                        <td>会社最寄り駅の家賃補助・フレックス(コアタイム無し)・寮有り(月1万飯付き個室あり)・推し活支援制度・二日酔い有給制度・完全週休3日制(土日水)・ハッピーフライデー・ペットフレンドリーオフィス・ボーナス(年二回/半年分)・シエスタ
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 4px 20px;">募集方法</td>
                        <td>採用特設ページにて申し込み</td>
                    </tr>
                </table>
            </div>
            <br><br>
            <section class="welfare">
                <h2 class="information">福利厚生</h2><br>
                <div class="welfare-boxes">
                    <div class="welfare-item">会社最寄りの家賃補助</div>
                    <div class="welfare-item">フレックス(コアタイム無し)</div>
                    <div class="welfare-item">寮有り(月1万飯付き個室あり)</div>
                    <div class="welfare-item">推し活支援制度</div>
                    <div class="welfare-item">二日酔い有給制度</div>
                    <div class="welfare-item">完全週休3日制(土日水)</div>
                    <div class="welfare-item">ハッピーフライデー</div>
                    <div class="welfare-item">シエスタ</div>
                    <div class="welfare-item">ボーナス(年二回/半年分)</div>
                    <div class="welfare-item">ペットフレンドリーオフィス</div>
                </div>
            </section>
            <br>
            <div class="d-flex justify-content-center custom-gap">
                <a href="/recuruit_farst_info" class="btn btn-outline-primary d-flex justify-content-center align-items-center"
                    style="height: 48px; width: 215px; border-radius: 30px;"> →　新卒採用 </a>
                <a href="recuruit_career_info" class="btn btn-outline-primary d-flex justify-content-center align-items-center"
                    style="height: 48px; width: 215px; border-radius: 30px;"> →　キャリア採用 </a>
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