<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"
            integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
        <link rel="stylesheet" href="css/business.css">
        <link rel="icon" href="img/icon2.png">
        <title>one more times</title>
    </head>
    <body style="padding-top:0px;">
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
                            <h1 class="text-center">Business Content</h1>
                            <p>業務内容</p>
                        </div>
                    </div>
                </div>
            </section>
        </header>
        <main>
            <section class="services">
                <div class="services-grid">
                    <!-- 1 -->
                    <a href="detail1.html" class="service-card">
                        <div class="icon-area">
                            <img src="img/momuri1.png" alt="退職代行アイコン">
                        </div>
                        <h3 class="text-center">【退職代行引留 one more times の運営】</h3><br>
                        <ul>
                            <li>電話対応</li>
                            <li>LINE対応</li>
                            <li>メール対応</li>
                            <li>無料相談 など</li>
                        </ul>
                    </a>
                    <!-- 2 -->
                    <a href="detail2.html" class="service-card">
                        <div class="icon-area">
                            <img src="img/momuri2.png" alt="モームリプラスアイコン">
                        </div>
                        <h3 class="text-center">【対話型AIマダ・イケルの運営】</h3><br>
                        <ul>
                            <li>データ集計</li>
                            <li>資料作成</li>
                            <li>離職率低下コンサルティング</li>
                        </ul>
                    </a>
                    <!-- 3 -->
                    <a href="detail3.html" class="service-card">
                        <div class="icon-area">
                            <img src="img/momuri3.png" alt="転職支援アイコン">
                        </div>
                        <h3 class="text-center">【転職支援・職業紹介事業の運営】</h3><br>
                        <ul>
                            <li>職業紹介</li>
                            <li>転職相談・面談</li>
                            <li>履歴書・職務経歴書作成</li>
                        </ul>
                    </a>
                    <!-- 4 -->
                    <a href="detail4.html" class="service-card">
                        <div class="icon-area">
                            <img src="img/momuri4.png" alt="記事執筆アイコン">
                        </div>
                        <h3 class="text-center">【記事執筆・SNSの運営】</h3><br>
                        <ul>
                            <li>YouTube動画編集・投稿</li>
                            <li>X・Instagram投稿</li>
                            <li>ブログ運営</li>
                            <li>アフィリエイト事業</li>
                        </ul>
                    </a>
                </div>
            </section>
            <br><br><br><br><br>
            <h2 class="information">退職代行引き留めサービスの流れ</h2>
            <br><br>
            <div class="flow-container md-4">
                <!-- 1 -->
                <div class="flow-step">
                    <div class="step-circle">
                        <span>STEP<br>1</span>
                    </div>
                    <div class="step-content">
                        <h3>ご相談</h3><br>
                        <p> LINE・電話・お問い合わせフォームにて受け付けております。<br> ご相談料金は無料です。<br> ご要望があれば事務所に来店 または Zoom にて、対面で無料相談も可能です。
                        </p>
                    </div>
                </div>
                <!-- 2 -->
                <div class="flow-step">
                    <div class="step-circle">
                        <span>STEP<br>2</span>
                    </div>
                    <div class="step-content">
                        <h3>打ち合わせ</h3><br>
                        <p> WEB上にてヒアリングシートのURLをお送りしますので記載いただきます。<br> その後、退職引き留め業務のご説明・復職に向けた詳細な打ち合わせを行います。 </p>
                    </div>
                </div>
                <!-- 3 -->
                <div class="flow-step">
                    <div class="step-circle">
                        <span>STEP<br>3</span>
                    </div>
                    <div class="step-content">
                        <h3>ご契約・お支払い</h3><br>
                        <p> 規約をご確認のうえ、ご契約となります。<br> 支払方法はクレジット・コンビニ払い・銀行振込・PayPay などが選択できます。 </p>
                    </div>
                </div>
                <!-- 4 -->
                <div class="flow-step">
                    <div class="step-circle">
                        <span>STEP<br>4</span>
                    </div>
                    <div class="step-content">
                        <h3>最終確認</h3><br>
                        <p> ご依頼内容を確認し、最終の意思確認を行います。 </p>
                    </div>
                </div>
            </div>
            <br><br><br>
            <h1 class="text-center">料金プラン</h1>
            <section class="price-section">
                <h4>退職代行引き留めサービス</h4>
                <div class="price-wrap">
                    <div class="price-box full-time">
                        <div class="price-header">正社員・契約社員・派遣社員</div>
                        <div class="price-value">
                            <span class="yen">22,000</span><span class="tax">（税込）円</span>
                        </div>
                    </div>
                    <div class="price-box part-time">
                        <div class="price-header">パート・アルバイト</div>
                        <div class="price-value">
                            <span class="yen">12,000</span><span class="tax">（税込）円</span>
                        </div>
                    </div>
                </div>
                <div class="description">
                    <p>追加費用・後から請求は一切無し！！</p>
                    <p>※雇用形態にて判断するため、保険加入などで料金は変わりません。</p>
                    <p>顧問弁護士監修の復職届テンプレ付き</p>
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