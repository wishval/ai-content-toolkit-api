<?php

namespace Tests\Feature;

use App\Models\ApiUsageLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ToolsTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private string $token;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->token = $this->user->createToken('test')->plainTextToken;
    }

    private function fakeOpenAI(array $content, int $totalTokens = 100): void
    {
        Http::fake([
            'api.openai.com/*' => Http::response([
                'choices' => [
                    ['message' => ['content' => json_encode($content)]],
                ],
                'usage' => ['total_tokens' => $totalTokens],
                'model' => 'gpt-4o-mini',
            ]),
        ]);
    }

    public function test_seo_meta_returns_valid_structure(): void
    {
        $this->fakeOpenAI([
            'meta_title' => 'Best Wireless Headphones 2025',
            'meta_description' => 'Premium noise-cancelling wireless headphones with 30h battery life.',
            'og_title' => 'Wireless Bluetooth Headphones',
            'og_description' => 'Experience premium sound quality.',
            'keywords' => ['wireless headphones', 'bluetooth', 'noise cancelling'],
            'h1_suggestion' => 'Premium Wireless Bluetooth Headphones',
        ], 245);

        $response = $this->withToken($this->token)
            ->postJson('/api/tools/seo-meta', [
                'product_name' => 'Wireless Bluetooth Headphones',
                'product_description' => 'Noise-cancelling over-ear headphones with 30h battery.',
            ]);

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'meta_title',
                    'meta_description',
                    'og_title',
                    'og_description',
                    'keywords',
                    'h1_suggestion',
                ],
                'usage' => ['tokens_used', 'model'],
            ]);

        $this->assertEquals(245, $response->json('usage.tokens_used'));
    }

    public function test_social_post_respects_platform_selection(): void
    {
        $this->fakeOpenAI([
            'twitter' => ['text' => 'Check out our new eco bottle!', 'hashtags' => ['#eco'], 'char_count' => 32],
            'linkedin' => ['text' => 'We are excited to announce...', 'hashtags' => ['#sustainability']],
        ], 380);

        $response = $this->withToken($this->token)
            ->postJson('/api/tools/social-post', [
                'topic' => 'Launch of our new eco-friendly water bottle',
                'tone' => 'professional',
                'platforms' => ['twitter', 'linkedin'],
                'language' => 'en',
            ]);

        $response->assertOk();

        $data = $response->json('data');
        $this->assertArrayHasKey('twitter', $data);
        $this->assertArrayHasKey('linkedin', $data);
        $this->assertArrayNotHasKey('instagram', $data);
    }

    public function test_translate_validates_target_language_required(): void
    {
        $response = $this->withToken($this->token)
            ->postJson('/api/tools/translate', [
                'text' => 'Hello world',
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['target_language']);
    }

    public function test_unauthenticated_request_returns_401(): void
    {
        $response = $this->postJson('/api/tools/seo-meta', [
            'product_name' => 'Test',
            'product_description' => 'Test description',
        ]);

        $response->assertUnauthorized();
    }

    public function test_usage_log_is_created_after_request(): void
    {
        $this->fakeOpenAI([
            'translated_text' => 'Bonjour le monde',
            'detected_source_language' => 'en',
        ], 85);

        $this->withToken($this->token)
            ->postJson('/api/tools/translate', [
                'text' => 'Hello world',
                'target_language' => 'fr',
            ]);

        $this->assertDatabaseHas('api_usage_logs', [
            'user_id' => $this->user->id,
            'endpoint' => 'translate',
            'tokens_used' => 85,
            'model_used' => 'gpt-4o-mini',
        ]);
    }

    public function test_rate_limit_is_enforced(): void
    {
        $this->fakeOpenAI([
            'meta_title' => 'Test',
            'meta_description' => 'Test',
            'og_title' => 'Test',
            'og_description' => 'Test',
            'keywords' => ['test'],
            'h1_suggestion' => 'Test',
        ]);

        $payload = [
            'product_name' => 'Test Product',
            'product_description' => 'A test product description.',
        ];

        for ($i = 0; $i < 20; $i++) {
            $this->withToken($this->token)
                ->postJson('/api/tools/seo-meta', $payload);
        }

        $response = $this->withToken($this->token)
            ->postJson('/api/tools/seo-meta', $payload);

        $response->assertStatus(429);
    }
}
