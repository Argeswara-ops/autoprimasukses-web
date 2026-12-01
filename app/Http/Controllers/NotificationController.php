<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class NotificationController extends Controller
{
    public static function cacheKey(int|string $userId): string
    {
        return "admin_notif_state_{$userId}";
    }

    public function readAll(Request $request): JsonResponse
    {
        $keys = array_values(array_filter((array) $request->input('keys', []), 'is_string'));
        $state = $this->getState($request);
        $state['read'] = array_values(array_unique(array_merge($state['read'], $keys)));
        $this->saveState($request, $state);

        return response()->json(['ok' => true]);
    }

    public function dismiss(Request $request): JsonResponse
    {
        $key = (string) $request->input('key', '');
        if ($key !== '') {
            $state = $this->getState($request);
            if (! in_array($key, $state['dismissed'], true)) {
                $state['dismissed'][] = $key;
            }
            $this->saveState($request, $state);
        }

        return response()->json(['ok' => true]);
    }

    public function dismissAll(Request $request): JsonResponse
    {
        $keys = array_values(array_filter((array) $request->input('keys', []), 'is_string'));
        $state = $this->getState($request);
        $state['dismissed'] = array_values(array_unique(array_merge($state['dismissed'], $keys)));
        $this->saveState($request, $state);

        return response()->json(['ok' => true]);
    }

    private function getState(Request $request): array
    {
        $userId = $request->user()?->id;
        $default = ['read' => [], 'dismissed' => []];
        if (! $userId) {
            return $request->session()->get('admin_notif_state', $default);
        }

        return Cache::get(self::cacheKey($userId), $default);
    }

    private function saveState(Request $request, array $state): void
    {
        $userId = $request->user()?->id;
        $request->session()->put('admin_notif_state', $state);
        if ($userId) {
            Cache::forever(self::cacheKey($userId), $state);
        }
    }
}
