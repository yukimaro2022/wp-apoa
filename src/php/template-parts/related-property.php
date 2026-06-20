<?php

/**
 * 関連物件カード（同じland-categoryタクソノミーの子タームから3件取得）
 * single-property.php から呼び出し
 */
$current_post_id = get_the_ID();

// 現在の投稿に紐づくland-categoryタクソノミーのタームを取得
$land_categories = get_the_terms($current_post_id, 'land-category');
$related_term = null;

if ($land_categories && !is_wp_error($land_categories)) {
    // 子ターム（最も深い階層）を優先的に選択
    // 例：親ターム「borrow」の子ターム「rental-building」がある場合、rental-buildingを使用
    foreach ($land_categories as $term) {
        if ($term->parent !== 0) {
            // 子タームが見つかったらそれを使用
            $related_term = $term;
            break;
        }
    }
    // 子タームがない場合は最初のタームを使用
    if (!$related_term) {
        $related_term = $land_categories[0];
    }
}

// 関連物件クエリ
if ($related_term) :
    $related_query = new WP_Query(array(
        'post_type'      => 'property',
        'posts_per_page' => 3,
        'post_status'    => 'publish',
        'orderby'        => 'date',
        'order'          => 'DESC',
        'post__not_in'   => array($current_post_id),
        'tax_query'      => array(
            array(
                'taxonomy' => 'land-category',
                'field'    => 'term_id',
                'terms'    => $related_term->term_id,
            ),
        ),
    ));

    if ($related_query->have_posts()) :
?>
        <section class="p-relatedProperty">
            <div class="p-relatedProperty__inner">
                <h3 class="p-relatedProperty__ttl p-titleSub">他の物件</h3>
                <ul class="p-relatedProperty__items">
                    <?php while ($related_query->have_posts()) : $related_query->the_post();
                        // ACFフィールド（表示用）
                        $area  = function_exists('get_field') ? get_field('field-area') : '';
                        $price = function_exists('get_field') ? get_field('area-price') : '';

                        // 画像
                        $thumbnail_id  = get_post_thumbnail_id();
                        $thumbnail_url = $thumbnail_id
                            ? wp_get_attachment_image_url($thumbnail_id, 'medium')
                            : get_template_directory_uri() . '/img/ts-img1.jpg';

                        // タクソノミー
                        $item_categories = get_the_terms(get_the_ID(), 'land-category');
                        $type_name = (!empty($item_categories) && !is_wp_error($item_categories)) ? $item_categories[0]->name : '';

                        // 表示テキスト：カスタム投稿（property）のタイトル
                        $related_title = get_the_title();

                        $update_date = get_the_modified_date('Y.m.d');
                    ?>
                        <li class="p-relatedProperty__item">
                            <a href="<?php the_permalink(); ?>">
                                <figure class="p-relatedProperty__img">
                                    <img src="<?php echo esc_url($thumbnail_url); ?>" alt="<?php the_title_attribute(); ?>" width="100%" height="auto" loading="lazy" decoding="async">
                                </figure>
                                <div class="p-relatedProperty__body">
                                    <div class="p-relatedProperty__bodyWrapper">
                                        <?php if ($type_name) : ?>
                                            <p class="p-relatedProperty__tag"><?php echo esc_html($type_name); ?></p>
                                        <?php endif; ?>
                                        <?php if ($related_title) : ?>
                                            <p class="p-relatedProperty__text"><?php echo esc_html(mb_strimwidth($related_title, 0, 25, '...', 'UTF-8')); ?></p>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($price !== '' && $price !== null && $price !== false) : ?>
                                        <p class="p-relatedProperty__price"><?php echo esc_html(number_format((int) $price)); ?><span>万円</span></p>
                                    <?php endif; ?>
                                    <time class="p-relatedProperty__date">更新日：<?php echo esc_html($update_date); ?></time>
                                </div>
                            </a>
                        </li>
                    <?php endwhile; ?>
                </ul>
            </div>
        </section>
<?php
    endif;
    wp_reset_postdata();
endif;
?>