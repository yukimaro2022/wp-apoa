<?php get_header(); ?>
<div class="p-news">
    <div class="p-news__inner">
        <?php get_template_part('template-parts/breadcrumb'); ?>
        <h1 class="p-news__ttl p-title --03">お知らせ・イベント情報</h1>
        <ul class="p-news__items">
            <?php if (have_posts()) : ?>
                <?php while (have_posts()) : the_post(); ?>
                    <li class="p-news__item">
                        <a href="<?php the_permalink(); ?>" class="p-news__link">
                            <figure>
                                <?php if (has_post_thumbnail()) : ?>
                                    <?php the_post_thumbnail('medium', array('loading' => 'lazy', 'decoding' => 'async')); ?>
                                <?php else : ?>
                                    <img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/no-image.jpg" alt="" loading="lazy" decoding="async">
                                <?php endif; ?>
                            </figure>
                            <div class="p-news__container">
                                <h3 class="p-news__ttl"><?php the_title(); ?></h3>
                                <p class="p-news__txt"><?php echo wp_trim_words(get_the_excerpt(), 30, '...'); ?></p>
                            </div>
                        </a>
                    </li>
                <?php endwhile; ?>
            <?php else : ?>
                <li class="p-news__item">
                    <p>記事がありません</p>
                </li>
            <?php endif; ?>
        </ul>
        <?php if (function_exists('wp_pagenavi')) : ?>
            <div class="p-news__pagination">
                <?php wp_pagenavi(); ?>
            </div>
        <?php else : ?>
            <div class="p-news__pagination">
                <?php
                the_posts_pagination(array(
                    'mid_size' => 2,
                    'prev_text' => '&laquo; 前へ',
                    'next_text' => '次へ &raquo;',
                ));
                ?>
            </div>
        <?php endif; ?>
        <?php wp_reset_postdata(); ?>
    </div>
</div>
<?php get_template_part('template-parts/flow-section'); ?>
<?php get_footer(); ?>