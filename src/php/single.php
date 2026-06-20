<?php get_header(); ?>
<section class="p-single">
    <div class="p-single__inner">
        <?php get_template_part('template-parts/breadcrumb'); ?>
        <?php
        // カテゴリースラッグに応じてh1タイトルを変更
        $page_title = 'お知らせ'; // デフォルト
        if (has_category('column')) {
            $page_title = 'コラム';
        } elseif (has_category('category-news')) {
            $page_title = 'お知らせ';
        }
        ?>
        <h1 class="p-single__ttl p-title --04"><?php echo esc_html($page_title); ?></h1>
        <div class="p-single__container">
            <div class="p-single__main">
                <div class="p-single__wrapper">
                    <time class="p-single__time"><?php the_time('Y.m.d'); ?></time>
                    <h2 class="p-single__title"><?php the_title(); ?></h2>
                    <div class="p-single__content">
                        <?php the_content(); ?>
                    </div>
                </div>
            </div>
            <?php get_template_part('template-parts/sidebar'); ?>
        </div>
    </div>
</section>
<?php get_template_part('template-parts/related-column'); ?>
<?php get_footer(); ?>