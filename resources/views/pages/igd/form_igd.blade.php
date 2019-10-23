@component('components.base_form_kunjungan', ['title' => 'IGD', 'riwayatPasien' => $riwayatPasien])
    <form id="form-{{$riwayatPasien->id}}" method="POST" action="{{ url('igd/update') }}">
        {{ csrf_field() }} {{ method_field('POST') }}
        <input type="hidden" id="igd_id" name="igd_id" value="{{ $data['id'] }}">

        @include('components.forms.tab', ['form' => $form, 'data' => $data])
        @include('components.forms.action')
    </form>
@endcomponent
