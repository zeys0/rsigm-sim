@component('components.forms.base', ['label' => $label])
  <div class="form-check" style="justify-content: left;">
    @foreach($options as $option)
      <label class="form-radio-label">
        <input 
          class="form-radio-input" 
          type="radio" 
          id="{{ $name }}"
          name="{{ $name }}" 
          value="{{ $option['value'] }}"
          {!! $value == $option['value'] ? 'checked="checked"' : '' !!}
          {!! isset($readonly) && $readonly ? 'disabled="disabled""' : '' !!}
        />
        <span class="form-radio-sign"> &nbsp;&nbsp;{{ $option['label'] ?? $option['value'] }}</span>
      </label>
    @endforeach
  </div>
@endcomponent
