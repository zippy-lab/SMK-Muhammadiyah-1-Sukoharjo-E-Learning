<?php

namespace App\Http\Controllers\Admin;

use App\Domain\Audit\Models\AuditLog;
use App\Domain\Identity\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminAuditController extends Controller
{
    public function index(Request $request): View
    {
        $query = AuditLog::with('actor')->latest('occurred_at');

        // 1. Search by action, reason, or IP
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('action', 'like', "%{$search}%")
                  ->orWhere('reason', 'like', "%{$search}%")
                  ->orWhere('ip_address', 'like', "%{$search}%");
            });
        }

        // 2. Filter by Actor / User ID
        if ($actorId = $request->input('actor_id')) {
            $query->where('actor_user_id', $actorId);
        }

        // 3. Filter by Event / Action Type
        if ($actionType = $request->input('action_type')) {
            $query->where('action', 'like', "{$actionType}%");
        }

        // 4. Filter by Date Range
        if ($startDate = $request->input('start_date')) {
            $query->whereDate('occurred_at', '>=', $startDate);
        }
        if ($endDate = $request->input('end_date')) {
            $query->whereDate('occurred_at', '<=', $endDate);
        }

        $auditLogs = $query->paginate(15)->withQueryString();

        // Get distinct action prefixes for filter options
        $users = User::orderBy('name')->get(['id', 'name', 'username']);

        return view('pages.admin.audit-logs', compact('auditLogs', 'users'));
    }
}
