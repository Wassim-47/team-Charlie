<?php

namespace App\Providers;

use App\Models\ContactMessage;
use App\Models\TourRequest;
use App\Models\TourReview;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (app()->environment('production') && (bool) env('FORCE_HTTPS', true)) {
            URL::forceScheme('https');
        }

        View::composer('layouts.navigation', function ($view) {
            $adminPendingRequestsCount = 0;
            $adminUnreadMessagesCount = 0;
            $adminPendingReviewsCount = 0;

            if (Auth::check() && Auth::user()->isAdmin()) {
                $adminPendingRequestsCount = TourRequest::query()
                    ->whereNull('client_deleted_at')
                    ->where('status', 'pending')
                    ->count();

                $adminUnreadMessagesCount = ContactMessage::query()
                    ->whereNull('read_at')
                    ->count();

                $adminPendingReviewsCount = TourReview::query()
                    ->where('is_approved', false)
                    ->count();
            }

            $view->with([
                'adminPendingRequestsCount' => $adminPendingRequestsCount,
                'adminUnreadMessagesCount' => $adminUnreadMessagesCount,
                'adminPendingReviewsCount' => $adminPendingReviewsCount,
            ]);
        });
    }
}
