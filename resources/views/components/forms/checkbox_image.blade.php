@component(
  'components.forms.base',
  [
    'label'   => $label,
    'style'   => $style,
    'required'=> isset($required) && $required ? 'required' : ''
  ]
)
  @foreach($options as $option)
    @php
      $customStyle = (isset($option['style']) ? $option['style'] : '');
    @endphp
    <label class="form-check-label float-left col-12 row" style="{{ $customStyle }}">
      <input
        type="checkbox"
        id="{{ $option['name'] }}"
        name="{{ $option['name'] }}"
        class="form-check-input "
        {!! isset($value[$option['name']]) && $value[$option['name']] == 'on' ? 'checked="checked" ' : '' !!}
      />
    <span class="form-check-sign my-1"><img width="43px" src="{{ asset($option['src']) }}" alt="Gambar gigi"></span>
    </label>
  @endforeach
@endcomponent
