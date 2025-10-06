@php
    // Configuration
    $extension = 'webp';
    $imageWidth = '96px';
    $imageHeight = '150px';
    $gapSize = '1.5rem';

    // Helper function to generate option data
    $prepareOption = function ($option, $index) use ($name, $extension) {
        $id = $name . '-' . $index;
        $label = $option['label'] ?? ($option['value'] ?? '');
        $value = $option['value'] ?? $label;
        $score = $option['score'] ?? null;

        // Handle image source
        $imgSrc = null;
        if (!empty($option['image'])) {
            $filename = pathinfo($option['image'], PATHINFO_FILENAME);
            $imgSrc = asset('images/' . $filename . '.' . $extension);
        }

        return compact('id', 'label', 'value', 'score', 'imgSrc');
    };
@endphp

@component('components.forms.base', [
    'label' => $label,
    'style' => $style,
    'formClass' => $formClass ?? '',
    'required' => isset($required) && $required ? 'required' : '',
])
    <div class="radio-options-container" style="display: flex; flex-wrap: wrap; gap: {{ $gapSize }};">
        @foreach ($options as $index => $option)
            @php
                $optionData = $prepareOption($option, $index);
                $isSelected = $value == $optionData['value'] || $value == $optionData['label'];
                $isDisabled = isset($readonly) && $readonly;
            @endphp

            <label class="radio-option-item" for="{{ $optionData['id'] }}"
                style="display: flex;
                      flex-direction: column;
                      align-items: center;
                      gap: 0.125rem;
                      cursor: {{ $isDisabled ? 'not-allowed' : 'pointer' }};
                      text-align: center;
                      opacity: {{ $isDisabled ? '0.6' : '1' }};">

                {{-- Option Image --}}
                @if ($optionData['imgSrc'])
                    <div class="radio-option-image">
                        <img src="{{ $optionData['imgSrc'] }}" alt="{{ $optionData['label'] }}"
                            style="width: {{ $imageWidth }};
                                height: {{ $imageHeight }};
                                object-fit: cover;
                                border-radius: 6px;
                                border: 1px solid #e5e7eb;
                                transition: border-color 0.2s ease;" />
                    </div>
                @endif

                {{-- Option Label and Score --}}
                <div class="radio-option-text">
                    <span class="radio-option-label">{{ $optionData['label'] }}</span>
                    @if ($optionData['score'])
                        <span class="radio-option-score"> | skor {{ $optionData['score'] }}</span>
                    @endif
                </div>

                {{-- Radio Input --}}
                <input id="{{ $optionData['id'] }}" class="radio-option-input" type="radio" name="{{ $name }}"
                    value="{{ $optionData['value'] }}" @if ($isSelected) checked="checked" @endif
                    @if ($isDisabled) disabled="disabled" @endif data-parsley-errors-messages-disabled
                    @if ($optionData['score']) data-score="{{ $optionData['score'] }}" @endif
                    style="margin-top: 0.25rem;" />
            </label>
        @endforeach
    </div>
@endcomponent

<style>
    .radio-options-container {
        display: flex;
        flex-wrap: wrap;
        gap: 1.5rem;
    }

    .radio-option-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.125rem;
        cursor: pointer;
        text-align: center;
        transition: opacity 0.2s ease;
    }

    .radio-option-item:hover .radio-option-image img {
        border-color: #3b82f6;
    }

    .radio-option-item input:checked~.radio-option-image img,
    .radio-option-item input:checked+.radio-option-image img {
        border-color: #3b82f6;
        box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.1);
    }

    .radio-option-text {
        font-size: 0.875rem;
        line-height: 1.25rem;
    }

    .radio-option-score {
        color: #6b7280;
        font-size: 0.75rem;
    }

    .radio-option-input {
        margin-top: 0.25rem;
    }

    /* Disabled state */
    .radio-option-item[style*="not-allowed"] {
        opacity: 0.6;
    }
</style>
