<?php get_header(); ?>
<section class="p-single">
    <div class="p-single__inner">
        <?php get_template_part('template-parts/breadcrumb'); ?>
        <?php
        // 投稿のland-categoryタクソノミーからカテゴリー名を取得してタイトル・リードに反映
        $h1_land_categories = get_the_terms(get_the_ID(), 'land-category');
        $h1_category_name = '物件情報';
        $lead_category_name = '物件';
        if ($h1_land_categories && !is_wp_error($h1_land_categories) && !empty($h1_land_categories)) {
            $lead_category_name = $h1_land_categories[0]->name;
            $h1_category_name = $lead_category_name . 'を探す';
        }
        ?>
        <h1 class="p-single__ttl p-title --03">住宅情報</h1>
        <div class="p-single__container">
            <aside class="p-single__sidebar">
                <?php get_template_part('template-parts/single-property-sidebar'); ?>
            </aside>
            <div class="p-single__main">
                <div class="p-single__wrapper">
                    <?php
                    // property_conditions タクソノミーから info-buy をチェック
                    $property_conditions = get_the_terms(get_the_ID(), 'property_conditions');
                    $has_info_buy = false;
                    if (!empty($property_conditions) && !is_wp_error($property_conditions)) {
                        foreach ($property_conditions as $condition) {
                            if ($condition->slug === 'info-buy') {
                                $has_info_buy = true;
                                break;
                            }
                        }
                    }
                    ?>
                    <?php if ($has_info_buy) : ?>
                        <div class="p-single__soldBadge">売却済み</div>
                    <?php endif; ?>
                    <div class="p-single__body">
                        <?php
                        // land-categoryタクソノミからタームを取得（最初の1つだけ）
                        $land_categories = get_the_terms(get_the_ID(), 'land-category');
                        if ($land_categories && !is_wp_error($land_categories) && !empty($land_categories)) {
                            $land_category = $land_categories[0]; // 最初の1つだけ取得
                        ?>
                            <span class="p-single__tag"><?php echo esc_html($land_category->name); ?></span>
                        <?php } ?>
                        <h2 class="p-single__title"><?php echo esc_html(get_the_title()); ?></h2>
                    </div>
                    <div class="p-single__content --02">
                        <?php
                        $single_row_fields = [
                            'barukoni',
                            'property_access',
                            'road_access',
                            'parking',
                            'property_status',
                            'ok-facilities',
                            'facilities',
                            'renovation_history',
                            'remodeling_history',
                            'contract_termtime',
                            'building_condition',
                            'open-info',
                            'contract_conditions',
                        ];

                        $build_mixed_detail_rows = function ($rows) use ($single_row_fields) {
                            $full_rows = [];
                            $half_rows = [];
                            foreach ($rows as $row) {
                                if (empty($row['value'])) {
                                    continue;
                                }

                                $row['is_full'] = in_array($row['field'], $single_row_fields, true);
                                if ($row['is_full']) {
                                    $full_rows[] = $row;
                                } else {
                                    $half_rows[] = $row;
                                }
                            }

                            $grouped_rows = [];
                            foreach ($full_rows as $row) {
                                $grouped_rows[] = [
                                    'type' => 'full',
                                    'item' => $row,
                                ];
                            }

                            $pending_row = null;
                            foreach ($half_rows as $row) {
                                if ($pending_row === null) {
                                    $pending_row = $row;
                                    continue;
                                }

                                $grouped_rows[] = [
                                    'type' => 'double',
                                    'left' => $pending_row,
                                    'right' => $row,
                                ];
                                $pending_row = null;
                            }

                            if ($pending_row) {
                                $grouped_rows[] = [
                                    'type' => 'double',
                                    'left' => $pending_row,
                                    'right' => null,
                                ];
                            }

                            return $grouped_rows;
                        };

                        $render_detail_value = function ($value) {
                            if (is_array($value)) {
                                $value = implode(' / ', array_filter(array_map('trim', $value)));
                            } elseif (is_object($value)) {
                                $value = method_exists($value, '__toString') ? (string) $value : '';
                            } else {
                                $value = (string) $value;
                            }

                            $value = wp_strip_all_tags($value);
                            $value = preg_replace("/[\r\n\t]+/", ' ', $value);
                            $value = preg_replace('/\s+/', ' ', $value);

                            echo esc_html(trim($value));
                        };

                        $append_detail_unit = function ($value, $unit) {
                            if (is_array($value) || is_object($value)) {
                                return $value;
                            }

                            $value = trim((string) $value);
                            if ($value === '') {
                                return $value;
                            }

                            // 既に単位が含まれている場合はそのまま返す
                            if (preg_match('/(?:m2|㎡|%)$/u', $value)) {
                                return $value;
                            }

                            return $value . $unit;
                        };

                        // 情報詳細セクションのトグルID用カウンタ（設備・特徴／面積・規模など）
                        // 本番環境で未定義警告が出ないよう、ここで初期化しておく
                        $info_detail_toggle_index = 0;

                        // ACFフィールドから画像IDを取得
                        $image_ids = array();
                        if (function_exists('get_field')) {
                            for ($i = 1; $i <= 6; $i++) {
                                $field_name = 'property__img0' . $i;
                                $image_value = get_field($field_name);

                                if (empty($image_value)) {
                                    continue;
                                }

                                $image_id = null;

                                // 数値（ID）の場合
                                if (is_numeric($image_value)) {
                                    $image_id = (int) $image_value;
                                }
                                // 配列（画像オブジェクト）の場合
                                elseif (is_array($image_value)) {
                                    if (isset($image_value['ID'])) {
                                        $image_id = (int) $image_value['ID'];
                                    } elseif (isset($image_value['id'])) {
                                        $image_id = (int) $image_value['id'];
                                    }
                                }

                                // 画像IDが取得でき、画像が存在する場合のみ追加（登録された枚数ぶん表示するため重複は許容）
                                if ($image_id && wp_attachment_is_image($image_id)) {
                                    $image_ids[] = $image_id;
                                }
                            }
                        }

                        if (!empty($image_ids)) :
                        ?>
                            <div class="p-propertyGallery">
                                <div class="p-propertyGallery__main swiper">
                                    <div class="swiper-wrapper">
                                        <?php
                                        foreach ($image_ids as $image_id) :
                                            $image_url = wp_get_attachment_image_url($image_id, 'large');
                                            $image_alt = get_post_meta($image_id, '_wp_attachment_image_alt', true);
                                            if (!$image_url) continue;
                                        ?>
                                            <div class="swiper-slide">
                                                <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($image_alt); ?>" width="800" height="600" loading="lazy" decoding="async">
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                <div class="swiper-button-next" aria-label="次へ">
                                    <img src="<?php echo esc_url(get_template_directory_uri() . '/img/icon/swiper-arrow-next.svg'); ?>" alt="" width="16" height="29" loading="lazy" decoding="async">
                                </div>
                                <div class="swiper-button-prev" aria-label="前へ">
                                    <img src="<?php echo esc_url(get_template_directory_uri() . '/img/icon/swiper-arrow-next.svg'); ?>" alt="" width="16" height="29" loading="lazy" decoding="async">
                                </div>
                                <div class="p-propertyGallery__thumbs swiper">
                                    <div class="swiper-wrapper">
                                        <?php
                                        foreach ($image_ids as $image_id) :
                                            $thumb_url = wp_get_attachment_image_url($image_id, 'medium')
                                                ?: wp_get_attachment_image_url($image_id, 'large')
                                                ?: wp_get_attachment_image_url($image_id, 'full');
                                            $image_alt = get_post_meta($image_id, '_wp_attachment_image_alt', true);
                                            if (!$thumb_url) continue;
                                        ?>
                                            <div class="swiper-slide">
                                                <img src="<?php echo esc_url($thumb_url); ?>" alt="<?php echo esc_attr($image_alt); ?>" width="400" height="300" loading="lazy" decoding="async">
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                        <!-- 基本情報 -->
                        <?php
                        if (function_exists('get_field')) {
                            $building_room = get_field('building_room');
                            $bukken_kind = get_field('bukken_kind');
                            $school_district = get_field('school_district');
                            $property_address = get_field('property_address');
                            $property_address02 = get_field('property_address02');
                            $property_access = get_field('property_access');
                        ?>
                            <section class="p-info-detail --03">
                                <h3 class="p-info-detail__sub--title --02">
                                    <span class="p-info-detail__toggle-text">基本情報</span>
                                </h3>
                                <table class="p-info-detail__table --mixed">
                                    <tbody>
                                        <!-- 建物名/部屋番号 ｜ 物件種目 -->
                                        <tr class="p-info-detail__row p-info-detail__row--double">
                                            <td class="p-info-detail__label p-info-detail__label--half">建物名/部屋番号</td>
                                            <td class="p-info-detail__value p-info-detail__value--half p-info-detail__value--divider">
                                                <?php echo $building_room ? esc_html($building_room) : '&nbsp;'; ?>
                                            </td>
                                            <td class="p-info-detail__label p-info-detail__label--half">物件種目</td>
                                            <td class="p-info-detail__value p-info-detail__value--half">
                                                <?php echo $bukken_kind ? esc_html($bukken_kind) : '&nbsp;'; ?>
                                            </td>
                                        </tr>
                                        <!-- 小学校区 -->
                                        <?php if ($school_district) : ?>
                                            <tr class="p-info-detail__row p-info-detail__row--full">
                                                <td class="p-info-detail__label">小学校区</td>
                                                <td class="p-info-detail__value">
                                                    <?php echo esc_html($school_district); ?>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                        <!-- 所在地 -->
                                        <?php if ($property_address || $property_address02) : ?>
                                            <tr class="p-info-detail__row p-info-detail__row--full">
                                                <td class="p-info-detail__label">所在地</td>
                                                <td class="p-info-detail__value">
                                                    <?php
                                                    $address     = get_field('property_address');
                                                    $street      = get_field('property_address02');
                                                    $show_street = get_field('show_street');

                                                    if ($show_street) {
                                                        $address_parts = array_filter([$address, $street]);
                                                    } else {
                                                        $address_parts = array_filter([$address]);
                                                    }

                                                    echo esc_html(implode(' ', $address_parts));
                                                    ?>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                        <!-- 交通 -->
                                        <?php if ($property_access) : ?>
                                            <tr class="p-info-detail__row p-info-detail__row--full">
                                                <td class="p-info-detail__label">交通</td>
                                                <td class="p-info-detail__value">
                                                    <?php echo esc_html($property_access); ?>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </section>
                        <?php } ?>
                        <!-- 設備・特徴 -->
                        <?php
                        if (function_exists('get_field')) {
                            // レイアウト固定（画像どおり）＆バルコニーは除外
                            $facilities_rows = [
                                ['label' => '設備・条件', 'field' => 'facilities', 'value' => get_field('facilities')],
                                ['label' => '出店可能業種', 'field' => 'ok-facilities', 'value' => get_field('ok-facilities')],
                                ['label' => '上水道', 'field' => 'water_supply', 'value' => get_field('water_supply')],
                                ['label' => '下水道', 'field' => 'sewer_system', 'value' => get_field('sewer_system')],
                                ['label' => 'ガス', 'field' => 'gas_type', 'value' => get_field('gas_type')],
                                ['label' => 'リフォーム履歴', 'field' => 'renovation_history', 'value' => get_field('renovation_history')],
                                ['label' => 'リノベーション履歴', 'field' => 'remodeling_history', 'value' => get_field('remodeling_history')],
                                ['label' => '備考', 'field' => 'remarks', 'value' => get_field('remarks')],
                            ];
                        ?>
                            <?php $facilities_toggle_id = 'p-info-detail-panel-' . (++$info_detail_toggle_index); ?>
                            <section class="p-info-detail --03">
                                <h3 class="p-info-detail__sub--title --02">
                                    <button class="p-info-detail__toggle" type="button" aria-expanded="false" aria-controls="<?php echo esc_attr($facilities_toggle_id); ?>" data-info-detail-toggle>
                                        <span class="p-info-detail__toggle-text">設備・特徴</span>
                                    </button>
                                </h3>
                                <table class="p-info-detail__table --mixed" id="<?php echo esc_attr($facilities_toggle_id); ?>" data-info-detail-panel>
                                    <tbody>
                                        <?php
                                        // 1行目：設備・条件（フル幅）
                                        if (!empty($facilities_rows[0]['value'])) :
                                        ?>
                                            <tr class="p-info-detail__row p-info-detail__row--full">
                                                <td class="p-info-detail__label">
                                                    <?php echo esc_html($facilities_rows[0]['label']); ?>
                                                </td>
                                                <td class="p-info-detail__value">
                                                    <?php $render_detail_value($facilities_rows[0]['value']); ?>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                        <?php
                                        // 2行目：出店可能業種（フル幅）
                                        if (!empty($facilities_rows[1]['value'])) :
                                        ?>
                                            <tr class="p-info-detail__row p-info-detail__row--full">
                                                <td class="p-info-detail__label">
                                                    <?php echo esc_html($facilities_rows[1]['label']); ?>
                                                </td>
                                                <td class="p-info-detail__value">
                                                    <?php $render_detail_value($facilities_rows[1]['value']); ?>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                        <?php
                                        // 3行目：上水道 ｜ 下水道（2カラム）
                                        $water = $facilities_rows[2];
                                        $sewer = $facilities_rows[3];
                                        if (!empty($water['value']) || !empty($sewer['value'])) :
                                        ?>
                                            <tr class="p-info-detail__row p-info-detail__row--double">
                                                <?php if (!empty($water['value'])) : ?>
                                                    <td class="p-info-detail__label p-info-detail__label--half">
                                                        <?php echo esc_html($water['label']); ?>
                                                    </td>
                                                    <td class="p-info-detail__value p-info-detail__value--half p-info-detail__value--divider">
                                                        <?php $render_detail_value($water['value']); ?>
                                                    </td>
                                                <?php endif; ?>
                                                <?php if (!empty($sewer['value'])) : ?>
                                                    <td class="p-info-detail__label p-info-detail__label--half">
                                                        <?php echo esc_html($sewer['label']); ?>
                                                    </td>
                                                    <td class="p-info-detail__value p-info-detail__value--half">
                                                        <?php $render_detail_value($sewer['value']); ?>
                                                    </td>
                                                <?php endif; ?>
                                            </tr>
                                        <?php endif; ?>
                                        <?php
                                        // 4行目：ガス（フル幅）
                                        if (!empty($facilities_rows[4]['value'])) :
                                        ?>
                                            <tr class="p-info-detail__row p-info-detail__row--full">
                                                <td class="p-info-detail__label">
                                                    <?php echo esc_html($facilities_rows[4]['label']); ?>
                                                </td>
                                                <td class="p-info-detail__value">
                                                    <?php $render_detail_value($facilities_rows[4]['value']); ?>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                        <?php
                                        // 5行目：リフォーム履歴（フル幅）
                                        if (!empty($facilities_rows[5]['value'])) :
                                        ?>
                                            <tr class="p-info-detail__row p-info-detail__row--full">
                                                <td class="p-info-detail__label">
                                                    <?php echo esc_html($facilities_rows[5]['label']); ?>
                                                </td>
                                                <td class="p-info-detail__value">
                                                    <?php $render_detail_value($facilities_rows[5]['value']); ?>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                        <?php
                                        // 6行目：リノベーション履歴（フル幅）
                                        if (!empty($facilities_rows[6]['value'])) :
                                        ?>
                                            <tr class="p-info-detail__row p-info-detail__row--full">
                                                <td class="p-info-detail__label">
                                                    <?php echo esc_html($facilities_rows[6]['label']); ?>
                                                </td>
                                                <td class="p-info-detail__value">
                                                    <?php $render_detail_value($facilities_rows[6]['value']); ?>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                        <?php
                                        // 7行目：備考（フル幅）
                                        if (!empty($facilities_rows[7]['value'])) :
                                        ?>
                                            <tr class="p-info-detail__row p-info-detail__row--full">
                                                <td class="p-info-detail__label">
                                                    <?php echo esc_html($facilities_rows[7]['label']); ?>
                                                </td>
                                                <td class="p-info-detail__value">
                                                    <?php $render_detail_value($facilities_rows[7]['value']); ?>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </section>
                        <?php } ?>
                        <!-- 面積・規模 -->
                        <?php
                        if (function_exists('get_field')) {
                            $scale_rows = [
                                ['label' => '土地面積', 'field' => 'land_area', 'value' => $append_detail_unit(get_field('land_area'), 'm2')],
                                ['label' => '使用部分面積', 'field' => 'use_area', 'value' => $append_detail_unit(get_field('use_area'), 'm2')],
                                ['label' => '坪数', 'field' => 'tsubo', 'value' => get_field('tsubo')],
                                ['label' => '間取り', 'field' => 'layout', 'value' => get_field('layout')],
                                ['label' => '階建／階', 'field' => 'floor', 'value' => get_field('floor')],
                                ['label' => "総戸数\n（マンション）", 'field' => 'old-mansyon', 'value' => get_field('old-mansyon')],
                                ['label' => '建物構造・工法', 'field' => 'structure', 'value' => get_field('structure')],
                                ['label' => '築年月（築年数）', 'field' => 'built_year_month', 'value' => get_field('built_year_month')],
                                ['label' => 'バルコニー面積／方角', 'field' => 'barukoni', 'value' => get_field('barukoni')],
                            ];
                        ?>
                            <?php $scale_toggle_id = 'p-info-detail-panel-' . (++$info_detail_toggle_index); ?>
                            <section class="p-info-detail">
                                <h3 class="p-info-detail__sub--title --07">
                                    <button class="p-info-detail__toggle" type="button" aria-expanded="false" aria-controls="<?php echo esc_attr($scale_toggle_id); ?>" data-info-detail-toggle>
                                        <span class="p-info-detail__toggle-text">面積・規模</span>
                                    </button>
                                </h3>
                                <table class="p-info-detail__table --mixed" id="<?php echo esc_attr($scale_toggle_id); ?>" data-info-detail-panel>
                                    <tbody>
                                        <?php
                                        // 画像レイアウトに合わせたペア
                                        // 1: 土地面積 ｜ 使用部分面積
                                        // 2: 坪数 ｜ 間取り
                                        // 3: 階建／階 ｜ 総戸数（マンション）
                                        // 4: 建物構造・工法 ｜ 築年月（築年数）
                                        $scale_pairs = [
                                            [0, 1],
                                            [2, 3],
                                            [4, 5],
                                            [6, 7],
                                        ];

                                        foreach ($scale_pairs as $pair) :
                                            $left  = $scale_rows[$pair[0]] ?? null;
                                            $right = $scale_rows[$pair[1]] ?? null;

                                            $has_left  = $left && !empty($left['value']);
                                            $has_right = $right && !empty($right['value']);

                                            if (!$has_left && !$has_right) {
                                                continue;
                                            }
                                        ?>
                                            <tr class="p-info-detail__row p-info-detail__row--double">
                                                <?php if ($has_left) : ?>
                                                    <td class="p-info-detail__label p-info-detail__label--half">
                                                        <?php echo esc_html($left['label']); ?>
                                                    </td>
                                                    <td class="p-info-detail__value p-info-detail__value--half p-info-detail__value--divider">
                                                        <?php $render_detail_value($left['value']); ?>
                                                    </td>
                                                <?php endif; ?>
                                                <?php if ($has_right) : ?>
                                                    <td class="p-info-detail__label p-info-detail__label--half">
                                                        <?php echo esc_html($right['label']); ?>
                                                    </td>
                                                    <td class="p-info-detail__value p-info-detail__value--half">
                                                        <?php $render_detail_value($right['value']); ?>
                                                    </td>
                                                <?php endif; ?>
                                            </tr>
                                        <?php endforeach; ?>
                                        <?php
                                        // バルコニー面積／方角 は1行フル幅
                                        $balcony_row = $scale_rows[8] ?? null;
                                        if ($balcony_row && !empty($balcony_row['value'])) :
                                        ?>
                                            <tr class="p-info-detail__row p-info-detail__row--full">
                                                <td class="p-info-detail__label">
                                                    <?php echo esc_html($balcony_row['label']); ?>
                                                </td>
                                                <td class="p-info-detail__value">
                                                    <?php $render_detail_value($balcony_row['value']); ?>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </section>
                        <?php } ?>
                        <!-- 土地・法令情報（レイアウト固定版） -->
                        <?php
                        if (function_exists('get_field')) {
                            $land_law_rows = [
                                ['label' => '地目', 'field' => 'land_categor', 'value' => get_field('land_categor')],
                                ['label' => '用途地域', 'field' => 'zone', 'value' => get_field('zone')],
                                ['label' => '都市計画', 'field' => 'city_planning', 'value' => get_field('city_planning')],
                                ['label' => '建ぺい率', 'field' => 'coverage_ratio', 'value' => $append_detail_unit(get_field('coverage_ratio'), '%')],
                                ['label' => '容積率', 'field' => 'floor_area_ratio', 'value' => $append_detail_unit(get_field('floor_area_ratio'), '%')],
                                ['label' => '土地権利', 'field' => 'ownershi', 'value' => get_field('ownershi')],
                                ['label' => 'セットバック', 'field' => 'setback', 'value' => get_field('setback')],
                                ['label' => '私道負担', 'field' => 'private_road', 'value' => get_field('private_road')],
                                ['label' => '接道状況', 'field' => 'road_access', 'value' => get_field('road_access')],
                            ];
                        ?>
                            <?php $land_law_toggle_id = 'p-info-detail-panel-' . (++$info_detail_toggle_index); ?>
                            <section class="p-info-detail">
                                <h3 class="p-info-detail__sub--title --07">
                                    <button class="p-info-detail__toggle" type="button" aria-expanded="false" aria-controls="<?php echo esc_attr($land_law_toggle_id); ?>" data-info-detail-toggle>
                                        <span class="p-info-detail__toggle-text">土地・法令情報</span>
                                    </button>
                                </h3>
                                <table class="p-info-detail__table --mixed" id="<?php echo esc_attr($land_law_toggle_id); ?>" data-info-detail-panel>
                                    <tbody>
                                        <?php
                                        // 画像レイアウトに合わせたペア
                                        // 1: 地目 ｜ 用途地域
                                        // 2: 都市計画 ｜ 建ぺい率
                                        // 3: 容積率 ｜ 土地権利
                                        // 4: セットバック ｜ 私道負担
                                        $land_law_pairs = [
                                            [0, 1],
                                            [2, 3],
                                            [4, 5],
                                            [6, 7],
                                        ];

                                        foreach ($land_law_pairs as $pair) :
                                            $left  = $land_law_rows[$pair[0]] ?? null;
                                            $right = $land_law_rows[$pair[1]] ?? null;

                                            $has_left  = $left && !empty($left['value']);
                                            $has_right = $right && !empty($right['value']);

                                            if (!$has_left && !$has_right) {
                                                continue;
                                            }
                                        ?>
                                            <tr class="p-info-detail__row p-info-detail__row--double">
                                                <?php if ($has_left) : ?>
                                                    <td class="p-info-detail__label p-info-detail__label--half">
                                                        <?php echo esc_html($left['label']); ?>
                                                    </td>
                                                    <td class="p-info-detail__value p-info-detail__value--half p-info-detail__value--divider">
                                                        <?php $render_detail_value($left['value']); ?>
                                                    </td>
                                                <?php endif; ?>
                                                <?php if ($has_right) : ?>
                                                    <td class="p-info-detail__label p-info-detail__label--half">
                                                        <?php echo esc_html($right['label']); ?>
                                                    </td>
                                                    <td class="p-info-detail__value p-info-detail__value--half">
                                                        <?php $render_detail_value($right['value']); ?>
                                                    </td>
                                                <?php endif; ?>
                                            </tr>
                                        <?php endforeach; ?>
                                        <?php
                                        // 接道状況は1行フル幅
                                        $road_row = $land_law_rows[8] ?? null;
                                        if ($road_row && !empty($road_row['value'])) :
                                        ?>
                                            <tr class="p-info-detail__row p-info-detail__row--full">
                                                <td class="p-info-detail__label">
                                                    <?php echo esc_html($road_row['label']); ?>
                                                </td>
                                                <td class="p-info-detail__value">
                                                    <?php $render_detail_value($road_row['value']); ?>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </section>
                        <?php } ?>
                        <!-- 状態・金額 -->
                        <?php
                        if (function_exists('get_field')) {
                            // 「状態（現況）」は表示しない
                            $status_rows = [
                                ['label' => '賃料', 'field' => 'rent', 'value' => get_field('rent')],
                                ['label' => '坪単価', 'field' => 'management_fee', 'value' => get_field('management_fee')],
                                ['label' => '敷金', 'field' => 'deposit', 'value' => get_field('deposit')],
                                ['label' => '礼金', 'field' => 'key_money', 'value' => get_field('key_money')],
                                ['label' => '保証金償却', 'field' => 'deposit_amortization', 'value' => get_field('deposit_amortization')],
                                ['label' => '造作譲渡費', 'field' => 'transfer_fee', 'value' => get_field('transfer_fee')],
                                ['label' => '更新料', 'field' => 'renewal_fee', 'value' => get_field('renewal_fee')],
                                ['label' => '保険等', 'field' => 'insurance', 'value' => get_field('insurance')],
                                ['label' => '修繕積立金（マンション）', 'field' => 'accumulation', 'value' => get_field('accumulation')],
                                ['label' => '駐車場', 'field' => 'parking', 'value' => get_field('parking')],
                                ['label' => 'バイク置き場', 'field' => 'bike_parking', 'value' => get_field('bike_parking')],
                            ];
                        ?>
                            <?php $status_toggle_id = 'p-info-detail-panel-' . (++$info_detail_toggle_index); ?>
                            <section class="p-info-detail">
                                <h3 class="p-info-detail__sub--title --06">
                                    <button class="p-info-detail__toggle" type="button" aria-expanded="false" aria-controls="<?php echo esc_attr($status_toggle_id); ?>" data-info-detail-toggle>
                                        <span class="p-info-detail__toggle-text">状態・金額</span>
                                    </button>
                                </h3>
                                <table class="p-info-detail__table --mixed" id="<?php echo esc_attr($status_toggle_id); ?>" data-info-detail-panel>
                                    <tbody>
                                        <?php
                                        // 画像イメージに合わせて2カラムレイアウトで表示
                                        // 1: 賃料 ｜ 坪単価
                                        // 2: 敷金 ｜ 礼金
                                        // 3: 保証金償却 ｜ 造作譲渡費
                                        // 4: 更新料 ｜（空 or 予備）
                                        // 5: 保険等 ｜ 修繕積立金（マンション）
                                        $status_pairs = [
                                            [0, 1], // 賃料 ｜ 坪単価
                                            [2, 3], // 敷金 ｜ 礼金
                                            [4, 5], // 保証金償却 ｜ 造作譲渡費
                                            [6, null], // 更新料 ｜ （右側なし）
                                            [7, 8], // 保険等 ｜ 修繕積立金（マンション）
                                        ];

                                        foreach ($status_pairs as $pair) :
                                            $left  = isset($pair[0]) ? ($status_rows[$pair[0]] ?? null) : null;
                                            $right = isset($pair[1]) ? ($status_rows[$pair[1]] ?? null) : null;

                                            $has_left  = $left && !empty($left['value']);
                                            $has_right = $right && !empty($right['value']);

                                            if (!$has_left && !$has_right) {
                                                continue;
                                            }
                                        ?>
                                            <tr class="p-info-detail__row p-info-detail__row--double">
                                                <?php if ($has_left) : ?>
                                                    <td class="p-info-detail__label p-info-detail__label--half">
                                                        <?php echo esc_html($left['label']); ?>
                                                    </td>
                                                    <td class="p-info-detail__value p-info-detail__value--half p-info-detail__value--divider">
                                                        <?php $render_detail_value($left['value']); ?>
                                                    </td>
                                                <?php endif; ?>
                                                <?php if ($has_right) : ?>
                                                    <td class="p-info-detail__label p-info-detail__label--half">
                                                        <?php echo esc_html($right['label']); ?>
                                                    </td>
                                                    <td class="p-info-detail__value p-info-detail__value--half">
                                                        <?php $render_detail_value($right['value']); ?>
                                                    </td>
                                                <?php endif; ?>
                                            </tr>
                                        <?php endforeach; ?>
                                        <?php
                                        // 駐車場 と バイク置き場 はそれぞれ1行ずつフル幅で表示
                                        $full_rows_indexes = [9, 10]; // 駐車場, バイク置き場
                                        foreach ($full_rows_indexes as $index) :
                                            if (!isset($status_rows[$index]) || empty($status_rows[$index]['value'])) {
                                                continue;
                                            }
                                            $row = $status_rows[$index];
                                        ?>
                                            <tr class="p-info-detail__row p-info-detail__row--full">
                                                <td class="p-info-detail__label">
                                                    <?php echo esc_html($row['label']); ?>
                                                </td>
                                                <td class="p-info-detail__value">
                                                    <?php $render_detail_value($row['value']); ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </section>
                        <?php } ?>
                        <!-- 契約条件 -->
                        <?php
                        if (function_exists('get_field')) {
                            $contract_rows = [
                                ['label' => '取引態様', 'field' => 'transaction_type', 'value' => get_field('transaction_type')],
                                ['label' => '契約期間', 'field' => 'contract_term', 'value' => get_field('contract_term')],
                                ['label' => '引渡可能時期', 'field' => 'contract_termtime', 'value' => get_field('contract_termtime')],
                                ['label' => '建築条件', 'field' => 'building_condition', 'value' => get_field('building_condition')],
                                ['label' => '入居時期', 'field' => 'open-info', 'value' => get_field('open-info')],
                                ['label' => '条件等', 'field' => 'contract_conditions', 'value' => get_field('contract_conditions')],
                            ];
                        ?>
                            <?php $contract_toggle_id = 'p-info-detail-panel-' . (++$info_detail_toggle_index); ?>
                            <section class="p-info-detail">
                                <h3 class="p-info-detail__sub--title  p-info-detail__sub--title --04">
                                    <button class="p-info-detail__toggle" type="button" aria-expanded="false" aria-controls="<?php echo esc_attr($contract_toggle_id); ?>" data-info-detail-toggle>
                                        <span class="p-info-detail__toggle-text">契約条件</span>
                                    </button>
                                </h3>
                                <table class="p-info-detail__table --mixed" id="<?php echo esc_attr($contract_toggle_id); ?>" data-info-detail-panel>
                                    <tbody>
                                        <?php
                                        // 1行目は「取引態様」と「契約期間」を横並びで表示
                                        $first_left  = $contract_rows[0] ?? null;
                                        $first_right = $contract_rows[1] ?? null;
                                        if (
                                            ($first_left && !empty($first_left['value'])) ||
                                            ($first_right && !empty($first_right['value']))
                                        ) : ?>
                                            <tr class="p-info-detail__row p-info-detail__row--double">
                                                <?php if ($first_left && !empty($first_left['value'])) : ?>
                                                    <td class="p-info-detail__label p-info-detail__label--half">
                                                        <?php echo esc_html($first_left['label']); ?>
                                                    </td>
                                                    <td class="p-info-detail__value p-info-detail__value--half p-info-detail__value--divider">
                                                        <?php $render_detail_value($first_left['value']); ?>
                                                    </td>
                                                <?php endif; ?>
                                                <?php if ($first_right && !empty($first_right['value'])) : ?>
                                                    <td class="p-info-detail__label p-info-detail__label--half">
                                                        <?php echo esc_html($first_right['label']); ?>
                                                    </td>
                                                    <td class="p-info-detail__value p-info-detail__value--half">
                                                        <?php $render_detail_value($first_right['value']); ?>
                                                    </td>
                                                <?php endif; ?>
                                            </tr>
                                        <?php endif; ?>
                                        <?php
                                        // 3行目以降は1項目1行でフル幅表示
                                        for ($i = 2, $len = count($contract_rows); $i < $len; $i++) :
                                            $row = $contract_rows[$i];
                                            if (empty($row['value'])) {
                                                continue;
                                            }
                                        ?>
                                            <tr class="p-info-detail__row p-info-detail__row--full">
                                                <td class="p-info-detail__label">
                                                    <?php echo esc_html($row['label']); ?>
                                                </td>
                                                <td class="p-info-detail__value">
                                                    <?php $render_detail_value($row['value']); ?>
                                                </td>
                                            </tr>
                                        <?php endfor; ?>
                                    </tbody>
                                </table>
                            </section>
                        <?php } ?>
                        <?php
                        $appeal_point = get_field('appeal-point');
                        if ($appeal_point) : ?>
                            <h4 class="p-info-detail__sub--message"><?php echo esc_html($appeal_point); ?>
                            </h4>
                        <?php endif; ?>
                        <!-- 会社呼び出し -->
                        <?php
                        $company_id = (int) get_post_meta(get_the_ID(), 'selected_company_id', true);

                        if ($company_id) :
                            $rows = [
                                '会社名' => get_post_meta($company_id, 'company_name', true),
                                '所在地' => get_post_meta($company_id, 'company_address', true),
                                '電話番号' => get_post_meta($company_id, 'company_phone', true),
                                'メールアドレス' => get_post_meta($company_id, 'company_contact', true),
                                'ホームページ' => get_post_meta($company_id, 'company_website', true),
                                '備考' => get_post_meta($company_id, 'company_remarks', true),
                            ];
                        ?>
                            <!-- <section class="p-info-detail">
                                <h3 class="p-info-detail__sub--title  p-info-detail__sub--title --05">会社データ</h3>
                                <table class="p-info-detail__table --mixed">
                                    <tbody>
                                        <?php
                                        $filtered_rows = array_filter($rows, function ($value) {
                                            return !empty($value);
                                        });
                                        foreach ($filtered_rows as $label => $value): ?>
                                            <tr class="p-info-detail__row p-info-detail__row--full">
                                                <td class="p-info-detail__label"><?php echo esc_html($label); ?></td>
                                                <td class="p-info-detail__value">
                                                    <?php if ($label === 'ホームページ'): ?>
                                                        <a href="<?php echo esc_url($value); ?>" target="_blank" rel="noopener"><?php echo esc_html($value); ?></a>
                                                    <?php elseif ($label === '問い合わせ'):
                                                        // 電話番号とメールアドレスを自動リンク化
                                                        $contact_value = esc_html($value);
                                                        $contact_value = preg_replace(
                                                            '/(0\d{1,4}[-\s]?\d{1,4}[-\s]?\d{2,4})/',
                                                            '<a href="tel:$1">$1</a>',
                                                            $contact_value
                                                        );
                                                        $contact_value = preg_replace(
                                                            '/([a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,})/',
                                                            '<a href="mailto:$1">$1</a>',
                                                            $contact_value
                                                        );
                                                        echo nl2br($contact_value);
                                                    ?>
                                                    <?php else: ?>
                                                        <?php echo nl2br(esc_html($value)); ?>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </section> -->
                            <section class="p-info-detail">
                                <h3 class="p-info-detail__sub--title p-info-detail__sub--title --05">会社データ</h3>
                                <table class="p-info-detail__table --mixed">
                                    <tbody>
                                        <?php
                                        $filtered_rows = array_filter($rows, function ($value) {
                                            return !empty($value);
                                        });

                                        $property_id = get_the_ID(); // ★ 物件ID取得

                                        foreach ($filtered_rows as $label => $value): ?>
                                            <tr class="p-info-detail__row p-info-detail__row--full">
                                                <td class="p-info-detail__label"><?php echo esc_html($label); ?></td>
                                                <td class="p-info-detail__value">
                                                    <?php if ($label === 'ホームページ'): ?>
                                                        <a href="<?php echo esc_url($value); ?>" target="_blank" rel="noopener">
                                                            <?php echo esc_html($value); ?>
                                                        </a>
                                                    <?php elseif ($label === '電話番号'): ?>
                                                        <?php $tel_href = preg_replace('/[^\d+]/', '', $value); ?>
                                                        <?php if ($tel_href): ?>
                                                            <a href="tel:<?php echo esc_attr($tel_href); ?>"><?php echo esc_html($value); ?></a>
                                                        <?php else: ?>
                                                            <?php echo esc_html($value); ?>
                                                        <?php endif; ?>
                                                    <?php elseif ($label === 'メールアドレス'): ?>
                                                        <?php
                                                        // legacy: 電話等が混在するデータも救済するため、値の中からメールを抽出
                                                        $trimmed = trim($value);
                                                        $email = '';
                                                        if (is_email($trimmed)) {
                                                            $email = $trimmed;
                                                        } elseif (preg_match('/[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}/', $trimmed, $m)) {
                                                            $email = $m[0];
                                                        }
                                                        ?>
                                                        <?php if ($email): ?>
                                                            <a href="<?php echo esc_url(home_url('/contact/?property_id=' . $property_id)); ?>"><?php echo esc_html($email); ?></a>
                                                        <?php else: ?>
                                                            <?php echo nl2br(esc_html($value)); ?>
                                                        <?php endif; ?>
                                                    <?php else: ?>
                                                        <?php echo nl2br(esc_html($value)); ?>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </section>
                        <?php endif; ?>
                        <!-- 会社呼び出し -->
                    </div>
                    <?php get_template_part('template-parts/related-property'); ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php get_footer(); ?>