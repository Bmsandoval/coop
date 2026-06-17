<?php

namespace Tests\Feature;

use Tests\TestCase;

class FoundationTest extends TestCase
{
    public function test_health_endpoint_returns_ok(): void
    {
        $this->getJson('/health')
            ->assertOk()
            ->assertJson(['status' => 'ok']);
    }

    public function test_app_home_shows_starter_kit_branding(): void
    {
        $this->get('/app')
            ->assertOk()
            ->assertSee('Starter Kit');
    }
}
