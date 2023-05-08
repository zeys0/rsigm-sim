<div class="col-md-10 col-12">
  <div class="tab-content" id="pills-tabContent" style="border: 1px solid #ebedf2; margin-top: 0px !important; padding-top: 10px !important; padding-bottom: 10px !important; box-shadow: 0px 5px 10px 0px rgba(69,65,78,0.1)">
      @foreach ($form as $tabName => $tab)
        @if ($tab['type'] == 'normal')
          @include('components.forms.tabs.tab_content_normal', [
            'tab' => $tab['content'],
            'tabIndex' => $loop->index,
            'data' => $data,
          ])
        @elseif ($tab['type'] == 'section')
          @include(
            'components.forms.tabs.tab_content_section',
            [
              'tab'       => $tab['content'],
              'tabIndex'  => $loop->index,
              'data'      => $data
            ]
          )
        @elseif ($tab['type'] == 'table')
          @include('components.forms.tabs.tab_content_table', [
            'tab' => $tab['content'],
            'tabIndex' => $loop->index,
            'data' => $data,
            'dataTindakan' => $dataTindakan,
            'status' => $riwayatPasien['status']
          ])
        @elseif ($tab['type'] == 'odontogram')
          @include('components.forms.tabs.tab_content_odontogram', [
            'tab' => $tab['content'],
            'tabIndex' => $loop->index,
            'data' => $dataOdontogram
          ])
        @elseif ($tab['type'] == 'mukosa')
          @include('components.forms.tabs.tab_content_mukosa', [
            'tab' => $tab['content'],
            'tabIndex' => $loop->index,
            'data' => $dataMukosa
          ])
        @elseif ($tab['type'] == 'bahan')
          @include('components.forms.tabs.tab_content_bahan', [
            'tab' => $tab['content'],
            'tabIndex' => $loop->index,
            'data' => $dataBahan
          ])
        @elseif ($tab['type'] == 'resep')
          @include('components.forms.tabs.tab_content_resep', [
            'tab' => $tab['content'],
            'tabIndex' => $loop->index,
            'data' => $dataResep,
            'dataForm' => $data
          ])
        @elseif ($tab['type'] == 'tindakanradiologi')
          @include('components.forms.tabs.tab_content_tindakan_radiologi', [
            'tab' => $tab['content'],
            'tabIndex' => $loop->index,
            'data' => $data
          ])
        @elseif ($tab['type'] == 'catatanoperasispesialis')
          @include('components.forms.tabs.tab_content_catatan_operasi_spesialis', [
            'tab' => $tab['content'],
            'tabIndex' => $loop->index,
            'data' => $data
          ])
        @elseif ($tab['type'] == 'icd')
          @include('components.forms.tabs.tab_content_icd', [
            'tab' => $tab['content'],
            'tabIndex' => $loop->index,
            'data' => $data
          ])
        @endif

      @endforeach
    </div>
</div>

