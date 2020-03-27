<div class="tab-pane fade {{ $tabIndex == 0 ? 'show active' : '' }}"
    id="area-tab-{{ $tabIndex }}-{{ $riwayatPasien->id }}" role="tabpanel" style="min-height: 300px;">
    <div class="row">
        @if($riwayatPasien->master_unit->tarif_jenis_id==null)
          {{dd($riwayatPasien->log_type)}}
        @endif
        @include('pages.tindakan.form_tindakan', 
          [
            'log_type' => $riwayatPasien->log_type, 
            'RiwayatId' => $riwayatPasien->id,
            'master_tarif_id' => $riwayatPasien->master_unit->tarif_jenis_id
          ]
        )
        @include('components.forms.dynamic_table', [
        'headerTable' => array(
        [
        'name' => 'Tanggal',
        'align' => 'left',
        'source' => 'created_at',
        'type' => 'date'
        ],[
        'name' => 'Tindakan',
        'align' => 'left'
        ],[
        'name' => 'Tenaga Medis',
        'align' => 'left'
        ],[ 
        'name' => 'Harga',
        'align' => 'right'
        ]
        ),
        'data' => $data
        ])
    </div>
</div>
