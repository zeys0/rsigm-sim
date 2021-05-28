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
                                        @php
                                            $subtotalBahan = 0;
                                        @endphp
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
                                                @endphp
                                                @if(in_array($log_id, $riwayatBillingLogId))
                                                    <span style="font-size: 20px;"><b>{{ $log_type }}</b></span>
                                                    <hr class="mb-3" style="margin-top: -1px;">
                                                    <div class="table-responsive mb-3">
                                                        <table class="table table-striped table-bordered">
                                                            <thead>
                                                                <th style="width: 020px; text-align: center; vertical-align: middle !important;">No</th>
                                                                <th style="width: 100px; text-align: center; vertical-align: middle !important;">Kode</th>
                                                                <th style="text-align: center; vertical-align: middle !important;">Nama Tindakan</th>
                                                                @if(\Request::is('billingAdmin/*'))
                                                                    <th style="width: 80px; text-align: center; vertical-align: middle !important;">Jenis Tarif</th>
                                                                    <th style="width: 80px; text-align: center; vertical-align: middle !important;">Fixed Cost</th>
                                                                    <th style="width: 80px; text-align: center; vertical-align: middle !important;">Variabel Cost</th>
                                                                    <th style="width: 80px; text-align: center; vertical-align: middle !important;">Total Cost</th>
                                                                    <th style="width: 80px; text-align: center; vertical-align: middle !important;">Laba</th>
                                                                    <th style="width: 80px; text-align: center; vertical-align: middle !important;">Harga Jual</th>
                                                                    <th style="width: 80px; text-align: center; vertical-align: middle !important;">Jasa Medis</th>
                                                                    <th style="width: 80px; text-align: center; vertical-align: middle !important;">Tarif</th>
                                                                    <th style="width: 80px; text-align: center; vertical-align: middle !important;">Pembulatan</th>
                                                                @else
                                                                    <th style="width: 175px; text-align: center; vertical-align: middle !important;">Informasi Diskon</th>
                                                                    <th style="width: 125px; text-align: center; vertical-align: middle !important;">Total Diskon</th>
                                                                    <th style="width: 125px; text-align: center; vertical-align: middle !important;">Tarif</th>
                                                                @endif
                                                            </thead>
                                                            <tbody>
                                                                @php
                                                                    $iterationtindakan = 1
                                                                @endphp
                                                                @foreach($riwayatBilling as $dataBilling)
                                                                    @if($dataBilling->log_id == $log_id)
                                                                        <input type="hidden" name="logtindakanid[]" value="{{$dataBilling->id}}">
                                                                        <input type="hidden" name="logidpasien[]" value="{{$dataBilling->log_id}}">
                                                                        <tr>
                                                                            <td class="text-center">{{ $iterationtindakan++ }}</td>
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
                                                                                <td>
                                                                                    {{ 'Diskon RSIGM 40%' }} {!! '<br>Diskon Jasa Medis 40%' !!}
                                                                                </td>
                                                                                <td style="text-align: right;">
                                                                                    {{ number_format(0) }}
                                                                                </td>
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
                                                                    <td @if(\Request::is('billingAdmin/*')) colspan="10" @else colspan="3" @endif class="text-right"><span style="font-size: 20px;"><b>Sub Total</b></span></td>
                                                                    <td @if(\Request::is('billingAdmin/*')) colspan="2" @endif  class="text-right">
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
                                                            <th style="width: 20px; text-align: center;">No</th>
                                                            <th style="width: 130px;">Nama Obat</th>
                                                            <th style="width: 50px;">Dosis</th>
                                                            <th style="width: 50px;">Jumlah</th>
                                                            <th style="width: 137px;">Cara Pemberian</th>
                                                            <th style="width: 137px;">Waktu Pemberian</th>
                                                            <th style="width: 90px;">Harga Jual</th>
                                                            <th style="width: 125px;">Total</th>
                                                        </thead>
                                                        <tbody>
                                                            @foreach($riwayatFarmasi as $farmasi)
                                                                <tr>
                                                                    @php
                                                                    $satuan         = $farmasi->harga_jual / $farmasi->jumlah;
                                                                    $totalFarmasi[] = $farmasi->harga_jual;
                                                                    @endphp
                                                                    <td class="text-center">{{ $loop->iteration }}</td>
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
                                            @if(count($logBahan)>0)
                                                <span style="font-size: 20px;"><b>Data Bahan</b></span>
                                                <hr class="mb-3" style="margin-top: -1px;">
                                                <div class="table-responsive mb-3">
                                                    <table class="table table-striped table-bordered" id="tabel-data-farmasi-{{$riwayatPasien->id}}">
                                                        <thead>
                                                            <th style="width: 20px;">No</th>
                                                            <th style="width: 194px;">Kode</th>
                                                            <th style="width: 250px;">Bahan</th>
                                                            <th style="width: 75px;">Harga</th>
                                                            <th style="width: 75px;">Jumlah</th>
                                                            <th style="width: 125px;">SubTotal</th>
                                                        </thead>
                                                        <tbody>
                                                            @if($logBahan->isEmpty())
                                                                <tr>
                                                                    <td colspan="5" class="text-right"><span style="font-size: 20px;"><b>Sub Total</b></span></td>
                                                                    <td class="text-right"><span style="font-size: 20px;" id="subTotalBahan"><b>Rp. {{ number_format($subtotalBahan) }}</b>
                                                                        </span></td>
                                                                </tr>
                                                            @else
                                                                @foreach($logBahan as $databahan)
                                                                    <tr>
                                                                        <td>{{ $loop->iteration }}</td>
                                                                        <td>{{ $databahan->kode_bahan }}</td>
                                                                        <td>{{ $databahan->nama_bahan }}</td>
                                                                        <td style="text-align: right">{{ $databahan->harga_jual }}</td>
                                                                        <td style="text-align: right">{{ $databahan->jumlah_bahan }}</td>
                                                                        <td style="text-align: right">{{ $databahan->harga_jual * $databahan->jumlah_bahan }}</td>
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
                                        @endif
                                        <div class="row" id="sesi_pembayaran">
                                            <div class="col-md-6">
                                                @if($logBilling->logPendaftaran->referensi_id > 0 || $logBilling->logPendaftaran->instalasi_id == 4)
                                                    <div class="form-group row">
                                                        <label for="nim-info-mahasiswa" class="col-sm-4 col-form-label">NIM</label>
                                                        <div class="col-sm-8">
                                                            <input type="text" class="form-control" id="nim-info-mahasiswa" value="{{ $mahasiswa->username ?? 'Belum ada data' }}" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="form-group row">
                                                        <label for="nama-info-mahasiswa" class="col-sm-4 col-form-label">Nama Mahasiswa</label>
                                                        <div class="col-sm-8">
                                                            <input type="text" class="form-control" id="nama-info-mahasiswa" value="{{ $mahasiswa->name ?? 'Belum ada data' }}" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="form-group row">
                                                        <label for="saldo-info-mahasiswa" class="col-sm-4 col-form-label">Saldo Deposit</label>
                                                        <div class="col-sm-8">
                                                            <input type="text" class="form-control text-right" id="saldo-info-mahasiswa" value="@if($mahasiswa == null) Belum ada data @else {{ number_format($mahasiswa->deposit) }} @endif" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="form-group row" style="{{ $logBilling->pembayaran_status=='Done' ? 'display:none;' : ''}}">
                                                        <label for="transaksi-info-mahasiswa" class="col-sm-4 col-form-label">Saldo Setelah Transaksi</label>
                                                        <div class="col-sm-8">
                                                            <input type="text" class="form-control text-right" id="transaksi-info-mahasiswa" value="0" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="form-group row">
                                                        <div class="col-sm-4"></div>
                                                        <div class="col-sm-8">
                                                            <div class="form-check">
                                                                <label class="form-check-label float-left">
                                                                    <input class="form-check-input" id="dengan_deposit" name="dengan_deposit" type="checkbox" onclick="checkJenisPembayaran();" {{ $mahasiswa->deposit>0 ? 'checked' : '' }}/>
                                                                    <span class="form-check-sign">Pembayaran dengan Deposit</span>
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <input type="hidden" name="mahasiswaid" value="{{ $mahasiswa->id ?? 'Belum ada data'}}">
                                                    <input type="hidden" name="billingBayarDariSaldo" value="{{ $mahasiswa->deposit ?? 'Belum ada data'}}">
                                                    <input type="hidden" name="isFromKlinikIntegrasi" value="{{ $mahasiswa == null ? 'false' : 'true' }}">
                                                @endif
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group row">
                                                    <input type="hidden" id="grandTotalFarmasi" value="{{ array_sum($totalFarmasi) }}">
                                                    <label for="billingGrandTotal" class="col-sm-4 col-form-label">Grand Total (Rp)</label>
                                                    <div class="col-sm-8">
                                                        <input type="text" class="form-control rupiah readonly" id="billingGrandTotal" readonly value="{{ number_format(array_sum($subTotal) + array_sum($totalFarmasi) + $subtotalBahan) }}">
                                                        <input type="text" name="billingGrandtotal" class="form-control" id="billingGrandTotalAsli" hidden value="{{ array_sum($subTotal) + array_sum($totalFarmasi) + $subtotalBahan}}">
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label for="billingDiskon" class="col-sm-4 col-form-label">Diskon (Rp)</label>
                                                    <div class="col-sm-8">
                                                        <input type="text" name="billingDiskon" class="form-control rupiah" id="billingDiskon" min="0" value="0" @if(empty($riwayatBillingLogId)) disabled @endif onkeyup="updateTotalAkhir();">
                                                    </div>
                                                </div>
                                                <div class="form-group row">
                                                    <label for="billingSetelahDiskon" class="col-sm-4 col-form-label">Setelah Diskon (Rp)</label>
                                                    <div class="col-sm-8">
                                                        <input type="text" class="form-control rupiah" name="billingSetelahDiskon" id="billingSetelahDiskon" readonly value="{{ number_format($logBilling->pembayaran_bersih==0 ? (array_sum($subTotal) + array_sum($totalFarmasi) + $subtotalBahan) : $logBilling->pembayaran_bersih) }}">
                                                    </div>
                                                </div>
                                                <div class="form-group row bayar-non-tunai">
                                                    <label class="col-sm-4 col-form-label">Bayar Deposit (Rp)</label>
                                                    <div class="col-sm-8">
                                                        @if($logBilling->pembayaran_status == 'Done')
                                                            <input type="text" name="billingBayarDeposit" class="form-control rupiah" id="billingBayarDeposit" min="0" value="{{ number_format($logBilling->pembayaran_debit_nominal) }}" readonly>
                                                        @else
                                                            <input type="text" name="billingBayarDeposit" class="form-control rupiah" id="billingBayarDeposit" min="0" value="0" readonly/>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="form-group row bayar-tunai">
                                                    <label class="col-sm-4 col-form-label">Bayar Tunai (Rp)</label>
                                                    <div class="col-sm-8">
                                                        @if($logBilling->pembayaran_status == 'Done')
                                                            <input type="text" name="billingBayar" class="form-control rupiah" id="billingBayar" min="0" value="{{ number_format($logBilling->pembayaran_bersih) }}" {{ empty($riwayatBillingLogId) ? 'disabled' : '' }}>
                                                        @else
                                                            <input type="text" name="billingBayar" class="form-control rupiah" id="billingBayar" min="0" onkeyup="updateTotalAkhir();" value="0" {{ empty($riwayatBillingLogId) ? 'disabled' : '' }}>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="form-group row bayar-tunai">
                                                    <label for="billingKembalian" class="col-sm-4 col-form-label">Kembalian (Rp)</label>
                                                    <div class="col-sm-8">
                                                        <input type="text" name="billingKembalian" class="form-control rupiah" readonly id="billingKembalian" min="0" value="0">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-12 mt-4" id="btn-form-tindakan">
                                                <div class="btn-group float-right">
                                                    <button type="button" class="btn btn-warning btn-lg text-white" onclick="window.history.back();">Batal</button>
                                                    @if($logBilling->pembayaran_status == 'Done')
                                                        <a type="button" id="btn-cetak-billing" class="btn btn-info btn-lg text-white" onclick="cetakBilling()">
                                                            <i class='icon-printer'></i>&nbsp;&nbsp;Cetak
                                                        </a>
                                                        
                                                    @else
                                                        <button class="btn btn-success btn-lg" type="button" id="btn-simpan-billing" onclick="simpanData();">Simpan</button>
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
    @if($logBilling->logPendaftaran->referensi_id != '' || $logBilling->logPendaftaran->referensi_id != null || $logBilling->logPendaftaran->instalasi_id == 4)
        <script>
            $(document).ready(function() {
                $('#btn-simpan-billing').prop('disabled', false);
                updateTotalAkhir();
                checkJenisPembayaran();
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
            // updateGrandTotal();
        }

        function updateTotalAkhir() {
            var billingGrandTotal   = numeral($('#billingGrandTotalAsli').val()).value();
            var billingDiskon       = numeral($('#billingDiskon').val()).value();
            var hasilDiskon         = billingGrandTotal - billingDiskon;
            $('#billingDiskon').val(numeral(billingDiskon).format('0,0'));
            console.log('check2')
            $('#billingSetelahDiskon').val(numeral(hasilDiskon).format('0,0'));
            var bayar               = $('#billingBayar').val();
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

            $('#transaksi-info-mahasiswa').val(numeral(saldo - $('#billingSetelahDiskon').val()).format('0,0'));
        }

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
            window.open("{{ url('pendaftaran/billing/cetakPdf?') }}" + "dataLogId=" + filterId + "&id=" + "{{ $id }}" + "&_blank");
        }

        function checkJenisPembayaran() {
            var check = document.getElementById("dengan_deposit").checked;
            if (check) {
                saldo = numeral($('#saldo-info-mahasiswa').val()).value();
                $('#billingBayarDeposit').val($('#billingSetelahDiskon').val());
                $('#transaksi-info-mahasiswa').val(numeral(saldo - numeral($('#billingSetelahDiskon').val()).value()).format());
                $('#billingBayar').val(0);
                $('.bayar-non-tunai').show();
                $('.bayar-tunai').hide();
            } else {
                $('#billingBayar').val(numeral($('#billingSetelahDiskon').val()).format());
                $('#transaksi-info-mahasiswa').val($('#saldo-info-mahasiswa').val());
                $('#billingBayarDeposit').val(0);
                $('.bayar-non-tunai').hide();
                $('.bayar-tunai').show();
            }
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
