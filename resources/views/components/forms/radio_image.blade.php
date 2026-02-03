@component(
  'components.forms.base',
  [
    'label'   => $label,
    'style'   => $style,
    'required'=> isset($required) && $required ? 'required' : ''
  ]
)
  <div class="form-inline" style="width: 100%;">
    @foreach($options as $option)
      @php
        $customStyle = (isset($option['style']) ? $option['style'] : '');
        $width = 100 / count($options);
      @endphp
      <label class="form-check-label text-center row" style="width: {{$width}}%;">
        <span class="form-check-sign">
          <img width="100%" src="{{ asset($option['src']) }}" alt="Gambar gigi">
        </span>
        <div style="width: 100%; text-align: center;">
          <input
            type="radio"
            id="{{ $name }}"
            name="{{ $name }}"
            value="{{ isset($option['value']) ? $option['value'] : (isset($option['label']) ? $option['label'] : '') }}"
            class="form-check-input "
            {!! ((isset($option['value']) && $value == $option['value']) || (isset($option['label']) && $value == $option['label'])) ? 'checked="checked"' : '' !!}
          />
          <br>
          {{ $option['label'] }}
        </div>
      </label>
    @endforeach
  </div>
@endcomponent
