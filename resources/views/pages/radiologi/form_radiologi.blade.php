<div class="row mt--2">
    <div class="col-md-12">
        <div class="card" style="margin-top: 30px;">
            <div class="card-body">
                <form id="form_pendaftaran" method="POST" action="{{ url('radiologi/update') }}"
                    enctype="multipart/form-data">
                    {{ csrf_field() }} {{ method_field('POST') }}
                    <input type="hidden" id="radiologi_id" name="radiologi_id" value="{{ $data['id'] }}" />

                    @include('components.forms.tab', ['form' => $form, 'data' => $data])
                    @include('components.forms.action')
                </form>
            </div>
        </div>
    </div>
</div>
