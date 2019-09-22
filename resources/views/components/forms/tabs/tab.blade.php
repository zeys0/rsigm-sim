<div class="tab-pane fade {{ $tabIndex == 0 ? 'show active' : '' }}" id="area-tab-{{ $tabIndex }}" role="tabpanel" style="min-height: 300px;">
  <div class="row">
    @foreach ($tab as $column)
      <div class="col-md-{{ 12 / sizeof($tab) }}">
        @foreach ($column as $formItem)
          @include('components.forms.' . $formItem['type'], [
            'label' => $formItem['label'],
            'name' => isset($formItem['name']) ? $formItem['name'] : [],
            'placeholder' => isset($formItem['placeholder']) ? $formItem['placeholder'] : null,
            'value' => $formItem['value'],
            'readonly' => isset($formItem['readonly']) ? $formItem['readonly'] : false,
            'options' => isset($formItem['options']) ? $formItem['options'] : null,
          ])
        @endforeach
      </div>
    @endforeach
  </div>
</div>
