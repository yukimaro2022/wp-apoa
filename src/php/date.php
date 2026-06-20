<?php include("link.php"); ?>
<?php get_header(); ?>
<div class="l-inner">
    <p class="title">パンくず</p>
    <div class="l-breadcrumb">
        <div class="p-breadcrumb">
            <span><a href="<?php echo esc_url(home_url()); ?>">Home</a></span>
            <i class="p-breadcrumb__icon" aria-hidden="true">
                <img src="<?php echo get_template_directory_uri(); ?>画像のパスを入れる" alt="" loading="lazy">
            </i>
            <span><a href="<?php echo $news ?>">お知らせ</a></span>
            <i class="p-breadcrumb__icon" aria-hidden="true">
                <img src="<?php echo get_template_directory_uri(); ?>画像のパスを入れる" alt="" loading="lazy">
            </i>
            <span> <?php
                    if (is_month()) {
                        echo get_the_date('Y年n月');
                    } elseif (is_year()) {
                        echo get_the_date('Y年');
                    }
                    ?>
            </span>
        </div>
    </div>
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
    <p class="title">カテゴリー一覧を出力</p>
    <ul class="u-flex">
        <li class="">
            <a href="<?php echo $news ?>" class="c-cat">
                <span>
                    すべて
                </span>
            </a>
        </li>
        <?php
        $categories = get_categories(array(
            'orderby' => 'name',
            'order'   => 'ASC'
        ));
        $current_category = get_queried_object_id();
        foreach ($categories as $category) :
            $category_link = get_category_link($category->term_id);
            $category_name = $category->name;
            $is_current = $current_category == $category->term_id ? 'is-current' : '';
        ?>
            <li class="">
                <a href="<?php echo esc_url($category_link); ?>" class="c-cat <?php echo esc_attr($is_current); ?>">
                    <span>
                        <?php echo esc_html($category_name); ?>
                    </span>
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
                        <?php $categories = get_the_category(); ?>
                        <div class="p-card__cat">
                            <?php foreach ($categories as $cat) : ?>
                                <span class="c-cat <?php echo $cat->slug; ?>">
                                    <?php echo $cat->cat_name; ?>
                                </span>
                            <?php endforeach; ?>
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
    <div style="height: 200px;"></div>
</div>
<?php get_footer(); ?>