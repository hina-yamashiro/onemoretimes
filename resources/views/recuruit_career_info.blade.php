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
                <form class="mx-auto" style="max-width: 750px;" action="entry_complete.html" method="get">
                    <!-- 基本情報 ------------------------------------------->
                    <h4 class="mb-3">基本情報</h4>
                    <div class="mb-3">
                        <label class="form-label">氏名（漢字）</label>
                        <input type="text" class="form-control" placeholder="例：山田 太郎" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">氏名（フリガナ）</label>
                        <input type="text" class="form-control" placeholder="例：ヤマダ タロウ" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">生年月日</label>
                        <input type="date" class="form-control" required>
                    </div>
                    <!-- 連絡先 --------------------------------------------->
                    <h4 class="mb-3 mt-4">連絡先</h4>
                    <div class="mb-3">
                        <label class="form-label">メールアドレス</label>
                        <input type="email" class="form-control" placeholder="例：example@gmail.com" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">電話番号</label>
                        <input type="text" class="form-control" placeholder="例：09012345678" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">現住所</label>
                        <input type="text" class="form-control" placeholder="例：東京都〇〇区〜" required>
                    </div>
                    <!-- 希望条件 ----------------------------------------->
                    <h4 class="mb-3 mt-4">希望条件</h4>
                    <div class="mb-3">
                        <label class="form-label">希望職種</label>
                        <input type="text" class="form-control" placeholder="例：エンジニア / 総合職 など" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">希望勤務形態</label>
                        <select class="form-select">
                            <option value="">選択してください</option>
                            <option>リモート勤務</option>
                            <option>出社勤務</option>
                            <option>どちらでも可</option>
                        </select>
                    </div>
                    <!-- 職務経歴 ------------------------------------------>
                    <h4 class="mb-3 mt-4">職務経歴</h4>
                    <div class="mb-3">
                        <label class="form-label">最終学歴</label>
                        <input type="text" class="form-control" placeholder="例：XX大学 XX学部 卒業" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">職務経歴（会社名・期間・担当業務など）</label>
                        <textarea class="form-control" rows="5" placeholder="例：〇〇株式会社 / 2020年4月〜2023年3月
担当：営業、顧客管理、新規開拓 など" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">保有資格（任意）</label>
                        <textarea class="form-control" rows="3" placeholder="例：基本情報技術者、TOEIC 700点 など"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">スキル</label>
                        <textarea class="form-control" rows="3"
                            placeholder="例：Excel・PowerPoint・PHP・Laravel・ネットワーク など"></textarea>
                    </div>
                    <!-- 志望動機・PR ---------------------------------------->
                    <h4 class="mb-3 mt-4">志望動機・自己PR</h4>
                    <div class="mb-3">
                        <label class="form-label">志望動機</label>
                        <textarea class="form-control" rows="4" placeholder="志望理由をご記入ください" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">自己PR</label>
                        <textarea class="form-control" rows="4" placeholder="自己PRをご記入ください"></textarea>
                    </div>
                    <!-- 履歴書・職務経歴書（PDF） ------------------------------>
                    <h4 class="mb-3 mt-4">書類アップロード（任意）</h4>
                    <div class="mb-3">
                        <label class="form-label">履歴書（PDF）</label>
                        <input type="file" class="form-control" accept="application/pdf">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">職務経歴書（PDF）</label>
                        <input type="file" class="form-control" accept="application/pdf">
                    </div>
                    <!-- 送信 -->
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