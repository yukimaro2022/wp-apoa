<?php include("link.php"); ?>
<?php get_header(); ?>
<div class="l-inner">
    <?php get_template_part('template-parts/breadcrumb'); ?>
    <p class="title">記事のタイトル</p>
    <p class="title2"><?php the_title(); ?></p>
    <p class="title">ターム区切り記号有り　リンク無し </p>
    <?php $terms = get_the_terms($post->ID, 'blog_cat'); ?>
    <div class="">
        <?php if ($terms) : ?>
            <?php foreach ($terms as $term) : ?>
                <span class="c-cat <?php echo $term->slug; ?>">
                    <?php echo $term->name; ?>
                </span>
                <?php if ($term !== end($terms)) : ?>
                    ／
                <?php endif; ?>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    <p class="title">ターム区切り記号有り　リンク有り </p>
    <?php $terms = get_the_terms($post->ID, 'blog_cat'); ?>
    <div class="">
        <?php if ($terms) : ?>
            <?php foreach ($terms as $term) : ?>
                <?php $url = get_term_link($term); ?>
                <a href="<?php echo esc_url($url); ?>" class="c-cat <?php echo $term->slug; ?>">
                    <?php echo $term->name; ?>
                </a>
                <?php if ($term !== end($terms)) : ?>
                    ／
                <?php endif; ?>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    <p class="title">ターム区切り記号無し　リンク無し</p>
    <?php $terms = get_the_terms($post->ID, 'blog_cat'); ?>
    <div class="">
        <?php if ($terms && !is_wp_error($terms)) : ?>
            <?php foreach ($terms as $term) : ?>
                <span class="c-cat <?php echo $term->slug; ?>">
                    <?php echo $term->name; ?>
                </span>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    <p class="title">ターム区切り記号無し　リンク有り </p>
    <?php $terms = get_the_terms($post->ID, 'blog_cat'); ?>
    <div class="">
        <?php if ($terms && !is_wp_error($terms)) : ?>
            <?php foreach ($terms as $term) : ?>
                <?php $url = get_term_link($term); ?>
                <a href="<?php echo esc_url($url); ?>" class="c-cat <?php echo $term->slug; ?>">
                    <?php echo $term->name; ?>
                </a>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    <p class="title">本文出力</p>
    <?php if (have_posts()) : ?>
        <?php while (have_posts()) : the_post(); ?>
            <?php the_content(); ?>
        <?php endwhile; ?>
    <?php else : ?>
        <!-- 本文がない場合に表示 -->
    <?php endif; ?>
    <p class="title u-mt100">ページネーション</p>
    <div class="c-pagination01 u-pc u-mt100">
        <?php
        the_post_navigation(array(
            'prev_text' => '<img alt="戻る" src="' . get_template_directory_uri() . '画像のパスを入れる"><img alt="戻る" src="' . get_template_directory_uri() . '画像のパスを入れる">',
            'next_text' => '<img alt="次へ" src="' . get_template_directory_uri() . '画像のパスを入れる"><img alt="次へ" src="' . get_template_directory_uri() . '画像のパスを入れる">',
        ));
        ?>
    </div>
    <div class="c-pagination02 u-mt100">
        <?php
        the_post_navigation(array(
            'prev_text' => '&lt; 前の記事',
            'next_text' => '次の記事 &gt;',
        ));
        ?>
    </div>
    <div class="u-mt50 ">
        <a href="<?php echo $blog ?>" class="c-btn">
            一覧に戻る
        </a>
    </div>
    <p class="title u-mt100">【関連する記事】</p>
    <ul class="c-column3">
        <?php
        $current_id = get_the_ID();
        $terms = get_the_terms($current_id, 'blog_cat');
        if ($terms && !is_wp_error($terms)) {
            $term_ids = wp_list_pluck($terms, 'term_id');
            $args = [
                'post_type' => 'blog',
                'posts_per_page' => 3,
                'tax_query' => [
                    [
                        'taxonomy' => 'blog_cat',
                        'field' => 'term_id',
                        'terms' => $term_ids,
                    ]
                ],
                'post__not_in' => array($current_id),
            ];
            $related_post = new WP_Query($args);
            if ($related_post->have_posts()) :
                while ($related_post->have_posts()) : $related_post->the_post();
        ?>
                    <li class="p-card ">
                        <a href="<?php the_permalink(); ?>">
                            <figure class="p-card__img">
                                <?php
                                if (has_post_thumbnail()) {
                                    the_post_thumbnail('large', array('loading' => 'lazy', 'decoding' => 'async'));
                                } else {
                                ?>
                                    <img src="<?php echo esc_url(get_template_directory_uri()) ?>画像のパスを入れる" alt="">
                                <?php
                                } ?>
                            </figure>
                            <div class="p-card__body">
                                <span class="p-card__date"><?php the_time('Y.m.d'); ?></span>
                                <h3 class="p-card__title">
                                    <?php the_title(); ?>
                                </h3>
                                <div class="p-card__text">
                                    <?php the_excerpt(); ?>
                                </div>
                            </div>
                            <div class="p-card__cat">
                                <?php
                                $term_list = get_the_terms($post->ID, 'blog_cat');
                                if (!empty($term_list) && !is_wp_error($term_list)) {
                                    foreach ($term_list as $term) {
                                ?>
                                        <span class="c-cat <?php echo $term->slug; ?>">
                                            <?php echo $term->name; ?>
                                        </span>
                                <?php
                                    }
                                }
                                ?>
                            </div>
                        </a>
                    </li>
                <?php endwhile; ?>
            <?php else : ?>
                <p>記事がありません</p>
            <?php
            endif;
            wp_reset_postdata();
            ?>
    </ul>
<?php
        } else {
            echo '<p>関連する記事が見つかりません。</p>';
        }
?>
<div class="u-mt200"></div>
</div>
<?php get_footer(); ?>