# wp-apoa プロジェクト指針

このファイルは Claude Code がセッション開始時に必ず読み込む規約です。

**汎用コーディングルール（FLOCSS / rem() / レスポンシブ / セマンティック / webpヘルパー等）は以下を参照:**

@~/.claude/CODEING_RULES.md

このファイルには wp-apoa 固有のルール（ビルド構成・色・フォント・案件ワークフロー等）のみ記述します。

## アーキテクチャ・ビルド構成

- **このディレクトリ (`wp-apoa`) は gulp ソース**です。直接編集するのはここだけ。
- **有効テーマは `../wp-miesma`**（gulp ビルド出力）。ブラウザが読むのはこちら。
- `wp-miesma` を直接編集しても次のビルドで全て消えます。**絶対に直接編集しないこと。**
- ソース→出力の対応:
  - `src/php/**/*` → `../wp-miesma/`
  - `src/scss/**/*.scss` → `../wp-miesma/css/`
  - `src/js/**/*.js` → `../wp-miesma/js/`
  - `src/img/**/*` → `../wp-miesma/img/`（圧縮 + webp 自動生成）
  - `src/copy/**/*` → `../wp-miesma/`（プラグインCSS、動画など）

### ファイルを新規追加するときの判断

「favicon を追加」「画像を追加」「テンプレートを追加」など、配置先に迷ったら:
- **必ず `src/` 配下に置く**（PHPなら `src/php/`、画像なら `src/img/`、コピーするだけのアセットなら `src/copy/`）
- `wp-miesma` 側に直接置かない。
- 配置後は `npx gulp build` で反映確認。

## デプロイ規約

- **dist-only push**: git に push するのは `wp-miesma`（ビルド出力）のみ。
- `wp-apoa`（ソース）は基本 push しない。明示的な指示があるときだけ。
- 納品時は `npx gulp build --production`（sourcemap なし）。
- `gulp distclean` は `../wp-miesma` を全削除します。ユーザー指示なしに実行しないこと。

## Figma 実装ワークフロー

設計値の取り違いが過去最大の摩擦源。以下を厳守:

1. **実装前に Figma MCP で値を取得**: `mcp__figma__get_design_context` / `get_variable_defs` / `get_screenshot` を使い、推測しない。
2. **寸法は Figma の指定どおりに**: Figma が固定値（例: 380×400）を指定しているなら、勝手にレスポンシブ化しない。
3. **アイコンは高品質アセットを**: Figma 書き出しの低品質 PNG を CSS mask に使わない。SVG または十分な解像度の画像を選ぶ。
4. **実装後の自己検証**: Playwright MCP で実装ページのスクリーンショットを取り、Figma のスクリーンショットと並べて自分で差分確認。「デザインと異なる」とユーザーに指摘される前に検出する。
   - 検証ビューポート: PC = 1440px、SP = 375px
5. **既存コンポーネントを再利用**: 新規セクションを作る前に `grep` で同名 class（例: `p-flowAvail__btn`）が既に存在しないか確認。重複作成は禁止。

## CSS デバッグの優先順位

CSS の見た目バグを調査するときは、この順で原因を探ること:

1. **親要素の寸法・overflow** が子を切っていないか
2. **`background-size` / `object-fit`** が SVG や画像をクロップしていないか
3. **CSS 詳細度の衝突**（post body の global style など）
4. **アニメーション・タイミング**

過去にステップ2の SVG クロップ問題をいきなり「タイミング問題」と誤診断した実績あり。順序を飛ばさない。

## CSS の標準ルール

- **`<img>` タグに直接 `height` を書かない**。親要素に高さを指定し、`img` は `width: 100%; height: 100%; object-fit: cover` などで親を満たす。
- それ以外の SCSS 規約（FLOCSS、`rem()`、padding 方向、入れ子禁止など）は `~/.claude/CODEING_RULES.md` を参照。

## 案件固有の変数

### 色指定（`src/scss/foundation/_variables.scss` と一致）
```scss
$black: #01050A;
$text: #01050A;
$white: #fff;
$theme: #173156;
$gray1: #D9D9D9;
$gray2: #F1F1F1;
```

### フォント設定（必ず変数を使う）
```scss
$base-font-family: "Noto Sans JP", sans-serif;
$second-font-family: 'Hurricane', serif;
$third-font-family: "Shippori Mincho", serif;
```

## 画像出力ルール（webp 配信）

**png / jpg / jpeg を新規に出力する `<img>` タグは、必ず `the_webp_image()` ヘルパーで書く。**

```php
<!-- ✗ NG: 直接 <img> -->
<img src="<?php echo get_template_directory_uri(); ?>/img/foo.png" alt="...">

<!-- ✓ OK: ヘルパー経由 -->
<?php the_webp_image('foo.png', 'alt text', ['width' => 380, 'height' => 400, 'class' => 'p-foo__img', 'loading' => 'lazy']); ?>
```

- ヘルパーは `functions.php` 内に定義済み（`the_webp_image` / `get_webp_image`）
- 同名 webp が存在すれば `<img src="..webp">` を出力、無ければ元拡張子の `<img>` を出力
- `<picture>` ラップはしない（webp非対応ブラウザは~3%で許容）
- svg / gif / 外部URL の画像はヘルパー対象外、通常の `<img>` でOK
- 既存テンプレートの `<img>` 一括置換はしない（不具合リスク）。新規追加分のみヘルパーを使う
- PC/SP で別画像を出し分けたい場合は別ヘルパー（未実装）が必要

詳細は `~/.claude/CODEING_RULES.md` の「画像出力ルール」セクション参照。

## ACF など外部データに関わるとき

- ACF フィールドの型変更や構造変更は、勝手にやらず **必ずユーザーに確認**してから。
- 既存フィールドのキー名を変えると本番データが消えうるので慎重に。

## コミット作法

- ユーザーが明示的に指示するまで `git commit` も `git push` もしない。
- push する場合も上記 dist-only 規約を守る。
