<!DOCTYPE html>
<html lang="ja">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>one_more_times_fake | Instagram</title>
    <link rel="icon" href="img/icon2.png">
    <style>
      body {
        margin: 0;
        padding: 0;
        font-family: 'Noto Sans JP', 'Helvetica Neue', Arial, sans-serif;
        background: #fafafa;
        color: #111;
        display: flex;
        justify-content: center;
      }
      .fake-app {
        width: 100%;
        max-width: 420px;
        min-height: 100vh;
        background: #fff;
        box-shadow: 0 25px 45px rgba(15, 23, 42, 0.15);
      }
      .fake-top-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 16px;
        border-bottom: 1px solid #e5e7eb;
      }
      .top-left {
        display: flex;
        align-items: center;
        gap: 6px;
        font-weight: 600;
        font-size: 15px;
      }
      .top-icons {
        display: flex;
        gap: 18px;
      }
      .top-icons svg {
        width: 22px;
        height: 22px;
      }
      .profile-section {
        padding: 18px 16px 0;
      }
      .profile-main {
        display: flex;
        align-items: center;
        gap: 24px;
      }
      .avatar-wrapper {
        display: flex;
        align-items: center;
        justify-content: center;
      }
      .avatar-ring {
        width: 92px;
        height: 92px;
        border-radius: 50%;
        background: linear-gradient(135deg, #fec564 0%, #fa7e1e 25%, #d62976 50%, #962fbf 75%, #4f5bd5 100%);
        display: grid;
        place-items: center;
        padding: 3px;
      }
      .avatar-ring::after {
        content: '';
        position: absolute;
      }
      .avatar-ring img {
        width: 86px;
        height: 86px;
        border-radius: 50%;
        border: 4px solid #fff;
        object-fit: cover;
        background: #d1d5db;
      }
      .profile-stats {
        display: flex;
        gap: 24px;
      }
      .profile-stats div {
        text-align: center;
      }
      .profile-stats .value {
        font-weight: 600;
        font-size: 16px;
      }
      .profile-stats .label {
        font-size: 12px;
        color: #737373;
      }
      .profile-info {
        margin-top: 16px;
        font-size: 14px;
        line-height: 1.65;
      }
      .profile-info h1 {
        margin: 0;
        font-size: 15px;
        font-weight: 700;
      }
      .profile-category {
        color: #737373;
        margin: 2px 0 6px;
      }
      .profile-info a {
        color: #0f6dda;
        text-decoration: none;
        font-weight: 600;
      }
      .profile-actions {
        display: flex;
        gap: 8px;
        margin: 14px 0 18px;
      }
      .profile-actions .btn {
        flex: 1;
        border-radius: 8px;
        border: 1px solid #dbdbdb;
        background: #f7f7f7;
        font-size: 13px;
        font-weight: 600;
        padding: 6px 0;
      }
      .profile-actions .btn.primary {
        background: #0095f6;
        border-color: #0095f6;
        color: #fff;
      }
      .profile-highlights {
        display: flex;
        gap: 14px;
        padding: 12px 0 18px;
        border-bottom: 1px solid #e5e7eb;
      }
      .highlight {
        width: 72px;
        text-align: center;
        font-size: 12px;
        color: #262626;
      }
      .highlight .circle {
        width: 68px;
        height: 68px;
        border-radius: 50%;
        border: 1px solid #e5e7eb;
        display: grid;
        place-items: center;
        margin: 0 auto 6px;
        background: #fff;
        font-size: 28px;
        font-weight: 300;
      }
      .highlight span {
        display: block;
      }
      .highlight-icon {
        font-size: 14px;
        font-weight: 600;
      }
      .profile-tabs {
        display: flex;
        justify-content: center;
        gap: 30px;
        border-bottom: 1px solid #e5e7eb;
        padding: 10px 0;
      }
      .profile-tabs button {
        background: none;
        border: none;
        padding: 0;
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        letter-spacing: 0.08em;
        color: #737373;
        font-weight: 600;
      }
      .profile-tabs .active {
        color: #000;
      }
      .profile-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 3px;
        padding: 3px;
      }
      .grid-item {
        position: relative;
        width: 100%;
        aspect-ratio: 1;
        background-size: cover;
        background-position: center;
        overflow: hidden;
      }
      .grid-overlay {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 18px;
        color: #fff;
        font-size: 14px;
        font-weight: 600;
        background: rgba(0, 0, 0, 0.25);
        opacity: 0;
        transition: opacity 0.2s ease;
      }
      .grid-item:hover .grid-overlay {
        opacity: 1;
      }
      .warning-banner {
        margin: 20px 16px 32px;
        padding: 12px 14px;
        border-radius: 10px;
        background: rgba(255, 183, 74, 0.18);
        color: #a15c00;
        font-size: 12px;
        line-height: 1.6;
      }
      @media (max-width: 360px) {
        .profile-highlights {
          overflow-x: auto;
          padding-bottom: 12px;
        }
      }
    </style>
   </body>
  </head>
    <div class="fake-app">
      <header class="fake-top-bar">
        <div class="top-left">
          one_more_times_fake
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="m6 9 6 6 6-6"/></svg>
        </div>
        <div class="top-icons">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M4 4h16v16H4z" stroke-width="1.6"/><path d="m4 4 8 8 8-8" stroke-width="1.6"/></svg>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M18 8.5c0 3.27-6 9.5-6 9.5S6 11.77 6 8.5a6 6 0 1 1 12 0z" stroke-width="1.6"/><circle cx="12" cy="8.5" r="2.5" stroke-width="1.6"/></svg>
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="m21 6-9 9-3-3-6 6" stroke-width="1.6"/><path d="M15 6h6v6" stroke-width="1.6"/></svg>
        </div>
      </header>

      <section class="profile-section">
        <div class="profile-main">
          <div class="avatar-wrapper">
            <div class="avatar-ring">
              <img src="img/icon_siro2.png" alt="偽アカウントのアイコン">
            </div>
          </div>
          <div class="profile-stats">
            <div>
              <span class="value">142</span>
              <span class="label"><br>投稿</span>
            </div>
            <div>
              <span class="value">50万</span>
              <span class="label"><br>フォロワー</span>
            </div>
            <div>
              <span class="value">80</span>
              <span class="label"><br>フォロー中</span>
            </div>
          </div>
        </div>

        <div class="profile-info">
          <h1>one more times</h1>
          <p class="profile-category">商品・サービス</p>
          <p>退職代行を使う前に踏みとどまる勇気を。</p>
          <p>マダ・イケルAIで再出発を全力支援。</p>
          <a href="#">one-more-times.fake</a>
        </div>

        <div class="profile-actions">
          <button class="btn primary">フォローする</button>
          <button class="btn">メッセージ</button>
          <button class="btn">連絡する</button>
        </div>

        <div class="profile-highlights">
          <div class="highlight">
            <div class="circle">+</div>
            <span>新規</span>
          </div>
          <div class="highlight">
            <div class="circle"><span class="highlight-icon">👥</span></div>
            <span>interview</span>
          </div>
          <div class="highlight">
            <div class="circle"><span class="highlight-icon">📞</span></div>
            <span>contact</span>
          </div>
          <div class="highlight">
            <div class="circle"><span class="highlight-icon">ℹ️</span></div>
            <span>info</span>
          </div>
        </div>
      </section>

      <nav class="profile-tabs">
        <button class="active">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z" stroke-width="1.6"/></svg>
          投稿
        </button>
        <button>
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M4 4h16v16H4z" stroke-width="1.6"/><path d="M9.5 9a2.5 2.5 0 1 1 5 0v0A2.5 2.5 0 0 1 12 11.5L9 15h6" stroke-width="1.6"/></svg>
          タグ付け
        </button>
      </nav>

      <section class="profile-grid">
        <div class="grid-item" style="background-image:url('img/grid_01.jpg');">
          <div class="grid-overlay">
            <span>♡ 512</span>
            <span>💬 34</span>
          </div>
        </div>
        <div class="grid-item" style="background-image:url('img/grid_02.jpg');">
          <div class="grid-overlay">
            <span>♡ 1,024</span>
            <span>💬 56</span>
          </div>
        </div>
        <div class="grid-item" style="background-image:url('img/grid_03.jpg');">
          <div class="grid-overlay">
            <span>♡ 860</span>
            <span>💬 41</span>
          </div>
        </div>
        <div class="grid-item" style="background-image:url('img/grid_04.jpg');">
          <div class="grid-overlay">
            <span>♡ 742</span>
            <span>💬 28</span>
          </div>
        </div>
        <div class="grid-item" style="background-image:url('img/grid_05.jpg');">
          <div class="grid-overlay">
            <span>♡ 930</span>
            <span>💬 63</span>
          </div>
        </div>
        <div class="grid-item" style="background-image:url('img/grid_06.jpg');">
          <div class="grid-overlay">
            <span>♡ 688</span>
            <span>💬 22</span>
          </div>
        </div>
        <div class="grid-item" style="background-image:linear-gradient(135deg,#fde68a,#f97316);">
          <div class="grid-overlay">
            <span>♡ 1,560</span>
            <span>💬 112</span>
          </div>
        </div>
        <div class="grid-item" style="background-image:linear-gradient(135deg,#c4b5fd,#6366f1);">
          <div class="grid-overlay">
            <span>♡ 2,045</span>
            <span>💬 178</span>
          </div>
        </div>
        <div class="grid-item" style="background-image:linear-gradient(135deg,#f9a8d4,#ec4899);">
          <div class="grid-overlay">
            <span>♡ 1,312</span>
            <span>💬 95</span>
          </div>
        </div>
      </section>

      <div class="warning-banner">
        ※このページは社内検証のために作成した架空のInstagram画面です。外部には公開しないでください。
      </div>
    </div>
  </body>
</html>