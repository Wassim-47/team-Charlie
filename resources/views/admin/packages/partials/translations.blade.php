@php
    $package = $package ?? null;

    $locales = [
        'fr' => [
            'label' => 'French Translation',
            'hint' => 'Used when the visitor selects French.',
            'dir' => 'ltr',
        ],
        'ar' => [
            'label' => 'Arabic Translation',
            'hint' => 'Used when the visitor selects Arabic.',
            'dir' => 'rtl',
        ],
        'vi' => [
            'label' => 'Vietnamese Translation',
            'hint' => 'Used when the visitor selects Vietnamese.',
            'dir' => 'ltr',
        ],
    ];

    $fields = [
        'title' => [
            'label' => 'Title',
            'type' => 'input',
            'placeholder' => 'Translated package title',
        ],
        'subtitle' => [
            'label' => 'Subtitle',
            'type' => 'input',
            'placeholder' => 'Translated package subtitle',
        ],
        'destination' => [
            'label' => 'Destination',
            'type' => 'input',
            'placeholder' => 'Translated destination',
        ],
        'description' => [
            'label' => 'Short Description',
            'type' => 'textarea',
            'rows' => 3,
            'placeholder' => 'Translated short description',
        ],
        'long_description' => [
            'label' => 'Long Description',
            'type' => 'textarea',
            'rows' => 4,
            'placeholder' => 'Translated long description',
        ],
        'highlights' => [
            'label' => 'Highlights',
            'type' => 'textarea',
            'rows' => 4,
            'placeholder' => 'One item per line, or use | between items.',
        ],
        'itinerary' => [
            'label' => 'Itinerary',
            'type' => 'textarea',
            'rows' => 4,
            'placeholder' => 'One item per line, or use | between items.',
        ],
        'inclusions' => [
            'label' => 'Inclusions',
            'type' => 'textarea',
            'rows' => 4,
            'placeholder' => 'One item per line, or use | between items.',
        ],
        'exclusions' => [
            'label' => 'Exclusions',
            'type' => 'textarea',
            'rows' => 4,
            'placeholder' => 'One item per line, or use | between items.',
        ],
    ];
@endphp

<div class="mt-8 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
    <div class="mb-6">
        <h3 class="text-lg font-black text-gray-900">
            Manual Package Translations
        </h3>

        <p class="mt-1 text-sm text-gray-500">
            These fields are optional. If a translation is empty, the website will use the English/default text.
        </p>
    </div>

    <div class="space-y-8">
        @foreach ($locales as $locale => $localeInfo)
            <div class="rounded-2xl border border-gray-100 bg-gray-50 p-5">
    <div class="mb-5">
        <h4 class="font-black text-gray-900">
            {{ $localeInfo['label'] }}
        </h4>

        <p class="text-sm text-gray-500">
            {{ $localeInfo['hint'] }}
        </p>
    </div>

    <div class="grid gap-5 md:grid-cols-2">
                    @foreach ($fields as $baseField => $fieldInfo)
                        @php
                            $fieldName = $baseField . '_' . $locale;
                            $fieldValue = old($fieldName, $package ? $package->{$fieldName} : '');
                        @endphp

                        <div class="{{ in_array($baseField, ['description', 'long_description', 'highlights', 'itinerary', 'inclusions', 'exclusions']) ? 'md:col-span-2' : '' }}">
                            <label class="block text-sm font-bold text-gray-700">
                                {{ $fieldInfo['label'] }}
                            </label>

                            @if ($fieldInfo['type'] === 'input')
                                <input
                                    type="text"
                                    name="{{ $fieldName }}"
                                    value="{{ $fieldValue }}"
                                    dir="{{ $localeInfo['dir'] }}"
                                    placeholder="{{ $fieldInfo['placeholder'] }}"
                                    class="mt-1 w-full rounded-lg border-gray-300 shadow-sm focus:border-yellow-500 focus:ring-yellow-500"
                                >
                            @else
                                <textarea
                                    name="{{ $fieldName }}"
                                    rows="{{ $fieldInfo['rows'] }}"
                                    dir="{{ $localeInfo['dir'] }}"
                                    placeholder="{{ $fieldInfo['placeholder'] }}"
                                    class="mt-1 w-full rounded-lg border-gray-300 shadow-sm focus:border-yellow-500 focus:ring-yellow-500"
                                >{{ $fieldValue }}</textarea>
                            @endif

                            @error($fieldName)
                                <p class="mt-1 text-sm font-semibold text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</div>