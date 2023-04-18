<div class="tab-pane fade {{ $tabIndex == 0 ? 'show active' : '' }}" id="area-tab-{{ $tabIndex }}-{{ $riwayatPasien->id }}" role="tabpanel" style="min-height: 300px;">
  <div class="row">
    @php
      if (Auth()->user()->tipe == 'Mahasiswa') {
        $headerTable = array(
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
            'name' => 'Keterangan',
            'align' => 'left'
          ],[
            'name' => 'Harga',
            'align' => 'right'
          ]
        );
      } else if ($riwayatPasien->log_type == "Spesialis") {
        $headerTable = array(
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
            'name' => 'Keterangan',
            'align' => 'left',
            'colspan' => '2'
          ],
          [
            'name' => "<i class='icon-grid'></i>",
            'align' => 'center',
            'colspan' => "2"
          ]
        );
      } else {
        $headerTable = array(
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
            'name' => 'Keterangan',
            'align' => 'left'
          ],[
            'name' => 'Harga',
            'align' => 'right'
          ], [
            'name' => "<i class='icon-grid'></i>",
            'align' => 'center'
          ]
        );
      }
    @endphp
    @include('pages.tindakan.form_tindakan',
      [
        'log_type'        => $riwayatPasien->log_type,
        'riwayatId'       => $riwayatPasien->id,
        'master_tarif_id' => $riwayatPasien->master_unit->tarif_jenis_id,
        'status'          => $status,
        'data'            => $data
      ]
    )
    @include('components.forms.dynamic_table',
      [
        'headerTable' => $headerTable,
        'data' => $dataTindakan,
        'status' => $status
      ]
    )
  </div>
</div>
