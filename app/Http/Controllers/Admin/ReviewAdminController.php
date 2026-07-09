<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TourPackage;
use App\Models\TourReview;
use App\Models\User;
use App\Support\AdminActionLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ReviewAdminController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $reviews = TourReview::query()
            ->with(['user', 'package', 'tourRequest'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', '%' . $search . '%')
                        ->orWhere('comment', 'like', '%' . $search . '%')
                        ->orWhereHas('user', function ($userQuery) use ($search) {
                            $userQuery->where('name', 'like', '%' . $search . '%')
                                ->orWhere('email', 'like', '%' . $search . '%');
                        })
                        ->orWhereHas('package', function ($packageQuery) use ($search) {
                            $packageQuery->where('title', 'like', '%' . $search . '%');
                        });
                });
            })
            ->when($status === 'pending', fn ($query) => $query->where('is_approved', false))
            ->when($status === 'approved', fn ($query) => $query->where('is_approved', true))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.reviews.index', compact('reviews', 'search', 'status'));
    }

    public function create(): View
    {
        $users = User::query()
            ->orderBy('name')
            ->get();

        $packages = TourPackage::query()
            ->orderBy('title')
            ->get();

        return view('admin.reviews.create', compact('users', 'packages'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'tour_package_id' => ['nullable', 'exists:tour_packages,id'],
            'title' => ['nullable', 'string', 'max:255'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'max:5000'],
            'is_approved' => ['nullable', 'boolean'],
            'client_photo' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,webp',
                'mimetypes:image/jpeg,image/png,image/webp',
                'max:10240',
            ],
        ]);

        $data['is_approved'] = $request->boolean('is_approved');

        if ($request->hasFile('client_photo')) {
            $data['client_photo'] = $this->uploadReviewPhoto($request);
        }

        $review = TourReview::create($data);

        AdminActionLogger::log(
            'review.created',
            $review,
            'Created review ID ' . $review->id,
            [
                'rating' => $review->rating,
                'is_approved' => $review->is_approved,
                'has_photo' => (bool) $review->client_photo,
            ]
        );

        return redirect()
            ->route('admin.reviews.index')
            ->with('success', 'Review added successfully.');
    }

    public function approve(TourReview $tourReview): RedirectResponse
    {
        DB::transaction(function () use ($tourReview) {
            $lockedReview = TourReview::query()
                ->whereKey($tourReview->id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedReview->update([
                'is_approved' => true,
            ]);

            AdminActionLogger::log(
                'review.approved',
                $lockedReview,
                'Approved review ID ' . $lockedReview->id
            );
        });

        return back()->with('success', 'Review approved successfully.');
    }

    public function hide(TourReview $tourReview): RedirectResponse
    {
        DB::transaction(function () use ($tourReview) {
            $lockedReview = TourReview::query()
                ->whereKey($tourReview->id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedReview->update([
                'is_approved' => false,
            ]);

            AdminActionLogger::log(
                'review.hidden',
                $lockedReview,
                'Hidden review ID ' . $lockedReview->id
            );
        });

        return back()->with('success', 'Review hidden successfully.');
    }

    public function destroy(TourReview $tourReview): RedirectResponse
    {
        $photoPath = $tourReview->client_photo;

        DB::transaction(function () use ($tourReview) {
            $lockedReview = TourReview::query()
                ->whereKey($tourReview->id)
                ->lockForUpdate()
                ->firstOrFail();

            $reviewId = $lockedReview->id;

            $lockedReview->delete();

            AdminActionLogger::log(
                'review.deleted',
                $lockedReview,
                'Deleted review ID ' . $reviewId,
                ['review_id' => $reviewId]
            );
        });

        $this->deleteReviewPhoto($photoPath);

        return redirect()
            ->route('admin.reviews.index')
            ->with('success', 'Review deleted successfully.');
    }

    private function uploadReviewPhoto(Request $request): string
    {
        $file = $request->file('client_photo');
        $fileName = (string) Str::uuid() . '.' . $file->extension();
        $destinationPath = public_path('images/reviews');

        if (! File::exists($destinationPath)) {
            File::makeDirectory($destinationPath, 0755, true);
        }

        $file->move($destinationPath, $fileName);

        return 'images/reviews/' . $fileName;
    }

    private function deleteReviewPhoto(?string $photoPath): void
    {
        if (! $photoPath) {
            return;
        }

        $fullPath = public_path($photoPath);

        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }
}