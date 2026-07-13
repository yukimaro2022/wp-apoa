<?php get_header(); ?>
<section class="p-single">
    <div class="p-single__inner">
        <?php get_template_part('template-parts/breadcrumb'); ?>
        <?php
        // --------------------------------------------
        // 1) GETパラメータ取得（配列/単体を安全に）
        // --------------------------------------------

        // land-category（slug想定）
        $land_category = isset($_GET['land-category']) && !is_array($_GET['land-category'])
            ? sanitize_key($_GET['land-category'])
            : '';

        // municipality（slug想定：外部導線）
        $municipality = isset($_GET['municipality']) && !is_array($_GET['municipality'])
            ? sanitize_text_field($_GET['municipality'])
            : '';

        // region（slug想定：親地域）
        $region_slug = isset($_GET['region']) && !is_array($_GET['region'])
            ? sanitize_text_field($_GET['region'])
            : '';

        // route（slug想定）
        $route_slug = isset($_GET['route']) && !is_array($_GET['route'])
            ? sanitize_text_field($_GET['route'])
            : '';

        // ★ 重要：price/land-area は WP標準query_varと衝突しやすいので別名にする
        // price_ids[]（価格帯の値配列：'500-below', '500', '1000'など）
        $price_ids = isset($_GET['price_ids'])
            ? array_filter(array_map('sanitize_text_field', (array) $_GET['price_ids']))
            : [];

        // 価格条件の結合方法（AND/OR）
        $price_relation = isset($_GET['price_relation']) ? sanitize_text_field($_GET['price_relation']) : 'OR';

        // land_area_ids[]（term_id配列）
        $land_area_ids = isset($_GET['land_area_ids'])
            ? array_filter(array_map('absint', (array) $_GET['land_area_ids']))
            : [];

        // borrow[]（term_id配列：借地借家法 - 後方互換）
        $borrow_ids = isset($_GET['borrow'])
            ? array_map('absint', (array) $_GET['borrow'])
            : [];

        // category-buy[]（term_id配列：購入 - 後方互換）
        $category_buy_ids = isset($_GET['category-buy'])
            ? array_map('absint', (array) $_GET['category-buy'])
            : [];

        // property_cat[]（term_id配列：物件種別統合パラメータ）
        $property_cat_ids = isset($_GET['property_cat'])
            ? array_filter(array_map('absint', (array) $_GET['property_cat']))
            : [];

        // price_min / price_max（万円単位の数値：セレクトボックスからの範囲指定）
        $price_min_val = isset($_GET['price_min']) && $_GET['price_min'] !== '' && !is_array($_GET['price_min'])
            ? absint($_GET['price_min'])
            : 0;
        $price_max_val = isset($_GET['price_max']) && $_GET['price_max'] !== '' && !is_array($_GET['price_max'])
            ? absint($_GET['price_max'])
            : 0;

        // 価格slug導線（過去互換：price=slug で来る可能性がある場合だけ残す）
        $price_slug = (isset($_GET['price']) && !is_array($_GET['price']))
            ? sanitize_text_field($_GET['price'])
            : '';

        // 価格レンジslug（price_range=slug）
        $price_range_slug = isset($_GET['price_range']) && !is_array($_GET['price_range'])
            ? sanitize_text_field($_GET['price_range'])
            : '';

        // property_type（物件種別：land-categoryタクソノミーslug - property-search-form.phpから）
        $property_type_slug = isset($_GET['property_type']) && !is_array($_GET['property_type'])
            ? sanitize_text_field($_GET['property_type'])
            : '';

        // ============================================
        // 検索ページ（page-search.php）からのパラメータ
        // ============================================

        // land_category_items[]（種別：land-category タクソノミーslug配列）
        $land_category_items = isset($_GET['land_category_items'])
            ? array_filter(array_map('sanitize_text_field', (array) $_GET['land_category_items']))
            : [];

        // land_area_items[]（市区町村：land-area タクソノミーslug配列）
        $land_area_items = isset($_GET['land_area_items'])
            ? array_filter(array_map('sanitize_text_field', (array) $_GET['land_area_items']))
            : [];

        // school_items[]（校区：school タクソノミーslug配列）
        $school_items = isset($_GET['school_items'])
            ? array_filter(array_map('sanitize_text_field', (array) $_GET['school_items']))
            : [];

        // route_items[]（路線：route タクソノミーslug配列）
        $route_items = isset($_GET['route_items'])
            ? array_filter(array_map('sanitize_text_field', (array) $_GET['route_items']))
            : [];

        // walk_station（徒歩時間：ACFフィールド値）
        $walk_station = isset($_GET['walk_station']) && !is_array($_GET['walk_station'])
            ? sanitize_text_field($_GET['walk_station'])
            : '';

        // land_area_min / land_area_max（土地面積：m²単位の数値）
        $land_area_min = isset($_GET['land_area_min']) && $_GET['land_area_min'] !== '' && !is_array($_GET['land_area_min'])
            ? absint($_GET['land_area_min'])
            : 0;
        $land_area_max = isset($_GET['land_area_max']) && $_GET['land_area_max'] !== '' && !is_array($_GET['land_area_max'])
            ? absint($_GET['land_area_max'])
            : 0;

        // use_area_min / use_area_max（建物面積：m²単位の数値）
        $use_area_min = isset($_GET['use_area_min']) && $_GET['use_area_min'] !== '' && !is_array($_GET['use_area_min'])
            ? absint($_GET['use_area_min'])
            : 0;
        $use_area_max = isset($_GET['use_area_max']) && $_GET['use_area_max'] !== '' && !is_array($_GET['use_area_max'])
            ? absint($_GET['use_area_max'])
            : 0;

        // property_conditions_items[]（物件情報：property_conditions タクソノミーslug配列）
        $property_conditions_items = isset($_GET['property_conditions_items'])
            ? array_filter(array_map('sanitize_text_field', (array) $_GET['property_conditions_items']))
            : [];

        // built_year_month（築年数：ACFフィールド値）
        $built_year_month = isset($_GET['built_year_month']) && !is_array($_GET['built_year_month'])
            ? sanitize_text_field($_GET['built_year_month'])
            : '';

        // conditions_items[]（こだわり条件：conditions タクソノミーslug配列）
        $conditions_items = isset($_GET['conditions_items'])
            ? array_filter(array_map('sanitize_text_field', (array) $_GET['conditions_items']))
            : [];

        // 検索ページからの流入判定
        $from_search = isset($_GET['from_search']) && $_GET['from_search'] === '1';

        // --------------------------------------------
        // 2) タイトル/説明文の生成
        // --------------------------------------------

        $category_titles = array(
            'mansion'            => 'マンション',
            'new-mansion'        => '新築マンション',
            'resale-mansion'     => '中古マンション',
            'reform'             => 'リフォーム',
            'detached-house'     => '一戸建て',
            'new-house'          => '新築一戸建て',
            'resale-house'       => '中古一戸建て',
            'reform-house'       => 'リフォーム',
            'land'               => '土地',
            'land-for-sale'      => '土地',
            'store'              => '店舗',
            'office'             => '事務所',
            'bill-et-al'         => 'ビル他',
            'factory'            => '倉庫',
            'rental'             => '賃貸住宅',
            'rental-store'       => '貸店舗',
            'rental-office'      => '貸事務所',
            'leased-land'        => '貸土地',
            'rental-parking-lot' => '駐車場',
            'rental-warehouse'   => '貸倉庫',
            'rental-building'    => '貸ビル',
        );

        $page_title = '';
        $category_description = '';

        $area_term  = null;
        $route_term = null;
        $price_term = null;

        // ① 路線
        if (!empty($route_slug)) {
            $route_term = get_term_by('slug', $route_slug, 'route');
            if ($route_term && !is_wp_error($route_term)) {
                $page_title = $route_term->name . '周辺を探す';
                $category_description = $route_term->name . '周辺の物件情報一覧ページです。';
            }
        }

        // ② 地域（フォーム land_area_ids 優先）
        if (empty($page_title) && !empty($land_area_ids)) {
            $area_term = get_term($land_area_ids[0], 'land-area');
            if ($area_term && !is_wp_error($area_term)) {
                $page_title = $area_term->name . '物件を探す';
                $category_description = $area_term->name . 'の物件情報一覧ページです。';
            }
        }

        // ③ 地域（外部導線 municipality）
        if (empty($page_title) && !empty($municipality)) {
            $area_term = get_term_by('slug', $municipality, 'land-area');
            if ($area_term && !is_wp_error($area_term)) {
                $page_title = $area_term->name . '物件を探す';
                $category_description = $area_term->name . 'の物件情報一覧ページです。';
            }
        }

        // ④ 価格（フォーム price_ids 優先：ACFフィールド area-price 用）
        if (empty($page_title) && !empty($price_ids)) {
            // 価格帯のラベルを取得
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

            if (isset($price_options[$price_ids[0]])) {
                $page_title = $price_options[$price_ids[0]] . 'の物件を探す';
                $category_description = $price_options[$price_ids[0]] . 'の物件情報一覧ページです。';
            }
        }

        // ⑤ 価格（slug導線）
        if (empty($page_title) && !empty($price_slug)) {
            $price_term = get_term_by('slug', $price_slug, 'price');
            if ($price_term && !is_wp_error($price_term)) {
                $page_title = $price_term->name . 'の物件を探す';
                $category_description = $price_term->name . 'の物件情報一覧ページです。';
            }
        }

        // ⑥ 価格レンジ（ACFフィールド area-price 用）
        if (empty($page_title) && !empty($price_range_slug)) {
            // 価格帯のラベルを取得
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

            if (isset($price_options[$price_range_slug])) {
                $page_title = $price_options[$price_range_slug] . 'の物件を探す';
                $category_description = $price_options[$price_range_slug] . 'の物件情報一覧ページです。';
            }
        }

        // ⑦ 物件種別（property_type → land-category slug from property-search-form）
        if (empty($page_title) && !empty($property_type_slug)) {
            $pt_term_for_title = get_term_by('slug', $property_type_slug, 'land-category');
            if ($pt_term_for_title && !is_wp_error($pt_term_for_title)) {
                $page_title = $pt_term_for_title->name . 'を探す';
                $category_description = $pt_term_for_title->name . 'の物件情報一覧ページです。';
            }
        }

        // ⑧ 種別（land-category）
        if (empty($page_title) && !empty($land_category) && isset($category_titles[$land_category])) {
            $page_title = $category_titles[$land_category] . 'を探す';

            if ($land_category === 'land-for-sale') {
                $category_description = '三重県内の土地情報一覧ページです。';
            } else {
                $category_description = '三重県内の' . $category_titles[$land_category] . '情報一覧ページです。';
            }
        }

        // ⑧ 検索ページからの種別（land_category_items）
        if (empty($page_title) && !empty($land_category_items)) {
            $cat_names = [];
            foreach ($land_category_items as $slug) {
                $t = get_term_by('slug', $slug, 'land-category');
                if ($t && !is_wp_error($t)) {
                    $cat_names[] = $t->name;
                }
            }
            if (!empty($cat_names)) {
                $page_title = implode('・', $cat_names) . 'を探す';
                $category_description = implode('・', $cat_names) . 'の物件情報一覧ページです。';
            }
        }

        // ⑨ 検索ページからのエリア（land_area_items）
        if (empty($page_title) && !empty($land_area_items)) {
            $area_t = get_term_by('slug', $land_area_items[0], 'land-area');
            if ($area_t && !is_wp_error($area_t)) {
                $page_title = $area_t->name . '物件を探す';
                $category_description = $area_t->name . 'の物件情報一覧ページです。';
            }
        }

        // ⑩ 検索ページからの路線（route_items）
        if (empty($page_title) && !empty($route_items)) {
            $route_t = get_term_by('slug', $route_items[0], 'route');
            if ($route_t && !is_wp_error($route_t)) {
                $page_title = $route_t->name . '周辺を探す';
                $category_description = $route_t->name . '周辺の物件情報一覧ページです。';
            }
        }

        // 検索ページからの条件が複数ある場合の汎用タイトル
        if (empty($page_title) && (!empty($land_category_items) || !empty($land_area_items) || !empty($school_items) || !empty($route_items) || !empty($conditions_items) || !empty($property_conditions_items) || $price_min_val || $price_max_val || $land_area_min || $land_area_max || $use_area_min || $use_area_max)) {
            $page_title = '条件検索結果';
            $category_description = '検索条件に一致する物件情報一覧ページです。';
        }

        // デフォルト
        if (empty($page_title)) {
            $page_title = '物件を探す';
        }
        if (empty($category_description)) {
            $category_description = '三重県内の物件情報一覧ページです。';
        }

        // 検索ページからの流入時はタイトルを上書き
        if ($from_search) {
            $page_title = '物件検索結果';
            $category_description = '検索条件に一致する物件情報一覧ページです。';
        }
        ?>
        <h1 class="p-single__ttl p-title --03"><?php echo esc_html($page_title); ?></h1>
        <p class="p-single__txt"><?php echo esc_html($category_description); ?><br>
            市町村・価格帯で絞り込みながら、理想の住まいを見つけましょう。
        </p>
        <div class="p-single__content p-archive">
            <div class="p-archive__inner l-inner">
                <?php $current_sort = isset($_GET['sort']) ? sanitize_key($_GET['sort']) : 'all'; ?>
                <div class="p-archive__sort">
                    <form method="get" action="">
                        <label for="p-archive__sort-select" class="p-archive__sort-label">並び替え:</label>
                        <select id="p-archive__sort-select" class="p-archive__sort-select" name="sort" onchange="this.form.submit()">
                            <option value="all" <?php selected($current_sort, 'all'); ?>>すべて</option>
                            <option value="price_low" <?php selected($current_sort, 'price_low'); ?>>価格が安い順</option>
                            <option value="price_high" <?php selected($current_sort, 'price_high'); ?>>価格が高い順</option>
                        </select>
                        <?php
                        // 他のGET維持（配列もOK）
                        foreach ($_GET as $key => $val) {
                            if ($key === 'sort') continue;

                            // security: 変な配列構造でも落ちないように
                            if (is_array($val)) {
                                foreach ($val as $array_val) {
                                    if (is_array($array_val)) continue;
                                    echo '<input type="hidden" name="' . esc_attr($key) . '[]" value="' . esc_attr($array_val) . '">';
                                }
                            } else {
                                echo '<input type="hidden" name="' . esc_attr($key) . '" value="' . esc_attr($val) . '">';
                            }
                        }
                        ?>
                    </form>
                    <p class="p-archive__linkText">
                        <?php
                        // 現在のフィルター条件に基づいて「もっと見る」リンクを生成
                        // 該当するタクソノミータームのアーカイブページ（taxonomy.php）にリンク
                        $taxonomy_url = '';

                        if (!empty($property_type_slug) && taxonomy_exists('land-category')) {
                            // 物件種別（property-search-form.phpからの流入）→ そのタームのアーカイブへ
                            $link_term = get_term_by('slug', $property_type_slug, 'land-category');
                            if ($link_term && !is_wp_error($link_term)) {
                                $taxonomy_url = get_term_link($link_term);
                            }
                        } elseif (!empty($land_category) && taxonomy_exists('land-category')) {
                            // 種別（land-category）からの流入 → そのタームのアーカイブへ
                            $link_term = get_term_by('slug', $land_category, 'land-category');
                            if ($link_term && !is_wp_error($link_term)) {
                                $taxonomy_url = get_term_link($link_term);
                            }
                        } elseif (!empty($land_category_items) && taxonomy_exists('land-category')) {
                            // 検索ページからの種別 → 最初のタームのアーカイブへ
                            $link_term = get_term_by('slug', $land_category_items[0], 'land-category');
                            if ($link_term && !is_wp_error($link_term)) {
                                $taxonomy_url = get_term_link($link_term);
                            }
                        } elseif (!empty($municipality) && taxonomy_exists('land-area')) {
                            // 地域（municipality）からの流入 → そのタームのアーカイブへ
                            $link_term = get_term_by('slug', $municipality, 'land-area');
                            if ($link_term && !is_wp_error($link_term)) {
                                $taxonomy_url = get_term_link($link_term);
                            }
                        } elseif (!empty($land_area_items) && taxonomy_exists('land-area')) {
                            // 検索ページからのエリア → 最初のタームのアーカイブへ
                            $link_term = get_term_by('slug', $land_area_items[0], 'land-area');
                            if ($link_term && !is_wp_error($link_term)) {
                                $taxonomy_url = get_term_link($link_term);
                            }
                        } elseif (!empty($land_area_ids) && taxonomy_exists('land-area')) {
                            // 地域（term_id配列）からの流入 → 最初のタームのアーカイブへ
                            $link_term = get_term(absint($land_area_ids[0]), 'land-area');
                            if ($link_term && !is_wp_error($link_term)) {
                                $taxonomy_url = get_term_link($link_term);
                            }
                        } elseif (!empty($region_slug) && taxonomy_exists('land-area')) {
                            // 地域（region）からの流入 → そのタームのアーカイブへ
                            $link_term = get_term_by('slug', $region_slug, 'land-area');
                            if ($link_term && !is_wp_error($link_term)) {
                                $taxonomy_url = get_term_link($link_term);
                            }
                        } elseif (!empty($route_slug) && taxonomy_exists('route')) {
                            // 路線からの流入 → そのタームのアーカイブへ
                            $link_term = get_term_by('slug', $route_slug, 'route');
                            if ($link_term && !is_wp_error($link_term)) {
                                $taxonomy_url = get_term_link($link_term);
                            }
                        } elseif (!empty($route_items) && taxonomy_exists('route')) {
                            // 検索ページからの路線 → 最初のタームのアーカイブへ
                            $link_term = get_term_by('slug', $route_items[0], 'route');
                            if ($link_term && !is_wp_error($link_term)) {
                                $taxonomy_url = get_term_link($link_term);
                            }
                        } elseif (!empty($price_ids)) {
                            // 価格（ACFフィールド area-price 用）からの流入 → 検索結果ページへ
                            $taxonomy_url = add_query_arg('price_ids[]', $price_ids[0], get_post_type_archive_link('property'));
                        } elseif (!empty($price_slug) && taxonomy_exists('price')) {
                            // 価格（slug）からの流入 → そのタームのアーカイブへ
                            $link_term = get_term_by('slug', $price_slug, 'price');
                            if ($link_term && !is_wp_error($link_term)) {
                                $taxonomy_url = get_term_link($link_term);
                            }
                        } elseif (!empty($price_range_slug)) {
                            // 価格レンジからの流入 → 検索結果ページへ（ACFフィールド area-price 使用）
                            $taxonomy_url = add_query_arg('price_range', $price_range_slug, get_post_type_archive_link('property'));
                        } elseif (!empty($conditions_items) && taxonomy_exists('conditions')) {
                            // こだわり条件からの流入 → 最初のタームのアーカイブへ
                            $link_term = get_term_by('slug', $conditions_items[0], 'conditions');
                            if ($link_term && !is_wp_error($link_term)) {
                                $taxonomy_url = get_term_link($link_term);
                            }
                        }

                        // フォールバック: propertyアーカイブページ
                        if (empty($taxonomy_url) || is_wp_error($taxonomy_url)) {
                            $taxonomy_url = get_post_type_archive_link('property');
                        }
                        ?>
                        <a href="<?php echo esc_url($taxonomy_url); ?>">もっと見る</a>
                    </p>
                </div>
                <div class="p-archive__list">
                    <?php
                    // --------------------------------------------
                    // 3) WP_Query args 作成
                    // --------------------------------------------
                    $args = array(
                        'post_type'      => 'property',
                        'posts_per_page' => 6,
                        'post_status'    => 'publish',
                        'orderby'        => 'date',
                        'order'          => 'DESC',
                    );

                    // 追加検索パラメータ
                    $route   = isset($_GET['route']) ? (is_array($_GET['route']) ? array_map('sanitize_text_field', $_GET['route']) : sanitize_text_field($_GET['route'])) : '';
                    $station = isset($_GET['station']) ? sanitize_text_field($_GET['station']) : '';
                    $keyword = isset($_GET['keyword']) ? sanitize_text_field($_GET['keyword']) : '';

                    $layout = isset($_GET['layout']) ? (array) $_GET['layout'] : array();
                    $layout = array_filter(array_map('sanitize_text_field', $layout));

                    // floor_plan_items[]（タクソノミーslug配列）
                    // ※ floor_plan はWP登録タクソノミー名と衝突するため別名を使用
                    $floor_plan_slugs = isset($_GET['floor_plan_items'])
                        ? array_filter(array_map('sanitize_text_field', (array) $_GET['floor_plan_items']))
                        : array();

                    $property_type_meta = isset($_GET['property_type']) && is_array($_GET['property_type'])
                        ? array_filter(array_map('sanitize_text_field', (array) $_GET['property_type']))
                        : array();

                    $conditions = isset($_GET['conditions'])
                        ? (is_array($_GET['conditions']) ? array_map('sanitize_text_field', $_GET['conditions']) : sanitize_text_field($_GET['conditions']))
                        : '';

                    // tax_query
                    $tax_query = array();

                    // こだわり条件（conditions）優先
                    $has_conditions = !empty($conditions) && taxonomy_exists('conditions');
                    if ($has_conditions) {
                        $tax_query[] = array(
                            'taxonomy' => 'conditions',
                            'field'    => 'slug',
                            'terms'    => (array) $conditions,
                            'operator' => 'IN',
                        );
                    } else {

                        // property_cat[]（統合パラメータ） - AND検索
                        if (!empty($property_cat_ids) && taxonomy_exists('land-category')) {
                            $tax_query[] = array(
                                'taxonomy' => 'land-category',
                                'field'    => 'term_id',
                                'terms'    => $property_cat_ids,
                                'operator' => 'AND',
                            );
                        }

                        // land_category_items[]（検索ページからの種別slug配列）
                        if (!empty($land_category_items) && taxonomy_exists('land-category')) {
                            // カンマ区切りの値を分割（間取りと同様）
                            $all_cat_slugs = array();
                            foreach ($land_category_items as $item) {
                                if (strpos($item, ',') !== false) {
                                    $all_cat_slugs = array_merge($all_cat_slugs, explode(',', $item));
                                } else {
                                    $all_cat_slugs[] = $item;
                                }
                            }
                            $tax_query[] = array(
                                'taxonomy' => 'land-category',
                                'field'    => 'slug',
                                'terms'    => array_unique($all_cat_slugs),
                                'operator' => 'IN',
                            );
                        }

                        // land-category（slug導線 - 後方互換）
                        // 指定されたスラッグに該当する投稿を表示
                        if (empty($property_cat_ids) && empty($land_category_items) && !empty($land_category) && taxonomy_exists('land-category')) {
                            $term = get_term_by('slug', $land_category, 'land-category');
                            $land_cat_slugs = array($land_category);

                            if ($term && !is_wp_error($term)) {
                                // 親タームの場合、子タームの投稿も含めて表示する
                                if ($term->parent == 0) {
                                    $child_terms = get_terms(array(
                                        'taxonomy'   => 'land-category',
                                        'parent'     => $term->term_id,
                                        'hide_empty' => false,
                                    ));
                                    if (!empty($child_terms) && !is_wp_error($child_terms)) {
                                        foreach ($child_terms as $child_term) {
                                            $land_cat_slugs[] = $child_term->slug;
                                        }
                                    }
                                }
                            }

                            $tax_query[] = array(
                                'taxonomy'         => 'land-category',
                                'field'            => 'slug',
                                'terms'            => $land_cat_slugs,
                                'include_children' => false, // 子タームは明示的に含めているのでfalse
                                'operator'         => 'IN',
                            );
                        }

                        // property_type（property-search-form.phpからの物件種別slug → land-category）
                        if (!empty($property_type_slug) && empty($property_cat_ids) && empty($land_category_items) && empty($land_category) && taxonomy_exists('land-category')) {
                            $pt_term = get_term_by('slug', $property_type_slug, 'land-category');
                            if ($pt_term && !is_wp_error($pt_term)) {
                                $pt_slugs = array($property_type_slug);
                                // 親タームの場合、子タームも含める
                                $pt_children = get_terms(array(
                                    'taxonomy'   => 'land-category',
                                    'parent'     => $pt_term->term_id,
                                    'hide_empty' => false,
                                ));
                                if (!empty($pt_children) && !is_wp_error($pt_children)) {
                                    foreach ($pt_children as $child) {
                                        $pt_slugs[] = $child->slug;
                                    }
                                }
                                $tax_query[] = array(
                                    'taxonomy'         => 'land-category',
                                    'field'            => 'slug',
                                    'terms'            => $pt_slugs,
                                    'include_children' => true,
                                    'operator'         => 'IN',
                                );
                            }
                        }

                        // borrow[]（後方互換）
                        if (empty($property_cat_ids) && !empty($borrow_ids) && taxonomy_exists('land-category')) {
                            $tax_query[] = array(
                                'taxonomy' => 'land-category',
                                'field'    => 'term_id',
                                'terms'    => $borrow_ids,
                                'operator' => 'AND',
                            );
                        }

                        // category-buy[]（後方互換）
                        if (empty($property_cat_ids) && !empty($category_buy_ids) && taxonomy_exists('land-category')) {
                            $tax_query[] = array(
                                'taxonomy' => 'land-category',
                                'field'    => 'term_id',
                                'terms'    => $category_buy_ids,
                                'operator' => 'AND',
                            );
                        }

                        // land_area_items[]（検索ページからの市区町村slug配列）
                        if (!empty($land_area_items) && taxonomy_exists('land-area')) {
                            $tax_query[] = array(
                                'taxonomy' => 'land-area',
                                'field'    => 'slug',
                                'terms'    => $land_area_items,
                                'operator' => 'IN',
                            );
                        }
                        // land-area（term_id）
                        elseif (!empty($land_area_ids) && taxonomy_exists('land-area')) {
                            $tax_query[] = array(
                                'taxonomy' => 'land-area',
                                'field'    => 'term_id',
                                'terms'    => $land_area_ids,
                                'operator' => 'IN',
                            );
                        } else {
                            // municipality（slug）
                            if (!empty($municipality) && taxonomy_exists('land-area')) {
                                $tax_query[] = array(
                                    'taxonomy' => 'land-area',
                                    'field'    => 'slug',
                                    'terms'    => array($municipality),
                                    'operator' => 'IN',
                                );
                            }
                            // region（親 + 子）
                            if (!empty($region_slug) && taxonomy_exists('land-area')) {
                                $region_parent_term = get_term_by('slug', $region_slug, 'land-area');
                                if ($region_parent_term && !is_wp_error($region_parent_term)) {
                                    $region_term_slugs = array($region_parent_term->slug);
                                    $child_terms = get_terms(array(
                                        'taxonomy'   => 'land-area',
                                        'parent'     => $region_parent_term->term_id,
                                        'hide_empty' => false,
                                    ));
                                    if (!empty($child_terms) && !is_wp_error($child_terms)) {
                                        foreach ($child_terms as $child_term) {
                                            $region_term_slugs[] = $child_term->slug;
                                        }
                                    }
                                    $tax_query[] = array(
                                        'taxonomy' => 'land-area',
                                        'field'    => 'slug',
                                        'terms'    => $region_term_slugs,
                                        'operator' => 'IN',
                                    );
                                }
                            }
                        }

                        // school_items[]（検索ページからの校区slug配列）
                        if (!empty($school_items) && taxonomy_exists('school')) {
                            $tax_query[] = array(
                                'taxonomy' => 'school',
                                'field'    => 'slug',
                                'terms'    => $school_items,
                                'operator' => 'IN',
                            );
                        }

                        // route_items[]（検索ページからの路線slug配列）
                        if (!empty($route_items) && taxonomy_exists('route')) {
                            $tax_query[] = array(
                                'taxonomy' => 'route',
                                'field'    => 'slug',
                                'terms'    => $route_items,
                                'operator' => 'IN',
                            );
                        }

                        // route
                        if (empty($route_items) && !empty($route) && taxonomy_exists('route')) {
                            $tax_query[] = array(
                                'taxonomy' => 'route',
                                'field'    => 'slug',
                                'terms'    => (array) $route,
                                'operator' => 'IN',
                            );
                        }

                        // station
                        if (!empty($station) && taxonomy_exists('station')) {
                            $tax_query[] = array(
                                'taxonomy' => 'station',
                                'field'    => 'slug',
                                'terms'    => array($station),
                                'operator' => 'IN',
                            );
                        }

                        // floor_plan（間取りタクソノミー）
                        if (!empty($floor_plan_slugs) && taxonomy_exists('floor_plan')) {
                            // カンマ区切りの値を分割
                            $all_fp_slugs = array();
                            foreach ($floor_plan_slugs as $fp_item) {
                                if (strpos($fp_item, ',') !== false) {
                                    $all_fp_slugs = array_merge($all_fp_slugs, explode(',', $fp_item));
                                } else {
                                    $all_fp_slugs[] = $fp_item;
                                }
                            }
                            $tax_query[] = array(
                                'taxonomy' => 'floor_plan',
                                'field'    => 'slug',
                                'terms'    => array_unique($all_fp_slugs),
                                'operator' => 'IN',
                            );
                        }

                        // property_conditions_items[]（検索ページからの物件情報slug配列）
                        if (!empty($property_conditions_items) && taxonomy_exists('property_conditions')) {
                            $tax_query[] = array(
                                'taxonomy' => 'property_conditions',
                                'field'    => 'slug',
                                'terms'    => $property_conditions_items,
                                'operator' => 'IN',
                            );
                        }

                        // conditions_items[]（検索ページからのこだわり条件slug配列）
                        if (!empty($conditions_items) && taxonomy_exists('conditions')) {
                            $tax_query[] = array(
                                'taxonomy' => 'conditions',
                                'field'    => 'slug',
                                'terms'    => $conditions_items,
                                'operator' => 'IN',
                            );
                        }

                        // price_range（property-search-form.phpからの価格帯 → ACFフィールド area-price で処理）
                        // タクソノミーではなくメタクエリで処理するため、ここでは何もしない
                    }

                    if (!empty($tax_query)) {
                        if (count($tax_query) > 1) $tax_query['relation'] = 'AND';
                        $args['tax_query'] = $tax_query;
                    }

                    // meta_query
                    $meta_query = array();

                    // price_ids[]（価格帯チェックボックスからの検索）とprice_range（セレクトボックスからの検索）
                    $all_price_values = array();
                    if (!empty($price_ids)) {
                        $all_price_values = array_merge($all_price_values, $price_ids);
                    }
                    // price_rangeも追加（セレクトボックスからの単一選択）
                    if (!empty($price_range_slug)) {
                        $all_price_values[] = $price_range_slug;
                    }

                    if (!empty($all_price_values)) {
                        $price_meta_queries = array();

                        foreach ($all_price_values as $price_id) {
                            if ($price_id === '500-below') {
                                // 〜500万円以下
                                $price_meta_queries[] = array(
                                    'key'     => 'area-price',
                                    'value'   => 500,
                                    'type'    => 'NUMERIC',
                                    'compare' => '<=',
                                );
                            } elseif ($price_id === '10000') {
                                // 一億以上
                                $price_meta_queries[] = array(
                                    'key'     => 'area-price',
                                    'value'   => 10000,
                                    'type'    => 'NUMERIC',
                                    'compare' => '>=',
                                );
                            } else {
                                // 数値に変換（万円単位）
                                $price_value = absint($price_id);
                                if ($price_value > 0) {
                                    $price_meta_queries[] = array(
                                        'key'     => 'area-price',
                                        'value'   => $price_value,
                                        'type'    => 'NUMERIC',
                                        'compare' => '>=',
                                    );
                                }
                            }
                        }

                        if (!empty($price_meta_queries)) {
                            if (count($price_meta_queries) > 1) {
                                // 複数の条件がある場合、AND/ORを設定
                                $price_meta_queries['relation'] = $price_relation;
                            }
                            $meta_query[] = $price_meta_queries;
                        }
                    }

                    // area-price（ACF：販売価格 範囲検索）
                    // セレクトボックスから万円単位の数値を直接受け取り、meta_queryで検索
                    if ($price_min_val || $price_max_val) {
                        if ($price_min_val && $price_max_val) {
                            $meta_query[] = array(
                                'key'     => 'area-price',
                                'value'   => array($price_min_val, $price_max_val),
                                'type'    => 'NUMERIC',
                                'compare' => 'BETWEEN',
                            );
                        } elseif ($price_min_val) {
                            $meta_query[] = array(
                                'key'     => 'area-price',
                                'value'   => $price_min_val,
                                'type'    => 'NUMERIC',
                                'compare' => '>=',
                            );
                        } elseif ($price_max_val) {
                            $meta_query[] = array(
                                'key'     => 'area-price',
                                'value'   => $price_max_val,
                                'type'    => 'NUMERIC',
                                'compare' => '<=',
                            );
                        }
                    }

                    // land_area_min / land_area_max（検索ページからの土地面積範囲）
                    if ($land_area_min || $land_area_max) {
                        if ($land_area_min && $land_area_max) {
                            $meta_query[] = array(
                                'key'     => 'land_area',
                                'value'   => array($land_area_min, $land_area_max),
                                'type'    => 'NUMERIC',
                                'compare' => 'BETWEEN',
                            );
                        } elseif ($land_area_min) {
                            $meta_query[] = array(
                                'key'     => 'land_area',
                                'value'   => $land_area_min,
                                'type'    => 'NUMERIC',
                                'compare' => '>=',
                            );
                        } elseif ($land_area_max) {
                            $meta_query[] = array(
                                'key'     => 'land_area',
                                'value'   => $land_area_max,
                                'type'    => 'NUMERIC',
                                'compare' => '<=',
                            );
                        }
                    }

                    // use_area_min / use_area_max（検索ページからの建物面積範囲）
                    if ($use_area_min || $use_area_max) {
                        if ($use_area_min && $use_area_max) {
                            $meta_query[] = array(
                                'key'     => 'use_area',
                                'value'   => array($use_area_min, $use_area_max),
                                'type'    => 'NUMERIC',
                                'compare' => 'BETWEEN',
                            );
                        } elseif ($use_area_min) {
                            $meta_query[] = array(
                                'key'     => 'use_area',
                                'value'   => $use_area_min,
                                'type'    => 'NUMERIC',
                                'compare' => '>=',
                            );
                        } elseif ($use_area_max) {
                            $meta_query[] = array(
                                'key'     => 'use_area',
                                'value'   => $use_area_max,
                                'type'    => 'NUMERIC',
                                'compare' => '<=',
                            );
                        }
                    }

                    // walk_station（検索ページからの徒歩時間：ACFフィールド）
                    if (!empty($walk_station) && $walk_station !== '指定しない') {
                        $meta_query[] = array(
                            'key'     => 'walk-station',
                            'value'   => $walk_station,
                            'compare' => '=',
                        );
                    }

                    // built_year_month（検索ページからの築年数：ACFフィールド）
                    if (!empty($built_year_month) && $built_year_month !== '指定しない') {
                        $meta_query[] = array(
                            'key'     => 'built_year_month',
                            'value'   => $built_year_month,
                            'compare' => '=',
                        );
                    }

                    // layout（ACF）
                    if (!empty($layout)) {
                        $mq = array('relation' => 'OR');
                        foreach ($layout as $layout_value) {
                            $mq[] = array(
                                'key'     => 'layout',
                                'value'   => $layout_value,
                                'compare' => '=',
                            );
                        }
                        $meta_query[] = $mq;
                    }

                    // bukken_kind（ACF）
                    if (!empty($property_type_meta)) {
                        $mq = array('relation' => 'OR');
                        foreach ($property_type_meta as $type_value) {
                            $mq[] = array(
                                'key'     => 'bukken_kind',
                                'value'   => $type_value,
                                'compare' => '=',
                            );
                        }
                        $meta_query[] = $mq;
                    }

                    // 並び替え（area-price）
                    if ($current_sort === 'price_low') {
                        $args['orderby'] = array(
                            'meta_value_num' => 'ASC',
                            'date'           => 'DESC',
                        );
                        $args['meta_key'] = 'area-price';
                    } elseif ($current_sort === 'price_high') {
                        $args['orderby'] = array(
                            'meta_value_num' => 'DESC',
                            'date'           => 'DESC',
                        );
                        $args['meta_key'] = 'area-price';
                    }

                    if (!empty($meta_query)) {
                        if (count($meta_query) > 1) $meta_query['relation'] = 'AND';
                        $args['meta_query'] = $meta_query;
                    }

                    // キーワード検索
                    if (!empty($keyword)) {
                        $args['s'] = $keyword;
                    }

                    $property_query = new WP_Query($args);

                    if ($property_query->have_posts()) :
                    ?>
                        <ul class="p-archive__items">
                            <?php while ($property_query->have_posts()) : $property_query->the_post();

                                $price = function_exists('get_field') ? get_field('area-price') : '';

                                $thumbnail_id  = get_post_thumbnail_id();
                                $thumbnail_url = $thumbnail_id
                                    ? wp_get_attachment_image_url($thumbnail_id, 'medium')
                                    : get_template_directory_uri() . '/img/ts-img1.jpg';

                                $land_categories = get_the_terms(get_the_ID(), 'land-category');
                                $type_name = (!empty($land_categories) && !is_wp_error($land_categories)) ? $land_categories[0]->name : '';

                                $update_date = get_the_modified_date('Y.m.d');
                            ?>
                                <li class="p-archive__item">
                                    <a href="<?php the_permalink(); ?>">
                                        <figure>
                                            <img src="<?php echo esc_url($thumbnail_url); ?>" alt="<?php the_title_attribute(); ?>" width="100%" height="auto" loading="lazy" decoding="async">
                                        </figure>
                                        <div class="p-property__body">
                                            <div class="p-property__bodyWrapper">
                                                <?php if ($type_name) : ?>
                                                    <p class="p-property__tag"><?php echo esc_html($type_name); ?></p>
                                                <?php endif; ?>
                                                <p class="p-property__text"><?php echo esc_html(mb_strlen(get_the_title()) > 50 ? mb_substr(get_the_title(), 0, 50) . '...' : get_the_title()); ?></p>
                                            </div>
                                            <?php if ($price !== '') : ?>
                                                <p class="p-property__price"><?php echo esc_html(number_format((int) $price)); ?><span>万円</span></p>
                                            <?php endif; ?>
                                            <time class="p-property__date">更新日：<?php echo esc_html($update_date); ?></time>
                                        </div>
                                    </a>
                                </li>
                            <?php endwhile; ?>
                        </ul>
                    <?php else : ?>
                        <p class="p-archive__no-results">物件が見つかりませんでした。</p>
                    <?php endif;
                    wp_reset_postdata(); ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php get_template_part('template-parts/property-card'); ?>
<?php get_template_part('template-parts/property-search-form'); ?>
<?php get_template_part('template-parts/pickUp-column'); ?>
<?php get_template_part('template-parts/flow-section'); ?>
<?php get_footer(); ?>