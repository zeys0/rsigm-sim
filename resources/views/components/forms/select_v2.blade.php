
<select
  id="{{ $name }}"
  name="{{ $name }}"
  class="form-control {{ $class ?? '' }}"
  {{ isset($multiple) ? 'multiple="multiple"' : '' }}
  style="width: 100%;"
  {{ isset($readonly) && $readonly ? 'disabled' : '' }} data-parsley-errors-messages-disabled>
  <option value="">Select an options</option>
    @foreach($options as $option)
      <option
        value="{{ $option['value'] }}"
        {{ $value == $option['value'] ? 'selected' : '' }}
      >{{ $option['label'] ?? $option['value'] }}</option>
    @endforeach
</select>

