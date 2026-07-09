<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\TourPackage;
use App\Models\TourRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClientTourRequestController extends Controller
{
    public function edit(TourRequest $tourRequest): View
    {
        $this->authorizeClientRequest($tourRequest);
        $this->ensureEditable($tourRequest);

        $packages = TourPackage::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('title')
            ->get();

        return view('client.requests.edit', compact('tourRequest', 'packages'));
    }

    public function update(Request $request, TourRequest $tourRequest): RedirectResponse
    {
        $this->authorizeClientRequest($tourRequest);
        $this->ensureEditable($tourRequest);

        $data = $request->validate([
            'tour_package_id' => ['nullable', 'exists:tour_packages,id'],
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:60'],
            'company_name' => ['nullable', 'string', 'max:150'],
            'destination' => ['nullable', 'string', 'max:150'],
            'travelers_count' => ['nullable', 'integer', 'min:1'],
            'preferred_dates' => ['nullable', 'string', 'max:150'],
            'budget_range' => ['nullable', 'string', 'max:150'],
            'message' => ['nullable', 'string', 'max:5000'],
            'vip_desires' => ['nullable', 'string', 'max:5000'],
        ]);

        /*
         * If the admin already opened the request, it becomes pending again
         * after the client edits it, so the admin knows it needs review again.
         */
        if ($tourRequest->status === 'viewed') {
            $data['status'] = 'pending';
        }

        /*
         * update() saves the changed data.
         * touch() forces updated_at to refresh, so the request moves back
         * to the top when the admin dashboard orders by updated_at.
         */
        $tourRequest->update($data);
        $tourRequest->touch();

        return redirect()
            ->route('client.dashboard')
            ->with('success', 'Your request was updated successfully. If it had already been viewed, it is now pending review again.');
    }

    public function destroy(TourRequest $tourRequest): RedirectResponse
    {
        $this->authorizeClientRequest($tourRequest);

        if (! in_array($tourRequest->status, ['pending', 'viewed'], true)) {
            return back()->with('error', 'Only pending or viewed requests can be deleted.');
        }

        $tourRequest->update([
            'client_deleted_at' => now(),
        ]);

        return back()->with('success', 'Request deleted successfully.');
    }

    private function authorizeClientRequest(TourRequest $tourRequest): void
    {
        if ($tourRequest->user_id !== auth()->id()) {
            abort(403);
        }
    }

    private function ensureEditable(TourRequest $tourRequest): void
    {
        if (! $tourRequest->isClientEditable()) {
            abort(403, 'This request can no longer be edited.');
        }
    }
}