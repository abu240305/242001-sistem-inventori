<?php

namespace App\Http\Controllers;

use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function __invoke(Request $request, NotificationService $notificationService): JsonResponse
    {
        $items = $notificationService->forUser($request->user());
        $signature = $items->map(fn (array $item) => "{$item['id']}:{$item['status']}:{$item['updated_at']}")->implode('|');

        return response()->json([
            'count' => $items->count(),
            'signature' => md5($signature),
            'items' => $items,
        ]);
    }
}
