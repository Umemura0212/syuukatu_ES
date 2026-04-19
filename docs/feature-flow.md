# 機能別処理フロー

## 企業登録・編集フロー

```mermaid
sequenceDiagram
    actor User as ユーザー
    participant View as 企業フォーム
    participant Controller as CompanyController
    participant Model as Company
    participant DB as MySQL

    User->>View: 企業情報を入力
    User->>Controller: 保存リクエスト
    Controller->>Controller: validatedCompanyで検証
    Controller->>Model: createまたはupdate
    Model->>DB: companiesへ保存
    Controller-->>User: 企業詳細へリダイレクト
```

### 入力項目

- 企業名
- 企業概要
- 事業分類
- 志望度
- 企業URL
- 締切日
- 選考ステータス
- 志望動機、マッチング点
- メモ

### エラー時

- バリデーションエラーの場合、フォームへ戻りエラーメッセージを表示する。
- 入力済みの値はLaravelの `old()` を使って再表示する。

## 志望群別一覧表示フロー

```mermaid
flowchart TD
    Start["/companies にアクセス"] --> Query{"groupクエリは有効か"}
    Query -->|有効| UseGroup["指定された志望群を使用"]
    Query -->|無効または未指定| DefaultGroup["firstを使用"]
    UseGroup --> Fetch["companiesをpreference_groupで絞り込み"]
    DefaultGroup --> Fetch
    Fetch --> Sort["deadline昇順、name昇順で並び替え"]
    Sort --> Count["志望群ごとの件数を取得"]
    Count --> View["企業一覧を表示"]
```

### 表示項目

- 企業名
- 企業URL
- 事業分類
- 選考ステータス
- 締切日
- 締切バッジ

## 逆質問管理フロー

```mermaid
sequenceDiagram
    actor User as ユーザー
    participant View as 逆質問画面
    participant Controller as InterviewQuestionController
    participant Model as InterviewQuestion
    participant DB as MySQL

    User->>View: 質問内容、メモ、企業を入力
    User->>Controller: 追加・更新・削除リクエスト
    Controller->>Controller: validatedQuestionで検証
    Controller->>Model: create/update/delete
    Model->>DB: interview_questionsを更新
    Controller-->>User: 元の画面へ戻る
```

### 共通逆質問と企業別逆質問

| 種類 | 判定方法 |
| --- | --- |
| 共通逆質問 | `company_id` が `NULL` |
| 企業別逆質問 | `company_id` に企業IDが入っている |

### エラー時

- 質問内容が空の場合はバリデーションエラーになる。
- 存在しない企業IDが送られた場合はバリデーションエラーになる。

## AI下書き生成フロー

```mermaid
sequenceDiagram
    actor User as ユーザー
    participant Form as 企業フォーム
    participant Controller as CompanyController
    participant Service as CompanyDraftGenerator
    participant Page as URL先ページ
    participant OpenAI as OpenAI Responses API

    User->>Form: 企業URLを入力
    User->>Form: AI下書き生成をクリック
    Form->>Controller: POST /companies/ai-draft
    Controller->>Controller: URLを検証
    Controller->>Service: generate(url)
    Service->>Page: HTML取得
    Service->>Service: script/style除去、本文抽出
    Service->>OpenAI: description, business_type, motivation_draftを要求
    OpenAI-->>Service: JSON文字列を返却
    Service-->>Controller: 下書き配列を返却
    Controller-->>Form: JSONで下書きを返却
    Form->>Form: 企業概要、事業分類、志望動機へ反映
```

### 返却形式

```json
{
  "draft": {
    "description": "企業概要の下書き",
    "business_type": "自社",
    "motivation_draft": "志望動機の下書き"
  }
}
```

### エラー時

- `OPENAI_API_KEY` が未設定の場合は422レスポンスを返す。
- URL先ページを取得できない場合は422レスポンスを返す。
- AIレスポンスがJSONとして解釈できない場合は422レスポンスを返す。
- フォーム画面ではエラーメッセージを表示し、手入力を継続できる。

## 企業削除フロー

```mermaid
flowchart TD
    Detail["企業詳細画面"] --> Confirm["削除確認"]
    Confirm -->|キャンセル| Detail
    Confirm -->|削除| Destroy["CompanyController@destroy"]
    Destroy --> DeleteCompany["companiesから削除"]
    DeleteCompany --> NullQuestions["関連する逆質問のcompany_idがNULLになる"]
    NullQuestions --> Index["企業一覧へ戻る"]
```

企業削除時、`interview_questions.company_id` は `nullOnDelete()` により `NULL` になります。
