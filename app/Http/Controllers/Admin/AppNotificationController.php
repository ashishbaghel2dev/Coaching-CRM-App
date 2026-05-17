<?php

namespace App\Http\Controllers\Admin;

use App\Models\AppNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AppNotificationController
{
    public function index(Request $request)
    {
        $notifications = AppNotification::query()
            ->with('user')
            ->when($request->filled('date'), fn ($query) => $query->whereDate('created_at', $request->date))
            ->when($request->filled('type'), fn ($query) => $query->where('type', $request->type))
            ->when($request->filled('role'), fn ($query) => $query->where('role', $request->role))
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('title', 'like', '%'.$request->search.'%')
                        ->orWhere('message', 'like', '%'.$request->search.'%')
                        ->orWhereHas('user', fn ($userQuery) => $userQuery->where('name', 'like', '%'.$request->search.'%'));
                });
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $types = AppNotification::select('type')
            ->distinct()
            ->orderBy('type')
            ->pluck('type');

        $roles = AppNotification::whereNotNull('role')
            ->select('role')
            ->distinct()
            ->orderBy('role')
            ->pluck('role');

        $todayCount = AppNotification::whereDate('created_at', Carbon::today())->count();

        return view('admin.notifications.index', compact('notifications', 'types', 'roles', 'todayCount'));
    }
}
