<div class="tab-pane fade {{ $tabIndex == 0 ? 'show active' : '' }}" id="area-tab-{{ $tabIndex }}" role="tabpanel" style="min-height: 300px;">
  <div class="row">
    @foreach ($section as $column)
      <div class="col-md-6">
        @foreach ($column as $formItem)
          @include('components.forms.' . $formItem['type'], [
            'label' => $formItem['label'],
            'name' => isset($formItem['name']) ? $formItem['name'] : [],
            'placeholder' => isset($formItem['placeholder']) ? $formItem['placeholder'] : null,
            'value' => $formItem['value'],
            'readonly' => isset($formItem['readonly']) ? $formItem['readonly'] : false,
          ])
        @endforeach
      </div>
    @endforeach
  </div>
</div>
