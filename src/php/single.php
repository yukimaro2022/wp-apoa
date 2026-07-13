<?php get_header(); ?>
<section class="p-single">
    <div class="p-single__inner">
        <?php get_template_part('template-parts/breadcrumb'); ?>
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
            <?php
            // カテゴリースラッグ・投稿タイプに応じてh1タイトルを変更
            $page_title = 'お知らせ'; // デフォルト
            if (get_post_type() === 'blog_cat') {
                $page_title = 'コラム';
            } elseif (has_category('category-news')) {
                $page_title = 'お知らせ';
            } elseif (has_category('column')) {
                $page_title = 'コラム';
            }
            ?>
            <h1 class="p-single__ttl p-title --04"><?php echo esc_html($page_title); ?></h1>
            <div class="p-single__container">
                <div class="p-single__main">
                    <div class="p-single__wrapper">
                        <time class="p-single__time"><?php the_time('Y.m.d'); ?></time>
                        <h2 class="p-single__title"><?php echo esc_html(get_the_title()); ?></h2>
                        <?php if (get_post_type() === 'post' && has_post_thumbnail()) : ?>
                            <figure class="p-single__thumb">
                                <?php the_post_thumbnail('large', array('loading' => 'eager', 'decoding' => 'async')); ?>
                            </figure>
                        <?php endif; ?>
                        <div class="p-single__content">
                            <?php the_content(); ?>
                        </div>
                    </div>
                </div>
                <?php get_template_part('template-parts/sidebar'); ?>
            </div>
        <?php endwhile;
        else : ?>
            <h1 class="p-single__ttl p-title --04">記事が見つかりません</h1>
            <p style="text-align:center;padding:2rem;">指定された記事は存在しないか、削除された可能性があります。</p>
        <?php endif; ?>
    </div>
</section>
<?php get_template_part('template-parts/related-column'); ?>
<?php get_footer(); ?>