<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\TourPackage;
use App\Models\TourReview;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $services = Service::query()
            ->where('is_active', true)
            ->with(['packages' => function ($query) {
                $query->where('is_active', true)
                    ->orderBy('sort_order')
                    ->orderBy('title');
            }])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $packages = TourPackage::query()
            ->where('is_active', true)
            ->with('service')
            ->orderBy('sort_order')
            ->orderBy('title')
            ->get();

        $featuredPackages = $packages
            ->where('is_featured', true)
            ->values();

        $reviews = TourReview::query()
            ->where('is_approved', true)
            ->with(['user', 'package'])
            ->latest()
            ->take(10)
            ->get();

        $approvedReviews = $reviews->take(6);

        return view('home', compact(
            'services',
            'packages',
            'featuredPackages',
            'reviews',
            'approvedReviews'
        ));
    }
}
