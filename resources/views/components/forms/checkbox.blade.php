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
