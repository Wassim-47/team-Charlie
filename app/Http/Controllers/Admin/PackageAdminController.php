<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\TourPackage;
use App\Support\AdminActionLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PackageAdminController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('search');
        $serviceId = $request->input('service_id');
        $status = $request->input('status');
        $featured = $request->input('featured');

        $services = Service::query()
            ->orderBy('name')
            ->get();

        $packages = TourPackage::query()
            ->with('service')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', '%' . $search . '%')
                        ->orWhere('subtitle', 'like', '%' . $search . '%')
                        ->orWhere('destination', 'like', '%' . $search . '%')
                        ->orWhere('description', 'like', '%' . $search . '%')

                        ->orWhere('title_fr', 'like', '%' . $search . '%')
                        ->orWhere('subtitle_fr', 'like', '%' . $search . '%')
                        ->orWhere('destination_fr', 'like', '%' . $search . '%')
                        ->orWhere('description_fr', 'like', '%' . $search . '%')

                        ->orWhere('title_ar', 'like', '%' . $search . '%')
                        ->orWhere('subtitle_ar', 'like', '%' . $search . '%')
                        ->orWhere('destination_ar', 'like', '%' . $search . '%')
                        ->orWhere('description_ar', 'like', '%' . $search . '%')

                        ->orWhere('title_vi', 'like', '%' . $search . '%')
                        ->orWhere('subtitle_vi', 'like', '%' . $search . '%')
                        ->orWhere('destination_vi', 'like', '%' . $search . '%')
                        ->orWhere('description_vi', 'like', '%' . $search . '%');
                });
            })
            ->when($serviceId, fn ($query) => $query->where('service_id', $serviceId))
            ->when($status === 'active', fn ($query) => $query->where('is_active', true))
            ->when($status === 'inactive', fn ($query) => $query->where('is_active', false))
            ->when($featured === 'featured', fn ($query) => $query->where('is_featured', true))
            ->when($featured === 'not_featured', fn ($query) => $query->where('is_featured', false))
            ->orderBy('sort_order')
            ->orderBy('title')
            ->paginate(15)
            ->withQueryString();

        return view('admin.packages.index', compact(
            'packages',
            'services',
            'search',
            'serviceId',
            'status',
            'featured'
        ));
    }

    public function create(): View
    {
        $services = Service::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.packages.create', compact('services'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);

        $data['slug'] = $this->generateUniqueSlug($data['title']);
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active', true);

        $this->normalizeListFields($data);

        if ($request->hasFile('image')) {
            $data['image'] = $this->uploadPackageImage($request);
        }

        $package = TourPackage::create($data);

        AdminActionLogger::log(
            'package.created',
            $package,
            'Created package: ' . $package->title,
            ['title' => $package->title]
        );

        return redirect()
            ->route('admin.packages.index')
            ->with('success', 'Package added successfully.');
    }

    public function edit(TourPackage $package): View
    {
        $services = Service::query()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.packages.edit', compact('package', 'services'));
    }

    public function update(Request $request, TourPackage $package): RedirectResponse
    {
        $validated = $this->validatedData($request);

        DB::transaction(function () use ($request, $package, $validated) {
            $lockedPackage = TourPackage::query()
                ->whereKey($package->id)
                ->lockForUpdate()
                ->firstOrFail();

            $data = $validated;

            if ($lockedPackage->title !== $data['title']) {
                $data['slug'] = $this->generateUniqueSlug($data['title'], $lockedPackage->id);
            }

            $data['sort_order'] = $data['sort_order'] ?? 0;
            $data['is_featured'] = $request->boolean('is_featured');
            $data['is_active'] = $request->boolean('is_active');

            $this->normalizeListFields($data);

            if ($request->hasFile('image')) {
                $data['image'] = $this->uploadPackageImage($request);
            }

            $lockedPackage->update($data);

            AdminActionLogger::log(
                'package.updated',
                $lockedPackage,
                'Updated package: ' . $lockedPackage->title,
                ['title' => $lockedPackage->title]
            );
        });

        return redirect()
            ->route('admin.packages.index')
            ->with('success', 'Package updated successfully.');
    }

    public function destroy(TourPackage $package): RedirectResponse
    {
        DB::transaction(function () use ($package) {
            $lockedPackage = TourPackage::query()
                ->whereKey($package->id)
                ->lockForUpdate()
                ->firstOrFail();

            $title = $lockedPackage->title;

            $lockedPackage->delete();

            AdminActionLogger::log(
                'package.deleted',
                $lockedPackage,
                'Deleted package: ' . $title,
                ['title' => $title]
            );
        });

        return redirect()
            ->route('admin.packages.index')
            ->with('success', 'Package deleted successfully.');
    }

    public function toggleActive(TourPackage $package): RedirectResponse
    {
        $package = DB::transaction(function () use ($package) {
            $lockedPackage = TourPackage::query()
                ->whereKey($package->id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedPackage->update([
                'is_active' => ! $lockedPackage->is_active,
            ]);

            AdminActionLogger::log(
                'package.visibility_changed',
                $lockedPackage,
                ($lockedPackage->is_active ? 'Published package: ' : 'Hidden package: ') . $lockedPackage->title,
                ['is_active' => $lockedPackage->is_active]
            );

            return $lockedPackage;
        });

        return back()->with(
            'success',
            $package->is_active ? 'Package published successfully.' : 'Package hidden successfully.'
        );
    }

    public function toggleFeatured(TourPackage $package): RedirectResponse
    {
        $package = DB::transaction(function () use ($package) {
            $lockedPackage = TourPackage::query()
                ->whereKey($package->id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedPackage->update([
                'is_featured' => ! $lockedPackage->is_featured,
            ]);

            AdminActionLogger::log(
                'package.featured_changed',
                $lockedPackage,
                ($lockedPackage->is_featured ? 'Marked package as featured: ' : 'Removed package from featured: ') . $lockedPackage->title,
                ['is_featured' => $lockedPackage->is_featured]
            );

            return $lockedPackage;
        });

        return back()->with(
            'success',
            $package->is_featured ? 'Package marked as featured.' : 'Package removed from featured.'
        );
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'service_id' => ['required', 'exists:services,id'],
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'long_description' => ['nullable', 'string'],
            'duration_days' => ['nullable', 'integer', 'min:1'],
            'destination' => ['nullable', 'string', 'max:255'],
            'price_range' => ['nullable', 'string', 'max:255'],
            'highlights' => ['nullable', 'string'],
            'itinerary' => ['nullable', 'string'],
            'inclusions' => ['nullable', 'string'],
            'exclusions' => ['nullable', 'string'],

            'title_fr' => ['nullable', 'string', 'max:255'],
            'subtitle_fr' => ['nullable', 'string', 'max:255'],
            'description_fr' => ['nullable', 'string'],
            'long_description_fr' => ['nullable', 'string'],
            'destination_fr' => ['nullable', 'string', 'max:255'],
            'highlights_fr' => ['nullable', 'string'],
            'itinerary_fr' => ['nullable', 'string'],
            'inclusions_fr' => ['nullable', 'string'],
            'exclusions_fr' => ['nullable', 'string'],

            'title_ar' => ['nullable', 'string', 'max:255'],
            'subtitle_ar' => ['nullable', 'string', 'max:255'],
            'description_ar' => ['nullable', 'string'],
            'long_description_ar' => ['nullable', 'string'],
            'destination_ar' => ['nullable', 'string', 'max:255'],
            'highlights_ar' => ['nullable', 'string'],
            'itinerary_ar' => ['nullable', 'string'],
            'inclusions_ar' => ['nullable', 'string'],
            'exclusions_ar' => ['nullable', 'string'],

            'title_vi' => ['nullable', 'string', 'max:255'],
            'subtitle_vi' => ['nullable', 'string', 'max:255'],
            'description_vi' => ['nullable', 'string'],
            'long_description_vi' => ['nullable', 'string'],
            'destination_vi' => ['nullable', 'string', 'max:255'],
            'highlights_vi' => ['nullable', 'string'],
            'itinerary_vi' => ['nullable', 'string'],
            'inclusions_vi' => ['nullable', 'string'],
            'exclusions_vi' => ['nullable', 'string'],

            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'mimetypes:image/jpeg,image/png,image/webp',
                'max:2048',
            ],
        ]);
    }

    private function normalizeListFields(array &$data): void
    {
        $listFields = [
            'highlights',
            'itinerary',
            'inclusions',
            'exclusions',

            'highlights_fr',
            'itinerary_fr',
            'inclusions_fr',
            'exclusions_fr',

            'highlights_ar',
            'itinerary_ar',
            'inclusions_ar',
            'exclusions_ar',

            'highlights_vi',
            'itinerary_vi',
            'inclusions_vi',
            'exclusions_vi',
        ];

        foreach ($listFields as $field) {
            if (! empty($data[$field]) && ! str_contains($data[$field], '|')) {
                $data[$field] = collect(preg_split('/\r\n|\r|\n/', $data[$field]))
                    ->map(fn ($item) => trim($item))
                    ->filter()
                    ->implode('|');
            }
        }
    }

    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title) ?: 'package';
        $slug = $baseSlug;
        $counter = 2;

        while (
            TourPackage::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    private function uploadPackageImage(Request $request): string
    {
        $file = $request->file('image');
        $fileName = (string) Str::uuid() . '.' . $file->extension();
        $destinationPath = public_path('images/packages');

        if (! File::exists($destinationPath)) {
            File::makeDirectory($destinationPath, 0755, true);
        }

        $file->move($destinationPath, $fileName);

        return 'images/packages/' . $fileName;
    }
}