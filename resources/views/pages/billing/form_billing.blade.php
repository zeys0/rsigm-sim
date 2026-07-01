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
                                    <span style="font-size: 20px;"><b>Tindakan</b></span>
                                    <hr class="mb-3" style="margin-top: -1px;">
                                    <table class="table table-striped table-bordered">
                                      <thead>
                                        <tr>
                                          <th style="width: 20px; text-align: center; vertical-align: middle !important;">
                                            <i class="icon-grid"></i>
                                          </th>
                                          <th>Unit</th>
                                          <th>Kode</th>
                                          <th>Tindakan</th>
                                          <th>Tarif</th>
                                          <th>Qty</th>
                                          <th>Informasi Diskon</th>
                                          <th style="width: 150px;">Total Diskon</th>
                                          <th style="width: 150px;">Total Tarif</th>
                                        </tr>
                                      </thead>
                                      @php
                                        $totDiskon  = 0;
                                        $totTarif   = 0;
                                      @endphp
                                      <tbody>
                                      @foreach($logPendaftaran->logTindakan as $tindakan)
                                        <tr>
                                          <td class="text-center" style="width: 20px;">
                                            <button type="button" class="btn btn-xs btn-grey" onclick="getDetailTindakan('{{ $tindakan->id }}');"><i class="fas fa-edit"></i></button>
                                          </td>
                                          <td>{{ $tindakan->log_type == 'Rekam Medis' ? 'Lab Dental' : $tindakan->log_type }}</td>
                                          <td>{{ $tindakan->kode_tindakan }}</td>
                                          <td>{{ $tindakan->nama_tindakan }}</td>
                                          <td>{{ $isMhsNew ? 0 : number_format($tindakan->variable_cost + $tindakan->fixed_cost + $tindakan->laba + $tindakan->jasa_medis + $tindakan->dsc_cost + $tindakan->lab_cost) }}</td>
                                          <td>{{ $tindakan->jumlah }}</td>
                                          <td style="width: 175px;">
                                            {!! $tindakan->diskon_laba_rp>0 ? 'Diskon RSIGM ' . $tindakan->diskon_laba_pr . '%<br>' : '' !!}
                                            {{ $tindakan->diskon_jasa_medis_rp>0 ? 'Diskon Jasa Medis ' . $tindakan->diskon_jasa_medis_pr . '%' : '' }}
                                          </td>
                                          <td class="text-right">{{ number_format($tindakan->diskon_laba_rp + $tindakan->diskon_jasa_medis_rp) }}</td>
                                          <td class="text-right">{{ $isMhsNew ? 0 : number_format($tindakan->total_tarif) }}</td>
                                        </tr>
                                        @php
                                          $totDiskon  = $totDiskon + $tindakan->diskon_laba_rp + $tindakan->diskon_jasa_medis_rp;
                                          $totTarif   = $totTarif + $tindakan->total_tarif;
                                        @endphp
                                      @endforeach
                                      </tbody>
                                      <tfoot>
                                        <tr>
                                          <th colspan="8" class="text-right" style="font-size: 20px; font-weight: bold;">SubTotal : </th>
                                          <th class="text-right" style="font-size: 20px; font-weight: bold;">{{ $isMhsNew ? 0 : number_format($totTarif) }}</th>
                                        </tr>
                                      </tfoot>
                                    </table>
                                    <form action="" method="post" id="logTindakanForm">
                                        {{ csrf_field() }} {{ method_field('POST') }}
                                        @php
                                            $subtotalBahan = 0;
                                        @endphp
                                        @if(empty($logPendaftaran->logTindakan) && empty($logPendaftaran->logFarmasi) )
                                            @if(count($logPendaftaran->logFarmasi->logFarmasiDetail) == 0)
                                              <span style="font-size:18px; font-weight:bold">Belum ada data</span>
                                              <hr>
                                              @php
                                                  $subTotal[0] = 0;
                                                  $subTotalTindakan[0] = 0;
                                                  $totalDiskon[0] = 0;
                                              @endphp
                                            @endif
                                        @else
                                            <input type="hidden" name="logPendaftaranId" value="{{ $logPendaftaran->id }}">
                                            @foreach($logPendaftaran->riwayat_pasien as $riwayatPasien)
                                              @php
                                                $subTotal[$riwayatPasien->log_id] = 0;
                                                $subTotalTindakan[$riwayatPasien->log_id] = 0;
                                                $totalDiskon[$riwayatPasien->log_id] = 0;
                                              @endphp
                                            @if(\Request::is('billingAdmin/*'))
                                                @if(in_array($riwayatPasien->log_id, $logPendaftaran->logTindakan->pluck('log_id')->toArray()))
                                                    @if($logPendaftaran->log_type == 'Radiologi')
                                                        <input type="hidden" name="cekDokterInterpretasi" value="{{ $idDokterInterpretasi == null ? 'false' : 'true' }}">
                                                    @endif
                                                    <span style="font-size: 20px;"><b>{{ $logPendaftaran->log_type }}</b></span>
                                                    <hr class="mb-3" style="margin-top: -1px;">
                                                    <div id="billingDataTable" class="table-responsive mb-3 text-nowrap" style="overflow-x: auto; width: 100%;">
                                                        <table class="table table-striped table-bordered">
                                                            <thead>
                                                                <th style="width: 20px; text-align: center; vertical-align: middle !important;">
                                                                    <i class="icon-grid"></i>
                                                                </th>
                                                                <th style="width: 80px; text-align: center; vertical-align: middle !important;">Kode</th>
                                                                <th style="width: 150px; text-align: center; vertical-align: middle !important;">Nama Tindakan</th>
                                                                @if(\Request::is('billingAdmin/*'))
                                                                    <th style="width: 80px; text-align: center; vertical-align: middle !important;">Jenis Tarif</th>
                                                                    <th style="width: 80px; text-align: center; vertical-align: middle !important;">Fixed Cost</th>
                                                                    <th style="width: 80px; text-align: center; vertical-align: middle !important;">Variabel Cost</th>
                                                                    <th style="width: 80px; text-align: center; vertical-align: middle !important;">Total Cost</th>
                                                                    <th style="min-width: 80px; text-align: center; vertical-align: middle !important;">Laba</th>
                                                                    <th style="width: 80px; text-align: center; vertical-align: middle !important;">Harga Jual</th>
                                                                    <th style="width: 80px; text-align: center; vertical-align: middle !important;">Jasa Medis</th>
                                                                    <th style="min-width: 80px; text-align: center; vertical-align: middle !important;">Tarif</th>
                                                                    <th style="width: 80px; text-align: center; vertical-align: middle !important;">Pembulatan</th>
                                                                    <th style="width: 30px; text-align: center; vertical-align: middle !important;">Qty</th>
                                                                    <th style="width: 100px; text-align: center; vertical-align: middle !important;">Total Tarif</th>
                                                                @else
                                                                    @if($logPendaftaran->log_type != 'Pendaftaran')
                                                                        <th style="width: 80px; text-align: center; vertical-align: middle !important;">Tarif</th>
                                                                        <th style="width: 30px; text-align: center; vertical-align: middle !important;">Qty</th>
                                                                    @endif
                                                                    <th style="width: 175px; text-align: center; vertical-align: middle !important;">Informasi Diskon</th>
                                                                    <th style="width: 125px; text-align: center; vertical-align: middle !important;">Total Diskon</th>
                                                                    <th style="width: 150px; text-align: center; vertical-align: middle !important;">Total Tarif</th>
                                                                @endif
                                                            </thead>
                                                            <tbody>
                                                                @php
                                                                    $iterationtindakan = 1;
                                                                @endphp
                                                                @foreach($logPendaftaran->logTindakan as $dataBilling)
                                                                    @if($dataBilling->log_id == $riwayatPasien->log_id)
                                                                        @php
                                                                            $tarifAwal = ceil(($dataBilling->harga_jual + $dataBilling->jasa_medis) / 1000) * 1000;
                                                                        @endphp
                                                                        <input type="hidden" name="logtindakanid[]" value="{{$dataBilling->id}}">
                                                                        <input type="hidden" name="logidpasien[]" value="{{$dataBilling->log_id}}">
                                                                        <tr>
                                                                            <td class="text-center" style="width: 20px;">
                                                                                <button type="button" class="btn btn-xs btn-grey" onclick="getDetailTindakan('{{ $dataBilling->id }}');"><i class="fas fa-edit"></i></button>
                                                                            </td>
                                                                            <td style="width: 80px;" class="text-nowrap">{{ $dataBilling->kode_tindakan }}</td>
                                                                            <td style="width: 150px; white-space: normal;">{{ $dataBilling->nama_tindakan }}</td>
                                                                            @if(\Request::is('billingAdmin/*'))
                                                                                <td>{{ $dataBilling->nama_tarif_jenis }}
                                                                                </td>
                                                                                <td>
                                                                                  <input type="text" min="0" class="form-control input-table rupiah" name="fixedCost[]" id="fixedCost-{{ $dataBilling->id }}" value="{{ number_format($dataBilling->fixed_cost) }}"/>
                                                                                </td>
                                                                                <td>
                                                                                  <input type="text" min="0" class="form-control input-table rupiah" name="variabelCost[]" id="variabelCost-{{ $dataBilling->id }}" value="{{ number_format($dataBilling->variable_cost) }}"/>
                                                                                </td>
                                                                                <td>
                                                                                  <input type="text" min="0" class="form-control input-table rupiah" name="totalCost[]" id="totalCost-{{ $dataBilling->id }}" value="{{ number_format($dataBilling->total_cost) }}"/>
                                                                                </td>
                                                                                <td style="min-width: 80px;">
                                                                                  <input type="text" min="0" class="form-control input-table rupiah" name="laba[]" id="laba-{{ $dataBilling->id }}" value="{{ number_format($dataBilling->laba) }}"/>
                                                                                </td>
                                                                                <td>
                                                                                  <input type="text" min="0" class="form-control input-table rupiah" name="hargaJual[]" id="hargaJual-{{ $dataBilling->id }}" value="{{ number_format($dataBilling->harga_jual) }}"/>
                                                                                </td>
                                                                                <td>
                                                                                  <input type="text" min="0" class="form-control input-table rupiah" name="jasaMedis[]" id="jasaMedis-{{ $dataBilling->id }}" value="{{ number_format($dataBilling->jasa_medis) }}"/>
                                                                                </td>
                                                                                <td style="min-width: 80px;">
                                                                                  <input type="text" min="0" class="form-control input-table rupiah" id="tarif-{{ $dataBilling->id }}" name="tarif[]" value="{{ number_format($dataBilling->tarif) }}"/>
                                                                                </td>
                                                                                <td style="text-align: right;">
                                                                                  <input type="text" min="0" readonly class="form-control input-table rupiah" name="tarifPembulatan[]" id="tarifPembulatan-{{ $dataBilling->id }}-{{ $dataBilling->log_id }}" value="{{ number_format($dataBilling->tarif_pembulatan) }}">
                                                                                </td>
                                                                                <td style="text-align: center;">
                                                                                  <input type="text" min="0" class="form-control input-table text-center" name="jumlah[]" id="jumlah-{{ $dataBilling->id }}" value="{{ number_format($dataBilling->jumlah) }}">
                                                                                </td>
                                                                                <td style="text-align: right;">
                                                                                  <input type="text" min="0" readonly class="form-control input-table rupiah" name="totalTarif[]" id="totalTarif-{{ $dataBilling->id }}-{{ $dataBilling->log_id }}" value="{{ number_format($dataBilling->total_tarif) }}">
                                                                                </td>
                                                                                @else
                                                                                @if($logPendaftaran->log_type != 'Pendaftaran')
                                                                                    <td style="text-align: right; width: 80px;">
                                                                                        {{ number_format($tarifAwal) }}
                                                                                    </td>
                                                                                    <td style="text-align: center; width: 30px;">
                                                                                        {{ $dataBilling->jumlah }}
                                                                                    </td>
                                                                                @endif
                                                                                <td style="width: 175px;">
                                                                                    {!! $dataBilling->diskon_laba_rp>0 ? 'Diskon RSIGM ' . $dataBilling->diskon_laba_pr . '%<br>' : '' !!}
                                                                                    {{ $dataBilling->diskon_jasa_medis_rp>0 ? 'Diskon Jasa Medis ' . $dataBilling->diskon_jasa_medis_pr . '%' : '' }}
                                                                                </td>
                                                                                <td style="text-align: right; width: 125px;">
                                                                                    {{ number_format($dataBilling->diskon_laba_rp + $dataBilling->diskon_jasa_medis_rp) }}
                                                                                </td>
                                                                                <td style="text-align: right; width: 150px;">
                                                                                    {{ number_format($dataBilling->total_tarif) }}
                                                                                </td>
                                                                            @endif
                                                                        </tr>
                                                                        @php
                                                                            $subTotalTindakan[$riwayatPasien->log_id] += $tarifAwal * $dataBilling->jumlah;
                                                                            $subTotal[$riwayatPasien->log_id] += $dataBilling->total_tarif;
                                                                            $totalDiskon[$riwayatPasien->log_id] += $dataBilling->diskon_jasa_medis_rp + $dataBilling->diskon_laba_rp;
                                                                        @endphp
                                                                        <input type="hidden" name="subTotalPerLog[]" value="{{ $subTotal[$riwayatPasien->log_id] }}">
                                                                    @endif
                                                                @endforeach
                                                                <tr>
                                                                    <td @if(\Request::is('billingAdmin/*')) colspan="12" @else colspan="{{ $logPendaftaran->log_type != 'Pendaftaran' ? 7 : 5 }}" @endif class="text-right"><span style="font-size: 20px;"><b>Sub Total</b></span></td>
                                                                    <td @if(\Request::is('billingAdmin/*')) colspan="2" @endif  class="text-right">
                                                                        <span style="font-size: 20px;"
                                                                            id="subTotal-{{$riwayatPasien->log_id}}"><b>Rp. {{ number_format($subTotal[$riwayatPasien->log_id]) }}</b>
                                                                        </span>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                @endif
                                              @endif
                                            @endforeach
                                        @endif
                                        @if(!empty($logPendaftaran->logFarmasi))
                                          @if(count($logPendaftaran->logFarmasi->logFarmasiDetail))
                                            <span style="font-size: 20px;">Farmasi<b></b></span>
                                            <hr class="mb-3" style="margin-top: -1px;">
                                            @php
                                                $semuaObat = $logPendaftaran->logFarmasi->logFarmasiDetail;
                                                $obatNonRacik = $semuaObat->filter(function($item) {
                                                    return $item->tipe !== 'EP' && $item->tipe !== 'LF';
                                                });
                                                $obatRacik = $semuaObat->filter(function($item) {
                                                    return $item->tipe === 'EP';
                                                });
                                                $totalFarmasi = array("0");
                                            @endphp

                                            <div class="table-responsive mb-3">
                                                @if(count($obatNonRacik) > 0)
                                                <div class="mb-2"><b style="color:#555;">Obat Non-Racik</b></div>
                                                <table class="table table-striped table-bordered mb-4" id="tabel-data-farmasi-non-racik-{{$riwayatPasien->id}}">
                                                    <thead>
                                                        <th style="width: 20px; text-align: center;">No</th>
                                                        <th style="width: 130px;">Nama Obat</th>
                                                        <th style="width: 50px;">Dosis</th>
                                                        <th style="width: 50px;">Jumlah</th>
                                                        <th style="width: 137px;">Cara Pemberian</th>
                                                        <th style="width: 137px;">Aturan Pakai</th>
                                                        <th style="width: 90px;">Harga Jual</th>
                                                        <th style="width: 150px;">Total</th>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($obatNonRacik as $farmasi)
                                                          <tr>
                                                            @php
                                                              $totalFarmasi[] = $farmasi->harga_jual * $farmasi->jumlah;
                                                            @endphp
                                                            <td class="text-center">{{ $loop->iteration }}</td>
                                                            <td>{{ $farmasi->nama_obat }}{{ !empty($farmasi->merek) ? ' - ' . $farmasi->merek : '' }}</td>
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
                                                              <input type="hidden" class="form-control read input-table "  name="aturan_pakai[]"  value="{{ $farmasi->aturan_pakai }}">
                                                              {{ $farmasi->aturan_pakai }}
                                                            </td>
                                                            <td style="text-align: right;">
                                                              <input type="hidden" min="0" class="form-control rupiah input-table" name="harga[]"  id="harga-{{$farmasi->id}}" value="{{ number_format($farmasi->harga_jual) }}">
                                                              {{ number_format($farmasi->harga_jual) }}
                                                            </td>
                                                            <td style="text-align: right;">
                                                              <input type="hidden" class="form-control rupiah input-table" name="total[]" id="total-{{$farmasi->id}}"  value="{{ number_format($farmasi->harga_jual * $farmasi->jumlah)}}">
                                                              {{ number_format($farmasi->harga_jual * $farmasi->jumlah) }}
                                                            </td>
                                                          </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                                @endif

                                                @if(count($obatRacik) > 0)
                                                <div class="mb-2"><b style="color:#555;">Obat Racikan</b></div>
                                                <table class="table table-striped table-bordered mb-4" id="tabel-data-farmasi-racik-{{$riwayatPasien->id}}">
                                                    <thead>
                                                        <th style="width: 20px; text-align: center;">No</th>
                                                        <th style="width: 130px;">Nama Racikan</th>
                                                        <th style="width: 50px;">Dosis</th>
                                                        <th style="width: 50px;">Jumlah</th>
                                                        <th style="width: 137px;">Cara Pemberian</th>
                                                        <th style="width: 137px;">Aturan Pakai</th>
                                                        <th style="width: 90px;">Harga Jual</th>
                                                        <th style="width: 150px;">Total</th>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($obatRacik as $farmasi)
                                                          <tr>
                                                            @php
                                                              $totalFarmasi[] = $farmasi->harga_jual;
                                                            @endphp
                                                            <td class="text-center">{{ $loop->iteration }}</td>
                                                            <td>{{ $farmasi->nama_obat }}</td>
                                                            <td>
                                                              <input type="hidden" min="0" class="form-control input-table" name="dosis[]" value="-">
                                                              -
                                                            </td>
                                                            <td style="text-align: right;">
                                                              <input type="hidden" min="0" class="form-control input-table rupiah" name="jumlah[]"  id="jumlah-{{$farmasi->id}}"  value="{{ number_format($farmasi->jumlah) }}">
                                                              {{ number_format($farmasi->jumlah) }}
                                                            </td>
                                                            <td>
                                                              <input type="hidden" class="form-control input-table"  name="cara_pemberian[]"  value="-">
                                                              -
                                                            </td>
                                                            <td>
                                                              <input type="hidden" class="form-control read input-table "  name="aturan_pakai[]"  value="{{ $farmasi->aturan_pakai }}">
                                                              {{ $farmasi->aturan_pakai }}
                                                            </td>
                                                            <td style="text-align: right;">
                                                              <input type="hidden" min="0" class="form-control rupiah input-table" name="harga[]"  id="harga-{{$farmasi->id}}" value="{{ number_format($farmasi->harga_jual) }}">
                                                              {{ number_format($farmasi->harga_jual) }}
                                                            </td>
                                                            <td style="text-align: right;">
                                                              <input type="hidden" class="form-control rupiah input-table" name="total[]" id="total-{{$farmasi->id}}"  value="{{ number_format($farmasi->harga_jual)}}">
                                                              {{ number_format($farmasi->harga_jual) }}
                                                            </td>
                                                          </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                                @endif
                                                
                                                @if(count($obatNonRacik) > 0 || count($obatRacik) > 0)
                                                <table class="table table-striped table-bordered" style="margin-top: -16px;">
                                                    <tfoot>
                                                        <tr>
                                                            <td colspan="7" class="text-right" style="width: 79.5%;"><span style="font-size: 20px;"><b>Sub Total</b></span></td>
                                                            <td class="text-right" colspan="1">
                                                                <span style="font-size: 20px;" id="subTotalFarmasi-{{$logPendaftaran->logFarmasi->id}}"><b>Rp.
                                                                {{ number_format(array_sum($totalFarmasi)) }}</b>
                                                                </span>
                                                            </td>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                                @endif
                                            </div>
                                          @else
                                            @php
                                                $totalFarmasi = array("0");
                                            @endphp
                                          @endif
                                        @else
                                            @php
                                              $totalFarmasi = array("0");
                                            @endphp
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
                                                            <th style="width: 150px;">SubTotal</th>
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
                                            @php
                                                $grandTotal = $totTarif + array_sum($totalFarmasi) + $subtotalBahan;
                                                $diskon     = array_sum($totalDiskon);
                                                $totalTagihan = $grandTotal - $diskon;
                                                $kembalian  = $logPendaftaran->logBilling->pembayaran_bersih - $logPendaftaran->logBilling->pembayaran_diskon;
                                            @endphp
                                            <div class="col-md-6">
                                              <!-- {{ $logPendaftaran->logBilling->logPendaftaran->instalasi_id }} -->
                                            </div>
                                            <div class="col-md-6">
                                              <div class="form-group row">
                                                <label for="billingSetelahDiskon" class="col-sm-4 col-form-label">Total Tagihan</label>
                                                <div class="col-sm-8">
                                                  <input type="text" class="form-control rupiah readonly" id="billingSetelahDiskon" readonly
                                                  value="{{ $isMhsNew ? 0 : number_format($totalTagihan) }}">
                                                </div>
                                              </div>
                                              <div class="form-group row">
                                                <label for="billingPembayaran" class="col-sm-4 col-form-label">Total Pembayaran</label>
                                                <div class="col-sm-8">
                                                  <input type="text" class="form-control rupiah readonly" id="billingPembayaran" readonly
                                                  value="{{ $isMhsNew ? 0 : number_format($logPendaftaran->logBilling->total_bayar) }}">
                                                </div>
                                              </div>
                                              <div class="form-group row">
                                                <label for="billingBelumBayar" class="col-sm-4 col-form-label">Belum Terbayar</label>
                                                <div class="col-sm-8">
                                                  <input type="text" class="form-control rupiah readonly" id="billingBelumBayar" readonly
                                                  value="{{ $isMhsNew ? 0 : number_format($totalTagihan - $logPendaftaran->logBilling->total_bayar) }}">
                                                </div>
                                              </div>
                                            </div>
                                            <div class="col-md-12 mt-4" id="btn-form-tindakan">
                                                <div class="btn-group float-right">
                                                    @if($logPendaftaran->logBilling->status == 'Done')
                                                    @else
                                                    <div>
                                                        <button type="button" class="btn btn-lg btn-warning" onclick="open_reset_modal();">Reset</button>
                                                        <button id="btn-bayar" type="button" class="btn btn-lg btn-secondary" onclick="pembayaran();">Pembayaran</button>
                                                        @if(auth()->user()->tipe !== 'Mahasiswa')
                                                        <button id="btn-finalisasi" type="button" class="btn btn-lg btn-success" onclick="billing_finalize_modal();">Finalisasi</button>
                                                        @endif
                                                    </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div style="margin-top: 50px;">
                                          <div class="row align-items-center">
                                            <div class="col-md-8">
                                              <span style="font-size: 20px;"><b>Pembayaran</b></span>
                                            </div>
                                            <div class="col-md-4">
                                              @if (count($logPendaftaran->logBillingBayar) > 0 )
                                              <a type="button" id="btn-cetak-billing" class="btn btn-info btn-lg text-white float-right" onclick="cetakBilling()">
                                                <i class='icon-printer'></i>&nbsp;&nbsp;Cetak
                                              </a>
                                              @endif
                                            </div>
                                          </div>
                                          <hr class="mb-3" style="margin-top: -1px;">
                                          <div class="table-responsive mb-3">
                                            <table class="table table-striped table-bordered" id="tabel-data-billing-{{$logPendaftaran->logBilling->riwayat_pasien->id}}">
                                              <thead>
                                                <th style="width: 20px; text-align: center;">No</th>
                                                <th style="width: 150px; text-align: center;">Tanggal</th>
                                                <th style="width: 200px; text-align: center;">Pembayaran Tunai</th>
                                                <th style="width: 200px; text-align: center;">Pembayaran Non-Tunai</th>
                                                <th style="width: 200px; text-align: center;">Total Pembayaran</th>
                                              </thead>
                                              <tbody>
                                                @if (count($logPendaftaran->logBillingBayar) == 0 )
                                                <tr>
                                                  <td colspan="5" style="text-align: center;">Belum ada data</td>
                                                </tr>
                                                @else
                                                  @foreach($logPendaftaran->logBillingBayar as $logBayar)
                                                  <tr>
                                                    <td style="width: 20px; text-align: center;">{{ $loop->iteration }}</td>
                                                    <td style="text-align: center;">{{ Carbon\Carbon::create(date('Y-m-d', strtotime($logBayar->pembayaran_tanggal)))->locale('id')->isoFormat('Do MMMM YYYY') }}</td>
                                                    <td style="text-align: right;">{{ $isMhsNew ? 0 : number_format($logBayar->pembayaran_tunai) }}</td>
                                                    <td style="text-align: right;">{{ $isMhsNew ? 0 : number_format($logBayar->pembayaran_debit_nominal) }}</td>
                                                    <td style="text-align: right;">{{ $isMhsNew ? 0 : number_format($logBayar->pembayaran_tunai + $logBayar->pembayaran_debit_nominal) }}</td>
                                                  </tr>
                                                  @endforeach
                                                @endif
                                              </tbody>
                                              <tfoot>
                                                <tr>
                                                  <td colspan="4" style="text-align: right; font-weight: bold; font-size: 20px;">Total Pembayaran</td>
                                                  <td style="text-align: right; font-weight: bold; font-size: 20px;">{{ $isMhsNew ? 0 : number_format($logPendaftaran->logBilling->total_bayar) }}</td>
                                                </tr>
                                              </tfoot>
                                            </table>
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
                                    @if($logPendaftaran->logBilling->riwayat_pasien->rujukan_ke<>null)
                                        <tr>
                                            <td>Poli/Unit</td>
                                            <td>:</td>
                                            <td>{{ $logPendaftaran->logBilling->riwayat_pasien->rujukan_ke->riwayat_pasien_asal->log_type }}</td>
                                            </tr>
                                        <tr>
                                            <td>Keterangan</td>
                                            <td>:</td>
                                            <td>{{ $logPendaftaran->logBilling->riwayat_pasien->rujukan_ke->description }}</td>
                                        </tr>
                                    @endif
                                </table>
                            </div>
                            <div class="col-md-6 col-12">
                                <b>Rujukan Ke</b>
                                <table>
                                    @if ($logPendaftaran->logBilling->riwayat_pasien->rujukan_dari<>null)
                                        <tr>
                                            <td>Poli/Unit</td>
                                            <td>:</td>
                                            <td>{{ $logPendaftaran->logBilling->riwayat_pasien->rujukan_dari->riwayat_pasien_rujukan->log_type }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Keterangan</td>
                                            <td>:</td>
                                            <td>{{ $logPendaftaran->logBilling->riwayat_pasien->rujukan_dari->description }}</td>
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

<div class="modal" id="modal-tindakan-edit">
    <div class="modal-dialog">
        <div class="modal-content">
            <div id="header-modal" class="modal-header">
                <h4 class="modal-title" id="modal-title">Edit Data Tindakan</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="form-tindakan-edit" data-parsley-validate method="POST" action="{{ action('TindakanController@updateDiskonLogTindakanByID') }}">
                    @csrf
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group form-inline">
                              <label class="col-md-4 col-form-label" style="text-align: left;">Kode</label>
                              <div class="col-md-8 p-0">
                                <input id="log_tindakan_id" name="log_tindakan_id" type="hidden">
                                <input type="text" id="kode_tindakan" class="form-control input-full" placeholder="Kode" readonly>
                              </div>
                            </div>
                            <div class="form-group form-inline">
                              <label class="col-md-4 col-form-label" style="text-align: left;">Nama Tindakan</label>
                              <div class="col-md-8 p-0">
                                <input type="text" id="nama_tindakan" class="form-control input-full" placeholder="Nama Tindakan" readonly>
                              </div>
                            </div>
                            <div class="form-group form-inline hidden">
                              <label class="col-md-4 col-form-label" style="text-align: left;">Variable Cost</label>
                              <div class="col-md-8 p-0">
                                <input type="text" id="variable_cost" name="variable_cost" class="form-control input-full rupiah" placeholder="" value="0" required data-parsley-errors-messages-disabled>
                              </div>
                            </div>
                            <div class="form-group form-inline hidden">
                              <label class="col-md-4 col-form-label" style="text-align: left;">Fix Cost</label>
                              <div class="col-md-8 p-0">
                                <input type="text" id="fixed_cost" name="fixed_cost" class="form-control input-full rupiah" placeholder="" value="0" required data-parsley-errors-messages-disabled>
                              </div>
                            </div>
                            <div class="form-group form-inline hidden">
                              <label class="col-md-4 col-form-label" style="text-align: left;">DSC Cost</label>
                              <div class="col-md-8 p-0">
                                <input type="text" id="dsc_cost" name="dsc_cost" class="form-control input-full rupiah" placeholder="" value="0" required data-parsley-errors-messages-disabled>
                              </div>
                            </div>
                            <div class="form-group form-inline hidden">
                              <label class="col-md-4 col-form-label" style="text-align: left;">Lab Dental Cost</label>
                              <div class="col-md-8 p-0">
                                <input type="text" id="lab_cost" name="lab_cost" class="form-control input-full rupiah" placeholder="" value="0" required data-parsley-errors-messages-disabled>
                              </div>
                            </div>
                            <div class="form-group form-inline hidden">
                              <label class="col-md-4 col-form-label" style="text-align: left;">Laba</label>
                              <div class="col-md-8 p-0">
                                <input type="text" id="laba" name="laba" class="form-control input-full rupiah" placeholder="" value="0" required data-parsley-errors-messages-disabled>
                              </div>
                            </div>
                            <div class="form-group form-inline hidden">
                              <label class="col-md-4 col-form-label" style="text-align: left;">Jasa Medis</label>
                              <div class="col-md-8 p-0">
                                <input type="text" id="jasa_medis" name="jasa_medis" class="form-control input-full rupiah" placeholder="" value="0" required data-parsley-errors-messages-disabled>
                              </div>
                            </div>
                            <div class="form-group form-inline">
                              <label class="col-md-4 col-form-label" style="text-align: left;">Tarif Awal</label>
                              <div class="col-md-8 p-0">
                                <input type="text" id="tarif_awal" name="tarif_awal" class="form-control input-full rupiah readonly" placeholder="" value="0" disabled required data-parsley-errors-messages-disabled>
                              </div>
                            </div>
                            <div class="form-group form-inline">
                              <label class="col-md-4 col-form-label" style="text-align: left;">Diskon RSIGM</label>
                              <div class="col-md-3 col-4 pl-0 pr-2">
                                <div class="input-group">
                                  <input type="text" id="diskon_rsigm_pr" name="diskon_rsigm_pr" class="form-control rupiah" placeholder="" value="0" onkeyup="hitungDiskonEdit('rsigm', 'persen');">
                                  <div class="input-group-append">
                                    <span class="input-group-text">%</span>
                                  </div>
                                </div>
                              </div>
                              <div class="col-md-5 col-8 pl-2 pr-0">
                                <input type="text" id="diskon_rsigm_rp" name="diskon_rsigm_rp" class="form-control input-full rupiah" placeholder="" value="0" onkeyup="hitungDiskonEdit('rsigm', 'rupiah');" required data-parsley-errors-messages-disabled>
                              </div>
                            </div>
                            <div class="form-group form-inline">
                              <label class="col-md-4 col-form-label" style="text-align: left;">Diskon Jasa Medis</label>
                              <div class="col-md-3 col-4 pl-0 pr-2">
                                <div class="input-group">
                                  <input type="text" id="diskon_jasa_medis_pr" name="diskon_jasa_medis_pr" class="form-control rupiah" placeholder="" value="0" onkeyup="hitungDiskonEdit('jasa_medis', 'persen');">
                                  <div class="input-group-append">
                                    <span class="input-group-text">%</span>
                                  </div>
                                </div>
                              </div>
                              <div class="col-md-5 col-8 pl-2 pr-0">
                                <input type="text" id="diskon_jasa_medis_rp" name="diskon_jasa_medis_rp"  class="form-control input-full rupiah" placeholder="" value="0" onkeyup="hitungDiskonEdit('jasa_medis', 'rupiah');" required data-parsley-errors-messages-disabled>
                              </div>
                            </div>
                            <div class="form-group form-inline">
                              <label class="col-md-4 col-form-label" style="text-align: left;">Tarif Akhir</label>
                              <div class="col-md-8 p-0">
                                <input type="text" id="tarif_akhir" name="tarif_akhir" class="form-control input-full rupiah readonly" placeholder="" value="0" disabled required data-parsley-errors-messages-disabled>
                              </div>
                            </div>
                            <div class="form-group form-inline">
                              <label class="col-md-4 col-form-label" style="text-align: left;">Tarif Pembulatan</label>
                              <div class="col-md-8 p-0">
                                <input type="text" id="tarif_pembulatan" name="tarif_pembulatan" class="form-control input-full rupiah readonly" placeholder="" value="0" disabled required data-parsley-errors-messages-disabled>
                              </div>
                            </div>
                            <div class="form-group form-inline">
                              <label class="col-md-4 col-form-label" style="text-align: left;">Jumlah</label>
                              <div class="col-md-8 p-0">
                                <input type="text" id="jumlah" name="jumlah" class="form-control input-full readonly text-right" placeholder="" value="0" disabled required data-parsley-errors-messages-disabled>
                              </div>
                            </div>
                            <div class="form-group form-inline">
                              <label class="col-md-4 col-form-label" style="text-align: left;">Total Tarif</label>
                              <div class="col-md-8 p-0">
                                <input type="text" id="total_tarif" name="total_tarif" class="form-control input-full rupiah readonly" placeholder="" value="0" disabled required data-parsley-errors-messages-disabled>
                              </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Kembali</button>
                <button id="btn-simpan-tindakan-edit" type="button" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal pembayaran -->
<div class="modal" id="modal-pembayaran">
  <div class="modal-dialog">
    <div class="modal-content">
      <div id="header-modal" class="modal-header">
        <h4 class="modal-title" id="modal-title">Pembayaran Tagihan</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form id="form-pembayaran" data-parsley-validate method="POST"
          action="{{ action('BillingController@insertPembayaran') }}">
          @csrf
          <div class="row">
            <div class="col-md-12">
              <div class="form-group form-inline">
                <label class="col-md-5 col-form-label" style="text-align: left;">Metode Pembayaran</label>
                <div class="col-md-7 p-0">
                  <select name="metode_pembayaran" id="metode_pembayaran" class="form-control w-100">
                    <option value="Cash">Cash</option>
                    <option value="Debit">Debit</option>
                    <option value="Transfer/QRIS">Transfer/QRIS</option>
                    <option value="Prospektif Payment">Prospektif Payment</option>
                    <option value="Deposit">Deposit</option>
                    <option value="JKN">JKN</option>
                    <option value="Asuransi">Asuransi</option>
                    <option value="Klaim Yayasan">Klaim Yayasan</option>
                  </select>
                </div>
              </div>
              <div class="form-group form-inline">
                <label class="col-md-5 col-form-label" style="text-align: left;">Total Tagihan</label>
                <div class="col-md-7 p-0">
                  <input id="log_pendaftaran_id" name="log_pendaftaran_id" type="hidden" value="{{ $logPendaftaran->id }}">
                  <input id="log_billing_id" name="log_billing_id" type="hidden" value="{{ $logPendaftaran->logBilling->id }}">
                  <input id="pasien_id" name="pasien_id" type="hidden" value="{{ $logPendaftaran->pasien_id }}">
                  <input id="pembayaran_total" name="pembayaran_total" type="hidden" value="{{ $grandTotal }}">
                  <input id="pembayaran_diskon" name="pembayaran_diskon" type="hidden" value="{{ $diskon }}">
                  <input id="pembayaran_bersih" name="pembayaran_bersih" type="hidden" value="{{ $totalTagihan }}">
                  <input type="text" id="total_tagihan" class="form-control input-full rupiah" placeholder="Total Tagihan" readonly>
                </div>
              </div>
              @if ($logPendaftaran->instalasi_id == 4)
                <div class="form-group form-inline">
                  <label class="col-md-5 col-form-label" style="text-align: left;">Saldo Deposit</label>
                  <div class="col-md-7 p-0">
                    <input id="mahasiswa_id" name="mahasiswa_id" type="hidden" value="{{ $logPendaftaran->log_klinik_integrasi->mahasiswa->id }}">
                    <input type="text" id="saldo_deposit" class="form-control input-full rupiah" placeholder="" value="{{ number_format($logPendaftaran->log_klinik_integrasi->mahasiswa->deposit) }}" readonly>
                  </div>
                </div>
                <div class="form-group form-inline">
                  <label class="col-md-5 col-form-label" style="text-align: left;">Pembayaran Non-Tunai</label>
                  <div class="col-md-7 p-0">
                    <input type="text" id="pembayaran_non_tunai" name="pembayaran_non_tunai" class="form-control input-full rupiah" value="0" placeholder="Pembayaran Non-Tunai"
                    required data-parsley-errors-messages-disabled onkeyup="updateKembalian()">
                  </div>
                </div>
              @endif
              <div class="form-group form-inline">
                <label class="col-md-5 col-form-label" style="text-align: left;">Pembayaran Tunai</label>
                <div class="col-md-7 p-0">
                  <input type="text" id="pembayaran_tunai" name="pembayaran_tunai" class="form-control input-full rupiah" value="0" placeholder="Pembayaran Tunai"
                  required data-parsley-errors-messages-disabled onkeyup="updateKembalian()">
                </div>
              </div>
              <div class="form-group form-inline">
                <label class="col-md-5 col-form-label" style="text-align: left;">Kembalian</label>
                <div class="col-md-7 p-0">
                  <input type="text" id="kembalian" class="form-control input-full rupiah"
                    placeholder="" value="0" readonly>
                </div>
              </div>
              @if($logPendaftaran->referensi_id > 0 || $logPendaftaran->instalasi_id == 4)
                <div class="form-group form-inline">
                  <div class="col-md-12">
                    <div class="form-check">
                      <label class="form-check-label float-left">
                        <input class="form-check-input" id="dengan_deposit" name="dengan_deposit" type="checkbox"
                          onclick="checkJenisPembayaran();" {{ $logPendaftaran->log_klinik_integrasi->mahasiswa->deposit>0 ? 'checked' : '' }}/>
                        <span class="form-check-sign">Pembayaran dengan Deposit</span>
                      </label>
                    </div>
                  </div>
                </div>
              @endif
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Batal</button>
        <button id="btn-simpan-pembayaran" type="button" class="btn btn-primary" onclick="simpanPembayaran();">Simpan Pembayaran</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="billing-finalize-modal">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header card-success text-center" style="font-size: 20px;">
                <div class="modal-title" style="font-size: 20px;">
                    Finalisasi Data Billing
                </div>
            </div>
            <div class="modal-body">
                <div class="text-center">
                    <div class="alert alert-warning" role="alert" style="font-size: 20px;">
                        Setelah finalisasi, semua unit akan terfinalisasi. Data tidak dapat diubah lagi.
                        <br>
                        Apakah anda yakin untuk melakukan finalisasi?
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-success" data-dismiss="modal"
                    onclick="simpanData('1');">Finalisasi</button>
            </div>
        </div>
    </div>
</div>

@push('javascript')
    @if($logPendaftaran->referensi_id != '' || $logPendaftaran->referensi_id != null || $logPendaftaran->instalasi_id == 4)

        <script>
            $(document).ready(function() {
                if (numeral($('#billingBelumBayar').val()).value() > 0) {
                  $('#btn-finalisasi').prop('disabled', true);
                } else {
                  $('#btn-bayar').prop('disabled', true);
                }
                // updateTotalAkhir();
                checkJenisPembayaran();
            });
        </script>
    @endif

    <script>
        function billing_finalize_modal() {
            $('#billing-finalize-modal').modal('show');
        };

        function pembayaran() {
          $('#total_tagihan').val($('#billingBelumBayar').val());
          updateKembalian();
          $('#modal-pembayaran').modal('show');
        }

        function updateKembalian() {
          var kembalian = numeral($('#pembayaran_tunai').val()).value() + numeral($('#pembayaran_non_tunai').val()).value() - numeral($('#total_tagihan').val()).value();
          $('#kembalian').val(numeral(kembalian).format());
        }

        function getDetailTindakan(id_tindakan) {
            $.ajax({
                type:     'ajax',
                method:   'get',
                url:      '{{ action("TindakanController@getTindakanById") }}',
                data:     {
                            "_token": "{{ csrf_token() }}",
                            "id": id_tindakan
                            },
                async:    true,
                dataType: 'json',
                success:  function(response){
                    $('#modal-tindakan-edit').modal('show');
                    $('#log_tindakan_id').val(response.data.id);
                    $('#kode_tindakan').val(response.data.kode_tindakan);
                    $('#nama_tindakan').val(response.data.nama_tindakan);
                    $('#variable_cost').val(numeral(parseInt(response.data.variable_cost)).format());
                    $('#dsc_cost').val(numeral(parseInt(response.data.dsc_cost)).format());
                    $('#lab_cost').val(numeral(parseInt(response.data.lab_cost)).format());
                    $('#fixed_cost').val(numeral(parseInt(response.data.fixed_cost)).format());
                    $('#laba').val(numeral(parseInt(response.data.laba)).format());
                    $('#jasa_medis').val(numeral(parseInt(response.data.jasa_medis)).format());
                    $('#tarif_awal').val(numeral(parseInt(response.data.harga_jual) + parseInt(response.data.jasa_medis) + parseInt(response.data.lab_cost)).format());
                    $('#diskon_rsigm_pr').val(numeral(parseInt(response.data.diskon_laba_pr)).format());
                    $('#diskon_rsigm_rp').val(numeral(parseInt(response.data.diskon_laba_rp)).format());
                    $('#diskon_jasa_medis_pr').val(numeral(parseInt(response.data.diskon_jasa_medis_pr)).format());
                    $('#diskon_jasa_medis_rp').val(numeral(parseInt(response.data.diskon_jasa_medis_rp)).format());
                    $('#tarif_akhir').val(numeral(parseInt(response.data.tarif)).format());
                    $('#tarif_pembulatan').val(numeral(parseInt(response.data.tarif_pembulatan)).format());
                    $('#jumlah').val(numeral(parseInt(response.data.jumlah)).format());
                    $('#total_tarif').val(numeral(parseInt(response.data.total_tarif)).format());
                    if (parseInt(response.data.variable_cost) + parseInt(response.data.fixed_cost) == 0) {
                        $('#diskon_rsigm_pr').attr('disabled', 'disabled');
                        $('#diskon_rsigm_rp').attr('disabled', 'disabled');
                    }
                    if (parseInt(response.data.jasa_medis) == 0) {
                        $('#diskon_jasa_medis_pr').attr('disabled', 'disabled');
                        $('#diskon_jasa_medis_rp').attr('disabled', 'disabled');
                    }
                },
                error: function(response){
                    swal({
                        title:  response.message,
                        type:   'error',
                        icon:   'error'
                    });
                }
            });
        }

        function hitungDiskonEdit(jenis_diskon, tipe_diskon) {
            // jenis_diskon = rsigm/jasa_medis;
            // tipe_diskon = persen/rupiah;
            var variable_cost = numeral($('#variable_cost').val()).value();
            var dsc_cost = numeral($('#dsc_cost').val()).value();
            var fixed_cost = numeral($('#fixed_cost').val()).value();
            var total_cost = variable_cost + fixed_cost + dsc_cost;
            var lab_cost = numeral($('#lab_cost').val()).value();
            var laba = numeral($('#laba').val()).value();
            var jasa_medis = numeral($('#jasa_medis').val()).value();
            var total_tarif_awal = variable_cost + fixed_cost + dsc_cost + lab_cost + laba + jasa_medis;
            $('#tarif_awal').val(numeral(total_tarif_awal).format());

            if (jenis_diskon=='rsigm') {
                var diskon_jasa_medis_rp = numeral($('#diskon_jasa_medis_rp').val()).value();
                if (tipe_diskon=='persen') {
                    var diskon_rsigm_pr = numeral($('#diskon_rsigm_pr').val()).value();
                    var diskon_rsigm_rp = total_cost * diskon_rsigm_pr / 100;
                    $('#diskon_rsigm_rp').val(numeral(diskon_rsigm_rp).format());
                } else {
                    var diskon_rsigm_rp = numeral($('#diskon_rsigm_rp').val()).value();
                    var diskon_rsigm_pr = diskon_rsigm_rp / laba * 100;
                    $('#diskon_rsigm_pr').val(numeral(diskon_rsigm_pr).format());
                }
            } else {
                var diskon_rsigm_rp = numeral($('#diskon_rsigm_rp').val()).value();
                if (tipe_diskon=='persen') {
                    var diskon_jasa_medis_pr = numeral($('#diskon_jasa_medis_pr').val()).value();
                    var diskon_jasa_medis_rp = jasa_medis * diskon_jasa_medis_pr / 100;
                    $('#diskon_jasa_medis_rp').val(numeral(diskon_jasa_medis_rp).format());
                } else {
                    var diskon_jasa_medis_rp = numeral($('#diskon_jasa_medis_rp').val()).value();
                    var diskon_jasa_medis_pr = diskon_jasa_medis_rp / jasa_medis * 100;
                    $('#diskon_jasa_medis_pr').val(numeral(diskon_jasa_medis_pr).format());
                }
            }
            var total_tarif_akhir = variable_cost + fixed_cost + dsc_cost + lab_cost + laba + jasa_medis - diskon_rsigm_rp - diskon_jasa_medis_rp;
            var tarif_pembulatan = Math.ceil(total_tarif_akhir / 1000) * 1000;
            var jumlah = numeral($('#jumlah').val()).value();
            var total_tarif = jumlah * tarif_pembulatan;

            $('#tarif_akhir').val(numeral(total_tarif_akhir).format());
            $('#tarif_pembulatan').val(numeral(tarif_pembulatan).format());
            $('#total_tarif').val(numeral(total_tarif).format());
        }

        $('#btn-simpan-tindakan-edit').on('click', function() {
            if ($('#form-tindakan-edit').parsley().validate() == true) {
                $('#overlay').show();
                $('.readonly').removeAttr('disabled')
                $('#form-tindakan-edit').ajaxForm({
                    success: function (response) {
                        if (response.status == true) {
                            let url = window.location.href;
                            url = url.replace('/billing', '');
                            location.replace(url + '/billing');
                        } else {
                            swal({
                                title: response.message,
                                type: 'error',
                                icon: 'error'
                            });
                        }
                        $('#overlay').hide();
                    },
                    error: function () {
                        swal({
                            title: $('.modal-title').html(),
                            type: 'error',
                            icon: 'error'
                        });
                        $('#overlay').hide();
                    }
                }).submit();
            }
        });

        function checkAllGrandTotal() {
            var billingGrandTotal = 0;
            var grandTotalFarmasi = $('#grandTotalFarmasi').val();
            @foreach($logPendaftaran->logTindakan as $dataBillingJs)
                billingGrandTotal += numeral($('#totalTarif-{{$dataBillingJs->id}}-{{$dataBillingJs->log_id}}').val()).value();
            @endforeach
            $('#billingGrandTotal').val(numeral(parseInt(billingGrandTotal) + parseInt(grandTotalFarmasi)).format('0,0'));
            $('#billingGrandTotalAsli').val(parseInt(billingGrandTotal) + parseInt(grandTotalFarmasi));
        }

        function updateSubTotal(log_id) {
            var subTotal = 0;
            @foreach($logPendaftaran->logTindakan as $dataBillingSubTotal)
                subTotal += numeral($('#totalTarif-{{$dataBillingSubTotal->id}}-' + log_id).val()).value();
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
            $('#totalTarif-' + id + '-' + log_id).val(numeral(numeral($('#jumlah-' + id).val()).value() * numeral($('#tarifPembulatan-' + id + '-' + log_id).val()).value()).format('0,0'));
            checkAllGrandTotal();
            updateTotalAkhir();
            updateSubTotal(log_id);
        }

        function updateTotalAkhir() {
            var billingGrandTotal   = numeral($('#billingGrandTotalAsli').val()).value();
            var billingDiskon       = numeral($('#billingDiskon').val()).value();
            var hasilDiskon         = Math.ceil((billingGrandTotal - billingDiskon) / 1000) * 1000;
            $('#billingSetelahDiskon').val(numeral(hasilDiskon).format('0,0'));
            var bayar               = $('#billingBayar').val();
            var kembalian = numeral(bayar).value() - (hasilDiskon);
            if (kembalian < 0) {
                $('#billingKembalian').val(numeral(kembalian).format('0,0'));
                $('#btn-simpan-billing').prop('disabled', true);
            } else {
                $('#billingKembalian').val(numeral(kembalian).format('0,0'));
                $('#btn-simpan-billing').prop('disabled', false);
            }

            @if($logPendaftaran->log_klinik_integrasi != null)
              @if($logPendaftaran->log_klinik_integrasi->mahasiswa != null)
                var saldo = "{{ $logPendaftaran->log_klinik_integrasi->mahasiswa->deposit }}";
              @else
                var saldo = 0;
              @endif
            @else
              var saldo = 0;
            @endif

            $('#transaksi-info-mahasiswa').val(numeral(saldo - $('#billingSetelahDiskon').val()).format('0,0'));
        }

        @foreach($logPendaftaran->logTindakan as $dataBillingJs)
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

            $('#jumlah-{{$dataBillingJs->id}}').on('keyup', function () {
                updateTarif("{{ $dataBillingJs->id }}", "{{ $dataBillingJs->log_id }}");
            });
        @endforeach

        function simpanData(finalize){
            $('#overlay').show();
            var form_data = $('#logTindakanForm').serialize();
            $.ajax({
                url: "{{ url('pendaftaran/billing/update') }}",
                type: "POST",
                data: form_data+"&finalize="+finalize,
                success: function (response) {
                    if (response.status) {
                        $('#overlay').hide();
                        swal({
                            title: response.message,
                            type: 'success',
                            icon: 'success'
                        }).then((Confirm) => {
                            $( "#btn-form-tindakan" ).load(window.location.href + " #btn-form-tindakan" );
                            if(response.final) {
                                $('#logTindakanForm :input').prop('disabled', true);
                                $('#billingBayar').prop('disabled', true);
                                $('#billingDiskon').prop('disabled', true);
                            }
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

        function simpanPembayaran() {
            if ($('#form-pembayaran').parsley().validate() == true) {
              $('#overlay').show();
              $('#form-pembayaran').ajaxForm({
                success: function (response) {
                  if (response.status == true) {
                    swal({
                      title: response.message,
                      type: 'success',
                      icon: 'success'
                    }).then((Confirm) => {
                      let url = window.location.href;
                      url = url.replace('/billing', '');
                      location.replace(url + '/billing');
                    });
                  } else {
                    swal({
                      title: response.message,
                      type: 'error',
                      icon: 'error'
                    });
                  }
                  $('#overlay').hide();
                },
                error: function () {
                  swal({
                    type: 'error',
                    icon: 'error'
                  });
                  $('#overlay').hide();
                }
              }).submit();
            }
          }
    </script>

    @if(empty($logPendaftaran->logTindakan) && empty($logPendaftaran->logFarmasi))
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
            window.open("{{ url('pendaftaran/billing/cetakPdf?') }}" + "dataLogId=" + filterId + "&id=" + "{{ $logPendaftaran->id }}" + "&_blank");
        }

        function checkJenisPembayaran() {
            var check = document.getElementById("dengan_deposit").checked;
            if (check) {
                if (numeral($('#pembayaran_non_tunai').val()).value() == 0) {
                  $('#pembayaran_non_tunai').val($('#billingBelumBayar').val());
                }
                $('#pembayaran_tunai').val(0);
                $('#pembayaran_tunai').prop('disabled', true);
                $('#pembayaran_non_tunai').prop('disabled', false);
            } else {
                if (numeral($('#pembayaran_tunai').val()).value() == 0) {
                  $('#pembayaran_tunai').val($('#billingBelumBayar').val());
                }
                $('#pembayaran_non_tunai').val(0);
                $('#pembayaran_tunai').prop('disabled', false);
                $('#pembayaran_non_tunai').prop('disabled', true);
            }
            updateKembalian();
        }
    </script>

    @if($logPendaftaran->logBilling->pembayaran_status != 'Done')
        <script>
            $('#billingBayar').prop('disabled', false);
        </script>
    @else
        <script>
            $('#billingBayar').prop('disabled', true);
        </script>
    @endif
@endpush
