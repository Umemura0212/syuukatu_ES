# ルート設計

## ルート一覧

| Method | URL | Route名 | Controller | 種別 | 内容 |
| --- | --- | --- | --- | --- | --- |
| GET | `/` | - | redirect | 画面遷移 | `/companies` へリダイレクト |
| GET | `/companies` | `companies.index` | `CompanyController@index` | 画面表示 | 企業一覧を表示 |
| GET | `/companies/create` | `companies.create` | `CompanyController@create` | 画面表示 | 企業追加画面を表示 |
| POST | `/companies` | `companies.store` | `CompanyController@store` | 更新処理 | 企業を登録 |
| GET | `/companies/{company}` | `companies.show` | `CompanyController@show` | 画面表示 | 企業詳細を表示 |
| GET | `/companies/{company}/edit` | `companies.edit` | `CompanyController@edit` | 画面表示 | 企業編集画面を表示 |
| PUT/PATCH | `/companies/{company}` | `companies.update` | `CompanyController@update` | 更新処理 | 企業情報を更新 |
| DELETE | `/companies/{company}` | `companies.destroy` | `CompanyController@destroy` | 更新処理 | 企業を削除 |
| POST | `/companies/ai-draft` | `companies.ai-draft` | `CompanyController@aiDraft` | API | AI下書きを生成 |
| GET | `/questions` | `questions.index` | `InterviewQuestionController@index` | 画面表示 | 逆質問リストを表示 |
| POST | `/questions` | `questions.store` | `InterviewQuestionController@store` | 更新処理 | 逆質問を登録 |
| PUT/PATCH | `/questions/{question}` | `questions.update` | `InterviewQuestionController@update` | 更新処理 | 逆質問を更新 |
| DELETE | `/questions/{question}` | `questions.destroy` | `InterviewQuestionController@destroy` | 更新処理 | 逆質問を削除 |

## ルート定義

`routes/web.php` では以下の3つを定義しています。

```php
Route::redirect('/', '/companies');

Route::post('/companies/ai-draft', [CompanyController::class, 'aiDraft'])->name('companies.ai-draft');
Route::resource('companies', CompanyController::class);
Route::resource('questions', InterviewQuestionController::class)->only(['index', 'store', 'update', 'destroy']);
```

## 設計上のポイント

- 企業管理はLaravelのResource Controllerを使い、一般的なCRUDルートに寄せている。
- AI下書き生成は画面遷移ではなくJSONを返すAPIとして分離している。
- 逆質問は詳細画面を持たず、一覧画面上で追加、更新、削除を行う。
- 認証機能は持たないため、すべてのルートはログインなしでアクセスできる。

## バリデーション概要

| 処理 | 主なバリデーション |
| --- | --- |
| 企業登録・更新 | 企業名必須、URL形式、事業分類・志望群・選考ステータスは定義済み値のみ |
| AI下書き生成 | URL必須、URL形式、最大2048文字 |
| 逆質問登録・更新 | 質問内容必須、企業IDは存在する企業のみ、使用済みフラグはboolean |
