<div class="row">
    <div class="col-md-12">
        <div class="card" style="margin-top: 30px;">
            <div class="card-header-custom">
                Billing
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="tab-content" id="pills-tabContent"
                            style="border: 1px solid #ebedf2; margin-top: 0px !important; padding-top: 10px !important; padding-bottom: 10px !important; box-shadow: 0px 5px 10px 0px rgba(69,65,78,0.1)">
                            <div class="tab-pane fade show active" id="area-tab-1-xx1" role="tabpanel"
                                style="min-height: 300px;">
                                <div class="card-body">
                                    <form action="" method="post" id="logTindakanForm">
                                        @csrf
                                        <input type="hidden" name="logPendaftaranId" value="{{ $logPendaftaranId }}">
                                        @foreach($dataLog as $log_id => $log_type)
                                        @php
                                        $subTotal[$log_id] = 0;
                                        @endphp
                                        @if(in_array($log_id, $riwayatBillingLogId))
                                        <span style="font-size: 20px;"><b>{{ $log_type }}</b></span>
                                        <hr class="mb-3" style="margin-top: -1px;">
                                        <div class="table-responsive mb-3">
                                            <table class="table table-striped table-bordered">
                                                <thead>
                                                    <th>No</th>
                                                    <th>Kode</th>
                                                    <th>Nama Tindakan</th>
                                                    <th>Jenis Tarif</th>
                                                    <th>Fixed Cost</th>
                                                    <th>Variabel Cost</th>
                                                    <th>Total Cost</th>
                                                    <th>Laba</th>
                                                    <th>Harga Jual</th>
                                                    <th>Jasa Medis</th>
                                                    <th>Tarif</th>
                                                    <th>Pembulatan</th>
                                                </thead>
                                                <tbody>
                                                    @foreach($riwayatBilling as $dataBilling)
                                                    @if($dataBilling->log_id == $log_id)
                                                    <input type="hidden" name="logtindakanid[]"
                                                        value="{{$dataBilling->id}}">
                                                    <input type="hidden" name="logidpasien[]"
                                                        value="{{$dataBilling->log_id}}">
                                                    <tr>
                                                        <td>{{ $loop->iteration }}</td>
                                                        <td>{{ $dataBilling->kode_tindakan }}</td>
                                                        <td>{{ $dataBilling->nama_tindakan }}</td>
                                                        <td>{{ $dataBilling->nama_tarif_jenis }}</td>
                                                        <td>
                                                            <input type="text" min="0"
                                                                class="form-control input-table rupiah"
                                                                name="fixedCost[]" id="fixedCost-{{ $dataBilling->id }}"
                                                                value="{{ number_format($dataBilling->fixed_cost) }}">
                                                        </td>
                                                        <td>
                                                            <input type="text" min="0"
                                                                class="form-control input-table rupiah"
                                                                name="variabelCost[]"
                                                                id="variabelCost-{{ $dataBilling->id }}"
                                                                value="{{ number_format($dataBilling->variable_cost) }}">
                                                        </td>
                                                        <td>
                                                            <input type="text" min="0"
                                                                class="form-control input-table rupiah"
                                                                name="totalCost[]" id="totalCost-{{ $dataBilling->id }}"
                                                                value="{{ number_format($dataBilling->total_cost) }}">
                                                        </td>
                                                        <td>
                                                            <input type="text" min="0"
                                                                class="form-control input-table rupiah" name="laba[]"
                                                                id="laba-{{ $dataBilling->id }}"
                                                                value="{{ number_format($dataBilling->laba) }}">
                                                        </td>
                                                        <td>
                                                            <input type="text" min="0"
                                                                class="form-control input-table rupiah"
                                                                name="hargaJual[]" id="hargaJual-{{ $dataBilling->id }}"
                                                                value="{{ number_format($dataBilling->harga_jual) }}">
                                                        </td>
                                                        <td>
                                                            <input type="text" min="0"
                                                                class="form-control input-table rupiah"
                                                                name="jasaMedis[]" id="jasaMedis-{{ $dataBilling->id }}"
                                                                value="{{ number_format($dataBilling->jasa_medis) }}">
                                                        </td>
                                                        <td>
                                                            <input type="text" min="0"
                                                                class="form-control input-table rupiah"
                                                                id="tarif-{{ $dataBilling->id }}" name="tarif[]"
                                                                value="{{ number_format($dataBilling->tarif) }}">
                                                        </td>
                                                        <td>
                                                            <input type="text" min="0"
                                                                class="form-control input-table rupiah"
                                                                name="tarifPembulatan[]"
                                                                id="tarifPembulatan-{{ $dataBilling->id }}"
                                                                value="{{ number_format($dataBilling->tarif_pembulatan) }}">
                                                        </td>
                                                    </tr>
                                                    @php
                                                    $subTotal[$log_id] += $dataBilling->tarif_pembulatan;
                                                    @endphp
                                                    <input type="hidden" name="subTotalPerLog[]"
                                                        value="{{ $subTotal[$log_id] }}">
                                                    @endif
                                                    @endforeach
                                                    <tr>
                                                        <td colspan="10" class="text-right"><span
                                                                style="font-size: 20px;"><b>Sub Total</b></span></td>
                                                        <td colspan="2" class="text-right">
                                                            <span style="font-size: 20px;"><b>Rp.
                                                                    {{ number_format($subTotal[$log_id]) }}</b>
                                                            </span>
                                                        </td>

                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        @endif
                                        @endforeach
                                        <div class="row">
                                            <div class="col-md-6"></div>
                                            <div class="col-md-6">
                                                <!-- <form action="" method="post" id="billingForm"> -->
                                                <div class="form-group row">
                                                    <label for="billingGrandTotal" class="col-sm-4 col-form-label">Grand
                                                        Total (Rp)</label>
                                                    <div class="col-sm-8">
                                                        <input type="text" class="form-control rupiah"
                                                            id="billingGrandTotal" readonly
                                                            value="{{ array_sum($subTotal) }}">
                                                        <input type="text" name="billingGrandtotal" class="form-control"
                                                            id="billingGrandTotalAsli" hidden
                                                            value="{{ array_sum($subTotal) }}">
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label for="billingSetelahDiskon"
                                                        class="col-sm-4 col-form-label">Setelah Diskon (Rp)</label>
                                                    <div class="col-sm-8">
                                                        <input type="text" class="form-control rupiah"
                                                            id="billingSetelahDiskon" readonly
                                                            value="{{ $logBilling->pembayaran_diskon }}">
                                                        <input type="text" name="billingSetelahDiskon"
                                                            class="form-control" id="billingSetelahDiskonAsli" hidden
                                                            value="{{ $logBilling->pembayaran_diskon }}">
                                                        <!-- <input type="hidden" id="hiddenBillingGrandTotal"
                                                            value="{{ array_sum($subTotal) }}"> -->
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label for="billingDiskon" class="col-sm-4 col-form-label">Diskon
                                                        (Rp)</label>
                                                    <div class="col-sm-8">
                                                        <input type="text" name="billingDiskon"
                                                            class="form-control rupiah" id="billingDiskon" min="0"
                                                            value="0">
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label for="billingBayar" class="col-sm-4 col-form-label">Total
                                                        Bayar (Rp)</label>
                                                    <div class="col-sm-8">
                                                        <input type="text" name="billingBayar"
                                                            class="form-control rupiah" id="billingBayar" min="0"
                                                            value="{{ $logBilling->pembayaran_bersih }}">
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label for="billingKembalian" class="col-sm-4 col-form-label">Total
                                                        Kembalian (Rp)</label>
                                                    <div class="col-sm-8">
                                                        <input type="text" name="billingKembalian"
                                                            class="form-control rupiah" readonly id="billingKembalian"
                                                            min="0" value="0">
                                                    </div>
                                                </div>
                                                <!-- </form> -->
                                            </div>
                                    </form>
                                    <div class="col-md-12 mt-4">
                                        <div class="btn-group float-right">
                                            @if($logBilling->pembayaran_total == 0 && $logBilling->pembayaran_diskon ==
                                            0 &&
                                            $logBilling->pembayaran_bersih == 0)
                                            <a href="{{ url('pendaftaran') }}"
                                                class="btn btn-lg btn-warning text-white">Batal</a>
                                            <button class="btn btn-success btn-lg" type="button"
                                                id="btn-simpan-billing">Simpan</button>
                                            @else
                                            <a type="button" id="btn-cetak-billing"
                                                class="btn btn-info btn-lg text-white"><i class='icon-printer'>
                                                </i>&nbsp;&nbsp;Cetak</a>
                                            @endif
                                        </div>

                                    </div>
                                </div>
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
    function checkAllGrandTotal() {
        var billingGrandTotal = 0;
        @foreach($riwayatBilling as $dataBillingJs)
        billingGrandTotal += numeral($('#tarifPembulatan-{{$dataBillingJs->id}}').val()).value();
        @endforeach
        $('#billingGrandTotal').val(numeral(billingGrandTotal).format('0,0'));
        $('#billingGrandTotalAsli').val(billingGrandTotal);
    }

    function updateGrandTotal() {
        var billingGrandTotal = $('#billingGrandTotalAsli').val();
        var billingDiskon = $('#billingDiskon').val();
        var hasilDiskon = billingGrandTotal - numeral(billingDiskon).value();
        $('#billingDiskon').val(numeral(billingDiskon).format('0,0'));
        $('#billingSetelahDiskon').val(numeral(hasilDiskon).format('0,0'));
        $('#billingSetelahDiskonAsli').val(hasilDiskon);

        var hargaTotal = $('#billingSetelahDiskonAsli').val();
        var bayar = $('#billingBayar').val();
        $('#billingBayar').val(numeral(bayar).format('0,0'));
        var kembalian = numeral(bayar).value() - hargaTotal;
        if (kembalian <= 0) {
            $('#billingKembalian').val(kembalian);
        } else {
            $('#billingKembalian').val(numeral(kembalian).format('0,0'));
        }
    }
    @foreach($riwayatBilling as $dataBillingJs)

    $('#fixedCost-{{$dataBillingJs->id}}').on('keyup', function () {
        $('#totalCost-{{$dataBillingJs->id}}').val(numeral(numeral($('#fixedCost-{{$dataBillingJs->id}}').val())
            .value() + numeral($('#variabelCost-{{$dataBillingJs->id}}')
                .val())
            .value()).format('0,0'));
        $('#hargaJual-{{$dataBillingJs->id}}').val(numeral(numeral($('#totalCost-{{$dataBillingJs->id}}').val())
            .value() +
            numeral($('#laba-{{$dataBillingJs->id}}').val()).value()).format('0,0'));
        $('#tarif-{{$dataBillingJs->id}}').val(numeral(numeral($('#hargaJual-{{$dataBillingJs->id}}').val())
            .value() +
            numeral($('#jasaMedis-{{$dataBillingJs->id}}').val()).value()).format('0,0'));
        var tarif = numeral($('#tarif-{{$dataBillingJs->id}}').val()).value();
        $('#tarifPembulatan-{{$dataBillingJs->id}}').val(numeral(Math.round(tarif)).format('0,0'));
        checkAllGrandTotal();
        updateGrandTotal();
    });

    $('#variabelCost-{{$dataBillingJs->id}}').on('keyup', function () {
        $('#totalCost-{{$dataBillingJs->id}}').val(numeral(numeral($('#fixedCost-{{$dataBillingJs->id}}').val())
            .value() + numeral($('#variabelCost-{{$dataBillingJs->id}}')
                .val())
            .value()).format('0,0'));
        $('#hargaJual-{{$dataBillingJs->id}}').val(numeral(numeral($('#totalCost-{{$dataBillingJs->id}}').val())
            .value() +
            numeral($('#laba-{{$dataBillingJs->id}}').val()).value()).format('0,0'));
        $('#tarif-{{$dataBillingJs->id}}').val(numeral(numeral($('#hargaJual-{{$dataBillingJs->id}}').val())
            .value() +
            numeral($('#jasaMedis-{{$dataBillingJs->id}}').val()).value()).format('0,0'));
        var tarif = numeral($('#tarif-{{$dataBillingJs->id}}').val()).value();
        $('#tarifPembulatan-{{$dataBillingJs->id}}').val(numeral(Math.round(tarif)).format('0,0'));
        checkAllGrandTotal();
        updateGrandTotal();
    });

    $('#laba-{{$dataBillingJs->id}}').on('keyup', function () {
        $('#totalCost-{{$dataBillingJs->id}}').val(numeral(numeral($('#fixedCost-{{$dataBillingJs->id}}').val())
            .value() + numeral($('#variabelCost-{{$dataBillingJs->id}}')
                .val())
            .value()).format('0,0'));
        $('#hargaJual-{{$dataBillingJs->id}}').val(numeral(numeral($('#totalCost-{{$dataBillingJs->id}}').val())
            .value() +
            numeral($('#laba-{{$dataBillingJs->id}}').val()).value()).format('0,0'));
        $('#tarif-{{$dataBillingJs->id}}').val(numeral(numeral($('#hargaJual-{{$dataBillingJs->id}}').val())
            .value() +
            numeral($('#jasaMedis-{{$dataBillingJs->id}}').val()).value()).format('0,0'));
        var tarif = numeral($('#tarif-{{$dataBillingJs->id}}').val()).value();
        $('#tarifPembulatan-{{$dataBillingJs->id}}').val(numeral(Math.round(tarif)).format('0,0'));
        checkAllGrandTotal();
        updateGrandTotal();
    });

    $('#jasaMedis-{{$dataBillingJs->id}}').on('keyup', function () {
        $('#totalCost-{{$dataBillingJs->id}}').val(numeral(numeral($('#fixedCost-{{$dataBillingJs->id}}').val())
            .value() + numeral($('#variabelCost-{{$dataBillingJs->id}}')
                .val())
            .value()).format('0,0'));
        $('#hargaJual-{{$dataBillingJs->id}}').val(numeral(numeral($('#totalCost-{{$dataBillingJs->id}}').val())
            .value() +
            numeral($('#laba-{{$dataBillingJs->id}}').val()).value()).format('0,0'));
        $('#tarif-{{$dataBillingJs->id}}').val(numeral(numeral($('#hargaJual-{{$dataBillingJs->id}}').val())
            .value() +
            numeral($('#jasaMedis-{{$dataBillingJs->id}}').val()).value()).format('0,0'));
        var tarif = numeral($('#tarif-{{$dataBillingJs->id}}').val()).value();
        $('#tarifPembulatan-{{$dataBillingJs->id}}').val(numeral(Math.round(tarif)).format('0,0'));
        checkAllGrandTotal();
        updateGrandTotal();
    });


    @endforeach

</script>

@if($logBilling->pembayaran_total != 0 && $logBilling->pembayaran_diskon != 0 && $logBilling->pembayaran_bersih != 0)
<script>
    $('#logTindakanForm :input').prop('disabled', true);

</script>
<script>
    var dataLogId = $("input[name='logidpasien[]']")
        .map(function () {
            return $(this).val();
        }).get();

    var filterId = dataLogId.filter(function (elem, index, self) {
        return index === self.indexOf(elem);
    });

    filterId = filterId.toString();
    $('#btn-cetak-billing').on('click', function () {

        window.open("{{ url('pendaftaran/billing/cetakPdf?') }}" +
            "dataLogId=" + filterId + "&id=" + "{{ $logPendaftaranId }}" + "&_blank");
    });

</script>
@endif
@endpush
