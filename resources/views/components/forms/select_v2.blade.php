@if (isset($label))
  @component(
    'components.forms.base',
    [
      'label'   => $label,
      'style'   => $style ?? '',
      'required'=> isset($required) && $required ? 'required' : ''
    ]
  )
@endif
<select
  id="{{ $name }}"
  name="{{ $name }}"
  class="form-control {{ $class ?? '' }}"
  {{ isset($multiple) ? 'multiple="multiple"' : '' }}
  style="width: 100%; height: 42px !important;"
  {{ isset($readonly) && $readonly ? 'disabled' : '' }} data-parsley-errors-messages-disabled>
  <option value="">Select an options</option>
    @foreach($options as $option)
      <option
        value="{{ $option['value'] }}"
        {{ $value == $option['value'] ? 'selected' : '' }}
      >{{ $option['label'] ?? $option['value'] }}</option>
    @endforeach
</select>
@if (isset($label))
  @endcomponent
@endif