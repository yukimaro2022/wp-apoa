<aside class="p-single-sidebar">
    <div class="p-single-sidebar__inner">
        <div class="p-single-sidebar__header">
            <img src="<?php echo get_template_directory_uri(); ?>/img/icon/icon-house.svg" alt="" width="36" height="32" loading="lazy" decoding="async">
            <h2 class="p-single-sidebar__title">絞り込み検索する</h2>
        </div>
        <form method="get" action="<?php echo esc_url(get_post_type_archive_link('property')); ?>" class="p-single-sidebar__form">
            <!-- 市区町村 -->
            <div class="p-single-sidebar__section">
                <div class="p-single-sidebar__section-header">市区町村</div>
                <div class="p-single-sidebar__select-wrapper --02">
                    <select name="municipality" id="municipality-select" class="p-single-sidebar__select">
                        <option value="">選択してください</option>
                        <?php
                        // land-areaタクソノミーから市区町村を取得
                        $area_tax = 'land-area';
                        $area_terms = get_terms([
                            'taxonomy' => $area_tax,
                            'hide_empty' => false,
                            'orderby' => 'menu_order',
                            'order' => 'ASC',
                        ]);

                        if (!is_wp_error($area_terms) && !empty($area_terms)) {
                            foreach ($area_terms as $term) {
                                $selected = (isset($_GET['municipality']) && $_GET['municipality'] == $term->slug) ? 'selected' : '';
                                echo '<option value="' . esc_attr($term->slug) . '" ' . $selected . '>' . esc_html($term->name) . '</option>';
                            }
                        }
                        ?>
                    </select>
                </div>
            </div>
            <!-- 路線 -->
            <div class="p-single-sidebar__section">
                <div class="p-single-sidebar__section-header">路線</div>
                <div class="p-single-sidebar__select-wrapper --02">
                    <select name="route" id="route-select" class="p-single-sidebar__select">
                        <option value="">選択してください</option>
                        <?php
                        // 路線タクソノミーがあれば取得（存在しない場合は空）
                        if (taxonomy_exists('route')) {
                            $route_terms = get_terms([
                                'taxonomy' => 'route',
                                'hide_empty' => false,
                                'orderby' => 'menu_order',
                                'order' => 'ASC',
                            ]);

                            if (!is_wp_error($route_terms) && !empty($route_terms)) {
                                foreach ($route_terms as $term) {
                                    $selected = (isset($_GET['route']) && $_GET['route'] == $term->slug) ? 'selected' : '';
                                    echo '<option value="' . esc_attr($term->slug) . '" ' . $selected . '>' . esc_html($term->name) . '</option>';
                                }
                            }
                        }
                        ?>
                    </select>
                </div>
            </div>
            <!-- 駅 -->
            <div class="p-single-sidebar__section">
                <div class="p-single-sidebar__section-header">駅</div>
                <div class="p-single-sidebar__select-wrapper --02">
                    <select name="station" id="station-select" class="p-single-sidebar__select">
                        <option value="">選択してください</option>
                        <?php
                        // 駅タクソノミーがあれば取得（存在しない場合は空）
                        if (taxonomy_exists('station')) {
                            $station_terms = get_terms([
                                'taxonomy' => 'station',
                                'hide_empty' => false,
                                'orderby' => 'menu_order',
                                'order' => 'ASC',
                            ]);

                            if (!is_wp_error($station_terms) && !empty($station_terms)) {
                                foreach ($station_terms as $term) {
                                    $selected = (isset($_GET['station']) && $_GET['station'] == $term->slug) ? 'selected' : '';
                                    echo '<option value="' . esc_attr($term->slug) . '" ' . $selected . '>' . esc_html($term->name) . '</option>';
                                }
                            }
                        }
                        ?>
                    </select>
                </div>
            </div>
            <!-- 販売価格 -->
            <div class="p-single-sidebar__section">
                <div class="p-single-sidebar__section-header">販売価格</div>
                <div class="p-single-sidebar__price-range">
                    <div class="p-single-sidebar__price-row">
                        <?php
                        // ACF area-price 用：固定の選択肢（万円単位の数値を value に設定）
                        $price_min_options = [
                            ''     => '下限なし',
                            '500'  => '500万円',
                            '1000' => '1000万円',
                            '1500' => '1500万円',
                            '2000' => '2000万円',
                            '2500' => '2500万円',
                            '3000' => '3000万円',
                            '3500' => '3500万円',
                            '4000' => '4000万円',
                            '4500' => '4500万円',
                            '5000' => '5000万円',
                            '5500'  => '5500万円',
                            '6000'  => '6000万円',
                            '6500'  => '6500万円',
                            '7000'  => '7000万円',
                            '7500'  => '7500万円',
                            '8000'  => '8000万円',
                            '8500'  => '8500万円',
                            '9000'  => '9000万円',
                            '9500'  => '9500万円',
                            '10000' => '1億以上',
                        ];
                        $price_max_options = [
                            ''      => '上限なし',
                            '500'  => '500万円',
                            '1000' => '1000万円',
                            '1500' => '1500万円',
                            '2000' => '2000万円',
                            '2500' => '2500万円',
                            '3000' => '3000万円',
                            '3500' => '3500万円',
                            '4000' => '4000万円',
                            '4500' => '4500万円',
                            '5000' => '5000万円',
                            '5500'  => '5500万円',
                            '6000'  => '6000万円',
                            '6500'  => '6500万円',
                            '7000'  => '7000万円',
                            '7500'  => '7500万円',
                            '8000'  => '8000万円',
                            '8500'  => '8500万円',
                            '9000'  => '9000万円',
                            '9500'  => '9500万円',
                            '10000' => '1億以上',
                        ];

                        $current_price_min = isset($_GET['price_min']) ? $_GET['price_min'] : '';
                        $current_price_max = isset($_GET['price_max']) ? $_GET['price_max'] : '';
                        ?>
                        <div class="p-single-sidebar__select-wrapper --02">
                            <select name="price_min" id="price-min-select" class="p-single-sidebar__select">
                                <?php foreach ($price_min_options as $val => $label) :
                                    $selected = ($current_price_min !== '' && $current_price_min == $val) ? 'selected' : '';
                                ?>
                                    <option value="<?php echo esc_attr($val); ?>" <?php echo $selected; ?>><?php echo esc_html($label); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="p-single-sidebar__select-wrapper --02">
                            <select name="price_max" id="price-max-select" class="p-single-sidebar__select">
                                <?php foreach ($price_max_options as $val => $label) :
                                    $selected = ($current_price_max !== '' && $current_price_max == $val) ? 'selected' : '';
                                ?>
                                    <option value="<?php echo esc_attr($val); ?>" <?php echo $selected; ?>><?php echo esc_html($label); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <!-- 間取り -->
            <div class="p-single-sidebar__section">
                <div class="p-single-sidebar__section-header">間取り</div>
                <div class="p-single-sidebar__checkboxes">
                    <?php
                    $taxonomy    = 'floor_plan';
                    $parent_slug = 'madori';

                    // 親ターム取得
                    $parent_term = get_term_by('slug', $parent_slug, $taxonomy);

                    // 子ターム取得
                    $child_terms = [];
                    if ($parent_term && !is_wp_error($parent_term)) {
                        $child_terms = get_terms([
                            'taxonomy'   => $taxonomy,
                            'parent'     => (int) $parent_term->term_id,
                            'hide_empty' => false,
                            'orderby'    => 'name',
                            'order'      => 'ASC',
                        ]);
                    }

                    // チェック状態を復元（GETで floor_plan_items[] を受ける）
                    // ※ floor_plan はWP登録タクソノミー名と衝突するため別名を使用
                    $selected = [];
                    if (isset($_GET['floor_plan_items'])) {
                        $selected = array_map('sanitize_key', (array) $_GET['floor_plan_items']);
                    }

                    if (!empty($child_terms) && !is_wp_error($child_terms)) {
                        // 2列表示（不要なら chunk処理を外して1列で回してOK）
                        $columns = array_chunk($child_terms, (int) ceil(count($child_terms) / 2));

                        foreach ($columns as $col_terms) {
                            echo '<div class="p-single-sidebar__checkbox-column">';

                            foreach ($col_terms as $term) {
                                $checked = in_array($term->slug, $selected, true) ? 'checked' : '';

                                echo '<label class="p-single-sidebar__checkbox-label">';
                                echo '<input type="checkbox" name="floor_plan_items[]" value="' . esc_attr($term->slug) . '" ' . $checked . ' class="p-single-sidebar__checkbox">';
                                echo '<span class="p-single-sidebar__checkbox-text">' . esc_html($term->name) . '</span>';
                                echo '</label>';
                            }

                            echo '</div>';
                        }
                    } else {
                        echo '<p class="p-single-sidebar__noresult">間取りの項目がありません。</p>';
                    }
                    ?>
                </div>
            </div>
            <!-- 物件種別 -->
            <div class="p-single-sidebar__section">
                <div class="p-single-sidebar__section-header">物件種別</div>
                <div class="p-single-sidebar__checkboxes">
                    <?php
                    $cat_taxonomy = 'land-category';

                    // 指定された順序でスラッグを定義
                    $buy_slugs = [
                        'new-mansion',      // 新築マンション
                        'resale-mansion',    // 中古マンション
                        'reform',            // リフォーム
                        'new-house',         // 新築一戸建て
                        'resale-house',      // 中古一戸建て
                        'reform-house',      // リフォーム
                        'land-for-sale',     // 売土地
                        'store',             // 店舗
                        'office',            // 事務所
                        'bill-et-al',        // ビル他
                        'factory',           // 倉庫工場
                    ];

                    $borrow_slugs = [
                        'rental',            // 賃貸
                        'rental-store',      // 貸店舗
                        'rental-office',     // 貸事務所
                        'leased-land',       // 貸土地
                        'rental-parking-lot', // 貸駐車場
                        'rental-warehouse',  // 貸倉庫
                        'rental-building',   // 貸ビル他
                    ];

                    // GETパラメータからチェック状態を復元（property_cat[] で統一）
                    $selected_ids = [];
                    if (isset($_GET['property_cat'])) {
                        $selected_ids = array_map('absint', (array) $_GET['property_cat']);
                    }

                    // 左側：買う（category-buy）
                    echo '<div class="p-single-sidebar__checkbox-column">';
                    foreach ($buy_slugs as $slug) {
                        $term = get_term_by('slug', $slug, $cat_taxonomy);
                        if ($term && !is_wp_error($term)) {
                            $checked = in_array($term->term_id, $selected_ids, true) ? 'checked' : '';
                            echo '<label class="p-single-sidebar__checkbox-label">';
                            echo '<input type="checkbox" name="property_cat[]" value="' . esc_attr($term->term_id) . '" ' . $checked . ' class="p-single-sidebar__checkbox">';
                            echo '<span class="p-single-sidebar__checkbox-text">' . esc_html($term->name) . '</span>';
                            echo '</label>';
                        }
                    }
                    echo '</div>';

                    // 右側：借りる（borrow）
                    echo '<div class="p-single-sidebar__checkbox-column">';
                    foreach ($borrow_slugs as $slug) {
                        $term = get_term_by('slug', $slug, $cat_taxonomy);
                        if ($term && !is_wp_error($term)) {
                            $checked = in_array($term->term_id, $selected_ids, true) ? 'checked' : '';
                            echo '<label class="p-single-sidebar__checkbox-label">';
                            echo '<input type="checkbox" name="property_cat[]" value="' . esc_attr($term->term_id) . '" ' . $checked . ' class="p-single-sidebar__checkbox">';
                            echo '<span class="p-single-sidebar__checkbox-text">' . esc_html($term->name) . '</span>';
                            echo '</label>';
                        }
                    }
                    echo '</div>';
                    ?>
                </div>
            </div>
            <!-- フリーワード -->
            <div class="p-single-sidebar__section">
                <div class="p-single-sidebar__section-header">フリーワード</div>
                <div class="p-single-sidebar__input-wrapper">
                    <input type="text" name="keyword" id="keyword-input" class="p-single-sidebar__input" placeholder="" value="<?php echo isset($_GET['keyword']) ? esc_attr($_GET['keyword']) : ''; ?>">
                </div>
            </div>
            <!-- 検索ボタン -->
            <div class="p-single-sidebar__button-wrapper">
                <button type="submit" class="p-single-sidebar__button">
                    <span class="p-single-sidebar__button-text">検索</span>
                </button>
            </div>
        </form>
    </div>
</aside>