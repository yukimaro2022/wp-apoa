<div class="p-tag-cole">
    <div class="p-tag-cole__inner l-inner">
        <div class="p-tag-cole__map">
            <figure>
                <img src="<?php echo get_template_directory_uri(); ?>/img/icon/icon-map.svg" alt="地図" width="98" height="164" loading="lazy" decoding="async">
            </figure>
        </div>
        <div class="p-tag-cole__container">
            <div class="p-tag-cole__wrapper">
                <h3 class="p-tag-cole__ttl">地域</h3>
                <ul class="p-tag-cole__items">
                    <?php
                    // タクソノミー「land-area」の全てのタームを取得
                    $all_terms = get_terms(array(
                        'taxonomy' => 'land-area',
                        'hide_empty' => false,
                    ));

                    // 子タームのみをフィルタリング（親タームは除外）
                    $child_terms = array_filter($all_terms, function ($term) {
                        return $term->parent != 0;
                    });

                    if (!empty($child_terms) && !is_wp_error($child_terms)) :
                        foreach ($child_terms as $term) :
                            // archive-property.phpへのリンクを生成（municipalityパラメータ付き）
                            $archive_link = add_query_arg('municipality', $term->slug, get_post_type_archive_link('property'));
                            if (is_wp_error($archive_link)) continue;
                    ?>
                            <li class="p-tag-cole__item">
                                <a href="<?php echo esc_url($archive_link); ?>" class="p-tag-cole__link">
                                    <?php echo esc_html($term->name); ?>
                                </a>
                            </li>
                    <?php
                        endforeach;
                    endif;
                    ?>
                </ul>
            </div>
            <div class="p-tag-cole__wrapper">
                <h3 class="p-tag-cole__ttl">価格</h3>
                <ul class="p-tag-cole__items">
                    <?php
                    // ACFフィールド area-price を使用した価格帯リンク
                    // price_min / price_max パラメータで archive-property.php に遷移
                    $price_ranges = array(
                        array('label' => '500万円以下',    'min' => '',     'max' => '500'),
                        array('label' => '1000万円以上',   'min' => '1000', 'max' => ''),
                        array('label' => '1500万円以上',   'min' => '1500', 'max' => ''),
                        array('label' => '2000万円以上',   'min' => '2000', 'max' => ''),
                        array('label' => '2500万円以上',   'min' => '2500', 'max' => ''),
                        array('label' => '3000万円以上',   'min' => '3000', 'max' => ''),
                        array('label' => '3500万円以上',   'min' => '3500', 'max' => ''),
                        array('label' => '4000万円以上',   'min' => '4000', 'max' => ''),
                        array('label' => '4500万円以上',   'min' => '4500', 'max' => ''),
                        array('label' => '5000万円以上',   'min' => '5000', 'max' => ''),
                        array('label' => '5500万円以上',   'min' => '5500', 'max' => ''),
                        array('label' => '6000万円以上',   'min' => '6000', 'max' => ''),
                        array('label' => '6500万円以上',   'min' => '6500', 'max' => ''),
                        array('label' => '7000万円以上',   'min' => '7000', 'max' => ''),
                        array('label' => '7500万円以上',   'min' => '7500', 'max' => ''),
                        array('label' => '8000万円以上',   'min' => '8000', 'max' => ''),
                        array('label' => '8500万円以上',   'min' => '8500', 'max' => ''),
                        array('label' => '9000万円以上',   'min' => '9000', 'max' => ''),
                        array('label' => '9500万円以上',   'min' => '9500', 'max' => ''),
                        array('label' => '1億円以上',      'min' => '10000', 'max' => ''),
                    );

                    foreach ($price_ranges as $range) :
                        $query_args = array();
                        if ($range['min'] !== '') {
                            $query_args['price_min'] = $range['min'];
                        }
                        if ($range['max'] !== '') {
                            $query_args['price_max'] = $range['max'];
                        }
                        $archive_link = add_query_arg($query_args, get_post_type_archive_link('property'));
                    ?>
                        <li class="p-tag-cole__item">
                            <a href="<?php echo esc_url($archive_link); ?>" class="p-tag-cole__link">
                                <?php echo esc_html($range['label']); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="p-tag-cole__wrapper">
                <h3 class="p-tag-cole__ttl">種別</h3>
                <ul class="p-tag-cole__items">
                    <?php
                    // 親ターム「category-buy」と「borrow」を取得
                    $parent_buy = get_term_by('slug', 'category-buy', 'land-category');
                    $parent_borrow = get_term_by('slug', 'borrow', 'land-category');

                    $parent_ids = array();
                    if ($parent_buy && !is_wp_error($parent_buy)) {
                        $parent_ids[] = $parent_buy->term_id;
                    }
                    if ($parent_borrow && !is_wp_error($parent_borrow)) {
                        $parent_ids[] = $parent_borrow->term_id;
                    }

                    if (!empty($parent_ids)) {
                        // 両方の親タームの子タームを取得
                        $child_terms = get_terms(array(
                            'taxonomy' => 'land-category',
                            'parent__in' => $parent_ids,
                            'hide_empty' => false,
                        ));

                        if (!empty($child_terms) && !is_wp_error($child_terms)) :
                            foreach ($child_terms as $term) :
                                // archive-property.phpへのリンクを生成（land-categoryパラメータ付き）
                                $archive_link = add_query_arg('land-category', $term->slug, get_post_type_archive_link('property'));
                                if (is_wp_error($archive_link)) continue;
                    ?>
                                <li class="p-tag-cole__item">
                                    <a href="<?php echo esc_url($archive_link); ?>" class="p-tag-cole__link">
                                        <?php echo esc_html($term->name); ?>
                                    </a>
                                </li>
                    <?php
                            endforeach;
                        endif;
                    }
                    ?>
                </ul>
            </div>
        </div>
    </div>
</div>