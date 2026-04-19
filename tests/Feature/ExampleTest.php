<?php

namespace Tests\Feature;

use App\Models\Company;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_companies_are_listed_by_preference_group(): void
    {
        Company::create($this->companyData([
            'name' => '第一志望テック',
            'preference_group' => 'first',
        ]));
        Company::create($this->companyData([
            'name' => '第二志望テック',
            'preference_group' => 'second',
        ]));

        $this->get('/companies?group=first')
            ->assertOk()
            ->assertSee('第一志望テック')
            ->assertDontSee('第二志望テック');

        $this->get('/companies?group=second')
            ->assertOk()
            ->assertSee('第二志望テック')
            ->assertDontSee('第一志望テック');
    }

    public function test_company_can_be_created_updated_and_deleted(): void
    {
        $response = $this->post('/companies', $this->companyData([
            'name' => '作成テック',
        ]));

        $company = Company::firstOrFail();
        $response->assertRedirect(route('companies.show', $company));
        $this->assertDatabaseHas('companies', ['name' => '作成テック']);

        $this->put(route('companies.update', $company), $this->companyData([
            'name' => '更新テック',
            'selection_status' => '一次面接',
        ]))->assertRedirect(route('companies.show', $company));

        $this->assertDatabaseHas('companies', [
            'name' => '更新テック',
            'selection_status' => '一次面接',
        ]);

        $this->delete(route('companies.destroy', $company))
            ->assertRedirect(route('companies.index'));

        $this->assertDatabaseMissing('companies', ['name' => '更新テック']);
    }

    public function test_deadline_badges_are_rendered(): void
    {
        Company::create($this->companyData([
            'name' => '期限近いテック',
            'deadline' => now()->addDays(3)->toDateString(),
        ]));
        Company::create($this->companyData([
            'name' => '期限切れテック',
            'deadline' => now()->subDay()->toDateString(),
        ]));

        $this->get('/companies')
            ->assertOk()
            ->assertSee('7日以内')
            ->assertSee('期限切れ');
    }

    public function test_common_and_company_questions_can_be_created(): void
    {
        $company = Company::create($this->companyData());

        $this->post(route('questions.store'), [
            'question' => '共通質問ですか？',
            'memo' => '共通',
        ])->assertRedirect();

        $this->post(route('questions.store'), [
            'company_id' => $company->id,
            'question' => '企業別質問ですか？',
            'memo' => '企業別',
        ])->assertRedirect();

        $this->assertDatabaseHas('interview_questions', [
            'company_id' => null,
            'question' => '共通質問ですか？',
        ]);
        $this->assertDatabaseHas('interview_questions', [
            'company_id' => $company->id,
            'question' => '企業別質問ですか？',
        ]);
    }

    public function test_ai_draft_returns_generated_fields(): void
    {
        config(['services.openai.key' => 'test-key']);

        Http::fake([
            'example.com/*' => Http::response('<html><body>自社SaaSを開発する会社です。</body></html>'),
            'api.openai.com/*' => Http::response([
                'output_text' => json_encode([
                    'description' => '自社SaaS企業の下書きです。',
                    'business_type' => '自社',
                    'motivation_draft' => '自社サービス改善に関われる点が合います。',
                ], JSON_UNESCAPED_UNICODE),
            ]),
        ]);

        $this->postJson(route('companies.ai-draft'), [
            'url' => 'https://example.com/company',
        ])
            ->assertOk()
            ->assertJsonPath('draft.description', '自社SaaS企業の下書きです。')
            ->assertJsonPath('draft.business_type', '自社')
            ->assertJsonPath('draft.motivation_draft', '自社サービス改善に関われる点が合います。');
    }

    public function test_ai_draft_failure_returns_validation_style_error(): void
    {
        config(['services.openai.key' => 'test-key']);

        Http::fake([
            'example.com/*' => Http::response('', 404),
        ]);

        $this->postJson(route('companies.ai-draft'), [
            'url' => 'https://example.com/not-found',
        ])
            ->assertStatus(422)
            ->assertJsonStructure(['message']);
    }

    private function companyData(array $overrides = []): array
    {
        return array_merge([
            'name' => 'サンプル株式会社',
            'description' => 'サンプルの企業概要です。',
            'business_type' => '自社',
            'preference_group' => 'first',
            'url' => 'https://example.com',
            'deadline' => now()->addDays(10)->toDateString(),
            'selection_status' => 'エントリー予定',
            'motivation' => '志望動機の下書きです。',
            'memo' => '確認メモです。',
        ], $overrides);
    }
}
