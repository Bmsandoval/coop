<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\Cognito\CognitoHosted;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebUiTest extends TestCase
{
    use RefreshDatabase;

    public function test_app_home_renders_for_guest(): void
    {
        $response = $this->get('/app');

        $response->assertOk();
        $response->assertSee('Starter Kit');
    }

    public function test_web_login_redirects_to_cognito_when_configured(): void
    {
        config([
            'cognito.user_pool_id' => 'us-east-1_TestPool',
            'cognito.app_client_id' => 'test-client',
            'cognito.domain' => 'auth.example.com',
            'cognito.redirect_uri' => 'http://127.0.0.1:8000/app/auth/redirect',
        ]);

        $expected = app(CognitoHosted::class)->loginUrl();

        $this->get('/app/login')->assertRedirect($expected);
    }

    public function test_web_login_shows_setup_hint_when_not_configured(): void
    {
        config([
            'cognito.user_pool_id' => null,
            'cognito.app_client_id' => null,
            'cognito.domain' => null,
        ]);

        $this->get('/app/login')
            ->assertOk()
            ->assertSee('Cognito is not configured');
    }

    public function test_root_redirects_to_app(): void
    {
        $this->get('/')->assertRedirect('/app');
    }

    public function test_authenticated_user_reaches_dashboard(): void
    {
        $user = User::factory()->create(['ext_id' => 'cognito-sub-1']);

        $this->actingAs($user)
            ->get(route('app.dashboard'))
            ->assertOk();
    }
}
