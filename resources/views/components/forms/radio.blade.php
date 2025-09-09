@component(
  'components.forms.base',
  [
    'label' => $label,
    'style' => $style,
    'formClass' => $formClass ?? '',
    'required' => isset($required) && $required ? 'required' : ''
  ]
)
@php
  $hasLainnya = false;
  $lainnyaValue = '';
  $valueFoundInOptions = false;
  if (isset($options) && is_array($options)) {
    foreach ($options as $option) {
      $currentOptionLabel = $option['label'] ?? ($option['value'] ?? '');
      if (strtolower($currentOptionLabel) === 'lainnya') {
        $hasLainnya = true;
      }
      if ((isset($option['value']) && isset($value) && $value == $option['value']) || (isset($option['label']) && isset($value) && $value == $option['label'])) {
        $valueFoundInOptions = true;
      }
    }
  }
  if ($hasLainnya && !$valueFoundInOptions && !empty($value)) {
    $lainnyaValue = $value;
  }
@endphp
<div class="form-check" style="justify-content: left;">
  @if (isset($options) && is_array($options))
    @foreach($options as $option)
      @php
        $optionLabel = $option['label'] ?? ($option['value'] ?? '');
        $optionValueAttr = isset($option['value']) ? $option['value'] : (isset($option['label']) ? $option['label'] : '');
        $isLainnyaOption = strtolower($optionLabel) === 'lainnya';

        $isChecked = false;
        if (isset($value)) {
          $isChecked = ((isset($option['value']) && $value == $option['value']) ||
            (isset($option['label']) && $value == $option['label']));
        }

        if ($isLainnyaOption && !empty($lainnyaValue)) {
          $isChecked = true;
        }
      @endphp
      <label class="form-radio-label" style="cursor: pointer;">
        <input class="form-radio-input" type="radio" id="{{ $name }}_{{ $loop->index }}" name="{{ $name }}"
          value="{{ $optionValueAttr }}" {!! $isChecked ? 'checked="checked"' : '' !!} {!! isset($readonly) && $readonly ? 'disabled="disabled"' : '' !!} data-parsley-errors-messages-disabled
          data-score="{{ isset($option['score']) ? $option['score'] : '' }}" @if($isLainnyaOption) data-lainnya="true"
          @endif />
        <span class="form-radio-sign ml-2">{{ $optionLabel }}
          {{isset($option['score']) ? " | skor " . $option['score'] : ""}}</span>
      </label>
    @endforeach
  @endif
</div>

@if($hasLainnya)
  <div id="lainnya-container-{{ $name }}" class="mt-2" style="display: none;">
    <input type="text" class="form-control" id="lainnya-input-{{ $name }}" name="{{ $name }}_lainnya"
      placeholder="Sebutkan lainnya..." value="{{ old($name . '_lainnya', $lainnyaValue) }}">
  </div>

  @push('javascript')
    <script>
      $(function () {
        const radioGroupName = "{{ $name }}";
        const $container = $(`#lainnya-container-${radioGroupName}`);

        if (!$container.length || $container.data('initialized')) {
          return;
        }
        $container.data('initialized', true);

        const $radioButtons = $(`input[name="${radioGroupName}"]`);
        const $lainnyaInput = $(`#lainnya-input-${radioGroupName}`);

        const updateView = () => {
          const $checkedRadio = $(`input[name="${radioGroupName}"]:checked`);
          if ($checkedRadio.length && $checkedRadio.data('lainnya') === true) {
            $container.show();
          } else {
            $container.hide();
            $lainnyaInput.val('');
          }
        };

        $radioButtons.on('change', updateView);

        // Initial view update
        updateView();
      });
    </script>
  @endpush
@endif
@endcomponent
