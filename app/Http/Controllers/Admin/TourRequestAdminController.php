<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TourRequest;
use App\Notifications\TourRequestStatusUpdatedNotification;
use App\Support\AdminActionLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\View\View;

class TourRequestAdminController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $tourRequests = TourRequest::query()
            ->whereNull('client_deleted_at')
            ->with(['user', 'package.service'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%')
                        ->orWhere('company_name', 'like', '%' . $search . '%')
                        ->orWhere('destination', 'like', '%' . $search . '%')
                        ->orWhere('message', 'like', '%' . $search . '%')
                        ->orWhereHas('user', function ($userQuery) use ($search) {
                            $userQuery->where('name', 'like', '%' . $search . '%')
                                ->orWhere('email', 'like', '%' . $search . '%');
                        })
                        ->orWhereHas('package', function ($packageQuery) use ($search) {
                            $packageQuery->where('title', 'like', '%' . $search . '%');
                        });
                });
            })
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.requests.index', compact('tourRequests', 'search', 'status'));
    }

    public function show(TourRequest $tourRequest): View
    {
        $tourRequest = DB::transaction(function () use ($tourRequest) {
            $lockedRequest = TourRequest::query()
                ->whereKey($tourRequest->id)
                ->with(['user', 'package.service', 'review'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedRequest->status === 'pending') {
                $lockedRequest->update([
                    'status' => 'viewed',
                    'viewed_at' => $lockedRequest->viewed_at ?: now(),
                ]);

                AdminActionLogger::log(
                    'request.viewed',
                    $lockedRequest,
                    'Viewed request from ' . $lockedRequest->name,
                    ['old_status' => 'pending', 'new_status' => 'viewed']
                );
            }

            return $lockedRequest;
        });

        return view('admin.requests.show', compact('tourRequest'));
    }

    public function update(Request $request, TourRequest $tourRequest): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'string', 'in:pending,viewed,approved,rejected,completed'],
            'admin_notes' => ['nullable', 'string', 'max:10000'],
            'client_message' => ['nullable', 'string', 'max:5000'],
        ]);

        [$updatedRequest, $shouldNotify] = DB::transaction(function () use ($tourRequest, $data) {
            $lockedRequest = TourRequest::query()
                ->whereKey($tourRequest->id)
                ->lockForUpdate()
                ->firstOrFail();

            $oldStatus = $lockedRequest->status;
            $oldClientMessage = $lockedRequest->client_message;

            if ($data['status'] === 'completed' && $oldStatus !== 'completed') {
                $data['completed_at'] = now();
            }

            $lockedRequest->update($data);
            $lockedRequest->load(['package', 'user']);

            AdminActionLogger::log(
                'request.updated',
                $lockedRequest,
                'Updated request from ' . $lockedRequest->name,
                [
                    'old_status' => $oldStatus,
                    'new_status' => $lockedRequest->status,
                    'client_message_changed' => $oldClientMessage !== $lockedRequest->client_message,
                ]
            );

            return [
                $lockedRequest,
                $oldStatus !== $lockedRequest->status || $oldClientMessage !== $lockedRequest->client_message,
            ];
        });

        if ($shouldNotify) {
            try {
                $clientEmail = $updatedRequest->email ?: $updatedRequest->user?->email;

                if ($clientEmail) {
                    Notification::route('mail', $clientEmail)
                        ->notify(new TourRequestStatusUpdatedNotification($updatedRequest));
                }
            } catch (\Throwable $exception) {
                Log::error('Tour request status email failed.', [
                    'request_id' => $updatedRequest->id,
                    'error' => $exception->getMessage(),
                ]);
            }
        }

        return redirect()
            ->route('admin.requests.show', $updatedRequest)
            ->with('success', 'Request updated successfully.');
    }

    public function destroy(TourRequest $tourRequest): RedirectResponse
    {
        DB::transaction(function () use ($tourRequest) {
            $lockedRequest = TourRequest::query()->whereKey($tourRequest->id)->lockForUpdate()->firstOrFail();
            $name = $lockedRequest->name;
            $lockedRequest->delete();

            AdminActionLogger::log(
                'request.deleted',
                $lockedRequest,
                'Deleted request from ' . $name,
                ['name' => $name]
            );
        });

        return redirect()
            ->route('admin.requests.index')
            ->with('success', 'Request deleted successfully.');
    }
}
