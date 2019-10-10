<div class="row mt--2">
    <div class="col-md-12">
        <div class="card full-height">
            <div class="card-body">
                <form id="form_pendaftaran" method="POST" action="{{ url('radiologi/update') }}">
                    {{ csrf_field() }} {{ method_field('POST') }}
                    <input type="hidden" id="radiologi_id" name="radiologi_id" value="{{ $data['id'] }}" />

                    @include('components.forms.tab', ['form' => $form, 'data' => $data])
                    @include('components.forms.action')
                </form>
            </div>
        </div>
    </div>
</div>

@push('javascript')
    <!-- javascript body here -->

    <script type="text/javascript">
        $('.select2').select2({
            placeholder: {
                text: 'Select an option',
                allowClear: true
            }
        });

        $('.select2').val(null).trigger('change');

        $('#btn-batal').on('click', function () {
            location.reload();
        });
    </script>
@endpush
