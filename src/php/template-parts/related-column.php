<?php
// 関連コラムを取得（現在の投稿と同じカテゴリーから、現在の投稿を除外）
$current_post_id = get_the_ID();
$related_query = new WP_Query(array(
    'post_type' => 'blog_cat',
    'posts_per_page' => 3,
    'orderby' => 'date',
    'order' => 'DESC',
    'post__not_in' => array($current_post_id)
));
?>
<?php if ($related_query->have_posts()) : ?>
    <section class="p-relatedColumn">
        <div class="p-relatedColumn__inner">
            <h3 class="p-relatedColumn__ttl">関連コラム</h3>
            <ul class="p-relatedColumn__items">
                <?php while ($related_query->have_posts()) : $related_query->the_post(); ?>
                    <li class="p-relatedColumn__item">
                        <a href="<?php the_permalink(); ?>" class="p-relatedColumn__link">
                            <figure class="p-relatedColumn__img">
                                <?php if (has_post_thumbnail()) : ?>
                                    <?php the_post_thumbnail('medium', array('loading' => 'lazy', 'decoding' => 'async')); ?>
                                <?php else : ?>
                                    <img src="<?php echo esc_url(get_template_directory_uri()); ?>/img/no-image.jpg" alt="" width="400" height="300" loading="lazy" decoding="async">
                                <?php endif; ?>
                            </figure>
                            <div class="p-relatedColumn__body">
                                <time class="p-relatedColumn__time"><?php the_time('Y年m月d日'); ?></time>
                                <h4 class="p-relatedColumn__itemTtl"><?php the_title(); ?></h4>
                            </div>
                        </a>
                    </li>
                <?php endwhile; ?>
            </ul>
        </div>
    </section>
<?php endif; ?>
<?php wp_reset_postdata(); ?>