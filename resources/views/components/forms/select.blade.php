@component(
  'components.forms.base',
  [
    'label'   => $label,
    'style'   => $style,
    'required'=> isset($required) && $required ? 'required' : ''
  ]
)
  <select
    id="{{ $name }}"
    name="{{ $name }}"
    class="form-control {{ $class ?? '' }}"
    {{ isset($multiple) && $multiple ? 'multiple="multiple"' : '' }}
    style="width: 100%;"
    {{ isset($readonly) && $readonly ? 'disabled' : '' }}
    {{ isset($required) && $required ? 'required' : '' }} data-parsley-errors-messages-disabled>
    @if($value ?? false)
      <option value="{{ $value }}" selected>{{ $value }}</option>
    @endif
  </select>

  @push('javascript')
    <script type="text/javascript">
      $(document).ready(function() {
        const selectId = '#{{ $name }}';
        const selectedValue = `{{ $value ?? '' }}`;
        const ajaxUrl = `{{ $ajaxUrl ?? url("dataIcd/getIcd9") }}`;
        const placeholder = `{{ $placeholder ?? "Pilih Data" }}`;
        const minimumInputLength = `{{ $minimumInputLength ?? 2 }}`;

        // Cek jika select2 sudah diinisialisasi sebelumnya
        if ($(selectId).hasClass('select2-hidden-accessible')) {
          $(selectId).select2('destroy');
        }

        $(selectId).select2({
          ajax: {
            url: ajaxUrl,
            dataType: 'json',
            type: 'GET',
            delay: 500,
            data: function (params) {
              return {
                q: params.term,
                page: params.page || 30
              };
            },
            processResults: function (data, params) {
              return {
                results: data
              }
            },
            cache: true
          },
          placeholder: placeholder,
          minimumInputLength: minimumInputLength,
          allowClear: true
        });

        // Set value jika ada
        if (selectedValue) {
          console.log('Setting selected value:', selectedValue);
          $(selectId).val(selectedValue).trigger('change');
        }
      });
    </script>
  @endpush
@endcomponent
