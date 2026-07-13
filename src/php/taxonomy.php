<?php get_header(); ?>
<section class="p-single 002">
    <div class="p-single__inner">
        <?php get_template_part('template-parts/breadcrumb'); ?>
        <?php
        // --------------------------------------------
        // 1) 現在のタクソノミータームを自動検出
        // --------------------------------------------
        $queried_object   = get_queried_object();
        $current_taxonomy = '';
        $current_term     = null;

        if ($queried_object && isset($queried_object->taxonomy)) {
            $current_taxonomy = $queried_object->taxonomy;
            $current_term     = $queried_object;
        }

        // GETパラメータからのland-category（フォールバック用）
        $land_category = isset($_GET['land-category']) ? sanitize_key($_GET['land-category']) : '';

        // スラッグと表示名の対応
        $category_titles = array(
            'mansion'            => 'マンション',
            'detached-house'     => '一戸建て',
            'land-for-sale'      => '売り土地',
            'store'              => '店舗',
            'office'             => '事務所',
            'bill-et-al'         => 'ビル他',
            'factory'            => '倉庫工場',
            'rental'             => '賃貸',
            'rental-store'       => '貸店舗',
            'rental-office'      => '貸事務所',
            'leased-land'        => '貸土地',
            'rental-parking-lot' => '貸駐車場',
            'rental-warehouse'   => '貸倉庫',
            'rental-building'    => '貸ビル',
        );

        // --------------------------------------------
        // 2) タイトル/説明文の生成
        // --------------------------------------------
        $page_title = '';
        $category_description = '';

        // タクソノミータームが検出された場合、タームに基づいてタイトル・説明文を生成
        if ($current_term) {
            switch ($current_taxonomy) {
                case 'land-category':
                    // 種別（倉庫工場、マンション等）からの流入
                    if (isset($category_titles[$current_term->slug])) {
                        $page_title = $category_titles[$current_term->slug] . 'を探す';
                    } else {
                        $page_title = $current_term->name . 'を探す';
                    }
                    $category_description = '三重県内の' . $current_term->name . '情報一覧ページです。';
                    break;

                case 'land-area':
                    // 地域（亀山、津等）からの流入
                    $page_title = $current_term->name . 'の物件を探す';
                    $category_description = $current_term->name . 'の物件情報一覧ページです。';
                    break;

                case 'route':
                    // 路線からの流入
                    $page_title = $current_term->name . '周辺を探す';
                    $category_description = $current_term->name . '周辺の物件情報一覧ページです。';
                    break;

                case 'price':
                    // 価格からの流入
                    $page_title = $current_term->name . 'の物件を探す';
                    $category_description = $current_term->name . 'の物件情報一覧ページです。';
                    break;

                case 'school':
                    // 校区からの流入
                    $page_title = $current_term->name . '校区の物件を探す';
                    $category_description = $current_term->name . '校区の物件情報一覧ページです。';
                    break;

                case 'floor_plan':
                    // 間取りからの流入
                    $page_title = $current_term->name . 'の物件を探す';
                    $category_description = $current_term->name . 'の物件情報一覧ページです。';
                    break;

                case 'conditions':
                    // こだわり条件からの流入
                    $page_title = $current_term->name . 'の物件を探す';
                    $category_description = $current_term->name . 'の物件情報一覧ページです。';
                    break;

                case 'property_conditions':
                    // 物件情報からの流入
                    $page_title = $current_term->name . 'の物件を探す';
                    $category_description = $current_term->name . 'の物件情報一覧ページです。';
                    break;

                default:
                    $page_title = $current_term->name . 'の物件を探す';
                    $category_description = $current_term->name . 'の物件情報一覧ページです。';
                    break;
            }
        }

        // GETパラメータのland-categoryからのフォールバック
        if (empty($page_title) && !empty($land_category) && isset($category_titles[$land_category])) {
            $page_title = $category_titles[$land_category] . 'を探す';
            if ($land_category === 'land-for-sale') {
                $category_description = '三重県内の土地情報一覧ページです。';
            } else {
                $category_description = '三重県内の' . $category_titles[$land_category] . '情報一覧ページです。';
            }
        }

        // デフォルト
        if (empty($page_title)) {
            $page_title = '物件を探す';
        }
        if (empty($category_description)) {
            $category_description = '三重県内の物件情報一覧ページです。';
        }
        ?>
        <h1 class="p-single__ttl p-title --04"><?php echo esc_html($page_title); ?></h1>
        <p class="p-single__txt"><?php echo esc_html($category_description); ?><br>
            市町村・価格帯で絞り込みながら、理想の住まいを見つけましょう。</p>
        <div class="p-single__content p-archive">
            <div class="p-archive__inner l-inner">
                <?php
                // sort=all|price_low|price_high
                $current_sort = isset($_GET['sort']) ? sanitize_key($_GET['sort']) : 'all';
                ?>
                <div class="p-archive__sort">
                    <!-- ★重要：form + onchange submit がないとGETが変わらず絞り込みが効きません -->
                    <form method="get" action="">
                        <label for="p-archive__sort-select" class="p-archive__sort-label">種別:</label>
                        <select id="p-archive__sort-select" class="p-archive__sort-select" name="sort" onchange="this.form.submit()">
                            <option value="all" <?php selected($current_sort, 'all'); ?>>すべて</option>
                            <option value="price_low" <?php selected($current_sort, 'price_low'); ?>>価格が安い順</option>
                            <option value="price_high" <?php selected($current_sort, 'price_high'); ?>>価格が高い順</option>
                        </select>
                        <?php
                        // 他のGETパラメータを維持（配列パラメータも含む）
                        foreach ($_GET as $key => $val) {
                            if ($key === 'sort') continue;
                            if (is_array($val)) {
                                // 配列パラメータ（layout[], property_type[]など）
                                foreach ($val as $array_val) {
                                    echo '<input type="hidden" name="' . esc_attr($key) . '[]" value="' . esc_attr($array_val) . '">';
                                }
                            } else {
                                echo '<input type="hidden" name="' . esc_attr($key) . '" value="' . esc_attr($val) . '">';
                            }
                        }
                        ?>
                    </form>
                </div>
                <div class="p-archive__list">
                    <?php
                    $paged = get_query_var('paged') ? get_query_var('paged') : 1;

                    $args = array(
                        'post_type'      => 'property',
                        'posts_per_page' => 9,
                        'paged'          => $paged,
                        'post_status'    => 'publish',
                        'orderby'        => 'date',
                        'order'          => 'DESC',
                    );

                    // 検索パラメータを取得
                    $municipality = isset($_GET['municipality']) ? sanitize_text_field($_GET['municipality']) : '';
                    $route = isset($_GET['route']) ? sanitize_text_field($_GET['route']) : '';
                    $station = isset($_GET['station']) ? sanitize_text_field($_GET['station']) : '';
                    $price_min = isset($_GET['price_min']) ? sanitize_text_field($_GET['price_min']) : '';
                    $price_max = isset($_GET['price_max']) ? sanitize_text_field($_GET['price_max']) : '';
                    $layout = isset($_GET['layout']) ? (array)$_GET['layout'] : array();
                    $property_type = isset($_GET['property_type']) ? (array)$_GET['property_type'] : array();
                    $keyword = isset($_GET['keyword']) ? sanitize_text_field($_GET['keyword']) : '';
                    $conditions = isset($_GET['conditions']) ? sanitize_text_field($_GET['conditions']) : '';

                    // タクソノミークエリの配列
                    $tax_query = array();

                    // ★ 現在のタクソノミータームで自動絞り込み（URLから検出）
                    if ($current_term && !empty($current_taxonomy)) {
                        $tax_query[] = array(
                            'taxonomy' => $current_taxonomy,
                            'field'    => 'term_id',
                            'terms'    => $current_term->term_id,
                        );
                    }

                    // land-categoryパラメータで絞り込み（GETパラメータからのフォールバック）
                    // ※ 現在のタクソノミーがland-categoryの場合は重複しないようスキップ
                    if (!empty($land_category) && $current_taxonomy !== 'land-category') {
                        $tax_query[] = array(
                            'taxonomy' => 'land-category',
                            'field'    => 'slug',
                            'terms'    => $land_category,
                        );
                    }

                    // 市区町村（land-area）で絞り込み
                    if (!empty($municipality) && $current_taxonomy !== 'land-area') {
                        $tax_query[] = array(
                            'taxonomy' => 'land-area',
                            'field'    => 'slug',
                            'terms'    => $municipality,
                        );
                    }

                    // 路線（route）で絞り込み
                    if (!empty($route) && taxonomy_exists('route') && $current_taxonomy !== 'route') {
                        $tax_query[] = array(
                            'taxonomy' => 'route',
                            'field'    => 'slug',
                            'terms'    => $route,
                        );
                    }

                    // 駅（station）で絞り込み
                    if (!empty($station) && taxonomy_exists('station') && $current_taxonomy !== 'station') {
                        $tax_query[] = array(
                            'taxonomy' => 'station',
                            'field'    => 'slug',
                            'terms'    => $station,
                        );
                    }

                    // こだわり条件（conditions）で絞り込み
                    if (!empty($conditions) && taxonomy_exists('conditions') && $current_taxonomy !== 'conditions') {
                        $tax_query[] = array(
                            'taxonomy' => 'conditions',
                            'field'    => 'slug',
                            'terms'    => $conditions,
                        );
                    }

                    // 価格（price）の範囲検索
                    // 価格タクソノミーのterm_idから価格範囲を取得して、ACFフィールドのpriceで範囲検索
                    $price_min_value = null;
                    $price_max_value = null;

                    if (!empty($price_min) && taxonomy_exists('price')) {
                        $price_min_term = get_term_by('slug', $price_min, 'price');
                        if ($price_min_term && !is_wp_error($price_min_term)) {
                            // term名から数値を抽出（例：「1000万円以上」→ 1000）
                            preg_match('/(\d+)/', $price_min_term->name, $matches);
                            if (!empty($matches[1])) {
                                $price_min_value = intval($matches[1]) * 10000; // 万円を円に変換
                            }
                        }
                    }

                    if (!empty($price_max) && taxonomy_exists('price')) {
                        $price_max_term = get_term_by('slug', $price_max, 'price');
                        if ($price_max_term && !is_wp_error($price_max_term)) {
                            // term名から数値を抽出（例：「3000万円以下」→ 3000）
                            preg_match('/(\d+)/', $price_max_term->name, $matches);
                            if (!empty($matches[1])) {
                                $price_max_value = intval($matches[1]) * 10000; // 万円を円に変換
                            }
                        }
                    }

                    // タクソノミークエリを追加
                    if (!empty($tax_query)) {
                        if (count($tax_query) > 1) {
                            $tax_query['relation'] = 'AND';
                        }
                        $args['tax_query'] = $tax_query;
                    }

                    // メタクエリの配列
                    $meta_query = array();

                    // 価格（price）の範囲検索（ACFフィールド）
                    if ($price_min_value !== null || $price_max_value !== null) {
                        $price_meta_query = array(
                            'key'     => 'price',
                            'type'    => 'NUMERIC',
                        );
                        if ($price_min_value !== null && $price_max_value !== null) {
                            $price_meta_query['value'] = array($price_min_value, $price_max_value);
                            $price_meta_query['compare'] = 'BETWEEN';
                        } elseif ($price_min_value !== null) {
                            $price_meta_query['value'] = $price_min_value;
                            $price_meta_query['compare'] = '>=';
                        } elseif ($price_max_value !== null) {
                            $price_meta_query['value'] = $price_max_value;
                            $price_meta_query['compare'] = '<=';
                        }
                        $meta_query[] = $price_meta_query;
                    }

                    // 間取り（layout）で絞り込み（ACFフィールド）
                    if (!empty($layout)) {
                        $layout_meta_query = array(
                            'relation' => 'OR',
                        );
                        foreach ($layout as $layout_value) {
                            $layout_meta_query[] = array(
                                'key'     => 'layout',
                                'value'   => sanitize_text_field($layout_value),
                                'compare' => '=',
                            );
                        }
                        $meta_query[] = $layout_meta_query;
                    }

                    // 物件種別（bukken_kind）で絞り込み（ACFフィールド）
                    if (!empty($property_type)) {
                        $property_type_meta_query = array(
                            'relation' => 'OR',
                        );
                        foreach ($property_type as $type_value) {
                            $property_type_meta_query[] = array(
                                'key'     => 'bukken_kind',
                                'value'   => sanitize_text_field($type_value),
                                'compare' => '=',
                            );
                        }
                        $meta_query[] = $property_type_meta_query;
                    }

                    /**
                     * NOTE:
                     * 以前は tax_query（taxonomy=kakaku）で絞り込んでいましたが、
                     * タクソノミー名/スラッグ不一致だと0件になりやすいので、
                     * 表示にも使っている ACF の価格フィールド（meta_key=price）を数値で絞り込みます。
                     */
                    if ($current_sort === 'price_low') {
                        // 価格が安い順（並び替えのみ。価格未入力の投稿があっても一覧が0件にならないようにする）
                        $args['orderby'] = array(
                            'meta_value_num' => 'ASC',
                            'date'           => 'DESC',
                        );
                        $args['meta_query'] = array(
                            'relation' => 'OR',
                            array(
                                'key'     => 'price',
                                'compare' => 'EXISTS',
                                'type'    => 'NUMERIC',
                            ),
                            array(
                                'key'     => 'price',
                                'compare' => 'NOT EXISTS',
                            ),
                        );
                    } elseif ($current_sort === 'price_high') {
                        // 価格が高い順（並び替えのみ）
                        $args['orderby'] = array(
                            'meta_value_num' => 'DESC',
                            'date'           => 'DESC',
                        );
                        $args['meta_query'] = array(
                            'relation' => 'OR',
                            array(
                                'key'     => 'price',
                                'compare' => 'EXISTS',
                                'type'    => 'NUMERIC',
                            ),
                            array(
                                'key'     => 'price',
                                'compare' => 'NOT EXISTS',
                            ),
                        );
                    }

                    // メタクエリを追加
                    if (!empty($meta_query)) {
                        if (count($meta_query) > 1) {
                            $meta_query['relation'] = 'AND';
                        }
                        // 既存のmeta_queryがある場合はマージ
                        if (isset($args['meta_query'])) {
                            $existing_meta_query = $args['meta_query'];
                            $args['meta_query'] = array(
                                'relation' => 'AND',
                                $existing_meta_query,
                                $meta_query,
                            );
                        } else {
                            $args['meta_query'] = $meta_query;
                        }
                    }

                    // フリーワード検索（タイトルとコンテンツ）
                    if (!empty($keyword)) {
                        $args['s'] = $keyword;
                    }

                    $property_query = new WP_Query($args);

                    if ($property_query->have_posts()) :
                    ?>
                        <ul class="p-archive__items">
                            <?php while ($property_query->have_posts()) : $property_query->the_post();

                                // ACFフィールド（表示用）
                                $area  = function_exists('get_field') ? get_field('field-area') : '';
                                $price = function_exists('get_field') ? get_field('area-price') : '';

                                // 画像
                                $thumbnail_id  = get_post_thumbnail_id();
                                $thumbnail_url = $thumbnail_id ? wp_get_attachment_image_url($thumbnail_id, 'medium') : get_template_directory_uri() . '/img/ts-img1.jpg';

                                // タクソノミー（例）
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
                                                <?php if ($area) : ?>
                                                    <p class="p-property__text"><?php echo esc_html(mb_strlen($area) > 50 ? mb_substr($area, 0, 50) . '...' : $area); ?></p>
                                                <?php endif; ?>
                                            </div>
                                            <?php if ($price) : ?>
                                                <p class="p-property__price"><?php echo esc_html(number_format((int)$price)); ?><span>万円</span></p>
                                            <?php endif; ?>
                                            <time class="p-property__date">更新日：<?php echo esc_html($update_date); ?></time>
                                        </div>
                                    </a>
                                </li>
                            <?php endwhile; ?>
                        </ul>
                        <?php
                        $max_pages = (int) $property_query->max_num_pages;
                        ?>
                        <?php if ($max_pages > 1) : ?>
                            <nav class="p-news__pagination" aria-label="<?php esc_attr_e('ページネーション', 'wp-apoa'); ?>">
                                <ul class="p-news__paginationList">
                                    <?php
                                    $page_links = paginate_links(array(
                                        'base'      => str_replace(999999999, '%#%', esc_url(get_pagenum_link(999999999))),
                                        'format'    => '?paged=%#%',
                                        'current'   => $paged,
                                        'total'     => $max_pages,
                                        'mid_size'  => 1,
                                        'end_size'  => 1,
                                        'prev_next' => true,
                                        'prev_text' => '&lsaquo;',
                                        'next_text' => '&rsaquo;',
                                        'type'      => 'array',
                                    ));

                                    if (!empty($page_links) && is_array($page_links)) :
                                        foreach ($page_links as $link) :
                                    ?>
                                            <li class="p-news__paginationItem">
                                                <?php echo wp_kses_post($link); ?>
                                            </li>
                                    <?php
                                        endforeach;
                                    endif;
                                    ?>
                                </ul>
                            </nav>
                        <?php endif; ?>
                    <?php else : ?>
                        <p class="p-archive__no-results">物件が見つかりませんでした。</p>
                    <?php endif;
                    wp_reset_postdata(); ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php get_footer(); ?>