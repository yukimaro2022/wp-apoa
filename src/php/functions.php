<?php

// SEO / head meta（設計書: MIESMA_head要素設計.md）
require_once get_template_directory() . '/inc/seo.php';


function my_setup()
{
	add_theme_support('post-thumbnails'); /* アイキャッチ */
	add_theme_support('automatic-feed-links'); /* RSSフィード */
	add_theme_support('title-tag'); /* タイトルタグ自動生成 */
	add_theme_support(
		'html5',
		array( /* HTML5のタグで出力 */
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
		)
	);
}
add_action('after_setup_theme', 'my_setup');

function my_script_init()
{

	wp_deregister_script('jquery');
	wp_enqueue_script('jquery', get_template_directory_uri() . '/js/jquery-3.6.0.min.js', "", "3.6.0", true);
	wp_enqueue_style('swiper', get_template_directory_uri() . '/css/swiper-bundle.min.css', array(), '1.0.1', 'all');
	wp_enqueue_style('my', get_template_directory_uri() . '/css/style.css', array(), date("ymdHis", filemtime(get_stylesheet_directory() . '/css/style.css')), 'all');
	wp_enqueue_script('swiper', get_template_directory_uri() . '/js/swiper-bundle.min.js', array('jquery'), '1.0.1', true);
	wp_enqueue_script('gsap', '//cdnjs.cloudflare.com/ajax/libs/gsap/3.11.5/gsap.min.js', "", "1.0.1", true);
	wp_enqueue_script('scrollTrigger', '//cdnjs.cloudflare.com/ajax/libs/gsap/3.11.5/ScrollTrigger.min.js', array('gsap'), "1.0.1", true);
	wp_enqueue_script('my', get_template_directory_uri() . '/js/script.js', array('jquery'), '1.0.1', true);
	// 路線フィルター用のJS
	wp_enqueue_script('route-filter', get_template_directory_uri() . '/js/route-filter.js', array(), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'my_script_init');

/**
 * WordPress 標準の不要な head 出力を抑止して FCP/LCP を改善する。
 * - 絵文字スクリプト/CSS
 * - ブロックエディタのフロント用 CSS（クラシックテーマで未使用）
 */
add_action('init', function () {
	remove_action('wp_head', 'print_emoji_detection_script', 7);
	remove_action('wp_print_styles', 'print_emoji_styles');
	remove_action('admin_print_scripts', 'print_emoji_detection_script');
	remove_action('admin_print_styles', 'print_emoji_styles');
});
add_action('wp_enqueue_scripts', function () {
	wp_dequeue_style('wp-block-library');
	wp_dequeue_style('wp-block-library-theme');
	wp_dequeue_style('global-styles');
	wp_dequeue_style('classic-theme-styles');
}, 100);


// Contact Form 7の自動pタグ無効
// add_filter('wpcf7_autop_or_not', 'wpcf7_autop_return_false');
// function wpcf7_autop_return_false()
// {
// 	return false;
// }

//トップページへのリダイレクト
function redirect_404_to_homepage()
{
	if (!is_404()) {
		return;
	}

	// プレビュー（?preview=true&preview_id=...）はリダイレクトしない
	if (!empty($_GET['preview']) || !empty($_GET['preview_id']) || !empty($_GET['preview_nonce'])) {
		return;
	}

	// ログイン中ユーザー（編集者・管理者など）もリダイレクトしない
	if (is_user_logged_in()) {
		return;
	}

	wp_redirect(home_url(), 301);
	exit;
}
add_action('template_redirect', 'redirect_404_to_homepage');


//ブラウザ固有のclassを付与する
function browser_body_class($classes)
{
	global $is_safari, $is_gecko;

	if ($is_safari) {
		$classes[] = 'safari';
	} elseif ($is_gecko) {
		$classes[] = 'firefox';
	}

	return $classes;
}
add_filter('body_class', 'browser_body_class');

// 投稿一覧ページとカテゴリアーカイブの投稿数を9件に設定
function archive_posts_per_page($query)
{
	if (!is_admin() && $query->is_main_query()) {
		if ($query->is_home() || $query->is_category() || $query->is_post_type_archive('blog_cat')) {
			$query->set('posts_per_page', 9);
		}
	}
}
add_action('pre_get_posts', 'archive_posts_per_page');


// 管理画面の「投稿」を「新着情報」にリネーム
function rename_post_menu_label()
{
	global $menu, $submenu;
	if (isset($menu[5][0])) {
		$menu[5][0] = '新着情報';
	}
	if (isset($submenu['edit.php'])) {
		$submenu['edit.php'][5][0]  = '新着情報一覧';
		$submenu['edit.php'][10][0] = '新着情報を追加';
	}
}
add_action('admin_menu', 'rename_post_menu_label');

function rename_post_object_labels($labels)
{
	$labels->name               = '新着情報';
	$labels->singular_name      = '新着情報';
	$labels->add_new            = '新規追加';
	$labels->add_new_item       = '新着情報を追加';
	$labels->edit_item          = '新着情報を編集';
	$labels->new_item           = '新しい新着情報';
	$labels->view_item          = '新着情報を表示';
	$labels->view_items         = '新着情報を表示';
	$labels->search_items       = '新着情報を検索';
	$labels->not_found          = '新着情報が見つかりませんでした';
	$labels->not_found_in_trash = 'ゴミ箱に新着情報はありません';
	$labels->all_items          = '新着情報一覧';
	$labels->menu_name          = '新着情報';
	$labels->name_admin_bar     = '新着情報';
	return $labels;
}
add_filter('post_type_labels_post', 'rename_post_object_labels');


// デフォルト投稿(新着情報)の個別URLを /news/{slug}/ に変更
function apoa_news_rewrite_rules()
{
	add_rewrite_rule('^news/page/?([0-9]{1,})/?$', 'index.php?paged=$matches[1]', 'top');
	add_rewrite_rule('^news/([^/]+)/?$', 'index.php?name=$matches[1]&post_type=post', 'top');
}
add_action('init', 'apoa_news_rewrite_rules');

function apoa_news_post_link($url, $post, $leavename = false)
{
	if ($post->post_type === 'post') {
		// $leavename = true の時は %postname% を残す（管理画面のスラッグ編集UIで使われる）
		$slug = $leavename ? '%postname%' : $post->post_name;
		return home_url('/news/' . $slug . '/');
	}
	return $url;
}
add_filter('post_link', 'apoa_news_post_link', 10, 3);

// WP 標準のスラッグ編集UIを強制表示する
// 1) slugdiv メタボックスをすべてのユーザーに対して常時表示（Screen Options で隠されていても表示）
add_filter('hidden_meta_boxes', function ($hidden, $screen, $use_defaults) {
	if (!empty($screen->post_type) && in_array($screen->post_type, ['post', 'page'], true)) {
		$hidden = array_values(array_diff((array) $hidden, ['slugdiv']));
	}
	return $hidden;
}, 10, 3);

// 2) ユーザーの hidden_meta_boxes 設定からも slugdiv を取り除く（永続化）
add_action('admin_init', function () {
	if (!is_admin()) return;
	$user = wp_get_current_user();
	if (!$user || !$user->ID) return;
	foreach (['post', 'page'] as $pt) {
		$key = 'metaboxhidden_' . $pt;
		$hidden = get_user_option($key, $user->ID);
		if (is_array($hidden) && in_array('slugdiv', $hidden, true)) {
			$hidden = array_values(array_diff($hidden, ['slugdiv']));
			update_user_option($user->ID, $key, $hidden, true);
		}
	}
});

// プレビューURLは ?p=ID 形式に強制（pretty permalink リライトだとドラフトがクエリでヒットしない）
add_filter('preview_post_link', function ($preview_link, $post) {
	if ($post->post_type !== 'post') {
		return $preview_link;
	}

	$query = ['p' => $post->ID];

	$parsed = wp_parse_url($preview_link);
	if (!empty($parsed['query'])) {
		$existing = [];
		parse_str($parsed['query'], $existing);
		$query = array_merge($query, $existing);
	}

	return add_query_arg($query, home_url('/'));
}, 10, 2);

// プレビューリクエスト時にメインクエリへドラフト等の post_status を許可
// （/news/{slug}/?preview=true や Gutenberg の iframe プレビューでもドラフトを表示できるようにする）
add_action('pre_get_posts', function ($query) {
	if (is_admin() || !$query->is_main_query()) {
		return;
	}
	if (empty($_GET['preview']) && empty($_GET['preview_id']) && empty($_GET['preview_nonce'])) {
		return;
	}
	if (!is_user_logged_in() || !current_user_can('edit_posts')) {
		return;
	}
	$query->set('post_status', ['publish', 'draft', 'pending', 'private', 'future', 'auto-draft']);
});

// プレビュー時は canonical redirect を無効化する。
// /news/{日本語スラッグ}/ への正規化で multibyte slug のエンコード差により 404 になるのを防ぐ。
add_filter('redirect_canonical', function ($redirect_url, $requested_url) {
	if (!empty($_GET['preview']) || !empty($_GET['preview_id']) || !empty($_GET['preview_nonce'])) {
		return false;
	}
	return $redirect_url;
}, 10, 2);

// プレビューリクエストでは name 解決を諦め、preview_id（または p）を使って強制的に ?p=ID 形式に書き換える
// これでカスタムリライト /news/{slug}/ が失敗しても投稿IDで直接ヒットさせられる
add_filter('request', function ($query_vars) {
	if (empty($_GET['preview']) && empty($_GET['preview_id']) && empty($_GET['preview_nonce'])) {
		return $query_vars;
	}

	$preview_id = 0;
	if (!empty($_GET['preview_id'])) {
		$preview_id = (int) $_GET['preview_id'];
	} elseif (!empty($_GET['p'])) {
		$preview_id = (int) $_GET['p'];
	}

	if ($preview_id <= 0) {
		return $query_vars;
	}

	$post = get_post($preview_id);
	if (!$post) {
		return $query_vars;
	}

	unset($query_vars['name']);
	$query_vars['p'] = $preview_id;
	$query_vars['post_type'] = $post->post_type;

	return $query_vars;
});


// --------------------------------------------------------
// ----------------会社情報追加

/**
 * ① 会社マスタ（companies）を登録：管理画面で追加・編集できる
 */
add_action('init', function () {
	register_post_type('companies', [
		'labels' => [
			'name' => '会社',
			'singular_name' => '会社',
			'add_new' => '会社を追加',
			'add_new_item' => '会社を追加',
			'edit_item' => '会社を編集',
		],
		'public' => false,   // 会社単体ページは作らない（必要なら true に）
		'show_ui' => true,   // 管理画面に表示
		'show_in_menu' => true,
		'menu_position' => 20,
		'supports' => ['title'], // 会社名はタイトル
		'show_in_rest' => true,
	]);
});

/**
 * ① 会社情報メタボックス（companies編集画面）
 */
add_action('add_meta_boxes', function () {
	add_meta_box('company_info_box', '会社情報', 'render_company_info_box', 'companies', 'normal', 'high');
});

function render_company_info_box($post)
{
	wp_nonce_field('save_company_info', 'company_info_nonce');

	$fields = [
		'company_name'   => ['label' => '会社名', 'type' => 'textarea'],
		'company_address'   => ['label' => '所在地', 'type' => 'textarea'],
		'company_phone'   => ['label' => '電話番号', 'type' => 'text'],
		'company_contact'   => ['label' => 'メールアドレス', 'type' => 'textarea'],
		'company_website'   => ['label' => 'ホームページURL', 'type' => 'url'],
		'company_remarks'   => ['label' => '備考', 'type' => 'textarea'],
	];
	echo '<table class="form-table" role="presentation">';
	foreach ($fields as $key => $opt) {
		$value = get_post_meta($post->ID, $key, true);

		echo '<tr>';
		echo '<th style="width:220px;"><label for="' . esc_attr($key) . '">' . esc_html($opt['label']) . '</label></th>';
		echo '<td>';

		if ($opt['type'] === 'textarea') {
			echo '<textarea id="' . esc_attr($key) . '" name="' . esc_attr($key) . '" rows="2" class="large-text">' . esc_textarea($value) . '</textarea>';
		} else {
			echo '<input type="' . esc_attr($opt['type']) . '" id="' . esc_attr($key) . '" name="' . esc_attr($key) . '" value="' . esc_attr($value) . '" class="regular-text">';
		}

		echo '</td>';
		echo '</tr>';
	}
	echo '</table>';
}

/**
 * ① 会社情報 保存
 */
add_action('save_post_companies', function ($post_id) {
	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
	if (!isset($_POST['company_info_nonce']) || !wp_verify_nonce($_POST['company_info_nonce'], 'save_company_info')) return;
	if (!current_user_can('edit_post', $post_id)) return;

	$keys = [
		'company_name',
		'company_address',
		'company_phone',
		'company_contact',
		'company_website',
		'company_remarks',
	];

	foreach ($keys as $key) {
		if (!isset($_POST[$key])) continue;
		$val = $_POST[$key];

		if ($key === 'company_website') {
			$val = esc_url_raw($val);
		} elseif ($key === 'company_phone') {
			$val = sanitize_text_field($val);
		} else {
			$val = sanitize_textarea_field($val);
		}
		update_post_meta($post_id, $key, $val);
	}
});

/**
 * ② 物件（property）投稿に「会社選択」メタボックス（＋プレビュー）
 */
add_action('add_meta_boxes', function () {
	add_meta_box(
		'property_company_selector',
		'会社情報（選択）',
		'render_property_company_selector',
		'property',
		'normal',
		'high'
	);

	// 注意喚起メタボックスを追加
	add_meta_box(
		'property_info_notice',
		'注意喚起',
		'render_property_info_notice',
		'property',
		'normal',
		'high'
	);
});

function render_property_company_selector($post)
{
	wp_nonce_field('save_property_company', 'property_company_nonce');

	$selected = (int) get_post_meta($post->ID, 'selected_company_id', true);

	$companies = get_posts([
		'post_type' => 'companies',
		'post_status' => 'publish',
		'numberposts' => -1,
		'orderby' => 'title',
		'order' => 'ASC',
	]);

	echo '<p style="margin:0 0 8px;">この物件に紐づける会社を選びます。</p>';
	echo '<select name="selected_company_id" style="width:100%; max-width:420px;">';
	echo '<option value="0">選択しない</option>';
	foreach ($companies as $c) {
		printf(
			'<option value="%d" %s>%s</option>',
			(int)$c->ID,
			selected($selected, (int)$c->ID, false),
			esc_html($c->post_title)
		);
	}
	echo '</select>';

	// 選択した会社情報をプレビュー（物件側では編集しない）
	if ($selected) {
		$preview = [
			'会社名' => get_post_meta($selected, 'company_name', true),
			'所在地' => get_post_meta($selected, 'company_address', true),
			'電話番号' => get_post_meta($selected, 'company_phone', true),
			'メールアドレス' => get_post_meta($selected, 'company_contact', true),
			'ホームページ' => get_post_meta($selected, 'company_website', true),
			'備考' => get_post_meta($selected, 'company_remarks', true),
		];

		echo '<hr style="margin:14px 0;">';
		echo '<h4 style="margin:0 0 8px;">選択中の会社プレビュー：' . esc_html(get_the_title($selected)) . '</h4>';
		echo '<table class="widefat striped" style="max-width:820px;">';
		foreach ($preview as $label => $value) {
			if (!$value) continue;
			echo '<tr>';
			echo '<th style="width:180px;">' . esc_html($label) . '</th>';
			echo '<td>';
			if ($label === 'ホームページ') {
				echo '<a href="' . esc_url($value) . '" target="_blank" rel="noopener">' . esc_html($value) . '</a>';
			} else {
				echo nl2br(esc_html($value));
			}
			echo '</td></tr>';
		}
		echo '</table>';
		echo '<p style="margin-top:10px;">会社情報の修正は「会社」メニュー側で行うと、紐づく物件に自動反映されます。</p>';
	}
}

// Contact Form 7：物件に紐づく会社のメールアドレスへ送信先を切り替え
add_filter('wpcf7_mail_components', 'change_recipient_by_company', 10, 3);
function change_recipient_by_company($components, $contact_form, $mail_obj)
{
	$property_id = 0;

	if (class_exists('WPCF7_Submission')) {
		$submission = WPCF7_Submission::get_instance();
		if ($submission) {
			$posted_data = $submission->get_posted_data();
			if (!empty($posted_data['property_id'])) {
				$property_id = intval($posted_data['property_id']);
			}
		}
	}

	if (!$property_id && function_exists('cf7msm_get')) {
		$stored_data = cf7msm_get('cf7msm_posted_data', []);
		if (is_array($stored_data) && !empty($stored_data['property_id'])) {
			$property_id = intval($stored_data['property_id']);
		}
	}

	if (!$property_id) return $components;

	$company_id = get_post_meta($property_id, 'selected_company_id', true);
	if (!$company_id) return $components;

	$company_contact = get_post_meta(intval($company_id), 'company_contact', true);
	if (empty($company_contact) || !is_string($company_contact)) return $components;

	$email = '';
	$trimmed = trim($company_contact);
	if (is_email($trimmed)) {
		$email = $trimmed;
	} elseif (preg_match('/[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}/', $trimmed, $matches)) {
		$email = $matches[0];
	}

	if ($email && is_email($email)) {
		$components['recipient'] = $email;
	}

	return $components;
}

// ----
/**
 * 注意喚起メタボックスの内容を表示
 */
function render_property_info_notice($post)
{
	echo '<div style="background-color: #fff3cd; border-left: 4px solid #ffc107; padding: 12px 16px; margin: 0;">';
	echo '<p style="margin: 0 0 8px 0; font-weight: bold; color: #856404; font-size: 14px;">';
	echo '⚠️ 物件情報詳細箇所は記入すること';
	echo '</p>';
	echo '<p style="margin: 0; color: #856404; font-size: 14px;">';
	echo '⚠️ 会社情報は更新すると変更されます';
	echo '</p>';
	echo '<p style="margin: 0; color: #856404; font-size: 14px;">';
	echo '⚠️ 番地の表示・非表示を要確認';
	echo '</p>';
	echo '</div>';
}

/**
 * ② 物件（property）に選択会社IDを保存
 */
add_action('save_post_property', function ($post_id) {
	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
	if (!isset($_POST['property_company_nonce']) || !wp_verify_nonce($_POST['property_company_nonce'], 'save_property_company')) return;
	if (!current_user_can('edit_post', $post_id)) return;

	$company_id = isset($_POST['selected_company_id']) ? (int) $_POST['selected_company_id'] : 0;
	update_post_meta($post_id, 'selected_company_id', $company_id);
});
// --------------------------------------------------------end


// ---------------------------------管理画面カスタマイズ
// property投稿タイプのタクソノミー表示を横並びに変更
function add_property_taxonomy_inline_styles()
{
	$screen = get_current_screen();
	// property投稿タイプの編集画面でのみ適用
	if (!$screen || $screen->post_type !== 'property') {
		return;
	}
?>
    <style type="text/css">
        /* 階層型タクソノミーリスト全体 */
        .editor-post-taxonomies__hierarchical-terms-list,
        .editor-post-taxonomies__flat-terms-list {
          list-style: none !important;
          margin: 0 !important;
          padding: 0 !important;
        }

        /* 親タームのli要素（ブロック要素として表示） */
        .editor-post-taxonomies__hierarchical-terms-list>li {
          margin-bottom: 12px !important;
          padding: 0 !important;
          display: block !important;
        }

        /* 親タームのラベル（ブロック要素として表示） */
        .editor-post-taxonomies__hierarchical-terms-list>li>label {
          display: block !important;
          margin-bottom: 6px !important;
          font-weight: 600 !important;
          cursor: pointer !important;
        }

        /* 子タームのリストを横並びに */
        .editor-post-taxonomies__hierarchical-terms-list>li>ul,
        .editor-post-taxonomies__hierarchical-terms-list li ul {
          display: flex !important;
          flex-wrap: wrap !important;
          gap: 8px 16px !important;
          margin: 0 !important;
          padding: 0 !important;
          list-style: none !important;
        }

        /* 子タームの各項目を横並びに */
        .editor-post-taxonomies__hierarchical-terms-list>li>ul>li,
        .editor-post-taxonomies__hierarchical-terms-list li ul li {
          margin: 0 !important;
          padding: 0 !important;
          display: inline-block !important;
        }

        /* 非階層型タクソノミーのリストアイテム */
        .editor-post-taxonomies__flat-terms-list>li {
          margin: 0 !important;
          padding: 0 !important;
          display: inline-block !important;
        }

        /* チェックボックスとラベルのスタイル（すべての階層レベル） */
        .editor-post-taxonomies__hierarchical-terms-list label,
        .editor-post-taxonomies__hierarchical-terms-list>li label,
        .editor-post-taxonomies__hierarchical-terms-list>li>ul>li label,
        .editor-post-taxonomies__hierarchical-terms-list li ul li label,
        .editor-post-taxonomies__flat-terms-list label,
        .editor-post-taxonomies__flat-terms-list>li label {
          display: inline-flex !important;
          align-items: center !important;
          white-space: nowrap !important;
          margin: 0 !important;
          cursor: pointer !important;
        }

        /* チェックボックス自体のスタイル */
        .editor-post-taxonomies__hierarchical-terms-list input[type="checkbox"],
        .editor-post-taxonomies__flat-terms-list input[type="checkbox"] {
          margin-right: 4px !important;
          flex-shrink: 0 !important;
        }

        /* タクソノミーパネル内のすべてのリストを対象（より広範囲なセレクタ） */
        .editor-post-taxonomies__panel ul,
        .components-panel__body ul[class*="terms"],
        .editor-post-taxonomies__hierarchical-terms-list,
        .editor-post-taxonomies__flat-terms-list {
          display: flex !important;
          flex-wrap: wrap !important;
          gap: 8px 16px !important;
          list-style: none !important;
          margin: 0 !important;
          padding: 0 !important;
        }

        /* タクソノミーパネル内のすべてのリストアイテム */
        .editor-post-taxonomies__panel ul>li,
        .components-panel__body ul[class*="terms"]>li,
        .editor-post-taxonomies__hierarchical-terms-list>li,
        .editor-post-taxonomies__flat-terms-list>li {
          margin: 0 !important;
          padding: 0 !important;
          display: inline-block !important;
        }

        /* タクソノミーパネル内のすべてのラベル */
        .editor-post-taxonomies__panel label,
        .components-panel__body ul[class*="terms"] label {
          display: inline-flex !important;
          align-items: center !important;
          white-space: nowrap !important;
          margin: 0 !important;
          cursor: pointer !important;
        }

        /* タクソノミーパネル内のすべてのチェックボックス */
        .editor-post-taxonomies__panel input[type="checkbox"],
        .components-panel__body ul[class*="terms"] input[type="checkbox"] {
          margin-right: 4px !important;
          flex-shrink: 0 !important;
        }

        /* より広範囲なセレクタ：property投稿タイプの編集画面のサイドバー内のすべてのリスト */
        .edit-post-sidebar .components-panel__body ul,
        .edit-post-sidebar .editor-post-taxonomies__panel ul,
        .edit-post-sidebar ul[class*="terms"] {
          display: flex !important;
          flex-wrap: wrap !important;
          gap: 8px 16px !important;
          list-style: none !important;
          margin: 0 !important;
          padding: 0 !important;
        }

        .edit-post-sidebar .components-panel__body ul>li,
        .edit-post-sidebar .editor-post-taxonomies__panel ul>li,
        .edit-post-sidebar ul[class*="terms"]>li {
          margin: 0 !important;
          padding: 0 !important;
          display: inline-block !important;
        }

        .edit-post-sidebar .components-panel__body label,
        .edit-post-sidebar .editor-post-taxonomies__panel label {
          display: inline-flex !important;
          align-items: center !important;
          white-space: nowrap !important;
          margin: 0 !important;
          cursor: pointer !important;
        }

        /* 注意喚起メタボックスを常に開いた状態にする */
        #property_info_notice .postbox-header .handle-actions,
        #property_info_notice .handlediv {
          display: none !important;
        }

        #property_info_notice.closed .inside {
          display: block !important;
        }

        #property_info_notice {
          border-left: 4px solid #ffc107 !important;
        }
    </style>
    <script type="text/javascript">
        jQuery(document).ready(function($) {
            // 注意喚起メタボックスが閉じられないようにする
            var $notice = $('#property_info_notice');
            if ($notice.length) {
                $notice.removeClass('closed');
                // closedクラスが再付与されても強制的に開く
                var observer = new MutationObserver(function(mutations) {
                    mutations.forEach(function(mutation) {
                        if (mutation.attributeName === 'class' && $notice.hasClass('closed')) {
                            $notice.removeClass('closed');
                        }
                    });
                });
                observer.observe($notice[0], {
                    attributes: true
                });
            }
        });
    </script>
    <?php
}
add_action('admin_head', 'add_property_taxonomy_inline_styles');

// 

/**
 * 検索条件に基づいて物件件数を取得するAJAXエンドポイント
 */
add_action('wp_ajax_get_property_count', 'get_property_count_by_conditions');
add_action('wp_ajax_nopriv_get_property_count', 'get_property_count_by_conditions');

function get_property_count_by_conditions()
{
	// 非ceを検証
	check_ajax_referer('search_count_nonce', 'nonce');

	// 検索条件を取得
	$args = [
		'post_type' => 'property',
		'post_status' => 'publish',
		'posts_per_page' => -1,
		'fields' => 'ids', // IDのみ取得してパフォーマンス向上
	];

	$tax_query = [];
	$meta_query = [];

	// 種別（land-category）
	if (!empty($_POST['land_category_items'])) {
		$land_category_items = is_array($_POST['land_category_items']) ? $_POST['land_category_items'] : [$_POST['land_category_items']];
		// カンマ区切りの値を分割
		$all_slugs = [];
		foreach ($land_category_items as $item) {
			if (strpos($item, ',') !== false) {
				$all_slugs = array_merge($all_slugs, explode(',', $item));
			} else {
				$all_slugs[] = $item;
			}
		}
		$tax_query[] = [
			'taxonomy' => 'land-category',
			'field' => 'slug',
			'terms' => array_unique($all_slugs),
			'operator' => 'IN',
		];
	}

	// 市区町村（land-area）
	if (!empty($_POST['land_area_items'])) {
		$land_area_items = is_array($_POST['land_area_items']) ? $_POST['land_area_items'] : [$_POST['land_area_items']];
		$tax_query[] = [
			'taxonomy' => 'land-area',
			'field' => 'slug',
			'terms' => $land_area_items,
			'operator' => 'IN',
		];
	}

	// 校区（school）
	if (!empty($_POST['school_items'])) {
		$school_items = is_array($_POST['school_items']) ? $_POST['school_items'] : [$_POST['school_items']];
		$tax_query[] = [
			'taxonomy' => 'school',
			'field' => 'slug',
			'terms' => $school_items,
			'operator' => 'IN',
		];
	}

	// 路線（route）
	if (!empty($_POST['route_items'])) {
		$route_items = is_array($_POST['route_items']) ? $_POST['route_items'] : [$_POST['route_items']];
		$tax_query[] = [
			'taxonomy' => 'route',
			'field' => 'slug',
			'terms' => $route_items,
			'operator' => 'IN',
		];
	}

	// 間取り（floor_plan）
	if (!empty($_POST['floor_plan_items'])) {
		$floor_plan_items = is_array($_POST['floor_plan_items']) ? $_POST['floor_plan_items'] : [$_POST['floor_plan_items']];
		// カンマ区切りの値を分割
		$all_slugs = [];
		foreach ($floor_plan_items as $item) {
			if (strpos($item, ',') !== false) {
				$all_slugs = array_merge($all_slugs, explode(',', $item));
			} else {
				$all_slugs[] = $item;
			}
		}
		$tax_query[] = [
			'taxonomy' => 'floor_plan',
			'field' => 'slug',
			'terms' => array_unique($all_slugs),
			'operator' => 'IN',
		];
	}

	// 物件情報（property_conditions）
	if (!empty($_POST['property_conditions_items'])) {
		$property_conditions_items = is_array($_POST['property_conditions_items']) ? $_POST['property_conditions_items'] : [$_POST['property_conditions_items']];
		$tax_query[] = [
			'taxonomy' => 'property_conditions',
			'field' => 'slug',
			'terms' => $property_conditions_items,
			'operator' => 'IN',
		];
	}

	// こだわり条件（conditions）
	if (!empty($_POST['conditions_items'])) {
		$conditions_items = is_array($_POST['conditions_items']) ? $_POST['conditions_items'] : [$_POST['conditions_items']];
		$tax_query[] = [
			'taxonomy' => 'conditions',
			'field' => 'slug',
			'terms' => $conditions_items,
			'operator' => 'IN',
		];
	}

	// タクソノミークエリを追加
	if (!empty($tax_query)) {
		$args['tax_query'] = $tax_query;
		if (count($tax_query) > 1) {
			$args['tax_query']['relation'] = 'AND';
		}
	}

	// 価格（area-price）
	if (!empty($_POST['price_min']) || !empty($_POST['price_max'])) {
		if (!empty($_POST['price_min']) && !empty($_POST['price_max'])) {
			$meta_query[] = [
				'key' => 'area-price',
				'value' => [intval($_POST['price_min']), intval($_POST['price_max'])],
				'compare' => 'BETWEEN',
				'type' => 'NUMERIC',
			];
		} elseif (!empty($_POST['price_min'])) {
			$meta_query[] = [
				'key' => 'area-price',
				'value' => intval($_POST['price_min']),
				'compare' => '>=',
				'type' => 'NUMERIC',
			];
		} elseif (!empty($_POST['price_max'])) {
			$meta_query[] = [
				'key' => 'area-price',
				'value' => intval($_POST['price_max']),
				'compare' => '<=',
				'type' => 'NUMERIC',
			];
		}
	}

	// 土地面積（land_area）
	if (!empty($_POST['land_area_min']) || !empty($_POST['land_area_max'])) {
		if (!empty($_POST['land_area_min']) && !empty($_POST['land_area_max'])) {
			$meta_query[] = [
				'key' => 'land_area',
				'value' => [intval($_POST['land_area_min']), intval($_POST['land_area_max'])],
				'compare' => 'BETWEEN',
				'type' => 'NUMERIC',
			];
		} elseif (!empty($_POST['land_area_min'])) {
			$meta_query[] = [
				'key' => 'land_area',
				'value' => intval($_POST['land_area_min']),
				'compare' => '>=',
				'type' => 'NUMERIC',
			];
		} elseif (!empty($_POST['land_area_max'])) {
			$meta_query[] = [
				'key' => 'land_area',
				'value' => intval($_POST['land_area_max']),
				'compare' => '<=',
				'type' => 'NUMERIC',
			];
		}
	}

	// 建物面積（use_area）
	if (!empty($_POST['use_area_min']) || !empty($_POST['use_area_max'])) {
		if (!empty($_POST['use_area_min']) && !empty($_POST['use_area_max'])) {
			$meta_query[] = [
				'key' => 'use_area',
				'value' => [intval($_POST['use_area_min']), intval($_POST['use_area_max'])],
				'compare' => 'BETWEEN',
				'type' => 'NUMERIC',
			];
		} elseif (!empty($_POST['use_area_min'])) {
			$meta_query[] = [
				'key' => 'use_area',
				'value' => intval($_POST['use_area_min']),
				'compare' => '>=',
				'type' => 'NUMERIC',
			];
		} elseif (!empty($_POST['use_area_max'])) {
			$meta_query[] = [
				'key' => 'use_area',
				'value' => intval($_POST['use_area_max']),
				'compare' => '<=',
				'type' => 'NUMERIC',
			];
		}
	}

	// 築年数（built_year_month）
	if (!empty($_POST['built_year_month']) && $_POST['built_year_month'] !== '指定しない') {
		// 築年数の処理（必要に応じて実装）
		// ACFフィールドの値に基づいて検索
	}

	// 徒歩時間（walk-station）
	if (!empty($_POST['walk_station']) && $_POST['walk_station'] !== '指定しない') {
		// 徒歩時間の処理（必要に応じて実装）
		// ACFフィールドの値に基づいて検索
	}

	// メタクエリを追加
	if (!empty($meta_query)) {
		$args['meta_query'] = $meta_query;
		if (count($meta_query) > 1) {
			$args['meta_query']['relation'] = 'AND';
		}
	}

	// クエリを実行
	$query = new WP_Query($args);
	$count = $query->found_posts;

	// 結果を返す
	wp_send_json_success([
		'count' => $count,
	]);
}

/**
 * AJAX用のnonceをフロントエンドに渡す
 */
add_action('wp_enqueue_scripts', function () {
	global $post;
	if (is_page_template('page-search.php') || (isset($post) && $post->post_name === 'search')) {
		wp_localize_script('my', 'searchAjax', [
			'ajaxurl' => admin_url('admin-ajax.php'),
			'nonce' => wp_create_nonce('search_count_nonce'),
		]);
	}
	// 路線フィルター用のAjax設定
	wp_localize_script('my', 'ROUTE_FILTER', [
		'ajaxurl' => admin_url('admin-ajax.php'),
		'nonce' => wp_create_nonce('route_filter_nonce'),
	]);
}, 20);

// ----------------------------------------------------------

/**
 * 路線名とひらがな読みのマッピング配列
 * 路線名（漢字） => ひらがな読み
 */
function get_route_hiragana_map()
{
	return [
		'JR三宮線' => 'さんみやせん',
		'JR名松線' => 'めいまつせん',
		'JR紀勢本線' => 'きせいほんせん',
		'JR草津線' => 'くさつ',
		'JR一身田' => 'いっしんでん',
		'JR三瀬谷' => 'さんせたに',
		'JR下庄' => 'しものしょう',
		'JR亀山' => 'かめやま',
		'JR伊勢柏崎' => 'いせはくさき',
		'JR佐奈' => 'さな',
		'JR六軒' => 'ろっけん',
		'JR多気' => 'たき',
		'JR多岐' => 'たき',
		'JR大内山' => 'おおうちやま',
		'JR川添' => 'かわて',
		'JR徳和' => 'とくわ',
		'JR松坂' => 'まつさか',
		'JR栃原' => 'とちはら',
		'JR津' => 'つ',
		'JR滝原' => 'たきはら',
		'JR相可' => 'そうか',
		'JR阿漕' => 'あこぎ',
		'JR高茶屋' => 'たかちゃや',
		'JR井田川' => 'いだがわ',
		'JR八田' => 'はちだ',
		'JR加佐登' => 'かさど',
		'JR南四日市' => 'みなみよっかいち',
		'JR名古屋' => 'なごや',
		'JR四日市' => 'よっかいち',
		'JR富田' => 'とみだ',
		'JR富田浜' => 'とみだはま',
		'JR弥富' => 'やとみ',
		'JR春田' => 'はるだ',
		'JR朝日' => 'あさけ',
		'JR桑名' => 'くわな',
		'JR永和' => 'ながわ',
		'JR川原田' => 'かわらだ',
		'JR河曲' => 'かわの',
		'JR河芸' => 'かわげ',
		'JR蟹江' => 'かにえ',
		'JR長嶋' => 'ながしま',
		'JR阿曽' => 'あそう',
		'四日市あすなろう鉄道内部線' => 'よっかいちあすなろてつどうないぶせん',
		'四日市あすなろ鉄道八王子線' => 'よっかいちあすなろてつどうはちおうじせん',
		'三岐鉄道三岐線' => 'さんぎてつどうさんぎ',
		'三岐鉄道北勢線' => 'さんぎてつどう',
		'伊勢鉄道' => 'いせてつどう',
		'伊勢鉄道伊勢線' => 'いせてつどういせせん',
		'伊賀鉄道伊賀線' => 'いがてつどういがせん',
		'八王子線' => 'はちおうじ',
		'四日市あすなろう鉄道' => 'よっかいちあすなろ',
		'四日市あすなろ鉄道八王子' => 'よっかいちあすなろてつどうはちおうじ',
		'近鉄大阪線' => 'おおさか',
		'近鉄伊賀線' => 'いが',
		'近鉄名古屋' => 'なごや',
		'近鉄山田線' => 'やまだ',
		'近鉄志摩線' => 'しま',
		'近鉄湯の山線' => 'ゆのやま',
		'近鉄鈴鹿' => 'すずか',
		'近鉄養老線' => 'ようろう',
		'近鉄鳥羽線' => 'とば',
		'養老鉄道線' => 'ようろうせん',
		'養老鉄道養老線' => 'ようろうせん',
		'桑名駅' => 'くわなえき',
		'近鉄長島駅' => 'ながしまえき',
		'富洲原駅' => 'とみながはらえき',
		'近鉄富田駅' => 'とみだえき',
		'霞ヶ浦駅' => 'かすみがうらえき',
		'川原町駅' => 'かわらまちえき',
		'近鉄四日市駅' => 'よっかいちえき',
		'新正駅' => 'しんしょうえき',
		'海山道駅' => 'みやまどえき',
		'塩浜駅' => 'しおはまえき',
		'北楠駅' => 'きたくすみえき',
		'長太ノ浦駅' => 'なごのうらえき',
		'楠駅' => 'くすみえきえき',
		'箕田駅' => 'みのだえき',
		'伊勢若松駅' => 'いせわかまつ',
		'千代崎駅' => 'ちよざきえき',
		'白子駅' => 'しろこえき',
		'鼓ヶ浦駅' => 'つつみがうらえき',
		'磯山駅' => 'いそやまえき',
		'大里駅' => 'おおさとえき',
		'豊津上野駅' => 'とよつかみのえき',
		'江戸橋駅' => 'えどばしえき',
		'津駅' => 'つえき',
		'津新町駅' => 'つしんまちえき',
		'高田本山駅' => 'たかだほんざんえき',
		'豊津上野駅' => 'とよつかみのえき',
		'江戸橋駅' => 'えどばしえき',
		'伊勢上野駅' => 'いせうえのえき',
		'久居駅' => 'ひさいえき',
		'南が丘駅' => 'みなみがおかえき',
		'桃園駅' => 'ももぞのえき',
		'伊勢中川駅' => 'いせなかがわえき',
		'伊勢中原駅' => 'いせなかはらえき',
		'松ヶ崎駅' => 'まつがさきえき',
		'東松阪駅' => 'ひがしまつさかえき',
		'松阪駅' => 'まつさかえき',
		'櫛田駅' => 'くしだえき',
		'漕代駅' => 'こいしろえき',
		'斎宮駅' => 'さいぐうえき',
		'明星駅' => 'みょうじょうえき',
		'牛田駅' => 'うしだえき',
		'伊勢寺駅' => 'いせでらえき',
		'小俣駅' => 'おばたえき',
		'宮町駅' => 'みやまちえき',
		'伊勢市駅' => 'いせしえき',
		'宇治山田駅' => 'うじやまだえき',
		'五十鈴川駅' => 'いすずがわえき',
		'朝熊駅' => 'あさくまえき',
		'池の浦シーサイド駅' => 'いけのうらしーさいどえき',
		'鳥羽駅' => 'とばえき',
		'中之郷駅' => 'なかのごうえき',
		'志摩赤崎駅' => 'しまあかさきえき',
		'船津駅' => 'ふなつえき',
		'加茂駅' => 'かもえき',
		'松尾駅' => 'まつおえき',
		'白木駅' => 'しらきえき',
		'五知駅' => 'ごちえき',
		'沓掛駅' => 'くつかけえき',
		'上之郷駅' => 'かみのごうえき',
		'志摩磯部駅' => 'しまいそべえき',
		'穴川駅' => 'あながわえき',
		'志摩横山駅' => 'しまよこやまえき',
		'鵜方駅' => 'うがたえき',
		'志摩神明駅' => 'しましんめいえき',
		'賢島駅' => 'かしこじまえき',
		'名張駅' => 'なばりえき',
		'桔梗が丘駅' => 'ききょうがおかえき',
		'美旗駅' => 'みはたえき',
		'伊賀神戸駅' => 'いがかんべえき',
		'青山町駅' => 'あおやまちょうえき',
		'伊賀上津駅' => 'いがこうづえき',
		'西青山駅' => 'にしあおやまえき',
		'東青山駅' => 'ひがしあおやまえき',
		'榊原温泉口駅' => 'さかきばらおんせんぐちえき',
		'大三駅' => 'おおみつえき',
		'伊勢石橋駅' => 'いせいしばしえき',
		'川合高岡駅' => 'かわいたかおかえき',
		'伊勢中川駅' => 'いせなかがわえき',
		'近鉄四日市駅' => 'きんてつよっかいちえき',
		'中川原駅' => 'なかがわはらえき',
		'伊勢松本駅' => 'いせまつほんえき',
		'伊勢川島駅' => 'いせかわしまえき',
		'高角駅' => 'たかつのえき',
		'追分駅' => 'おいわけえき',
		'伊勢長島駅' => 'いせながしまえき',
		'大羽根園駅' => 'おばねえんえき',
		'湯の山温泉駅' => 'ゆのやまおんせんえき',
		'伊勢若松駅' => 'いせわかまつえき',
		'柳駅' => 'やなぎえき',
		'鈴鹿市駅' => 'すずかしえき',
		'三日市駅' => 'みっかいちえき',
		'平田町駅' => 'へいたちょうえき',
		'赤堀駅' => 'あかほりえき',
		'日永駅' => 'ひながえき',
		'南日永駅' => 'みなみひながえき',
		'追分駅' => 'おいわけえき',
		'小古曽駅' => 'おこそえき',
		'内部駅' => 'うつべえき',
		'西日野駅' => 'にしひのえき',
		'伊勢朝日駅' => 'いせあさひえき',
		'馬道駅' => 'うまみちえき',
		'益生駅' => 'ますおえき',
		'朝日駅' => 'あさひえき',
		'富田駅' => 'とみだえき',
		'四日市駅' => 'よっかいちえき',
		'南四日市駅' => 'みなみよっかいちえき',
		'河原田駅' => 'かわらだえき',
		'河曲駅' => 'かわのえき',
		'加佐登駅' => 'かさどえき',
		'井田川駅' => 'いだがわえき',
		'亀山駅' => 'かめやまえき',
		'下庄駅' => 'しもしょうえき',
		'一身田駅' => 'いっしんでんえき',
		'津駅' => 'つえき',
		'阿漕駅' => 'あこぎえき',
		'高茶屋駅' => 'たかちゃやえき',
		'六軒駅' => 'ろっけんえき',
		'多気駅' => 'たきえき',
		'相可駅' => 'おうかえき',
		'佐奈駅' => 'さなえき',
		'栃原駅' => 'とちはらえき',
		'川添駅' => 'かわぞえき',
		'三瀬谷駅' => 'みせやえき',
		'滝原駅' => 'たきはらえき',
		'阿曽駅' => 'あそえき',
		'伊勢柏崎駅' => 'いせかしわざきえき',
		'大内山駅' => 'おおうちやまえき',
		'梅ヶ谷駅' => 'うめがたにえき',
		'紀伊長島駅' => 'きいながしまえき',
		'三野瀬駅' => 'みのせえき',
		'船津駅' => 'ふなつえき',
		'相賀駅' => 'おうがえき',
		'尾鷲駅' => 'おわせえき',
		'大曽根浦駅' => 'おおそねうらえき',
		'九鬼駅' => 'くきえき',
		'三木里駅' => 'みきざとえき',
		'賀田駅' => 'かたえき',
		'二木島駅' => 'ふたぎしまえき',
		'新鹿駅' => 'あたしかえき',
		'波田須駅' => 'はたずえき',
		'大泊駅' => 'おおとまりえき',
		'熊野市駅' => 'くまのしえき',
		'外城田駅' => 'ときだえきき',
		'田丸駅' => 'たまるえき',
		'宮川駅' => 'みやがわえき',
		'山田上口駅' => 'やまだかみぐちえき',
		'伊勢市駅' => 'いせしえき',
		'五十鈴ヶ丘駅' => 'いすずがおかえき',
		'池の浦駅' => 'いけのうらえき',
		'鳥羽駅' => 'とばえき',
		'上ノ庄駅' => 'かみのしょうえき',
		'権現前駅' => 'ごんげんまえき',
		'伊勢八太駅' => 'いせはたえき',
		'一志駅' => 'いちしえき',
		'井関駅' => 'いせきえき',
		'伊勢大井駅' => 'いせおおいえき',
		'伊勢川口駅' => 'いせかわぐちえき',
		'関ノ宮駅' => 'せきのみやえき',
		'家城駅' => 'いえきえき',
		'伊勢竹原駅' => 'いせたけはらえき',
		'伊勢鎌倉駅' => 'いせかまくらえき',
		'伊勢八知駅' => 'いせやちえき',
		'比津駅' => 'ひつえき',
		'伊勢奥津駅' => 'いせおきつえき',
		'河原田駅' => 'かわらだえき',
		'玉垣駅' => 'たまがきえき',
		'鈴鹿駅' => 'すずかえき',
		'鈴鹿サーキット稲生駅' => 'すずかさーきっといのうえき',
		'徳田駅' => 'とくだえき',
		'中瀬古駅' => 'なかせこえき',
		'伊勢上野駅' => 'いせうえのえき',
		'近鉄富田駅' => 'きんてつとみだえき',
		'三岐朝日駅' => 'さんぎあさひえき',
		'大矢知駅' => 'おおやちえき',
		'山城駅' => 'やまきえき',
		'保々駅' => 'ほぼえき',
		'北勢中央公園口駅' => 'きたせちゅうおうこうえんぐちえき',
		'伊勢治田駅' => 'いせはるだえき',
		'三里駅' => 'みさとえき',
		'丹生川駅' => 'にゅうがわえき',
		'梅戸井駅' => 'うめどいえき',
		'伊勢員弁駅' => 'いせいなべえき',
		'東藤原駅' => 'ひがしふじわらえき',
		'西野尻駅' => 'にしのじりえき',
		'西藤原駅' => 'にしふじわらえき',
		'西藤原駅' => 'にしふじわらえき',
		'西桑名駅' => 'にしくわなえき',
		'馬道駅' => 'うまみちえき',
		'西別所駅' => 'にしべっしょえき',
		'蓮花寺駅' => 'れんげじえき',
		'在良駅' => 'ありよしえき',
		'七和駅' => 'しちわえき',
		'穴太駅' => 'あのうえき',
		'六把野駅' => 'ろっぱのえき',
		'東員駅' => 'ひがしえき',
		'大泉駅' => 'おおいずみえき',
		'北大社駅' => 'きたおおやしろえき',
		'員弁駅' => 'いなべえき',
		'大央橋駅' => 'おおなかはしえき',
		'鹿島駅' => 'かしまえき',
		'阿下喜駅' => 'あげきえき',
		'伊賀神戸駅' => 'いがかんべえき',
		'比土駅' => 'えどえき',
		'伊賀上野駅' => 'いがうえのえき',
		'西大手駅' => 'にしおおてえき',
		'新居駅' => 'あらいえき',
		'市部駅' => 'いちべえき',
		'依那古駅' => 'いなここえき',
		'丸山駅' => 'まるやまえき',
		'猪田道駅' => 'いだみちえき',
		'茅町駅' => 'かやまちえき',
		'上野市駅' => 'うえのしえき',







	];
}

// Ajax

add_action('wp_ajax_filter_routes_by_hiragana', 'filter_routes_by_hiragana');
add_action('wp_ajax_nopriv_filter_routes_by_hiragana', 'filter_routes_by_hiragana');

function filter_routes_by_hiragana()
{
	// セキュリティ
	check_ajax_referer('route_filter_nonce', 'nonce');

	$taxonomy = 'route';
	$hiragana = isset($_POST['hiragana']) ? sanitize_text_field($_POST['hiragana']) : 'all';

	// 親ターム: route_definition
	$parent_term = get_term_by('slug', 'route_definition', $taxonomy);
	if (!$parent_term || is_wp_error($parent_term)) {
		wp_send_json_success(['html' => '<p class="p-route__no-results">route_definition が見つかりません。</p>']);
	}

	// 親タームでも表示するスラッグのリスト
	$parent_terms_to_show = array('yokkaichi-asunaro', 'youroutetudou', 'ise-tetudou');

	// 全ての路線を取得
	$all_routes = array();
	if (function_exists('get_all_child_routes')) {
		$all_routes = get_all_child_routes($parent_term->term_id, $taxonomy, $parent_terms_to_show);
	}

	// ひらがなフィルタリング
	if ($hiragana !== 'all' && !empty($all_routes)) {
		$filtered_routes = array();
		foreach ($all_routes as $route) {
			// 路線名からひらがな読みを取得
			$route_hiragana = function_exists('get_route_hiragana') ? get_route_hiragana($route->name) : '';
			// ひらがなの最初の文字から行を判定
			$hiragana_row = function_exists('get_hiragana_row') ? get_hiragana_row($route_hiragana) : '';

			if ($hiragana_row === $hiragana) {
				$filtered_routes[] = $route;
			}
		}
		$all_routes = $filtered_routes;
	}

	// HTML生成
	ob_start();
	if (!empty($all_routes)) : ?>
        <ul class="p-route__items">
            <?php foreach ($all_routes as $route) :
				// 路線名からひらがな読みを取得
				$route_hiragana = function_exists('get_route_hiragana') ? get_route_hiragana($route->name) : '';
				// ひらがなの最初の文字から行を判定
				$hiragana_row = function_exists('get_hiragana_row') ? get_hiragana_row($route_hiragana) : '';
			?>
                <li class="p-route__item" data-hiragana-row="<?php echo esc_attr($hiragana_row); ?>" data-route-name="<?php echo esc_attr($route->name); ?>">
                    <a href="<?php echo esc_url(get_term_link($route)); ?>" class="p-route__link">
                        <div class="p-route__link-content">
                            <span class="p-route__name"><?php echo esc_html($route->name); ?></span>
                            <span class="p-route__count"><?php echo esc_html($route->count); ?>件</span>
                        </div>
                        <span class="p-route__arrow">></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else : ?>
        <p class="p-route__no-results">該当する路線がありません。</p>
<?php endif;

	$html = ob_get_clean();
	wp_send_json_success(['html' => $html]);
}

function route_get_hiragana_group($slug)
{
	// jr- や kintetsu- を除去
	$slug = preg_replace('/^(jr-|kintetsu-)/', '', $slug);

	$first = mb_substr($slug, 0, 1, 'UTF-8');

	$map = [
		'あ' => ['a'],
		'か' => ['k'],
		'さ' => ['s'],
		'た' => ['t'],
		'な' => ['n'],
		'は' => ['h'],
		'ま' => ['m'],
		'や' => ['y'],
		'ら' => ['r'],
		'わ' => ['w'],
	];

	foreach ($map as $group => $letters) {
		if (in_array($first, $letters, true)) return $group;
	}

	return 'other';
}

/**
 * 公開中の物件件数を取得し、1週間ごとに更新する
 * 件数が変わっていれば更新する
 */
function get_property_count_with_update()
{
	$transient_key = 'property_count_data';
	$last_check_key = 'property_count_last_check';
	$previous_count_key = 'property_count_previous';

	// 現在の公開中の物件件数を取得（wp_count_postsを使用して確実に取得）
	$post_counts = wp_count_posts('property');
	$current_count = isset($post_counts->publish) ? (int) $post_counts->publish : 0;

	// 前回のチェック日時を取得
	$last_check = get_option($last_check_key, 0);
	$current_time = current_time('timestamp');
	$one_week_ago = $current_time - WEEK_IN_SECONDS;

	// キャッシュされたデータを取得
	$cached_data = get_transient($transient_key);
	$previous_count = (int) get_option($previous_count_key, 0);

	// 件数が変わっておらず、1週間以内でキャッシュがある場合のみそのまま返す
	if ($cached_data !== false && $last_check > $one_week_ago && $current_count === $previous_count) {
		return $cached_data;
	}

	// 件数が変わった、初回、またはキャッシュ切れの場合は最新値で更新
	$current_date = current_time('Y年n月j日');
	$data = [
		'count' => $current_count,
		'date' => $current_date,
		'formatted_count' => number_format($current_count),
	];

	set_transient($transient_key, $data, WEEK_IN_SECONDS);
	update_option($previous_count_key, $current_count);
	update_option($last_check_key, $current_time);

	return $data;
}

/**
 * 数値のみとする ACF フィールド名（サーバー／管理画面JSで共通）。
 *
 * @return string[]
 */
function apoa_get_acf_numeric_field_names()
{
	return [
		'area-price',
		'buy-rent',
		'deposit',
		'deposit_amortization',
		'key_money',
		'management_fee',
		'management_feedeposit',
		'contract_term',
	];
}

/**
 * 数値のみとする ACF フィールドキー（管理画面の id acf-field_* に対応する field_*）。
 *
 * @return string[]
 */
function apoa_get_acf_numeric_field_keys()
{
	return [
		'field_697ee106460a4',
		'field_6990ce4081380',
		'field_6990ce2f8137f',
		'field_6990ce5681381',
		'field_6990ce7381382',
		'field_6990ce8281383',
		'field_6990ceba81384',
		'field_6990cad250682',
		'field_6990cbc050687',
		'field_6990ced281385',
		'field_6990d2f5e427f',
		'field_69907eb1ec5c7'
	];
}

/**
 * 数値バリデーション対象の ACF フィールドか（名前またはキーで判定）。
 *
 * @param array<string, mixed> $field
 */
function apoa_acf_is_numeric_validated_field($field)
{
	if (!empty($field['key']) && in_array($field['key'], apoa_get_acf_numeric_field_keys(), true)) {
		return true;
	}

	return !empty($field['name']) && in_array($field['name'], apoa_get_acf_numeric_field_names(), true);
}

/**
 * 数値フィールドに識別用クラスを付与（管理画面JSが .acf-input-wrap を特定するため）。
 *
 * @param array<string, mixed> $field
 * @return array<string, mixed>
 */
function apoa_acf_prepare_numeric_field_class($field)
{
	if (!apoa_acf_is_numeric_validated_field($field)) {
		return $field;
	}

	$existing = isset($field['wrapper']['class']) ? (string) $field['wrapper']['class'] : '';
	$field['wrapper']['class'] = trim($existing . ' apoa-acf-numeric-field');

	return $field;
}
add_filter('acf/prepare_field', 'apoa_acf_prepare_numeric_field_class');

/**
 * ACF 編集画面：数字以外入力時に .acf-input-wrap 直下へ注意文を表示。
 */
function apoa_acf_numeric_hint_admin_scripts()
{
	$path = get_template_directory() . '/js/acf-numeric-hint.js';
	if (!is_readable($path)) {
		return;
	}

	wp_enqueue_script(
		'apoa-acf-numeric-hint',
		get_template_directory_uri() . '/js/acf-numeric-hint.js',
		['jquery', 'acf-input'],
		(string) filemtime($path),
		true
	);

	wp_localize_script('apoa-acf-numeric-hint', 'apoaAcfNumericFields', [
		'message' => '数字を入れてください。',
		'keys' => apoa_get_acf_numeric_field_keys(),
		'names' => apoa_get_acf_numeric_field_names(),
	]);
}
add_action('acf/input/admin_enqueue_scripts', 'apoa_acf_numeric_hint_admin_scripts');

/**
 * ACF：数値チェック本体（キー／名前ごとの validate フィルターから呼ぶ）。
 *
 * @param mixed $value
 * @param array<string, mixed> $field
 */
function apoa_acf_validate_numeric_field_value($valid, $value, $field, $input)
{
	if ($valid !== true) {
		return $valid;
	}

	if ($value === '' || $value === null || $value === false) {
		return $valid;
	}

	if (is_array($value)) {
		return $valid;
	}

	if (is_int($value) || is_float($value)) {
		return $valid;
	}

	$str = trim((string) $value);
	if ($str === '') {
		return $valid;
	}

	$normalized = str_replace(',', '', $str);
	if (!is_numeric($normalized)) {
		return '半角の数値のみ入力してください。';
	}

	return $valid;
}

/**
 * フィールドキー／名前単位で validate を登録（汎用 acf/validate_value より確実に該当フィールドへ紐づく）。
 */
function apoa_acf_register_numeric_value_validators()
{
	foreach (apoa_get_acf_numeric_field_keys() as $key) {
		add_filter('acf/validate_value/key=' . $key, 'apoa_acf_validate_numeric_field_value', 10, 4);
	}

	foreach (apoa_get_acf_numeric_field_names() as $name) {
		add_filter('acf/validate_value/name=' . $name, 'apoa_acf_validate_numeric_field_value', 10, 4);
	}
}
add_action('acf/init', 'apoa_acf_register_numeric_value_validators');

// ---------------------------------------------------------------------------
// 物件（property）の「物件条件」タクソノミー（property_conditions）編集ロック
// 既定の解除パスワードは「2026」。上書きする場合のみ wp-config で定義:
// define( 'APOA_PROPERTY_CONDITIONS_TAX_PASSWORD', '別の文字列' );
// ロックを無効にする場合: define( 'APOA_PROPERTY_CONDITIONS_TAX_PASSWORD', '' );
// ---------------------------------------------------------------------------

/**
 * 解除用パスワード（未定義時は 2026）。定数が空文字のときはロック無効。
 */
function apoa_property_conditions_tax_password_value()
{
	if (defined('APOA_PROPERTY_CONDITIONS_TAX_PASSWORD')) {
		return (string) constant('APOA_PROPERTY_CONDITIONS_TAX_PASSWORD');
	}

	return '2026';
}

/**
 * 物件条件タクソノミーのパスワードロックを使うか。
 */
function apoa_property_conditions_tax_lock_enabled()
{
	return apoa_property_conditions_tax_password_value() !== '';
}

/**
 * ページ表示ごとの nonce 用トランジェントキー（時間ではなく「別ページ・再読込で nonce が変わる」ことで再ロック）。
 *
 * @param int    $user_id
 * @param string $page_nonce
 */
function apoa_pc_tax_unlock_transient_key($user_id, $page_nonce)
{
	return 'apoa_pct_' . md5((string) $user_id . '|' . $page_nonce);
}

/**
 * 指定ユーザーがこのページ nonce で解除済みか。
 *
 * @param int    $user_id
 * @param string $page_nonce
 */
function apoa_pc_tax_is_unlocked_for_nonce($user_id, $page_nonce)
{
	if (!apoa_property_conditions_tax_lock_enabled() || !is_user_logged_in() || $user_id <= 0) {
		return true;
	}

	$page_nonce = is_string($page_nonce) ? sanitize_text_field($page_nonce) : '';
	if ($page_nonce === '') {
		return false;
	}

	return (bool) get_transient(apoa_pc_tax_unlock_transient_key($user_id, $page_nonce));
}

/**
 * REST リクエストからページ nonce を取得する。
 *
 * @param WP_REST_Request $request
 */
function apoa_pc_tax_get_page_nonce_from_request($request)
{
	$keys = [
		'X_Apoa_Pc_Tax_Page_Nonce',
		'X-Apoa-Pc-Tax-Page-Nonce',
		'x_apoa_pc_tax_page_nonce',
	];

	foreach ($keys as $key) {
		$h = $request->get_header($key);
		if (is_string($h) && $h !== '') {
			$h = sanitize_text_field($h);

			return strlen($h) > 64 ? substr($h, 0, 64) : $h;
		}
	}

	return '';
}

/**
 * この REST リクエストの文脈で物件条件タームの変更が許可されるか。
 *
 * @param WP_REST_Request $request
 */
function apoa_user_can_assign_property_conditions_terms_for_request($request)
{
	if (!apoa_property_conditions_tax_lock_enabled() || !is_user_logged_in()) {
		return true;
	}

	$uid = get_current_user_id();
	$nonce = apoa_pc_tax_get_page_nonce_from_request($request);

	return apoa_pc_tax_is_unlocked_for_nonce($uid, $nonce);
}

/**
 * @return int[]
 */
function apoa_sorted_term_ids($post_id, $taxonomy)
{
	$ids = wp_get_post_terms($post_id, $taxonomy, ['fields' => 'ids']);
	if (is_wp_error($ids) || !is_array($ids)) {
		return [];
	}
	$ids = array_map('intval', $ids);
	sort($ids);

	return $ids;
}

/**
 * REST 保存の直前に、変更前の物件条件タームを記録する。
 *
 * @param stdClass|WP_Post $prepared_post
 * @param WP_REST_Request  $request
 * @return stdClass|WP_Post
 */
function apoa_rest_pre_insert_property_store_pc_terms($prepared_post, $request)
{
	if (!apoa_property_conditions_tax_lock_enabled() || !taxonomy_exists('property_conditions')) {
		return $prepared_post;
	}

	$post_id = 0;
	if (is_object($prepared_post) && isset($prepared_post->ID)) {
		$post_id = (int) $prepared_post->ID;
	} elseif (is_array($prepared_post) && !empty($prepared_post['ID'])) {
		$post_id = (int) $prepared_post['ID'];
	}

	if ($post_id > 0) {
		$GLOBALS['apoa_prev_property_conditions_terms'] = apoa_sorted_term_ids($post_id, 'property_conditions');
	} else {
		$GLOBALS['apoa_prev_property_conditions_terms'] = [];
	}

	return $prepared_post;
}
add_filter('rest_pre_insert_property', 'apoa_rest_pre_insert_property_store_pc_terms', 5, 2);

/**
 * REST で物件を保存した直後、未解除ユーザーによる物件条件の変更を元に戻す。
 *
 * @param WP_Post         $post
 * @param WP_REST_Request $request
 * @param bool            $creating
 */
function apoa_rest_insert_property_revert_pc_terms_if_locked($post, $request, $creating)
{
	if (!apoa_property_conditions_tax_lock_enabled() || !taxonomy_exists('property_conditions')) {
		return;
	}

	if (apoa_user_can_assign_property_conditions_terms_for_request($request)) {
		return;
	}

	$post_id = (int) $post->ID;
	if ($post_id <= 0) {
		return;
	}

	$old = isset($GLOBALS['apoa_prev_property_conditions_terms']) && is_array($GLOBALS['apoa_prev_property_conditions_terms'])
		? $GLOBALS['apoa_prev_property_conditions_terms']
		: [];
	$old = array_map('intval', $old);
	sort($old);

	$new = apoa_sorted_term_ids($post_id, 'property_conditions');

	if ($old === $new) {
		return;
	}

	static $apoa_pc_tax_reverting = false;
	if ($apoa_pc_tax_reverting) {
		return;
	}
	$apoa_pc_tax_reverting = true;
	wp_set_object_terms($post_id, $old, 'property_conditions', false);
	$apoa_pc_tax_reverting = false;
}
add_action('rest_insert_property', 'apoa_rest_insert_property_revert_pc_terms_if_locked', 999, 3);

/**
 * 解除用 REST（パスワード検証後、ログインユーザーに一時的に編集権を付与）。
 *
 * @return WP_REST_Response|WP_Error
 */
function apoa_rest_unlock_property_conditions($request)
{
	if (!apoa_property_conditions_tax_lock_enabled()) {
		return new WP_Error('apoa_pc_disabled', '物件条件ロックは無効です。', ['status' => 400]);
	}

	$uid = get_current_user_id();
	$fail_key = 'apoa_pc_tax_fail_' . $uid;
	$fails = (int) get_transient($fail_key);
	if ($fails >= 5) {
		return new WP_Error(
			'apoa_pc_rate',
			'試行回数が多すぎます。しばらく待ってから再度お試しください。',
			['status' => 429]
		);
	}

	$password = $request->get_param('password');
	$password = is_string($password) ? $password : '';

	if ($password === '' || !hash_equals(apoa_property_conditions_tax_password_value(), $password)) {
		set_transient($fail_key, $fails + 1, 15 * MINUTE_IN_SECONDS);

		return new WP_Error('apoa_pc_wrong', 'パスワードが正しくありません。', ['status' => 403]);
	}

	delete_transient($fail_key);

	$page_nonce = $request->get_param('page_nonce');
	$page_nonce = is_string($page_nonce) ? sanitize_text_field($page_nonce) : '';
	if ($page_nonce === '' || strlen($page_nonce) > 64) {
		return new WP_Error('apoa_pc_nonce', 'ページ情報が無効です。エディターを再読み込みしてください。', ['status' => 400]);
	}

	// 有効期限はゴミ掃除用（実質は「この読み込みの nonce」との組み合わせでのみ有効）
	$ttl = (int) apply_filters('apoa_property_conditions_unlock_transient_ttl', DAY_IN_SECONDS);
	if ($ttl < HOUR_IN_SECONDS) {
		$ttl = HOUR_IN_SECONDS;
	}

	set_transient(apoa_pc_tax_unlock_transient_key($uid, $page_nonce), 1, $ttl);

	return new WP_REST_Response(['success' => true], 200);
}

/**
 * @return bool
 */
function apoa_rest_unlock_property_conditions_permission()
{
	if (!is_user_logged_in()) {
		return false;
	}

	if (!post_type_exists('property')) {
		return false;
	}

	$pto = get_post_type_object('property');
	if (!$pto) {
		return false;
	}

	return current_user_can($pto->cap->edit_posts);
}

add_action('rest_api_init', function () {
	register_rest_route('apoa/v1', '/unlock-property-conditions', [
		'methods'             => 'POST',
		'callback'            => 'apoa_rest_unlock_property_conditions',
		'permission_callback' => 'apoa_rest_unlock_property_conditions_permission',
		'args'                => [
			'password' => [
				'type'     => 'string',
				'required' => true,
			],
			'page_nonce' => [
				'type'     => 'string',
				'required' => true,
			],
		],
	]);
});

// 「箇条書き」ブロック（core/list のバリエーション）をブロック一覧に追加
add_action('enqueue_block_editor_assets', function () {
	$path = get_template_directory() . '/js/block-kajogaki.js';
	if (!is_readable($path)) {
		return;
	}

	wp_enqueue_script(
		'apoa-block-kajogaki',
		get_template_directory_uri() . '/js/block-kajogaki.js',
		['wp-blocks', 'wp-dom-ready'],
		(string) filemtime($path),
		true
	);
});

// 投稿編集画面: 子タームを持つ親ターム（地域・路線・買う・売る等）をグレー＆選択不可に
add_action('admin_enqueue_scripts', function ($hook) {
	if ($hook !== 'post.php' && $hook !== 'post-new.php') {
		return;
	}

	$path = get_template_directory() . '/js/admin-parent-terms-lock.js';
	if (!is_readable($path)) {
		return;
	}

	wp_enqueue_script(
		'apoa-parent-terms-lock',
		get_template_directory_uri() . '/js/admin-parent-terms-lock.js',
		[],
		(string) filemtime($path),
		true
	);
});

add_action('enqueue_block_editor_assets', function () {
	if (!apoa_property_conditions_tax_lock_enabled() || !post_type_exists('property')) {
		return;
	}

	$screen = function_exists('get_current_screen') ? get_current_screen() : null;
	if (!$screen || $screen->post_type !== 'property') {
		return;
	}

	$path = get_template_directory() . '/js/block-editor-property-conditions-tax-lock.js';
	if (!is_readable($path)) {
		return;
	}

	$page_nonce = wp_generate_password(24, false, false);

	wp_enqueue_script(
		'apoa-pc-tax-lock-editor',
		get_template_directory_uri() . '/js/block-editor-property-conditions-tax-lock.js',
		[
			'wp-plugins',
			'wp-edit-post',
			'wp-element',
			'wp-components',
			'wp-data',
			'wp-api-fetch',
			'wp-i18n',
			'wp-dom-ready',
		],
		(string) filemtime($path),
		true
	);

	$uid = get_current_user_id();

	wp_localize_script('apoa-pc-tax-lock-editor', 'apoaPcTaxLock', [
		'lockEnabled'       => true,
		'pageUnlockNonce'   => $page_nonce,
		'locked'            => !apoa_pc_tax_is_unlocked_for_nonce($uid, $page_nonce),
		'taxonomyAriaLabel' => '物件条件',
	]);
});


/**
 * webp が存在すれば webp、無ければ元拡張子で <img> を出力するヘルパー
 *
 * 使用例:
 *   <?php the_webp_image('top-img1.png', 'メインビジュアル', ['width' => 1440, 'height' => 800, 'class' => 'p-top__hero', 'loading' => 'lazy']); ?>
 *
 * - $filename: テーマ /img/ からの相対パス（例: 'foo.png' または 'icon/email.png'）
 * - $alt: alt 属性（装飾画像は '' を渡す）
 * - $attrs: 任意の追加属性（class, width, height, loading, decoding など）
 *
 * 動作:
 * - 同名の .webp が存在すれば <img src=".webp"> を出力
 * - .webp が無ければ元拡張子の <img> を出力（フォールバック）
 * - svg/gif は webp 化対象外なので常に元拡張子の <img>
 *
 * 注: <picture> ラップは行わない。webp 非対応ブラウザ（~3%）では表示されない。
 *     PC/SP で別画像を出し分けたい場合は別ヘルパーで対応する。
 */
function get_webp_image($filename, $alt = '', $attrs = [])
{
	$theme_dir = get_template_directory();
	$theme_uri = get_template_directory_uri();
	$ext       = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

	$src_filename = $filename;
	if (in_array($ext, ['png', 'jpg', 'jpeg'], true)) {
		$webp_rel  = preg_replace('/\.(png|jpe?g)$/i', '.webp', $filename);
		$webp_path = $theme_dir . '/img/' . $webp_rel;
		if (file_exists($webp_path)) {
			$src_filename = $webp_rel;
		}
	}

	$attr_str = '';
	foreach ($attrs as $k => $v) {
		$attr_str .= ' ' . esc_attr($k) . '="' . esc_attr($v) . '"';
	}

	return sprintf(
		'<img src="%s/img/%s" alt="%s"%s>',
		esc_url($theme_uri),
		esc_attr($src_filename),
		esc_attr($alt),
		$attr_str
	);
}

function the_webp_image($filename, $alt = '', $attrs = [])
{
	echo get_webp_image($filename, $alt, $attrs);
}

/**
 * 投稿の閲覧数（PV）を post meta `post_views_count` に記録する。
 * single.php 等のテンプレート表示時に track_post_views() 経由で呼ばれる。
 */
function set_post_views($post_id)
{
	$count_key = 'post_views_count';
	$count = (int) get_post_meta($post_id, $count_key, true);
	update_post_meta($post_id, $count_key, $count + 1);
}

/**
 * 単一投稿ページ表示時に閲覧数を +1。
 * - ログインユーザー（管理者/編集者）はカウントしない
 * - プレビューはカウントしない
 */
function track_post_views()
{
	if (!is_singular('post')) return;
	if (is_preview()) return;
	if (is_user_logged_in()) return;

	$post_id = get_the_ID();
	if (!$post_id) return;

	set_post_views($post_id);
}
add_action('wp_head', 'track_post_views');

/**
 * 物件（property）編集画面にACF「area-price」の単位注意喚起メタボックスを表示
 */
add_action('add_meta_boxes', function () {
	add_meta_box(
		'area-price-unit-notice',
		'販売価格（area-price）入力ルール',
		function () {
			echo '<p style="margin:0 0 8px;color:#d63638;font-weight:bold;font-size:14px;">';
			echo '⚠ 単位は「<strong>万円</strong>」で入力してください';
			echo '</p>';
			echo '<ul style="margin:0;padding-left:1.2em;font-size:13px;line-height:1.7;">';
			echo '<li>3,000万円 → <code>3000</code></li>';
			echo '<li>1億2,000万円 → <code>12000</code></li>';
			echo '<li>カンマ・「万円」などの文字は入れない</li>';
			echo '</ul>';
		},
		'property',
		'side',
		'high'
	);
});

/**
 * land-area タクソノミーの親（ルート）タームを管理画面のチェックリストで選択不可にする。
 * Walker でサーバー側に disabled 属性を埋め込み、JS でもクリックを遮断する二重ガード。
 */
if (is_admin()) {
	add_action('admin_init', function () {
		if (!class_exists('Walker_Category_Checklist')) {
			require_once ABSPATH . 'wp-admin/includes/class-walker-category-checklist.php';
		}

		if (!class_exists('WP_Apoa_Land_Area_Walker_Checklist')) {
			class WP_Apoa_Land_Area_Walker_Checklist extends Walker_Category_Checklist
			{
				public function start_el(&$output, $category, $depth = 0, $args = array(), $current_object_id = 0)
				{
					$buffer = '';
					parent::start_el($buffer, $category, $depth, $args, $current_object_id);

					if ((int) $category->parent === 0) {
						$taxonomy = isset($args['taxonomy']) ? $args['taxonomy'] : 'land-area';
						$term_id  = (int) $category->term_id;
						$id_attr  = 'id="in-' . $taxonomy . '-' . $term_id . '"';
						$buffer   = str_replace(
							$id_attr,
							$id_attr . ' disabled="disabled"',
							$buffer
						);
						$buffer = str_replace(
							'<label class="selectit">',
							'<label class="selectit is-disabled-term">',
							$buffer
						);
					}

					$output .= $buffer;
				}
			}
		}
	});

	add_filter('wp_terms_checklist_args', function ($args, $post_id) {
		if (isset($args['taxonomy']) && $args['taxonomy'] === 'land-area' && class_exists('WP_Apoa_Land_Area_Walker_Checklist')) {
			$args['walker'] = new WP_Apoa_Land_Area_Walker_Checklist();
		}
		return $args;
	}, 10, 2);

	add_action('admin_head', function () {
		$screen = get_current_screen();
		if (!$screen || !in_array($screen->base, ['post', 'edit'], true)) {
			return;
		}
		echo '<style>
			.selectit.is-disabled-term { opacity: .5; cursor: not-allowed; pointer-events: none; }
			.selectit.is-disabled-term input { pointer-events: none; }
		</style>';
	});

	add_action('admin_footer-post.php', 'wp_apoa_lock_land_area_parents_js');
	add_action('admin_footer-post-new.php', 'wp_apoa_lock_land_area_parents_js');
}

function wp_apoa_lock_land_area_parents_js()
{
	$top_terms = get_terms([
		'taxonomy'   => 'land-area',
		'parent'     => 0,
		'hide_empty' => false,
		'fields'     => 'ids',
	]);

	if (empty($top_terms) || is_wp_error($top_terms)) {
		return;
	}
?>
	<script>
		(function() {
			var ids = <?php echo wp_json_encode(array_map('intval', $top_terms)); ?>;

			function lockParents() {
				ids.forEach(function(id) {
					['in-land-area-' + id, 'in-popular-land-area-' + id].forEach(function(elId) {
						var el = document.getElementById(elId);
						if (!el) return;
						el.disabled = true;
						el.checked = false;
						var label = el.closest('label');
						if (label) label.classList.add('is-disabled-term');
					});
				});
			}

			lockParents();
			if (document.readyState === 'loading') {
				document.addEventListener('DOMContentLoaded', lockParents);
			}

			document.addEventListener('click', function(e) {
				var label = e.target.closest('label.is-disabled-term');
				if (label) {
					e.preventDefault();
					e.stopPropagation();
				}
			}, true);
		})();
	</script>
<?php
}
