@component(
  'components.forms.base',
  [
    'label' => $label,
    'style' => $style,
    'formClass' => $formClass ?? '',
    'required'=> isset($required) && $required ? 'required' : ''
  ]
)
  <input
    type="text"
    id="{{ $name }}"
    name="{{ $name }}"
    class="form-control input-full {{ isset($class) ? $class : '' }}"
    value="{{ isset($readonly) && $readonly && $value == '' ? '-' : $value }}"
    placeholder="{{ $placeholder ?? $label }}"
    {{ isset($readonly) && $readonly ? 'readonly' : '' }}
    {{ isset($required) && $required ? 'required' : '' }}
    @if(isset($show) && !$show && $value == '') style="display: none;" @endif
    {{ $properties ?? ""  }}
    data-parsley-errors-messages-disabled
  />
  @if($info != null)
    <span>{!! $info !!}</span>
  @endif
@endcomponent
