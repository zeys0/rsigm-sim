@component('components.base_form_kunjungan', ['title' => $data['deskripsi'], 'riwayatPasien' => $riwayatPasien])
    <form id="form-{{$riwayatPasien->id}}" method="POST" action="{{ url('spesialis/update') }}"
        enctype="multipart/form-data">
        {{ csrf_field() }} {{ method_field('POST') }}
        <input type="hidden" id="spesialis_id" name="spesialis_id" value="{{ $data['id'] }}" />
        <input type="hidden" id="pasien_id" name="pasien_id" value="{{ $data['pasien_id'] }}" />
        @include('components.forms.tab', ['form' => $form, 'data' => $data])
        @if($data['status'] !== 'Done')
            @include('components.forms.action', [
                'riwayatId' => $riwayatPasien->id,
                'unit' => $data['unit'],
                'pasienName' => $data['pasien']['nama']
            ])
        @endif
    </form>
@endcomponent
