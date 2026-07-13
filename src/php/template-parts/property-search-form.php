<div class="p-property-search-form">
    <!-- 上部の赤い検索バー -->
    <div class="p-property-search-form__innerArea">
        <div class="p-property-search-form__header">
            <div class="p-property-search-form__header-inner">
                <svg class="p-property-search-form__icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"></circle>
                    <path d="m21 21-4.35-4.35"></path>
                </svg>
                <span class="p-property-search-form__header-text">お探しの条件を選んでください</span>
            </div>
        </div>
        <!-- メインコンテンツエリア（黒背景） -->
        <div class="p-property-search-form__main">
            <div class="p-property-search-form__inner l-inner">
                <form method="get" action="<?php echo esc_url(get_post_type_archive_link('property')); ?>" class="p-property-search-form__form">
                    <div class="p-property-search-form__grid">
                        <!-- 左側：物件種別 -->
                        <div class="p-property-search-form__field">
                            <label class="p-property-search-form__label">取り扱い物件の種類</label>
                            <div class="p-property-search-form__select-wrapper">
                                <select name="property_type" id="property-type-select" class="p-property-search-form__select">
                                    <option value="">物件種別を選択してください</option>
                                    <?php
                                    // 流入元の判定：タクソノミーページまたはURLパラメータ
                                    $current_term = get_queried_object();
                                    $selected_property_type = '';

                                    // URLパラメータから取得
                                    if (isset($_GET['property_type'])) {
                                        $selected_property_type = sanitize_text_field($_GET['property_type']);
                                    }
                                    // land-categoryパラメータからの流入（front-page.phpのマンションメニューからのリンク）
                                    elseif (isset($_GET['land-category'])) {
                                        $land_category = sanitize_key($_GET['land-category']);
                                        // land-categoryパラメータをそのままproperty_typeとして使用
                                        $selected_property_type = $land_category;
                                    }
                                    // タクソノミーページ（land-category）からの流入
                                    elseif (is_tax('land-category') && is_a($current_term, 'WP_Term')) {
                                        $selected_property_type = $current_term->slug;
                                    }

                                    // 選択されたスラッグを保持（タームが存在しない場合でも選択状態を維持）
                                    $selected_slug = $selected_property_type;

                                    // land-categoryタクソノミーから物件種別を取得
                                    $category_tax = 'land-category';

                                    // category-buyの子タームを取得
                                    $category_buy_parent = get_term_by('slug', 'category-buy', $category_tax);
                                    $all_terms = [];

                                    if ($category_buy_parent && !is_wp_error($category_buy_parent)) {
                                        $category_buy_children = get_terms([
                                            'taxonomy' => $category_tax,
                                            'parent' => (int) $category_buy_parent->term_id,
                                            'hide_empty' => false,
                                            'orderby' => 'menu_order',
                                            'order' => 'ASC',
                                        ]);

                                        if (!is_wp_error($category_buy_children) && !empty($category_buy_children)) {
                                            $all_terms = array_merge($all_terms, $category_buy_children);
                                        }
                                    }

                                    // borrowの子タームを取得
                                    $borrow_parent = get_term_by('slug', 'borrow', $category_tax);
                                    if ($borrow_parent && !is_wp_error($borrow_parent)) {
                                        $borrow_children = get_terms([
                                            'taxonomy' => $category_tax,
                                            'parent' => (int) $borrow_parent->term_id,
                                            'hide_empty' => false,
                                            'orderby' => 'menu_order',
                                            'order' => 'ASC',
                                        ]);

                                        if (!is_wp_error($borrow_children) && !empty($borrow_children)) {
                                            $all_terms = array_merge($all_terms, $borrow_children);
                                        }
                                    }

                                    // mansionの子タームを取得（reform, resale-mansion, new-mansion）
                                    $mansion_parent = get_term_by('slug', 'mansion', $category_tax);
                                    if ($mansion_parent && !is_wp_error($mansion_parent)) {
                                        $mansion_children = get_terms([
                                            'taxonomy' => $category_tax,
                                            'parent' => (int) $mansion_parent->term_id,
                                            'hide_empty' => false,
                                            'orderby' => 'menu_order',
                                            'order' => 'ASC',
                                        ]);

                                        if (!is_wp_error($mansion_children) && !empty($mansion_children)) {
                                            $all_terms = array_merge($all_terms, $mansion_children);
                                        }
                                    }

                                    // detached-houseの子タームを取得（new-house, resale-house, reform-house）
                                    $house_parent = get_term_by('slug', 'detached-house', $category_tax);
                                    if ($house_parent && !is_wp_error($house_parent)) {
                                        $house_children = get_terms([
                                            'taxonomy' => $category_tax,
                                            'parent' => (int) $house_parent->term_id,
                                            'hide_empty' => false,
                                            'orderby' => 'menu_order',
                                            'order' => 'ASC',
                                        ]);

                                        if (!is_wp_error($house_children) && !empty($house_children)) {
                                            $all_terms = array_merge($all_terms, $house_children);
                                        }
                                    }

                                    // 選択されたスラッグがタームリストに存在するかチェック
                                    $selected_term_exists = false;
                                    if (!empty($selected_property_type)) {
                                        foreach ($all_terms as $term) {
                                            if ($term->slug === $selected_property_type) {
                                                $selected_term_exists = true;
                                                break;
                                            }
                                        }
                                    }

                                    // すべてのタームを表示
                                    if (!empty($all_terms)) {
                                        foreach ($all_terms as $term) {
                                            $selected = ($selected_property_type == $term->slug) ? 'selected' : '';
                                            echo '<option value="' . esc_attr($term->slug) . '" ' . $selected . '>' . esc_html($term->name) . '</option>';
                                        }
                                    }

                                    // 選択されたスラッグがタームリストに存在しない場合でも、選択状態を維持
                                    if (!empty($selected_property_type) && !$selected_term_exists) {
                                        // スラッグから直接タームを取得して表示
                                        $selected_term = get_term_by('slug', $selected_property_type, $category_tax);
                                        if ($selected_term && !is_wp_error($selected_term)) {
                                            echo '<option value="' . esc_attr($selected_term->slug) . '" selected>' . esc_html($selected_term->name) . '</option>';
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <!-- 右側：地域と価格帯 -->
                        <div class="p-property-search-form__right">
                            <!-- 地域選択 -->
                            <div class="p-property-search-form__field">
                                <div class="p-property-search-form__select-wrapper">
                                    <select name="region" id="region-select" class="p-property-search-form__select">
                                        <option value="">地域を選択してください</option>
                                        <?php
                                        // 流入元の判定：タクソノミーページまたはURLパラメータ
                                        $current_term = get_queried_object();
                                        $selected_region = '';

                                        // URLパラメータから取得（municipalityパラメータを優先 - 地域からの流入）
                                        if (isset($_GET['municipality'])) {
                                            $municipality_slug = sanitize_text_field($_GET['municipality']);
                                            $municipality_term = get_term_by('slug', $municipality_slug, 'land-area');
                                            if ($municipality_term && !is_wp_error($municipality_term)) {
                                                // 親タームが存在する場合は親タームのslugを取得
                                                if ($municipality_term->parent != 0) {
                                                    $parent_term = get_term($municipality_term->parent, 'land-area');
                                                    if ($parent_term && !is_wp_error($parent_term)) {
                                                        $selected_region = $parent_term->slug;
                                                    }
                                                } else {
                                                    // 親ターム自体の場合はそのslugを使用
                                                    $selected_region = $municipality_term->slug;
                                                }
                                            }
                                        }
                                        // URLパラメータから取得（areaパラメータ）
                                        elseif (isset($_GET['area'])) {
                                            $selected_region = sanitize_text_field($_GET['area']);
                                        }
                                        // URLパラメータから取得（regionパラメータ）
                                        elseif (isset($_GET['region'])) {
                                            $selected_region = sanitize_text_field($_GET['region']);
                                        }
                                        // タクソノミーページ（land-area）からの流入
                                        elseif (is_tax('land-area') && is_a($current_term, 'WP_Term')) {
                                            // 親タームのスラッグを取得
                                            if ($current_term->parent == 0) {
                                                $selected_region = $current_term->slug;
                                            } else {
                                                $parent_term = get_term($current_term->parent, 'land-area');
                                                if ($parent_term && !is_wp_error($parent_term)) {
                                                    $selected_region = $parent_term->slug;
                                                }
                                            }
                                        }

                                        // 指定された親タームのスラッグ
                                        $region_parent_slugs = array(
                                            'hokusei' => '北勢地域',
                                            'tyuusei' => '中勢地域',
                                            'iga' => '伊賀地域',
                                            'nannsei' => '南勢地域',
                                            'higasikisyu' => '東紀州地域',
                                        );

                                        // 指定された親タームのみを取得
                                        foreach ($region_parent_slugs as $slug => $name) {
                                            $parent_term = get_term_by('slug', $slug, 'land-area');
                                            if ($parent_term && !is_wp_error($parent_term)) {
                                                $selected = ($selected_region == $slug) ? 'selected' : '';
                                                echo '<option value="' . esc_attr($slug) . '" ' . $selected . '>' . esc_html($name) . '</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <!-- 価格帯選択と検索ボタン -->
                            <div class="p-property-search-form__field-row">
                                <div class="p-property-search-form__field">
                                    <div class="p-property-search-form__select-wrapper">
                                        <select name="price_range" id="price-range-select" class="p-property-search-form__select">
                                            <option value="">価格帯を選択してください</option>
                                            <?php
                                            // URLパラメータから取得
                                            $selected_price_range = '';
                                            if (isset($_GET['price_range'])) {
                                                $selected_price_range = sanitize_text_field($_GET['price_range']);
                                            }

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

                                            foreach ($price_options as $value => $label) {
                                                $selected = ($selected_price_range == $value) ? 'selected' : '';
                                                echo '<option value="' . esc_attr($value) . '" ' . $selected . '>' . esc_html($label) . '</option>';
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <!-- 検索ボタン -->
                                <button type="submit" class="p-property-search-form__button">
                                    検索
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>