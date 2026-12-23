<?php

namespace App\Http\Controllers;

use App\Services\UserNotificationService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class UserNotificationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        if (!Auth::check() || !Schema::hasTable('user_notifications')) {
            return response()->json([
                'success' => true,
                'unread_count' => 0,
                'items' => [],
            ]);
        }

        $userId = (int) Auth::id();
        $unreadCount = (int) DB::table('user_notifications')
            ->where('user_id', $userId)
            ->whereNull('read_at')
            ->count();

        $rows = DB::table('user_notifications')
            ->where('user_id', $userId)
            ->orderByDesc('id')
            ->limit(25)
            ->get();

        $items = $rows->map(function ($r) {
            return [
                'id' => (int) $r->id,
                'category' => $r->category,
                'category_label' => UserNotificationService::categoryLabel($r->category),
                'title' => $r->title,
                'message' => $r->message,
                'action_url' => $r->action_url,
                'is_read' => $r->read_at !== null,
                'read_at' => $r->read_at,
                'time_label' => $r->created_at
                    ? Carbon::parse($r->created_at)->diffForHumans()
                    : '',
            ];
        })->values();

        return response()->json([
            'success' => true,
            'unread_count' => $unreadCount,
            'items' => $items,
        ]);
    }

    public function markRead(int $id): JsonResponse
    {
        if (!Auth::check() || !Schema::hasTable('user_notifications')) {
            return response()->json(['success' => false], 401);
        }

        $userId = (int) Auth::id();
        $notif = DB::table('user_notifications')
            ->where('id', $id)
            ->where('user_id', $userId)
            ->first();

        if (!$notif) {
            return response()->json(['success' => false, 'message' => 'Notifikasi tidak ditemukan.'], 404);
        }

        if ($notif->read_at === null) {
            DB::table('user_notifications')
                ->where('id', $id)
                ->where('user_id', $userId)
                ->update(['read_at' => now(), 'updated_at' => now()]);
        }

        $unreadCount = (int) DB::table('user_notifications')
            ->where('user_id', $userId)
            ->whereNull('read_at')
            ->count();

        return response()->json([
            'success' => true,
            'unread_count' => $unreadCount,
            'action_url' => $notif->action_url,
        ]);
    }

    public function markAllRead(): JsonResponse
    {
        if (!Auth::check() || !Schema::hasTable('user_notifications')) {
            return response()->json(['success' => false], 401);
        }

        $userId = (int) Auth::id();
        DB::table('user_notifications')
            ->where('user_id', $userId)
            ->whereNull('read_at')
            ->update(['read_at' => now(), 'updated_at' => now()]);

        return response()->json([
            'success' => true,
            'unread_count' => 0,
        ]);
    }
}
