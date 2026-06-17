<?php

namespace App\Models;

use App\Models\Concerns\Syncable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Demo syncable entity — pairs with go-cognito-hosted-sync-starter `items` table.
 * Replace with your product domain when spawning a PoC.
 */
class Item extends Model
{
    use SoftDeletes;
    use Syncable;

    protected $fillable = [
        'user_id',
        'platform_id',
        'text',
        'sync_version',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
