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
    <body style="padding-top:0px;">
        <header id="page-header">
          <br>
           <br>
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
        <main>
            <div class="text-center">
                <img src="img/front.png" alt="" class="d-inline-block align-text-top">
            </div>
            <br>
            <section class="news-section">
                <h2 class="information">お知らせ</h2>
                <br>
                <ul class="news-list">
                    <li class="news-item">
                        <span class="news-tag tag-notice">お知らせ</span>
                        <a href="#" class="news-link">公式SNS総フォロワー数50万人を突破しました</a>
                    </li>
                </ul>
                <ul class="news-list">
                    <li class="news-item">
                        <span class="news-tag tag-recruit">採用情報</span>
                        <a href="#" class="news-link">【27卒対象】新卒採用情報を掲載しました</a>
                    </li>
                </ul>
                <ul class="news-list">
                    <li class="news-item">
                        <span class="news-tag tag-notice">お知らせ</span>
                        <a href="#" class="news-link">当社の公式Instagramを開設しました</a>
                    </li>
                </ul>
                <ul class="news-list">
                    <li class="news-item">
                        <span class="news-tag tag-notice">お知らせ</span>
                        <a href="information.html" class="news-link">著書『退職代行から社員を守る35の方法』がビジネス書大賞にノミネートされました</a>
                    </li>
                </ul>
            </section>
            <div class="view-all-wrapper">
                <a href="information.html" class="view-all-btn-round">VIEW ALL</a>
            </div>
            <br><br><br>
            <h2 class="information">企業沿革</h2>
            <br>
            <div style="display: flex; justify-content: center; align-items: center;">
                <table style="text-align: left; border-collapse: collapse;">
                    <tr>
                        <td style="padding: 4px 20px;">2023年 4月</td>
                        <td>one more time 設立＆公式SNS設立</td>
                    </tr>
                    <tr>
                        <td style="padding: 4px 20px;">2023年 5月</td>
                        <td>心理カウンセラーや元・労働組合交渉人など、各分野のプロフェッショナルが参画。</td>
                    </tr>
                    <tr>
                        <td style="padding: 4px 20px;">2023年 8月</td>
                        <td>対話型AI「マダ・イケル」の開発・導入</td>
                    </tr>
                    <tr>
                        <td style="padding: 4px 20px;">2023年11月</td>
                        <td>退職代行モームリから業務妨害罪で訴えられる（２億で和解）</td>
                    </tr>
                    <tr>
                        <td style="padding: 4px 20px;">2024年 2月</td>
                        <td>著書『退職代行から社員を守る35の方法』がビジネス書大賞にノミネート。</td>
                    </tr>
                    <tr>
                        <td style="padding: 4px 20px;">2024年 3月</td>
                        <td>事業を拡大するため退職代行業者を増やすよう講演等を行う</td>
                    </tr>
                    <tr>
                        <td style="padding: 4px 20px;">2024年 5月</td>
                        <td>公式ＳＮＳ総フォロワー５０万人突破</td>
                    </tr>
                    <tr>
                        <td style="padding: 4px 20px;">2024年12月</td>
                        <td>退職代行を利用してもらうためにブラック企業への就職支援を積極的に行う</td>
                    </tr>
                    <tr>
                        <td style="padding: 4px 20px;">2025年 2月</td>
                        <td>社員が退職代行を使いそれを引き留める事案が発生、結果として退職金がなくなる</td>
                    </tr>
                    <tr>
                        <td style="padding: 4px 20px;">2025年 5月</td>
                        <td>上場入りを果たす</td>
                    </tr>
                </table>
            </div>
            <br><br><br><br>
            <h2 class="information">one more timesの特長</h2>
            <section id="service-list">
                <div class="container py-5">
                    <div class="row">
                        <!-- プロフェッショナル -->
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-body text-center">
                                    <img src="img/bisiness.png" alt="" class="card-img-top img-fluid md-3">
                                    <h3 class="card-title">プロフェッショナル</h3><br>
                                    <p class="card-text">心理カウンセラーや元・労働組合交渉人など、各分野のプロフェッショナルが参画</p>
                                </div>
                            </div>
                        </div>
                        <!-- AI -->
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-body text-center">
                                    <img src="img/ai.png" alt="" class="card-img-top img-fluid md-3">
                                    <h3 class="card-title">対話型AIマダ・イケル</h3><br>
                                    <p class="card-text">対話型AI「マダ・イケル」の開発・導入</p>
                                </div>
                            </div>
                        </div>
                        <!-- ブラック企業への就職支援 -->
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-body text-center">
                                    <img src="img/sutu4.png" alt="" class="card-img-top img-fluid md-3">
                                    <h3 class="card-title">就職・転職支援</h3><br>
                                    <p class="card-text">退職代行を利用してもらうためにブラック企業への就職支援を積極的に行っています</p>
                                </div>
                            </div>
                        </div>
                        <div class="text-end">
                            <a href="business.html"
                                class="btn btn-outline-dark d-inline-flex justify-content-center align-items-center"
                                style="height: 48px; width: 215px; border-radius: 30px;"> → 詳しくはこちら </a>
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