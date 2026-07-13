<div class="p-pickUp">
    <div class="p-pickUp__inner l-inner">
        <div class="p-pickUp__wrapper">
            <h2 class="p-pickUp__ttl p-title">
                おすすめ物件
                <span>Recommended</span>
            </h2>
            <div class="p-pickUp__container">
                <ul class="p-p-pickUp__items">
                    <?php
                    // カスタム投稿タイプ「property」から多く見られている投稿を3件取得
                    // ビュー数を管理するメタキー（プラグインによって異なる可能性があります）
                    // 一般的なメタキー: 'post_views', 'post_views_count', 'views', 'pvc_post_views'
                    $view_meta_key = 'post_views'; // 必要に応じて変更してください

                    // ビュー数で並び替え（ビュー数がない投稿も含める）
                    $args = array(
                        'post_type' => 'property',
                        'posts_per_page' => 3,
                        'post_status' => 'publish',
                        'meta_key' => $view_meta_key,
                        'orderby' => 'meta_value_num',
                        'order' => 'DESC',
                        'meta_query' => array(
                            'relation' => 'OR',
                            array(
                                'key' => $view_meta_key,
                                'compare' => 'EXISTS',
                            ),
                            array(
                                'key' => $view_meta_key,
                                'compare' => 'NOT EXISTS',
                            ),
                        ),
                    );
                    $property_query = new WP_Query($args);

                    // ビュー数で並び替えた結果が0件の場合、日付順でフォールバック
                    if (!$property_query->have_posts()) {
                        $args_fallback = array(
                            'post_type' => 'property',
                            'posts_per_page' => 3,
                            'post_status' => 'publish',
                            'orderby' => 'date',
                            'order' => 'DESC',
                        );
                        $property_query = new WP_Query($args_fallback);
                    }

                    if ($property_query->have_posts()) :
                        while ($property_query->have_posts()) : $property_query->the_post();
                            // ACFフィールドを取得
                            $rent = '';
                            $layout = '';
                            $menseki = '';

                            if (function_exists('get_field')) {
                                // 価格フィールド
                                $rent = get_field('area-price');

                                // 間取りフィールド
                                $layout = get_field('layout');

                                // 面積フィールド
                                $menseki = get_field('land_area');
                            }

                            // タクソノミー「land-area」からエリア情報を取得
                            $area_terms = get_the_terms(get_the_ID(), 'land-area');
                            $area_display = '';

                            if ($area_terms && !is_wp_error($area_terms)) {
                                $area_parts = array();
                                foreach ($area_terms as $term) {
                                    if ($term && isset($term->term_id)) {
                                        // 親タームがある場合
                                        if ($term->parent > 0) {
                                            $parent_term = get_term($term->parent);
                                            if ($parent_term && !is_wp_error($parent_term)) {
                                                $area_parts[] = $parent_term->name . $term->name;
                                            } else {
                                                $area_parts[] = $term->name;
                                            }
                                        } else {
                                            // 親タームがない場合は子タームのみ表示
                                            $area_parts[] = $term->name;
                                        }
                                    }
                                }

                                if (!empty($area_parts)) {
                                    $area_display = implode(' ', $area_parts);
                                }
                            }

                            // サムネイル画像を取得
                            $thumbnail_id = get_post_thumbnail_id();
                            $thumbnail_url = '';
                            if ($thumbnail_id) {
                                $thumbnail_url = wp_get_attachment_image_url($thumbnail_id, 'large');
                            } else {
                                $thumbnail_url = get_template_directory_uri() . '/img/pick-img01.png';
                            }

                    ?>
                            <li class="p-pickUp__item p-card02">
                                <h3 class="p-card02__ttl">おすすめ物件</h3>
                                <a href="<?php the_permalink(); ?>" class="p-card02__link">
                                    <div class="p-card02__body">
                                        <figure>
                                            <img src="<?php echo esc_url($thumbnail_url); ?>" alt="<?php the_title_attribute(); ?>" width="100%" height="100%" loading="lazy" decoding="async">
                                        </figure>
                                        <?php if ($rent) : ?>
                                            <span class="p-card02__price">価格<br><?php echo esc_html(number_format($rent)); ?><br>万円</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="p-card02__box">
                                        <?php if ($area_display) : ?>
                                            <h4 class="p-card02__area"><?php echo esc_html(mb_substr($area_display, 0, 10)); ?></h4>
                                        <?php endif; ?>
                                        <!-- <h4 class="p-card02__title"><?php echo esc_html(get_the_title()); ?></h4> -->
                                        <?php if ($menseki) : ?>
                                            <p class="p-card02__menseki">面積: <?php echo esc_html($menseki); ?><?php if ($layout) : ?>m2 / <span class="p-card02__madori">間取: <?php echo esc_html($layout); ?></span><?php endif; ?></p>
                                        <?php elseif ($layout) : ?>
                                            <p class="p-card02__menseki">/<span class="p-card02__madori"><?php echo esc_html($layout); ?></span></p>
                                        <?php endif; ?>
                                        <a class="p-card02__btn" href="<?php the_permalink(); ?>">詳細を見る</a>
                                    </div>
                                </a>
                            </li>
                        <?php
                        endwhile;
                        wp_reset_postdata();
                    else :
                        ?>
                        <li class="p-pickUp__item p-card02">
                            <p>物件が見つかりませんでした。</p>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
</div>