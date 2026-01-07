@if(!empty($label) || $label != '')
  @component(
    'components.forms.base',
    [
      'label' => $label,
      'style' => $style,
      'formClass' => $formClass ?? '',
      'required'=> isset($required) && $required ? 'required' : ''
    ]
  )
    @foreach($options as $option)
      @php
        $customStyle = (isset($option['style']) ? $option['style'] : '');
      @endphp
      <label class="form-check-label float-left col-12 row" style="{{ $customStyle }}">
        <input
          @if(isset($notAllowed) && $notAllowed != null && in_array(Auth()->user()->tipe, $notAllowed))
          disabled
          @endif
          type="checkbox"
          id="{{ $option['name'] }}"
          name="{{ $option['name'] }}"
          class="form-check-input"
          {!! isset($value[$option['name']]) && $value[$option['name']] == 'on' ? 'checked="checked" ' : '' !!}
          @if(isset($option['show_note']) && isset($option['noted_id']))
            @if($option['show_note'] === true)
              onclick="if(this.checked) { $(`#{{ $option['noted_id'] }}`).show(); } else { $(`#{{ $option['noted_id'] }}`).hide(); }"
            @else
              onclick="if(this.checked) { $(`#{{ $option['noted_id'] }}`).hide(); } else { $(`#{{ $option['noted_id'] }}`).show(); }"
            @endif
          @endif
          data-parsley-errors-messages-disabled
        />
        @if(isset($option['content']))
          @foreach($option['content'] as $content)
            @switch($content['type'])
              @case('text')
                <span class="form-check-sign">{{ $content['label'] }}</span>
                @break

              @case('input')
                @if(isset($content['unit']))
                  <div class="input-group" style="margin: 2px 8px; {{ $content['style'] ?? '' }}">
                    <input
                      type="text"
                      name="{{ $content['name'] ?? '' }}"
                      class="form-control"
                      placeholder="{{ $content['placeholder'] ?? '' }}"
                      value="{{ $data[$content['name']] ?? '' }}"
                    />
                    <div class="input-group-append">
                      <span class="input-group-text">{{ $content['unit'] ?? '' }}</span>
                    </div>
                  </div>
                @else
                  <input
                    type="text"
                    name="{{ $content['name'] ?? '' }}"
                    placeholder="{{ $content['placeholder'] ?? '' }}"
                    class="form-control"
                    style="margin: 2px 8px; {{ $content['style'] ?? '' }}"
                    value="{{ $data[$content['name']] ?? '' }}"
                  />
                @endif
                @break

              @default
              <span class="form-check-sign">{{ $option['label'] }}</span>
            @endswitch
          @endforeach
        @else
          <span class="form-check-sign">{{ $option['label'] }}</span>
        @endif
      </label>
    @endforeach
    @if (isset($checkboxEtcName))
      <input
        @if(isset($notAllowed) && $notAllowed != null && in_array(Auth()->user()->tipe, $notAllowed))
        disabled
        @endif
        type="text"
        id="{{ $checkboxEtcName }}"
        name="{{ $checkboxEtcName }}"
        class="form-control input-full"
        value="{{ $value[$checkboxEtcName] ?? '' }}"
        placeholder="Lainnya"
        data-parsley-errors-messages-disabled
      />
    @endif
  @endcomponent
@else
  <div class="form-group form-inline form-check {{ $formClass ?? 'col-12' }}" style="{{ (isset($style) ? $style : '') }}">
    <div class="col-12">
      @foreach($options as $option)
        @php
          $customStyle = (isset($option['style']) ? $option['style'] : '');
        @endphp
        <label class="form-check-label float-left col-12 row" style="{{ $customStyle }}">
          <input
            @if(isset($notAllowed) && $notAllowed != null && in_array(Auth()->user()->tipe, $notAllowed))
            disabled
            @endif
            type="checkbox"
            id="{{ $option['name'] }}"
            name="{{ $option['name'] }}"
            class="form-check-input"
            {!! isset($value[$option['name']]) && $value[$option['name']] == 'on' ? 'checked="checked" ' : '' !!}
            data-parsley-errors-messages-disabled
          />
        <span class="form-check-sign">{{ $option['label'] }}</span>
        </label>
      @endforeach
      @if (isset($checkboxEtcName))
        <input
          @if(isset($notAllowed) && $notAllowed != null && in_array(Auth()->user()->tipe, $notAllowed))
          disabled
          @endif
          type="text"
          id="{{ $checkboxEtcName }}"
          name="{{ $checkboxEtcName }}"
          class="form-control input-full"
          value="{{ $value[$checkboxEtcName] ?? '' }}"
          placeholder="Lainnya"
          data-parsley-errors-messages-disabled
        />
      @endif
    </div>
  </div>
@endif
