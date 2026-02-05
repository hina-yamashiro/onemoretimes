<!DOCTYPE html>
<html lang="ja">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <link rel="stylesheet" href="css/information.css">
    <link rel="icon" href="img/icon2.png">
    <title>Instagram開設のお知らせ| one more times</title>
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
            <div class="col-lg-8 col-md-10 mx-auto">
              <div class="announcement-header">
                <img src="img/instagram_announcement.png" alt="インスタ始めましたのお知らせ" class="img-fluid">
                <div class="announcement-heading">
                  <span class="announcement-label">お知らせ</span>
                  <h1 class="announcement-title fw-bold">インスタグラムアカウント開設のお知らせ</h1>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
    </header>
    <main>
      <section class="announcement-content">
        <article class="announcement-body">
          <p class="announcement-date">2024年6月1日</p>
          <p>one more times は公式Instagramアカウントを開設いたしました。</p>
          <p>今後はこちらのアカウントにて、最新情報や社内の様子を発信してまいります。</p>
          <p>ぜひフォローいただき、「フォロー」や「いいね！」、コメントなどで応援をお願いいたします。</p>
          <div class="instagram-info">
            <p class="instagram-info-title">【Instagram公式】</p>
            <p><span class="instagram-info-label">アカウント名：</span>one_more_times_fake</p>
            <p><span class="instagram-info-label">URL：</span>
              <a href="/fake_instagram" target="_blank" rel="noopener noreferrer">
                https://www.instagram.com/one_more_times_fake/
              </a>
            </p>
            <p class="instagram-disclaimer">※このアカウント情報は架空のものです。</p>
          </div>
          <div class="qr-wrapper">
          </div>
        </article>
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

      window.addEventListener('scroll', () => {
        const current = window.scrollY;
        if (current > lastScroll && current > 50) {
          document.body.classList.add('header-fixed');
        } else if (current < lastScroll && current < 80) {
          document.body.classList.remove('header-fixed');
        }
        lastScroll = current;
      });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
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