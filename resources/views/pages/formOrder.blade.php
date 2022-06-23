<div class="row">
  @foreach ($formOrder as $column)
    @include('components.forms.tabs.section_content_v2', [
      'column' => $column,
      'data' => []
    ])
  @endforeach
</div>

