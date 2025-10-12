@component(
  'components.base_form_kunjungan',
  [
    'title' => 'Radiologi',
    'riwayatPasien' => $riwayatPasien,
    'data' => $data
  ]
)
  <form id="form-{{$riwayatPasien->id}}" method="POST" action="{{ url('radiologi/update') }}" enctype="multipart/form-data">
    {{ csrf_field() }} {{ method_field('POST') }}
    <input type="hidden" id="radiologi_id" name="radiologi_id" value="{{ $data['id'] }}" />

    @include(
      'components.forms.tab',
      [
        'form' => $form,
        'data' => $data
      ]
    )

    @if($data['status'] !== 'Done')
      @if(!is_object($finalisasi->dokter) || $finalisasi->dokter == null)
        @include('components.forms.action',
          [
            'riwayatId' => $riwayatPasien->id,
            'unit' => 'Radiologi',
            'pasienName' => $data['pasien']['nama'],
            'dokterName' => $finalisasi['data'],
          ]
        )
      @else
        @include('components.forms.action',
          [
            'riwayatId' => $riwayatPasien->id,
            'unit' => 'Radiologi',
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
            'unit' => 'Radiologi',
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
