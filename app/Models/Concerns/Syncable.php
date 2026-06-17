<?php

namespace App\Models\Concerns;

use App\Services\Sync\SyncService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Makes a model participate in the offline-first sync protocol:
 *  - assigns a stable cross-device `platform_id` (ULID) on first save,
 *  - stamps the user's next `sync_version` on every create/update,
 *  - bumps `sync_version` on soft delete so tombstones propagate on pull.
 *
 * Requires the model to have `platform_id`, `sync_version`, `user_id` columns
 * and the SoftDeletes trait.
 */
trait Syncable
{
    public static function bootSyncable(): void
    {
        static::saving(function (Model $model): void {
            if (empty($model->platform_id)) {
                $model->platform_id = strtolower((string) Str::ulid());
            }

            if (! empty($model->user_id)) {
                $model->sync_version = app(SyncService::class)->nextVersion((int) $model->user_id);
            }
        });

        static::deleting(function (Model $model): void {
            $isForceDeleting = method_exists($model, 'isForceDeleting') && $model->isForceDeleting();

            if (! $isForceDeleting && ! empty($model->user_id)) {
                $model->sync_version = app(SyncService::class)->nextVersion((int) $model->user_id);
                $model->saveQuietly();
            }
        });
    }
}
