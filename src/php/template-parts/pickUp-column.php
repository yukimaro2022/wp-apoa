<?php
// 人気コラム: PV計測が未導入のため、暫定で公開が新しい順に3件取得。
// PV計測導入後は meta_key（例: post_views_count）+ orderby=meta_value_num に切替予定。
$column_args = array(
    'post_type' => 'blog_cat',
    'posts_per_page' => 3,
    'ignore_sticky_posts' => true,
    'orderby' => 'date',
    'order' => 'DESC',
);
$column_query = new WP_Query($column_args);
?>
<?php if ($column_query->have_posts()) : ?>
    <div class="pickUp-column">
        <div class="pickUp-column__inner">
            <div class="pickUp-column__wrapper">
                <h2 class="pickUp-column__ttl p-ttl --01">おすすめコラム</h2>
                <div class="pickUp-column__container">
                    <ul class="pickUp-column__items">
                        <?php $displayed_count = 0; ?>
                        <?php while ($column_query->have_posts()) : $column_query->the_post(); ?>
                            <?php if ($displayed_count >= 3) break; ?>
                            <li class="pickUp-column__item">
                                <a href="<?php the_permalink(); ?>" class="pickUp-column__link">
                                    <figure class="pickUp-column__img">
                                        <?php
                                        if (has_post_thumbnail()) {
                                            $thumbnail_id = get_post_thumbnail_id();
                                            $thumbnail_url = wp_get_attachment_image_src($thumbnail_id, 'large');
                                            if ($thumbnail_url) {
                                                echo '<img src="' . esc_url($thumbnail_url[0]) . '" alt="' . esc_attr(get_the_title()) . '" width="' . esc_attr($thumbnail_url[1]) . '" height="' . esc_attr($thumbnail_url[2]) . '" loading="lazy" decoding="async">';
                                            } else {
                                                the_post_thumbnail('large', array('loading' => 'lazy', 'decoding' => 'async'));
                                            }
                                        } else {
                                            echo '<img src="' . esc_url(get_template_directory_uri()) . '/img/no-image.jpg" alt="' . esc_attr(get_the_title()) . '" width="800" height="600" loading="lazy" decoding="async">';
                                        }
                                        ?>
                                    </figure>
                                    <div class="pickUp-column__meta">
                                        <?php
                                        // タグを取得（最初の1つ）
                                        $tags = get_the_tags();
                                        if ($tags && !is_wp_error($tags)) {
                                            $first_tag = $tags[0];
                                            echo '<span class="pickUp-column__tag">' . esc_html($first_tag->name) . '</span>';
                                        }
                                        // 更新日を取得
                                        $update_date = get_the_modified_date('Y.m.d');
                                        echo '<time class="pickUp-column__date">' . esc_html($update_date) . '</time>';
                                        ?>
                                    </div>
                                    <h3 class="pickUp-column__itemTitle"><?php the_title(); ?></h3>
                                    <p class="pickUp-column__itemText">
                                        <?php
                                        if (has_excerpt()) {
                                            echo wp_trim_words(get_the_excerpt(), 30, '...');
                                        } else {
                                            echo wp_trim_words(get_the_content(), 30, '...');
                                        }
                                        ?>
                                    </p>
                                </a>
                            </li>
                            <?php $displayed_count++; ?>
                        <?php endwhile; ?>
                    </ul>
                    <div class="search-conditions__buttons">
                        <a href="https://line.me/R/ti/p/@760unhxd?oat_content=url&ts=02121328" class="search-conditions__btn search-conditions__btn--primary --red">LINEで物件診断を受ける ></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
<?php wp_reset_postdata(); ?>