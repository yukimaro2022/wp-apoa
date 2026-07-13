<?php get_header(); ?>
<div class="p-news --02">
    <div class="p-news__inner">
        <?php get_template_part('template-parts/breadcrumb'); ?>
        <h1 class="p-news__ttl p-title --05">
            <?php single_cat_title(); ?>
        </h1>
        <ul class="p-news__items --02">
            <?php if (have_posts()) : ?>
                <?php while (have_posts()) : the_post(); ?>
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
                                <h3 class="p-news__container-ttl --02"><?php the_title(); ?></h3>
                                <p class="p-news__container-txt">
                                    <?php echo wp_trim_words(get_the_excerpt(), 30, '...'); ?>
                                </p>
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
        <?php
        global $wp_query;
        $paged = max(1, (int) get_query_var('paged'));
        $max_pages = (int) $wp_query->max_num_pages;
        ?>
        <?php if ($max_pages > 1) : ?>
            <nav class="p-news__pagination" aria-label="<?php esc_attr_e('ページネーション', 'wp-apoa'); ?>">
                <ul class="p-news__paginationList">
                    <?php
                    $page_links = paginate_links(array(
                        'base'      => str_replace(999999999, '%#%', esc_url(get_pagenum_link(999999999))),
                        'format'    => '?paged=%#%',
                        'current'   => $paged,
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