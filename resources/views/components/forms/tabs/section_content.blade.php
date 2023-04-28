<div class="col-md-{{ 12 / sizeof($tab) }}">
  @foreach ($column as $formItem)
    @include('components.forms.' . ($formItem['type'] ?? 'column_title'), [
      'label' => $formItem['label'] ?? null,
      'style' => $formItem['style'] ?? null,
      'name' => $formItem['name'] ?? null,
      'placeholder' => $formItem['placeholder'] ?? null,
      'value' => isset($formItem['name']) ? ($data[$formItem['name']] ?? '') : $data,
      'readonly' => $riwayatPasien['status'] === 'Done' || isset($formItem['readonly']) ? true : false,
      'required' => isset($formItem['required']) ? true : false,
      'options' => $formItem['options'] ?? null,
      'unit' => $formItem['unit'] ?? null,
      'checkboxEtcName' => $formItem['checkboxEtcName'] ?? null,
      'multiple' => $formItem['multiple'] ?? null,
      'class' => $formItem['class'] ?? null
    ])
  @endforeach
</div>
