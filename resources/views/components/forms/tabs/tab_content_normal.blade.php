<div class="tab-pane fade {{ $tabIndex == 0 ? 'show active' : '' }}" id="area-tab-{{ $tabIndex }}-{{ $riwayatPasien->id }}" role="tabpanel" style="min-height: 300px;">
  <div class="row">
    @foreach ($tab as $column)
      @include(
        'components.forms.tabs.section_content',
        [
          'tab' => $tab,
          'column' => $column,
          'data' => $data,
        ]
      )
    @endforeach
  </div>
</div>
