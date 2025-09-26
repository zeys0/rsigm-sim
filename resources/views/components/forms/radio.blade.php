@component(
  'components.forms.base',
  [
    'label' => $label,
    'style' => $style,
    'formClass'   => $formClass ?? '',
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
          data-score="{{ isset($option['score']) ? $option['score'] : '' }}"
          @if(isset($option['show_note']) && $option['show_note'] && isset($option['noted_id']) && $option['noted_id'] != '')
            onclick="show_note(`{{ $option['noted_id'] }}`)"
          @endif
        />
        <span class="form-radio-sign ml-2">{{ $option['label'] ?? $option['value'] }} {{isset($option['score']) ? " | skor " . $option['score'] : ""}}</span>
      </label>
    @endforeach
  </div>

  @push('javascript')
    <script>
      function show_note(id) {
        let element = document.getElementById(id);
        if (element) {
          if (element.style.display === "none") {
            element.style.display = "block";
          } else {
            element.style.display = "none";
          }
        }
      }
    </script>
  @endpush
@endcomponent
