<div class="row">
    <div class="col-md-12">
        <div class="card mt-5">
            <div class="card-header-custom"> Farmasi</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12 ">
                        <div class="tab-content" id="pills-tabContent"
                            style="border: 1px solid #ebedf2; margin-top: 0px !important; padding-top: 10px !important; padding-bottom: 10px !important; box-shadow: 0px 5px 10px 0px rgba(69,65,78,0.1)">
                            <div class="tab-pane fade show active" id="area-tab-1-xx1" role="tabpanel" style="min-height: 300px;">
                                <div class="card-body">
                                    @if(count($dataObat)== 0)
                                        <span style="font-size:18px; font-weight:bold">Belum ada data</span> <hr>
                                    @else
                                        <form id="farmasi-form" method="POST" action="">
                                        {{ csrf_field() }} {{ method_field('POST') }}
                                        @if(isset($dataSpesialis))
                                            <span style="font-size: 20px;">{{$dataSpesialis['nama']}}<b></b></span>
                                            <hr class="mb-3" style="margin-top: -1px;">
                                        @endif
                                            <div class="table-responsive mb-3">
                                                <table class="table table-striped table-bordered" id="tabel-data-farmasi-{{$riwayatPasien->id}}">
                                                    <thead style="text-align: center;">
                                                        <th style="width: 20px;">No</th>
                                                        <th style="width: 250px;">Nama Obat</th>
                                                        <th>Dosis</th>
                                                        <th>Jumlah</th>
                                                        <th>Satuan</th>
                                                        <th>ETiket</th>
                                                        <th>Keterangan</th>
                                                        <th>Harga Jual</th>
                                                        <th>Total</th>
                                                    </thead>
                                                    <tbody>
                                                        @php
                                                            $total = array() ;
                                                            $TotalObat = 0;
                                                        @endphp
                                                        @foreach($dataObat as $farmasi)
                                                        <tr>
                                                          @php
                                                            $total[] = $farmasi->harga_jual *  $farmasi->jumlah;
                                                            $TotalObat ++ ;
                                                          @endphp
                                                          <input type="hidden" name="id[]" value="{{ $farmasi->id}}">
                                                          <input type="hidden" name="riwayatPasienId" value="{{ $riwayatPasien->id }}">
                                                          <input type="hidden" name="log_farmasi_id" value="{{ $logFarmasi->id}}">
                                                          <input type="hidden" name="old_obat_id[]" value="{{ $farmasi->obat_id}}">
                                                          <td>
                                                            <input type="text" class="form-control input-table" disabled value="{{ $loop->iteration }}">
                                                          </td>
                                                          <td>
                                                            <select name="obat_id[]" class="form-control select2obat" style="width: 100%;" @if($riwayatPasien->log_status == 'Done') disabled='disabled' @endif>
                                                              <option value="{{ $farmasi->obat_id }}" selected='selected'>{{ $farmasi->nama_obat }}</option>
                                                            </select>
                                                          </td>
                                                          <td>
                                                            <input type="text" min="0" class="form-control  rupiah" name="dosis[]" value="{{ $farmasi->dosis }}" @if($riwayatPasien->log_status == 'Done') disabled='disabled' @endif>
                                                          </td>
                                                          <td>
                                                            <input type="text" min="0" class="form-control  rupiah" name="jumlah[]" id="jumlah-{{$farmasi->id}}" value="{{ number_format($farmasi->jumlah) }}" @if($riwayatPasien->log_status == 'Done') disabled='disabled' @endif>
                                                          </td>
                                                          <input type="hidden" name="cara_pemberian[]" value="{{ $farmasi->cara_pemberian }}" @if($riwayatPasien->log_status == 'Done') disabled='disabled' @endif>
                                                          <input type="hidden" name="waktu_pemberian[]" value="{{ $farmasi->waktu_pemberian }}" @if($riwayatPasien->log_status == 'Done') disabled='disabled' @endif>
                                                          <input type="hidden" name="satuan_id[]" value="{{ $farmasi->satuan_id }}">
                                                          <td>
                                                            <input type="text" class="form-control " name="nama_satuan[]" value="{{ $farmasi->nama_satuan }}" @if($riwayatPasien->log_status == 'Done') disabled='disabled' @endif>
                                                          </td>
                                                          <td>
                                                            <input type="text" class="form-control " name="etiket[]" value="{{ $farmasi->etiket }}" @if($riwayatPasien->log_status == 'Done') disabled='disabled' @endif>
                                                          </td>
                                                          <td>
                                                            <input type="text" class="form-control " name="keterangan[]" value="{{ $farmasi->keterangan }}" @if($riwayatPasien->log_status == 'Done') disabled='disabled' @endif>
                                                          </td>
                                                          <td>
                                                            <input type="text" min= "0" class="form-control  rupiah" name="harga[]" id="harga-{{$farmasi->id}}" value="{{ number_format($farmasi->harga_jual) }}" @if($riwayatPasien->log_status == 'Done') disabled='disabled' @endif>
                                                          </td>
                                                          <td>
                                                            <input type="text" class="form-control  rupiah" name="total[]" id="total-{{$farmasi->id}}" readonly value="{{ number_format($farmasi->harga_jual * $farmasi->jumlah)}}">
                                                          </td>
                                                        </tr>
                                                        @endforeach
                                                        <tr>
                                                            <input type="hidden" name="totalObat" value="{{ $TotalObat }}">
                                                            <td colspan="8" style="text-align: right; font-weight: bold; font-size: 18px;">Total :</td>
                                                            <td style="text-align: right; font-weight: bold; font-size: 18px;">
                                                                <input id="subTotal" type="text" disabled class="form-control rupiah" value="{{ number_format(array_sum($total)) }}">
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </form>
                                        <div class="row">
                                            <div class="col-md-6">
                                              <a class="btn btn-info btn-border float-center" href="{{ url('/spesialis/cetakResep') }}/{{ $riwayatPasien->log_pendaftaran_id }}" target="_blank">Cetak Resep</a>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group row">
                                                    <label for="billingGrandTotal" class="col-sm-4 col-form-label">Grand Total (Rp)</label>
                                                    <div class="col-sm-8">
                                                        <input type="text" name="billingGrandtotal" min ="0" class="form-control rupiah" id="farmasiGrandTotal" readonly
                                                            value="{{ number_format(array_sum($total)) }}">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @if($riwayatPasien->log_status != 'Done')
                                        <div class="row" id="action-btn-farmasi">
                                            <div class="col-md-12 mt-4">
                                                <div class="form-group form-inline" style="margin-top: 20px; justify-content: space-between;">
                                                    <div>
                                                        <a href="{{ url('pendaftaran') }}" class="btn btn-lg btn-warning text-white btn-batal-farmasi">Batal</a>
                                                        <button class="btn btn-secondary btn-lg" type="button" id="btn-simpan-farmasi">Simpan</button>
                                                    </div>
                                                    <button class="btn btn-success btn-lg float-right" type="button" id="btn-finalisasi-farmasi">Finalisasi</button>
                                                </div>
                                            </div>
                                        </div>
                                        @endif
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 col-12">
                        <div class="dropdown-divider"></div>
                        <div class="row">
                            <div class="col-md-6 col-12">
                                <b>Rujukan Dari</b>
                                <table>
                                    @if($riwayatPasien->rujukan_ke<>null)
                                        <tr>
                                            <td>Poli/Unit</td>
                                            <td>:</td>
                                            <td>{{ $riwayatPasien->rujukan_ke->riwayat_pasien_asal->log_type }}</td>
                                        </tr>
                                        <tr>
                                            <td>Keterangan</td>
                                            <td>:</td>
                                            <td>{{ $riwayatPasien->rujukan_ke->description }}</td>
                                        </tr>
                                        @endif
                                </table>
                            </div>
                            <div class="col-md-6 col-12">
                                <b>Rujukan Ke</b>
                                <table>
                                    @if ($riwayatPasien->rujukan_dari<>null)
                                        <tr>
                                            <td>Poli/Unit</td>
                                            <td>:</td>
                                            <td>{{ $riwayatPasien->rujukan_dari->riwayat_pasien_rujukan->log_type }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Keterangan</td>
                                            <td>:</td>
                                            <td>{{ $riwayatPasien->rujukan_dari->description }}</td>
                                        </tr>
                                    @endif
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('javascript')

<script>
    $('#btn-simpan-farmasi').on('click', function() {
        $('#overlay').show();
        var form_data = $('#farmasi-form').serialize() + '&status=Ready';
        $.ajax({
            url: "{{ url('farmasi/simpan') }}",
            type: "POST",
            data: form_data,
            success: function (response) {
                if (response.status) {
                    $('#overlay').hide();
                    swal({
                        title: response.message,
                        type: 'success',
                        icon: 'success'
                    }).then((Confirm) => {
                        location.reload();
                    });
                } else {
                    $('#overlay').hide();
                    swal({
                        title: response.message,
                        type: 'error',
                        icon: 'error'
                    });
                    location.reload();
                }
            }
        })
    })

    $('#btn-finalisasi-farmasi').on('click', function () {
        swal({
            title: "Apakah Anda yakin finalisasi data?",
            text: "Data yang sudah terfinalisasi sudah tidak bisa diedit lagi",
            icon: "warning",
            type: "warning",
            showCancelButton: true,
            showLoaderOnConfirm: true,
            buttons: {
                cancel: {
                    visible: true,
                    text: 'Batal',
                    className: 'btn btn-warning'
                },
                confirm: {
                    text: 'Finalisasi',
                    className: 'btn btn-success'
                }
            }
        }).then((Confirm)=>{
            if(Confirm) {
                $('#overlay').show();
                var form_data = $('#farmasi-form').serialize() + '&status=Done';
                $.ajax({
                    url: "{{ url('farmasi/simpan') }}",
                    type: "POST",
                    data: form_data,
                    success: function (response) {
                        if (response.status) {
                            $('#overlay').hide();
                            swal({
                                title: response.message,
                                type: 'success',
                                icon: 'success'
                            }).then((Confirm) => {
                                location.reload();
                            });
                        } else {
                            $('#overlay').hide();
                            swal({
                                title: response.message,
                                type: 'error',
                                icon: 'error'
                            });
                            location.reload();
                        }
                    }
                })
            }

        })

    });

    @foreach ($dataObat as $obat)

        $('#jumlah-{{ $obat->id }}').on('keyup', function() {
            var harga  = numeral($('#harga-{{ $obat->id }}').val()).value();
            var jumlah = numeral($('#jumlah-{{ $obat->id }}').val()).value();
            var total  = (harga * jumlah );
            var hargaRibuan = numeral(total).format('0,0');
            $('#total-{{ $obat->id }}').val(hargaRibuan);
            changeTotal();
        });

        $('#harga-{{ $obat->id }}').on('keyup', function() {
            var harga  = numeral($('#harga-{{ $obat->id }}').val()).value();
            var jumlah = numeral($('#jumlah-{{ $obat->id }}').val()).value();
            console.log(harga);
            var total  = (harga * jumlah );
            var hargaRibuan = numeral(total).format('0,0');
            console.log(hargaRibuan);
            $('#total-{{ $obat->id }}').val(hargaRibuan);

            changeTotal();
        });
    @endforeach

    function changeTotal (){
        var total = 0;
        @foreach ($dataObat as $obat)
            total += numeral($('#total-{{$obat->id}}').val()).value();
        @endforeach
        total = numeral(total).format('0,0');
        $('#subTotal').val(total);
        $('#farmasiGrandTotal').val(total);
    }

    $(document).ready(function() {
        $('.select2obat').select2();
        render_list_obat();
    })

    function render_list_obat()
    {
        $('.select2obat').select2({
            ajax: {
                url: '{{ url("master/getListObat") }}',
                dataType: 'json',
                delay: 500,
                data: function (params) {
                    return {
                        q: params.term, // search term
                        page: 30
                    };
                },
                processResults: function (data, params) {
                    console.log(data)
                    params.page = params.page || 1;

                    return {
                        results: data,
                        pagination: {
                            more: (params.page * 30) < data.total_count
                        }
                    };
                },
                cache: true
            },
            placeholder: '-- Pilih Obat --',
            minimumInputLength: 0,
            templateResult: formatObat,
            templateSelection: formatRepoSelection
        });

        function formatObat(repo) {
            if (repo.loading) {
                return repo.text;
            }

            var $container = $(
                "<div class='select2-result-repository clearfix'>" +
                "<div class='select2-result-repository__meta'>" +
                "<div class='select2-result-repository__title' style='font-weight: bold;'></div>" +
                "</div>" +
                "</div>" +
                "</div>"
            );

            $container.find(".select2-result-repository__title").text(repo.text);

            return $container;
        }

        function formatRepoSelection(repo) {
            return repo.text || repo.id;
        }
    }

</script>
@endpush
