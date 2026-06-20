<?php get_header(); ?>
<section class="p-area">
    <div class="p-area__inner l-inner">
        <?php get_template_part('template-parts/breadcrumb'); ?>
        <div class="p-area__content">
            <h1 class="p-area__ttl p-title --04">地域から物件を探す</h1>
            <p class="p-area__txt">三重県内の市町村や学校区や路線から、ぴったりの物件を検索<br></p>
            <div class="p-area__wrapper">
                <?php get_template_part('template-parts/svg-img'); ?>
                <div class="p-area__container">
                    <?php
                    // 地域グループの定義（親タームのスラッグと表示情報）
                    $area_groups = array(
                        array(
                            'title' => '伊賀',
                            'parent_slug' => 'iga',
                            'class' => '--01',
                            'title_class' => '--red',
                        ),
                        array(
                            'title' => '中勢地区',
                            'parent_slug' => 'tyuusei',
                            'class' => '--02',
                            'title_class' => '--red',
                        ),
                        array(
                            'title' => '東紀州地域',
                            'parent_slug' => 'higasikisyu',
                            'class' => '--03',
                            'title_class' => '--red',
                        ),
                        array(
                            'title' => '北勢地区',
                            'parent_slug' => 'hokusei',
                            'class' => '--04',
                            'title_class' => '--black',
                        ),
                        array(
                            'title' => '南勢地区',
                            'parent_slug' => 'nannsei',
                            'class' => '--05',
                            'title_class' => '--black',
                        ),
                    );

                    // 各地域グループを出力
                    foreach ($area_groups as $group) {
                        // 親タームを取得
                        $parent_term = get_term_by('slug', $group['parent_slug'], 'land-area');

                        if ($parent_term && !is_wp_error($parent_term)) {
                            // 親タームの子タームを取得
                            $child_terms = get_terms(array(
                                'taxonomy' => 'land-area',
                                'parent' => $parent_term->term_id,
                                'hide_empty' => false,
                                'orderby' => 'name',
                                'order' => 'ASC',
                            ));

                            if (!empty($child_terms) && !is_wp_error($child_terms)) {
                                echo '<ul class="p-area__container-items ' . esc_attr($group['class']) . '">';
                                echo '<h2 class="p-area__container-ttl ' . esc_attr($group['title_class']) . '">' . esc_html($group['title']) . '</h2>';
                                echo '<li class="p-area__container-item">';

                                // 子タームのリンクを生成
                                foreach ($child_terms as $child_term) {
                                    // archive-property.phpへのリンクを生成（municipalityパラメータ付き）
                                    $archive_link = add_query_arg('municipality', $child_term->slug, get_post_type_archive_link('property'));
                                    echo '<a href="' . esc_url($archive_link) . '" class="p-area__container-links">' . esc_html($child_term->name) . '</a>';
                                }

                                echo '</li>';
                                echo '</ul>';
                            }
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php get_template_part('template-parts/route'); ?>
<?php get_template_part('template-parts/pick'); ?>
<?php get_template_part('template-parts/search-conditions'); ?>
<?php get_template_part('template-parts/flow-section'); ?>
<?php get_footer(); ?>