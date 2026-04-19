# ファイル定義

## 独自実装ファイル

### Controller

| ファイル | 役割 |
| --- | --- |
| `app/Http/Controllers/CompanyController.php` | 企業一覧、追加、詳細、編集、削除、AI下書き生成を担当する |
| `app/Http/Controllers/InterviewQuestionController.php` | 共通逆質問と企業別逆質問の一覧、登録、更新、削除を担当する |

### Model

| ファイル | 役割 |
| --- | --- |
| `app/Models/Company.php` | 企業情報のModel。選択肢定数、締切状態アクセサ、逆質問とのリレーションを持つ |
| `app/Models/InterviewQuestion.php` | 逆質問のModel。使用済みフラグのキャスト、企業とのリレーションを持つ |

### Service

| ファイル | 役割 |
| --- | --- |
| `app/Services/CompanyDraftGenerator.php` | URL先ページの取得、本文抽出、OpenAI API呼び出し、AI下書きJSONの整形を担当する |

### View

| ファイル | 役割 |
| --- | --- |
| `resources/views/layouts/app.blade.php` | 共通レイアウト。ナビゲーション、エラー表示、ステータスメッセージを持つ |
| `resources/views/companies/index.blade.php` | 志望群別の企業一覧テーブルを表示する |
| `resources/views/companies/create.blade.php` | 企業追加画面を表示する |
| `resources/views/companies/edit.blade.php` | 企業編集画面を表示する |
| `resources/views/companies/show.blade.php` | 企業詳細、企業別逆質問、共通逆質問を表示する |
| `resources/views/companies/_form.blade.php` | 企業追加・編集で共通利用するフォーム。AI下書き生成のJavaScriptも含む |
| `resources/views/questions/index.blade.php` | 共通逆質問と企業別逆質問の一覧管理画面を表示する |
| `resources/views/questions/_row.blade.php` | 逆質問1件分の編集フォーム部品 |

### Database

| ファイル | 役割 |
| --- | --- |
| `database/migrations/2026_04_19_000000_create_companies_table.php` | `companies` テーブルを作成する |
| `database/migrations/2026_04_19_000001_create_interview_questions_table.php` | `interview_questions` テーブルを作成する |
| `database/seeders/DatabaseSeeder.php` | GitHub公開用の架空企業データと逆質問データを投入する |

### Test

| ファイル | 役割 |
| --- | --- |
| `tests/Feature/ExampleTest.php` | 企業一覧、企業CRUD、締切バッジ、逆質問、AI下書き生成をFeatureテストする |

## Laravel標準ファイル

| ファイル | 扱い |
| --- | --- |
| `app/Models/User.php` | 認証機能を使っていないため、アプリ独自設計の中心ではない |
| `database/migrations/0001_01_01_000000_create_users_table.php` | Laravel標準のユーザーテーブル定義 |
| `database/migrations/0001_01_01_000001_create_cache_table.php` | Laravel標準のキャッシュテーブル定義 |
| `database/migrations/0001_01_01_000002_create_jobs_table.php` | Laravel標準のジョブテーブル定義 |
| `resources/views/welcome.blade.php` | Laravel初期画面。現在の主要画面遷移では使用しない |

## 設定ファイル

| ファイル | 役割 |
| --- | --- |
| `routes/web.php` | Webルートを定義する |
| `config/services.php` | OpenAI APIキーとモデル名の設定を定義する |
| `.env.example` | Docker、MySQL、OpenAI API設定の雛形 |
| `compose.yaml` | SailのアプリコンテナとMySQLコンテナを定義する |
| `package.json` | Vite、Tailwind CSSのフロントエンドビルド設定 |

## 主要責務の分離

```mermaid
flowchart LR
    Route["routes/web.php"] --> Controller["Controller"]
    Controller --> Model["Model"]
    Controller --> Service["Service"]
    Controller --> View["Blade View"]
    Model --> DB["MySQL"]
    Service --> External["OpenAI API / URL先ページ"]
```
