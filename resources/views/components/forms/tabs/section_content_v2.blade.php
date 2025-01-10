<div class="col-12">
  @foreach ($column as $formItem)
    @include(
      'components.forms.' . ($formItem['type'] ?? 'column_title'),
      [
        'label' => $formItem['label'] ?? null,
        'style' => $formItem['style'] ?? null,
        'name' => $formItem['name'] ?? null,
        'placeholder' => $formItem['placeholder'] ?? null,
        'value' => isset($formItem['name']) ? ($data[$formItem['name']] ?? '') : $data,
        'readonly' => (isset($logRekamMedis) ? ($logRekamMedis['status'] === 'Done' || isset($formItem['readonly']) ? true : false) : false),
        'options' => $formItem['options'] ?? null,
        'unit' => $formItem['unit'] ?? null,
        'checkboxEtcName' => $formItem['checkboxEtcName'] ?? null,
        'multiple' => $formItem['multiple'] ?? null,
        'class' => $formItem['class'] ?? null,
        'width' => $formItem['width'] ?? null,
        'height' => $formItem['height'] ?? null,
        'image' => $formItem['image'] ?? null,
        'required' => isset($formItem['required']) ? true : false,
        'items' => $formItem['items'] ?? null,
        'src' => $formItem['src'] ?? null,
        'notAllowed' => $formItem['notAllowed'] ?? null,
        'url' => $formItem['url'] ?? null,
        'data' => $data,
        'info' => $formItem['information'] ?? null
      ]
    )
  @endforeach
</div>
