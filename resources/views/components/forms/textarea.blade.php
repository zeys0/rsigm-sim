@component('components.forms.base', ['label' => $label, 'style' => $style])
  <textarea
    id="{{ $name }}"
    name="{{ $name }}"
    rows="5"
    class="form-control input-full"
    placeholder="{{ $placeholder ?? $label }}"
    {{ isset($readonly) && $readonly ? 'readonly' : '' }}
  >{{ $value }}</textarea>
@endcomponent
