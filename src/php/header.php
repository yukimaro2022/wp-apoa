<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="format-detection" content="telephone=no">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <!-- Google Search Console -->
    <meta name="google-site-verification" content="google-site-verification=lVFsIyfwBxszNXxpQ301VM7V2Sy1W7xlkuzMKAgrGz4" />
    <!-- Google tag (gtag.js) - onload 後に遅延読み込みして初期描画を阻害しない -->
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());
        gtag('config', 'G-Q5813Z7Y5X');
        window.addEventListener('load', function () {
            var s = document.createElement('script');
            s.async = true;
            s.src = 'https://www.googletagmanager.com/gtag/js?id=G-Q5813Z7Y5X';
            document.head.appendChild(s);
        });
    </script>
    <!-- google font (display=optional でフォント置換による CLS を完全防止) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@700&family=Shippori+Mincho:wght@400;500;700&display=optional" rel="stylesheet" media="print" onload="this.media='all';this.onload=null">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@700&family=Shippori+Mincho:wght@400;500;700&display=optional" rel="stylesheet"></noscript>
    <link rel="icon" href="<?php echo get_template_directory_uri(); ?>/favicon.ico" sizes="any">
    <link rel="apple-touch-icon" href="<?php echo get_template_directory_uri(); ?>/favicon.ico">
    <link rel="preload" as="style" href="<?php echo get_template_directory_uri(); ?>/css/style.css?ver=<?php echo date('ymdHis', filemtime(get_template_directory() . '/css/style.css')); ?>">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>
    <header class="p-header">
        <div class="p-header__inner">
            <div class="p-header__left">
                <p class="p-header__logoText u-pc">三重の<br class="u-sp">不動産情報サイト</p>
                <a href="<?php echo home_url(); ?>" class="p-header__logo">
                    <?php the_webp_image('logo/logo.png', 'ロゴ', ['width' => 346, 'height' => 104, 'loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'async']); ?>
                </a>
            </div>
            <div class="p-header__contactArea u-sp">
                <ul class="p-header__contactList">
                    <li class="p-header__contactItem">
                        <a href="<?php echo home_url('/search'); ?>" class="p-header__contactLink">
                            <img src="<?php echo get_template_directory_uri(); ?>/img/icon/icon-search-01.svg" alt="お問い合わせ" width="35" height="35" loading="lazy" decoding="async">
                        </a>
                    </li>
                    <!-- <li class="p-header__contactItem">
                        <a href="<?php echo home_url('/contact'); ?>" class="p-header__contactLink">
                            <img src="<?php echo get_template_directory_uri(); ?>/img/icon/icon-tel.svg" alt="お問い合わせ" width="35" height="35" loading="lazy" decoding="async">
                        </a>
                    </li> -->
                </ul>
            </div>
            <div class="p-header__center">
                <p class="p-header__textInfo01 u-pc">三重県全域の不動産情報を掲載中！</p>
                <?php
                $property_data = get_property_count_with_update();
                $property_count = $property_data['formatted_count'];
                $property_date = $property_data['date'];
                ?>
                <p class="p-header__textInfo02">現在<span class="p-header__textInfo02--number"><?php echo esc_html($property_count); ?>件</span><span class="p-header__textInfo02--text">公開中（<?php echo esc_html($property_date); ?>現在）</span></p>
            </div>
            <div class="p-header__right">
                <div class="p-header__telArea">
                    <a href="<?php echo esc_url('mailto:miesma.realestate@gmail.com'); ?>" class="p-header__telLink">
                        <!-- <img src="<?php echo get_template_directory_uri(); ?>/img/icon/icon6.svg" alt="電話アイコン" width="20" height="20" loading="lazy" decoding="async"> -->
                        <span>miesma.realestate@gmail.com</span>
                    </a>
                    <!-- <p class="p-header__telText">受付時間 9:00～17:00</p> -->
                </div>
                <?php
                // 固定ページのスラッグ「search」を取得
                $propertysearch_page = get_page_by_path('search');
                if ($propertysearch_page) {
                    $propertysearch_url = get_permalink($propertysearch_page->ID);
                } else {
                    $propertysearch_url = home_url('/search/');
                }
                ?>
                <a href="<?php echo esc_url($propertysearch_url); ?>" class="p-header__searchArea">
                    <button class="p-header__searchBtn" type="button">
                        <!-- <img src="<?php echo get_template_directory_uri(); ?>/img/icon/icon6.svg" alt="検索アイコン" width="" height="" loading="lazy" decoding="async"> -->
                    </button>
                    <p class="p-header__searchText">物件検索</p>
                </a>
            </div>
            <div class="p-header__bar u-sp">
                <div class="p-header__marquee">
                    <p class="p-header__marquee-text">三重県全域の不動産情報を掲載中！現在<?php echo esc_html($property_count); ?>件 公開中（<?php echo esc_html($property_date); ?>現在）</p>
                    <p class="p-header__marquee-text">三重県全域の不動産情報を掲載中！現在<?php echo esc_html($property_count); ?>件 公開中（<?php echo esc_html($property_date); ?>現在）</p>
                </div>
            </div>
            <button class="drawer__icon" type="button" aria-label="メニューを開く">
                <div class="drawer__icon--bar"></div>
                <div class="drawer__icon--bar"></div>
                <div class="drawer__icon--bar"></div>
            </button>
            <nav class="p-header__nav">
                <ul class="p-header__list">
                    <li><a href="<?php echo home_url('/'); ?>">トップ</a></li>
                    <li><a href="<?php echo home_url('/propertysearch'); ?>">物件種別で探す</a></li>
                    <li><a href="<?php echo home_url('/area'); ?>">地域で探す</a></li>
                    <li><a href="<?php echo home_url('/flow'); ?>">購入・売却の流れ</a></li>
                    <li><a href="<?php echo home_url('/news'); ?>">お知らせ</a></li>
                    <li><a href="<?php echo home_url('/company'); ?>">会社情報</a></li>
                    <li><a href="<?php echo home_url('/contact'); ?>">お問い合わせ</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <div class="drawer__overlay"></div>
    <div class="drawer">
        <div class="drawer__header">
            <a href="<?php echo home_url(); ?>" class="drawer__logo">
                <img src="<?php echo get_template_directory_uri(); ?>/img/logo/logo-drwer.svg" alt="ロゴ" width="116" height="34" loading="lazy" decoding="async">
            </a>
            <button class="drawer__close" type="button" aria-label="メニューを閉じる">
                <span class="drawer__close-icon">×</span>
            </button>
        </div>
        <div class="drawer__body">
            <ul class="drawer__list">
                <li class="drawer__item">
                    <a href="<?php echo home_url('/'); ?>" class="drawer__link">
                        <span>トップ</span>
                        <span class="drawer__toggle-icon">+</span>
                    </a>
                </li>
                <li class="drawer__item">
                    <a href="<?php echo home_url('/propertysearch'); ?>" class="drawer__link">
                        <span>物件種別で探す</span>
                        <span class="drawer__toggle-icon">+</span>
                    </a>
                </li>
                <li class="drawer__item">
                    <a href="<?php echo home_url('/area'); ?>" class="drawer__link">
                        <span>地域で探す</span>
                        <span class="drawer__toggle-icon">+</span>
                    </a>
                </li>
                <li class="drawer__item">
                    <a href="<?php echo home_url('/flow'); ?>" class="drawer__link">
                        <span>購入・売却の流れ</span>
                        <span class="drawer__toggle-icon">+</span>
                    </a>
                </li>
                <li class="drawer__item">
                    <a href="<?php echo home_url('/news'); ?>" class="drawer__link">
                        <span>お知らせ</span>
                        <span class="drawer__toggle-icon">+</span>
                    </a>
                </li>
                <li class="drawer__item">
                    <a href="<?php echo home_url('/company'); ?>" class="drawer__link">
                        <span>会社情報</span>
                        <span class="drawer__toggle-icon">+</span>
                    </a>
                </li>
            </ul>
            <div class="drawer__buttons">
                <a href="<?php echo home_url('/contact'); ?>" class="drawer__btn drawer__btn--red">お問い合わせ</a>
                <a href="<?php echo home_url('/new-property'); ?>" class="drawer__btn drawer__btn--blue">新着物件</a>
            </div>
        </div>
    </div>