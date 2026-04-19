# データベース設計

## ER図

```mermaid
erDiagram
    companies ||--o{ interview_questions : "has many"

    companies {
        bigint id PK
        string name
        text description
        string business_type
        string preference_group
        string url
        date deadline
        string selection_status
        text motivation
        text memo
        timestamp created_at
        timestamp updated_at
    }

    interview_questions {
        bigint id PK
        bigint company_id FK "nullable"
        text question
        text memo
        boolean is_used
        timestamp created_at
        timestamp updated_at
    }
```

## companies

企業情報、志望度、選考状況、締切、志望動機、メモを管理するテーブルです。

| カラム | 型 | Null | 内容 |
| --- | --- | --- | --- |
| `id` | bigint | No | 主キー |
| `name` | string | No | 企業名 |
| `description` | text | Yes | 企業概要 |
| `business_type` | string | No | 事業分類。自社、受託、SESのいずれか |
| `preference_group` | string | No | 志望群。`first`、`second`、`third` のいずれか |
| `url` | string | Yes | 企業URL |
| `deadline` | date | Yes | エントリー締切日 |
| `selection_status` | string | No | 選考ステータス |
| `motivation` | text | Yes | 志望動機、自分と企業のマッチング点 |
| `memo` | text | Yes | 自由記述メモ |
| `created_at` | timestamp | Yes | 作成日時 |
| `updated_at` | timestamp | Yes | 更新日時 |

### Model上の定義

`App\Models\Company` では以下を定数として管理します。

- `BUSINESS_TYPES`
- `PREFERENCE_GROUPS`
- `SELECTION_STATUSES`

また、`deadline` は `date` にキャストされます。

### 締切状態

`Company::getDeadlineStatusAttribute()` で、締切状態を以下の4種類に分類します。

| 値 | 条件 | 画面表示 |
| --- | --- | --- |
| `none` | 締切日が未設定 | 未設定 |
| `normal` | 締切まで8日以上 | 通常表示 |
| `soon` | 今日を含め7日以内 | 7日以内 |
| `expired` | 昨日以前 | 期限切れ |

## interview_questions

逆質問を管理するテーブルです。共通逆質問と企業別逆質問を同じテーブルで扱います。

| カラム | 型 | Null | 内容 |
| --- | --- | --- | --- |
| `id` | bigint | No | 主キー |
| `company_id` | bigint | Yes | 企業ID。NULLなら共通逆質問 |
| `question` | text | No | 質問内容 |
| `memo` | text | Yes | 補足メモ |
| `is_used` | boolean | No | 使用済みフラグ |
| `created_at` | timestamp | Yes | 作成日時 |
| `updated_at` | timestamp | Yes | 更新日時 |

## リレーション

| Model | 関連 | 内容 |
| --- | --- | --- |
| `Company` | `hasMany(InterviewQuestion::class)` | 企業は複数の企業別逆質問を持つ |
| `InterviewQuestion` | `belongsTo(Company::class)` | 逆質問は企業に紐づく場合がある |

## 削除時挙動

`interview_questions.company_id` は `nullOnDelete()` です。

そのため、企業を削除した場合でも逆質問レコード自体は削除されず、`company_id` が `NULL` になります。結果として、企業別逆質問は共通逆質問に近い状態として残ります。
