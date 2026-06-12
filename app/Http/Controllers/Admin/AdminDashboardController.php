<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\TourRequest;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $tourRequests = TourRequest::query()
            ->with(['user', 'package.service'])
            ->latest()
            ->paginate(12);

        $latestMessages = ContactMessage::query()
            ->latest()
            ->take(6)
            ->get();

        $pendingRequestsCount = TourRequest::query()
            ->where('status', 'pending')
            ->count();

        $viewedRequestsCount = TourRequest::query()
            ->where('status', 'viewed')
            ->count();

        $completedRequestsCount = TourRequest::query()
            ->where('status', 'completed')
            ->count();

        $messagesCount = ContactMessage::query()->count();

        return view('admin.dashboard', compact(
            'tourRequests',
            'latestMessages',
            'pendingRequestsCount',
            'viewedRequestsCount',
            'completedRequestsCount',
            'messagesCount'
        ));
    }
}