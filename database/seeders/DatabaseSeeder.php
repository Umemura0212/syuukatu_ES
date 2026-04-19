<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\InterviewQuestion;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $companies = [
            [
                'name' => 'ミドリソフト株式会社',
                'description' => '中小企業向けの業務効率化SaaSを開発する架空企業。販売管理、在庫管理、請求管理を一つのプロダクトで提供している。',
                'business_type' => '自社',
                'preference_group' => 'first',
                'url' => 'https://example.com/midori-soft',
                'deadline' => now()->addDays(5)->toDateString(),
                'selection_status' => 'エントリー予定',
                'motivation' => '自社プロダクトを継続的に改善し、ユーザーの業務課題を技術で解決できる点が、自分の志向と合っている。',
                'memo' => 'プロダクト改善サイクルと開発体制を面接で確認する。',
            ],
            [
                'name' => 'アオバクラウド株式会社',
                'description' => 'クラウド移行と業務システム開発を支援する架空企業。要件定義から運用まで一貫して担当する。',
                'business_type' => '受託',
                'preference_group' => 'first',
                'url' => 'https://example.com/aoba-cloud',
                'deadline' => now()->addDays(14)->toDateString(),
                'selection_status' => 'エントリー済み',
                'motivation' => '顧客課題を聞き取り、設計から実装まで関われる環境で成長できると考えている。',
                'memo' => '若手がどの工程から参加するか確認したい。',
            ],
            [
                'name' => 'サクラテックパートナーズ',
                'description' => 'Webアプリケーション開発のSES支援を行う架空企業。チーム参画と教育制度を重視している。',
                'business_type' => 'SES',
                'preference_group' => 'second',
                'url' => 'https://example.com/sakura-tech',
                'deadline' => now()->subDay()->toDateString(),
                'selection_status' => 'Webテスト受験済み',
                'motivation' => '複数の現場で経験を積みながら、基礎技術と実務対応力を高められる点に魅力を感じている。',
                'memo' => '配属後のフォロー体制を確認する。',
            ],
            [
                'name' => 'ヒカリDXソリューションズ',
                'description' => '製造業向けDX支援を行う架空企業。現場データの可視化と業務システム刷新を得意とする。',
                'business_type' => '受託',
                'preference_group' => 'second',
                'url' => 'https://example.com/hikari-dx',
                'deadline' => now()->addDays(30)->toDateString(),
                'selection_status' => '一次面接',
                'motivation' => '現場の非効率をシステムで改善する仕事に関心があり、顧客に近い開発ができる点が合っている。',
                'memo' => '製造業ドメインの学習方法を調べる。',
            ],
            [
                'name' => 'ナギサWebラボ',
                'description' => '地域企業向けWebサービスとECサイトを開発する架空企業。少人数チームで企画から改善まで担当する。',
                'business_type' => '自社',
                'preference_group' => 'third',
                'url' => 'https://example.com/nagisa-web',
                'deadline' => null,
                'selection_status' => '保留',
                'motivation' => '少人数で幅広い工程を経験でき、サービスを育てる開発に関われる点が魅力。',
                'memo' => '募集職種と技術スタックを追加で確認する。',
            ],
        ];

        foreach ($companies as $company) {
            Company::create($company);
        }

        InterviewQuestion::create([
            'question' => '入社後に最初に任されることが多い開発タスクは何ですか？',
            'memo' => '共通で使える質問',
        ]);

        InterviewQuestion::create([
            'question' => '若手エンジニアのコードレビューはどのように行われていますか？',
            'memo' => '育成環境の確認',
        ]);

        InterviewQuestion::create([
            'company_id' => Company::where('name', 'ミドリソフト株式会社')->value('id'),
            'question' => 'ユーザー要望はどのように優先順位付けされていますか？',
            'memo' => '自社プロダクト向け',
        ]);
    }
}
