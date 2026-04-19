# 画面遷移設計

## 画面一覧

| 画面 | URL | Blade | 主な役割 |
| --- | --- | --- | --- |
| 企業一覧 | `/companies` | `resources/views/companies/index.blade.php` | 志望群タブごとに企業を一覧表示する |
| 企業追加 | `/companies/create` | `resources/views/companies/create.blade.php` | 企業情報を新規登録する |
| 企業詳細 | `/companies/{company}` | `resources/views/companies/show.blade.php` | 企業情報、企業別逆質問、共通逆質問を表示する |
| 企業編集 | `/companies/{company}/edit` | `resources/views/companies/edit.blade.php` | 登録済み企業情報を編集する |
| 逆質問リスト | `/questions` | `resources/views/questions/index.blade.php` | 共通逆質問と企業別逆質問を一覧管理する |

## 画面遷移図

```mermaid
flowchart TD
    Root["/"] --> Companies["企業一覧<br>/companies"]

    Companies -->|企業を追加| CompanyCreate["企業追加<br>/companies/create"]
    CompanyCreate -->|保存| CompanyShow["企業詳細<br>/companies/{company}"]
    CompanyCreate -->|戻る| Companies

    Companies -->|詳細| CompanyShow
    CompanyShow -->|編集| CompanyEdit["企業編集<br>/companies/{company}/edit"]
    CompanyEdit -->|保存| CompanyShow
    CompanyEdit -->|戻る| Companies

    CompanyShow -->|削除| Companies
    CompanyShow -->|逆質問一覧| Questions["逆質問リスト<br>/questions"]
    Companies -->|ナビゲーション| Questions
    Questions -->|企業を選んで追加| Questions
    Questions -->|企業一覧へ戻る| Companies
```

## 各画面の役割

### 企業一覧

- 第一希望群、第二希望群、第三希望群をタブとして表示する。
- `group` クエリパラメータで表示対象の志望群を切り替える。
- 表示項目は企業名、企業URL、事業分類、選考ステータス、締切日。
- 締切が過去の場合は「期限切れ」、7日以内の場合は「7日以内」を表示する。

### 企業追加

- 企業URL、企業名、締切日、事業分類、志望度、選考ステータス、企業概要、志望動機、メモを入力する。
- `AI下書き生成` ボタンで `/companies/ai-draft` に非同期リクエストを送る。
- AI生成結果は企業概要、事業分類、志望動機のフォーム値として反映する。

### 企業詳細

- 企業の登録情報をセクションごとに表示する。
- 企業別逆質問の追加、更新、削除ができる。
- 共通逆質問をサイドバーに表示する。
- 企業編集画面と逆質問一覧画面へ遷移できる。

### 企業編集

- 企業追加画面と同じフォーム部品を使う。
- 保存後は企業詳細画面へ戻る。
- AI下書き生成も企業追加画面と同じ方法で利用できる。

### 逆質問リスト

- 共通逆質問と企業別逆質問を分けて表示する。
- 追加時に企業を選択しない場合は共通逆質問として保存する。
- 追加時に企業を選択した場合は企業別逆質問として保存する。
