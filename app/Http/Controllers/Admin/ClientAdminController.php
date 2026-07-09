<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\AdminActionLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ClientAdminController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('search');
        $badge = $request->input('badge');

        $clients = User::query()
            ->where('role', 'client')
            ->withCount(['tourRequests', 'reviews'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%');
                });
            })
            ->when($badge, fn ($query) => $query->where('client_badge', $badge))
            ->orderByDesc('tour_requests_count')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $totalClients = User::query()->where('role', 'client')->count();

        $mostActiveClient = User::query()
            ->where('role', 'client')
            ->withCount('tourRequests')
            ->orderByDesc('tour_requests_count')
            ->first();

        return view('admin.clients.index', compact(
            'clients',
            'search',
            'badge',
            'totalClients',
            'mostActiveClient'
        ));
    }

    public function show(User $user): View
    {
        abort_unless($user->role === 'client', 404);

        $user->loadCount(['tourRequests', 'reviews']);
        $tourRequests = $user->tourRequests()
            ->with('package.service')
            ->latest()
            ->get();

        return view('admin.clients.show', compact('user', 'tourRequests'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->role === 'client', 404);

        $data = $request->validate([
            'admin_private_badge' => ['nullable', 'string', 'max:120'],
            'admin_private_note' => ['nullable', 'string', 'max:5000'],
            'client_badge' => ['nullable', Rule::in(['trusted', 'priority', 'elite'])],
        ]);

        DB::transaction(function () use ($user, $data) {
            $lockedUser = User::query()->whereKey($user->id)->lockForUpdate()->firstOrFail();
            abort_unless($lockedUser->role === 'client', 404);

            $oldBadge = $lockedUser->client_badge;
            $lockedUser->update($data);

            AdminActionLogger::log(
                'client.updated',
                $lockedUser,
                'Updated client profile: ' . $lockedUser->name,
                [
                    'client_email' => $lockedUser->email,
                    'old_client_badge' => $oldBadge,
                    'new_client_badge' => $lockedUser->client_badge,
                    'private_fields_changed' => true,
                ]
            );
        });

        return back()->with('success', 'Client information updated successfully.');
    }
}
