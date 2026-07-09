<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\TourRequest;
use App\Models\TourReview;
use App\Support\AdminActionLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TourReviewController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'tour_request_id' => ['required', 'exists:tour_requests,id'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'title' => ['nullable', 'string', 'max:150'],
            'comment' => ['required', 'string', 'max:5000'],
            'client_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $tourRequest = TourRequest::query()
            ->where('id', $data['tour_request_id'])
            ->where('user_id', auth()->id())
            ->with(['package', 'review'])
            ->firstOrFail();

        if ($tourRequest->status !== 'completed') {
            return back()
                ->withInput()
                ->with('error', 'You can only review completed requests.');
        }

        if ($tourRequest->review) {
            return back()
                ->with('error', 'You already submitted a review for this request.');
        }

        if ($request->hasFile('client_photo')) {
            $folder = public_path('images/reviews');

            if (! is_dir($folder)) {
                mkdir($folder, 0755, true);
            }

            $image = $request->file('client_photo');
            $imageName = Str::uuid() . '.' . $image->extension();

            $image->move($folder, $imageName);

            $data['client_photo'] = 'images/reviews/' . $imageName;
        }

        $review = TourReview::create([
            'user_id' => auth()->id(),
            'tour_request_id' => $tourRequest->id,
            'tour_package_id' => $tourRequest->tour_package_id,
            'rating' => $data['rating'],
            'title' => $data['title'] ?? null,
            'comment' => $data['comment'],
            'client_photo' => $data['client_photo'] ?? null,
            'is_approved' => false,
        ]);

        AdminActionLogger::log(
            'review.created_by_client',
            $review,
            'Client submitted a review: ' . ($review->title ?: 'Untitled review'),
            [
                'client_id' => auth()->id(),
                'tour_request_id' => $tourRequest->id,
                'tour_package_id' => $tourRequest->tour_package_id,
                'rating' => $review->rating,
                'has_client_photo' => (bool) $review->client_photo,
            ]
        );

        return redirect()
            ->route('client.dashboard')
            ->with('success', 'Your review was submitted successfully. It will appear publicly after admin approval.');
    }
}