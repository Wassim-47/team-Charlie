<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\TourPackage;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $services = Service::query()
            ->where('is_active', true)
            ->with(['packages' => function ($query) {
                $query->where('is_active', true)
                    ->orderBy('sort_order');
            }])
            ->orderBy('sort_order')
            ->get();

        $packages = TourPackage::query()
            ->where('is_active', true)
            ->with('service')
            ->orderBy('sort_order')
            ->get();

        $featuredPackages = TourPackage::query()
            ->where('is_active', true)
            ->where('is_featured', true)
            ->with('service')
            ->orderBy('sort_order')
            ->get();

        if ($featuredPackages->isEmpty()) {
            $featuredPackages = $packages;
        }

        return view('home', compact(
            'services',
            'packages',
            'featuredPackages'
        ));
    }
}