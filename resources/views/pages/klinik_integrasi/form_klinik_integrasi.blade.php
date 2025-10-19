@component(
  'components.base_form_kunjungan',
  [
    'title' => $data['unit'],
    'riwayatPasien' => $riwayatPasien,
    'data' => $data
  ]
)
  <form id="form-{{$riwayatPasien->id}}" method="POST" action="{{ url('klinikIntegrasi/update') }}" enctype="multipart/form-data">
    {{ csrf_field() }} {{ method_field('POST') }}
    <input type="hidden" id="spesialis_id" name="spesialis_id" value="{{ $data['id'] }}" />
    <input type="hidden" id="pasien_id" name="pasien_id" value="{{ $data['pasien']['id'] }}" />
    <input type="hidden" id="log_pendaftaran_id" name="log_pendaftaran_id" value="{{ $data['log_pendaftaran_id'] }}" />
    @include(
      'components.forms.tab',
      [
        'form' => $form,
        'data' => $data,
        'dataTindakan' => $dataTindakan
      ]
    )

    @if($data['status'] !== 'Done')
      @if(!is_object($finalisasi->dokter) || $finalisasi->dokter == null)
        @include('components.forms.action',
          [
            'riwayatId' => $riwayatPasien->id,
            'unit' => $data['unit'],
            'logtype' => $data['log_type'],
            'pasienName' => $data['pasien']['nama'],
            'dokterName' => $finalisasi['data'],
          ]
        )
      @else
        @include('components.forms.action',
          [
            'riwayatId' => $riwayatPasien->id,
            'unit' => $data['unit'],
            'logtype' => $data['log_type'],
            'pasienName' => $data['pasien']['nama'],
            'dokterName' => $finalisasi->dokter->nama ?? '',
          ]
        )
      @endif
    @else
      @if(Auth::user()->users_groups_id == 1)
        @include('components.forms.reactive',
          [
            'riwayatId' => $riwayatPasien->id,
            'unit' => $data['unit'],
            'logtype' => $data['log_type'],
            'pasienName' => $data['pasien']['nama'],
            'dokterName' => $finalisasi->dokter->nama ?? '',
          ]
        )
      @endif
    @endif
  </form>
  @include('components.informasiRujukan',
    [
      'riwayatPasien' => $riwayatPasien,
    ]
  )
@endcomponent
