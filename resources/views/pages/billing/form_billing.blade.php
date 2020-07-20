<div class="row">
    <div class="col-md-12">
        <div class="card mt-5">
            <div class="card-header-custom">
                Billing
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="tab-content" id="pills-tabContent" style="border: 1px solid #ebedf2; margin-top: 0px !important; padding-top: 10px !important; padding-bottom: 10px !important; box-shadow: 0px 5px 10px 0px rgba(69,65,78,0.1)">
                            <div class="tab-pane fade show active" id="area-tab-1-xx1" role="tabpanel" style="min-height: 300px;">
                                <div class="card-body">
                                    <form action="" method="post" id="logTindakanForm">
                                        {{ csrf_field() }} {{ method_field('POST') }}
                                        @if(empty($riwayatBillingLogId) && count($riwayatFarmasi)== 0 )
                                            <span style="font-size:18px; font-weight:bold">Belum ada data</span>
                                            <hr>
                                            @php
                                                $subTotal[0] = 0;
                                            @endphp
                                        @else
                                            <input type="hidden" name="logPendaftaranId" value="{{ $id }}">
                                            
                                            @foreach($dataLog as $log_id => $log_type)
                                                
                                                @php
                                                    $subTotal[$log_id] = 0;
                                                    $subtotalBahan = 0;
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
                                                                @if(\Request::is('billingAdmin/*'))
                                                                    <th>Jenis Tarif</th>
                                                                    <th>Fixed Cost</th>
                                                                    <th>Variabel Cost</th>
                                                                    <th>Total Cost</th>
                                                                    <th>Laba</th>
                                                                    <th>Harga Jual</th>
                                                                    <th>Jasa Medis</th>
                                                                    <th>Tarif</th>
                                                                @endif
                                                                <th>Tarif</th>
                                                            </thead>
                                                            <tbody>
                                                                @foreach($riwayatBilling as $dataBilling)
                                                                    @if($dataBilling->log_id == $log_id)
                                                                        <input type="hidden" name="logtindakanid[]" value="{{$dataBilling->id}}">
                                                                        <input type="hidden" name="logidpasien[]" value="{{$dataBilling->log_id}}">
                                                                        <tr>
                                                                            <td>{{ $loop->iteration }}</td>
                                                                            <td>{{ $dataBilling->kode_tindakan }}</td>
                                                                            <td>{{ $dataBilling->nama_tindakan }}</td>
                                                                            @if(\Request::is('billingAdmin/*'))
                                                                                <td>{{ $dataBilling->nama_tarif_jenis }}
                                                                                </td>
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
                                                                                <td style="text-align: right;">
                                                                                    <input type="text" min="0" readonly
                                                                                    class="form-control input-table rupiah"
                                                                                    name="tarifPembulatan[]"
                                                                                    id="tarifPembulatan-{{ $dataBilling->id }}-{{ $dataBilling->log_id }}"
                                                                                    value="{{ number_format($dataBilling->tarif_pembulatan) }}">
                                                                                </td>
                                                                            @else
                                                                            <td style="text-align: right;">
                                                                                {{ number_format($dataBilling->tarif_pembulatan) }}
                                                                            </td>
                                                                            @endif
                                                                        </tr>
                                                                        @php
                                                                            $subTotal[$log_id] += $dataBilling->tarif_pembulatan;
                                                                        @endphp
                                                                        <input type="hidden" name="subTotalPerLog[]" value="{{ $subTotal[$log_id] }}">
                                                                    @endif
                                                                @endforeach
                                                                <tr>
                                                                    <td colspan="3" class="text-right"><span style="font-size: 20px;"><b>Sub Total</b></span></td>
                                                                    <td @if(\Request::is('billingAdmin/*')) colspan="9" @else colspan="2" @endif class="text-right">
                                                                        <span style="font-size: 20px;"
                                                                            id="subTotal-{{$log_id}}"><b>Rp. {{ number_format($subTotal[$log_id]) }}</b>
                                                                        </span>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                @endif
                                            @endforeach
                                        @endif
                                        @if(!empty($riwayatFarmasi))
                                            @if(count($riwayatFarmasi))
                                                <span style="font-size: 20px;">Farmasi<b></b></span>
                                                <hr class="mb-3" style="margin-top: -1px;">
                                                <div class="table-responsive mb-3">
                                                    <table class="table table-striped table-bordered" id="tabel-data-farmasi-{{$riwayatPasien->id}}">
                                                        <thead>
                                                            <th style="width: 50px;">No</th>
                                                            <th style="width: 150px;">Nama Obat</th>
                                                            <th style="width: 125px;">Dosis</th>
                                                            <th style="width: 75px;">Jumlah</th>
                                                            <th style="width: 125px;">Cara Pemberian</th>
                                                            <th style="width: 125px;">Waktu Pemberian</th>
                                                            <th style="width: 100px;">Harga Jual</th>
                                                            <th>Total</th>
                                                        </thead>
                                                        <tbody>
                                                            @foreach($riwayatFarmasi as $farmasi)
                                                                <tr>
                                                                    @php
                                                                    $satuan         = $farmasi->harga_jual / $farmasi->jumlah;
                                                                    $totalFarmasi[] = $farmasi->harga_jual;
                                                                    @endphp
                                                                    <td>{{ $loop->iteration }}</td>
                                                                    <td>{{ $farmasi->nama_obat }}</td>
                                                                    <td>
                                                                        <input type="hidden" min="0" class="form-control input-table" name="dosis[]" value="{{ $farmasi->dosis }}">
                                                                        {{ $farmasi->dosis }}
                                                                    </td>
                                                                    <td style="text-align: right;">
                                                                        <input type="hidden" min="0" class="form-control input-table rupiah" name="jumlah[]"  id="jumlah-{{$farmasi->id}}"  value="{{ number_format($farmasi->jumlah) }}">
                                                                        {{ number_format($farmasi->jumlah) }} 
                                                                    </td>
                                                                    <td>
                                                                        <input type="hidden" class="form-control input-table"  name="cara_pemberian[]"  value="{{ $farmasi->cara_pemberian }}">
                                                                        {{ $farmasi->cara_pemberian }}
                                                                    </td>
                                                                    <td>
                                                                        <input type="hidden" class="form-control read input-table "  name="waktu_pemberian[]"  value="{{ $farmasi->waktu_pemberian }}">
                                                                        {{ $farmasi->waktu_pemberian }}
                                                                    </td>
                                                                    <td style="text-align: right;">
                                                                        <input type="hidden" min="0" class="form-control rupiah input-table" name="harga[]"  id="harga-{{$farmasi->id}}" value="{{ number_format($satuan) }}">
                                                                        {{ number_format($satuan) }}
                                                                    </td>
                                                                    <td style="text-align: right;">
                                                                        <input type="hidden" class="form-control rupiah input-table" name="total[]" id="total-{{$farmasi->id}}"  value="{{ number_format($farmasi->harga_jual)}}">
                                                                        {{ number_format($farmasi->harga_jual) }}
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                        <tfoot>
                                                            <tr>
                                                                <td colspan="7" class="text-right"><span style="font-size: 20px;"><b>Sub Total</b></span></td>
                                                                <td class="text-right" colspan="1">
                                                                    <span style="font-size: 20px;" id="subTotalFarmasi-{{$farmasi->id}}"><b>Rp.
                                                                    {{ number_format(array_sum($totalFarmasi)) }}</b>
                                                                    </span>
                                                                </td>
                                                            </tr>
                                                        </tfoot>
                                                    </table>
                                                </div>
                                            @else
                                                @php
                                                    $totalFarmasi = array("0");
                                                @endphp
                                            @endif
                                        @endif
                                        @if(!empty($logBahan))
                                            <span style="font-size: 20px;">Data Bahan<b></b></span>
                                            <hr class="mb-3" style="margin-top: -1px;">
                                            <div class="table-responsive mb-3">
                                                <table class="table table-striped table-bordered" id="tabel-data-farmasi-{{$riwayatPasien->id}}">
                                                    <thead>
                                                        <th style="width: 50px;">No</th>
                                                        <th style="width: 150px;">Kode</th>
                                                        <th style="width: 125px;">Bahan</th>
                                                        <th style="width: 75px;">Harga</th>
                                                        <th style="width: 125px;">Jumlah</th>
                                                        <th style="width: 125px;">Sub Total</th>
                                                    </thead>
                                                    <tbody>
                                                        @if($logBahan->isEmpty())
                                                            <tr>
                                                                <td colspan="6" class="text-center"><span style="font-size:14px; font-weight:bold">Belum ada data</span></td>
                                                            </tr>
                                                        @else
                                                            @foreach($logBahan as $databahan)
                                                                <tr>
                                                                    <td>{{ $loop->iteration }}</td>
                                                                    <td>{{ $databahan->kode_bahan }}</td>
                                                                    <td>{{ $databahan->nama_bahan }}</td>
                                                                    <td>{{ $databahan->harga_jual }}</td>
                                                                    <td>{{ $databahan->jumlah_bahan }}</td>
                                                                    <td>{{ $databahan->harga_jual * $databahan->jumlah_bahan }}</td>
                                                                </tr>
                                                                @php
                                                                    $subtotalBahan += ($databahan->harga_jual * $databahan->jumlah_bahan);
                                                                @endphp
                                                            @endforeach
                                                            <tr>
                                                                <td colspan="5" class="text-right"><span style="font-size: 20px;"><b>Sub Total</b></span></td>
                                                                <td class="text-right"><span style="font-size: 20px;" id="subTotalBahan"><b>Rp. {{ number_format($subtotalBahan) }}</b>
                                                                    </span></td>
                                                            </tr>
                                                        @endif
                                                    </tbody>
                                                </table>
                                            </div>
                                        @endif
                                        @if(!empty($bahanList))
                                            <span style="font-size: 20px;">Data Bahan<b></b></span>
                                            <hr class="mb-3" style="margin-top: -1px;">
                                            <div class="table-responsive mb-3">
                                                <table class="table table-striped table-bordered" id="tabel-data-farmasi-{{$riwayatPasien->id}}">
                                                    <thead>
                                                        <th style="width: 50px;">No</th>
                                                        <th style="width: 150px;">Kode</th>
                                                        <th style="width: 125px;">Bahan</th>
                                                        <th style="width: 75px;">Harga</th>
                                                        <th style="width: 125px;">Jumlah</th>
                                                        <th style="width: 125px;">Sub Total</th>
                                                    </thead>
                                                    <tbody>
                                                        @if($bahanList->isEmpty())
                                                            <tr>
                                                                <td colspan="6" class="text-center"><span style="font-size:14px; font-weight:bold">Belum ada data</span></td>
                                                            </tr>
                                                        @else
                                                            @foreach($bahanList as $databahan)
                                                                <tr>
                                                                    <td>{{ $loop->iteration }}</td>
                                                                    <td>{{ $databahan->kode_bahan }}</td>
                                                                    <td>{{ $databahan->nama_bahan }}</td>
                                                                    <td>{{ number_format($databahan->harga_jual) }}</td>
                                                                    <td>{{ number_format($databahan->jumlah_bahan) }}</td>
                                                                    <td>{{ number_format($databahan->harga_jual * $databahan->jumlah_bahan) }}</td>
                                                                </tr>
                                                                @php
                                                                    $subtotalBahan += ($databahan->harga_jual * $databahan->jumlah_bahan);
                                                                @endphp
                                                            @endforeach
                                                            <tr>
                                                                <td colspan="5" class="text-right"><span style="font-size: 20px;"><b>Sub Total</b></span></td>
                                                                <td class="text-right"><span style="font-size: 20px;" id="subTotalBahan"><b>Rp. {{ number_format($subtotalBahan) }}</b>
                                                                    </span></td>
                                                            </tr>
                                                        @endif
                                                    </tbody>
                                                </table>
                                            </div>
                                        @endif
                                        <div class="row" id="sesi_pembayaran">
                                            <div class="col-md-6">
                                                @if($logBilling->logPendaftaran->referensi_id != '' || $logBilling->logPendaftaran->referensi_id != null || $logBilling->logPendaftaran->referensi_id === 0)
                                                    <h3>Informasi Mahasiswa</h3>
                                                    <div class="form-group row">
                                                        <label for="nama-info-mahasiswa" class="col-sm-3 col-form-label">Nama</label>
                                                        <div class="col-sm-6">
                                                            <input type="text" class="form-control" id="nama-info-mahasiswa" value="{{ $mahasiswa->name ?? 'Belum ada data' }}" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="form-group row">
                                                        <label for="nim-info-mahasiswa" class="col-sm-3 col-form-label">NIM</label>
                                                        <div class="col-sm-6">
                                                            <input type="text" class="form-control" id="nim-info-mahasiswa" value="{{ $mahasiswa->username ?? 'Belum ada data' }}" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="form-group row">
                                                        <label for="saldo-info-mahasiswa" class="col-sm-3 col-form-label">Saldo</label>
                                                        <div class="col-sm-6">
                                                            <input type="text" class="form-control" id="saldo-info-mahasiswa" value="@if($mahasiswa == null) Belum ada data @else {{ number_format($mahasiswa->deposit) }} @endif" readonly>
                                                        </div>
                                                    </div>
                                                    @if($logBilling->pembayaran_total==0 && $logBilling->pembayaran_diskon==0 && $logBilling->pembayaran_bersih==0 )
                                                        <div class="form-group row">
                                                            <label for="transaksi-info-mahasiswa" class="col-sm-3 col-form-label">Saldo Setelah<br>Transaksi</label>
                                                            <div class="col-sm-6">
                                                                <input type="text" class="form-control"
                                                                    id="transaksi-info-mahasiswa"
                                                                    value="@if($mahasiswa == null) Belum ada data @else {{ number_format($mahasiswa->deposit - (array_sum($subTotal) + array_sum($totalFarmasi))) }} @endif"
                                                                    readonly>
                                                            </div>
                                                        </div>
                                                    @endif
                                                    <input type="hidden" name="mahasiswaid" value="{{ $mahasiswa->id ?? 'Belum ada data'}}">
                                                    <input type="hidden" name="billingBayarDariSaldo" value="{{ $mahasiswa->deposit ?? 'Belum ada data'}}">
                                                    <input type="hidden" name="isFromKlinikIntegrasi" value="@if($mahasiswa == null) false @else true @endif">
                                                @endif
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group row">
                                                    <input type="hidden" id="grandTotalFarmasi" value="{{ array_sum($totalFarmasi) }}">
                                                    <label for="billingGrandTotal" class="col-sm-4 col-form-label">Grand Total (Rp)</label>
                                                    <div class="col-sm-8">
                                                        <input type="text" class="form-control rupiah" id="billingGrandTotal" readonly value="{{ array_sum($subTotal) + array_sum($totalFarmasi) + $subtotalBahan}}">
                                                        <input type="text" name="billingGrandtotal" class="form-control" id="billingGrandTotalAsli" hidden value="{{ array_sum($subTotal) + array_sum($totalFarmasi) + $subtotalBahan}}">
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label for="billingDiskon" class="col-sm-4 col-form-label">Diskon (Rp)</label>
                                                    <div class="col-sm-8">
                                                        <input type="text" name="billingDiskon" class="form-control rupiah" id="billingDiskon" min="0" value="0" @if(empty($riwayatBillingLogId)) disabled @endif>
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label for="billingSetelahDiskon" class="col-sm-4 col-form-label">Setelah Diskon (Rp)</label>
                                                    <div class="col-sm-8">
                                                        <input type="text" class="form-control rupiah" id="billingSetelahDiskon" readonly value="{{ $logBilling->pembayaran_diskon }}">
                                                        <input type="text" name="billingSetelahDiskon" class="form-control" id="billingSetelahDiskonAsli" hidden value="{{ $logBilling->pembayaran_diskon }}">
                                                    </div>
                                                </div>
                                                <div class="form-group row" id="total-bayar-hidden">
                                                    <label for="billingBayar" class="col-sm-4 col-form-label">Total Bayar (Rp)</label>
                                                    <div class="col-sm-8">
                                                            <input type="text" name="billingBayar" class="form-control rupiah" id="billingBayar" min="0" value="{{ $logBilling->pembayaran_bersih }}" @if(empty($riwayatBillingLogId)) disabled @endif>
                                                    </div>
                                                </div>
                                                <div class="form-group row" id="total-kembalian-hidden">
                                                    <label for="billingKembalian" class="col-sm-4 col-form-label">Total Kembalian (Rp)</label>
                                                    <div class="col-sm-8">
                                                            <input type="text" name="billingKembalian" class="form-control rupiah" readonly id="billingKembalian" min="0" value="0">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-12 mt-4" id="btn-form-tindakan">
                                                <div class="btn-group float-right">
                                                    <button type="button" class="btn btn-warning btn-lg text-white" onclick="window.history.back();">Batal</button>
                                                    @if($logBilling->pembayaran_total==0 && $logBilling->pembayaran_diskon==0 && $logBilling->pembayaran_bersih==0 )
                                                        <button class="btn btn-success btn-lg" type="button"
                                                        @if(empty($riwayatBillingLogId) && count($riwayatFarmasi)== 0 )
                                                            id="btn-simpan-billing-nol"
                                                        @else
                                                            @if($logBilling->logPendaftaran->referensi_id != '' || $logBilling->logPendaftaran->referensi_id != null)
                                                                id="btn-simpan-billing-klinik"
                                                            @else
                                                                id="btn-simpan-billing"
                                                            @endif
                                                        @endif>Simpan</button>
                                                    @else
                                                        <a type="button" id="btn-cetak-billing" class="btn btn-info btn-lg text-white" onclick="cetakBilling()">
                                                            <i class='icon-printer'></i>&nbsp;&nbsp;Cetak
                                                        </a>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </form>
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
    @if($logBilling->logPendaftaran->referensi_id != '' || $logBilling->logPendaftaran->referensi_id != null)
        <script>
            $(document).ready(function() {
                $('#total-bayar-hidden').hide();
                $('#total-kembalian-hidden').hide();
                $('#btn-simpan-billing').prop('disabled', false);
            });
        </script>
    @endif

    <script>
        function checkAllGrandTotal() {
            var billingGrandTotal = 0;
            var grandTotalFarmasi = $('#grandTotalFarmasi').val();
            @foreach($riwayatBilling as $dataBillingJs)
                billingGrandTotal += numeral($('#tarifPembulatan-{{$dataBillingJs->id}}-{{$dataBillingJs->log_id}}').val()).value();
            @endforeach
            $('#billingGrandTotal').val(numeral(parseInt(billingGrandTotal) + parseInt(grandTotalFarmasi)).format('0,0'));
            $('#billingGrandTotalAsli').val(parseInt(billingGrandTotal) + parseInt(grandTotalFarmasi));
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
            if (kembalian < 0) {
                $('#billingKembalian').val(numeral(kembalian).format('0,0'));
                $('#btn-simpan-billing').prop('disabled', true);
            } else {
                $('#billingKembalian').val(numeral(kembalian).format('0,0'));
                $('#btn-simpan-billing').prop('disabled', false);
            }
        }

        function updateSubTotal(log_id) {
            var subTotal = 0;
            @foreach($riwayatBilling as $dataBillingSubTotal)
                subTotal += numeral($('#tarifPembulatan-{{$dataBillingSubTotal->id}}-' + log_id).val()).value();
            @endforeach
            $('#subTotal-' + log_id).html('<b>Rp' + numeral(subTotal).format('0,0') + '</b>');
            $('#subTotalAsli-' + log_id).val(subTotal);
        }

        function updateTarif(id, log_id) {
            $('#totalCost-' + id).val(numeral(numeral($('#fixedCost-' + id).val()).value() + numeral($('#variabelCost-' + id).val()).value()).format('0,0'));
            $('#hargaJual-' + id).val(numeral(numeral($('#totalCost-' + id).val()).value() + numeral($('#laba-' + id).val()).value()).format('0,0'));
            $('#tarif-' + id).val(numeral(numeral($('#hargaJual-' + id).val()).value() + numeral($('#jasaMedis-' + id).val()).value()).format('0,0'));
            var tarif = numeral($('#tarif-' + id).val()).value();
            $('#tarifPembulatan-' + id + '-' + log_id).val(numeral(Math.ceil(tarif / 1000) * 1000).format('0,0'));
            checkAllGrandTotal();
            updateSubTotal(log_id);
            updateGrandTotal();
        }

        function updateTotalAkhir() {
            var billingGrandTotal = $('#billingGrandTotalAsli').val();
            var billingDiskon = $('#billingDiskon').val();
            var hasilDiskon = billingGrandTotal - numeral(billingDiskon).value();
            $('#billingDiskon').val(numeral(billingDiskon).format('0,0'));
            $('#billingSetelahDiskon').val(numeral(hasilDiskon).format('0,0'));
            $('#billingSetelahDiskonAsli').val(hasilDiskon);
            var hargaSetelahDiskon = $('#billingSetelahDiskonAsli').val();
            var hargaTotal = $('#billingSetelahDiskonAsli').val();
            var bayar = $('#billingBayar').val();
            $('#billingBayar').val(numeral(bayar).format('0,0'));
            var kembalian = numeral(bayar).value() - (hasilDiskon);
            if (kembalian < 0) {
                $('#billingKembalian').val(numeral(kembalian).format('0,0'));
                $('#btn-simpan-billing').prop('disabled', true);
            } else {
                $('#billingKembalian').val(numeral(kembalian).format('0,0'));
                $('#btn-simpan-billing').prop('disabled', false);
            }

            @if($mahasiswa != null)
                var saldo = "{{ $mahasiswa->deposit }}";
            @else
                var saldo = 0;
            @endif

            $('#transaksi-info-mahasiswa').val(numeral(saldo - $('#billingSetelahDiskonAsli').val()).format('0,0'));
        }

        $('#billingGrandtotalAsli').on('keyup', function () {
            updateTotalAkhir();
        });

        $('#billingBayar').on('keyup', function () {
            updateTotalAkhir();
        });

        $('#billingDiskon').on('keyup', function () {
            updateTotalAkhir();
        });

        @foreach($riwayatBilling as $dataBillingJs)
            $('#fixedCost-{{$dataBillingJs->id}}').on('keyup', function () {
                updateTarif("{{ $dataBillingJs->id }}", "{{ $dataBillingJs->log_id }}");
            });

            $('#variabelCost-{{$dataBillingJs->id}}').on('keyup', function () {
                updateTarif("{{ $dataBillingJs->id }}", "{{ $dataBillingJs->log_id }}");
            });

            $('#laba-{{$dataBillingJs->id}}').on('keyup', function () {
                updateTarif("{{ $dataBillingJs->id }}", "{{ $dataBillingJs->log_id }}");
            });

            $('#jasaMedis-{{$dataBillingJs->id}}').on('keyup', function () {
                updateTarif("{{ $dataBillingJs->id }}", "{{ $dataBillingJs->log_id }}");
            });
        @endforeach

        $('#btn-simpan-billing-nol').on('click', function(){
            swal({
                title: "Maaf, belum ada data",
                icon: "warning",
                type: "warning"
            });
        });

        function simpanData(){
            swal({
                title: "Apakah Anda yakin menyimpan data?",
                text: "Data yang sudah tersimpan sudah tidak bisa diedit lagi",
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
                        text: 'Simpan',
                        className: 'btn btn-success'
                    }
                }
            }).then((Confirm) => {
                if (Confirm) {
                    $('#overlay').show();
                    var form_data = $('#logTindakanForm').serialize();
                    $.ajax({
                        url: "{{ url('pendaftaran/billing/update') }}",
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
                                    $( "#btn-form-tindakan" ).load(window.location.href + " #btn-form-tindakan" );
                                    $('#logTindakanForm :input').prop('disabled', true);
                                    $('#billingBayar').prop('disabled', true);
                                    $('#billingDiskon').prop('disabled', true);
                                    // location.reload();
                                });
                            } else {
                                $('#overlay').hide();
                                swal({
                                    title: response.message,
                                    type: 'error',
                                    icon: 'error'
                                });
                            }
                        }
                    })
                }
            })
        }

        @if($logBilling->logPendaftaran->referensi_id != '' || $logBilling->logPendaftaran->referensi_id != null)
            $('#btn-simpan-billing-klinik').on('click', function() {
                simpanData();
            })
        @else
            $('#btn-simpan-billing').on('click', function() {
                simpanData();
            })
        @endif
    </script>

    @if(empty($riwayatBillingLogId) && count($riwayatFarmasi) == 0 )
        <script>
            $('#logTindakanForm :input').prop('disabled', true);
        </script>
    @else
        <script>
            $('#logTindakanForm :input').prop('disabled', false);
        </script>
    @endif

    <script>
        function cetakBilling() {
            var dataLogId = $("input[name='logidpasien[]']").map(function () {
                return $(this).val();
            }).get();
    
            var filterId = dataLogId.filter(function (elem, index, self) {
                return index === self.indexOf(elem);
            });
    
            filterId = filterId.toString();
            
            $('#btn-cetak-billing').on('click', function () {
                window.open("{{ url('pendaftaran/billing/cetakPdf?') }}" + "dataLogId=" + filterId + "&id=" + "{{ $id }}" + "&_blank");
            });
        }
    </script>

    @if($logBilling->pembayaran_total==0 && $logBilling->pembayaran_diskon==0 && $logBilling->pembayaran_bersih==0 )
        <script>
            $('#billingBayar').prop('disabled', false);
            $('#billingDiskon').prop('disabled', false);
        </script>
    @else
        <script>
            $('#billingBayar').prop('disabled', true);
            $('#billingDiskon').prop('disabled', true);
        </script>
    @endif
@endpush
