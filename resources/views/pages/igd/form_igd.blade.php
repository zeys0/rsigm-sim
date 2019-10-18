
<div class="row">
    <div class="col-md-12">
        <div class="card full-height">
            <div class="card-body">
                <form id="form_pendaftaran" method="POST" action="{{ url('igd/update') }}">
                    {{ csrf_field() }} {{ method_field('POST') }}
                    <input type="hidden" id="igd_id" name="igd_id" value="{{ $data['id'] }}">

                    @include('components.forms.tab', ['form' => $form, 'data' => $data])
                    @include('components.forms.action')
                </form>
            </div>
        </div>
    </div>
</div>
