<aside class="p-sidebar --02">
    <div class="p-sidebar__inner">
        <h2 class="p-sidebar__ttl p-titleSide">人気のブログ</h2>
        <ul class="p-sidebar__items">
            <?php
            // PV数（post_views_count）で並び替え。未集計の場合は最新投稿にフォールバック
            $recommended_query = new WP_Query(array(
                'post_type' => 'post',
                'posts_per_page' => 3,
                'meta_key' => 'post_views_count',
                'orderby' => array(
                    'meta_value_num' => 'DESC',
                    'date' => 'DESC',
                ),
                'post__not_in' => array(get_the_ID())
            ));
            if (!$recommended_query->have_posts()) {
                wp_reset_postdata();
                $recommended_query = new WP_Query(array(
                    'post_type' => 'post',
                    'posts_per_page' => 3,
                    'orderby' => 'date',
                    'order' => 'DESC',
                    'post__not_in' => array(get_the_ID())
                ));
            }
            ?>
            <?php if ($recommended_query->have_posts()) : ?>
                <?php while ($recommended_query->have_posts()) : $recommended_query->the_post(); ?>
                    <li class="p-sidebar__item">
                        <a href="<?php the_permalink(); ?>" class="p-sidebar__link">
                            <figure>
                                <?php if (has_post_thumbnail()) : ?>
                                    <?php the_post_thumbnail('medium', array('loading' => 'lazy', 'decoding' => 'async')); ?>
                                <?php else : ?>
                                    <img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/no-image.jpg" alt="" width="300" height="300" loading="lazy" decoding="async">
                                <?php endif; ?>
                            </figure>
                            <div class="p-sidebar__itemBody">
                                <div class="p-sidebar__meta">
                                    <?php
                                    $tags = get_the_tags();
                                    if ($tags && !empty($tags)) {
                                        $first_tag = $tags[0];
                                    ?>
                                        <span class="p-sidebar__tag"><?php echo esc_html($first_tag->name); ?></span>
                                    <?php } ?>
                                    <time class="p-sidebar__time"><?php the_time('Y.m.d'); ?></time>
                                </div>
                                <h3 class="p-sidebar__itemTtl"><?php the_title(); ?></h3>
                                <?php
                                $excerpt = get_the_excerpt();
                                if (empty($excerpt)) {
                                    $excerpt = get_the_content();
                                }
                                $excerpt = wp_strip_all_tags($excerpt);
                                $excerpt = mb_substr($excerpt, 0, 30);
                                if (mb_strlen($excerpt) >= 30) {
                                    $excerpt .= '...';
                                }
                                ?>
                                <p class="p-sidebar__excerpt"><?php echo esc_html($excerpt); ?></p>
                            </div>
                        </a>
                    </li>
                <?php endwhile; ?>
            <?php else : ?>
                <li class="p-sidebar__item">
                    <p>おすすめ記事がありません</p>
                </li>
            <?php endif; ?>
            <?php wp_reset_postdata(); ?>
        </ul>
    </div>
</aside>