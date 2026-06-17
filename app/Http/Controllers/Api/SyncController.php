<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Sync\SyncService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SyncController extends Controller
{
    public function __construct(private readonly SyncService $sync) {}

    public function pull(Request $request): JsonResponse
    {
        $since = (int) $request->query('since', '0');

        return response()->json($this->sync->changesSince($request->user(), $since));
    }

    public function push(Request $request): JsonResponse
    {
        $changes = $request->input('changes', []);

        if (! is_array($changes)) {
            return response()->json(['message' => 'changes must be an object'], 422);
        }

        return response()->json($this->sync->applyPush($request->user(), $changes));
    }
}
