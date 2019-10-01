@component('components.forms.base', ['label' => $label])
  @foreach($options as $option)
    <label class="form-check-label float-left col-12 row">
      <input 
        type="checkbox" 
        id="{{ $option['name'] }}"
        name="{{ $option['name'] }}" 
        class="form-check-input"
        {!! isset($value[$option['name']]) && $value[$option['name']] == 'on' ? 'checked="checked" ' : '' !!}
      />
      <span class="form-check-sign">{{ $option['label'] }}</span>
    </label>
  @endforeach
  @if (isset($checkboxEtcName))
    <input 
      type="text" 
      id="{{ $checkboxEtcName }}"
      name="{{ $checkboxEtcName }}" 
      class="form-control input-full"
      value="{{ $value[$checkboxEtcName] ?? '' }}"
      placeholder="Lainnya"
    />
  @endif
@endcomponent
