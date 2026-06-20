<div class="search-conditions">
    <div class="search-conditions__inner l-inner">
        <div class="search-conditions__wrapper">
            <h3 class="search-conditions__ttl p-title --03">条件から探す<span>SEARCH BY CONDITIONS</span></h3>
            <form class="search-conditions__form" method="get" action="<?php echo esc_url(get_post_type_archive_link('property')); ?>">
                <div class="search-conditions__container">
                    <!-- 種別 TYPE -->
                    <div class="search-conditions__section">
                        <h4 class="search-conditions__section-ttl">種別<span class="search-conditions__section-ttl-span --red">TYPE</span></h4>
                        <div class="search-conditions__section-content">
                            <h5 class="search-conditions__section-ttl-sub --red">種別で選ぶ</h5>
                            <?php
                            // land-categoryタクソノミーの親タームスラッグ
                            $land_category_parents = array(
                                'borrow' => '借地借家法',
                                'category-buy' => '購入'
                            );

                            foreach ($land_category_parents as $slug => $name) {
                                $parent_term = get_term_by('slug', $slug, 'land-category');
                                if ($parent_term && !is_wp_error($parent_term)) {
                                    // 子タームを取得
                                    $child_terms = get_terms(array(
                                        'taxonomy' => 'land-category',
                                        'parent' => $parent_term->term_id,
                                        'hide_empty' => false,
                                    ));

                                    if (!empty($child_terms) && !is_wp_error($child_terms)) {
                                        echo '<div class="search-conditions__area-group --02">';


                                        echo '<div class="search-conditions__checkboxes">';
                                        foreach ($child_terms as $child_term) {
                                            $checked = '';
                                            $field_name = ($slug === 'borrow') ? 'borrow' : 'category-buy';
                                            if (isset($_GET[$field_name]) && in_array($child_term->term_id, (array)$_GET[$field_name])) {
                                                $checked = 'checked';
                                            }
                                            echo '<label class="search-conditions__checkbox-label">';
                                            echo '<input type="checkbox" name="' . esc_attr($field_name) . '[]" value="' . esc_attr($child_term->term_id) . '" ' . $checked . ' class="search-conditions__checkbox">';
                                            echo '<span class="search-conditions__checkbox-text --02">' . esc_html($child_term->name) . '</span>';
                                            echo '</label>';
                                        }
                                        echo '</div>';
                                        echo '</div>';
                                    }
                                }
                            }
                            ?>
                        </div>
                    </div>
                    <!-- 価格 PRICE -->
                    <div class="search-conditions__section">
                        <h4 class="search-conditions__section-ttl">価格<span class="search-conditions__section-ttl-span --red">PRICE</span></h4>
                        <h5 class="search-conditions__section-ttl-sub --red">価格で選ぶ</h5>
                        <div class="search-conditions__section-content">
                            <!-- <?php
                                    // 親ターム「kakaku」を取得
                                    $parent_term = get_term_by('slug', 'kakaku', 'price');
                                    if ($parent_term && !is_wp_error($parent_term)) {
                                        // 子タームを取得
                                        $price_terms = get_terms(array(
                                            'taxonomy' => 'price',
                                            'parent' => $parent_term->term_id,
                                            'hide_empty' => false,
                                            'orderby' => 'term_order',
                                            'order' => 'ASC',
                                        ));

                                        if (!empty($price_terms) && !is_wp_error($price_terms)) {
                                            echo '<div class="search-conditions__checkboxes">';
                                            foreach ($price_terms as $term) {
                                                $checked = '';
                                                if (isset($_GET['price']) && in_array($term->term_id, (array)$_GET['price'])) {
                                                    $checked = 'checked';
                                                }
                                                echo '<label class="search-conditions__checkbox-label">';
                                                echo '<input type="checkbox" name="price[]" value="' . esc_attr($term->term_id) . '" ' . $checked . ' class="search-conditions__checkbox">';
                                                echo '<span class="search-conditions__checkbox-text">' . esc_html($term->name) . '</span>';
                                                echo '</label>';
                                            }
                                            echo '</div>';
                                        }
                                    }
                                    ?> -->
                            <?php
                            // 価格の選択肢を定義（ACFフィールド area-price 用）
                            $price_options = array(
                                '500-below' => '〜500万円以下',
                                '500'       => '500万円以上',
                                '1000'      => '1,000万円以上',
                                '1500'      => '1,500万円以上',
                                '2000'      => '2,000万円以上',
                                '2500'      => '2,500万円以上',
                                '3000'      => '3,000万円以上',
                                '3500'      => '3,500万円以上',
                                '4000'      => '4,000万円以上',
                                '4500'      => '4,500万円以上',
                                '5000'      => '5,000万円以上',
                                '5500'      => '5,500万円以上',
                                '6000'      => '6,000万円以上',
                                '6500'      => '6,500万円以上',
                                '7000'      => '7,000万円以上',
                                '7500'      => '7,500万円以上',
                                '8500'      => '8,500万円以上',
                                '9000'      => '9,000万円以上',
                                '10000'     => '一億以上',
                            );

                            // 価格条件の結合方法（AND/OR）
                            $price_relation = isset($_GET['price_relation']) ? sanitize_text_field($_GET['price_relation']) : 'OR';
                            ?>
                            <div class="search-conditions__price-relation">
                                <label class="search-conditions__radio-label">
                                    <input type="radio" name="price_relation" value="OR" <?php checked($price_relation, 'OR'); ?>>
                                    <span>いずれか（OR）</span>
                                </label>
                                <label class="search-conditions__radio-label">
                                    <input type="radio" name="price_relation" value="AND" <?php checked($price_relation, 'AND'); ?>>
                                    <span>すべて（AND）</span>
                                </label>
                            </div>
                            <?php
                            echo '<div class="search-conditions__checkboxes">';
                            foreach ($price_options as $value => $label) {
                                $checked = '';
                                // ★変更：GETキーを price_ids に変更
                                if (isset($_GET['price_ids']) && in_array($value, (array)$_GET['price_ids'])) {
                                    $checked = 'checked';
                                }

                                echo '<label class="search-conditions__checkbox-label">';
                                echo '<input type="checkbox" name="price_ids[]" value="' . esc_attr($value) . '" ' . $checked . ' class="search-conditions__checkbox">';
                                echo '<span class="search-conditions__checkbox-text">' . esc_html($label) . '</span>';
                                echo '</label>';
                            }
                            echo '</div>';
                            ?>
                        </div>
                    </div>
                    <!-- 地域 AREA -->
                    <div class="search-conditions__section">
                        <h4 class="search-conditions__section-ttl">地域<span class="search-conditions__section-ttl-span --red">AREA</span></h4>
                        <h5 class="search-conditions__section-ttl-sub --red">地域を選ぶ</h5>
                        <div class="search-conditions__section-content">
                            <!-- <?php
                                    // 地域の親タームスラッグ
                                    $area_parents = array(
                                        'hokusei' => '北勢地域',
                                        'tyuusei' => '中勢地域',
                                        'nannsei' => '南勢地域',
                                        'iga' => '伊賀地域',
                                        'higasikisyu' => '東紀州地域'
                                    );

                                    foreach ($area_parents as $slug => $name) {
                                        $parent_term = get_term_by('slug', $slug, 'land-area');
                                        if ($parent_term && !is_wp_error($parent_term)) {
                                            // 子タームを取得
                                            $child_terms = get_terms(array(
                                                'taxonomy' => 'land-area',
                                                'parent' => $parent_term->term_id,
                                                'hide_empty' => false,
                                            ));

                                            if (!empty($child_terms) && !is_wp_error($child_terms)) {
                                                echo '<div class="search-conditions__area-group">';
                                                echo '<div class="search-conditions__area-header">';
                                                echo '<h5 class="search-conditions__area-group-ttl">' . esc_html($name) . '</h5>';

                                                // 説明文を表示（特定の地域のみ）
                                                echo '</div>';

                                                echo '<div class="search-conditions__checkboxes">';
                                                foreach ($child_terms as $child_term) {
                                                    $checked = '';
                                                    if (isset($_GET['land-area']) && in_array($child_term->term_id, (array)$_GET['land-area'])) {
                                                        $checked = 'checked';
                                                    }
                                                    echo '<label class="search-conditions__checkbox-label">';
                                                    echo '<input type="checkbox" name="land-area[]" value="' . esc_attr($child_term->term_id) . '" ' . $checked . ' class="search-conditions__checkbox">';
                                                    echo '<span class="search-conditions__checkbox-text">' . esc_html($child_term->name) . '</span>';
                                                    echo '</label>';
                                                }
                                                echo '</div>';
                                                echo '</div>';
                                            }
                                        }
                                    }
                                    ?> -->
                            <?php
                            $area_parents = array(
                                'hokusei'     => '北勢地域',
                                'tyuusei'     => '中勢地域',
                                'nannsei'     => '南勢地域',
                                'iga'         => '伊賀地域',
                                'higasikisyu' => '東紀州地域'
                            );

                            foreach ($area_parents as $slug => $name) {
                                $parent_term = get_term_by('slug', $slug, 'land-area');
                                if ($parent_term && !is_wp_error($parent_term)) {

                                    $child_terms = get_terms(array(
                                        'taxonomy'   => 'land-area',
                                        'parent'     => $parent_term->term_id,
                                        'hide_empty' => false,
                                    ));

                                    if (!empty($child_terms) && !is_wp_error($child_terms)) {
                                        echo '<div class="search-conditions__area-group">';
                                        echo '<div class="search-conditions__area-header">';
                                        echo '<h5 class="search-conditions__area-group-ttl">' . esc_html($name) . '</h5>';

                                        echo '</div>';

                                        echo '<div class="search-conditions__checkboxes">';
                                        foreach ($child_terms as $child_term) {
                                            $checked = '';
                                            // ★変更：GETキーを land_area_ids に変更
                                            if (isset($_GET['land_area_ids']) && in_array($child_term->term_id, (array)$_GET['land_area_ids'])) {
                                                $checked = 'checked';
                                            }

                                            echo '<label class="search-conditions__checkbox-label">';
                                            echo '<input type="checkbox" name="land_area_ids[]" value="' . esc_attr($child_term->term_id) . '" ' . $checked . ' class="search-conditions__checkbox">';
                                            echo '<span class="search-conditions__checkbox-text">' . esc_html($child_term->name) . '</span>';
                                            echo '</label>';
                                        }
                                        echo '</div>';
                                        echo '</div>';
                                    }
                                }
                            }
                            ?>
                        </div>
                    </div>
                    <div class="search-conditions__buttons">
                        <button type="submit" class="search-conditions__btn search-conditions__btn--primary">この条件で物件を検索する ></button>
                        <?php
                        // 固定ページスラッグ「search」のリンクを取得
                        $search_page = get_page_by_path('search');
                        $search_page_url = $search_page ? get_permalink($search_page->ID) : home_url('/search/');
                        ?>
                        <a href="<?php echo esc_url($search_page_url); ?>" class="search-conditions__btn search-conditions__btn--secondary">さらに詳しく物件を検索する ></a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>