<?php get_header(); ?>
<?php include("link.php"); ?>
<div class="l-inner">
    <?php get_template_part('template-parts/breadcrumb'); ?>
    <?php if (is_month() || is_year()) : ?>
        <p class="title">開いてる年・月を出力</p>
        <p class="title2">
            <?php
            if (is_month()) {
                echo get_the_date('Y年n月');
            } elseif (is_year()) {
                echo get_the_date('Y年');
            }
            ?>
        </p>
    <?php endif; ?>
    <p class="title">ターム一覧を出力</p>
    <ul class="u-flex">
        <li class="">
            <?php if (is_month() || is_year()) : ?>
                <a href="<?php echo $blog ?>" class=" c-cat">
                    すべて
                </a>
            <?php else : ?>
                <a href="<?php echo $blog ?>" class=" c-cat <?php echo is_post_type_archive('blog') ? 'is-current' : ''; ?>">
                    すべて
                </a>
            <?php endif; ?>
        </li>
        <?php
        $terms = get_terms(array(
            'taxonomy' => 'blog_cat',
            'hide_empty' => false,
        ));
        $current_term = get_queried_object();
        ?>
        <?php foreach ($terms as $term) :
            $term_link = get_term_link($term);
            $term_name = $term->name;
            $is_current = '';
            if (is_a($current_term, 'WP_Term')) {
                $is_current = ($term->term_id == $current_term->term_id) ? 'is-current' : '';
            }
        ?>
            <li class="">
                <a href="<?php echo esc_url($term_link); ?>" class="p-catList__link c-cat c-cat--theme <?php echo $is_current; ?>">
                    <?php echo esc_html($term_name); ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
    <p class="title">年別アーカイブを出力</p>
    <?php
    $is_year_archive = is_year();
    $is_month_archive = is_month();
    ?>
    <ul class="c-year <?php echo $is_year_archive ? 'current-year' : ''; ?>">
        <?php wp_get_archives('type=yearly&post_type=blog&show_post_count=0'); ?>
    </ul>
    <p class="title">月別アーカイブを出力</p>
    <ul class="c-year <?php echo $is_month_archive ? 'current-month' : ''; ?>">
        <?php wp_get_archives('type=monthly&post_type=blog&show_post_count=0'); ?>
    </ul>
    <p class="title">記事一覧</p>
    <ul class="c-column3">
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                <li class="p-card ">
                    <a href="<?php the_permalink(); ?>">
                        <figure class="p-card__img">
                            <?php
                            if (has_post_thumbnail()) {
                                the_post_thumbnail();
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
        <?php endif; ?>
        <?php wp_reset_postdata(); ?>
    </ul>
    <p class="title">ページネーション</p>
    <div class="">
        <?php if (function_exists('wp_pagenavi')) {
            wp_pagenavi();
        } ?>
    </div>
    <div class="u-mt200"></div>
</div>
<?php get_footer(); ?>