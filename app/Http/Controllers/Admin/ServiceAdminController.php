<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Support\AdminActionLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ServiceAdminController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $services = Service::query()
            ->withCount('packages')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', '%' . $search . '%')
                        ->orWhere('subtitle', 'like', '%' . $search . '%')
                        ->orWhere('marketing_badge', 'like', '%' . $search . '%')
                        ->orWhere('description', 'like', '%' . $search . '%')
                        ->orWhere('detailed_description', 'like', '%' . $search . '%')
                        ->orWhere('name_fr', 'like', '%' . $search . '%')
                        ->orWhere('subtitle_fr', 'like', '%' . $search . '%')
                        ->orWhere('marketing_badge_fr', 'like', '%' . $search . '%')
                        ->orWhere('description_fr', 'like', '%' . $search . '%')
                        ->orWhere('detailed_description_fr', 'like', '%' . $search . '%')
                        ->orWhere('name_ar', 'like', '%' . $search . '%')
                        ->orWhere('subtitle_ar', 'like', '%' . $search . '%')
                        ->orWhere('marketing_badge_ar', 'like', '%' . $search . '%')
                        ->orWhere('description_ar', 'like', '%' . $search . '%')
                        ->orWhere('detailed_description_ar', 'like', '%' . $search . '%')
                        ->orWhere('name_vi', 'like', '%' . $search . '%')
                        ->orWhere('subtitle_vi', 'like', '%' . $search . '%')
                        ->orWhere('marketing_badge_vi', 'like', '%' . $search . '%')
                        ->orWhere('description_vi', 'like', '%' . $search . '%')
                        ->orWhere('detailed_description_vi', 'like', '%' . $search . '%');
                });
            })
            ->when($status === 'active', fn ($query) => $query->where('is_active', true))
            ->when($status === 'inactive', fn ($query) => $query->where('is_active', false))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.services.index', compact('services', 'search', 'status'));
    }

    public function create(): View
    {
        return view('admin.services.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);

        $data['slug'] = $this->generateUniqueSlug($data['name']);
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->boolean('is_active', true);

        $service = Service::create($data);

        AdminActionLogger::log(
            'service.created',
            $service,
            'Created service: ' . $service->name,
            ['name' => $service->name]
        );

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Service created successfully.');
    }

    public function edit(Service $service): View
    {
        return view('admin.services.edit', compact('service'));
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $data = $this->validatedData($request);

        DB::transaction(function () use ($request, $service, $data) {
            $lockedService = Service::query()
                ->whereKey($service->id)
                ->lockForUpdate()
                ->firstOrFail();

            $updateData = $data;

            if ($lockedService->name !== $updateData['name']) {
                $updateData['slug'] = $this->generateUniqueSlug($updateData['name'], $lockedService->id);
            }

            $updateData['sort_order'] = $updateData['sort_order'] ?? 0;
            $updateData['is_active'] = $request->boolean('is_active');

            $lockedService->update($updateData);

            AdminActionLogger::log(
                'service.updated',
                $lockedService,
                'Updated service: ' . $lockedService->name,
                ['name' => $lockedService->name]
            );
        });

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Service updated successfully.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        return DB::transaction(function () use ($service) {
            $lockedService = Service::query()
                ->whereKey($service->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedService->packages()->count() > 0) {
                return redirect()
                    ->route('admin.services.index')
                    ->with('error', 'This service has packages connected to it. Hide it instead of deleting it.');
            }

            $name = $lockedService->name;

            $lockedService->delete();

            AdminActionLogger::log(
                'service.deleted',
                $lockedService,
                'Deleted service: ' . $name,
                ['name' => $name]
            );

            return redirect()
                ->route('admin.services.index')
                ->with('success', 'Service deleted successfully.');
        });
    }

    public function toggleActive(Service $service): RedirectResponse
    {
        $service = DB::transaction(function () use ($service) {
            $lockedService = Service::query()
                ->whereKey($service->id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedService->update([
                'is_active' => ! $lockedService->is_active,
            ]);

            AdminActionLogger::log(
                'service.visibility_changed',
                $lockedService,
                ($lockedService->is_active ? 'Published service: ' : 'Hidden service: ') . $lockedService->name,
                ['is_active' => $lockedService->is_active]
            );

            return $lockedService;
        });

        return back()->with(
            'success',
            $service->is_active ? 'Service published successfully.' : 'Service hidden successfully.'
        );
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'marketing_badge' => ['nullable', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:5000'],
            'detailed_description' => ['nullable', 'string', 'max:10000'],

            'name_fr' => ['nullable', 'string', 'max:255'],
            'subtitle_fr' => ['nullable', 'string', 'max:255'],
            'marketing_badge_fr' => ['nullable', 'string', 'max:100'],
            'description_fr' => ['nullable', 'string', 'max:5000'],
            'detailed_description_fr' => ['nullable', 'string', 'max:10000'],

            'name_ar' => ['nullable', 'string', 'max:255'],
            'subtitle_ar' => ['nullable', 'string', 'max:255'],
            'marketing_badge_ar' => ['nullable', 'string', 'max:100'],
            'description_ar' => ['nullable', 'string', 'max:5000'],
            'detailed_description_ar' => ['nullable', 'string', 'max:10000'],

            'name_vi' => ['nullable', 'string', 'max:255'],
            'subtitle_vi' => ['nullable', 'string', 'max:255'],
            'marketing_badge_vi' => ['nullable', 'string', 'max:100'],
            'description_vi' => ['nullable', 'string', 'max:5000'],
            'detailed_description_vi' => ['nullable', 'string', 'max:10000'],

            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }

    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name) ?: 'service';
        $slug = $baseSlug;
        $counter = 2;

        while (
            Service::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}