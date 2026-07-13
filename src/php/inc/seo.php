<?php
/**
 * MIESMA SEO/Head meta module
 *
 * 設計書: MIESMA_head要素設計.md
 *
 * - title          → pre_get_document_title フィルタで上書き
 * - meta / OGP    → wp_head アクション (priority 5)
 * - JSON-LD       → wp_head アクション (priority 6)
 */

if (!defined('ABSPATH')) {
	exit;
}

// =========================================
// 定数
// =========================================
const MIESMA_SITE_NAME    = 'MIESMA';
const MIESMA_SITE_URL     = 'https://miesma-realestate.com/';
const MIESMA_LEGAL_NAME   = 'Belive株式会社';
const MIESMA_ORG_ID       = 'https://miesma-realestate.com/#organization';
const MIESMA_WEBSITE_ID   = 'https://miesma-realestate.com/#website';
const MIESMA_TEL_INTL     = '+81-59-222-7776';
const MIESMA_EMAIL        = 'miesma.realestate@gmail.com';
const MIESMA_LICENSE      = '三重県知事第3032号';

function miesma_ogp_image_url() {
	return get_template_directory_uri() . '/img/ogp/miesma-ogp.png';
}

function miesma_logo_url() {
	return get_template_directory_uri() . '/img/logo/logo.png';
}

// =========================================
// ページキー判定
// =========================================
function miesma_get_page_key() {
	if (is_404()) {
		return '404';
	}
	if (is_front_page()) {
		return 'home';
	}

	if (is_singular()) {
		$pt = get_post_type();

		if ($pt === 'property') {
			return 'property_single';
		}
		if ($pt === 'blog') {
			return 'blog_single';
		}
		if (is_page()) {
			$slug = get_post_field('post_name');
			$page_keys = [
				'propertysearch', 'search', 'area', 'flow', 'news', 'new-property',
				'company', 'contact', 'privacy-policy', 'site-policy',
			];
			if (in_array($slug, $page_keys, true)) {
				return 'page_' . $slug;
			}
		}
		if ($pt === 'post') {
			return 'news_single';
		}
	}

	if (is_post_type_archive('property')) {
		return 'property_archive';
	}
	if (is_tax('conditions', 'pickup-property')) {
		return 'pickup_property';
	}
	if (is_post_type_archive('blog') || is_tax('blog_cat')) {
		return 'blog_archive';
	}
	if (is_post_type_archive('news') || is_home()) {
		return 'news_archive';
	}

	return 'default';
}

// =========================================
// noindex 判定
// =========================================
function miesma_is_noindex_page() {
	if (is_404()) {
		return true;
	}
	// 絞り込みパラメータ付き検索結果は重複防止のため noindex
	if (is_page('search') && !empty($_GET)) {
		return true;
	}
	if (is_post_type_archive('property') && !empty($_GET)) {
		return true;
	}
	return false;
}

// =========================================
// 現在URL（canonical 用、クエリは原則落とす）
// =========================================
function miesma_current_canonical_url() {
	if (is_singular()) {
		return get_permalink();
	}
	if (is_post_type_archive()) {
		return get_post_type_archive_link(get_query_var('post_type'));
	}
	if (is_tax() || is_category() || is_tag()) {
		$term = get_queried_object();
		if ($term && !is_wp_error($term)) {
			return get_term_link($term);
		}
	}
	if (is_home() && !is_front_page()) {
		$page_for_posts = (int) get_option('page_for_posts');
		if ($page_for_posts) {
			return get_permalink($page_for_posts);
		}
	}
	return home_url(add_query_arg([], $GLOBALS['wp']->request));
}

// =========================================
// 抜粋（description 用、約100字）
// =========================================
function miesma_make_excerpt($post_id, $length = 100) {
	$post = get_post($post_id);
	if (!$post) {
		return '';
	}
	$text = $post->post_excerpt ?: $post->post_content;
	$text = wp_strip_all_tags(strip_shortcodes($text));
	$text = preg_replace('/\s+/u', '', $text);
	if (mb_strlen($text) > $length) {
		$text = mb_substr($text, 0, $length) . '…';
	}
	return $text;
}

// =========================================
// 投稿アイキャッチURL
// =========================================
function miesma_post_thumbnail_url($post_id = null) {
	$post_id = $post_id ?: get_the_ID();
	if (has_post_thumbnail($post_id)) {
		$url = get_the_post_thumbnail_url($post_id, 'full');
		if ($url) {
			return $url;
		}
	}
	return miesma_ogp_image_url();
}

// =========================================
// 物件用：land-category タームから schema @type を判定
// =========================================
function miesma_property_schema_type($post_id) {
	$terms = get_the_terms($post_id, 'land-category');
	if (!$terms || is_wp_error($terms)) {
		return 'Product';
	}
	foreach ($terms as $t) {
		if (mb_strpos($t->name, 'マンション') !== false) {
			return 'Apartment';
		}
		if (mb_strpos($t->name, '一戸建て') !== false) {
			return 'SingleFamilyResidence';
		}
	}
	return 'Product'; // 土地・事業用
}

// 売却済み判定（property_conditions タクソノミの info-buy ターム）
function miesma_property_is_sold($post_id) {
	$conds = get_the_terms($post_id, 'property_conditions');
	if (!$conds || is_wp_error($conds)) {
		return false;
	}
	foreach ($conds as $c) {
		if ($c->slug === 'info-buy') {
			return true;
		}
	}
	return false;
}

// =========================================
// ページ別メタ設定
// =========================================
function miesma_get_page_meta() {
	$key  = miesma_get_page_key();
	$home = untrailingslashit(MIESMA_SITE_URL);

	$static = [
		'home' => [
			'title'    => '三重県の不動産情報サイト｜売買・賃貸物件ならMIESMA',
			'desc'     => '三重県全域の不動産情報を掲載するポータルサイトMIESMA。マンション・一戸建て・土地・店舗・事務所など、売買から賃貸まで幅広い物件をご紹介。大家様の仲介手数料0円。あなたの住まい探しをお手伝いします。',
			'og_title' => '三重県の不動産情報サイト｜売買・賃貸物件ならMIESMA',
			'og_desc'  => '三重県全域の不動産情報を掲載するポータルサイト。売買から賃貸まで幅広い物件をご紹介。大家様の仲介手数料0円。',
			'tw_title' => '三重県の不動産情報サイト｜MIESMA',
			'tw_desc'  => '三重県全域の不動産を掲載。売買・賃貸の物件をMIESMAで。大家様の仲介手数料0円。',
			'og_type'  => 'website',
			'url'      => $home . '/',
		],
		'page_propertysearch' => [
			'title'    => '物件種別から探す｜三重県の不動産（マンション・一戸建て・土地）｜MIESMA',
			'desc'     => '三重県の不動産を物件種別から検索。新築・中古マンション、新築・中古一戸建て、売土地、店舗、事務所、賃貸物件など、ご希望の種別から最適な物件をMIESMAでお探しいただけます。',
			'og_title' => '物件種別から探す｜三重県の不動産｜MIESMA',
			'og_desc'  => 'マンション・一戸建て・土地・店舗・賃貸など、物件種別から三重県の不動産を検索できます。',
			'og_type'  => 'website',
			'url'      => $home . '/propertysearch/',
		],
		'page_search' => [
			'title'    => 'こだわり条件から物件検索｜三重県の不動産情報サイトMIESMA',
			'desc'     => '三重県の不動産をこだわり条件から検索。4LDK以上・ペット可・駅徒歩10分以内・南向き・リフォーム済み・オートロックなど、希望条件を組み合わせて理想の住まいをMIESMAで見つけられます。',
			'og_title' => 'こだわり条件から物件検索｜三重県の不動産｜MIESMA',
			'og_desc'  => '4LDK以上・ペット可・駅徒歩10分以内など、こだわり条件で三重県の不動産を検索。',
			'og_type'  => 'website',
			'url'      => $home . '/search/',
		],
		'pickup_property' => [
			'title'    => 'おすすめ物件・ピックアップ｜三重県の不動産ならMIESMA',
			'desc'     => 'MIESMAが厳選した三重県のおすすめ物件をご紹介。スタッフ注目のマンション・一戸建て・土地・賃貸物件をピックアップ。新着・人気の物件情報をいち早くチェックできます。',
			'og_title' => 'おすすめ物件・ピックアップ｜三重県の不動産｜MIESMA',
			'og_desc'  => 'MIESMA厳選の三重県おすすめ物件。注目の売買・賃貸物件をピックアップしてご紹介。',
			'og_type'  => 'website',
			'url'      => $home . '/property_conditions/pickup-property/',
		],
		'page_area' => [
			'title'    => '地域・エリアから探す｜三重県（津市・松阪市ほか）の不動産｜MIESMA',
			'desc'     => '三重県全域の不動産を地域・エリア・沿線・駅・地図から検索。津市・松阪市・多気郡明和町など、住みたいエリアからマンション・一戸建て・土地・賃貸物件をMIESMAでお探しいただけます。',
			'og_title' => '地域・エリアから探す｜三重県の不動産｜MIESMA',
			'og_desc'  => '津市・松阪市ほか三重県全域の不動産を、エリア・沿線・駅・地図から検索できます。',
			'og_type'  => 'website',
			'url'      => $home . '/area/',
		],
		'page_flow' => [
			'title'    => '不動産購入・売却の流れ｜三重県の不動産情報サイトMIESMA',
			'desc'     => '不動産の購入・売却の流れをわかりやすく解説。三重県で家や土地を「買いたい」「売りたい」方に、お問い合わせから契約・お引き渡しまでの手順をMIESMAがサポート。初めての方も安心です。',
			'og_title' => '不動産購入・売却の流れ｜三重県の不動産｜MIESMA',
			'og_desc'  => 'お問い合わせから契約・お引き渡しまで。三重県の不動産売買の流れをMIESMAが解説。',
			'og_type'  => 'article',
			'url'      => $home . '/flow/',
		],
		'page_news' => [
			'title'    => 'お知らせ・新着情報｜三重県の不動産情報サイトMIESMA',
			'desc'     => 'MIESMAからのお知らせ・新着情報の一覧です。三重県の不動産に関する最新情報、キャンペーン、営業日のご案内などを随時更新してお届けします。',
			'og_title' => 'お知らせ・新着情報｜MIESMA',
			'og_desc'  => 'MIESMAの最新のお知らせ・新着情報を掲載しています。',
			'og_type'  => 'website',
			'url'      => $home . '/news/',
		],
		'news_archive' => [
			'title'    => 'お知らせ・新着情報｜三重県の不動産情報サイトMIESMA',
			'desc'     => 'MIESMAからのお知らせ・新着情報の一覧です。三重県の不動産に関する最新情報、キャンペーン、営業日のご案内などを随時更新してお届けします。',
			'og_title' => 'お知らせ・新着情報｜MIESMA',
			'og_desc'  => 'MIESMAの最新のお知らせ・新着情報を掲載しています。',
			'og_type'  => 'website',
			'url'      => $home . '/news/',
		],
		'blog_archive' => [
			'title'    => '不動産コラム｜住まい探しのお役立ち情報｜MIESMA',
			'desc'     => '三重県で住まいを探す方に役立つ不動産コラム。物件選びのポイント、購入・売却の基礎知識、エリア情報など、MIESMAスタッフがお届けするお役立ち情報をまとめています。',
			'og_title' => '不動産コラム｜お役立ち情報｜MIESMA',
			'og_desc'  => '三重県の住まい探しに役立つ不動産コラムをMIESMAがお届けします。',
			'og_type'  => 'website',
			'url'      => $home . '/blog_cat/',
		],
		'page_company' => [
			'title'    => '会社概要｜Belive株式会社（津市の不動産会社）｜MIESMA',
			'desc'     => 'MIESMAを運営するBelive株式会社の会社概要。三重県津市藤方に拠点を置き1984年創業。三重県全域の不動産売買・賃貸を取り扱っています。会社データ・所在地・お問い合わせ先はこちら。',
			'og_title' => '会社概要｜Belive株式会社｜MIESMA',
			'og_desc'  => 'MIESMA運営会社 Belive株式会社の会社概要。三重県津市・1984年創業の不動産会社です。',
			'og_type'  => 'website',
			'url'      => $home . '/company/',
		],
		'page_contact' => [
			'title'    => 'お問い合わせ・無料会員登録｜三重県の不動産MIESMA',
			'desc'     => '三重県の不動産に関するお問い合わせ・無料会員登録はこちら。物件のご相談、売却査定のご依頼、未公開物件のご案内など、MIESMAがお客様の住まい探しをサポート。LINEでもご相談いただけます。',
			'og_title' => 'お問い合わせ・無料会員登録｜MIESMA',
			'og_desc'  => '三重県の不動産のご相談・売却査定・会員登録はMIESMAへ。LINEでもご相談OK。',
			'og_type'  => 'website',
			'url'      => $home . '/contact/',
		],
		'page_privacy-policy' => [
			'title'    => 'プライバシーポリシー｜MIESMA',
			'desc'     => 'MIESMA（運営：Belive株式会社）のプライバシーポリシー。お客様の個人情報の取り扱い方針について記載しています。',
			'og_title' => 'プライバシーポリシー｜MIESMA',
			'og_desc'  => 'MIESMAのプライバシーポリシー（個人情報の取り扱い方針）です。',
			'og_type'  => 'website',
			'url'      => $home . '/privacy-policy/',
		],
		'page_site-policy' => [
			'title'    => 'サイトポリシー｜MIESMA',
			'desc'     => 'MIESMAのサイトポリシー（ご利用条件）。当サイトのご利用にあたっての条件・免責事項・著作権について記載しています。',
			'og_title' => 'サイトポリシー｜MIESMA',
			'og_desc'  => 'MIESMAのサイトポリシー（利用条件・免責事項・著作権）です。',
			'og_type'  => 'website',
			'url'      => $home . '/site-policy/',
		],
		'page_new-property' => [
			'title'    => '新着物件情報｜三重県の不動産情報サイトMIESMA',
			'desc'     => '三重県の新着不動産物件情報。MIESMAに新しく掲載された売買・賃貸物件をいち早くご紹介します。マンション・一戸建て・土地など最新情報をチェック。',
			'og_title' => '新着物件情報｜三重県の不動産｜MIESMA',
			'og_desc'  => 'MIESMAに新しく掲載された三重県の売買・賃貸物件をご紹介します。',
			'og_type'  => 'website',
			'url'      => $home . '/new-property/',
		],
		'404' => [
			'title'    => 'ページが見つかりません（404）｜MIESMA',
			'desc'     => 'お探しのページは見つかりませんでした。URLが変更・削除された可能性があります。MIESMAトップから物件をお探しください。',
			'og_title' => 'ページが見つかりません（404）｜MIESMA',
			'og_desc'  => 'お探しのページは見つかりませんでした。',
			'og_type'  => 'website',
			'url'      => $home . '/',
		],
	];

	if (isset($static[$key])) {
		$meta = $static[$key];
		return $meta;
	}

	// ===== 動的ページ =====
	if ($key === 'news_single') {
		$title    = wp_strip_all_tags(get_the_title());
		$desc     = miesma_make_excerpt(get_the_ID());
		return [
			'title'    => $title . '｜お知らせ｜MIESMA',
			'desc'     => $desc,
			'og_title' => $title . '｜MIESMA',
			'og_desc'  => $desc,
			'og_type'  => 'article',
			'url'      => get_permalink(),
			'image'    => miesma_post_thumbnail_url(),
		];
	}

	if ($key === 'blog_single') {
		$title = wp_strip_all_tags(get_the_title());
		$desc  = miesma_make_excerpt(get_the_ID());
		return [
			'title'    => $title . '｜不動産コラム｜MIESMA',
			'desc'     => $desc,
			'og_title' => $title . '｜MIESMA',
			'og_desc'  => $desc,
			'og_type'  => 'article',
			'url'      => get_permalink(),
			'image'    => miesma_post_thumbnail_url(),
		];
	}

	if ($key === 'property_single') {
		$pid       = get_the_ID();
		$name      = wp_strip_all_tags(get_the_title());
		$price     = function_exists('get_field') ? (string) get_field('area-price') : '';
		$cat_terms = get_the_terms($pid, 'land-category');
		$cat       = ($cat_terms && !is_wp_error($cat_terms)) ? $cat_terms[0]->name : '物件';
		$addr      = function_exists('get_field') ? (string) get_field('property_address') : '';

		$price_part = $price ? ' ' . $price . '万円' : '';
		$loc_part   = $addr ? '【' . $addr . '】' : '';
		$title_str  = "{$name}｜{$cat}{$price_part}｜三重県の不動産｜MIESMA";
		$desc       = "{$loc_part}三重県の{$cat}{$price_part}。詳細はMIESMAをご覧ください。お問い合わせ・資料請求はこちら。";

		return [
			'title'    => $title_str,
			'desc'     => $desc,
			'og_title' => "{$name}｜{$cat}{$price_part}｜MIESMA",
			'og_desc'  => "三重県の{$cat}{$price_part}。詳細はMIESMAへ。",
			'og_type'  => 'article',
			'url'      => get_permalink(),
			'image'    => miesma_post_thumbnail_url(),
		];
	}

	if ($key === 'property_archive') {
		$pt_obj   = get_post_type_object('property');
		$cat_name = $pt_obj ? $pt_obj->labels->name : '物件';
		// 種別タクソノミの絞り込みが効いていれば名前を反映
		$term = get_queried_object();
		if ($term && isset($term->name)) {
			$cat_name = $term->name;
		}
		return [
			'title'    => "{$cat_name}の一覧｜三重県の不動産｜MIESMA",
			'desc'     => "三重県の{$cat_name}物件一覧。希望の{$cat_name}をMIESMAでまとめてチェック。最新の物件情報を掲載中です。",
			'og_title' => "{$cat_name}の一覧｜三重県の不動産｜MIESMA",
			'og_desc'  => "三重県の{$cat_name}をMIESMAでまとめて検索できます。",
			'og_type'  => 'website',
			'url'      => miesma_current_canonical_url(),
		];
	}

	// フォールバック
	return [
		'title'    => trim(wp_strip_all_tags(get_the_title())) . '｜MIESMA',
		'desc'     => '',
		'og_title' => trim(wp_strip_all_tags(get_the_title())) . '｜MIESMA',
		'og_desc'  => '',
		'og_type'  => 'website',
		'url'      => miesma_current_canonical_url(),
	];
}

// =========================================
// All in One SEO 検出
//   AIOSEO が有効なら title/desc/OGP/twitter/canonical/robots は AIOSEO 側に委ねる。
//   本モジュールは JSON-LD のみを出力する。
// =========================================
function miesma_aioseo_active() {
	return function_exists('aioseo') || defined('AIOSEO_VERSION') || defined('AIOSEO_PLUGIN_DIR');
}

// =========================================
// og:type 上書き（AIOSEO 無料版は og:type=website を選択不可のため）
//   記事系ページのみ article、それ以外は website を強制。
// =========================================
add_filter('aioseo_facebook_type', function ($type) {
	// 記事コンテンツは article
	if (is_singular('post') || is_singular('blog') || is_singular('property')) {
		return 'article';
	}
	// /flow は解説記事なので article（設計書指定）
	if (is_page('flow')) {
		return 'article';
	}
	// その他（トップ・一覧・LP・ポリシー等）は website
	return 'website';
});

// =========================================
// AIOSEO 非導入時のみ、title/desc/OGP/twitter/canonical/robots を本モジュールで出力する
// =========================================
if (!miesma_aioseo_active()) {

	// WordPress 標準の重複出力を抑止
	remove_action('wp_head', 'rel_canonical');
	remove_action('wp_head', 'wp_robots', 1);

	// title フィルタ
	add_filter('pre_get_document_title', function ($title) {
		$meta = miesma_get_page_meta();
		if (!empty($meta['title'])) {
			return $meta['title'];
		}
		return $title;
	}, 99);

	add_filter('document_title_parts', function ($parts) {
		unset($parts['site'], $parts['tagline']);
		return $parts;
	});

	// head meta 出力（priority 5：他の meta より先頭寄り）
	add_action('wp_head', function () {
		$meta     = miesma_get_page_meta();
		$url      = !empty($meta['url']) ? $meta['url'] : miesma_current_canonical_url();
		$desc     = $meta['desc']     ?? '';
		$og_title = $meta['og_title'] ?? ($meta['title'] ?? '');
		$og_desc  = $meta['og_desc']  ?? $desc;
		$og_type  = $meta['og_type']  ?? 'website';
		$og_image = $meta['image']    ?? miesma_ogp_image_url();

		echo "\n<!-- MIESMA SEO (fallback: AIOSEO未導入) -->\n";

		if (miesma_is_noindex_page()) {
			echo '<meta name="robots" content="noindex, follow">' . "\n";
		} else {
			echo '<meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1">' . "\n";
		}

		if ($desc) {
			printf('<meta name="description" content="%s">' . "\n", esc_attr($desc));
		}

		printf('<link rel="canonical" href="%s">' . "\n", esc_url($url));

		printf('<meta property="og:site_name" content="%s">' . "\n", esc_attr(MIESMA_SITE_NAME));
		echo '<meta property="og:locale" content="ja_JP">' . "\n";
		printf('<meta property="og:type" content="%s">' . "\n", esc_attr($og_type));
		printf('<meta property="og:url" content="%s">' . "\n", esc_url($url));
		printf('<meta property="og:title" content="%s">' . "\n", esc_attr($og_title));
		if ($og_desc) {
			printf('<meta property="og:description" content="%s">' . "\n", esc_attr($og_desc));
		}
		printf('<meta property="og:image" content="%s">' . "\n", esc_url($og_image));
		echo '<meta property="og:image:width" content="1200">' . "\n";
		echo '<meta property="og:image:height" content="630">' . "\n";

		echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
		if (!empty($meta['tw_title'])) {
			printf('<meta name="twitter:title" content="%s">' . "\n", esc_attr($meta['tw_title']));
		}
		if (!empty($meta['tw_desc'])) {
			printf('<meta name="twitter:description" content="%s">' . "\n", esc_attr($meta['tw_desc']));
		}

		if ($og_type === 'article' && is_singular()) {
			printf('<meta property="article:published_time" content="%s">' . "\n", esc_attr(get_the_date('c')));
			printf('<meta property="article:modified_time" content="%s">' . "\n", esc_attr(get_the_modified_date('c')));
		}
	}, 5);

} // end if (!miesma_aioseo_active())

// =========================================
// JSON-LD（priority 6）
// =========================================
add_action('wp_head', function () {
	$key = miesma_get_page_key();
	$out = [];

	// ===== 共通：RealEstateAgent + WebSite（404 では出さない）=====
	if ($key !== '404') {
		$organization = [
			'@context'   => 'https://schema.org',
			'@type'      => 'RealEstateAgent',
			'@id'        => MIESMA_ORG_ID,
			'name'       => MIESMA_SITE_NAME,
			'legalName'  => MIESMA_LEGAL_NAME,
			'url'        => MIESMA_SITE_URL,
			'logo'       => miesma_logo_url(),
			'image'      => miesma_ogp_image_url(),
			'email'      => MIESMA_EMAIL,
			'telephone'  => MIESMA_TEL_INTL,
			'foundingDate'     => '1984-08',
			'numberOfEmployees'=> 35,
			'address'    => [
				'@type'           => 'PostalAddress',
				'postalCode'      => '514-0815',
				'addressRegion'   => '三重県',
				'addressLocality' => '津市',
				'streetAddress'   => '藤方1704-2',
				'addressCountry'  => 'JP',
			],
			'areaServed' => [
				'@type' => 'AdministrativeArea',
				'name'  => '三重県',
			],
			'sameAs' => [
				'https://www.instagram.com/miesma2026/',
				'https://lin.ee/1Lm4cc64',
			],
			'identifier' => [
				'@type' => 'PropertyValue',
				'name'  => '宅地建物取引業免許番号',
				'value' => MIESMA_LICENSE,
			],
		];

		$website = [
			'@context'  => 'https://schema.org',
			'@type'     => 'WebSite',
			'@id'       => MIESMA_WEBSITE_ID,
			'name'      => MIESMA_SITE_NAME,
			'url'       => MIESMA_SITE_URL,
			'publisher' => ['@id' => MIESMA_ORG_ID],
			'inLanguage'=> 'ja',
			'potentialAction' => [
				'@type'  => 'SearchAction',
				'target' => [
					'@type'       => 'EntryPoint',
					'urlTemplate' => MIESMA_SITE_URL . 'search/?keyword={search_term_string}',
				],
				'query-input' => 'required name=search_term_string',
			],
		];

		$out[] = $organization;
		$out[] = $website;
	}

	// ===== ページ別 JSON-LD =====
	$extra = miesma_build_page_jsonld($key);
	foreach ($extra as $node) {
		$out[] = $node;
	}

	foreach ($out as $node) {
		echo "\n" . '<script type="application/ld+json">' . "\n";
		echo wp_json_encode($node, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
		echo "\n" . '</script>';
	}
	echo "\n";
}, 6);

// =========================================
// パンくず JSON-LD ノード生成
// =========================================
function miesma_breadcrumb_node($items) {
	$list = [];
	$pos  = 1;
	foreach ($items as $name => $href) {
		$entry = [
			'@type'    => 'ListItem',
			'position' => $pos++,
			'name'     => $name,
		];
		if ($href) {
			$entry['item'] = $href;
		}
		$list[] = $entry;
	}
	return [
		'@context'        => 'https://schema.org',
		'@type'           => 'BreadcrumbList',
		'itemListElement' => $list,
	];
}

// =========================================
// ページ別 JSON-LD
// =========================================
function miesma_build_page_jsonld($key) {
	$home = MIESMA_SITE_URL;
	$nodes = [];

	switch ($key) {
		case 'home':
			// 共通のみで充分
			break;

		case 'page_propertysearch':
			$nodes[] = [
				'@context' => 'https://schema.org',
				'@type'    => 'CollectionPage',
				'name'     => '物件種別から探す',
				'url'      => $home . 'propertysearch/',
				'isPartOf' => ['@id' => MIESMA_WEBSITE_ID],
			];
			$nodes[] = miesma_breadcrumb_node([
				'ホーム'         => $home,
				'物件種別で探す' => $home . 'propertysearch/',
			]);
			break;

		case 'page_search':
			$nodes[] = miesma_breadcrumb_node([
				'ホーム'       => $home,
				'条件から探す' => $home . 'search/',
			]);
			break;

		case 'pickup_property':
			$nodes[] = [
				'@context' => 'https://schema.org',
				'@type'    => 'CollectionPage',
				'name'     => 'おすすめ物件 PICK UP',
				'url'      => $home . 'property_conditions/pickup-property/',
				'isPartOf' => ['@id' => MIESMA_WEBSITE_ID],
			];
			$nodes[] = miesma_breadcrumb_node([
				'ホーム'         => $home,
				'おすすめ物件'   => $home . 'property_conditions/pickup-property/',
			]);
			break;

		case 'page_area':
			$nodes[] = [
				'@context' => 'https://schema.org',
				'@type'    => 'CollectionPage',
				'name'     => '地域・エリアから探す',
				'url'      => $home . 'area/',
				'isPartOf' => ['@id' => MIESMA_WEBSITE_ID],
			];
			$nodes[] = miesma_breadcrumb_node([
				'ホーム'     => $home,
				'地域で探す' => $home . 'area/',
			]);
			break;

		case 'page_flow':
			$nodes[] = miesma_breadcrumb_node([
				'ホーム'             => $home,
				'購入・売却の流れ'   => $home . 'flow/',
			]);
			break;

		case 'page_news':
		case 'news_archive':
			$nodes[] = [
				'@context' => 'https://schema.org',
				'@type'    => 'CollectionPage',
				'name'     => 'お知らせ',
				'url'      => $home . 'news/',
				'isPartOf' => ['@id' => MIESMA_WEBSITE_ID],
			];
			$nodes[] = miesma_breadcrumb_node([
				'ホーム'   => $home,
				'お知らせ' => $home . 'news/',
			]);
			break;

		case 'news_single':
			$title = wp_strip_all_tags(get_the_title());
			$nodes[] = [
				'@context'         => 'https://schema.org',
				'@type'            => 'NewsArticle',
				'headline'         => $title,
				'description'      => miesma_make_excerpt(get_the_ID()),
				'image'            => miesma_post_thumbnail_url(),
				'datePublished'    => get_the_date('c'),
				'dateModified'     => get_the_modified_date('c'),
				'mainEntityOfPage' => get_permalink(),
				'author'           => ['@id' => MIESMA_ORG_ID],
				'publisher'        => ['@id' => MIESMA_ORG_ID],
			];
			$nodes[] = miesma_breadcrumb_node([
				'ホーム'   => $home,
				'お知らせ' => $home . 'news/',
				$title     => get_permalink(),
			]);
			break;

		case 'blog_archive':
			$nodes[] = [
				'@context'  => 'https://schema.org',
				'@type'     => 'Blog',
				'name'      => 'MIESMA 不動産コラム',
				'url'       => $home . 'blog_cat/',
				'publisher' => ['@id' => MIESMA_ORG_ID],
			];
			$nodes[] = miesma_breadcrumb_node([
				'ホーム' => $home,
				'コラム' => $home . 'blog_cat/',
			]);
			break;

		case 'blog_single':
			$title = wp_strip_all_tags(get_the_title());
			$nodes[] = [
				'@context'         => 'https://schema.org',
				'@type'            => 'BlogPosting',
				'headline'         => $title,
				'description'      => miesma_make_excerpt(get_the_ID()),
				'image'            => miesma_post_thumbnail_url(),
				'datePublished'    => get_the_date('c'),
				'dateModified'     => get_the_modified_date('c'),
				'mainEntityOfPage' => get_permalink(),
				'author'           => ['@id' => MIESMA_ORG_ID],
				'publisher'        => ['@id' => MIESMA_ORG_ID],
			];
			$nodes[] = miesma_breadcrumb_node([
				'ホーム' => $home,
				'コラム' => $home . 'blog_cat/',
				$title   => get_permalink(),
			]);
			break;

		case 'page_company':
			// 会社情報ページは共通 #organization をフルで再掲（補強用）
			$nodes[] = [
				'@context'  => 'https://schema.org',
				'@type'     => 'RealEstateAgent',
				'@id'       => MIESMA_ORG_ID,
				'name'      => MIESMA_SITE_NAME,
				'legalName' => MIESMA_LEGAL_NAME,
				'url'       => MIESMA_SITE_URL,
				'logo'      => miesma_logo_url(),
				'telephone' => MIESMA_TEL_INTL,
				'email'     => MIESMA_EMAIL,
				'foundingDate'      => '1984-08',
				'founder'           => ['@type' => 'Person', 'name' => '濵田 強'],
				'numberOfEmployees' => 35,
				'address' => [
					'@type'           => 'PostalAddress',
					'postalCode'      => '514-0815',
					'addressRegion'   => '三重県',
					'addressLocality' => '津市',
					'streetAddress'   => '藤方1704-2',
					'addressCountry'  => 'JP',
				],
				'areaServed' => ['@type' => 'AdministrativeArea', 'name' => '三重県'],
				'sameAs'     => [
					'https://www.instagram.com/miesma2026/',
					'https://lin.ee/1Lm4cc64',
				],
				'identifier' => [
					'@type' => 'PropertyValue',
					'name'  => '宅地建物取引業免許番号',
					'value' => MIESMA_LICENSE,
				],
				// TODO: 営業時間 / 定休日 / 地図座標 が確定したら追加
			];
			$nodes[] = miesma_breadcrumb_node([
				'ホーム'   => $home,
				'会社情報' => $home . 'company/',
			]);
			break;

		case 'page_contact':
			$nodes[] = [
				'@context' => 'https://schema.org',
				'@type'    => 'ContactPage',
				'name'     => 'お問い合わせ',
				'url'      => $home . 'contact/',
				'about'    => ['@id' => MIESMA_ORG_ID],
			];
			$nodes[] = miesma_breadcrumb_node([
				'ホーム'         => $home,
				'お問い合わせ'   => $home . 'contact/',
			]);
			break;

		case 'page_privacy-policy':
			$nodes[] = miesma_breadcrumb_node([
				'ホーム'                 => $home,
				'プライバシーポリシー'   => $home . 'privacy-policy/',
			]);
			break;

		case 'page_site-policy':
			$nodes[] = miesma_breadcrumb_node([
				'ホーム'           => $home,
				'サイトポリシー'   => $home . 'site-policy/',
			]);
			break;

		case 'page_new-property':
			$nodes[] = [
				'@context' => 'https://schema.org',
				'@type'    => 'CollectionPage',
				'name'     => '新着物件情報',
				'url'      => $home . 'new-property/',
				'isPartOf' => ['@id' => MIESMA_WEBSITE_ID],
			];
			$nodes[] = miesma_breadcrumb_node([
				'ホーム'   => $home,
				'新着物件' => $home . 'new-property/',
			]);
			break;

		case 'property_archive':
			$term = get_queried_object();
			$name = ($term && isset($term->name)) ? $term->name : '物件';
			$url  = miesma_current_canonical_url();
			$nodes[] = [
				'@context' => 'https://schema.org',
				'@type'    => 'CollectionPage',
				'name'     => $name . 'の一覧',
				'url'      => $url,
				'isPartOf' => ['@id' => MIESMA_WEBSITE_ID],
			];
			break;

		case 'property_single':
			$pid    = get_the_ID();
			$name   = wp_strip_all_tags(get_the_title());
			$type   = miesma_property_schema_type($pid);
			$is_sold= miesma_property_is_sold($pid);
			$price  = function_exists('get_field') ? trim((string) get_field('area-price')) : '';
			$addr   = function_exists('get_field') ? trim((string) get_field('property_address')) : '';
			$layout = function_exists('get_field') ? trim((string) get_field('layout')) : '';
			$built  = function_exists('get_field') ? trim((string) get_field('built_year_month')) : '';
			$use_a  = function_exists('get_field') ? trim((string) get_field('use_area')) : '';
			$land_a = function_exists('get_field') ? trim((string) get_field('land_area')) : '';

			$prop = [
				'@context'    => 'https://schema.org',
				'@type'       => $type,
				'name'        => $name,
				'description' => miesma_make_excerpt($pid),
				'image'       => [miesma_post_thumbnail_url()],
				'url'         => get_permalink(),
			];

			if ($addr) {
				$prop['address'] = [
					'@type'          => 'PostalAddress',
					'addressRegion'  => '三重県',
					'streetAddress'  => $addr,
					'addressCountry' => 'JP',
				];
			}

			// 居住用物件のみ詳細スペックを付与
			if (in_array($type, ['Apartment', 'SingleFamilyResidence'], true)) {
				if ($layout && preg_match('/(\d+)\s*[SLDK]/u', $layout, $m)) {
					$prop['numberOfRooms'] = (int) $m[1];
				}
				if ($use_a && is_numeric($use_a)) {
					$prop['floorSize'] = [
						'@type'    => 'QuantitativeValue',
						'value'    => (float) $use_a,
						'unitCode' => 'MTK', // m²
					];
				}
				if ($built && preg_match('/(\d{4})/', $built, $m)) {
					$prop['yearBuilt'] = (int) $m[1];
				}
			}

			// 価格（万円 → 円に換算）
			if ($price !== '' && is_numeric(str_replace([',', '，'], '', $price))) {
				$man = (int) str_replace([',', '，'], '', $price);
				$prop['offers'] = [
					'@type'         => 'Offer',
					'price'         => $man * 10000,
					'priceCurrency' => 'JPY',
					'availability'  => $is_sold ? 'https://schema.org/SoldOut' : 'https://schema.org/InStock',
					'url'           => get_permalink(),
					'seller'        => ['@id' => MIESMA_ORG_ID],
				];
			}

			$nodes[] = $prop;

			// パンくず
			$cat_terms = get_the_terms($pid, 'land-category');
			$cat_name  = ($cat_terms && !is_wp_error($cat_terms)) ? $cat_terms[0]->name : '物件';
			$archive   = get_post_type_archive_link('property') ?: ($home . 'property/');
			$nodes[] = miesma_breadcrumb_node([
				'ホーム'  => $home,
				$cat_name => $archive,
				$name     => get_permalink(),
			]);
			break;
	}

	return $nodes;
}
