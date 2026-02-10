@component(
  'components.forms.base',
  [
    'label'   => $label,
    'style'   => $style,
    'required'=> isset($required) && $required ? 'required' : ''
  ]
)
  @php
    $randomName = rand(10000, 99999);
  @endphp
  <select
    id="{{ $name . '_' . $randomName }}"
    name="{{ $name }}"
    class="form-control {{ $class ?? '' }}"
    {{ isset($multiple) && $multiple ? 'multiple="multiple"' : '' }}
    style="width: 100%;"
    {{ isset($readonly) && $readonly ? 'disabled' : '' }}
    {{ isset($required) && $required ? 'required' : '' }} data-parsley-errors-messages-disabled>
    @if(isset($options))
      @foreach($options as $option)
        <option value="{{ $option['value'] }}" {{ (isset($value) AND $value == $option['value']) ? 'selected' : '' }}>
          {{ $option['label'] ?? $option['value'] }}
        </option>
      @endforeach
    @endif
    @if(isset($selected['selectedID']) AND isset($selected['selectedText']))
      <option value="{{ $selected['selectedID'] }}" selected>{{ $selected['selectedText'] }}</option>
    @endif
  </select>

  @push('javascript')
    @if(isset($ajaxUrl))
      <script type="text/javascript">
        $(document).ready(function () {
          $(`#{{ $name . '_' . $randomName }}`).select2({
            ajax: {
              url: `{{ $ajaxUrl ?? url("dataIcd/getIcd9") }}`,
              dataType: 'json',
              delay: 500,
              data: function (params) {
                return {
                  q: params.term,
                  page: params.page || 1
                };
              },
              processResults: function (data) {
                return {
                  results: data.map(item => ({
                    id: item.id,
                    text: item.text
                  }))
                };
              },
              cache: true
            },
            placeholder: '{{ $placeholder ?? "Pilih Data" }}',
            minimumInputLength: 2,
            allowClear: true
          });

          $(`#{{ $name . '_' . $randomName }}`).val(`{{ $selected['selectedID'] ?? '' }}`).trigger('change');
        });
      </script>
    @endif
  @endpush
@endcomponent
