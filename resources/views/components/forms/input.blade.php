@component('components.forms.base', ['label' => $label, 'style' => $style])
  <input 
    type="text" 
    id="{{ $name }}" 
    name="{{ $name }}"
    class="form-control input-full {{ isset($class) ? $class : '' }}"
    value="{{ isset($readonly) && $readonly && $value == '' ? '-' : $value }}" 
    placeholder="{{ $placeholder ?? $label }}"
    {{ isset($readonly) && $readonly ? 'readonly' : '' }}
    style="background-color: transparent !important;"
  />
@endcomponent
