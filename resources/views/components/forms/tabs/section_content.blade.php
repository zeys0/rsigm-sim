<div class="col-md-{{ 12 / sizeof($tab) }}">
  @foreach ($column as $formItem)
    @include('components.forms.' . $formItem['type'], [
      'label' => isset($formItem['label']) ? $formItem['label'] : null,
      'name' => isset($formItem['name']) ? $formItem['name'] : null,
      'placeholder' => isset($formItem['placeholder']) ? $formItem['placeholder'] : null,
      'value' => isset($formItem['name']) ? $data[$formItem['name']] : $data,
      'readonly' => isset($formItem['readonly']) ? $formItem['readonly'] : false,
      'options' => isset($formItem['options']) ? $formItem['options'] : null,
      'unit' => isset($formItem['unit']) ? $formItem['unit'] : null,
      'checkboxEtcName' => isset($formItem['checkboxEtcName']) ? $formItem['checkboxEtcName'] : null,
    ])
  @endforeach
</div>
