<div class="row mt--2">
    <div class="col-md-12">
        <div class="card" style="margin-top: 30px;">
            <div class="card-header-custom">
                Radiologi
                <button type="button" data-riwayat_pasien_id="{{$data['id']}}" data-log_type="{{$data['id']}}"
                    class="btn btn-white btn-border btn-round btn-sm float-right" onclick="open_modal(this);">
                    <i class="icon-action-redo"> Rujukan</i>
                </button>
            </div>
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
