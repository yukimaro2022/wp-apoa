<?php get_header(); ?>
<section class="p-404">
    <div class="p-404__inner l-inner">
        <?php get_template_part('template-parts/breadcrumb'); ?>
        <div class="p-404__wrapper">
            <div class="p-404__container">
                <h1 class="p-404__ttl">404</h1>
                <h2 class="p-404__ttlSub">page not found</h2>
            </div>
            <figure>
                <img src="<?php echo get_template_directory_uri(); ?>/img/character/character2.png" alt="404" width="30" height="3200" loading="lazy" decoding="async">
            </figure>
        </div>
        <div class="p-404__textArea">
            <h3 class="p-404__txt">ページを表示できません。</h3>
            <p class="p-404__txtSub">
                アクセス頂いたページはサイトリニューアルに伴い、削除またはアドレスが変更になっている可能性があります。
            </p>
        </div>
        <div class="p-404__btnArea">
            <div class="p-404__btn p-btn --red">
                <a href="<?php echo esc_url(get_post_type_archive_link('/')); ?>" class="p-btn__link">
                    <span>TOPページ</span>
                </a>
            </div>
            <div class="p-404__btn p-btn --red">
                <a href="<?php echo esc_url(get_post_type_archive_link('site map')); ?>" class="p-btn__link">
                    <span>サイトマップ</span>
                </a>
            </div>
        </div>
    </div>
</section>
<?php get_template_part('template-parts/flow-section'); ?>
<?php get_footer(); ?>