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
                <input type="hidden" name="informasi_biaya_tindakan" id="informasi-biaya-tindakan" value="" />
                <input type="hidden" name="dokter_id" id="dokter_id" value="{{ $data['dokter_id'] }}" />
                <div class="form-group">
                    <select name="tindakan_radiologi_id" id="tindakan_radiologi_id" class="form-control select2" style="width: 100%;" onchange="tarifRadiologi()">
                    @foreach($teknikRadiologiList as $tindakanradiologi)
                        <option value="{{ $tindakanradiologi->id }}">{{ $tindakanradiologi->tindakan }}</option>
                    @endforeach
                    </select>
                </div>
            </div>
        </div>
        <div class="row d-flex align-items-center">
            <div class="col-md-4">
                <div class="form-group">
                    <label for="jumlah_tindakan">Jumlah</label>
                </div>
            </div>
            <div class="col-md-8">
                <div class="form-group">
                    <input type="number" id="jumlah-tindakan" name="jumlah" class="form-control"
                        placeholder="Jumlah" min="1" value="1" onkeyup="tarifRadiologi()" onclick="tarifRadiologi()" />
                </div>
            </div>
        </div>
        <div class="row d-flex align-items-center text-right">
            <div class="col-md-12" style="padding-right: 20px;">
                <input type="hidden" name="biaya_tindakan" id="biaya-tindakan" value="" />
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
                            <td>{{ $tindakanList->nama_tindakan }} (*{{ $tindakanList->jumlah }})</td>
                            <td>{{ $tindakanList->nama_tarif_jenis==null ? '' : $tindakanList->nama_tarif_jenis }}</td>
                            <td class="text-right">{{ number_format($tindakanList->total_tarif != 0 ? $tindakanList->total_tarif : $tindakanList->tarif_pembulatan) }}</td>
                            <td>
                                <button class="btn btn-xs btn-danger btn-delete-tindakan-radiologi" data-id="{{ $tindakanList->id }}" type="button" @if($riwayatPasien->log_status == 'Done') disabled @endif><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                        @php 
                            if($tindakanList->total_tarif != 0){
                                $grandTotalTindakanRadiologi += $tindakanList->total_tarif;
                            } else {
                                $grandTotalTindakanRadiologi += $tindakanList->tarif_pembulatan; 
                            }
                        @endphp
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
    $(document).ready(function () {
        $('#tindakan_radiologi_id').val("{{ $teknikRadiologiList[0]->id }}").trigger('change');
    });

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
                        dokter_id: "{{ $data['dokter_id'] }}",
                        tindakan_radiologi_id: $('#tindakan_radiologi_id').val(),
                        informasi_biaya_tindakan: $('#informasi-biaya-tindakan').val(),
                        jumlah: $('#jumlah-tindakan').val(),
                        biaya_tindakan: $('#biaya-tindakan').val(),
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

    function tarifRadiologi()
    {
        let tindakanId = $('#tindakan_radiologi_id').val();
        let jumlah = $('#jumlah-tindakan').val();
        $.ajax({
            url: "{{ url('radiologi/detail_tindakan') }}",
            method: "POST",
            data: {
                id: tindakanId,
            },
            headers: {
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            success: function(data) {
                var biaya = parseInt(jumlah) * parseInt(data.tarif_pembulatan);
                $('#informasi-biaya-tindakan').val(JSON.stringify(data));
                $('#biaya-tindakan').val(biaya);
                $('#detail-tarif-tindakan').html('Rp' + numeral(biaya).format())
            },
            error: function (data) {
                swal({
                    title: 'Tarif tindakan belum disetting!',
                    type: 'warning',
                    icon: 'warning'
                });
                $('#detail-tarif-tindakan').val(0);
                $('#informasi-biaya-tindakan').val('');
                $('#jumlah-tindakan').val(1);
            }
        });
    }
</script>
@endpush

