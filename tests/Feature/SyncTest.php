<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\User;
use App\Services\Cognito\CognitoHosted;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery\MockInterface;
use Tests\TestCase;

class SyncTest extends TestCase
{
    use RefreshDatabase;

    public function test_sync_requires_authentication(): void
    {
        $this->getJson('/api/v1/sync?since=0')->assertStatus(401);
    }

    public function test_sync_accepts_a_cognito_bearer_token(): void
    {
        $user = User::factory()->create(['ext_id' => 'cognito-sub-99']);
        Item::create(['user_id' => $user->id, 'text' => 'mine']);

        $this->mock(CognitoHosted::class, function (MockInterface $m): void {
            $m->shouldReceive('validateIdToken')->andReturn(['sub' => 'cognito-sub-99', 'token_use' => 'access']);
            $m->shouldReceive('extIdFromClaims')->andReturn('cognito-sub-99');
        });

        $res = $this->withHeader('Authorization', 'Bearer fake-access-token')
            ->getJson('/api/v1/sync?since=0');

        $res->assertOk();
        $this->assertCount(1, $res->json('changes.items'));
    }

    public function test_sync_rejects_an_invalid_bearer_token(): void
    {
        $this->mock(CognitoHosted::class, function (MockInterface $m): void {
            $m->shouldReceive('validateIdToken')->andThrow(new \RuntimeException('invalid token signature'));
        });

        $this->withHeader('Authorization', 'Bearer bad')
            ->getJson('/api/v1/sync?since=0')
            ->assertStatus(401);
    }

    public function test_writes_stamp_platform_id_and_monotonic_version(): void
    {
        $user = User::factory()->create();

        $a = Item::create(['user_id' => $user->id, 'text' => 'A']);
        $b = Item::create(['user_id' => $user->id, 'text' => 'B']);

        $this->assertNotEmpty($a->platform_id);
        $this->assertNotSame($a->platform_id, $b->platform_id);
        $this->assertSame(1, (int) $a->sync_version);
        $this->assertSame(2, (int) $b->sync_version);
        $this->assertSame(2, (int) $user->fresh()->sync_cursor);
    }

    public function test_pull_returns_only_changes_after_cursor(): void
    {
        $user = User::factory()->create();
        Item::create(['user_id' => $user->id, 'text' => 'old']);
        $recent = Item::create(['user_id' => $user->id, 'text' => 'new']);

        $res = $this->actingAs($user)->getJson('/api/v1/sync?since=1');

        $res->assertOk()->assertJsonPath('cursor', 2);
        $items = $res->json('changes.items');
        $this->assertCount(1, $items);
        $this->assertSame($recent->platform_id, $items[0]['platform_id']);
    }

    public function test_soft_delete_propagates_as_a_tombstone(): void
    {
        $user = User::factory()->create();
        $item = Item::create(['user_id' => $user->id, 'text' => 'gone']);
        $item->delete();

        $res = $this->actingAs($user)->getJson('/api/v1/sync?since=1');

        $items = collect($res->json('changes.items'));
        $tombstone = $items->firstWhere('platform_id', $item->platform_id);
        $this->assertNotNull($tombstone);
        $this->assertTrue($tombstone['deleted']);
    }

    public function test_push_upserts_by_platform_id(): void
    {
        $user = User::factory()->create();
        $pid = 'desktop-ulid-1';

        $this->actingAs($user)->postJson('/api/v1/sync', [
            'changes' => ['items' => [
                ['platform_id' => $pid, 'text' => 'From desktop'],
            ]],
        ])->assertOk();

        $this->assertDatabaseHas('items', [
            'platform_id' => $pid,
            'user_id' => $user->id,
            'text' => 'From desktop',
        ]);

        $this->actingAs($user)->postJson('/api/v1/sync', [
            'changes' => ['items' => [
                ['platform_id' => $pid, 'text' => 'Renamed'],
            ]],
        ])->assertOk();

        $this->assertDatabaseCount('items', 1);
        $this->assertDatabaseHas('items', ['platform_id' => $pid, 'text' => 'Renamed']);
    }

    public function test_pull_is_scoped_to_the_authenticated_user(): void
    {
        $me = User::factory()->create();
        $other = User::factory()->create();
        Item::create(['user_id' => $other->id, 'text' => 'theirs']);

        $res = $this->actingAs($me)->getJson('/api/v1/sync?since=0');

        $this->assertCount(0, $res->json('changes.items'));
    }
}
