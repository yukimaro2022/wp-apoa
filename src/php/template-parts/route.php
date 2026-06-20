<?php
// タクソノミのスラッグ
$taxonomy = 'route';

// 親ターム: route_definition
$parent_term = get_term_by('slug', 'route_definition', $taxonomy);

// 親タームでも表示するスラッグのリスト
$parent_terms_to_show = array('yokkaichi-asunaro', 'youroutetudou', 'ise-tetudou');

// 再帰的に全ての子タームを取得する関数（最終的な路線のみを取得）
if (!function_exists('get_all_child_routes')) {
    function get_all_child_routes($parent_id, $taxonomy, $parent_terms_to_show = array())
    {
        $all_routes = array();

        // 直接の子タームを取得
        $child_terms = get_terms(array(
            'taxonomy' => $taxonomy,
            'parent' => $parent_id,
            'hide_empty' => false,
            'orderby' => 'name',
            'order' => 'ASC',
        ));

        if (!is_wp_error($child_terms) && !empty($child_terms)) {
            foreach ($child_terms as $child_term) {
                // さらに子タームがあるかチェック
                $grandchildren = get_terms(array(
                    'taxonomy' => $taxonomy,
                    'parent' => $child_term->term_id,
                    'hide_empty' => false,
                ));

                if (!is_wp_error($grandchildren) && !empty($grandchildren)) {
                    // 子タームがある場合
                    // 特定の親ターム（yokkaichi-asunaro、youroutetudou）は親ターム自体も表示
                    if (in_array($child_term->slug, $parent_terms_to_show)) {
                        $all_routes[] = $child_term;
                    }
                    // その子タームを再帰的に取得
                    // これにより、yokkaichi-asunaro、nannbu、ise-tetudou、sannkitetudouなどの子タームも取得される
                    $all_routes = array_merge($all_routes, get_all_child_routes($child_term->term_id, $taxonomy, $parent_terms_to_show));
                } else {
                    // 子タームがない場合は、このターム自体を路線として追加
                    $all_routes[] = $child_term;
                }
            }
        }

        return $all_routes;
    }
}

// 全ての路線を取得（地域＝鉄道会社ごとにトラッキング）
$all_routes = array();
$route_region_structure = array();
if ($parent_term && !is_wp_error($parent_term)) {
    $route_top_terms = get_terms(array(
        'taxonomy' => $taxonomy,
        'parent'   => $parent_term->term_id,
        'hide_empty' => false,
        'orderby'  => 'name',
        'order'    => 'ASC',
    ));

    if (!is_wp_error($route_top_terms) && !empty($route_top_terms)) {
        foreach ($route_top_terms as $top_term) {
            $top_children = get_terms(array(
                'taxonomy' => $taxonomy,
                'parent'   => $top_term->term_id,
                'hide_empty' => false,
            ));

            $region_routes = array();
            if (!is_wp_error($top_children) && !empty($top_children)) {
                $child_routes = get_all_child_routes($top_term->term_id, $taxonomy, $parent_terms_to_show);
                foreach ($child_routes as $cr) {
                    $cr->_region_slug = $top_term->slug;
                    $region_routes[] = $cr;
                }
            } else {
                $top_term->_region_slug = $top_term->slug;
                $region_routes[] = $top_term;
            }

            $routes_with_posts = array_filter($region_routes, function ($r) {
                return !empty($r->count) && $r->count > 0;
            });

            if (!empty($routes_with_posts)) {
                $route_region_structure[$top_term->slug] = array(
                    'name' => $top_term->name,
                    'term' => $top_term,
                );
                $all_routes = array_merge($all_routes, array_values($routes_with_posts));
            }
        }
    }

    usort($all_routes, function ($a, $b) {
        return $b->count - $a->count;
    });

    // カスケードセレクト用の階層構造を構築
    $route_select_hierarchy = array();
    foreach ($route_region_structure as $rslug => $rdata) {
        $top_term_obj = $rdata['term'];
        $sub_children = get_terms(array(
            'taxonomy' => $taxonomy,
            'parent' => $top_term_obj->term_id,
            'hide_empty' => false,
            'orderby' => 'name',
            'order' => 'ASC',
        ));

        $sub_data = array();
        if (!is_wp_error($sub_children) && !empty($sub_children)) {
            foreach ($sub_children as $sub_child) {
                $sub_grandchildren = get_terms(array(
                    'taxonomy' => $taxonomy,
                    'parent' => $sub_child->term_id,
                    'hide_empty' => false,
                    'orderby' => 'name',
                    'order' => 'ASC',
                ));

                $gc_items = array();
                if (!is_wp_error($sub_grandchildren) && !empty($sub_grandchildren)) {
                    foreach ($sub_grandchildren as $gc) {
                        $gc_items[] = array(
                            'slug' => $gc->slug,
                            'name' => $gc->name,
                        );
                    }
                }

                $sub_data[] = array(
                    'slug' => $sub_child->slug,
                    'name' => $sub_child->name,
                    'children' => $gc_items,
                );
            }
        }

        $route_select_hierarchy[$rslug] = $sub_data;
    }

    // 各ルートに祖先スラッグチェーンを追加（フィルタリング用）
    foreach ($all_routes as &$route_item) {
        $ancestors = array();
        $current_id = $route_item->parent;
        $stop_id = $parent_term->term_id;
        while ($current_id && $current_id != $stop_id) {
            $ancestor_term = get_term($current_id, $taxonomy);
            if (!$ancestor_term || is_wp_error($ancestor_term)) break;
            array_unshift($ancestors, $ancestor_term->slug);
            $current_id = $ancestor_term->parent;
        }
        $route_item->_ancestors = implode(' ', $ancestors);
    }
    unset($route_item);
}

// ひらがなフィルター用のマッピング
$hiragana_groups = array('あ', 'か', 'さ', 'た', 'な', 'は', 'ま', 'や', 'ら', 'わ');

// 路線名からひらがな読みを取得する関数
if (!function_exists('get_route_hiragana')) {
    function get_route_hiragana($route_name)
    {
        $hiragana_map = get_route_hiragana_map();

        // 完全一致を試す
        if (isset($hiragana_map[$route_name])) {
            return $hiragana_map[$route_name];
        }

        // スペースや全角スペースを除去して再試行
        $route_name_trimmed = trim($route_name);
        if (isset($hiragana_map[$route_name_trimmed])) {
            return $hiragana_map[$route_name_trimmed];
        }

        // 部分一致を試す（「JR」や「近鉄」などの接頭辞を無視）
        $route_name_clean = preg_replace('/^(JR|近鉄|三岐鉄道|伊勢鉄道|伊賀鉄道|四日市あすなろう鉄道|四日市あすなろ鉄道|養老鉄道)\s*/u', '', $route_name);
        $route_name_clean = trim($route_name_clean);

        if (!empty($route_name_clean) && isset($hiragana_map[$route_name_clean])) {
            return $hiragana_map[$route_name_clean];
        }

        // 接頭辞付きで再試行
        foreach (array('JR', '近鉄', '三岐鉄道', '伊勢鉄道', '伊賀鉄道', '四日市あすなろう鉄道', '四日市あすなろ鉄道', '養老鉄道') as $prefix) {
            $full_name = $prefix . $route_name_clean;
            if (isset($hiragana_map[$full_name])) {
                return $hiragana_map[$full_name];
            }
        }

        // 部分文字列マッチング（末尾一致）
        foreach ($hiragana_map as $map_key => $map_value) {
            if (mb_strpos($route_name, $map_key) !== false || mb_strpos($map_key, $route_name) !== false) {
                return $map_value;
            }
        }

        return '';
    }
}

// ひらがなの最初の文字から行を判定する関数
if (!function_exists('get_hiragana_row')) {
    function get_hiragana_row($hiragana)
    {
        if (empty($hiragana)) {
            return '';
        }
        $first_char = mb_substr($hiragana, 0, 1, 'UTF-8');

        $row_map = array(
            'あ' => array('あ', 'い', 'う', 'え', 'お', 'ぁ', 'ぃ', 'ぅ', 'ぇ', 'ぉ'),
            'か' => array('か', 'き', 'く', 'け', 'こ', 'が', 'ぎ', 'ぐ', 'げ', 'ご'),
            'さ' => array('さ', 'し', 'す', 'せ', 'そ', 'ざ', 'じ', 'ず', 'ぜ', 'ぞ'),
            'た' => array('た', 'ち', 'つ', 'て', 'と', 'だ', 'ぢ', 'づ', 'で', 'ど', 'っ'),
            'な' => array('な', 'に', 'ぬ', 'ね', 'の'),
            'は' => array('は', 'ひ', 'ふ', 'へ', 'ほ', 'ば', 'び', 'ぶ', 'べ', 'ぼ', 'ぱ', 'ぴ', 'ぷ', 'ぺ', 'ぽ'),
            'ま' => array('ま', 'み', 'む', 'め', 'も'),
            'や' => array('や', 'ゆ', 'よ', 'ゃ', 'ゅ', 'ょ'),
            'ら' => array('ら', 'り', 'る', 'れ', 'ろ'),
            'わ' => array('わ', 'を', 'ん'),
        );

        foreach ($row_map as $row => $chars) {
            if (in_array($first_char, $chars, true)) {
                return $row;
            }
        }

        return '';
    }
}

// 再帰的に全ての子タームを取得する関数（小学校区用）
if (!function_exists('get_all_child_schools')) {
    function get_all_child_schools($parent_id, $taxonomy)
    {
        $all_schools = array();

        // 直接の子タームを取得
        $child_terms = get_terms(array(
            'taxonomy' => $taxonomy,
            'parent' => $parent_id,
            'hide_empty' => false,
            'orderby' => 'name',
            'order' => 'ASC',
        ));

        if (!is_wp_error($child_terms) && !empty($child_terms)) {
            foreach ($child_terms as $child_term) {
                // さらに子タームがあるかチェック
                $grandchildren = get_terms(array(
                    'taxonomy' => $taxonomy,
                    'parent' => $child_term->term_id,
                    'hide_empty' => false,
                ));

                if (!is_wp_error($grandchildren) && !empty($grandchildren)) {
                    // 子タームがある場合、その子タームを再帰的に取得
                    $all_schools = array_merge($all_schools, get_all_child_schools($child_term->term_id, $taxonomy));
                } else {
                    // 子タームがない場合は、このターム自体を小学校区として追加
                    $all_schools[] = $child_term;
                }
            }
        }

        return $all_schools;
    }
}

// ターム自身、または配下の子タームに投稿があるかを判定
if (!function_exists('school_term_has_posts')) {
    function school_term_has_posts($term, $taxonomy)
    {
        if (!empty($term->count)) {
            return true;
        }

        $children = get_terms(array(
            'taxonomy' => $taxonomy,
            'parent' => $term->term_id,
            'hide_empty' => false,
        ));

        if (is_wp_error($children) || empty($children)) {
            return false;
        }

        foreach ($children as $child) {
            if (school_term_has_posts($child, $taxonomy)) {
                return true;
            }
        }

        return false;
    }
}

// 地域名のマッピング
$region_names = array(
    'hokusei-tiku' => '北勢地域',
    'nakasetiku' => '中勢地域',
    'iga-tiku' => '伊賀地域',
    'nannsei-tiku' => '南勢・東紀州地域',
);

// 小学校区のタームを取得（親タームから子タームを再帰的に取得）
$all_schools = array();
$school_region_structure = array(); // 地域構造を格納（メニュー用）
if (taxonomy_exists('school')) {
    $school_taxonomy = 'school';
    $parent_slugs = array('hokusei-tiku', 'nakasetiku', 'iga-tiku', 'nannsei-tiku');

    foreach ($parent_slugs as $parent_slug) {
        $parent_term = get_term_by('slug', $parent_slug, $school_taxonomy);
        if ($parent_term && !is_wp_error($parent_term)) {
            // 親タームの直接の子タームを取得（市区町村など）
            $direct_children = get_terms(array(
                'taxonomy' => $school_taxonomy,
                'parent' => $parent_term->term_id,
                'hide_empty' => false,
                'orderby' => 'name',
                'order' => 'ASC',
            ));

            if (!is_wp_error($direct_children) && !empty($direct_children)) {
                // 投稿がある子タームのみをフィルタリング
                $filtered_children = array_filter($direct_children, function ($term) use ($school_taxonomy) {
                    return school_term_has_posts($term, $school_taxonomy);
                });

                if (!empty($filtered_children)) {
                    $region_name = isset($region_names[$parent_slug]) ? $region_names[$parent_slug] : $parent_term->name;
                    $school_region_structure[$parent_slug] = array(
                        'name' => $region_name,
                        'term' => $parent_term,
                        'children' => $filtered_children,
                    );
                }
            }

            // 全ての子タームを再帰的に取得（リスト表示用）
            $child_schools = get_all_child_schools($parent_term->term_id, $school_taxonomy);
            $all_schools = array_merge(
                $all_schools,
                array_filter($child_schools, function ($term) {
                    return !empty($term->count);
                })
            );
        }
    }

    // 件数でソート（降順）
    if (!empty($all_schools)) {
        usort($all_schools, function ($a, $b) {
            return $b->count - $a->count;
        });
    }
}

// 小学校区の地域→市区町村→学校の完全構造を構築（地域選択時に使用）
$school_full_structure = array();
if (taxonomy_exists('school')) {
    $sf_taxonomy = 'school';
    $sf_parent_slugs = array('hokusei-tiku', 'nakasetiku', 'iga-tiku', 'nannsei-tiku');

    foreach ($sf_parent_slugs as $sf_slug) {
        $sf_parent = get_term_by('slug', $sf_slug, $sf_taxonomy);
        if (!$sf_parent || is_wp_error($sf_parent)) continue;

        $sf_municipalities = get_terms(array(
            'taxonomy' => $sf_taxonomy,
            'parent'   => $sf_parent->term_id,
            'hide_empty' => false,
            'orderby'  => 'name',
            'order'    => 'ASC',
        ));
        if (is_wp_error($sf_municipalities) || empty($sf_municipalities)) continue;

        $sf_munis = array();
        foreach ($sf_municipalities as $sf_muni) {
            if (!school_term_has_posts($sf_muni, $sf_taxonomy)) continue;

            $sf_schools = get_terms(array(
                'taxonomy' => $sf_taxonomy,
                'parent'   => $sf_muni->term_id,
                'hide_empty' => true,
                'orderby'  => 'name',
                'order'    => 'ASC',
            ));

            $sf_munis[] = array(
                'term'    => $sf_muni,
                'schools' => (!is_wp_error($sf_schools) && !empty($sf_schools)) ? array_values($sf_schools) : array(),
            );
        }

        if (!empty($sf_munis)) {
            $sf_name = isset($region_names[$sf_slug]) ? $region_names[$sf_slug] : $sf_parent->name;
            $school_full_structure[$sf_slug] = array(
                'name'           => $sf_name,
                'slug'           => $sf_slug,
                'municipalities' => $sf_munis,
            );
        }
    }
}

// 小学校区名のひらがなマッピング
if (!function_exists('get_school_hiragana_map')) {
    function get_school_hiragana_map()
    {
        return array(
            // あ行
            '阿児' => 'あご',
            '旭が丘' => 'あさひがおか',
            '明野' => 'あきの',
            '有馬' => 'ありま',
            '井田川' => 'いだがわ',
            '井戸' => 'いど',
            '一ノ宮かんべ' => 'いちのみやかんべ',
            '一ノ宮神戸' => 'いちのみやかんべ',
            '員弁東' => 'いなべひがし',
            '一身田' => 'いしんでん',
            '鵜方' => 'うがた',
            '大谷台' => 'おおたにだい',
            '大山田北' => 'おおやまだきた',
            '大山田東' => 'おおやまだひがし',
            '尾鷲' => 'おわせ',
            // か行
            '海蔵' => 'かいぞう',
            '亀山西' => 'かめやまにし',
            '亀山東' => 'かめやまひがし',
            '神戸' => 'かんべ',
            '桔梗が丘' => 'ききょうがおか',
            '蔵持' => 'くらもち',
            '敬和' => 'けいわ',
            '厚生' => 'こうせい',
            // さ行
            '精義' => 'せいぎ',
            '志摩' => 'しま',
            '修道' => 'しゅうどう',
            '修成' => 'しゅうせい',
            '新町' => 'しんまち',
            // た行
            '大安' => 'たいあん',
            '中央' => 'ちゅうおう',
            '中部西' => 'ちゅうぶにし',
            '常磐' => 'ときわ',
            'つつじが丘' => 'つつじがおか',
            // な行
            '中瀬' => 'なかぜ',
            // は行
            '浜田' => 'はまだ',
            '陽だまりの丘' => 'ひだまりのおか',
            '藤原' => 'ふじわら',
            '府中小' => 'ふちゅうしょう',
            // ま行
            '牧田' => 'まきた',
            '明倫' => 'めいりん',
            '御薗' => 'みその',
            '宮之上' => 'みやのうえ',
            '松江' => 'まつえ',
            // や行
            '養正' => 'ようせい',
        );
    }
}

// 小学校区名からひらがな読みを取得する関数
if (!function_exists('get_school_hiragana')) {
    function get_school_hiragana($school_name)
    {
        // 小学校区専用のマッピング
        $school_hiragana_map = get_school_hiragana_map();

        // 完全一致を試す
        if (isset($school_hiragana_map[$school_name])) {
            return $school_hiragana_map[$school_name];
        }

        // スペースや全角スペースを除去して再試行
        $school_name_trimmed = trim($school_name);
        if (isset($school_hiragana_map[$school_name_trimmed])) {
            return $school_hiragana_map[$school_name_trimmed];
        }

        // 部分文字列マッチング
        foreach ($school_hiragana_map as $map_key => $map_value) {
            if (mb_strpos($school_name, $map_key) !== false || mb_strpos($map_key, $school_name) !== false) {
                return $map_value;
            }
        }

        // 路線のマッピングも試す（フォールバック）
        $route_hiragana_map = get_route_hiragana_map();
        if (isset($route_hiragana_map[$school_name])) {
            return $route_hiragana_map[$school_name];
        }

        if (isset($route_hiragana_map[$school_name_trimmed])) {
            return $route_hiragana_map[$school_name_trimmed];
        }

        // 部分文字列マッチング（路線マップ）
        foreach ($route_hiragana_map as $map_key => $map_value) {
            if (mb_strpos($school_name, $map_key) !== false || mb_strpos($map_key, $school_name) !== false) {
                return $map_value;
            }
        }

        return '';
    }
}
?>
<div id="js-scroll" class="p-route">
    <div class="p-route__inner l-inner">
        <div class="p-route__wrapper">
            <!-- タブ -->
            <div class="p-route__tabs">
                <button type="button" class="p-route__tab-btn is-active" data-tab="route">
                    <span class="p-route__header-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="m21 21-4.35-4.35"></path>
                        </svg>
                    </span>
                    <span class="p-route__header-text">路線で探す</span>
                </button>
                <button type="button" class="p-route__tab-btn" data-tab="school">
                    <span class="p-route__header-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="m21 21-4.35-4.35"></path>
                        </svg>
                    </span>
                    <span class="p-route__header-text">小学校区で探す</span>
                </button>
            </div>
            <!-- 路線タブコンテンツ -->
            <div class="p-route__tab-content" data-tab-content="route">
                <!-- フィルターセクション -->
                <div class="p-route__filters">
                    <!-- ひらがなフィルター -->
                    <div class="p-route__hiragana">
                        <?php foreach ($hiragana_groups as $hiragana) : ?>
                            <button type="button" class="p-route__hiragana-btn" data-hiragana="<?php echo esc_attr($hiragana); ?>" onclick="return false;">
                                <span><?php echo esc_html($hiragana); ?></span>
                                <span class="p-route__hiragana-arrow">▼</span>
                            </button>
                        <?php endforeach; ?>
                    </div>
                    <!-- 地域選択（路線） -->
                    <div class="p-route__region">
                        <form class="p-route__region-form" onsubmit="return false;">
                            <select class="p-route__region-select" name="region" data-filter-tab="route">
                                <option value="">路線を選択してください</option>
                                <?php if (!empty($route_region_structure)) : ?>
                                    <?php foreach ($route_region_structure as $rslug => $rdata) : ?>
                                        <option value="<?php echo esc_attr($rslug); ?>"><?php echo esc_html($rdata['name']); ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </form>
                    </div>
                </div>
                <!-- 路線リスト -->
                <div class="p-route__list">
                    <?php if (!empty($all_routes)) : ?>
                        <ul class="p-route__items">
                            <?php
                            $loop_index = 0;
                            foreach ($all_routes as $route) :
                                // 路線名からひらがな読みを取得
                                $route_hiragana = get_route_hiragana($route->name);
                                // ひらがなの最初の文字から行を判定
                                $hiragana_row = get_hiragana_row($route_hiragana);

                                // デバッグ用（開発時のみコメントアウトを外す）
                                // if (empty($hiragana_row)) {
                                //     error_log('Route name not found in map: ' . $route->name);
                                // }

                                // 初期表示は件数の多い上位5つのみ表示
                                $is_initial_display = ($loop_index < 5);
                            ?>
                                <li class="p-route__item" data-hiragana-row="<?php echo esc_attr($hiragana_row); ?>" data-route-name="<?php echo esc_attr($route->name); ?>" data-route-count="<?php echo esc_attr($route->count); ?>" data-route-hiragana="<?php echo esc_attr($route_hiragana); ?>" data-region-slug="<?php echo esc_attr(isset($route->_region_slug) ? $route->_region_slug : ''); ?>" data-ancestors="<?php echo esc_attr(isset($route->_ancestors) ? $route->_ancestors : ''); ?>" data-route-slug="<?php echo esc_attr($route->slug); ?>" <?php echo $is_initial_display ? '' : 'style="display: none;"'; ?>>
                                    <?php
                                    // archive-property.phpへのリンクを生成（routeパラメータ付き）
                                    $archive_link = add_query_arg('route', $route->slug, get_post_type_archive_link('property'));
                                    ?>
                                    <a href="<?php echo esc_url($archive_link); ?>" class="p-route__link">
                                        <div class="p-route__link-content">
                                            <span class="p-route__name"><?php echo esc_html($route->name); ?></span>
                                            <span class="p-route__count"><?php echo esc_html($route->count); ?>件</span>
                                        </div>
                                        <span class="p-route__arrow">></span>
                                    </a>
                                </li>
                            <?php
                                $loop_index++;
                            endforeach; ?>
                        </ul>
                    <?php else : ?>
                        <p class="p-route__no-results">路線が見つかりませんでした。</p>
                    <?php endif; ?>
                </div>
            </div>
            <!-- 小学校区タブコンテンツ -->
            <div class="p-route__tab-content" data-tab-content="school" style="display: none;">
                <!-- フィルターセクション -->
                <div class="p-route__filters">
                    <!-- ひらがなフィルター -->
                    <div class="p-route__hiragana">
                        <?php foreach ($hiragana_groups as $hiragana) : ?>
                            <button type="button" class="p-route__hiragana-btn" data-hiragana="<?php echo esc_attr($hiragana); ?>" data-tab="school" onclick="return false;">
                                <span><?php echo esc_html($hiragana); ?></span>
                                <span class="p-route__hiragana-arrow">▼</span>
                            </button>
                        <?php endforeach; ?>
                    </div>
                    <!-- 地域選択（小学校区） -->
                    <div class="p-route__region">
                        <form class="p-route__region-form" onsubmit="return false;">
                            <select class="p-route__region-select" name="region" data-filter-tab="school">
                                <option value="">地域を選択してください</option>
                                <?php if (!empty($school_full_structure)) : ?>
                                    <?php foreach ($school_full_structure as $sf_slug => $sf_data) : ?>
                                        <option value="<?php echo esc_attr($sf_slug); ?>"><?php echo esc_html($sf_data['name']); ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </form>
                    </div>
                </div>
                <!-- 小学校区リスト -->
                <div class="p-route__list">
                    <!-- デフォルト表示（地域未選択時：ひらがなフィルタ＋上位5件） -->
                    <div class="p-route__school-default">
                        <?php if (!empty($all_schools)) : ?>
                            <ul class="p-route__items">
                                <?php
                                $school_loop_index = 0;
                                foreach ($all_schools as $school) :
                                    $school_hiragana = get_school_hiragana($school->name);
                                    $hiragana_row = get_hiragana_row($school_hiragana);
                                    $is_initial_display = ($school_loop_index < 5);

                                    $parent_term_obj = get_term($school->parent, 'school');
                                    $parent_slug = ($parent_term_obj && !is_wp_error($parent_term_obj)) ? $parent_term_obj->slug : '';
                                ?>
                                    <li class="p-route__item" data-hiragana-row="<?php echo esc_attr($hiragana_row); ?>" data-school-name="<?php echo esc_attr($school->name); ?>" data-school-count="<?php echo esc_attr($school->count); ?>" data-school-hiragana="<?php echo esc_attr($school_hiragana); ?>" data-region-slug="<?php echo esc_attr($parent_slug); ?>" <?php echo $is_initial_display ? '' : 'style="display: none;"'; ?>>
                                        <?php $archive_link = add_query_arg('school_items[]', $school->slug, get_post_type_archive_link('property')); ?>
                                        <a href="<?php echo esc_url($archive_link); ?>" class="p-route__link">
                                            <div class="p-route__link-content">
                                                <span class="p-route__name"><?php echo esc_html($school->name); ?></span>
                                                <span class="p-route__count"><?php echo esc_html($school->count); ?>件</span>
                                            </div>
                                            <span class="p-route__arrow">></span>
                                        </a>
                                    </li>
                                <?php
                                    $school_loop_index++;
                                endforeach; ?>
                            </ul>
                        <?php else : ?>
                            <p class="p-route__no-results">小学校区が見つかりませんでした。</p>
                        <?php endif; ?>
                    </div>
                    <!-- 地域別グループ表示（地域選択時に表示） -->
                    <?php foreach ($school_full_structure as $sf_region_slug => $sf_region_data) : ?>
                        <div class="p-route__school-region" data-school-region="<?php echo esc_attr($sf_region_slug); ?>" style="display: none;">
                            <?php foreach ($sf_region_data['municipalities'] as $sf_muni_data) : ?>
                                <div class="p-route__school-city-group">
                                    <h4 class="p-route__school-city-name"><?php echo esc_html($sf_muni_data['term']->name); ?></h4>
                                    <ul class="p-route__items">
                                        <?php if ($sf_muni_data['term']->count > 0) : ?>
                                            <li class="p-route__item">
                                                <a href="<?php echo esc_url(add_query_arg('school_items[]', $sf_muni_data['term']->slug, get_post_type_archive_link('property'))); ?>" class="p-route__link">
                                                    <div class="p-route__link-content">
                                                        <span class="p-route__name"><?php echo esc_html($sf_muni_data['term']->name); ?>（全域）</span>
                                                        <span class="p-route__count"><?php echo esc_html($sf_muni_data['term']->count); ?>件</span>
                                                    </div>
                                                    <span class="p-route__arrow">></span>
                                                </a>
                                            </li>
                                        <?php endif; ?>
                                        <?php foreach ($sf_muni_data['schools'] as $sf_school) : ?>
                                            <li class="p-route__item">
                                                <a href="<?php echo esc_url(add_query_arg('school_items[]', $sf_school->slug, get_post_type_archive_link('property'))); ?>" class="p-route__link">
                                                    <div class="p-route__link-content">
                                                        <span class="p-route__name"><?php echo esc_html($sf_school->name); ?></span>
                                                        <span class="p-route__count"><?php echo esc_html($sf_school->count); ?>件</span>
                                                    </div>
                                                    <span class="p-route__arrow">></span>
                                                </a>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    var routeSelectHierarchy = <?php echo wp_json_encode(isset($route_select_hierarchy) ? $route_select_hierarchy : new stdClass()); ?>;
</script>