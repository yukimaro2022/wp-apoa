# 静的コーディングテンプレート(PCファースト)

## バージョン
- Node.jsのバージョンはv14.18.1以降

## コマンド
- ターミナルにnpm iを入力
- node_modulesとpackage-lock.jsonが生成されます
- gulpfile.jsの39行目にテーマ名を入れる
- gulpfile.jsの159行目にlocalのsite hostを入れる
- 続いてnpx gulpを入力でgulpが動きます
- 同じ階層にgulpfile.jsの39行目に入力したテーマ名の新しいフォルダが出力されます
- WordPressの管理画面から新しいフォルダのテーマをセットします

## 仕様
- srcフォルダ内でコーディングをします(php,scss,js,img)
- コーディングしたものが別のテーマに出力されます
- プラグインのcssはcopy>cssの中に格納してください
- 動画ファイルはcopy>img>movieフォルダに格納してください
- 画像は自動で圧縮されます
- webpも自動で生成されます
- 納品時にはソースマップは不要なのでnpx gulp build --productionで削除できます
- distフォルダ内のファイルをサーバーにアップします

## Claude Code 連携

このプロジェクトには Claude Code 用の規約・スキル・フックが設定されています。

### プロジェクト規約
- `CLAUDE.md` — Claude Code が毎セッション読み込む規約（gulpビルド関係・dist-only push・Figma実装ワークフロー・CSSデバッグ優先順位など）
- `CODEING_RULES.md` — FLOCSS、rem()、padding方向、セマンティックHTMLなどのコーディング規約

### 自動ビルドフック
`.claude/settings.local.json` に PostToolUse フックが設定済み。Claude Code が以下を行うと自動で gulp が走り `wp-miesma` に反映されます:

| 操作 | 自動実行されるgulpタスク |
| --- | --- |
| `src/scss/**/*.scss` を編集 | `npx gulp sass` |
| `src/php/**/*.php` を編集 | `npx gulp php` |
| `src/js/**/*.js` を編集 | `npx gulp js` |
| `src/img/` に画像を追加（curl/cp/mv/redirect 経由） | `npx gulp image`（imagemin + webp 自動生成） |

エラー時はフックが gulp 出力の最後20行を表示します。

### 利用可能なスキル（`~/.claude/skills/` に配置）

| スキル | 起動キーワード例 | 用途 |
| --- | --- | --- |
| `figma-implement` | 「Figmaから実装」「セクションを作って」「新しいページを作って」 | Figmaフレームから0から実装をスキャフォールド（PHP+SCSS+JS） |
| `figma-visual-match` | 「視覚比較」「実装とFigmaを比較」「見た目を合わせて」 | 実装ページとFigmaのスクリーンショットを並列比較→差分検出→修正ループ |
| `品質チェック` | 「品質チェック」「デザインチェック」「Figmaと比較」 | font-size、色、余白、href、altなどコード属性を1つずつ照合 |
| `ブラウザ確認` | 「ブラウザで確認」「3点チェック」「PC/SP確認」 | Playwrightで PC全画面・PCスクロール過程・SP全画面 を撮影 |

### 推奨ワークフロー（Figma → 実装 → 納品）
1. Figma で対象フレームを選択
2. `/figma-implement` を起動
   1. Figmaから値（寸法・色・タイポ・余白）を取得
   2. 実装タイプを確認（ページセクション / フルページ / テンプレートパーツ / Gutenbergブロック）
   3. **既存実装をスキャン**（再利用可能な変数・mixin・class・類似テンプレートの調査）
   4. **構築方針をユーザーに提示**（再利用するもの・新規作成するもの・ブレークポイント方針）
   5. 承認後にスキャフォールド開始（規約遵守を自動チェック）
3. 編集と同時に PostToolUse フックが gulp ビルドを実行
4. `/figma-visual-match` で視覚差分検出 → 修正ループ
5. `/品質チェック` で属性レベルの最終チェック
6. `npx gulp build --production` で本番ビルド → `wp-miesma` を納品

