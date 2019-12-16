@component('components.base_form_kunjungan', ['title' => 'Oral Screening - ' . $data['tipe_pasien'] , 'riwayatPasien' => $riwayatPasien, 'data' => $data ])
  <form id="form-{{$riwayatPasien->id}}" method="POST" action="{{ url('oralScreening/update') }}"
    enctype="multipart/form-data">
    {{ csrf_field() }} {{ method_field('POST') }}
    <input type="hidden" id="oral_screening_id" name="oral_screening_id" value="{{ $data['id'] }}" />
    @include('components.forms.tab', ['form' => $form, 'data' => $data])
    @if($riwayatPasien->log_pendaftaran_id==$data['log_pendaftaran_id'] && $data['status'] !== 'Done')
      @include('components.forms.action', [
        'riwayatId' => $riwayatPasien->id,
        'unit' => 'Oral Screening',
        'pasienName' => $data['pasien']['nama']
      ])
    @endif
  </form>
@endcomponent
