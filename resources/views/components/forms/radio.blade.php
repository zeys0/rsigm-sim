@component(
  'components.forms.base',
  [
    'label' => $label,
    'style' => $style,
    'formClass'   => $formClass ?? '',
    'required'=> isset($required) && $required ? 'required' : ''
  ]
)
  <div class="form-check" style="justify-content: left; width: 100%;">
    @foreach($options as $option)
      <label class="form-radio-label" style="cursor: pointer; width: 100%;">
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
          @if(isset($option['show_note']) && isset($option['noted_id']) )
            @if($option['show_note'] === true)
              onclick="$(`#{{ $option['noted_id'] }}`).show();"
            @else
              onclick="$(`#{{ $option['noted_id'] }}`).hide();"
            @endif
          @endif
        />
        <span class="form-radio-sign ml-2">{{ $option['label'] ?? $option['value'] }} {{isset($option['score']) ? " | skor " . $option['score'] : ""}}</span>
        @if(isset($option['input']))
          <input
            type="text"
            name="{{ $option['input']['name'] ?? '' }}"
            placeholder="{{ $option['input']['placeholder'] ?? '' }}"
            class="form-control m-2"
            style="display: inline-block; width: auto; flex: 1;"
            value="{{ $data[$option['input']['name']] ?? '' }}"
          />
        @endif
      </label>
    @endforeach
  </div>
@endcomponent
