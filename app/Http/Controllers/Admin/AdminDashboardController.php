<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\TourRequest;
use App\Models\TourReview;
use App\Models\User;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        /*
         * Latest requests should be ordered by updated_at, not created_at.
         * This way, when a client edits a viewed request and it becomes pending again,
         * it moves back to the top of the admin dashboard.
         */
        $tourRequests = TourRequest::query()
            ->whereNull('client_deleted_at')
            ->with(['user', 'package.service'])
            ->orderByDesc('updated_at')
            ->take(10)
            ->get();

        $latestMessages = ContactMessage::query()
            ->latest()
            ->take(6)
            ->get();

        $pendingRequestsCount = TourRequest::query()
            ->whereNull('client_deleted_at')
            ->where('status', 'pending')
            ->count();

        $viewedRequestsCount = TourRequest::query()
            ->whereNull('client_deleted_at')
            ->where('status', 'viewed')
            ->count();

        $approvedRequestsCount = TourRequest::query()
            ->whereNull('client_deleted_at')
            ->where('status', 'approved')
            ->count();

        $rejectedRequestsCount = TourRequest::query()
            ->whereNull('client_deleted_at')
            ->where('status', 'rejected')
            ->count();

        $completedRequestsCount = TourRequest::query()
            ->whereNull('client_deleted_at')
            ->where('status', 'completed')
            ->count();

        $messagesCount = ContactMessage::query()
            ->count();

        $unreadMessagesCount = ContactMessage::query()
            ->whereNull('read_at')
            ->count();

        $clientsCount = User::query()
            ->where('role', 'client')
            ->count();

        $pendingReviews = TourReview::query()
            ->where('is_approved', false)
            ->with(['user', 'package', 'tourRequest'])
            ->latest()
            ->take(10)
            ->get();

        $approvedReviewsCount = TourReview::query()
            ->where('is_approved', true)
            ->count();

        return view('admin.dashboard', compact(
            'tourRequests',
            'latestMessages',
            'pendingRequestsCount',
            'viewedRequestsCount',
            'approvedRequestsCount',
            'rejectedRequestsCount',
            'completedRequestsCount',
            'messagesCount',
            'unreadMessagesCount',
            'clientsCount',
            'pendingReviews',
            'approvedReviewsCount',
        ));
    }
}