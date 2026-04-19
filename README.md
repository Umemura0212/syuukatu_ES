# 就活企業管理ポートフォリオ

就職活動で検討している企業を管理するための、個人利用向けWebアプリです。Laravel、MySQL、Dockerを使って作成しており、ポートフォリオとしてGitHubに公開できるよう、サンプルデータには架空企業のみを使用しています。

## プロジェクト概要

このアプリでは、企業を第一希望群、第二希望群、第三希望群に分けて管理できます。企業ごとに概要、事業分類、企業URL、締切日、選考ステータス、志望動機、メモを保存できます。

また、面接対策用に共通の逆質問リストと企業別の逆質問を管理できます。企業URLを入力すると、OpenAI APIを使って企業概要、事業分類、志望動機の下書きを生成する機能も用意しています。

## 主な機能

- 志望群別タブによる企業一覧表示
- 企業情報の追加、詳細表示、編集、削除
- 締切日の「7日以内」「期限切れ」表示
- 選考ステータス管理
- 共通逆質問、企業別逆質問の管理
- 企業URLからのAI下書き生成
- 架空企業データのSeeder投入

## 技術構成

| 区分 | 技術 |
| --- | --- |
| バックエンド | Laravel 13 |
| フロントエンド | Blade, Tailwind CSS |
| データベース | MySQL 8.4 |
| 開発環境 | Docker, Laravel Sail |
| AI連携 | OpenAI Responses API |
| テスト | PHPUnit |

## 設計資料

画面遷移図、ER図、ルート設計、主要ファイル定義、機能別処理フローは [docs/README.md](docs/README.md) にまとめています。

## PC起動から利用までの流れ

### 1. Docker Desktopを起動する

PCを起動したら、まずDocker Desktopを起動します。Docker Desktopの起動が完了してから、次の手順に進みます。

### 2. PowerShellでプロジェクトフォルダへ移動する

```powershell
cd C:\work\2026_0419_syuukatu
```

### 3. アプリのコンテナを起動する

```powershell
docker compose up -d
```

### 4. ブラウザでアプリを開く

以下のURLを開きます。

```text
http://localhost/companies
```

企業一覧画面が表示されれば起動完了です。

## 初回セットアップ

別PCで初めて動かす場合や、リポジトリをcloneした直後は以下を実行します。

```powershell
cd C:\work\2026_0419_syuukatu
copy .env.example .env
docker compose up -d --build
docker compose exec -T laravel.test php artisan key:generate
docker compose exec -T laravel.test php artisan migrate --seed
docker compose exec -T laravel.test npm install
docker compose exec -T laravel.test npm run build
```

その後、ブラウザで以下を開きます。

```text
http://localhost/companies
```

## 普段の終了方法

作業を終えるときは、以下のコマンドでコンテナを停止します。

```powershell
docker compose down
```

この方法ではMySQLのデータはDocker volumeに残ります。次回起動時も登録済みデータをそのまま使えます。

## データを初期化したい場合

企業データも含めて初期化したい場合は、Docker volumeを削除してから再作成します。

注意: 登録済みの企業情報、メモ、逆質問は削除されます。

```powershell
docker compose down -v
docker compose up -d
docker compose exec -T laravel.test php artisan migrate --seed
```

## AI下書き生成を使う場合

企業URLからAI下書きを生成したい場合は、`.env` にOpenAI APIキーを設定します。

```env
OPENAI_API_KEY=your_api_key
OPENAI_MODEL=gpt-5-mini
```

設定後、以下を実行して設定キャッシュをクリアします。

```powershell
docker compose exec -T laravel.test php artisan config:clear
```

企業追加・編集画面で企業URLを入力し、「AI下書き生成」を押すと、企業概要、事業分類、志望動機の下書きがフォームに反映されます。生成結果は保存前に確認、編集する前提です。

## よくあるエラーと対応

### `tempnam()` や `storage` 関連のエラーが出る場合

LaravelがBladeテンプレートやキャッシュを書き込めない状態です。以下を実行します。

```powershell
docker compose exec -T laravel.test chown -R sail:sail storage bootstrap/cache
docker compose exec -T laravel.test php artisan view:clear
docker compose exec -T laravel.test php artisan cache:clear
```

### `http://localhost/companies` が開けない場合

Docker Desktopが起動しているか確認したうえで、コンテナの状態を確認します。

```powershell
docker compose ps
```

起動していない場合は、再度起動します。

```powershell
docker compose up -d
```

### ポート80が使用中の場合

ほかのアプリが `http://localhost` を使用している可能性があります。その場合は `.env` に `APP_PORT` を追加します。

```env
APP_PORT=8080
```

その後、再起動します。

```powershell
docker compose down
docker compose up -d
```

ブラウザでは以下を開きます。

```text
http://localhost:8080/companies
```

## テスト実行

```powershell
docker compose exec -T laravel.test php artisan test
```

## GitHub公開時の注意

- `.env` は公開しない
- OpenAI APIキーは公開しない
- 実際の企業メモ、選考状況、志望動機はコミットしない
- 公開用の動作確認には `DatabaseSeeder` の架空企業データを使う
- `vendor/`、`node_modules/`、`storage/logs/`、`public/build/` はGit管理しない
