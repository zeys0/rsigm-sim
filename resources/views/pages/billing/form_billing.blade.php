<div class="row">
    <div class="col-md-12">
        <div class="card" style="margin-top: 30px;">
            <div class="card-header-custom">
                Billing
                <a href="{{ url('rujukanEksternal/add/' . $riwayatPasien->log_pendaftaran_id) }}"
                    data-riwayat_pasien_id="{{$riwayatPasien->id}}"
                    data-log-pendaftaran-id="{{$riwayatPasien->log_pendaftaran_id}}"
                    class="btn btn-white btn-border btn-round btn-sm float-right mr-1">
                    <i class="fas fa-paper-plane"> Rujukan Eksternal</i>
                </a>
                <button type="button" data-riwayat_pasien_id="{{$riwayatPasien->id}}"
                    data-log_type="{{$riwayatPasien->log_type}}"
                    class="btn btn-white btn-border btn-round btn-sm float-right" onclick="open_modal(this);">
                    <i class="icon-action-redo"> Rujukan</i>
                </button>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- <div class="col-md-2 col-12">
                        <ul class="nav flex-column nav-pills nav-secondary" id="pills-tab" role="tablist"
                            aria-orientation="vertical">
                            <li class="nav-item" style="background-color: white;">
                                <a class="nav-link active" id="btn-tab-1-xx1" data-toggle="pill" href="#area-tab-1-xx1"
                                    role="tab" style="text-align: left; padding-left: 5px;">
                                    1. Sub menu
                                </a>
                            </li>
                        </ul>
                    </div> -->
                    <div class="col-md-12">
                        <div class="tab-content" id="pills-tabContent"
                            style="border: 1px solid #ebedf2; margin-top: 0px !important; padding-top: 10px !important; padding-bottom: 10px !important; box-shadow: 0px 5px 10px 0px rgba(69,65,78,0.1)">
                            <div class="tab-pane fade show active" id="area-tab-1-xx1" role="tabpanel"
                                style="min-height: 300px;">
                                <div class="card-body">
                                    <!-- <form id="form-farmasi" method="POST" action="">
                                        {{ csrf_field() }} {{ method_field('POST') }}
                                    </form> -->
                                    <form action="" method="post" id="logTindakanForm">
                                        @csrf
                                        @foreach($dataLog as $log_id => $log_type)
                                        @php
                                        $subTotal[$log_id] = 0;
                                        @endphp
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
                                                    <tr>
                                                        <td>{{ $loop->iteration }}</td>
                                                        <td>{{ $dataBilling->kode_tindakan }}</td>
                                                        <td>{{ $dataBilling->nama_tindakan }}</td>
                                                        <td>{{ $dataBilling->nama_tarif_jenis }}</td>
                                                        <td>
                                                            <input type="number" min="0" class="form-control"
                                                                name="fixedCost[]"
                                                                value="{{ $dataBilling->fixed_cost }}">
                                                        </td>
                                                        <td>
                                                            <input type="number" min="0" class="form-control"
                                                                name="variabelCost[]"
                                                                value="{{ $dataBilling->variable_cost }}">
                                                        </td>
                                                        <td>
                                                            <input type="number" min="0" class="form-control"
                                                                name="totalCost[]"
                                                                value="{{ $dataBilling->total_cost }}">
                                                        </td>
                                                        <td>
                                                            <input type="number" min="0" class="form-control"
                                                                name="laba[]" value="{{ $dataBilling->laba }}">
                                                        </td>
                                                        <td>
                                                            <input type="number" min="0" class="form-control"
                                                                name="hargaJual[]"
                                                                value="{{ $dataBilling->harga_jual }}">
                                                        </td>
                                                        <td>
                                                            <input type="number" min="0" class="form-control"
                                                                name="jasaMedis[]"
                                                                value="{{ $dataBilling->jasa_medis }}">
                                                        </td>
                                                        <td>
                                                            <input type="number" min="0" class="form-control"
                                                                name="tarif[]" value="{{ $dataBilling->tarif }}">
                                                        </td>
                                                        <td>
                                                            <input type="number" min="0" class="form-control"
                                                                name="tarifPembulatan[]"
                                                                value="{{ $dataBilling->tarif_pembulatan }}">
                                                        </td>
                                                    </tr>
                                                    @php
                                                    $subTotal[$log_id] += $dataBilling->tarif_pembulatan;
                                                    @endphp
                                                    @endif
                                                    @endforeach
                                                    <tr>
                                                        <td colspan="11" class="text-right"><span
                                                                style="font-size: 20px;"><b>Sub Total</b></span></td>
                                                        <td>
                                                            <span
                                                                style="font-size: 20px;"><b>Rp{{ number_format($subTotal[$log_id],0,',','.') }}</b>
                                                            </span>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        @endforeach
                                    </form>
                                    <div class="row">
                                        <div class="col-md-6"></div>
                                        <div class="col-md-6">
                                            <!-- <form action="" method="post" id="billingForm"> -->
                                            <div class="form-group row">
                                                <label for="billingGrandTotal" class="col-sm-4 col-form-label">Grand
                                                    Total (Rp)</label>
                                                <div class="col-sm-8">
                                                    <input type="number" name="billingGrandtotal" class="form-control"
                                                        id="billingGrandTotal" readonly
                                                        value="{{ array_sum($subTotal) }}">
                                                    <!-- <input type="hidden" id="hiddenBillingGrandTotal"
                                                            value="{{ array_sum($subTotal) }}"> -->
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="billingSetelahDiskon"
                                                    class="col-sm-4 col-form-label">Setelah Diskon (Rp)</label>
                                                <div class="col-sm-8">
                                                    <input type="number" name="billingSetelahDiskon"
                                                        class="form-control" id="billingSetelahDiskon" readonly
                                                        value="0">
                                                    <!-- <input type="hidden" id="hiddenBillingGrandTotal"
                                                            value="{{ array_sum($subTotal) }}"> -->
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="billingDiskon" class="col-sm-4 col-form-label">Diskon
                                                    (%)</label>
                                                <div class="col-sm-8">
                                                    <input type="number" name="billingDiskon" class="form-control"
                                                        id="billingDiskon" min="0" value="0">
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="billingBayar" class="col-sm-4 col-form-label">Total
                                                    Bayar (Rp)</label>
                                                <div class="col-sm-8">
                                                    <input type="number" name="billingBayar" class="form-control"
                                                        id="billingBayar" min="0" value="0">
                                                </div>
                                            </div>
                                            <div class="form-group row">
                                                <label for="billingKembalian" class="col-sm-4 col-form-label">Total
                                                    Kembalian (Rp)</label>
                                                <div class="col-sm-8">
                                                    <input type="number" name="billingKembalian" class="form-control"
                                                        readonly id="billingKembalian" min="0" value="0">
                                                </div>
                                            </div>
                                            <!-- </form> -->
                                        </div>
                                        <div class="col-md-12 mt-4">
                                            <button class="ml-1 btn btn-warning btn-lg float-right" type="button"
                                                id="btn-simpan-billing">Simpan data</button>
                                            <a href="{{ url('pendaftaran') }}"
                                                class="mr-1 btn btn-lg btn-danger text-white float-right">Batal</a>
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
