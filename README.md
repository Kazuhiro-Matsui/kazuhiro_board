# kazuhiro_board

Laravel 12 で作った、ハンドルネーム制のシンプルな掲示板アプリです。会員登録 → ログイン → 投稿一覧／投稿／削除という最低限の CRUD と認証フローを、フレームワークの作法に沿って一通り実装することを目的にした個人学習用プロジェクトです。

> ⚠️ **学習用プロジェクトです**：認証はセッションへの素朴な保存、パスワードは平文保存といったセキュリティ上の課題が残ったままです（後述の「限界・既知の課題」参照）。実運用は想定していません。

---

## 🧭 採用担当者向け要約

| 項目 | 内容 |
|---|---|
| **位置づけ** | Laravel の基本作法（ルーティング / コントローラ / Eloquent / Blade / マイグレーション）の習得を目的とした学習用 Web アプリ |
| **ドメイン** | 簡易掲示板（ユーザー登録・ログイン・投稿一覧・投稿・削除） |
| **アーキテクチャ** | MVC（Route → Controller → Eloquent Model → MySQL/SQLite、ビューは Blade） |
| **技術スタック** | PHP 8.2+, Laravel 12, Blade, Eloquent ORM, MySQL or SQLite, Composer, Vite |
| **学習で身につけたこと** | `Route::resource`、リソースコントローラ、`$request->validate()`、マイグレーションでのスキーマ定義、Blade テンプレート、セッション、リダイレクト＋フラッシュメッセージ |

---

## 🎯 背景・目的

ECsite（Spring Boot）で Java 系のフルスタック開発を体験した後、**PHP / Laravel エコシステムでも同等のことができるようにしておきたい** と思い、もっとも題材として作りやすい「掲示板アプリ」を選びました。

特に意識したのは次の点です。

- `Route::resource` を使ったリソース指向ルーティング
- Eloquent によるシンプルな永続化
- バリデーション（`unique`, `min`, `max`, `email`）の使い方
- ログイン状態をセッションに保持してビューに渡すフロー
- マイグレーションでのスキーマ管理

---

## 🧩 機能一覧

| 機能 | 画面 / エンドポイント | 概要 |
|---|---|---|
| ウェルカム | `GET /` | 未ログイン向けトップページ（`registerorlogin.welcome_user`） |
| 会員登録 | `GET /members/create`<br>`POST /members` | ハンドルネーム・メール・パスワードで登録。バリデーション付き |
| ログイン | `GET /login`<br>`POST /login` | メール＋パスワードで認証し、`session('user')` に保存 |
| 投稿一覧 | `GET /boards` | 投稿を `created_at desc` で一覧表示。未ログイン時はログイン画面へリダイレクト |
| 投稿作成 | `POST /boards` | ハンドルネーム・タイトル・コメントを保存 |
| 投稿削除 | `DELETE /boards/{id}` | 指定 ID の投稿を削除 |

`Route::resource` で `boards` と `members` を一括登録しているため、未実装の `show` / `edit` / `update` も将来拡張しやすい構造になっています。

---

## 🗂️ ディレクトリ構成（抜粋）

```text
kazuhiro_board/
├─ app/
│  ├─ Http/Controllers/
│  │  ├─ BoardsController.php    # 投稿の一覧・作成・削除
│  │  └─ MembersController.php   # 会員登録・ログイン
│  └─ Models/
│     ├─ Board.php
│     ├─ Member.php
│     └─ User.php                # Laravel デフォルト（未使用）
├─ database/
│  └─ migrations/
│     ├─ 0001_01_01_000000_create_users_table.php   # デフォルト
│     ├─ 2025_08_16_181656_create_boards_table.php
│     └─ 2025_08_20_141507_create_members_table.php
├─ resources/views/
│  ├─ boards/                    # 投稿一覧 Blade
│  ├─ registerorlogin/           # welcome_user / register / login
│  └─ layouts/
├─ routes/web.php
├─ composer.json                 # PHP ^8.2, laravel/framework ^12.0
└─ package.json                  # Vite ベースのフロント
```

---

## 🗃️ データベース設計

### `boards`（投稿）

| カラム | 型 | 備考 |
|---|---|---|
| `id` | bigIncrements | PK |
| `handle_name` | string | 投稿者ハンドルネーム |
| `title` | string | タイトル |
| `comments` | text | 本文 |
| `created_at` / `updated_at` | timestamps | |

### `members`（会員）

| カラム | 型 | 備考 |
|---|---|---|
| `id` | bigIncrements | PK |
| `handle_name` | string | （※ controller 側で `unique:members` バリデーション） |
| `email` | string, unique | |
| `password` | string | ⚠️ 現状は **平文保存** |
| `created_at` / `updated_at` | timestamps | |

そのほか Laravel 標準の `users` / `cache` / `jobs` テーブルもマイグレーションに含まれます（今回のアプリ機能では未使用）。

---

## 🛠️ 技術選定の理由

- **Laravel 12 / PHP 8.2**：PHP の中で最もエコシステムが成熟しており、CRUD アプリを最短で形にできるため。
- **Eloquent**：SQL を意識しすぎず ORM の作法を学ぶため。
- **Blade**：SPA を持ち込まず、サーバーサイドレンダリング＋テンプレート継承の基本を押さえるため。
- **マイグレーション**：DDL を Git 管理できる体験を得るため。

---

## 🚀 実行方法

### 1. 前提

- PHP 8.2 以上
- Composer
- Node.js（Vite 用）
- MySQL 8.x または SQLite（手っ取り早く動かすなら SQLite 推奨）

### 2. クローン

```bash
git clone https://github.com/Kazuhiro-Matsui/kazuhiro_board.git
cd kazuhiro_board
```

### 3. 依存パッケージのインストール

```bash
composer install
npm install
```

### 4. 環境設定

```bash
cp .env.example .env
php artisan key:generate
```

`.env` の DB 設定例（SQLite を使う場合）：

```env
DB_CONNECTION=sqlite
# DB_DATABASE は絶対パスでも可。空でも database/database.sqlite が使われます
```

```bash
touch database/database.sqlite
```

MySQL を使う場合：

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kazuhiro_board
DB_USERNAME=root
DB_PASSWORD=（自分の MySQL パスワード）
```

### 5. マイグレーション実行

```bash
php artisan migrate
```

### 6. 開発サーバー起動

```bash
# 一発で server / queue / logs / vite をまとめて立ち上げ（composer.json の "dev" スクリプト）
composer run dev
```

もしくは個別に：

```bash
php artisan serve
npm run dev
```

ブラウザで `http://127.0.0.1:8000/` を開くとウェルカム画面が表示されます。`/members/create` から会員登録 → `/login` でログイン → `/boards` で投稿一覧、という流れです。

---

## 📚 学んだこと

- `Route::resource` でリソースコントローラを一括ルーティングする作法
- コントローラのアクション（index/create/store/show/edit/update/destroy）と HTTP メソッドの対応
- `$request->validate([...])` によるシンプルなバリデーション
- マイグレーションでのスキーマ管理（`bigIncrements`, `string`, `text`, `timestamps`）
- Blade テンプレートでのデータ受け渡しとレイアウト継承
- セッション (`session(['user' => $user])`) とリダイレクト＋フラッシュメッセージ (`->with('error', ...)`) の基本

---

## ⚠️ 限界・既知の課題（リファクタ候補）



- **パスワードが平文保存**：本来は `Hash::make()` で保存し、`Hash::check()` で照合すべき。
- **独自セッション認証**：Laravel 標準の `Auth::attempt()` / `auth()->user()` / Breeze / Fortify を使う方が安全かつ慣習的。
- **CSRF / XSS**：Blade の `{{ }}` でエスケープされる前提だが、フォーム側の `@csrf` や Authorization が十分か未点検。
- **モデルが空**：`Board` / `Member` に `$fillable`、リレーション、キャストが定義されていない。`mass assignment` 対策のため `$fillable` 必須。
- **未実装アクション**：投稿の `show` / `edit` / `update` が未実装。
- **テスト未整備**：`tests/` の自動テストを書いていない。
- **ハンドルネームの一意制約**：controller では `unique:members` を要求しているが、マイグレーションには `unique` 制約なし → DB レベルでも整合させるべき。
- **README が Laravel デフォルトのまま**：本ファイルで置き換え予定。

---

## 🔭 次のステップ

- Laravel 標準の `Auth` 機構（Breeze など）に移行
- パスワードハッシュ化と「ログアウト」「パスワード再発行」追加
- 投稿の編集・削除を「投稿者本人のみ」可能にする認可（Policy）
- ページネーション（`Board::orderBy(...)->paginate(20)`）
- PHPUnit / Pest によるフィーチャテスト
- Docker（Laravel Sail）でのワンコマンド起動
- 投稿に対するコメント機能（多対多 or 1 対多のリレーション学習）

---

## 👤 Author

**Kazuhiro Matsui** — GitHub: [@Kazuhiro-Matsui](https://github.com/Kazuhiro-Matsui)


