<?php
/*
Template Name: top
*/
?>
<?php get_header(); ?>
<main>
    <section class="p-top">
        <div class="p-top__inner l-inner">
            <div class="p-top__wrapper">
                <div class="p-top__left p-card">
                    <h2 class="p-card__ttl --01 p-title">買う</h2>
                    <div class="p-card__wrapper">
                        <!-- デスクトップ表示用（768px以上） -->
                        <ul class="p-card__items p-card__items--desktop u-pc">
                            <li class="p-card__item --01 js-mansion-hover">
                                <div class="p-card__link">
                                    <figure>
                                        <img
                                            src="<?php echo esc_url(get_template_directory_uri() . '/img/icon/icon-red01.svg'); ?>"
                                            alt="アイコン"
                                            width="60"
                                            height="40"
                                            loading="lazy"
                                            decoding="async">
                                    </figure>
                                </div>
                                <!-- マンション選択メニュー -->
                                <div class="p-card__mansion-menu js-mansion-menu">
                                    <button class="p-card__mansion-menu-close js-mansion-menu-close" type="button">× 閉じる</button>
                                    <div class="p-card__mansion-menu-header">
                                        <figure class="p-card__mansion-menu-icon">
                                            <img
                                                src="<?php echo esc_url(get_template_directory_uri() . '/img/icon/icon-mansion.svg'); ?>"
                                                alt="マンション"
                                                width="60"
                                                height="40"
                                                loading="lazy"
                                                decoding="async">
                                        </figure>
                                        <h3 class="p-card__mansion-menu-title">マンション</h3>
                                    </div>
                                    <div class="p-card__mansion-menu-buttons">
                                        <a href="<?php echo esc_url(add_query_arg('land-category', 'new-mansion', get_post_type_archive_link('property'))); ?>" class="p-card__mansion-menu-btn">
                                            新築マンション
                                        </a>
                                        <a href="<?php echo esc_url(add_query_arg('land-category', 'resale-mansion', get_post_type_archive_link('property'))); ?>" class="p-card__mansion-menu-btn">
                                            中古マンション
                                        </a>
                                        <a href="<?php echo esc_url(add_query_arg('land-category', 'reform', get_post_type_archive_link('property'))); ?>" class="p-card__mansion-menu-btn">
                                            リフォーム
                                        </a>
                                    </div>
                                </div>
                            </li>
                            <li class="p-card__item --02 js-house-hover">
                                <div class="p-card__link">
                                    <figure>
                                        <img
                                            src="<?php echo esc_url(get_template_directory_uri() . '/img/icon/icon-red02.svg'); ?>"
                                            alt="アイコン"
                                            width="60"
                                            height="40"
                                            loading="lazy"
                                            decoding="async">
                                    </figure>
                                </div>
                                <!-- 一戸建て選択メニュー -->
                                <div class="p-card__mansion-menu js-house-menu">
                                    <button class="p-card__mansion-menu-close js-house-menu-close" type="button">× 閉じる</button>
                                    <div class="p-card__mansion-menu-header">
                                        <figure class="p-card__mansion-menu-icon">
                                            <img
                                                src="<?php echo esc_url(get_template_directory_uri() . '/img/icon/icon-red02.svg'); ?>"
                                                alt="一戸建て"
                                                width="60"
                                                height="40"
                                                loading="lazy"
                                                decoding="async">
                                        </figure>
                                        <h3 class="p-card__mansion-menu-title">一戸建て</h3>
                                    </div>
                                    <div class="p-card__mansion-menu-buttons">
                                        <a href="<?php echo esc_url(add_query_arg('land-category', 'new-house', get_post_type_archive_link('property'))); ?>" class="p-card__mansion-menu-btn">
                                            新築一戸建て
                                        </a>
                                        <a href="<?php echo esc_url(add_query_arg('land-category', 'resale-house', get_post_type_archive_link('property'))); ?>" class="p-card__mansion-menu-btn">
                                            中古一戸建て
                                        </a>
                                        <a href="<?php echo esc_url(add_query_arg('land-category', 'reform-house', get_post_type_archive_link('property'))); ?>" class="p-card__mansion-menu-btn">
                                            リフォーム
                                        </a>
                                    </div>
                                </div>
                            </li>
                            <li class="p-card__item">
                                <a href="<?php echo esc_url(add_query_arg('land-category', 'land-for-sale', get_post_type_archive_link('property'))); ?>" class="p-card__link">
                                    <figure>
                                        <img src="<?php echo get_template_directory_uri(); ?>/img/icon/icon-red03.svg" alt=" アイコン" width="60" height="40" loading="lazy" decoding="async">
                                    </figure>
                                </a>
                            </li>
                            <li class="p-card__item">
                                <a href="<?php echo esc_url(add_query_arg('land-category', 'store', get_post_type_archive_link('property'))); ?>" class="p-card__link">
                                    <figure>
                                        <img src="<?php echo get_template_directory_uri(); ?>/img/icon/icon-red04.svg" alt=" アイコン" width="60" height="40" loading="lazy" decoding="async">
                                    </figure>
                                </a>
                            </li>
                            <li class="p-card__item">
                                <a href="<?php echo esc_url(add_query_arg('land-category', 'office', get_post_type_archive_link('property'))); ?>" class="p-card__link">
                                    <figure>
                                        <img src="<?php echo get_template_directory_uri(); ?>/img/icon/icon-red05.svg" alt=" アイコン" width="60" height="40" loading="lazy" decoding="async">
                                    </figure>
                                </a>
                            </li>
                            <li class="p-card__item">
                                <a href="<?php echo esc_url(add_query_arg('land-category', 'bill-et-al', get_post_type_archive_link('property'))); ?>" class="p-card__link">
                                    <figure>
                                        <img src="<?php echo get_template_directory_uri(); ?>/img/icon/icon-red06.svg" alt=" アイコン" width="60" height="40" loading="lazy" decoding="async">
                                    </figure>
                                </a>
                            </li>
                            <li class="p-card__item">
                                <a href="<?php echo esc_url(add_query_arg('land-category', 'factory', get_post_type_archive_link('property'))); ?>" class="p-card__link">
                                    <figure>
                                        <img src="<?php echo get_template_directory_uri(); ?>/img/icon/icon-red07.svg" alt=" アイコン" width="60" height="40" loading="lazy" decoding="async">
                                    </figure>
                                </a>
                            </li>
                        </ul>
                        <!-- モバイル表示用Swiper（767px以下） -->
                        <div class="p-card__swiper-container">
                            <div class="swiper p-card__swiper js-card-swiper">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide">
                                        <div class="p-card__item --01 js-mansion-hover">
                                            <div class="p-card__link">
                                                <figure>
                                                    <img
                                                        src="<?php echo esc_url(get_template_directory_uri() . '/img/icon/icon-red01.svg'); ?>"
                                                        alt="マンション"
                                                        width="60"
                                                        height="40"
                                                        loading="lazy"
                                                        decoding="async">
                                            </div>
                                            <!-- マンション選択メニュー -->
                                            <div class="p-card__mansion-menu js-mansion-menu">
                                                <button class="p-card__mansion-menu-close js-mansion-menu-close" type="button">× 閉じる</button>
                                                <div class="p-card__mansion-menu-header">
                                                    <figure class="p-card__mansion-menu-icon">
                                                        <img
                                                            src="<?php echo esc_url(get_template_directory_uri() . '/img/icon/icon-mansion.svg'); ?>"
                                                            alt="マンション"
                                                            width="60"
                                                            height="40"
                                                            loading="lazy"
                                                            decoding="async">
                                                    </figure>
                                                    <h3 class="p-card__mansion-menu-title">マンション</h3>
                                                </div>
                                                <div class="p-card__mansion-menu-buttons">
                                                    <a href="<?php echo esc_url(add_query_arg('land-category', 'new-mansion', get_post_type_archive_link('property'))); ?>" class="p-card__mansion-menu-btn">
                                                        新築マンション
                                                    </a>
                                                    <a href="<?php echo esc_url(add_query_arg('land-category', 'resale-mansion', get_post_type_archive_link('property'))); ?>" class="p-card__mansion-menu-btn">
                                                        中古マンション
                                                    </a>
                                                    <a href="<?php echo esc_url(add_query_arg('land-category', 'reform', get_post_type_archive_link('property'))); ?>" class="p-card__mansion-menu-btn">
                                                        リフォーム
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="p-card__item --02 js-house-hover">
                                            <div class="p-card__link">
                                                <figure>
                                                    <img
                                                        src="<?php echo esc_url(get_template_directory_uri() . '/img/icon/icon-red02.svg'); ?>"
                                                        alt="一戸建て"
                                                        width="60"
                                                        height="40"
                                                        loading="lazy"
                                                        decoding="async">
                                                </figure>
                                            </div>
                                            <!-- 一戸建て選択メニュー -->
                                            <div class="p-card__mansion-menu js-house-menu">
                                                <button class="p-card__mansion-menu-close js-house-menu-close" type="button">× 閉じる</button>
                                                <div class="p-card__mansion-menu-header">
                                                    <figure class="p-card__mansion-menu-icon">
                                                        <img
                                                            src="<?php echo esc_url(get_template_directory_uri() . '/img/icon/icon-red02.svg'); ?>"
                                                            alt="一戸建て"
                                                            width="60"
                                                            height="40"
                                                            loading="lazy"
                                                            decoding="async">
                                                    </figure>
                                                    <h3 class="p-card__mansion-menu-title">一戸建て</h3>
                                                </div>
                                                <div class="p-card__mansion-menu-buttons">
                                                    <a href="<?php echo esc_url(add_query_arg('land-category', 'new-house', get_post_type_archive_link('property'))); ?>" class="p-card__mansion-menu-btn">
                                                        新築一戸建て
                                                    </a>
                                                    <a href="<?php echo esc_url(add_query_arg('land-category', 'resale-house', get_post_type_archive_link('property'))); ?>" class="p-card__mansion-menu-btn">
                                                        中古一戸建て
                                                    </a>
                                                    <a href="<?php echo esc_url(add_query_arg('land-category', 'reform-house', get_post_type_archive_link('property'))); ?>" class="p-card__mansion-menu-btn">
                                                        リフォーム
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="p-card__item">
                                            <a href="<?php echo esc_url(add_query_arg('land-category', 'land-for-sale', get_post_type_archive_link('property'))); ?>" class="p-card__link">
                                                <figure>
                                                    <img src="<?php echo get_template_directory_uri(); ?>/img/icon/icon-red03.svg" alt="売土地" width="60" height="40" loading="lazy" decoding="async">
                                                </figure>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="p-card__item">
                                            <a href="<?php echo esc_url(add_query_arg('land-category', 'store', get_post_type_archive_link('property'))); ?>" class="p-card__link">
                                                <figure>
                                                    <img src="<?php echo get_template_directory_uri(); ?>/img/icon/icon-red04.svg" alt="店舗" width="60" height="40" loading="lazy" decoding="async">
                                                </figure>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="p-card__item">
                                            <a href="<?php echo esc_url(add_query_arg('land-category', 'office', get_post_type_archive_link('property'))); ?>" class="p-card__link">
                                                <figure>
                                                    <img src="<?php echo get_template_directory_uri(); ?>/img/icon/icon-red05.svg" alt="事務所" width="60" height="40" loading="lazy" decoding="async">
                                                </figure>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="p-card__item">
                                            <a href="<?php echo esc_url(add_query_arg('land-category', 'bill-et-al', get_post_type_archive_link('property'))); ?>" class="p-card__link">
                                                <figure>
                                                    <img src="<?php echo get_template_directory_uri(); ?>/img/icon/icon-red06.svg" alt="ビル他" width="60" height="40" loading="lazy" decoding="async">
                                                </figure>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="p-card__item">
                                            <a href="<?php echo esc_url(add_query_arg('land-category', 'factory', get_post_type_archive_link('property'))); ?>" class="p-card__link">
                                                <figure>
                                                    <img src="<?php echo get_template_directory_uri(); ?>/img/icon/icon-red07.svg" alt="倉庫工場" width="60" height="40" loading="lazy" decoding="async">
                                                </figure>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="p-card__swiper-nav">
                                    <div class="p-card__swiper-progress">
                                        <div class="p-card__swiper-progress-bar"></div>
                                    </div>
                                    <div class="p-card__swiper-buttons">
                                        <button class="p-card__swiper-button-prev" type="button" aria-label="前へ">
                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/img/icon/icon-but-left.svg'); ?>" alt="前へ" width="24" height="24" loading="lazy" decoding="async">
                                        </button>
                                        <button class="p-card__swiper-button-next" type="button" aria-label="次へ">
                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/img/icon/icon-but-right.svg'); ?>" alt="次へ" width="24" height="24" loading="lazy" decoding="async">
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="p-top__right p-card">
                    <h2 class="p-card__ttl --02 p-title">借りる</h2>
                    <div class="p-card__wrapper">
                        <!-- デスクトップ表示用（768px以上） -->
                        <ul class="p-card__items --02 p-card__items--desktop u-pc">
                            <li class="p-card__item">
                                <a href="<?php echo esc_url(add_query_arg('land-category', 'rental', get_post_type_archive_link('property'))); ?>" class="p-card__link">
                                    <figure>
                                        <img src="<?php echo get_template_directory_uri(); ?>/img/icon/icon-black01.svg" alt=" アイコン" width="60" height="40" loading="lazy" decoding="async">
                                    </figure>
                                </a>
                            </li>
                            <li class="p-card__item">
                                <a href="<?php echo esc_url(add_query_arg('land-category', 'rental-store', get_post_type_archive_link('property'))); ?>" class="p-card__link">
                                    <figure>
                                        <img src="<?php echo get_template_directory_uri(); ?>/img/icon/icon-black02.svg" alt=" アイコン" width="60" height="40" loading="lazy" decoding="async">
                                    </figure>
                                </a>
                            </li>
                            <li class="p-card__item">
                                <a href="<?php echo esc_url(add_query_arg('land-category', 'rental-office', get_post_type_archive_link('property'))); ?>" class="p-card__link">
                                    <figure>
                                        <img src="<?php echo get_template_directory_uri(); ?>/img/icon/icon-balck03.svg" alt=" アイコン" width="60" height="40" loading="lazy" decoding="async">
                                    </figure>
                                </a>
                            </li>
                            <li class="p-card__item">
                                <a href="<?php echo esc_url(add_query_arg('land-category', 'leased-land', get_post_type_archive_link('property'))); ?>" class="p-card__link">
                                    <figure>
                                        <img src="<?php echo get_template_directory_uri(); ?>/img/icon/icon-black04.svg" alt=" アイコン" width="60" height="40" loading="lazy" decoding="async">
                                    </figure>
                                </a>
                            </li>
                            <li class="p-card__item">
                                <a href="<?php echo esc_url(add_query_arg('land-category', 'rental-parking-lot', get_post_type_archive_link('property'))); ?>" class="p-card__link">
                                    <figure>
                                        <img src="<?php echo get_template_directory_uri(); ?>/img/icon/icon-black05.svg" alt=" アイコン" width="60" height="40" loading="lazy" decoding="async">
                                    </figure>
                                </a>
                            </li>
                            <li class="p-card__item">
                                <a href="<?php echo esc_url(add_query_arg('land-category', 'rental-warehouse', get_post_type_archive_link('property'))); ?>" class="p-card__link">
                                    <figure>
                                        <img src="<?php echo get_template_directory_uri(); ?>/img/icon/icon-black06.svg" alt=" アイコン" width="60" height="40" loading="lazy" decoding="async">
                                    </figure>
                                </a>
                            </li>
                            <li class="p-card__item">
                                <a href="<?php echo esc_url(add_query_arg('land-category', 'rental-building', get_post_type_archive_link('property'))); ?>" class="p-card__link">
                                    <figure>
                                        <img src="<?php echo get_template_directory_uri(); ?>/img/icon/icon-black07.svg" alt=" アイコン" width="60" height="40" loading="lazy" decoding="async">
                                    </figure>
                                </a>
                            </li>
                        </ul>
                        <!-- モバイル表示用Swiper（767px以下） -->
                        <div class="p-card__swiper-container">
                            <div class="swiper p-card__swiper js-card-swiper-rental">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide">
                                        <div class="p-card__item">
                                            <a href="<?php echo esc_url(add_query_arg('land-category', 'rental', get_post_type_archive_link('property'))); ?>" class="p-card__link">
                                                <figure>
                                                    <img src="<?php echo get_template_directory_uri(); ?>/img/icon/icon-black01.svg" alt="賃貸" width="60" height="40" loading="lazy" decoding="async">
                                                </figure>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="p-card__item">
                                            <a href="<?php echo esc_url(add_query_arg('land-category', 'rental-store', get_post_type_archive_link('property'))); ?>" class="p-card__link">
                                                <figure>
                                                    <img src="<?php echo get_template_directory_uri(); ?>/img/icon/icon-black02.svg" alt="賃貸店舗" width="60" height="40" loading="lazy" decoding="async">
                                                </figure>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="p-card__item">
                                            <a href="<?php echo esc_url(add_query_arg('land-category', 'rental-office', get_post_type_archive_link('property'))); ?>" class="p-card__link">
                                                <figure>
                                                    <img src="<?php echo get_template_directory_uri(); ?>/img/icon/icon-balck03.svg" alt="賃貸事務所" width="60" height="40" loading="lazy" decoding="async">
                                                </figure>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="p-card__item">
                                            <a href="<?php echo esc_url(add_query_arg('land-category', 'leased-land', get_post_type_archive_link('property'))); ?>" class="p-card__link">
                                                <figure>
                                                    <img src="<?php echo get_template_directory_uri(); ?>/img/icon/icon-black04.svg" alt="賃貸地" width="60" height="40" loading="lazy" decoding="async">
                                                </figure>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="p-card__item">
                                            <a href="<?php echo esc_url(add_query_arg('land-category', 'rental-parking-lot', get_post_type_archive_link('property'))); ?>" class="p-card__link">
                                                <figure>
                                                    <img src="<?php echo get_template_directory_uri(); ?>/img/icon/icon-black05.svg" alt="賃貸駐車場" width="60" height="40" loading="lazy" decoding="async">
                                                </figure>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="p-card__item">
                                            <a href="<?php echo esc_url(add_query_arg('land-category', 'rental-warehouse', get_post_type_archive_link('property'))); ?>" class="p-card__link">
                                                <figure>
                                                    <img src="<?php echo get_template_directory_uri(); ?>/img/icon/icon-black06.svg" alt="賃貸倉庫" width="60" height="40" loading="lazy" decoding="async">
                                                </figure>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="swiper-slide">
                                        <div class="p-card__item">
                                            <a href="<?php echo esc_url(add_query_arg('land-category', 'rental-building', get_post_type_archive_link('property'))); ?>" class="p-card__link">
                                                <figure>
                                                    <img src="<?php echo get_template_directory_uri(); ?>/img/icon/icon-black07.svg" alt="賃貸ビル" width="60" height="40" loading="lazy" decoding="async">
                                                </figure>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="p-card__swiper-nav">
                                    <div class="p-card__swiper-progress">
                                        <div class="p-card__swiper-progress-bar p-card__swiper-progress-bar--rental"></div>
                                    </div>
                                    <div class="p-card__swiper-buttons">
                                        <button class="p-card__swiper-button-prev p-card__swiper-button-prev--rental --02" type="button" aria-label="前へ">
                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/img/icon/icon-btn-prev-black.svg'); ?>" alt="前へ" width="24" height="24" loading="lazy" decoding="async">
                                        </button>
                                        <button class="p-card__swiper-button-next p-card__swiper-button-next--rental --02" type="button" aria-label="次へ">
                                            <img src="<?php echo esc_url(get_template_directory_uri() . '/img/icon/icon-btn-next-black.svg'); ?>" alt="次へ" width="24" height="24" loading="lazy" decoding="async">
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="p-top__textArea">
                <p class="p-top__text01">MIESMAは大家さんの<span>仲介手数料が0円♪</span></p>
                <p class="p-top__text02"><a href="<?php echo esc_url(home_url('/search')); ?>">物件検索</a></p>
            </div>
        </div>
    </section>
    <section class="p-searchArea">
        <div class="p-searchArea__inner l-inner">
            <div class="p-searchArea__wrapper">
                <h2 class="p-searchArea__ttl">その他の方法で物件を探す</h2>
                <ul class="p-searchArea__items">
                    <li class="p-searchArea__item">
                        <?php
                        // 固定ページのスラッグ「area」を取得
                        $area_page = get_page_by_path('area');
                        if ($area_page) {
                            $area_link = get_permalink($area_page->ID);
                        } else {
                            $area_link = home_url('/area/');
                        }
                        ?>
                        <a href="<?php echo esc_url($area_link); ?>" class="p-searchArea__link --01">
                            <span class="p-searchArea__linkText">エリアから探す</span>
                        </a>
                    </li>
                    <li class="p-searchArea__item">
                        <?php
                        // 固定ページのスラッグ「area」を取得
                        $area_page = get_page_by_path('area');
                        if ($area_page) {
                            $area_link = get_permalink($area_page->ID);
                        } else {
                            $area_link = home_url('/area/');
                        }
                        // #js-scrollアンカー（route.phpの「路線で探す」セクション）を追加
                        $area_link = $area_link . '#js-scroll';
                        ?>
                        <a href="<?php echo esc_url($area_link); ?>" class="p-searchArea__link --02">
                            <span class="p-searchArea__linkText">沿線・駅から探す</span>
                        </a>
                    </li>
                    <li class="p-searchArea__item">
                        <?php
                        // 固定ページのスラッグ「area」を取得し、route.phpの小学校区タブへ
                        $propertysearch_page = get_page_by_path('area');
                        if ($propertysearch_page) {
                            $propertysearch_link = get_permalink($propertysearch_page->ID);
                        } else {
                            $propertysearch_link = home_url('/area/');
                        }
                        // #js-scroll-school: route-filter.jsがschoolタブを起動しスクロールする
                        $propertysearch_link = $propertysearch_link . '#js-scroll-school';
                        ?>
                        <a href="<?php echo esc_url($propertysearch_link); ?>" class="p-searchArea__link --03">
                            <span class="p-searchArea__linkText">小学校区で探す</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </section>
    <div class="p-property">
        <div class="p-property__inner l-inner">
            <div class="p-property__wrapper">
                <h2 class="p-property__ttl p-ttl --01">おすすめ物件<span>PICK UP</span></h2>
                <div class="p-property__search">
                    <!-- <form action="" method="get">
                        <div class="p-property__search__item">
                            <label for="property-type">種別:</label>
                            <select id="property-type" name="property_type" class="js-property-type">
                                <option value="">すべて</option>
                                <?php
                                // 種別のタクソノミーを取得
                                $terms = get_terms(array(
                                    'taxonomy' => 'land-category',
                                    'hide_empty' => false,
                                ));
                                if (!empty($terms) && !is_wp_error($terms)) {
                                    $selected_type = isset($_GET['property_type']) ? $_GET['property_type'] : '';
                                    foreach ($terms as $term) {
                                        $selected = ($selected_type == $term->slug) ? 'selected' : '';
                                        echo '<option value="' . esc_attr($term->slug) . '" ' . $selected . '>' . esc_html($term->name) . '</option>';
                                    }
                                }
                                ?>
                            </select>
                        </div>
                    </form> -->
                </div>
            </div>
            <div class="p-property__contents">
                <div class="p-property__swiper-container">
                    <div class="swiper p-property__swiper js-property-swiper">
                        <div class="swiper-wrapper p-property__swiper-wrapper">
                            <?php
                            // カスタム投稿タイプ「property」を取得
                            $property_type = isset($_GET['property_type']) ? $_GET['property_type'] : '';
                            $args = array(
                                'post_type' => 'property',
                                'posts_per_page' => -1, // すべて取得
                                'post_status' => 'publish',
                                'orderby' => 'date',
                                'order' => 'DESC',
                            );

                            // 種別でフィルタリング
                            if (!empty($property_type)) {
                                $args['tax_query'] = array(
                                    array(
                                        'taxonomy' => 'land-category',
                                        'field' => 'slug',
                                        'terms' => $property_type,
                                    ),
                                );
                            }

                            $property_query = new WP_Query($args);

                            if ($property_query->have_posts()) :
                                $property_slide_index = 0;
                                while ($property_query->have_posts()) : $property_query->the_post();
                                    // ACFフィールドを取得
                                    $area = get_field('field-area');
                                    $price = get_field('area-price');

                                    // アイキャッチ画像を取得
                                    $thumbnail_id = get_post_thumbnail_id();
                                    $thumbnail_url = '';
                                    $thumbnail_srcset = '';
                                    $thumbnail_sizes = '';
                                    if ($thumbnail_id) {
                                        $thumbnail_url = wp_get_attachment_image_url($thumbnail_id, 'medium');
                                        $thumbnail_srcset = wp_get_attachment_image_srcset($thumbnail_id, 'medium');
                                        $thumbnail_sizes = wp_get_attachment_image_sizes($thumbnail_id, 'medium');
                                    } else {
                                        $thumbnail_url = get_template_directory_uri() . '/img/ts-img1.jpg'; // デフォルト画像
                                    }

                                    // 種別（タクソノミー）を取得
                                    $land_categories = get_the_terms(get_the_ID(), 'land-category');
                                    $type_name = '';
                                    if (!empty($land_categories) && !is_wp_error($land_categories)) {
                                        $type_name = $land_categories[0]->name;
                                    }

                                    // 更新日を取得
                                    $update_date = get_the_modified_date('Y.m.d');

                                    // property_conditions タクソノミーから info-new / info-buy をチェック
                                    $property_conditions = get_the_terms(get_the_ID(), 'property_conditions');
                                    $has_info_new = false;
                                    $has_info_buy = false;
                                    if (!empty($property_conditions) && !is_wp_error($property_conditions)) {
                                        foreach ($property_conditions as $condition) {
                                            if ($condition->slug === 'info-new') {
                                                $has_info_new = true;
                                            }
                                            if ($condition->slug === 'info-buy') {
                                                $has_info_buy = true;
                                            }
                                        }
                                    }
                            ?>
                                    <div class="swiper-slide p-property__swiper-slide">
                                        <?php if ($has_info_new) : ?>
                                            <span class="p-property__badge p-property__badge--new">new</span>
                                        <?php elseif ($has_info_buy) : ?>
                                            <span class="p-property__badge p-property__badge--buy">売却済み</span>
                                        <?php endif; ?>
                                        <a href="<?php the_permalink(); ?>">
                                            <figure>
                                                <?php
                                                $is_first_property_slide = ($property_slide_index === 0);
                                                $slide_loading = $is_first_property_slide ? 'eager' : 'lazy';
                                                $slide_fetchpriority = $is_first_property_slide ? ' fetchpriority="high"' : '';
                                                ?>
                                                <img src="<?php echo esc_url($thumbnail_url); ?>"<?php if ($thumbnail_srcset) : ?> srcset="<?php echo esc_attr($thumbnail_srcset); ?>" sizes="<?php echo esc_attr($thumbnail_sizes); ?>"<?php endif; ?> alt="<?php the_title(); ?>" width="300" height="200" loading="<?php echo $slide_loading; ?>"<?php echo $slide_fetchpriority; ?> decoding="async">
                                                <?php $property_slide_index++; ?>
                                            </figure>
                                            <div class="p-property__body">
                                                <?php if ($type_name) : ?>
                                                    <p class="p-property__tag"><?php echo esc_html($type_name); ?></p>
                                                    <?php if ($area) : ?>
                                                        <p class="p-property__text"><?php echo esc_html(mb_strlen($area) > 50 ? mb_substr($area, 0, 50) . '...' : $area); ?></p>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                                <?php if ($price) : ?>
                                                    <p class="p-property__price"><?php echo esc_html(number_format((float) $price)); ?><span>万円</span></p>
                                                <?php endif; ?>
                                                <time class="p-property__date">更新日：<?php echo esc_html($update_date); ?></time>
                                            </div>
                                        </a>
                                    </div>
                                <?php
                                endwhile;
                            else :
                                ?>
                                <div class="swiper-slide p-property__swiper-slide">
                                    <p>物件が見つかりませんでした。</p>
                                </div>
                            <?php
                            endif;
                            wp_reset_postdata();
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="p-selectArea">
        <div class="p-selectArea__inner l-inner">
            <div class="p-selectArea__wrapper">
                <h2 class="p-selectArea__ttl"></h2>
                <span class="p-selectArea__span"></span>
            </div>
        </div>
    </div>
    <section class="p-select">
        <div class="p-select__inner l-inner">
            <div class="p-select__wrapper">
                <h2 class="p-flow__ttl p-ttl --02">こだわり条件から探す<span>FEATURE SEARCH</span></h2>
                <ul class="p-select__items">
                    <?php
                    // 親ターム「commitment」を取得
                    $parent_term = get_term_by('slug', 'commitment', 'conditions');

                    if ($parent_term && !is_wp_error($parent_term)) {
                        // 親タームの子タームを取得
                        $child_terms = get_terms(array(
                            'taxonomy' => 'conditions',
                            'parent' => $parent_term->term_id,
                            'hide_empty' => false,
                        ));

                        if (!empty($child_terms) && !is_wp_error($child_terms)) {
                            foreach ($child_terms as $term) {
                                // archive-property.phpへのリンクを生成（conditionsパラメータ付き）
                                $archive_link = add_query_arg('conditions', $term->slug, get_post_type_archive_link('property'));
                    ?>
                                <li class="p-select__item">
                                    <a href="<?php echo esc_url($archive_link); ?>" class="p-select__link">
                                        <?php echo esc_html($term->name); ?>
                                    </a>
                                </li>
                    <?php
                            }
                        }
                    }
                    ?>
                </ul>
            </div>
        </div>
    </section>
    <?php get_template_part('template-parts/flow-section'); ?>
    <section class="p-info">
        <div class="p-info__inner l-inner">
            <div class="p-info__left">
                <h2 class="p-info__ttl">新着情報<span class="p-info__ttlSub --01">NOTICE</span></h2>
                <div class="p-info__wrapper p-news">
                    <div class="p-news__wrapper">
                        <ul class="p-news__items">
                            <?php
                            // カテゴリースラッグ「category-news」の投稿を3件取得
                            $news_args = array(
                                'post_type' => 'post',
                                'category_name' => 'category-news',
                                'posts_per_page' => 3,
                                'orderby' => 'modified',
                                'order' => 'DESC',
                            );
                            $news_query = new WP_Query($news_args);
                            if ($news_query->have_posts()) :
                                while ($news_query->have_posts()) : $news_query->the_post();
                            ?>
                                    <li class="p-news__item">
                                        <a href="<?php the_permalink(); ?>">
                                            <time class="p-news__date"><?php echo get_the_modified_date('Y.m.d'); ?></time>
                                            <p class="p-news__title"><?php the_title(); ?></p>
                                        </a>
                                    </li>
                            <?php
                                endwhile;
                                wp_reset_postdata();
                            endif;
                            ?>
                        </ul>
                        <div class="p-info__btn p-btn --black">
                            <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>" class="btn__link">
                                <span>お知らせ一覧</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="p-info__right">
                <h2 class="p-info__ttl">コラム<span>COLUMN</span></h2>
                <div class="p-info__wrapper p-column">
                    <ul class="p-column__items">
                        <?php
                        // カスタム投稿「blog_cat」を2件取得
                        $blog_args = array(
                            'post_type' => 'blog_cat',
                            'posts_per_page' => 2,
                            'orderby' => 'date',
                            'order' => 'DESC',
                        );
                        $blog_query = new WP_Query($blog_args);
                        if ($blog_query->have_posts()) :
                            while ($blog_query->have_posts()) : $blog_query->the_post();
                        ?>
                                <li class="p-column__item">
                                    <a href="<?php the_permalink(); ?>">
                                        <figure>
                                            <?php
                                            if (has_post_thumbnail()) {
                                                $thumbnail_id = get_post_thumbnail_id();
                                                $thumbnail_url = wp_get_attachment_image_src($thumbnail_id, 'medium');
                                                if ($thumbnail_url) {
                                                    echo '<img src="' . esc_url($thumbnail_url[0]) . '" alt="' . esc_attr(get_the_title()) . '" width="' . esc_attr($thumbnail_url[1]) . '" height="' . esc_attr($thumbnail_url[2]) . '" loading="lazy" decoding="async">';
                                                } else {
                                                    the_post_thumbnail('medium', array('loading' => 'lazy', 'decoding' => 'async'));
                                                }
                                            } else {
                                                echo '<img src="' . esc_url(get_template_directory_uri()) . '/img/column1.jpg" alt="' . esc_attr(get_the_title()) . '" width="120" height="120" loading="lazy" decoding="async">';
                                            }
                                            ?>
                                        </figure>
                                        <!-- <div class="p-column__body"> -->
                                        <h3 class="p-column__ttl"><?php the_title(); ?></h3>
                                        <p class="p-column__text"><?php
                                                                    if (has_excerpt()) {
                                                                        echo wp_trim_words(get_the_excerpt(), 20, '...');
                                                                    } else {
                                                                        echo wp_trim_words(get_the_content(), 20, '...');
                                                                    }
                                                                    ?></p>
                                        <!-- </div> -->
                                    </a>
                                </li>
                            <?php
                            endwhile;
                            wp_reset_postdata();
                        else :
                            ?>
                            <li class="p-column__item">
                                <p>記事がありません。</p>
                            </li>
                        <?php
                        endif;
                        ?>
                    </ul>
                    <div class="p-info__btn p-btn --red">
                        <a href="<?php echo esc_url(get_post_type_archive_link('blog_cat')); ?>" class="p-btn__link">
                            <span>コラム一覧</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="p-introduce">
        <div class="p-introduce__inner l-inner">
            <div class="p-introduce__wrapper">
                <h2 class="p-introduce__ttl"><span>大家様に朗報！</span><br>仲介手数料が0円</h2>
                <span class="p-introduce__span">MERIT</span>
            </div>
            <div class="p-introduce__content">
                <ul class="p-introduce__items">
                    <li class="p-introduce__item">
                        <span class="p-introduce__label">MERIT 01</span>
                        <figure>
                            <?php the_webp_image('top-img1.png', '住宅模型', ['width' => 300, 'height' => 200, 'loading' => 'lazy', 'decoding' => 'async']); ?>
                        </figure>
                        <div class="p-introduce__body">
                            <h4 class="p-introduce__ttlA4">業界の常識を覆すメリット</h4>
                            <p class="p-introduce__text">一般の方へは公開できない、未公開物件情報が検索できます。豊富な物件情報の中から、ご希望にあった物件がみつけられます！</p>
                        </div>
                    </li>
                    <li class="p-introduce__item">
                        <span class="p-introduce__label">MERIT 02</span>
                        <figure>
                            <?php the_webp_image('top-img2.png', 'セミナー', ['width' => 300, 'height' => 200, 'loading' => 'lazy', 'decoding' => 'async']); ?>
                        </figure>
                        <div class="p-introduce__body">
                            <h4 class="p-introduce__ttlA4">会員限定イベント・セミナー招待</h4>
                            <p class="p-introduce__text">休日に開催されることが多いオープンハウスや内覧会などのイベント情報や、安心して不動産選びをしていただくための限定セミナーをメールにてご案内いたしますので、確実に予約可能です。</p>
                        </div>
                    </li>
                    <li class="p-introduce__item">
                        <span class="p-introduce__label">MERIT 03</span>
                        <figure>
                            <?php the_webp_image('top-img3.png', 'メールで確認', ['width' => 300, 'height' => 200, 'loading' => 'lazy', 'decoding' => 'async']); ?>
                        </figure>
                        <div class="p-introduce__body">
                            <h4 class="p-introduce__ttlA4">新規物件情報をメールで配信</h4>
                            <p class="p-introduce__text">ご希望条件にあった新着物件情報をメールで自動的にお届けします。これでご希望の不動産を見逃すことはありません。</p>
                        </div>
                    </li>
                    <li class="p-introduce__item">
                        <span class="p-introduce__label">MERIT 04</span>
                        <figure>
                            <?php the_webp_image('top-img4.png', '通知機能', ['width' => 300, 'height' => 200, 'loading' => 'lazy', 'decoding' => 'async']); ?>
                        </figure>
                        <div class="p-introduce__body">
                            <h4 class="p-introduce__ttlA4">お気に入り・検索条件保存マッチング通知機能</h4>
                            <p class="p-introduce__text">会員登録者だけのお気に入り追加機能、検索条件保存機能、お客様の条件にマッチングした物件を通知する機能をご利用いただけます。</p>
                        </div>
                    </li>
                </ul>
            </div>
            <div class="p-introduce__btn">
                <span class="p-introduce__btnText">会員登録物件もご覧になれます！</span>
                <a class="p-introduce__btnLink p-btn --02 --red" href="<?php echo esc_url(home_url('/contact')); ?>">無料会員登録はこちら</a>
            </div>
        </div>
    </section>
    <section class="p-personalMerit">
        <div class="p-personalMerit__inner l-inner">
            <div class="p-personalMerit__head">
                <p class="p-personalMerit__caption">朗報</p>
                <h2 class="p-personalMerit__ttl">個人売買でご不安な方</h2>
                <span class="p-personalMerit__sub">MERIT</span>
            </div>
            <div class="p-personalMerit__content">
                <figure class="p-personalMerit__figure">
                    <?php the_webp_image('top-img2.png', '住宅模型', ['width' => 300, 'height' => 200, 'loading' => 'lazy', 'decoding' => 'async']); ?>
                </figure>
                <div class="p-personalMerit__body">
                    <p class="p-personalMerit__text">当サイトは、個人の大家さん・オーナー様も安心してご利用いただけるポータルサイトです。「個人での取引は手続きが難しそう…」「トラブルが心配」という方のために、安心のサポート体制をご用意しております。<br.< /p>
                            <div class="p-personalMerit__btnWrap">
                                <span class="p-personalMerit__btnLabel">＼安心のサポート体制／</span>
                                <a href="<?php echo esc_url(home_url('/contact')); ?>" class="p-personalMerit__btn">
                                    <span class="p-personalMerit__btnTxt">お問い合わせ</span>
                                </a>
                            </div>
                </div>
            </div>
        </div>
    </section>
    <?php get_footer(); ?>