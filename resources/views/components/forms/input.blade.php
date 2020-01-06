@component('components.forms.base', ['label' => $label])
  <input 
    type="text" 
    id="{{ $name }}" 
    name="{{ $name }}"
    class="form-control input-full {{ isset($class) ? $class : '' }}"
    value="{{ isset($readonly) && $readonly && $value == '' ? '-' : $value }}" 
    placeholder="{{ $placeholder ?? $label }}"
    {{ isset($readonly) && $readonly ? 'readonly' : '' }}
  />
@endcomponent
