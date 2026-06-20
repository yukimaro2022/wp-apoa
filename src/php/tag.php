<?php include("link.php"); ?>
<?php get_header(); ?>
<div class="l-inner">
    <p class="title">パンくず</p>
    <?php get_template_part('template-parts/breadcrumb'); ?>
    <p class="title">タグ名を出力</p>
    <p class="title2">#<?php single_tag_title(); ?></p>
    <p class="title">タグ一覧を出力</p>
    <?php
    $tags = get_tags();
    ?>
    <ul class="u-flex">
        <?php
        $queried_object_id = get_queried_object_id();

        foreach ($tags as $tag) :
            $tag_link = get_tag_link($tag->term_id);
            $tag_name = $tag->name;
            $current_class = ($queried_object_id === $tag->term_id) ? 'is-current' : '';
        ?>
            <li class="">
                <a href="<?php echo esc_url($tag_link); ?>" class="c-tag <?php echo $current_class; ?>">
                    #<?php echo esc_html($tag_name); ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
    <?php
    $is_year_archive = is_year();
    $is_month_archive = is_month();
    ?>
    <p class="title">年別アーカイブを出力</p>
    <ul class="c-year <?php echo $is_year_archive ? 'current-year' : ''; ?>">
        <?php wp_get_archives('type=yearly&post_type=post&show_post_count=0'); ?>
    </ul>
    <p class="title">月別アーカイブを出力</p>
    <ul class="c-year <?php echo $is_month_archive ? 'current-month' : ''; ?>">
        <?php wp_get_archives('type=monthly&post_type=post&show_post_count=0'); ?>
    </ul>
    <p class="title">投稿一覧</p>
    <ul class="c-column3">
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                <li class="p-card ">
                    <a class="p-card__link" href="<?php the_permalink(); ?>">
                        <div class="p-card__wrap">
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
                                <div class="p-card__text">
                                    <?php the_excerpt(); ?>
                                </div>
                            </div>
                        </div>
                        <div class="p-card__tag">
                            <?php
                            $post_tags = get_the_tags();
                            if (!empty($post_tags)) {
                                foreach ($post_tags as $tag) {
                            ?>
                                    <span class="c-tag">#<?php echo $tag->name; ?></span>
                            <?php
                                }
                            }
                            ?>
                        </div>
                    </a>
                </li>
            <?php endwhile; ?>
        <?php else : ?>
        <?php endif; ?>
        <?php wp_reset_postdata(); ?>
    </ul>
    <div class="u-mt50">
        <?php if (function_exists('wp_pagenavi')) {
            wp_pagenavi();
        } ?>
    </div>
</div>
<?php get_footer(); ?>