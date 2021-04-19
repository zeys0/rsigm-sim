
<div class="tab-pane fade {{ $tabIndex == 0 ? 'show active' : '' }}" id="area-tab-{{ $tabIndex }}-{{ $riwayatPasien->id }}" role="tabpanel" style="min-height: 300px;">
    <div class="container">
        <form id="form-tindakan-radiologi">
            <div class="row d-flex align-items-center">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="tindakan_radiologi_id">Tindakan</label>
                    </div>
                </div>
                <div class="col-md-8">
                    <input type="hidden" name="rad_log_pendaftaran_id" value="{{ $riwayatPasien->log_pendaftaran_id }}">
                    <input type="hidden" name="rad_pasien_id" value="{{ $riwayatPasien->pasien_id }}">
                    <input type="hidden" name="rad_log_id" value="{{ $riwayatPasien->log_id }}">

                    <div class="form-group">
                        <select name="tindakan_radiologi_id" id="tindakan_radiologi_id" class="form-control select2" style="width: 100%;">
                        @foreach($teknikRadiologiList as $tindakanradiologi)
                            <option value="{{ $tindakanradiologi->id }}">{{ $tindakanradiologi->tindakan }}</option>
                        @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-12 mt-2">
                    <button class="btn btn-success px-4 float-right mr-1" id="btn-simpan-tindakan-radiologi" type="button">Simpan tindakan</button>
                </div>
            </div>
        </form>
        <div class="row mt-3">
            <div class="col-md-12">
                <table class="table table-striped">
                    <thead>
                        <th style="width: 15px;">No</th>
                        <th>Tindakan</th>
                        <th>Tarif</th>
                        <th style="width: 20px;">Act</th>
                    </thead>
                    <tfoot>
                        <th colspan="2">Grandtotal</th>
                        <th>Rp</th>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

@push("javascript")
<script>
    $("#btn-simpan-tindakan-radiologi").on('click', function() {
        var data = $('#form-tindakan-radiologi').serialize();
        console.log(data);
        swal({
            title: "Simpan tindakan?",
            type: "info",
            icon: "info",
            showCancelButton: true,
            showLoaderOnConfirm: true,
            buttons: {
                cancel: {
                    visible: true,
                    text: 'Tidak',
                    className: 'btn btn-warning'
                },
                confirm: {
                    text: 'Simpan',
                    className: 'btn btn-success'
                }
            }
        }).then((Confirm) => {
            if (Confirm) {
                $.ajax({
                    url: "{{ url('radiologi/insert_tindakan') }}",
                    method: "POST",
                    data: data,
                    headers: {
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    success: function(data) {
                        if (data.status) {
                            swal({
                                title: data.message,
                                type: "success",
                                icon: "success",
                            }).then((Confirm) => {
                                windows.locaiton.reload();
                            })
                        } else {
                            swal({
                                title: data.message,
                                type: "error",
                                icon: "error",
                            }).then((Confirm) => {
                                windows.locaiton.reload();
                            })
                        }
                    }
                });
            }
        })
    })
</script>
@endpush
    