@component(
  'components.forms.base',
  [
    'label'  => $label,
    'style'   => $style,
    'required'=> isset($required) && $required ? 'required' : ''
  ]
)
  <input
    type="hidden"
    id="{{ $name }}"
    name="{{ $name }}"
    value="{{ isset($readonly) && $readonly && $value == '' ? '-' : $value }}"
  />
  <input
    type="file"
    id="{{ $name }}"
    name="file_{{ $name }}"
    class="form-control input-full {{ isset($class) ? $class : '' }}"
    value="{{ isset($readonly) && $readonly && $value == '' ? '-' : $value }}"
    placeholder="{{ $placeholder ?? $label }}"
    {{ isset($readonly) && $readonly ? 'readonly' : '' }}
    {{ isset($required) && $required ? 'required' : '' }}
    data-parsley-errors-messages-disabled
  /><br>
  @if(isset($value))
  <a href="{{ $value }}" target="_blank" class="form-control" style="margin-top: 10px; background-color: grey; color: white; font-weight: bold;">
    <i class="fas fa-paperclip" style="padding-right: 5px;"></i> Preview File Klik Disini
  </a>
  @endif
@endcomponent
