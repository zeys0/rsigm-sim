<div class="col-md-{{ 12 / sizeof($tab) }}">
  @foreach ($column as $formItem)
    @include('components.forms.' . $formItem['type'], [
      'label' => isset($formItem['label']) ? $formItem['label'] : null,
      'name' => isset($formItem['name']) ? $formItem['name'] : [],
      'placeholder' => isset($formItem['placeholder']) ? $formItem['placeholder'] : null,
      'value' => isset($formItem['value']) ? $formItem['value'] : null,
      'readonly' => isset($formItem['readonly']) ? $formItem['readonly'] : false,
      'options' => isset($formItem['options']) ? $formItem['options'] : null,
    ])
  @endforeach
</div>
