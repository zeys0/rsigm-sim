@component('components.forms.base', ['label' => $label])
  <textarea
    id="{{ $name }}"
    name="{{ $name }}"
    rows="5"
    class="form-control input-full"
    placeholder="{{ $placeholder ?? $label }}"
    {{ isset($readonly) && $readonly ? 'readonly' : '' }}
  >{{ $value }}</textarea>
@endcomponent
