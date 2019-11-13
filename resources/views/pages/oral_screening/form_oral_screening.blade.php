@component('components.base_form_kunjungan', ['title' => 'Oral Screening', 'riwayatPasien' => $riwayatPasien])
  <form id="form-{{$riwayatPasien->id}}" method="POST" action="{{ url('oralScreening/update') }}"
    enctype="multipart/form-data">
    {{ csrf_field() }} {{ method_field('POST') }}
    <input type="hidden" id="oral_screening_id" name="oral_screening_id" value="{{ $data['id'] }}" />

    @include('components.forms.tab', ['form' => $form, 'data' => $data])
    @include('components.forms.action')
  </form>
@endcomponent
