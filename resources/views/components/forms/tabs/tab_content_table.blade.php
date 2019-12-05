<div class="tab-pane fade {{ $tabIndex == 0 ? 'show active' : '' }}" id="area-tab-{{ $tabIndex }}-{{ $riwayatPasien->id }}" role="tabpanel" style="min-height: 300px;">
  <div class="row">
    @include('pages.odontogram.form_mukosa', ['log_type' => 'IGD', 'RiwayatId' => $riwayatPasien->id])
    @include('pages.odontogram.form_odontogram', ['log_type' => 'IGD', 'RiwayatId' => $riwayatPasien->id])
    @include('pages.tindakan.form_tindakan', ['log_type' => 'IGD', 'RiwayatId' => $riwayatPasien->id])
    @include('components.forms.tabs.dynamic_table', [
      'headerTable' =>  array(
                          [
                            'name'    => 'Tanggal',
                            'align'   => 'left',
                            'source'  => 'created_at',
                            'type'    => 'date'
                          ],[
                            'name' => 'Tindakan',
                            'align' => 'left'
                          ],[
                            'name' => 'Tenaga Medis',
                            'align' => 'left'
                          ],[
                          'name' => 'Keterangan',
                          'align' => 'left'
                          ]
                        ),
      'data'  => $data
    ])
  </div>
</div>
