@component(
  'components.forms.base',
  [
    'label' => $label,
    'style' => $style,
    'required'=> isset($required) && $required ? 'required' : ''
  ]
)
  <div class="form-check" style="justify-content: left;">
    @foreach($options as $option)
      <label class="form-radio-label" style="cursor: pointer;">
        <input
          class="form-radio-input"
          type="radio"
          id="{{ $name }}"
          name="{{ $name }}"
          value="{{ isset($option['value']) ? $option['value'] : (isset($option['label']) ? $option['label'] : '') }}"
          {!! ((isset($option['value']) && $value == $option['value']) ||
               (isset($option['label']) && $value == $option['label']))
                ? 'checked="checked"' : '' !!}
          {!! isset($readonly) && $readonly ? 'disabled="disabled"' : '' !!}
          data-parsley-errors-messages-disabled
        />
        <span class="form-radio-sign"> &nbsp;&nbsp;{{ $option['label'] ?? $option['value'] }}</span>
      </label>
    @endforeach
  </div>
@endcomponent
