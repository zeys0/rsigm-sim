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
          {!! ((isset($option['value']) && $value == $option['value']) || (isset($option['label']) && $value == $option['label'])) ? 'checked="checked"' : '' !!}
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
          @if(isset($option['input']['unit']))
            <div class="input-group" style="margin: 2px 0px 2px 8px;">
              <input
                type="text"
                name="{{ $option['input']['name'] ?? '' }}"
                class="form-control"
                placeholder="{{ $option['input']['placeholder'] ?? '' }}"
                value="{{ $data[$option['input']['name']] ?? '' }}"
              />
              <div class="input-group-append">
                <span class="input-group-text">{{ $option['input']['unit'] ?? '' }}</span>
              </div>
            </div>
          @else
            <input
              type="text"
              name="{{ $option['input']['name'] ?? '' }}"
              placeholder="{{ $option['input']['placeholder'] ?? '' }}"
              class="form-control"
              style="width: 100%; margin: 2px 0px 2px 8px;"
              value="{{ $data[$option['input']['name']] ?? '' }}"
            />
          @endif
        @endif
      </label>
    @endforeach
  </div>
@endcomponent
