<?php get_header(); ?>
<div class="p-search">
    <?php get_template_part('template-parts/breadcrumb'); ?>
    <div class="p-search__inner">
        <div class="p-search__wrapper">
            <h1 class="p-search__ttl p-title --03">
                物件検索
            </h1>
            <p>条件を指定して検索できます。</p>
        </div>
        <div class="p-search__container">
            <!-- 種別で検索 -->
            <?php
            $category_tax = 'land-category';
            $all_terms = [];

            // 親ターム「category-buy」を取得
            $category_buy_parent = get_term_by('slug', 'category-buy', $category_tax);
            if ($category_buy_parent && !is_wp_error($category_buy_parent)) {
                // category-buyの子タームを取得
                $category_buy_children = get_terms([
                    'taxonomy'   => $category_tax,
                    'parent'     => (int) $category_buy_parent->term_id,
                    'hide_empty' => false,
                    'orderby'    => 'menu_order',
                    'order'      => 'ASC',
                ]);

                if (!is_wp_error($category_buy_children) && !empty($category_buy_children)) {
                    $all_terms = array_merge($all_terms, $category_buy_children);
                }
            }

            // 親ターム「borrow」を取得
            $borrow_parent = get_term_by('slug', 'borrow', $category_tax);
            if ($borrow_parent && !is_wp_error($borrow_parent)) {
                // borrowの子タームを取得
                $borrow_children = get_terms([
                    'taxonomy'   => $category_tax,
                    'parent'     => (int) $borrow_parent->term_id,
                    'hide_empty' => false,
                    'orderby'    => 'menu_order',
                    'order'      => 'ASC',
                ]);

                if (!is_wp_error($borrow_children) && !empty($borrow_children)) {
                    $all_terms = array_merge($all_terms, $borrow_children);
                }
            }

            // 重複を削除（同じタームが複数回含まれる可能性があるため）
            $unique_terms = [];
            $seen_slugs = [];
            foreach ($all_terms as $term) {
                if (!in_array($term->slug, $seen_slugs)) {
                    $unique_terms[] = $term;
                    $seen_slugs[] = $term->slug;
                }
            }

            if (!empty($unique_terms)) :
            ?>
                <section class="p-searchCommitmentSearch">
                    <div class="p-searchCommitmentSearch__header">
                        <h2 class="p-searchCommitmentSearch__ttl">種別から検索</h2>
                    </div>
                    <div class="p-searchCommitmentSearch__content">
                        <div class="p-searchCommitmentSelect">
                            <div class="p-searchCommitmentSelect__items">
                                <?php foreach ($unique_terms as $term) : ?>
                                    <label class="p-searchCommitmentSelect__item">
                                        <input type="checkbox"
                                            name="land_category_items[]"
                                            value="<?php echo esc_attr($term->slug); ?>"
                                            class="p-searchCommitmentSelect__checkbox">
                                        <span class="p-searchCommitmentSelect__label"><?php echo esc_html($term->name); ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </section>
            <?php
            endif;
            ?>
            <!-- 市区町村で検索 -->
            <?php
            $tax = 'land-area';

            // 親ターム一覧
            $parents = get_terms([
                'taxonomy'   => $tax,
                'parent'     => 0,
                'hide_empty' => false,
                'orderby'    => 'menu_order',
                'order'      => 'ASC',
            ]);

            if (!is_wp_error($parents) && !empty($parents)) :
            ?>
                <section class="p-searchAreaSelect">
                    <div class="p-searchCommitmentSearch__header">
                        <h2 class="p-searchCommitmentSearch__ttl">エリアから検索</h2>
                    </div>
                </section>
                <section class="p-searchAreaSelect">
                    <h3 class="p-searchAreaSelect__heading p-title --06">市区町村を選択</h3>
                    <div class="p-searchAreaSelect__list" data-area-accordion>
                        <?php foreach ($parents as $parent) : ?>
                            <?php
                            // 子ターム
                            $children = get_terms([
                                'taxonomy'   => $tax,
                                'parent'     => (int) $parent->term_id,
                                'hide_empty' => false,
                                'orderby'    => 'menu_order',
                                'order'      => 'ASC',
                            ]);

                            // 親配下の件数（子の合計）
                            $sum = 0;
                            if (!is_wp_error($children) && !empty($children)) {
                                foreach ($children as $c) $sum += (int) $c->count;
                            }
                            ?>
                            <div class="p-searchAreaFilter" data-area-filter>
                                <!-- ★ここが「各親タームのバー」 -->
                                <div class="p-searchAreaFilter__bar">
                                    <div class="p-searchAreaFilter__left">
                                        <p class="p-searchAreaFilter__ttl"><?php echo esc_html($parent->name); ?></p>
                                        <p class="p-searchAreaFilter__count"><?php echo esc_html($sum); ?>件</p>
                                    </div>
                                    <button type="button"
                                        class="p-searchAreaFilter__btn"
                                        data-area-filter-toggle
                                        aria-expanded="false">
                                        地域を選択 <span class="p-searchAreaFilter__chev">▼</span>
                                    </button>
                                </div>
                                <!-- 展開エリア（この親の子タームだけ表示） -->
                                <div class="p-searchAreaFilter__panel --02" data-area-filter-panel aria-hidden="true">
                                    <label class="p-searchAreaFilter__all">
                                        <input type="checkbox" class="p-searchAreaFilter__checkall" data-area-filter-checkall>
                                        <span>すべての地域をチェック（<?php echo esc_html($sum); ?>件）</span>
                                    </label>
                                    <?php if (!is_wp_error($children) && !empty($children)) : ?>
                                        <div class="p-searchAreaFilter__items">
                                            <?php foreach ($children as $child) : ?>
                                                <label class="p-searchAreaFilter__item">
                                                    <input type="checkbox"
                                                        name="land_area_items[]"
                                                        value="<?php echo esc_attr($child->slug); ?>">
                                                    <span class="p-searchAreaFilter__itemText">
                                                        <?php echo esc_html($child->name); ?>
                                                        <span class="p-searchAreaFilter__itemCount">(<?php echo (int)$child->count; ?>件)</span>
                                                    </span>
                                                </label>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php else : ?>
                                        <p class="p-searchAreaFilter__empty">子タームがありません</p>
                                    <?php endif; ?>
                                    <button type="button" class="p-searchAreaFilter__close" data-area-filter-close>閉じる</button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php
            endif;
            ?>
            <!-- 路線で検索 -->
            <?php
            $route_tax = 'route';

            // 親タームのスラッグと名前のマッピング
            $route_parents_slugs = [
                'jr-sanmiya' => 'JR三宮線',
                'jr-meimatu' => 'JR名松線',
                'jr-kisei' => 'JR紀勢本線',
                'jr-kansai' => 'JR関西本線(亀山〜加茂)',
                'jr-nagoya' => 'JR関西本線(名古屋〜亀山)',
                'kintetsu-nagoya' => '近鉄名古屋線',
                'kintetsu-osaka' => '近鉄大阪線',
                'kintetsu-sima' => '近鉄志摩線',
                'kintetsu-suzuka' => '近鉄鈴鹿線',
                'kintetsu-yunoyama' => '近鉄湯の山線',
                'sanki-sanki' => '三岐鉄道三岐線',
                'sanki-hokusei' => '三岐鉄道北勢線',
                'ise-ise' => '伊勢鉄道伊勢線',
                'yourou-tetudou' => '養老鉄道養老線',
                'yokkaichi-asunaro-route_definition' => '四日市あすなろう鉄道八王子線',
                'yokkaichi-naibu-route_definition' => '四日市あすなろう鉄道内部線',
            ];

            // 親タームを取得
            $route_parents = [];
            foreach ($route_parents_slugs as $slug => $name) {
                $term = get_term_by('slug', $slug, $route_tax);
                if ($term && !is_wp_error($term)) {
                    $route_parents[] = $term;
                }
            }

            if (!empty($route_parents)) :
            ?>
                <section class="p-searchAreaSelect">
                    <h2 class="p-searchAreaSelect__heading p-title --06">線路を選択</h2>
                    <div class="p-searchAreaSelect__list" data-area-accordion>
                        <?php foreach ($route_parents as $parent) : ?>
                            <?php
                            // 子ターム（駅）を取得
                            $children = get_terms([
                                'taxonomy'   => $route_tax,
                                'parent'     => (int) $parent->term_id,
                                'hide_empty' => false,
                                'orderby'    => 'menu_order',
                                'order'      => 'ASC',
                            ]);

                            // 親配下の件数（子タームの合計）
                            $sum = 0;
                            if (!is_wp_error($children) && !empty($children)) {
                                foreach ($children as $c) $sum += (int) $c->count;
                            }
                            ?>
                            <div class="p-searchAreaFilter" data-area-filter>
                                <div class="p-searchAreaFilter__bar">
                                    <div class="p-searchAreaFilter__left">
                                        <p class="p-searchAreaFilter__ttl"><?php echo esc_html($parent->name); ?></p>
                                        <p class="p-searchAreaFilter__count"><?php echo esc_html($sum); ?>件</p>
                                    </div>
                                    <button type="button"
                                        class="p-searchAreaFilter__btn"
                                        data-area-filter-toggle
                                        aria-expanded="false">
                                        駅名を選択 <span class="p-searchAreaFilter__chev">▼</span>
                                    </button>
                                </div>
                                <div class="p-searchAreaFilter__panel --02" data-area-filter-panel aria-hidden="true">
                                    <label class="p-searchAreaFilter__all">
                                        <input type="checkbox" class="p-searchAreaFilter__checkall" data-area-filter-checkall>
                                        <span>すべての駅をチェック（<?php echo esc_html($sum); ?>件）</span>
                                    </label>
                                    <?php if (!is_wp_error($children) && !empty($children)) : ?>
                                        <div class="p-searchAreaFilter__items">
                                            <?php foreach ($children as $child) : ?>
                                                <label class="p-searchAreaFilter__item">
                                                    <input type="checkbox"
                                                        name="route_items[]"
                                                        value="<?php echo esc_attr($child->slug); ?>">
                                                    <span class="p-searchAreaFilter__itemText">
                                                        <?php echo esc_html($child->name); ?>
                                                        <span class="p-searchAreaFilter__itemCount">(<?php echo (int)$child->count; ?>件)</span>
                                                    </span>
                                                </label>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php else : ?>
                                        <p class="p-searchAreaFilter__empty">駅がありません</p>
                                    <?php endif; ?>
                                    <button type="button" class="p-searchAreaFilter__close" data-area-filter-close>閉じる</button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>
                <!-- 徒歩時間選択 -->
                <?php
                // ACFフィールドの選択肢を取得
                $walk_station_choices = [];

                if (function_exists('get_field_object')) {
                    /** @var array|null $walk_station_field */
                    $walk_station_field = get_field_object('walk-station');
                    if ($walk_station_field && isset($walk_station_field['choices']) && is_array($walk_station_field['choices'])) {
                        $walk_station_choices = $walk_station_field['choices'];
                    }
                }

                // ACFフィールドが設定されていない場合はデフォルトの選択肢を使用
                if (empty($walk_station_choices)) {
                    $walk_station_choices = [
                        '指定しない' => '指定しない',
                        '5分' => '5分',
                        '10分' => '10分',
                        '15分' => '15分',
                        '20分' => '20分',
                        '30分' => '30分',
                    ];
                }

                if (!empty($walk_station_choices)) :
                ?>
                    <section class="p-searchPropertyInfo">
                        <h2 class="p-searchPropertyInfo__heading p-title --06">上記で選択した駅から徒歩</h2>
                        <div class="p-searchPropertyInfo__list">
                            <div class="p-searchPropertyInfo__item">
                                <div class="p-searchBuiltYearSelect">
                                    <div class="p-searchBuiltYearSelect__items">
                                        <?php
                                        $first = true;
                                        foreach ($walk_station_choices as $value => $label) :
                                        ?>
                                            <label class="p-searchBuiltYearSelect__item">
                                                <input type="radio"
                                                    name="walk_station"
                                                    value="<?php echo esc_attr($value); ?>"
                                                    class="p-searchBuiltYearSelect__radio"
                                                    <?php echo $first ? 'checked' : ''; ?>>
                                                <span class="p-searchBuiltYearSelect__label"><?php echo esc_html($label); ?></span>
                                            </label>
                                        <?php
                                            $first = false;
                                        endforeach;
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                <?php endif; ?>
            <?php endif; ?>
            <!-- 価格から検索 -->
            <?php
            // 価格の選択肢を生成（500万円~1億円、500万円単位）
            $price_min_options = [];
            $price_min_options[''] = '下限なし';
            for ($i = 500; $i <= 10000; $i += 500) {
                if ($i >= 1000) {
                    // 1000万円以上はカンマ区切りで「万円」表記
                    $price_min_options[$i] = number_format($i) . '万円';
                } else {
                    $price_min_options[$i] = $i . '万円';
                }
            }

            $price_max_options = [];
            $price_max_options[''] = '上限なし';
            for ($i = 500; $i <= 10000; $i += 500) {
                if ($i >= 1000) {
                    // 1000万円以上はカンマ区切りで「万円」表記
                    $price_max_options[$i] = number_format($i) . '万円';
                } else {
                    $price_max_options[$i] = $i . '万円';
                }
            }
            ?>
            <section class="p-searchCommitmentSearch">
                <div class="p-searchCommitmentSearch__header">
                    <h2 class="p-searchCommitmentSearch__ttl">価格から検索</h2>
                </div>
                <div class="p-searchCommitmentSearch__content">
                    <h3 class="p-searchCommitmentSearch__heading p-title --06">価格を選択</h3>
                    <div class="p-searchAreaRange">
                        <label class="p-searchAreaRange__field">
                            <select name="price_min" class="p-searchAreaRange__select">
                                <?php foreach ($price_min_options as $value => $label) : ?>
                                    <option value="<?php echo esc_attr($value); ?>"><?php echo esc_html($label); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <span class="p-searchAreaRange__separator">~</span>
                        <label class="p-searchAreaRange__field">
                            <select name="price_max" class="p-searchAreaRange__select">
                                <?php foreach ($price_max_options as $value => $label) : ?>
                                    <option value="<?php echo esc_attr($value); ?>"><?php echo esc_html($label); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                    </div>
                </div>
            </section>
            <!-- 物件の状態から検索 -->
            <?php
            // 土地面積の選択肢を生成（100~1000、100単位）
            $land_area_options = [];
            $land_area_options[''] = '下限なし';
            for ($i = 100; $i <= 1000; $i += 100) {
                $land_area_options[$i] = $i . 'm²';
            }

            // 建物面積の選択肢を生成（100~1000、100単位）
            $use_area_options = [];
            $use_area_options[''] = '下限なし';
            for ($i = 100; $i <= 1000; $i += 100) {
                $use_area_options[$i] = $i . 'm²';
            }
            ?>
            <section class="p-searchCommitmentSearch">
                <div class="p-searchCommitmentSearch__header">
                    <h2 class="p-searchCommitmentSearch__ttl">物件の状態から検索</h2>
                </div>
                <div class="p-searchCommitmentSearch__content">
                    <div class="p-searchAreaRangeContainer">
                        <div class="p-searchAreaRangeItem">
                            <h3 class="p-searchAreaRangeItem__label">土地面積 (m²)</h3>
                            <div class="p-searchAreaRange">
                                <label class="p-searchAreaRange__field">
                                    <select name="land_area_min" class="p-searchAreaRange__select">
                                        <?php foreach ($land_area_options as $value => $label) : ?>
                                            <option value="<?php echo esc_attr($value); ?>"><?php echo esc_html($label); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </label>
                                <span class="p-searchAreaRange__separator">~</span>
                                <label class="p-searchAreaRange__field">
                                    <select name="land_area_max" class="p-searchAreaRange__select">
                                        <?php
                                        $land_area_max_options = $land_area_options;
                                        $land_area_max_options[''] = '上限なし';
                                        foreach ($land_area_max_options as $value => $label) :
                                        ?>
                                            <option value="<?php echo esc_attr($value); ?>"><?php echo esc_html($label); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </label>
                            </div>
                        </div>
                        <div class="p-searchAreaRangeItem">
                            <h3 class="p-searchAreaRangeItem__label">建物(専有)面積</h3>
                            <div class="p-searchAreaRange">
                                <label class="p-searchAreaRange__field">
                                    <select name="use_area_min" class="p-searchAreaRange__select">
                                        <?php foreach ($use_area_options as $value => $label) : ?>
                                            <option value="<?php echo esc_attr($value); ?>"><?php echo esc_html($label); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </label>
                                <span class="p-searchAreaRange__separator">~</span>
                                <label class="p-searchAreaRange__field">
                                    <select name="use_area_max" class="p-searchAreaRange__select">
                                        <?php
                                        $use_area_max_options = $use_area_options;
                                        $use_area_max_options[''] = '上限なし';
                                        foreach ($use_area_max_options as $value => $label) :
                                        ?>
                                            <option value="<?php echo esc_attr($value); ?>"><?php echo esc_html($label); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- 間取り -->
            <?php
            // 親ターム「madori」を取得
            $floor_plan_parent = get_term_by('slug', 'madori', 'floor_plan');

            if ($floor_plan_parent && !is_wp_error($floor_plan_parent)) {
                // 親タームの子タームを取得
                $floor_plan_children = get_terms([
                    'taxonomy'   => 'floor_plan',
                    'parent'     => (int) $floor_plan_parent->term_id,
                    'hide_empty' => false,
                    'orderby'    => 'menu_order',
                    'order'      => 'ASC',
                ]);

                if (!is_wp_error($floor_plan_children) && !empty($floor_plan_children)) :
            ?>
                    <section class="p-searchPropertyInfo">
                        <h2 class="p-searchPropertyInfo__heading p-title --06">間取り</h2>
                        <div class="p-searchPropertyInfo__list">
                            <div class="p-searchPropertyInfo__item">
                                <div class="p-searchCommitmentSelect">
                                    <div class="p-searchCommitmentSelect__items">
                                        <?php foreach ($floor_plan_children as $term) : ?>
                                            <label class="p-searchCommitmentSelect__item">
                                                <input type="checkbox"
                                                    name="floor_plan_items[]"
                                                    value="<?php echo esc_attr($term->slug); ?>"
                                                    class="p-searchCommitmentSelect__checkbox">
                                                <span class="p-searchCommitmentSelect__label"><?php echo esc_html($term->name); ?></span>
                                            </label>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
            <?php
                endif;
            }
            ?>
            <!-- 物件条件 -->
            <?php
            // 親ターム「info-property」を取得
            $property_info_parent = get_term_by('slug', 'info-property', 'property_conditions');

            if ($property_info_parent && !is_wp_error($property_info_parent)) {
                // 親タームの子タームを取得
                $property_info_children = get_terms([
                    'taxonomy'   => 'property_conditions',
                    'parent'     => (int) $property_info_parent->term_id,
                    'hide_empty' => false,
                    'orderby'    => 'menu_order',
                    'order'      => 'ASC',
                ]);

                if (!is_wp_error($property_info_children) && !empty($property_info_children)) :
            ?>
                    <section class="p-searchPropertyInfo">
                        <h2 class="p-searchPropertyInfo__heading p-title --06">物件情報</h2>
                        <div class="p-searchPropertyInfo__list">
                            <div class="p-searchPropertyInfo__item">
                                <div class="p-searchCommitmentSelect">
                                    <div class="p-searchCommitmentSelect__items">
                                        <?php foreach ($property_info_children as $term) : ?>
                                            <label class="p-searchCommitmentSelect__item">
                                                <input type="checkbox"
                                                    name="property_conditions_items[]"
                                                    value="<?php echo esc_attr($term->slug); ?>"
                                                    class="p-searchCommitmentSelect__checkbox">
                                                <span class="p-searchCommitmentSelect__label"><?php echo esc_html($term->name); ?></span>
                                            </label>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
            <?php
                endif;
            }
            ?>
            <!-- 築年数 -->
            <?php
            // ACFフィールドの選択肢を取得
            $built_year_choices = [];

            if (function_exists('get_field_object')) {
                /** @var array|null $built_year_field */
                $built_year_field = get_field_object('built_year_month');
                if ($built_year_field && isset($built_year_field['choices']) && is_array($built_year_field['choices'])) {
                    $built_year_choices = $built_year_field['choices'];
                }
            }

            // ACFフィールドが設定されていない場合はデフォルトの選択肢を使用
            if (empty($built_year_choices)) {
                $built_year_choices = [
                    '指定しない' => '指定しない',
                    '1年未満' => '1年未満',
                    '5年以内' => '5年以内',
                    '10年以内' => '10年以内',
                    '15年以内' => '15年以内',
                    '20年以内' => '20年以内',
                ];
            }

            if (!empty($built_year_choices)) :
            ?>
                <section class="p-searchAreaSelect">
                    <h2 class="p-searchAreaSelect__heading p-title --06">築年数を選択</h2>
                    <div class="p-searchAreaSelect__list p-searchBuiltYearSelect">
                        <div class="p-searchBuiltYearSelect__items">
                            <?php
                            $first = true;
                            foreach ($built_year_choices as $value => $label) :
                            ?>
                                <label class="p-searchBuiltYearSelect__item">
                                    <input type="radio"
                                        name="built_year_month"
                                        value="<?php echo esc_attr($value); ?>"
                                        class="p-searchBuiltYearSelect__radio"
                                        <?php echo $first ? 'checked' : ''; ?>>
                                    <span class="p-searchBuiltYearSelect__label"><?php echo esc_html($label); ?></span>
                                </label>
                            <?php
                                $first = false;
                            endforeach;
                            ?>
                        </div>
                    </div>
                </section>
            <?php endif; ?>
            <!-- こだわり検索 -->
            <?php
            // 親ターム「commitment」を取得
            $commitment_parent = get_term_by('slug', 'commitment', 'conditions');

            if ($commitment_parent && !is_wp_error($commitment_parent)) {
                // 親タームの子タームを取得
                $commitment_children = get_terms([
                    'taxonomy'   => 'conditions',
                    'parent'     => (int) $commitment_parent->term_id,
                    'hide_empty' => false,
                    'orderby'    => 'menu_order',
                    'order'      => 'ASC',
                ]);

                if (!is_wp_error($commitment_children) && !empty($commitment_children)) :
            ?>
                    <section class="p-searchCommitmentSearch">
                        <div class="p-searchCommitmentSearch__header">
                            <h2 class="p-searchCommitmentSearch__ttl p-ttl">こだわり条件から検索</h2>
                        </div>
                        <div class="p-searchCommitmentSearch__content">
                            <h3 class="p-searchCommitmentSearch__heading p-title --06">物件の特徴</h3>
                            <div class="p-searchCommitmentSelect">
                                <div class="p-searchCommitmentSelect__items">
                                    <?php foreach ($commitment_children as $term) : ?>
                                        <label class="p-searchCommitmentSelect__item">
                                            <input type="checkbox"
                                                name="conditions_items[]"
                                                value="<?php echo esc_attr($term->slug); ?>"
                                                class="p-searchCommitmentSelect__checkbox">
                                            <span class="p-searchCommitmentSelect__label"><?php echo esc_html($term->name); ?></span>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </section>
            <?php
                endif;
            }
            ?>
        </div>
        <!-- 検索結果件数と検索ボタン -->
        <div class="p-searchResult">
            <div class="p-searchResult__inner l-inner">
                <p class="p-searchResult__count">
                    選択した対応物件 <span class="p-searchResult__number" id="search-result-count">0</span>件
                </p>
                <form method="get" action="<?php echo esc_url(get_post_type_archive_link('property')); ?>" id="search-form" class="p-searchResult__form">
                    <!-- すべての検索条件をhidden inputとして保持 -->
                    <input type="hidden" name="from_search" value="1">
                    <div id="search-hidden-inputs"></div>
                    <button type="submit" class="p-searchResult__button">
                        選択した条件で検索する<span>></span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php get_footer(); ?>