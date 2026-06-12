<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\TourReview;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TourReviewController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'tour_request_id' => ['required', 'exists:tour_requests,id'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'title' => ['nullable', 'string', 'max:150'],
            'comment' => ['required', 'string', 'max:5000'],
        ]);

        $tourRequest = auth()->user()
            ->tourRequests()
            ->with('review')
            ->findOrFail($data['tour_request_id']);

        if ($tourRequest->status !== 'completed') {
            return back()->withErrors([
                'review' => 'You can only review a completed tour request.',
            ]);
        }

        if ($tourRequest->review) {
            return back()->withErrors([
                'review' => 'You already reviewed this tour request.',
            ]);
        }

        TourReview::create([
            'user_id' => auth()->id(),
            'tour_request_id' => $tourRequest->id,
            'tour_package_id' => $tourRequest->tour_package_id,
            'rating' => $data['rating'],
            'title' => $data['title'] ?? null,
            'comment' => $data['comment'],
            'is_approved' => false,
        ]);

        return redirect()
            ->route('client.dashboard')
            ->with('success', 'Your review has been submitted and is waiting for approval.');
    }
}