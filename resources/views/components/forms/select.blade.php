@component('components.forms.base', ['label' => $label])
  <select
    id="{{ $name }}" 
    name="{{ $name }}"
    class="form-group input-full required select2" 
    {{ isset($multiple) ? 'multiple="multiple"' : '' }}
    style="width: 100%;"
    {{ isset($readonly) && $readonly ? 'disabled' : '' }}>
      @foreach($options as $option)
        <option
          value="{{ $option['value'] }}"
          {{ $value == $option['value'] ? 'selected' : '' }}
        >{{ $option['label'] ?? $option['value'] }}</option>
      @endforeach
  </select>
@endcomponent
