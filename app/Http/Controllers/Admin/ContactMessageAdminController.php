<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Support\AdminActionLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ContactMessageAdminController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $messages = ContactMessage::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%')
                        ->orWhere('company_name', 'like', '%' . $search . '%')
                        ->orWhere('service', 'like', '%' . $search . '%')
                        ->orWhere('message', 'like', '%' . $search . '%');
                });
            })
            ->when($status === 'unread', fn ($query) => $query->whereNull('read_at'))
            ->when($status === 'read', fn ($query) => $query->whereNotNull('read_at'))
            ->when(in_array($status, ['new', 'viewed', 'replied', 'archived'], true), fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.messages.index', compact('messages', 'search', 'status'));
    }

    public function show(ContactMessage $contactMessage): View
    {
        $contactMessage = DB::transaction(function () use ($contactMessage) {
            $lockedMessage = ContactMessage::query()->whereKey($contactMessage->id)->lockForUpdate()->firstOrFail();
            $updates = [];

            if ($lockedMessage->status === 'new') {
                $updates['status'] = 'viewed';
            }

            if (! $lockedMessage->read_at) {
                $updates['read_at'] = now();
            }

            if (! empty($updates)) {
                $lockedMessage->update($updates);

                AdminActionLogger::log(
                    'message.viewed',
                    $lockedMessage,
                    'Viewed contact message from ' . $lockedMessage->name,
                    $updates
                );
            }

            return $lockedMessage;
        });

        return view('admin.messages.show', compact('contactMessage'));
    }

    public function update(Request $request, ContactMessage $contactMessage): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:new,viewed,replied,archived'],
        ]);

        DB::transaction(function () use ($contactMessage, $data) {
            $lockedMessage = ContactMessage::query()->whereKey($contactMessage->id)->lockForUpdate()->firstOrFail();

            if ($data['status'] !== 'new' && ! $lockedMessage->read_at) {
                $data['read_at'] = now();
            }

            $oldStatus = $lockedMessage->status;
            $lockedMessage->update($data);

            AdminActionLogger::log(
                'message.updated',
                $lockedMessage,
                'Updated contact message from ' . $lockedMessage->name,
                ['old_status' => $oldStatus, 'new_status' => $lockedMessage->status]
            );
        });

        return redirect()
            ->route('admin.messages.show', $contactMessage)
            ->with('success', 'Message status updated successfully.');
    }

    public function markAsRead(ContactMessage $contactMessage): RedirectResponse
    {
        DB::transaction(function () use ($contactMessage) {
            $lockedMessage = ContactMessage::query()->whereKey($contactMessage->id)->lockForUpdate()->firstOrFail();
            $lockedMessage->update([
                'status' => $lockedMessage->status === 'new' ? 'viewed' : $lockedMessage->status,
                'read_at' => now(),
            ]);

            AdminActionLogger::log(
                'message.marked_read',
                $lockedMessage,
                'Marked contact message as read: ' . $lockedMessage->name
            );
        });

        return back()->with('success', 'Message marked as read.');
    }

    public function destroy(ContactMessage $contactMessage): RedirectResponse
    {
        DB::transaction(function () use ($contactMessage) {
            $lockedMessage = ContactMessage::query()->whereKey($contactMessage->id)->lockForUpdate()->firstOrFail();
            $name = $lockedMessage->name;
            $lockedMessage->delete();

            AdminActionLogger::log(
                'message.deleted',
                $lockedMessage,
                'Deleted contact message from ' . $name,
                ['name' => $name]
            );
        });

        return redirect()
            ->route('admin.messages.index')
            ->with('success', 'Message deleted successfully.');
    }
}
