<style>
  /* ---- Input & select dalam tabel farmasi ---- */
  .farmasi-table input[type="text"].form-control,
  .farmasi-table select.form-control,
  .farmasi-table .form-control {
    height: 41px !important;
    font-size: 14px !important;
    padding: 8px 10px !important;
    border: 1px solid #ced4da !important;
    border-radius: 4px !important;
    box-sizing: border-box !important;
    width: 100% !important;
    line-height: 1.5 !important;
  }

  /* ---- Field disabled / readonly ---- */
  .farmasi-table input.form-control:disabled,
  .farmasi-table input.form-control[disabled],
  .farmasi-table select.form-control:disabled {
    background-color: #f8f9fa !important;
    color: #495057 !important;
    cursor: default !important;
    border-color: #e9ecef !important;
  }

  /* ---- Tabel ---- */
  .farmasi-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 14px;
    table-layout: auto;
  }
  .farmasi-table th {
    background-color: #f8f9fa;
    font-weight: 600;
    font-size: 14px;
    padding: 9px 8px;
    border-bottom: 2px solid #dee2e6;
    border-top: 1px solid #dee2e6;
    white-space: nowrap;
    vertical-align: middle;
    text-align: left;
  }
  .farmasi-table td {
    padding: 5px 6px;
    vertical-align: middle;
    border-bottom: 1px solid #f0f0f0;
  }
  .farmasi-table tfoot th {
    background-color: #f8f9fa;
    border-top: 2px solid #dee2e6;
    padding: 8px;
  }

  /* ---- Section title ---- */
  .farmasi-section-title {
    font-size: 14px;
    font-weight: 700;
    margin: 18px 0 8px;
    padding-bottom: 4px;
    border-bottom: 1px solid #dee2e6;
    color: #343a40;
  }

  /* ---- Dropdown batch (AKTIF) ---- */
  .farmasi-table select.select-batch {
    height: 41px !important;
    font-size: 14px !important;
    padding: 8px 10px !important;
    border: 1px solid #28a745 !important;
    border-radius: 4px !important;
    background-color: #f0fff4 !important;
    color: #155724 !important;
    cursor: pointer !important;
    width: 100% !important;
    line-height: 1.5 !important;
  }
  .farmasi-table select.select-batch:focus {
    outline: 0;
    border-color: #1D9E75 !important;
    box-shadow: 0 0 0 .15rem rgba(40,167,69,.25);
  }
  .farmasi-table select.select-batch.is-invalid {
    border-color: #dc3545 !important;
    background-color: #fff5f5 !important;
  }

  /* ---- Info stok ---- */
  .batch-stock-info {
    font-size: 11px;
    margin-top: 2px;
    color: #6c757d;
    min-height: 14px;
    line-height: 1.3;
  }
  .batch-stock-info.ok   { color: #1D9E75; font-weight: 500; }
  .batch-stock-info.warn { color: #e67e22; font-weight: 500; }
  .batch-stock-info.err  { color: #dc3545; font-weight: 500; }

  /* ---- FEFO Preview ---- */
  .fefo-preview-table { overflow-x: auto; max-width: 100%; }
  .fefo-preview-table table { margin-bottom: 2px !important; }
  .fefo-preview-table th,
  .fefo-preview-table td    { padding: 2px 5px !important; font-size: 11px; white-space: nowrap; }
  .fefo-preview-table thead { background: #e9f7ef; }
  .fefo-row-ok   { background: #f0fff4; }
  .fefo-row-warn { background: #fff8e1; }
  .fefo-kurang   { color: #dc3545; font-size: 11px; font-weight: 600; margin-top: 2px; }

  /* ---- Badge luar formularium ---- */
  .badge-luar-formularium {
    display: inline-block;
    font-size: 11px;
    padding: 2px 7px;
    border-radius: 3px;
    background-color: #fff3cd;
    color: #856404;
    border: 1px solid #ffc107;
    font-weight: 500;
    white-space: nowrap;
  }

  /* ---- Kolom header batch ---- */
  .th-batch {
    color: #155724 !important;
    background-color: #e8f8f2 !important;
  }

  /* ---- Tombol print label ---- */
  .btn-print-label {
    font-size: 13px;
    padding: 5px 10px;
    border-radius: 4px;
    white-space: nowrap;
    height: 41px;
    display: inline-flex;
    align-items: center;
    gap: 4px;
  }

  /* ---- Racik: baris komposisi ---- */
  .tr-komposisi > td:first-child,
  .tr-komposisi > td:nth-child(2) { background-color: #fafafa; }
  .tr-komposisi td { border-bottom: 1px solid #f0f0f0; }

  /* ---- Racik: baris extra ---- */
  .tr-racik-extra td {
    background-color: #f0fff4;
    border-bottom: 2px solid #dee2e6 !important;
    padding: 6px 8px;
    vertical-align: top;
  }
  .racik-extra-label {
    font-size: 12px;
    font-weight: 600;
    color: #6c757d;
    display: block;
    margin-bottom: 3px;
    min-height: 28px;
    line-height: 1.3;
  }

  /* ---- Section luar formularium ---- */
  .section-luar-formularium {
    background-color: #fffdf0;
    border: 1px dashed #ffc107;
    border-radius: 4px;
    padding: 12px;
    margin-top: 16px;
  }
  .section-luar-formularium .farmasi-section-title {
    color: #856404;
    border-bottom-color: #ffc107;
  }
</style>

<div class="row">
  <div class="col-md-12">
    <div class="card mt-5">
      <div class="card-header-custom">Farmasi</div>
      <div class="card-body">
        <div class="tab-content" id="pills-tabContent"
             style="border:1px solid #ebedf2; padding:16px;
                    box-shadow:0px 5px 10px 0px rgba(69,65,78,0.1);">

          @if(count($logPendaftaran->logFarmasi->logFarmasiDetail) == 0)

            <span style="font-size:18px; font-weight:bold;">Belum ada data</span>
            <hr>

          @else

            @if(isset($dataSpesialis))
              <p style="font-size:16px; font-weight:600; margin-bottom:4px;">
                {{ $dataSpesialis['nama'] }}
              </p>
              <hr style="margin-top:0;">
            @endif

            <form id="farmasi-form" method="POST" action="">
              {{ csrf_field() }}
              {{ method_field('POST') }}
              <input type="hidden" name="riwayatPasienId" value="{{ $riwayatPasien->id }}">
              <input type="hidden" name="log_farmasi_id"  value="{{ $logPendaftaran->logFarmasi->id }}">

              @php
                $grandTotal   = 0;
                $totalObat    = 0;
                $allDetail    = ($logPendaftaran->logFarmasi && $logPendaftaran->logFarmasi->logFarmasiDetail)
                                ? $logPendaftaran->logFarmasi->logFarmasiDetail
                                : collect();
                $logResep     = \App\LogResep::where('log_pendaftaran_id', $logPendaftaran->id)->first();
                $resepDetails = $logResep ? \App\LogResepDetail::where('log_resep_id', $logResep->id)->get() : collect();

                $nonRacikList = $allDetail->filter(function($d) { return $d->obat_id != 0 && !in_array($d->tipe, ['SD', 'EP', 'LF']); })->unique('obat_id')->values();
                $luarFormList = $allDetail->filter(function($d) { return $d->tipe === 'LF'; })->values();
                // Ambil grup racikan dari log_resep_detail
                $racikParents = $resepDetails->filter(function($item) {
                    return in_array($item->tipe, ['SD', 'EP']);
                });
                // Siapkan data untuk ditampilkan
                $racikGroups = [];
                foreach ($racikParents as $parent) {
                    $groupId = $parent->racikan_reference;
                    $komponenList = $parent->komponen_racikan ?? collect();
                    if ($komponenList->isNotEmpty()) {
                        foreach ($komponenList as $komponen) {
                            $komponen->jumlah_racik    = $parent->jumlah;
                            $komponen->aturan_pakai    = $parent->aturan_pakai;
                            $komponen->catatan_racik   = $parent->keterangan;
                            $komponen->metode_racikan  = $parent->metode_racikan;
                            $komponen->farmasi_parent_id = null;
                        }
                        $racikGroups[$groupId] = $komponenList;
                    }
                }
                // Jika sudah disimpan di farmasi, ambil batch dari log_farmasi_racikan_detail
                foreach ($racikGroups as $groupId => $komposisiList) {
                    $farmasiParent = $allDetail->whereIn('tipe', ['SD', 'EP'])->where('racikan_reference', $groupId)->first();
                    if ($farmasiParent) {
                        $savedComponents = \App\LogFarmasiRacikanDetail::where('log_farmasi_detail_id', $farmasiParent->id)->get();
                        foreach ($komposisiList as $komposisi) {
                            $komposisi->farmasi_parent_id = $farmasiParent->id;
                            $saved = $savedComponents->where('obat_id', $komposisi->obat_id)->first();
                            if ($saved) {
                                $komposisi->nomor_batch      = $saved->nomor_batch;
                                $komposisi->expired_date     = $saved->expired_date;
                                $komposisi->jumlah_terpenuhi = $saved->jumlah;
                            }
                        }
                    }
                }
              @endphp

              <!-- SECTION 1 : OBAT NON RACIK -->
              <p class="farmasi-section-title">Obat Non Racik</p>

              <div class="table-responsive mb-2">
                <table class="farmasi-table table table-striped table-bordered">
                  <thead>
                    <tr>
                      <th style="width:36px; text-align:center;">No</th>
                      <th style="min-width:160px;">Nama Obat</th>
                      <th class="th-batch" style="min-width:110px;">Batch</th>
                      <th style="width:70px;">Jumlah</th>
                      <th style="width:80px;">Satuan</th>
                      <th style="min-width:140px;">Aturan Pakai</th>
                      <th style="min-width:140px;">Catatan</th>
                      <th style="width:100px;">Harga Satuan</th>
                      <th style="width:100px;">Total Harga</th>
                      <th style="min-width:140px; color:#155724;">Catatan Label</th>
                      <th style="width:100px; text-align:center;"><i class="icon-grid"></i></th>
                    </tr>
                  </thead>
                  <tbody>
                    @php $noNonRacik = 0; $totalNonRacik = 0; @endphp

                    @forelse($nonRacikList as $farmasi)
                      @php
                        $noNonRacik++;
                        $subtotalBaris  = $farmasi->harga_jual * $farmasi->jumlah;
                        $totalNonRacik += $subtotalBaris;
                        $grandTotal    += $subtotalBaris;
                        $totalObat++;

                        $aturanTampil     = $farmasi->aturan_pakai ?? null;
                        $keteranganTampil = $farmasi->keterangan   ?? null;

                        if (is_null($aturanTampil) || is_null($keteranganTampil)) {
                            $fromMap = isset($aturanPakaiMap) ? ($aturanPakaiMap[$farmasi->obat_id] ?? null) : null;
                            $ketMap  = isset($keteranganMap)  ? ($keteranganMap[$farmasi->obat_id]  ?? null) : null;

                            if (is_null($fromMap) || is_null($ketMap)) {
                                $resepFallback = DB::table('log_resep_detail as lrd')
                                    ->join('log_resep as lr',   'lrd.log_resep_id', '=', 'lr.id')
                                    ->join('log_farmasi as lf', 'lr.id',            '=', 'lf.log_resep_id')
                                    ->where('lf.id',       $logPendaftaran->logFarmasi->id)
                                    ->where('lrd.obat_id', $farmasi->obat_id)
                                    ->select('lrd.aturan_pakai', 'lrd.keterangan')
                                    ->first();

                                $fromMap = $fromMap ?? ($resepFallback->aturan_pakai ?? null);
                                $ketMap  = $ketMap  ?? ($resepFallback->keterangan   ?? null);
                            }

                            $aturanTampil     = $aturanTampil     ?? $fromMap ?? '-';
                            $keteranganTampil = $keteranganTampil ?? $ketMap  ?? '-';
                        }
                      @endphp

                      <tr>
                        <td style="text-align:center;">
                          <!-- Hidden fields TUNGGAL - di dalam tr agar HTML valid -->
                          <input type="hidden" name="id[]"              class="tunggal-field" value="{{ $farmasi->id }}">
                          <input type="hidden" name="obat_id[]"         class="tunggal-field" value="{{ $farmasi->obat_id }}">
                          <input type="hidden" name="old_obat_id[]"     class="tunggal-field" value="{{ $farmasi->obat_id }}">
                          <input type="hidden" name="cara_pemberian[]"  class="tunggal-field" value="{{ $farmasi->cara_pemberian }}">
                          <input type="hidden" name="waktu_pemberian[]" class="tunggal-field" value="{{ $farmasi->waktu_pemberian }}">
                          <input type="hidden" name="satuan_id[]"       class="tunggal-field" value="{{ $farmasi->satuan_id }}">
                          <input type="hidden" name="aturan_pakai[]"    class="tunggal-field" value="{{ $aturanTampil }}">
                          <input type="hidden" name="keterangan[]"      class="tunggal-field" value="{{ $keteranganTampil }}">
                          <input type="hidden" name="etiket[]"          class="tunggal-field" value="{{ $farmasi->etiket }}">
                          <input type="hidden" name="nomor_batch[]"
                                 id="batch-hidden-{{ $farmasi->id }}"   value="{{ $farmasi->nomor_batch ?? '' }}">
                          <input type="hidden" name="expired_date[]"
                                 id="expired-hidden-{{ $farmasi->id }}" value="{{ $farmasi->expired_date ?? '' }}">
                          {{ $noNonRacik }}
                        </td>
                        <td>
                          <input type="text" class="form-control" disabled
                                 value="{{ $farmasi->nama_obat }}">
                          @if(!empty($farmasi->master_obat) && !empty($farmasi->master_obat->merek))
                            <small class="text-muted" style="font-size:11px;">
                              {{ $farmasi->master_obat->merek }}
                            </small>
                          @endif
                        </td>

                        <!-- Batch FEFO Preview -->
                        <td style="min-width:130px;">
                          @if(!empty($farmasi->nomor_batch))
                            <div class="fefo-preview-table" id="fefo-{{ $farmasi->id }}">
                              <table class="table table-bordered table-condensed" style="font-size:11px;margin-bottom:4px;">
                                <thead style="background:#e9f7ef;">
                                  <tr><th>Batch</th><th>Exp</th><th>Diambil</th></tr>
                                </thead>
                                <tbody>
                                  @foreach($allDetail->where('obat_id', $farmasi->obat_id) as $fd)
                                    @if(!empty($fd->nomor_batch))
                                      @php
                                        $fdExp      = $fd->expired_date ? \Carbon\Carbon::parse($fd->expired_date) : null;
                                        $fdDiff     = $fdExp ? now()->startOfDay()->diffInDays($fdExp->startOfDay(), false) : null;
                                        $fdRowStyle = '';
                                        if ($fdDiff !== null) {
                                            if ($fdDiff < 0)       $fdRowStyle = 'background:#fff5f5;';
                                            elseif ($fdDiff <= 90) $fdRowStyle = 'background:#fff8e1;';
                                        }
                                        $fdExpLabel = $fdExp ? $fdExp->format('Y-m-d') : '-';
                                      @endphp
                                      <tr style="{{ $fdRowStyle }}">
                                        <td>{{ $fd->nomor_batch }}</td>
                                        <td>{{ $fdExpLabel }}</td>
                                        <td>{{ $fd->jumlah }}</td>
                                      </tr>
                                    @endif
                                  @endforeach
                                </tbody>
                              </table>
                              @php
                                $nearestExpTunggal = $allDetail->where('obat_id', $farmasi->obat_id)
                                    ->filter(function($fd) { return !empty($fd->expired_date) && !empty($fd->nomor_batch); })
                                    ->sortBy('expired_date')
                                    ->first();
                                $summDiffTunggal   = ($nearestExpTunggal && $nearestExpTunggal->expired_date)
                                    ? now()->startOfDay()->diffInDays(\Carbon\Carbon::parse($nearestExpTunggal->expired_date)->startOfDay(), false)
                                    : null;
                                $summClassTunggal  = 'ok';
                                $summIconTunggal   = '✓';
                                $summExtraTunggal  = '';
                                if ($summDiffTunggal !== null) {
                                    if ($summDiffTunggal < 0)       { $summClassTunggal = 'err';  $summIconTunggal = '⛔'; $summExtraTunggal = ' (Kadaluarsa!)'; }
                                    elseif ($summDiffTunggal <= 90) { $summClassTunggal = 'warn'; $summIconTunggal = '⚠'; $summExtraTunggal = " ({$summDiffTunggal} hari lagi expired)"; }
                                }
                              @endphp
                              <span class="batch-stock-info {{ $summClassTunggal }}">
                                {{ $summIconTunggal }} Sudah disimpan{{ $summExtraTunggal }}
                              </span>
                            </div>
                          @else
                            <div class="fefo-preview-table" id="fefo-{{ $farmasi->id }}">
                              <span class="text-muted" style="font-size:11px;">Memuat preview batch...</span>
                            </div>
                            <div class="batch-stock-info" id="stk-{{ $farmasi->id }}"></div>
                          @endif
                        </td>

                        <td>
                          <input type="hidden" name="jumlah[]" class="tunggal-field" value="{{ $farmasi->jumlah }}">
                          <input type="text" class="form-control" disabled
                                 value="{{ number_format($farmasi->jumlah) }}">
                        </td>
                        <td>
                          <input type="text" class="form-control" disabled
                                 value="{{ $farmasi->nama_satuan }}">
                        </td>
                        <td>
                          <input type="text" class="form-control" disabled
                                 value="{{ $aturanTampil }}">
                        </td>
                        <td>
                          <input type="text" class="form-control" disabled
                                 value="{{ $keteranganTampil }}">
                        </td>
                        <td>
                          <input type="text" class="form-control" disabled
                          value="{{ number_format($farmasi->harga_jual) }}">
                        </td>
                        <td>
                          <input type="text" class="form-control" readonly
                          id="total-{{ $farmasi->id }}"
                          value="{{ number_format($subtotalBaris) }}">
                        </td>
                        <td>
                          <input type="text"
                                 class="form-control catatan-label-tunggal"
                                 id="catatan-label-tunggal-{{ $farmasi->id }}"
                                 data-farmasi-id="{{ $farmasi->id }}"
                                 placeholder="Catatan Label"
                                 style="border-color:#28a745; background:#f0fff4;"
                                 value="">
                        </td>
                        <td style="text-align:center;">
                          <a href="javascript:void(0)"
                             class="btn btn-sm btn-success btn-print-label"
                             onclick="printLabelTunggal('{{ $farmasi->id }}', '{{ url('farmasi/cetakLabel') }}/{{ $farmasi->id }}')">
                            <i class="icon-printer"></i>
                          </a>
                        </td>
                      </tr>

                    @empty
                      <tr>
                        <td colspan="11" class="text-center text-muted"
                            style="padding:14px; font-style:italic;">
                          Tidak ada obat non racik
                        </td>
                      </tr>
                    @endforelse
                  </tbody>

                  <tfoot>
                    <tr>
                      <th colspan="9" style="text-align:right; font-size:15px; font-weight:700;">Total :</th>
                      <th>
                        <input type="text" class="form-control" disabled
                               id="subtotal-non-racik"
                               value="{{ number_format($totalNonRacik) }}">
                      </th>
                      <th></th>
                    </tr>
                  </tfoot>
                </table>
              </div>

              <!-- SECTION 2 : OBAT DI LUAR FORMULARIUM -->
              @if(count($luarFormList) > 0)
                <div class="section-luar-formularium">
                  <p class="farmasi-section-title">
                    <i class="icon-info" style="color:#856404;"></i>
                    Obat di Luar Formularium
                    <small style="font-weight:400; font-size:12px; color:#856404; margin-left:6px;">
                      — pasien membeli sendiri, tidak perlu batch, tidak masuk billing
                    </small>
                  </p>

                  <div class="table-responsive mb-2">
                    <table class="farmasi-table table table-striped table-bordered">
                      <thead>
                        <tr>
                          <th style="width:36px; text-align:center;">No</th>
                          <th style="min-width:200px;">Nama Obat</th>
                          <th style="width:70px;">Jumlah</th>
                          <th style="width:90px;">Satuan</th>
                          <th style="min-width:140px;">Aturan Pakai</th>
                          <th style="min-width:140px;">Catatan</th>
                          <th style="width:100px; text-align:center;">Keterangan</th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach($luarFormList as $i => $farmasi)
                          <tr>
                            <td style="text-align:center;">
                              {{-- Hidden fields LF - di dalam tr agar HTML valid --}}
                              <input type="hidden" name="lf_id[]"   value="{{ $farmasi->id }}">
                              <input type="hidden" name="lf_tipe[]" value="LF">
                              {{ $i + 1 }}
                            </td>
                            <td>
                              <input type="text" class="form-control" disabled
                                     value="{{ $farmasi->nama_obat }}">
                            </td>
                            <td>
                              <input type="text" class="form-control" disabled
                                     value="{{ number_format($farmasi->jumlah) }}">
                            </td>
                            <td>
                              <input type="text" class="form-control" disabled
                                     value="{{ $farmasi->nama_satuan }}">
                            </td>
                            <td>
                              <input type="text" class="form-control" disabled
                                     value="{{ $farmasi->aturan_pakai ?? '-' }}">
                            </td>
                            <td>
                              <input type="text" class="form-control" disabled
                                     value="{{ $farmasi->keterangan ?? '-' }}">
                            </td>
                            <td style="text-align:center;">
                              <span class="badge-luar-formularium">
                                <i class="icon-basket"></i> Beli di Luar
                              </span>
                            </td>
                          </tr>
                        @endforeach
                      </tbody>
                    </table>
                  </div>
                </div>
              @endif
              <!-- SECTION 3 : OBAT RACIK -->
              @if(count($racikGroups) > 0)
                <p class="farmasi-section-title" style="margin-top:20px;">Obat Racik</p>

                <div class="table-responsive mb-2">
                  <table class="farmasi-table table table-striped table-bordered">
                    <thead>
                      <tr>
                        <th style="width:36px; text-align:center;">No</th>
                        <th style="min-width:120px;">Metode Racikan</th>
                        <th style="min-width:150px;">Obat (Komposisi)</th>
                        <th class="th-batch" style="min-width:130px;">Batch</th>
                        <th style="width:70px;">Jumlah</th>
                        <th style="width:80px;">Satuan</th>
                        <th style="width:110px;">Dosis (mg/ml)</th>
                        <th style="width:100px;">Harga Satuan</th>
                        <th style="width:100px;">Total Harga</th>
                        <th style="width:100px; text-align:center;"><i class="icon-grid"></th>
                      </tr>
                    </thead>
                    <tbody>
                      @php $noRacik = 0; $totalRacik = 0; @endphp

                      @foreach($racikGroups as $groupId => $komposisiList)
                        @php
                          $noRacik++;
                          $firstRow     = true;
                          $groupTotal   = 0;
                          $firstItem    = $komposisiList->first();
                          $jumlahRacik  = $firstItem->waktu_pemberian ?? $firstItem->jumlah_racik ?? '-';
                          $aturanPakai  = $firstItem->aturan_pakai   ?? $firstItem->dosis ?? '-';
                          $catatanRacik = $firstItem->catatan_racik  ?? $firstItem->keterangan ?? '-';
                          $metode       = $firstItem->cara_pemberian ?? $firstItem->metode_racikan ?? '-';
                        @endphp

                        @foreach($komposisiList as $farmasi)
                          @php
                            $subtotalBaris = $farmasi->harga_jual * $farmasi->jumlah;
                            $groupTotal   += $subtotalBaris;
                            $totalRacik   += $subtotalBaris;
                            $grandTotal   += $subtotalBaris;
                            $totalObat++;
                            $sudahAdaBatch = !empty($farmasi->nomor_batch);
                          @endphp

                          <tr class="{{ $firstRow ? '' : 'tr-komposisi' }}">
                            <td style="text-align:center; vertical-align:middle;">
                              <!-- Hidden fields RACIK - di dalam tr agar HTML valid -->
                              <input type="hidden" name="id[]"              value="{{ $farmasi->id }}">
                              <input type="hidden" name="obat_id[]"         value="{{ $farmasi->obat_id }}">
                              <input type="hidden" name="old_obat_id[]"     value="{{ $farmasi->obat_id }}">
                              <input type="hidden" name="cara_pemberian[]"  value="{{ $farmasi->cara_pemberian }}">
                              <input type="hidden" name="waktu_pemberian[]" value="{{ $farmasi->waktu_pemberian }}">
                              <input type="hidden" name="satuan_id[]"       value="{{ $farmasi->satuan_id }}">
                              <input type="hidden" name="nomor_batch[]"
                                     id="batch-hidden-{{ $farmasi->id }}"   value="{{ $farmasi->nomor_batch ?? '' }}">
                              <input type="hidden" name="expired_date[]"
                                     id="expired-hidden-{{ $farmasi->id }}" value="{{ $farmasi->expired_date ?? '' }}">
                              @if($firstRow) {{ $noRacik }} @endif
                            </td>
                            <td style="vertical-align:middle;">
                              @if($firstRow)
                                <input type="text" class="form-control" disabled value="{{ $metode }}">
                              @endif
                            </td>
                            <td>
                              <input type="text" class="form-control" disabled
                                     value="{{ $farmasi->nama_obat }}">
                              @if(!empty($farmasi->masterObat) && !empty($farmasi->masterObat->merek))
                                <small class="text-muted" style="font-size:11px;">
                                  {{ $farmasi->masterObat->merek }}
                                </small>
                              @endif
                            </td>
                            <td style="min-width:190px;">
                            @if($sudahAdaBatch)
                                @php
                                    $expCarbon   = $farmasi->expired_date ? \Carbon\Carbon::parse($farmasi->expired_date) : null;
                                    $diffHari    = $expCarbon ? now()->startOfDay()->diffInDays($expCarbon->startOfDay(), false) : null;
                                    $expLabel    = $expCarbon ? $expCarbon->format('Y-m-d') : '-';
                                    $expClass    = 'ok';
                                    $expIcon     = '✓';
                                    if ($diffHari !== null) {
                                        if ($diffHari < 0)       { $expClass = 'err';  $expIcon = '⛔'; }
                                        elseif ($diffHari <= 90) { $expClass = 'warn'; $expIcon = '⚠'; }
                                    }
                                @endphp
                                <div style="font-size:13px; padding:6px 0;">
                                    <span class="batch-stock-info {{ $expClass }}">
                                        {{ $expIcon }} {{ $farmasi->nomor_batch }}
                                        &nbsp;·&nbsp; exp {{ $expLabel }}
                                        @if($diffHari !== null && $diffHari < 0)
                                            &nbsp;<strong>(Kadaluarsa!)</strong>
                                        @elseif($diffHari !== null && $diffHari <= 90)
                                            &nbsp;<small>({{ $diffHari }} hari lagi expired)</small>
                                        @endif
                                    </span>
                                </div>
                              @else
                                {{-- Belum ada batch, tampilkan dropdown pilih --}}
                                <select class="select-batch"
                                        id="select-batch-{{ $farmasi->id }}"
                                        data-id="{{ $farmasi->id }}"
                                        data-obat="{{ $farmasi->obat_id }}"
                                        data-jumlah="{{ $farmasi->jumlah }}"
                                        data-group-id="{{ $groupId }}"
                                        onchange="onBatchChange(this)">
                                  <option value="">— pilih batch —</option>
                                </select>
                                <div class="batch-stock-info" id="stk-{{ $farmasi->id }}">Memuat...</div>
                              @endif
                            </td>
                            <td>
                              <input type="hidden" name="jumlah[]" value="{{ $farmasi->jumlah }}">
                              <input type="text" class="form-control" disabled
                                     value="{{ number_format($farmasi->jumlah) }}">
                            </td>
                            <td>
                              <input type="text" class="form-control" disabled
                                     value="{{ $farmasi->nama_satuan }}">
                            </td>
                            <td>
                              <input type="text" class="form-control" disabled
                                     value="{{ $farmasi->dosis }}">
                            </td>
                            <td>
                              <input type="text" class="form-control" disabled
                                     value="{{ number_format($farmasi->harga_jual) }}">
                            </td>
                            <td>
                              <input type="text" class="form-control" readonly
                                     id="total-{{ $farmasi->id }}"
                                     value="{{ number_format($subtotalBaris) }}">
                            </td>
                            <td style="text-align:center; vertical-align:middle;">
                              @if($loop->last)
                                <a href="javascript:void(0)"
                                   class="btn btn-sm btn-success btn-print-label"
                                   onclick="printLabelRacik('{{ $groupId }}', '{{ url('farmasi/cetakLabel') }}/{{ $groupId }}')">
                                  <i class="icon-printer"></i>
                                </a>
                              @endif
                            </td>
                          </tr>

                          @php $firstRow = false; @endphp
                        @endforeach

                        <tr class="tr-racik-extra">
                          <td colspan="2"></td>
                          <td></td>
                          <td></td>
                          <td>
                            <span class="racik-extra-label">Jml. Racik</span>
                            <input type="text" class="form-control" disabled
                                   value="{{ is_numeric($jumlahRacik) ? ($jumlahRacik + 0) : $jumlahRacik }}">
                          </td>
                          <td>
                            <span class="racik-extra-label">Atr. Pakai</span>
                            <input type="text" class="form-control" disabled value="{{ $aturanPakai }}">
                          </td>
                          <td>
                            <span class="racik-extra-label">Catatan</span>
                            <input type="text" class="form-control" disabled value="{{ $catatanRacik }}">
                          </td>
                          <td>
                            <span class="racik-extra-label" style="color:#155724; font-weight:700;">Catatan Label</span>
                            <input type="text"
                                   class="form-control catatan-label-input"
                                   id="catatan-label-{{ $groupId }}"
                                   data-group-id="{{ $groupId }}"
                                   placeholder="Catatan Label"
                                   style="border-color:#28a745; background:#f0fff4;"
                                   value="">
                          </td>
                          <td>
                            <span class="racik-extra-label" style="color:#155724; font-weight:700;">Exp. Label</span>
                            <input type="date"
                                   class="form-control expired-label-input"
                                   id="expired-label-{{ $groupId }}"
                                   data-group-id="{{ $groupId }}"
                                   placeholder="Exp. Label"
                                   style="border-color:#28a745; background:#f0fff4;"
                                   value="">
                          </td>
                          <td></td>
                        </tr>

                      @endforeach
                    </tbody>

                    <tfoot>
                      <tr>
                        <th colspan="8" style="text-align:right; font-size:15px; font-weight:700;">Total :</th>
                        <th>
                          <input type="text" class="form-control" disabled
                                 id="subtotal-racik"
                                 value="{{ number_format($totalRacik) }}">
                        </th>
                        <th></th>
                      </tr>
                    </tfoot>
                  </table>
                </div>
              @endif

              <input type="hidden" name="totalObat" value="{{ $totalObat }}">

            </form>

            <div class="row align-items-center mt-3">
              <div class="col-md-5" style="display:flex; gap:8px; flex-wrap:wrap;">
                <a class="btn btn-info btn-border"
                   href="{{ url('/spesialis/cetakResep') }}/{{ $riwayatPasien->log_pendaftaran_id }}"
                   target="_blank">
                  <i class="icon-doc"></i> Cetak Resep
                </a>
              </div>

              <div class="col-md-7">
                <div class="form-group row mb-0 justify-content-end">
                  <label class="col-sm-4 col-form-label text-right" style="font-weight:600;">
                    Grand Total (Rp)
                  </label>
                  <div class="col-sm-5">
                    <input type="text" class="form-control rupiah"
                           id="farmasiGrandTotal" readonly
                           value="{{ number_format($grandTotal) }}">
                  </div>
                </div>
              </div>
            </div>

            @if($riwayatPasien->log_status != 'Done')
              <div class="row" id="action-btn-farmasi">
                <div class="col-md-12 mt-3">
                  <div class="form-group form-inline"
                       style="margin-top:20px; justify-content:space-between;">
                    <div>
                      <a href="{{ url('pendaftaran') }}"
                         class="btn btn-lg btn-warning text-white">Batal</a>
                      <button class="btn btn-secondary btn-lg" type="button"
                              id="btn-simpan-farmasi">Simpan</button>
                    </div>
                    <button class="btn btn-success btn-lg float-right" type="button"
                            id="btn-finalisasi-farmasi">Finalisasi</button>
                  </div>
                </div>
              </div>
            @endif

          @endif

        </div>
      </div>
    </div>
  </div>
</div>

@push('javascript')
<script>

function loadBatch(obatId, farmasiId, jumlahNeeded) {
  var $sel  = $('#select-batch-' + farmasiId);
  var $info = $('#stk-' + farmasiId);

  $sel.html('<option value="">Memuat...</option>').prop('disabled', true);

  $.ajax({
    url      : '{{ route("select2.batchRacikan") }}?obat_id=' + obatId,
    type     : 'GET',
    dataType : 'json',
    success  : function(data) {
      $sel.html('<option value="">— pilih batch —</option>');

      if (!data || !data.items || data.items.length === 0) {
        $info.text('Tidak ada batch tersedia').removeClass().addClass('batch-stock-info err');
        $sel.prop('disabled', false);
        return;
      }

      $.each(data.items, function(i, b) {
        var noBatch = b.batch_no  || '';
        var expired = b.exp_date  || '';
        var stok    = b.stok      || 0;
        if (expired.length > 10) expired = expired.substring(0, 10);

        $sel.append(
          $('<option></option>')
            .val(noBatch)
            .text(noBatch + ' · exp ' + expired + ' · stok ' + Number(stok).toLocaleString('id-ID'))
            .data('stok', stok).data('expired', expired).data('batch', noBatch)
        );
      });

      $info.text('Pilih batch').removeClass().addClass('batch-stock-info');
      $sel.prop('disabled', false);
    },
    error: function(xhr) {
      $sel.html('<option value="">Gagal memuat</option>').prop('disabled', false);
      $info.text('Error memuat batch (status ' + xhr.status + ')').removeClass().addClass('batch-stock-info err');
    }
  });
}

function onBatchChange(el) {
  var $sel           = $(el);
  var id             = $sel.data('id');
  var needed         = parseInt($sel.data('jumlah')) || 0;
  var $info          = $('#stk-' + id);
  var $hiddenBatch   = $('#batch-hidden-' + id);
  var $hiddenExpired = $('#expired-hidden-' + id);

  if (!$sel.val()) {
    $info.text('Pilih batch').removeClass().addClass('batch-stock-info');
    $hiddenBatch.val('');
    if ($hiddenExpired.length) $hiddenExpired.val('');
    $sel.removeClass('is-invalid');
    return;
  }

  var stok    = parseInt($sel.find(':selected').data('stok'))    || 0;
  var expired = $sel.find(':selected').data('expired') || '';
  var batch   = $sel.find(':selected').data('batch')  || $sel.val();

  $hiddenBatch.val(batch);
  if ($hiddenExpired.length) $hiddenExpired.val(expired);

  if (stok === 0) {
    $info.text('Stok habis!').removeClass().addClass('batch-stock-info err');
  } else if (stok < needed) {
    $info.text('Stok ' + stok.toLocaleString('id-ID') + ' — kurang dari kebutuhan ' + needed)
         .removeClass().addClass('batch-stock-info warn');
  } else {
    $info.text('Stok: ' + stok.toLocaleString('id-ID') + ' · Exp: ' + expired)
         .removeClass().addClass('batch-stock-info ok');
    $sel.removeClass('is-invalid');
  }
}

function loadFefoPreview(obatId, farmasiId, jumlah) {
  var $container = $('#fefo-' + farmasiId);
  if (!$container.length) return;

  $container.html('<span class="text-muted" style="font-size:11px;">Memuat preview batch...</span>');

  $.ajax({
    url      : '{{ url("admin/stock/fefo-preview") }}',
    type     : 'GET',
    data     : { obat_id: obatId, jumlah: jumlah },
    dataType : 'json',
    success  : function(res) {
      if (!res.distribusi || res.distribusi.length === 0) {
        $container.html('<span class="fefo-kurang">⚠ Tidak ada stok tersedia</span>');
        return;
      }

      var today = new Date();
      today.setHours(0, 0, 0, 0);

      var html = '<table class="table table-bordered table-condensed" style="font-size:11px;margin-bottom:3px;">';
      html += '<thead><tr><th>Batch</th><th>Expired</th><th>Stok</th><th>Diambil</th></tr></thead><tbody>';

      $.each(res.distribusi, function(i, d) {
        // Hitung selisih hari ke expired
        var expDate  = d.expired_date ? new Date(d.expired_date) : null;
        var diffDays = expDate ? Math.floor((expDate - today) / 86400000) : null;

        var rowStyle = '';
        if (diffDays !== null) {
          if (diffDays < 0)       rowStyle = 'background:#fff5f5;';
          else if (diffDays <= 90) rowStyle = 'background:#fff8e1;';
        }

        html += '<tr style="' + rowStyle + '">';
        html += '<td>' + d.nomor_batch + '</td>';
        html += '<td>' + d.expired_date + '</td>';
        html += '<td>' + Number(d.sisa_stok).toLocaleString('id-ID') + '</td>';
        html += '<td><strong>' + Number(d.akan_diambil).toLocaleString('id-ID') + '</strong></td>';
        html += '</tr>';
      });
      html += '</tbody></table>';

      if (res.cukup) {
        html += '<span class="batch-stock-info ok">✓ Stok cukup (' + Number(res.total_terpenuhi).toLocaleString('id-ID') + '/' + Number(res.jumlah_diminta).toLocaleString('id-ID') + ')</span>';
      } else {
        html += '<span class="fefo-kurang">⚠ Stok kurang ' + Number(res.kurang).toLocaleString('id-ID') + ' (tersedia ' + Number(res.total_terpenuhi).toLocaleString('id-ID') + '/' + Number(res.jumlah_diminta).toLocaleString('id-ID') + ')</span>';
      }

      $container.data('cukup', res.cukup).data('obat-id', obatId);
      $container.html(html);
    },
    error: function() {
      $container.html('<span class="fefo-kurang">⚠ Gagal memuat preview batch</span>');
    }
  });
}

function validateBatch() {
  var valid      = true;
  var namaKurang = [];

  $('[id^="fefo-"]').each(function() {
    if ($(this).data('cukup') === false) {
      valid = false;
      namaKurang.push($(this).closest('tr').find('td:first').text().trim() || 'salah satu obat');
    }
  });

  if (!valid) {
    swal({
      title : 'Stok tidak mencukupi',
      text  : 'Stok tidak cukup untuk: ' + namaKurang.join(', ') + '. Periksa kembali ketersediaan batch.',
      icon  : 'warning',
    });
  }

  return valid;
}

function collectTunggalData() {
  var obatIds = [];
  var jumlahArr = [];

  $('input.tunggal-field[name="obat_id[]"]').each(function() {
    obatIds.push($(this).val());
  });
  $('input.tunggal-field[name="jumlah[]"]').each(function() {
    jumlahArr.push($(this).val());
  });

  return {
    obat_id   : obatIds,
    jumlah    : jumlahArr,
    totalObat : obatIds.length
  };
}

function doSimpan(status) {
  if (!validateBatch()) return;

  var hasRacikan = $('[id^="select-batch-"]').length > 0;

  var racikanData = null;
  if (hasRacikan) {
    racikanData = collectRacikanBatches();
    if (racikanData === false) return;
  }

  var tunggalData = collectTunggalData();

  var payload = {
    _token          : '{{ csrf_token() }}',
    log_farmasi_id  : $('[name="log_farmasi_id"]').val(),
    riwayatPasienId : $('[name="riwayatPasienId"]').val(),
    status          : status,
    totalObat       : tunggalData.totalObat,
    'obat_id[]'     : tunggalData.obat_id,
    'jumlah[]'      : tunggalData.jumlah,
  };

  if (racikanData && Object.keys(racikanData).length > 0) {
    payload.racikan_items = JSON.stringify(racikanData);
  }

  $('#overlay').show();
  $.ajax({
    url     : '{{ url("farmasi/simpanSemua") }}',
    type    : 'POST',
    data    : payload,
    success : function(r) {
      $('#overlay').hide();
      swal({ title: r.message, icon: r.status ? 'success' : 'error' })
        .then(function() { location.reload(); });
    },
    error   : function(xhr) {
      $('#overlay').hide();
      var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Error: ' + xhr.status;
      swal({ title: msg, icon: 'error' });
    }
  });
}

$('#btn-simpan-farmasi').on('click', function() {
  doSimpan('Ready');
});

$('#btn-finalisasi-farmasi').on('click', function() {
  if (!validateBatch()) return;

  swal({
    title : 'Finalisasi data?',
    text  : 'Data yang sudah terfinalisasi tidak dapat diedit lagi.',
    icon  : 'warning',
    showCancelButton    : true,
    showLoaderOnConfirm : true,
    buttons: {
      cancel  : { visible: true, text: 'Batal',  className: 'btn btn-warning' },
      confirm : { text: 'Finalisasi',             className: 'btn btn-success' }
    }
  }).then(function(ok) {
    if (!ok) return;
    doSimpan('Done');
  });
});

function collectRacikanBatches() {
  var allRacikanData = {};
  var hasError       = false;

  var racikGroups = {};
  $('[id^="select-batch-"]').each(function() {
    var $sel    = $(this);
    var groupId = $sel.data('group-id');
    if (groupId) {
      if (!racikGroups[groupId]) racikGroups[groupId] = [];
      racikGroups[groupId].push($sel);
    }
  });

  for (var groupId in racikGroups) {
    if (!racikGroups.hasOwnProperty(groupId)) continue;

    var components = [];
    var groupSels  = racikGroups[groupId];

    for (var i = 0; i < groupSels.length; i++) {
      var $sel       = groupSels[i];
      var batchValue = $sel.val();

      if (!batchValue) {
        $sel.addClass('is-invalid');
        hasError = true;
      }

      var $selected = $sel.find(':selected');
      components.push({
        obat_id                : $sel.data('obat'),
        jumlah                 : $sel.data('jumlah'),
        selected_batch_nomor   : $selected.data('batch')   || $sel.val(),
        selected_batch_expired : $selected.data('expired') || ''
      });
    }

    if (components.length > 0) {
      allRacikanData[groupId] = components;
    }
  }

  if (hasError) {
    swal({
      title : 'Batch belum dipilih',
      text  : 'Harap pilih batch untuk semua komponen racikan',
      icon  : 'warning'
    });
    return false;
  }

  if (Object.keys(allRacikanData).length === 0) return null;
  return allRacikanData;
}

$(document).ready(function() {
  // Load FEFO preview untuk tunggal items yang belum punya batch
  @foreach($logPendaftaran->logFarmasi->logFarmasiDetail->where('obat_id', '!=', 0) as $item)
    @if(empty($item->nomor_batch))
      loadFefoPreview({{ $item->obat_id }}, {{ $item->id }}, {{ $item->jumlah }});
    @endif
  @endforeach

  // Load batch options untuk racikan items yang belum tersimpan (select masih kosong)
  $('[id^="select-batch-"]').each(function() {
    var $sel      = $(this);
    var obatId    = $sel.data('obat');
    var farmasiId = $sel.data('id');
    var jumlah    = parseInt($sel.data('jumlah')) || 0;

    if (obatId && $sel.find('option').length <= 1) {
      loadBatch(obatId, farmasiId, jumlah);
    }
  });
});

  $('[id^="select-batch-"]').each(function() {
    var $sel      = $(this);
    var obatId    = $sel.data('obat');
    var farmasiId = $sel.data('id');
    var jumlah    = parseInt($sel.data('jumlah')) || 0;

    if (obatId && $sel.find('option').length <= 1) {
      loadBatch(obatId, farmasiId, jumlah);
    }
  });
});

function printLabelRacik(groupId, baseUrl) {
  var catatanLabel = $('#catatan-label-' + groupId).val().trim();
  var expiredLabel = $('#expired-label-' + groupId).val();
  var url = baseUrl + '?type=racik';
  if (catatanLabel !== '') {
    url += '&catatan_label=' + encodeURIComponent(catatanLabel);
  }
  if (expiredLabel) {
    url += '&expired_label=' + encodeURIComponent(expiredLabel);
  }
  window.open(url, '_blank');
}

function printLabelTunggal(farmasiId, baseUrl) {
  var catatanLabel = $('#catatan-label-tunggal-' + farmasiId).val().trim();
  var url = baseUrl + '?type=tunggal';
  if (catatanLabel !== '') {
    url += '&catatan_label=' + encodeURIComponent(catatanLabel);
  }
  window.open(url, '_blank');
}

</script>
@endpush
