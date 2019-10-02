<div class="tab-content mt-2 mb-3" id="pills-tabContent" style="border: 1px solid #ebedf2; margin-top: -24px !important; padding-top: 30px !important; padding-bottom: 10px !important; box-shadow: 0px 5px 10px 0px rgba(69,65,78,0.1)">
  @foreach ($form as $tabName => $tab)
    @if ($tab['type'] == 'normal')
      @include('components.forms.tabs.tab_content_normal', [
        'tab' => $tab['content'],
        'tabIndex' => $loop->index,
        'data' => $data,
      ])
    @elseif ($tab['type'] == 'section')
      @include('components.forms.tabs.tab_content_section', [
        'tab' => $tab['content'],
        'tabIndex' => $loop->index,
        'data' => $data,
      ])
    @endif
  @endforeach
</div>
