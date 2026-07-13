<?php

/**
 * パンくずリスト
 * 
 * 使用方法: get_template_part('template-parts/breadcrumb');
 */

if (!function_exists('get_breadcrumb_items')) {
    function get_breadcrumb_items()
    {
        $items = [];

        // ホーム
        $items[] = [
            'name' => 'ホーム',
            'url' => home_url('/'),
            'current' => false,
        ];

        // トップページの場合はここで終了
        if (is_front_page() && !is_home()) {
            return $items;
        }

        // 投稿一覧ページ（home.php）
        if (is_home()) {
            $items[] = [
                'name' => 'お知らせ',
                'url' => get_permalink(get_option('page_for_posts')),
                'current' => true,
            ];
            return $items;
        }

        // 固定ページ
        if (is_page()) {
            $page = get_queried_object();
            $ancestors = get_post_ancestors($page->ID);

            // 親ページがある場合
            if ($ancestors) {
                $ancestors = array_reverse($ancestors);
                foreach ($ancestors as $ancestor_id) {
                    $ancestor = get_post($ancestor_id);
                    $items[] = [
                        'name' => $ancestor->post_title,
                        'url' => get_permalink($ancestor_id),
                        'current' => false,
                    ];
                }
            }

            // 現在のページ
            $items[] = [
                'name' => $page->post_title,
                'url' => get_permalink($page->ID),
                'current' => true,
            ];
        }
        // 投稿ページ
        elseif (is_single()) {
            $post = get_queried_object();

            // カスタム投稿タイプの場合
            if ($post->post_type !== 'post') {
                $post_type = get_post_type_object($post->post_type);
                $items[] = [
                    'name' => $post_type->label,
                    'url' => get_post_type_archive_link($post->post_type),
                    'current' => false,
                ];
            } else {
                // 通常の投稿の場合、カテゴリーを取得
                $categories = get_the_category($post->ID);
                if (!empty($categories)) {
                    $category = $categories[0];
                    $items[] = [
                        'name' => $category->name,
                        'url' => get_category_link($category->term_id),
                        'current' => false,
                    ];
                }
            }

            // 現在の投稿
            $items[] = [
                'name' => $post->post_title,
                'url' => get_permalink($post->ID),
                'current' => true,
            ];
        }
        // カテゴリーページ
        elseif (is_category()) {
            $category = get_queried_object();
            $ancestors = get_ancestors($category->term_id, 'category', 'taxonomy');

            // 親カテゴリーがある場合
            if ($ancestors) {
                $ancestors = array_reverse($ancestors);
                foreach ($ancestors as $ancestor_id) {
                    $ancestor = get_term($ancestor_id, 'category');
                    $items[] = [
                        'name' => $ancestor->name,
                        'url' => get_category_link($ancestor_id),
                        'current' => false,
                    ];
                }
            }

            // 現在のカテゴリー
            $items[] = [
                'name' => $category->name,
                'url' => get_category_link($category->term_id),
                'current' => true,
            ];
        }
        // タグページ
        elseif (is_tag()) {
            $tag = get_queried_object();
            $items[] = [
                'name' => $tag->name,
                'url' => get_tag_link($tag->term_id),
                'current' => true,
            ];
        }
        // タクソノミーページ
        elseif (is_tax()) {
            $term = get_queried_object();
            $taxonomy = get_taxonomy($term->taxonomy);

            // タクソノミーのアーカイブページがある場合
            if ($taxonomy->publicly_queryable) {
                $items[] = [
                    'name' => $taxonomy->label,
                    'url' => get_post_type_archive_link($taxonomy->object_type[0] ?? 'post'),
                    'current' => false,
                ];
            }

            // 親タームがある場合
            $ancestors = get_ancestors($term->term_id, $term->taxonomy, 'taxonomy');
            if ($ancestors) {
                $ancestors = array_reverse($ancestors);
                foreach ($ancestors as $ancestor_id) {
                    $ancestor = get_term($ancestor_id, $term->taxonomy);
                    $items[] = [
                        'name' => $ancestor->name,
                        'url' => get_term_link($ancestor_id, $term->taxonomy),
                        'current' => false,
                    ];
                }
            }

            // 現在のターム
            $items[] = [
                'name' => $term->name,
                'url' => get_term_link($term->term_id, $term->taxonomy),
                'current' => true,
            ];
        }
        // アーカイブページ
        elseif (is_archive()) {
            if (is_post_type_archive()) {
                $post_type = get_queried_object();
                $items[] = [
                    'name' => $post_type->label,
                    'url' => get_post_type_archive_link($post_type->name),
                    'current' => true,
                ];
            } elseif (is_date()) {
                if (is_year()) {
                    $items[] = [
                        'name' => get_the_date('Y年'),
                        'url' => get_year_link(get_the_date('Y')),
                        'current' => true,
                    ];
                } elseif (is_month()) {
                    $items[] = [
                        'name' => get_the_date('Y年'),
                        'url' => get_year_link(get_the_date('Y')),
                        'current' => false,
                    ];
                    $items[] = [
                        'name' => get_the_date('n月'),
                        'url' => get_month_link(get_the_date('Y'), get_the_date('m')),
                        'current' => true,
                    ];
                } elseif (is_day()) {
                    $items[] = [
                        'name' => get_the_date('Y年'),
                        'url' => get_year_link(get_the_date('Y')),
                        'current' => false,
                    ];
                    $items[] = [
                        'name' => get_the_date('n月'),
                        'url' => get_month_link(get_the_date('Y'), get_the_date('m')),
                        'current' => false,
                    ];
                    $items[] = [
                        'name' => get_the_date('j日'),
                        'url' => get_day_link(get_the_date('Y'), get_the_date('m'), get_the_date('d')),
                        'current' => true,
                    ];
                }
            } elseif (is_author()) {
                $author = get_queried_object();
                $items[] = [
                    'name' => $author->display_name,
                    'url' => get_author_posts_url($author->ID),
                    'current' => true,
                ];
            }
        }
        // 検索ページ
        elseif (is_search()) {
            $items[] = [
                'name' => '検索結果: ' . get_search_query(),
                'url' => '',
                'current' => true,
            ];
        }
        // 404ページ
        elseif (is_404()) {
            $items[] = [
                'name' => 'ページが見つかりません',
                'url' => '',
                'current' => true,
            ];
        }

        return $items;
    }
}

$breadcrumb_items = get_breadcrumb_items();
if (empty($breadcrumb_items)) {
    return;
}
?>
<nav class="p-breadcrumb" aria-label="パンくずリスト">
    <div class="p-breadcrumb__inner">
        <ol class="p-breadcrumb__list">
            <?php foreach ($breadcrumb_items as $index => $item) : ?>
                <li class="p-breadcrumb__item">
                    <?php if ($item['current']) : ?>
                        <?php
                        $current_name = $item['name'];
                        $current_display = mb_strlen($current_name) > 10
                            ? mb_substr($current_name, 0, 10) . '…'
                            : $current_name;
                        ?>
                        <span class="p-breadcrumb__current" aria-current="page" title="<?php echo esc_attr($current_name); ?>">
                            <?php echo esc_html($current_display); ?>
                        </span>
                    <?php else : ?>
                        <a href="<?php echo esc_url($item['url']); ?>" class="p-breadcrumb__link">
                            <?php echo esc_html($item['name']); ?>
                        </a>
                        <?php if ($index < count($breadcrumb_items) - 1) : ?>
                            <span class="p-breadcrumb__separator" aria-hidden="true">></span>
                        <?php endif; ?>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</nav>