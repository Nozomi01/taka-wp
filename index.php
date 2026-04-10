<?php get_header(); ?>

<main>
    <section class="notfound-section" style="text-align:center;padding:60px 20px;">
        <div class="notfound-wrap" style="max-width:600px;margin:0 auto;">
            <div class="notfound-image" style="margin-bottom:35px;">
                <svg width="180" height="180" viewBox="0 0 180 180" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="404 Not Found">
                    <circle cx="90" cy="90" r="90" fill="#e8f3fb" />
                    <text x="50%" y="55%" text-anchor="middle" fill="#1e8ddd" font-family="'Noto Serif JP', serif" font-size="56" dy=".35em">404</text>
                </svg>
            </div>
            <h1 class="notfound-title" style="font-size:3rem;color:#1e8ddd;margin-bottom:16px;line-height:1;font-family:'Noto Serif JP', serif;">お探しのページは<br>見つかりません</h1>
            <p style="font-size:1.15rem;color:#666;margin-bottom:34px;">
                申し訳ありません。<br>
                指定されたページ（URL）は移動、削除されたか、現在利用できません。
            </p>
            <a href="<?php echo esc_url(home_url('/')); ?>" style="display:inline-block;padding:12px 34px;background:#1e8ddd;color:#fff;font-size:1.2rem;border-radius:48px;text-decoration:none;border:none !important;">
                トップページに戻る
            </a>
            <div style="margin-top:36px;">
                <a href="<?php echo esc_url(home_url('/')); ?>contact" style="margin:6px 0;display:inline-block;padding:8px 24px;background:#e8f3fb;color:#1e8ddd;border-radius:24px;text-decoration:none;border:none !important;">
                    お問い合わせページへ
                </a>
            </div>
        </div>
        <div style="margin-top:60px;">
            <img src="<?php echo get_template_directory_uri(); ?>/img/404_yajirushi.svg" alt="" style="width:80px;opacity:0.7;filter: drop-shadow(0 0 8px #1e8ddd33);">
        </div>
    </section>
</main>

<?php get_footer(); ?>