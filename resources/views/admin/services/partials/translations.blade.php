@php
    $service = $service ?? null;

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
        'name' => [
            'label' => 'Service Name',
            'type' => 'input',
            'placeholder' => 'Translated service name',
        ],
        'subtitle' => [
            'label' => 'Subtitle',
            'type' => 'input',
            'placeholder' => 'Translated subtitle',
        ],
        'marketing_badge' => [
            'label' => 'Marketing Badge',
            'type' => 'input',
            'placeholder' => 'Example: Premium, Popular, Corporate',
        ],
        'description' => [
            'label' => 'Description',
            'type' => 'textarea',
            'rows' => 4,
            'placeholder' => 'Translated public description',
        ],
        'detailed_description' => [
            'label' => 'Detailed Description',
            'type' => 'textarea',
            'rows' => 5,
            'placeholder' => 'Translated detailed description',
        ],
    ];
@endphp

<div class="mt-8 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
    <div class="mb-6">
        <h3 class="text-lg font-black text-gray-900">
            Manual Service Translations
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
                            $fieldValue = old($fieldName, $service ? $service->{$fieldName} : '');
                        @endphp

                        <div class="{{ in_array($baseField, ['description', 'detailed_description']) ? 'md:col-span-2' : '' }}">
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