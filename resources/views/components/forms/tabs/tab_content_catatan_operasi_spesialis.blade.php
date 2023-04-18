<div class="tab-pane fade {{ $tabIndex == 0 ? 'show active' : '' }}" id="area-tab-{{ $tabIndex }}-{{ $riwayatPasien->id }}" role="tabpanel" style="min-height: 300px;">
    <div class="row">
        <div class="col-md-12">
            <div class="form-group form-inline form-check">
                <label class="col-md-4 col-form-label" style="text-align: left;">Catatan Operasi</label>
                <div class="col-md-8">
                    <label class="form-check-label float-left col-12 row">
                        <input type="checkbox" id="catatan_operasi_check" name="catatan_operasi_check" value="ada" class="form-check-input" @if(isset(json_decode($data['information'])->catatan_operasi_check) && json_decode($data['information'])->catatan_operasi_check == 'ada') checked @endif>
                        <span class="form-check-sign">Tambahkan catatan operasi</span>
                    </label>
                </div>
            </div>
        </div>
    </div>
    <div class="row d-none" id="catatan_operasi_form">
        @foreach($tab as $sub)
        @foreach($sub as $subName => $columnlist)
        <div class="col-md-12 mb-3">
            <div class="form-group form-inline form-check" style="border-bottom: 1px #dcd6d6 solid">
                <label class="col-md-4 col-form-label" style="text-align: right; font-size: 16px !important;">{{ $subName }}</label>
            </div>
        </div>
        @include('components.forms.tabs.section_content', [
        'tab' => $sub,
        'column' => $columnlist,
        'data' => $data,
        ])
        @endforeach
        @endforeach
    </div>
</div>
@push('javascript')
<script>
    $(document).ready(function () {
        check_catatan_operasi();
        
        $('#catatan_operasi_check').on('click', function () {
            check_catatan_operasi();
        })

        function check_catatan_operasi() {
            if($('#catatan_operasi_check').is(':checked')) {
                $('#catatan_operasi_form').removeClass('d-none');
            } else {
                $('#catatan_operasi_form').addClass('d-none');
            }

        }
    })
</script>
@endpush