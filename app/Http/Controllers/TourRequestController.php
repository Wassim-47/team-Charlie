<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TourRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TourRequestAdminController extends Controller
{
    public function show(TourRequest $tourRequest): View
    {
        $tourRequest->load(['user', 'package.service', 'review.user']);

        return view('admin.requests.show', compact('tourRequest'));
    }

    public function update(Request $request, TourRequest $tourRequest): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,viewed,approved,completed,rejected'],
            'admin_notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $data['viewed_at'] = $tourRequest->viewed_at;

        if ($data['status'] === 'viewed' && ! $tourRequest->viewed_at) {
            $data['viewed_at'] = now();
        }

        $data['completed_at'] = $tourRequest->completed_at;

        if ($data['status'] === 'completed' && ! $tourRequest->completed_at) {
            $data['completed_at'] = now();
        }

        $tourRequest->update($data);

        return redirect()
            ->route('admin.requests.show', $tourRequest)
            ->with('success', 'Request updated successfully.');
    }
}