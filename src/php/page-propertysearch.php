<?php get_header(); ?>
<div class="p-propertySearch">
    <div class="p-propertySearch__inner l-inner">
        <?php get_template_part('template-parts/breadcrumb'); ?>
        <div class="p-propertySearch__wrapper">
            <h1 class="p-propertySearch__ttl p-title --03">物件種別で探す</h1>
            <p class="p-propertySearch__txt">「 買う？借りる？あなたの今に合う選択を。」</p>
            <?php get_template_part('template-parts/svg-img02'); ?>
            <!-- Swiperスライダー（767px以下で表示） -->
            <div class="p-propertySearch__swiper-container">
                <div class="swiper p-propertySearch__swiper js-propertySearch-swiper">
                    <div class="swiper-wrapper">
                        <?php
                        // 物件種別のカテゴリー定義（9個）
                        $property_categories = array(
                            array('slug' => 'new-mansion', 'name' => '新築マンション'),
                            array('slug' => 'resale-mansion', 'name' => '中古マンション'),
                            array('slug' => 'detached-house', 'name' => '一戸建て'),
                            array('slug' => 'land-for-sale', 'name' => '売り土地'),
                            array('slug' => 'store', 'name' => '店舗'),
                            array('slug' => 'office', 'name' => '事務所'),
                            array('slug' => 'rental', 'name' => '賃貸'),
                            array('slug' => 'rental-store', 'name' => '貸店舗'),
                            array('slug' => 'rental-office', 'name' => '貸事務所'),
                        );

                        $icon_index = 1;
                        foreach ($property_categories as $category) :
                            $archive_link = add_query_arg('land-category', $category['slug'], get_post_type_archive_link('property'));
                            $icon_path = get_template_directory_uri() . '/img/icon/icon-property' . $icon_index . '.svg';
                        ?>
                            <div class="swiper-slide">
                                <div class="p-propertySearch__card">
                                    <a href="<?php echo esc_url($archive_link); ?>" class="p-propertySearch__link">
                                        <figure class="p-propertySearch__icon">
                                            <img src="<?php echo esc_url($icon_path); ?>" alt="<?php echo esc_attr($category['name']); ?>" width="60" height="40" loading="lazy" decoding="async">
                                        </figure>
                                    </a>
                                </div>
                            </div>
                        <?php
                            $icon_index++;
                        endforeach; ?>
                    </div>
                    <!-- ナビゲーション -->
                    <div class="p-propertySearch__swiper-nav">
                        <div class="p-propertySearch__swiper-progress">
                            <div class="p-propertySearch__swiper-progress-bar"></div>
                        </div>
                        <div class="p-propertySearch__swiper-buttons">
                            <button class="p-propertySearch__swiper-button-prev" type="button" aria-label="前へ">
                                <img src="<?php echo get_template_directory_uri(); ?>/img/icon/icon-but-left.svg" alt="前へ" width="35" height="35" loading="lazy" decoding="async">
                            </button>
                            <button class="p-propertySearch__swiper-button-next" type="button" aria-label="次へ">
                                <img src="<?php echo get_template_directory_uri(); ?>/img/icon/icon-but-right.svg" alt="次へ" width="35" height="35" loading="lazy" decoding="async">
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php get_template_part('template-parts/pick'); ?>
<?php get_template_part('template-parts/search-conditions02'); ?>
<?php get_template_part('template-parts/flow-section'); ?>
<?php get_template_part('template-parts/tag-cole'); ?>
<?php get_footer(); ?>