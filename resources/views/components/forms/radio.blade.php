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
  $hasOther = false;
  $otherValue = '';
  $valueFoundInOptions = false;
  if (isset($options) && is_array($options)) {
    foreach ($options as $option) {
      if (!empty($option['other'])) {
        $hasOther = true;
      }
      if ((isset($option['value']) && isset($value) && $value == $option['value']) || (isset($option['label']) && isset($value) && $value == $option['label'])) {
        $valueFoundInOptions = true;
      }
    }
  }
  if ($hasOther && !$valueFoundInOptions && !empty($value)) {
    $otherValue = $value;
  }
@endphp
<div class="form-check" style="justify-content: left;">
  @if (isset($options) && is_array($options))
    @foreach($options as $option)
      @php
        $optionLabel = $option['label'] ?? ($option['value'] ?? '');
        $optionValueAttr = isset($option['value']) ? $option['value'] : (isset($option['label']) ? $option['label'] : '');
        $isOtherOption = !empty($option['other']);

        $isChecked = false;
        if (isset($value)) {
          $isChecked = ((isset($option['value']) && $value == $option['value']) ||
            (isset($option['label']) && $value == $option['label']));
        }

        if ($isOtherOption && !empty($otherValue)) {
          $isChecked = true;
        }
      @endphp
      <label class="form-radio-label" style="cursor: pointer;">
        <input class="form-radio-input" type="radio" id="{{ $name }}_{{ $loop->index }}" name="{{ $name }}"
          value="{{ $optionValueAttr }}" {!! $isChecked ? 'checked="checked"' : '' !!} {!! isset($readonly) && $readonly ? 'disabled="disabled"' : '' !!} data-parsley-errors-messages-disabled
          data-score="{{ isset($option['score']) ? $option['score'] : '' }}" @if($isOtherOption) data-other="true"
          @endif />
        <span class="form-radio-sign ml-2">{{ $optionLabel }}
          {{isset($option['score']) ? " | skor " . $option['score'] : ""}}</span>
      </label>
    @endforeach
  @endif
</div>

@if($hasOther)
  <div id="other-container-{{ $name }}" class="mt-2" style="display: none;">
    <input type="text" class="form-control" id="other-input-{{ $name }}" name="{{ $name }}_other"
      placeholder="Sebutkan lainnya..." value="{{ old($name . '_other', $otherValue) }}">
  </div>

  @push('javascript')
    <script>
      $(function () {
        const radioGroupName = "{{ $name }}";
        const $container = $(`#other-container-${radioGroupName}`);

        if (!$container.length || $container.data('initialized')) {
          return;
        }
        $container.data('initialized', true);

        const $radioButtons = $(`input[name="${radioGroupName}"]`);
        const $otherInput = $(`#other-input-${radioGroupName}`);

        const updateView = () => {
          const $checkedRadio = $(`input[name="${radioGroupName}"]:checked`);
          if ($checkedRadio.length && $checkedRadio.data('other') === true) {
            $container.show();
          } else {
            $container.hide();
            $otherInput.val('');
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
