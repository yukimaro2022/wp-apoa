<?php

/**
 * 物件カードテンプレート
 * 画像に基づいた物件詳細カードのデザイン
 * 
 * 出力条件：
 * - タクソノミー property_conditions の
 * - pickup-property タームがついた物件を出力
 * - 親タームに関係なく、pickup-property タームがついていれば表示
 */

// 現在の投稿が pickup-property 付きならそれを使い、
// そうでなければおすすめ物件を1件取得して表示する
$property_card_uses_fallback_query = false;
$pickup_property_term = get_term_by('slug', 'pickup-property', 'property_conditions');
$property_conditions = get_the_terms(get_the_ID(), 'property_conditions');
$has_pickup_property = false;

if ($pickup_property_term && !is_wp_error($pickup_property_term) && $property_conditions && !is_wp_error($property_conditions)) {
    foreach ($property_conditions as $term) {
        if ($term->term_id === $pickup_property_term->term_id || $term->slug === 'pickup-property') {
            $has_pickup_property = true;
            break;
        }
    }
}

if (!$has_pickup_property) {
    if (!$pickup_property_term || is_wp_error($pickup_property_term)) {
        return;
    }

    $property_card_query = new WP_Query([
        'post_type' => 'property',
        'posts_per_page' => 1,
        'post_status' => 'publish',
        'tax_query' => [
            [
                'taxonomy' => 'property_conditions',
                'field' => 'term_id',
                'terms' => $pickup_property_term->term_id,
            ],
        ],
    ]);

    if (!$property_card_query->have_posts()) {
        return;
    }

    $property_card_query->the_post();
    $property_card_uses_fallback_query = true;
}
?>
<div class="p-propertyCard">
    <div class="p-propertyCard__inner">
        <h2 class="pickUp-column__ttl p-ttl --03">おすすめ物件<span>RECOMMENDED</span></h2>
        <div class="p-propertyCard__container">
            <!-- 左側：メイン画像 -->
            <div class="p-propertyCard__image">
                <?php
                // ACFフィールドから画像IDを取得（property__img01〜property__img06）
                $image_ids = array();
                if (function_exists('get_field')) {
                    for ($i = 1; $i <= 6; $i++) {
                        $image_value = null;

                        // 複数のフィールド名パターンを試す
                        $field_patterns = array();

                        // パターン1: property__img0 + 数字（single-property.phpと同じ形式）
                        // これで property__img01, property__img02, ... property__img06 が生成される
                        $field_patterns[] = 'property__img0' . $i;

                        // パターン2: property__img + ゼロ埋め2桁（sprintf形式）
                        $field_patterns[] = 'property__img' . sprintf('%02d', $i);

                        // パターン3: property__img + 数字（5, 6の場合のみ）
                        if ($i >= 5) {
                            $field_patterns[] = 'property__img' . $i;
                        }

                        // 各パターンを試す
                        foreach ($field_patterns as $field_name) {
                            $image_value = get_field($field_name);
                            // 有効な値が取得できたら終了
                            if ($image_value !== null && $image_value !== false && $image_value !== '' && $image_value !== 0) {
                                break;
                            }
                        }

                        // すべてのパターンで取得できなかった場合はスキップ
                        if ($image_value === null || $image_value === false || $image_value === '' || $image_value === 0) {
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

                        // 画像IDが取得でき、画像が存在する場合のみ追加
                        if ($image_id) {
                            if (wp_attachment_is_image($image_id)) {
                                $image_ids[] = $image_id;
                            }
                        }
                    }
                }

                if (!empty($image_ids)) :
                ?>
                    <div class="p-propertyCard__main swiper js-propertyCard-main">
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
                <?php else : ?>
                    <div class="p-propertyCard__main">
                        <div class="p-propertyCard__placeholder">
                            <?php the_webp_image('no-image.png', '画像なし', ['width' => 800, 'height' => 600, 'loading' => 'lazy', 'decoding' => 'async']); ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            <!-- 右側：物件情報 -->
            <div class="p-propertyCard__content">
                <!-- 所在地 -->
                <div class="p-propertyCard__location u-pc">
                    <span class="p-propertyCard__location-label">▼ 所在地</span>
                    <!-- アパート名（投稿タイトル） -->
                    <h2 class="p-propertyCard__title"><?php echo esc_html(get_the_title()); ?></h2>
                </div>
                <!-- 地域名（タクソノミー：land-area） -->
                <?php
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
                                $area_parts[] = $term->name;
                            }
                        }
                    }
                    if (!empty($area_parts)) {
                        $area_display = implode(' ', $area_parts);
                    }
                }
                if ($area_display) :
                ?>
                <?php endif; ?>
                <!-- サムネイル画像（タイトル下に配置） -->
                <?php if (!empty($image_ids)) : ?>
                    <div class="p-propertyCard__thumbs swiper js-propertyCard-thumbs">
                        <div class="swiper-wrapper">
                            <?php
                            // 最大6枚まで表示
                            $thumb_image_ids = array_slice($image_ids, 0, 6);
                            foreach ($thumb_image_ids as $thumb_id) :
                                $thumb_url = wp_get_attachment_image_url($thumb_id, 'medium');
                                $image_alt = get_post_meta($thumb_id, '_wp_attachment_image_alt', true);
                                if (!$thumb_url) continue;
                            ?>
                                <div class="swiper-slide">
                                    <img src="<?php echo esc_url($thumb_url); ?>" alt="<?php echo esc_attr($image_alt); ?>" width="400" height="300" loading="lazy" decoding="async">
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
                <!-- おすすめポイント -->
                <?php
                $appeal_point = '';
                if (function_exists('get_field')) {
                    $appeal_point = get_field('appeal-point');
                }
                if ($appeal_point) :
                ?>
                    <div class="p-propertyCard__appeal">
                        <span class="p-propertyCard__appeal-label">おすすめポイント</span>
                        <div class="p-propertyCard__appeal-text">
                            <?php
                            // 100文字までに制限
                            $appeal_point_limited = mb_strlen($appeal_point) > 100 ? mb_substr($appeal_point, 0, 100) : $appeal_point;
                            echo esc_html($appeal_point_limited);
                            ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            <!-- 物件仕様テーブル -->
            <div class="p-propertyCard__wrapper">
                <div class="p-propertyCard__specs">
                    <div class="p-propertyCard__location u-sp">
                        <span class="p-propertyCard__location-label">▼ 所在地</span>
                        <!-- アパート名（投稿タイトル） -->
                        <h2 class="p-propertyCard__title"><?php echo esc_html(get_the_title()); ?></h2>
                    </div>
                    <table class="p-propertyCard__table">
                        <tbody>
                            <?php
                            // ACFフィールドから値を取得
                            $area_price = '';
                            $rent = '';
                            $buy_rent = '';
                            $deposit = '';
                            $key_money = '';
                            $layout = '';
                            $use_area = '';
                            $land_area = '';
                            $property_type = '';
                            $building_age = '';

                            if (function_exists('get_field')) {
                                $area_price = get_field('area-price');
                                $rent = get_field('rent');
                                $buy_rent = get_field('buy-rent');
                                $deposit = get_field('deposit');
                                $key_money = get_field('key_money');
                                $layout = get_field('layout');
                                $use_area = get_field('use_area');
                                $land_area = get_field('land_area');
                                $property_type = get_field('bukken_kind');
                                $built_year_month = get_field('built_year_month');

                                // 建築年数を計算
                                if ($built_year_month) {
                                    $year_month = explode('/', $built_year_month);
                                    if (count($year_month) == 2) {
                                        $built_year = (int) $year_month[0];
                                        $current_year = (int) date('Y');
                                        $building_age = $current_year - $built_year;
                                    }
                                }
                            }

                            // 数値フィールドを安全に number_format するヘルパー
                            $format_price_field = function ($value) {
                                if ($value === '' || $value === null) {
                                    return null;
                                }

                                // すでに数値ならそのまま
                                if (is_int($value) || is_float($value) || is_numeric($value)) {
                                    return (float) $value;
                                }

                                // 「5万円」「1,200 万円」などの文字列から数字だけ抜き出す
                                if (is_string($value)) {
                                    $numeric = preg_replace('/[^0-9.]/u', '', $value);
                                    if ($numeric === '' || !is_numeric($numeric)) {
                                        return null;
                                    }
                                    return (float) $numeric;
                                }

                                return null;
                            };

                            $area_price_num  = $format_price_field($area_price);
                            $rent_num        = $format_price_field($rent);
                            $buy_rent_num    = $format_price_field($buy_rent);
                            $deposit_num     = $format_price_field($deposit);
                            $key_money_num   = $format_price_field($key_money);

                            // テーブル行の配列
                            $spec_rows = array(
                                '販売価格' => $area_price_num !== null ? number_format($area_price_num) . '万円' : '',
                                '賃料' => $rent_num !== null ? number_format($rent_num) . '万円' : '',
                                '管理費用等' => $buy_rent_num !== null ? number_format($buy_rent_num) . '円' : '',
                                '敷金' => $deposit_num !== null ? number_format($deposit_num) . '万円' : '',
                                '礼金' => $key_money_num !== null ? number_format($key_money_num) . '万円' : '',
                                '間取り' => $layout ? $layout : '',
                                '面積/土地面積' => ($use_area || $land_area) ? ($use_area ? $use_area . '㎡' : '') . ($use_area && $land_area ? '/' : '') . ($land_area ? $land_area . '㎡' : '') : '',
                                '物件種別' => $property_type ? $property_type : '',
                                '建築年数' => $building_age ? $building_age . '年' : '',
                            );

                            foreach ($spec_rows as $label => $value) :
                                if (empty($value)) continue;
                            ?>
                                <tr class="p-propertyCard__row">
                                    <td class="p-propertyCard__label">
                                        <span class="p-propertyCard__label-icon">▼</span>
                                        <?php echo esc_html($label); ?>
                                    </td>
                                    <td class="p-propertyCard__value"><?php echo esc_html($value); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <!-- ボタン -->
                <div class="p-propertyCard__buttons">
                    <div class="p-propertyCard__btn p-btn --black">
                        <a href="<?php the_permalink(); ?>" class="btn__link">
                            <span>詳細を見る</span>
                        </a>
                    </div>
                    <div class="p-propertyCard__btn p-btn --red">
                        <a href="<?php echo esc_url(home_url('/contact')); ?>" class="p-btn__link">
                            <span>お問い合わせ</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php if ($property_card_uses_fallback_query) : ?>
    <?php wp_reset_postdata(); ?>
<?php endif; ?>