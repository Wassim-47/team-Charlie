<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class ClientDashboardController extends Controller
{
    public function index(): View
    {
        $tourRequests = auth()->user()
            ->tourRequests()
            ->with(['package.service', 'review'])
            ->latest()
            ->get();

        return view('client.dashboard', compact('tourRequests'));
    }
}