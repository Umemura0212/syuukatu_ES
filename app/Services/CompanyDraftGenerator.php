<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class CompanyDraftGenerator
{
    public function generate(string $url): array
    {
        $apiKey = config('services.openai.key');

        if (! $apiKey) {
            throw new RuntimeException('OPENAI_API_KEY is not configured.');
        }

        $page = Http::timeout(10)->get($url);

        if (! $page->successful()) {
            throw new RuntimeException('URL先のページを取得できませんでした。');
        }

        $pageText = $this->extractReadableText($page->body());

        if ($pageText === '') {
            throw new RuntimeException('URL先から企業情報に使える本文を抽出できませんでした。');
        }

        $response = Http::withToken($apiKey)
            ->acceptJson()
            ->timeout(30)
            ->post('https://api.openai.com/v1/responses', [
                'model' => config('services.openai.model', 'gpt-5-mini'),
                'input' => [
                    [
                        'role' => 'developer',
                        'content' => 'あなたは就活用の企業研究メモを作るアシスタントです。事実と推測を混ぜず、必ずJSONだけを返してください。',
                    ],
                    [
                        'role' => 'user',
                        'content' => implode("\n", [
                            '以下の企業ページから就活管理アプリに保存する下書きを作ってください。',
                            'business_type は必ず「自社」「受託」「SES」のいずれかにしてください。不明なら最も近いものを選び、descriptionで根拠を短く述べてください。',
                            'motivation_draft は応募者がITエンジニア志望である前提の、自分と企業のマッチング点の下書きにしてください。',
                            '返却形式: {"description":"...","business_type":"自社","motivation_draft":"..."}',
                            "URL: {$url}",
                            "本文:\n".mb_substr($pageText, 0, 12000),
                        ]),
                    ],
                ],
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('OpenAI APIで下書きを生成できませんでした。');
        }

        $json = $this->extractOutputText($response->json());
        $draft = json_decode($json, true);

        if (! is_array($draft)) {
            throw new RuntimeException('AI生成結果をJSONとして読み取れませんでした。');
        }

        return [
            'description' => (string) ($draft['description'] ?? ''),
            'business_type' => in_array($draft['business_type'] ?? '', ['自社', '受託', 'SES'], true)
                ? $draft['business_type']
                : '自社',
            'motivation_draft' => (string) ($draft['motivation_draft'] ?? ''),
        ];
    }

    private function extractReadableText(string $html): string
    {
        $html = preg_replace('/<(script|style|noscript)[^>]*>.*?<\/\1>/is', ' ', $html) ?? $html;
        $text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace('/\s+/u', ' ', $text) ?? '';

        return trim($text);
    }

    private function extractOutputText(array $payload): string
    {
        if (isset($payload['output_text'])) {
            return trim((string) $payload['output_text']);
        }

        $parts = [];

        foreach ($payload['output'] ?? [] as $output) {
            foreach ($output['content'] ?? [] as $content) {
                if (($content['type'] ?? null) === 'output_text' && isset($content['text'])) {
                    $parts[] = $content['text'];
                }
            }
        }

        return trim(implode("\n", $parts));
    }
}
