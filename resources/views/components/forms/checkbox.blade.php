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
        @if($notAllowed !== null && in_array(Auth()->user()->users_groups->groups_name, $notAllowed))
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
      @if($notAllowed !== null && in_array(Auth()->user()->users_groups->groups_name, $notAllowed))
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
