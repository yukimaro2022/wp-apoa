<?php

/**
 * Template Name: 新着物件一覧
 * Description: カスタム投稿 type `property` の最新記事一覧を表示する固定ページテンプレート
 */

get_header();

// ページネーション用
$paged = get_query_var('paged') ? get_query_var('paged') : 1;

// 新着物件（property）のクエリ
$property_query = new WP_Query(array(
    'post_type'      => 'property',
    'post_status'    => 'publish',
    'posts_per_page' => 10,          // 1ページあたりの件数（必要に応じて変更）
    'orderby'        => 'date',
    'order'          => 'DESC',
    'paged'          => $paged,
));
?>
<div class="p-news --03">
    <div class="p-news__inner">
        <?php get_template_part('template-parts/breadcrumb'); ?>
        <h1 class="p-news__ttl p-title --03">新着物件</h1>
        <ul class="p-news__items --03">
            <?php if ($property_query->have_posts()) : ?>
                <?php while ($property_query->have_posts()) : $property_query->the_post(); ?>
                    <li class="p-news__item">
                        <a href="<?php the_permalink(); ?>" class="p-news__link">
                            <figure>
                                <?php if (has_post_thumbnail()) : ?>
                                    <?php the_post_thumbnail('medium', array('loading' => 'lazy', 'decoding' => 'async')); ?>
                                <?php else : ?>
                                    <img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/no-image.jpg" alt="" width="800" height="600" loading="lazy" decoding="async">
                                <?php endif; ?>
                            </figure>
                            <div class="p-news__container">
                                <h3 class="p-news__ttl"><?php the_title(); ?></h3>
                                <p class="p-news__txt">
                                    <?php echo wp_trim_words(get_the_excerpt(), 30, '...'); ?>
                                </p>
                            </div>
                        </a>
                    </li>
                <?php endwhile; ?>
            <?php else : ?>
                <li class="p-news__item">
                    <p>新着物件は現在ありません。</p>
                </li>
            <?php endif; ?>
        </ul>
        <?php
        // ページネーション（ホームと同じデザイン）
        $max_pages = (int) $property_query->max_num_pages;
        if ($max_pages > 1) :
        ?>
            <nav class="p-news__pagination" aria-label="<?php esc_attr_e('ページネーション', 'wp-apoa'); ?>">
                <ul class="p-news__paginationList">
                    <?php
                    $page_links = paginate_links(array(
                        'base'      => str_replace(999999999, '%#%', esc_url(get_pagenum_link(999999999))),
                        'format'    => '?paged=%#%',
                        'current'   => max(1, (int) $paged),
                        'total'     => $max_pages,
                        'mid_size'  => 1,
                        'end_size'  => 1,
                        'prev_next' => true,
                        'prev_text' => '&lsaquo;',
                        'next_text' => '&rsaquo;',
                        'type'      => 'array',
                    ));

                    if (!empty($page_links) && is_array($page_links)) :
                        foreach ($page_links as $link) :
                    ?>
                            <li class="p-news__paginationItem">
                                <?php echo wp_kses_post($link); ?>
                            </li>
                    <?php
                        endforeach;
                    endif;
                    ?>
                </ul>
            </nav>
        <?php endif; ?>
        <?php wp_reset_postdata(); ?>
    </div>
</div>
<?php get_footer(); ?>