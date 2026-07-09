<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActionLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminActionLogController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('search');
        $action = $request->input('action');

        $logs = AdminActionLog::query()
            ->with('admin')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('description', 'like', '%' . $search . '%')
                        ->orWhere('action', 'like', '%' . $search . '%')
                        ->orWhere('ip_address', 'like', '%' . $search . '%')
                        ->orWhereHas('admin', function ($adminQuery) use ($search) {
                            $adminQuery->where('name', 'like', '%' . $search . '%')
                                ->orWhere('email', 'like', '%' . $search . '%');
                        });
                });
            })
            ->when($action, fn ($query) => $query->where('action', $action))
            ->latest()
            ->paginate(25)
            ->withQueryString();

        $actions = AdminActionLog::query()
            ->select('action')
            ->distinct()
            ->orderBy('action')
            ->pluck('action');

        return view('admin.activity-logs.index', compact('logs', 'actions', 'search', 'action'));
    }
}
