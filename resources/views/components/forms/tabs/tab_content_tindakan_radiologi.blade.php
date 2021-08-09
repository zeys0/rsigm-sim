<div class="tab-pane fade {{ $tabIndex == 0 ? 'show active' : '' }}" id="area-tab-{{ $tabIndex }}-{{ $riwayatPasien->id }}" role="tabpanel" style="min-height: 300px;">
    <div class="container">
        <div class="row d-flex align-items-center">
            <div class="col-md-4">
                <div class="form-group">
                    <label for="tindakan_radiologi_id">Tindakan</label>
                </div>
            </div>
            <div class="col-md-8">
                <input type="hidden" name="rad_log_pendaftaran_id" id="rad_log_pendaftaran_id" value="{{ $riwayatPasien->log_pendaftaran_id }}">
                <input type="hidden" name="rad_pasien_id" id="rad_pasien_id" value="{{ $riwayatPasien->pasien_id }}">
                <input type="hidden" name="rad_log_id" id="rad_log_id" value="{{ $riwayatPasien->log_id }}">

                <div class="form-group">
                    <select name="tindakan_radiologi_id" id="tindakan_radiologi_id" class="form-control select2" style="width: 100%;">
                    @foreach($teknikRadiologiList as $tindakanradiologi)
                        <option value="{{ $tindakanradiologi->id }}">{{ $tindakanradiologi->tindakan }}</option>
                    @endforeach
                    </select>
                </div>
            </div>
        </div>
        <div class="row d-flex align-items-center text-right">
            <div class="col-md-12" style="padding-right: 20px;">
                <h4 id="detail-tarif-tindakan" class="mt-2" style="font-weight: bold;">Rp0</h4>
            </div>
        </div>
        <div class="row mt-2">
            <div class="col-md-12">
                <button class="btn btn-success px-4 float-right mr-1" id="btn-simpan-tindakan-radiologi" type="button" @if($riwayatPasien->log_status == 'Done') disabled @endif>Simpan tindakan</button>
            </div>
        </div>
        <div class="row mt-3">
            <div class="col-md-12">
                <table class="table table-striped">
                    <thead>
                        <th style="width: 15px;">No</th>
                        <th>Tindakan</th>
                        <th>Jenis Tarif</th>
                        <th class="text-right">Tarif</th>
                        <th style="width: 20px;" class="text-center"><i class="icon-grid"></i></th>
                    </thead>
                    <tbody>
                        @php $grandTotalTindakanRadiologi = 0 @endphp
                        @forelse($tindakanRadiologiPasien as $tindakanList)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ $tindakanList->nama_tindakan }}</td>
                            <td>{{ $tindakanList->tarifJenis==null ? '' : $tindakanList->tarifJenis->nama_tarif_jenis }}</td>
                            <td class="text-right">{{ number_format($tindakanList->tarif_pembulatan) }}</td>
                            <td>
                                <button class="btn btn-xs btn-danger btn-delete-tindakan-radiologi" data-id="{{ $tindakanList->id }}" type="button" @if($data['teknik_radiologi_id'] == $tindakanList->tindakan_id || $riwayatPasien->log_status == 'Done') disabled @endif><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                        @php $grandTotalTindakanRadiologi += $tindakanList->tarif_pembulatan @endphp
                        @empty
                        <tr>
                            <td colspan="4" class="text-center">Tidak ada data</td>
                        </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <th colspan="3" class="text-center">Grandtotal</th>
                        <th class="text-right">Rp {{ number_format($grandTotalTindakanRadiologi) }}</th>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

@push("javascript")
<script>
    $("#btn-simpan-tindakan-radiologi").on('click', function() {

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
                    data: {
                        rad_log_pendaftaran_id: "{{ $riwayatPasien->log_pendaftaran_id }}",
                        rad_pasien_id: "{{ $riwayatPasien->pasien_id }}",
                        rad_log_id: "{{ $riwayatPasien->log_id }}",
                        tindakan_radiologi_id: $('#tindakan_radiologi_id').val()
                    },
                    headers: {
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    success: function(data) {
                        if (data.status) {
                            swal({
                                title: data.message,
                                text: data.notes,
                                type: "success",
                                icon: "success",
                            }).then((Confirm) => {
                                window.location.reload();
                            })
                        } else {
                            swal({
                                title: data.message,
                                text: data.notes,
                                type: "error",
                                icon: "error",
                            }).then((Confirm) => {
                                window.location.reload();
                            })
                        }
                    }
                });
            }
        })
    })

    $(document).on('click', '.btn-delete-tindakan-radiologi', function() {

        swal({
            title: "Hapus tindakan?",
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
                    text: 'Hapus',
                    className: 'btn btn-danger'
                }
            }
        }).then((Confirm) => {
            if (Confirm) {
                $.ajax({
                    url: "{{ url('radiologi/delete_tindakan') }}",
                    method: "POST",
                    data: {
                        id: $(this).data('id'),
                        pendaftaran_id: "{{ $riwayatPasien->log_pendaftaran_id }}"
                    },
                    headers: {
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    success: function(data) {
                        if (data.status) {
                            swal({
                                title: data.message,
                                text: data.notes,
                                type: "success",
                                icon: "success",
                            }).then((Confirm) => {
                                window.location.reload();
                            })
                        } else {
                            swal({
                                title: data.message,
                                text: data.notes,
                                type: "error",
                                icon: "error",
                            }).then((Confirm) => {
                                window.location.reload();
                            })
                        }
                    }
                });
            }
        })
    })

    $('#tindakan_radiologi_id').on('change', function() {
        $.ajax({
            url: "{{ url('radiologi/detail_tindakan') }}",
            method: "POST",
            data: {
                id: $(this).val(),
            },
            headers: {
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            success: function(data) {
                $('#detail-tarif-tindakan').html('Rp' + numeral(data.tarif_pembulatan).format())
            }
        });
    })
</script>
@endpush
    
