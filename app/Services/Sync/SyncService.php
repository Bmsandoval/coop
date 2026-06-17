<?php

namespace App\Services\Sync;

use App\Models\Item;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class SyncService
{
    /**
     * Syncable models keyed by the type name used in the sync payload.
     *
     * @var array<string, class-string<\Illuminate\Database\Eloquent\Model>>
     */
    public const TYPES = [
        'items' => Item::class,
    ];

    public function nextVersion(int $userId): int
    {
        return DB::transaction(function () use ($userId): int {
            $cursor = (int) DB::table('users')
                ->where('id', $userId)
                ->lockForUpdate()
                ->value('sync_cursor');

            $next = $cursor + 1;
            DB::table('users')->where('id', $userId)->update(['sync_cursor' => $next]);

            return $next;
        });
    }

    /**
     * @return array{cursor: int, changes: array<string, list<array<string, mixed>>>}
     */
    public function changesSince(User $user, int $since): array
    {
        $changes = [];

        foreach (self::TYPES as $type => $model) {
            $rows = $model::withTrashed()
                ->where('user_id', $user->id)
                ->where('sync_version', '>', $since)
                ->orderBy('sync_version')
                ->get();

            $changes[$type] = $rows->map(fn ($row) => $this->serialize($row))->all();
        }

        return [
            'cursor' => $this->currentCursor($user->id),
            'changes' => $changes,
        ];
    }

    public function currentCursor(int $userId): int
    {
        return (int) DB::table('users')->where('id', $userId)->value('sync_cursor');
    }

    /**
     * @param  array<string, list<array<string, mixed>>>  $changes
     * @return array{cursor: int, applied: array<string, list<array<string, mixed>>>}
     */
    public function applyPush(User $user, array $changes): array
    {
        $applied = [];

        foreach (self::TYPES as $type => $model) {
            $applied[$type] = [];

            foreach ($changes[$type] ?? [] as $incoming) {
                $platformId = $incoming['platform_id'] ?? $incoming['platformId'] ?? null;
                if (! is_string($platformId) || $platformId === '') {
                    continue;
                }

                /** @var \Illuminate\Database\Eloquent\Model|null $row */
                $row = $model::withTrashed()
                    ->where('user_id', $user->id)
                    ->where('platform_id', $platformId)
                    ->first();

                if ($row === null) {
                    $row = new $model;
                    $row->user_id = $user->id;
                    $row->platform_id = $platformId;
                }

                $row->fill($this->syncableFields($model, $incoming));

                if (! empty($incoming['deleted'])) {
                    if ($row->exists) {
                        $row->save();
                        $row->delete();
                    }
                } else {
                    if (method_exists($row, 'restore') && $row->trashed()) {
                        $row->restore();
                    }
                    $row->save();
                }

                $applied[$type][] = $this->serialize($row->fresh());
            }
        }

        return [
            'cursor' => $this->currentCursor($user->id),
            'applied' => $applied,
        ];
    }

    /**
     * @param  class-string<\Illuminate\Database\Eloquent\Model>  $model
     * @param  array<string, mixed>  $incoming
     * @return array<string, mixed>
     */
    private function syncableFields(string $model, array $incoming): array
    {
        $owned = ['id', 'platform_id', 'platformId', 'user_id', 'sync_version', 'deleted'];
        $fillable = (new $model)->getFillable();

        return collect($incoming)
            ->only($fillable)
            ->except($owned)
            ->all();
    }

    /**
     * @return array<string, mixed>
     */
    private function serialize(\Illuminate\Database\Eloquent\Model $row): array
    {
        $data = $row->only($row->getFillable());
        $data['platform_id'] = $row->platform_id;
        $data['sync_version'] = (int) $row->sync_version;
        $data['deleted'] = method_exists($row, 'trashed') ? $row->trashed() : false;
        $data['updated_at'] = optional($row->updated_at)->toIso8601String();
        unset($data['user_id']);

        return $data;
    }
}
