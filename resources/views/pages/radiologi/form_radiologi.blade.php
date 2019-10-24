@component('components.base_form_kunjungan', ['title' => 'Radiologi', 'riwayatPasien' => $riwayatPasien])
    <form id="form-{{$riwayatPasien->id}}" method="POST" action="{{ url('radiologi/update') }}"
        enctype="multipart/form-data">
        {{ csrf_field() }} {{ method_field('POST') }}
        <input type="hidden" id="radiologi_id" name="radiologi_id" value="{{ $data['id'] }}" />

        @include('components.forms.tab', ['form' => $form, 'data' => $data])
        @include('components.forms.action')
    </form>
@endcomponent
