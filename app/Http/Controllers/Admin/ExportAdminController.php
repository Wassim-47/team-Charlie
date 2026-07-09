<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActionLog;
use App\Models\Service;
use App\Models\TourPackage;
use App\Models\TourRequest;
use App\Models\User;
use App\Support\AdminActionLogger;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportAdminController extends Controller
{
    public function services(): StreamedResponse
    {
        AdminActionLogger::log('export.services', null, 'Exported services CSV');

        $fileName = 'randot-services-' . now()->format('Y-m-d-His') . '.csv';

        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, [
                'ID',
                'Name',
                'Slug',
                'Subtitle',
                'Marketing Badge',
                'Description',
                'Sort Order',
                'Active',
                'Packages Count',
                'Created At',
            ]);

            Service::query()
                ->withCount('packages')
                ->orderBy('sort_order')
                ->orderBy('name')
                ->chunk(200, function ($services) use ($handle) {
                    foreach ($services as $service) {
                        fputcsv($handle, [
                            $service->id,
                            $service->name,
                            $service->slug,
                            $service->subtitle,
                            $service->marketing_badge,
                            $service->description,
                            $service->sort_order,
                            $service->is_active ? 'Yes' : 'No',
                            $service->packages_count,
                            optional($service->created_at)->format('Y-m-d H:i:s'),
                        ]);
                    }
                });

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv',
        ]);
    }

    public function packages(): StreamedResponse
    {
        AdminActionLogger::log('export.packages', null, 'Exported packages CSV');

        $fileName = 'randot-packages-' . now()->format('Y-m-d-His') . '.csv';

        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, [
                'ID',
                'Service',
                'Title',
                'Slug',
                'Subtitle',
                'Duration Days',
                'Destination',
                'Price Range',
                'Description',
                'Highlights',
                'Itinerary',
                'Inclusions',
                'Exclusions',
                'Image',
                'Sort Order',
                'Featured',
                'Active',
                'Created At',
            ]);

            TourPackage::query()
                ->with('service')
                ->orderBy('sort_order')
                ->orderBy('title')
                ->chunk(200, function ($packages) use ($handle) {
                    foreach ($packages as $package) {
                        fputcsv($handle, [
                            $package->id,
                            $package->service?->name,
                            $package->title,
                            $package->slug,
                            $package->subtitle,
                            $package->duration_days,
                            $package->destination,
                            $package->price_range,
                            $package->description,
                            $package->highlights,
                            $package->itinerary,
                            $package->inclusions,
                            $package->exclusions,
                            $package->image,
                            $package->sort_order,
                            $package->is_featured ? 'Yes' : 'No',
                            $package->is_active ? 'Yes' : 'No',
                            optional($package->created_at)->format('Y-m-d H:i:s'),
                        ]);
                    }
                });

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv',
        ]);
    }

    public function requests(): StreamedResponse
    {
        AdminActionLogger::log('export.requests', null, 'Exported requests CSV');

        $fileName = 'randot-tour-requests-' . now()->format('Y-m-d-His') . '.csv';

        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, [
                'ID',
                'Status',
                'Name',
                'Email',
                'Phone',
                'Company',
                'Package',
                'Destination',
                'Travelers Count',
                'Preferred Dates',
                'Budget Range',
                'Message',
                'Client Message',
                'Admin Notes',
                'Created At',
                'Updated At',
            ]);

            TourRequest::query()
                ->with(['package', 'user'])
                ->orderByDesc('updated_at')
                ->chunk(200, function ($requests) use ($handle) {
                    foreach ($requests as $request) {
                        fputcsv($handle, [
                            $request->id,
                            $request->statusLabel(),
                            $request->name,
                            $request->email,
                            $request->phone,
                            $request->company_name,
                            $request->package?->title,
                            $request->destination,
                            $request->travelers_count,
                            $request->preferred_dates,
                            $request->budget_range,
                            $request->message,
                            $request->client_message,
                            $request->admin_notes,
                            optional($request->created_at)->format('Y-m-d H:i:s'),
                            optional($request->updated_at)->format('Y-m-d H:i:s'),
                        ]);
                    }
                });

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv',
        ]);
    }

    public function clients(): StreamedResponse
    {
        AdminActionLogger::log('export.clients', null, 'Exported clients CSV');

        $fileName = 'randot-clients-' . now()->format('Y-m-d-His') . '.csv';

        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, [
                'ID',
                'Name',
                'Email',
                'Role',
                'Client Badge',
                'Private Admin Badge',
                'Private Admin Note',
                'Requests Count',
                'Reviews Count',
                'Email Verified At',
                'Created At',
            ]);

            User::query()
                ->where('role', 'client')
                ->withCount(['tourRequests', 'reviews'])
                ->orderByDesc('created_at')
                ->chunk(200, function ($clients) use ($handle) {
                    foreach ($clients as $client) {
                        fputcsv($handle, [
                            $client->id,
                            $client->name,
                            $client->email,
                            $client->role,
                            $client->clientBadgeLabel() ?? '',
                            $client->admin_private_badge ?? '',
                            $client->admin_private_note ?? '',
                            $client->tour_requests_count,
                            $client->reviews_count,
                            optional($client->email_verified_at)->format('Y-m-d H:i:s'),
                            optional($client->created_at)->format('Y-m-d H:i:s'),
                        ]);
                    }
                });

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv',
        ]);
    }

    public function activityLogs(): StreamedResponse
    {
        AdminActionLogger::log('export.activity_logs', null, 'Exported activity logs CSV');

        $fileName = 'randot-activity-logs-' . now()->format('Y-m-d-His') . '.csv';

        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, [
                'ID',
                'Admin ID',
                'Admin Name',
                'Admin Email',
                'Action',
                'Subject Type',
                'Subject ID',
                'Description',
                'Properties',
                'IP Address',
                'User Agent',
                'Created At',
            ]);

            AdminActionLog::query()
                ->with('admin')
                ->latest()
                ->chunk(200, function ($logs) use ($handle) {
                    foreach ($logs as $log) {
                        fputcsv($handle, [
                            $log->id,
                            $log->admin_user_id,
                            $log->admin?->name ?? 'Unknown',
                            $log->admin?->email ?? '',
                            $log->action,
                            $log->subject_type,
                            $log->subject_id,
                            $log->description,
                            is_array($log->properties) ? json_encode($log->properties) : $log->properties,
                            $log->ip_address,
                            $log->user_agent,
                            optional($log->created_at)->format('Y-m-d H:i:s'),
                        ]);
                    }
                });

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv',
        ]);
    }
}