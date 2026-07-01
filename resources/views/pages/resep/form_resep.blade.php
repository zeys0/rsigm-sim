<style>
  /* Select2 height konsisten */
  .select2-container .select2-selection--single {
    height: 41px !important;
    line-height: 39px !important;
    border-radius: 4px !important;
  }
  .select2-container .select2-selection--single .select2-selection__rendered {
    line-height: 39px !important;
    font-size: 14px !important;
    padding-left: 10px !important;
  }
  .select2-container .select2-selection--single .select2-selection__arrow {
    height: 39px !important;
  }

  /* Semua input & select dalam tabel resep seragam */
  .resep-table input[type="text"],
  .resep-table select,
  .resep-table .form-control {
    height: 41px !important;
    font-size: 14px !important;
    padding: 8px 10px !important;
    border: 1px solid #ced4da !important;
    border-radius: 4px !important;
    box-sizing: border-box !important;
    width: 100% !important;
    line-height: 1.5 !important;
  }

  /* Field disabled / readonly */
  .resep-table input.form-control:disabled,
  .resep-table input.form-control[disabled] {
    background-color: #f8f9fa !important;
    color: #495057 !important;
    cursor: default !important;
    border-color: #e9ecef !important;
  }

  /* Tabel umum */
  .resep-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 14px;
    table-layout: fixed;
  }
  .resep-table th {
    text-align: left;
    font-weight: 600;
    font-size: 14px;
    padding: 9px 8px;
    border-bottom: 2px solid #dee2e6;
    white-space: nowrap;
    background-color: #f8f9fa;
  }
  .resep-table td {
    padding: 5px 4px;
    vertical-align: middle;
    overflow-wrap: break-word;
    word-break: break-word;
  }

  /* Footer total */
  .resep-table tfoot th {
    padding: 6px 6px;
    border-top: 2px solid #dee2e6;
  }

  /* Section title */
  .resep-section-title {
    font-size: 14px;
    font-weight: 700;
    margin: 18px 0 8px;
    padding-bottom: 4px;
    border-bottom: 1px solid #dee2e6;
  }

  /* Tombol aksi */
  .btn-aksi {
    width: 34px;
    height: 34px;
    padding: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 4px;
    font-size: 15px;
    line-height: 1;
  }

  /* Luar formularium */
  .section-luar-formularium {
    background-color: #fffdf0;
    border: 1px dashed #ffc107;
    border-radius: 4px;
    padding: 10px;
    margin-top: 14px;
  }

  .btn-luar-formularium {
    background: transparent;
    border: 1.5px solid #28a745;
    color: #28a745;
    font-size: 14px;
    padding: 5px 12px;
    border-radius: 4px;
    cursor: pointer;
    font-weight: 500;
    line-height: 1.5;
  }

  .btn-luar-formularium:hover {
    background-color: #e9f7ec;
  }

  /* Racik row */
  .racik-extra-row td {
    background-color: #f8f9fa;
    padding: 6px 4px;
    border-top: 1px solid #dee2e6;
    border-bottom: 2px solid #dee2e6;
  }

  .racik-extra-label {
    display: block;
    font-size: 12px;
    color: #6c757d;
    font-weight: 600;
    margin-bottom: 3px;
  }
</style>

<div class="col-md-12">
  <div class="form-group">
    <div class="col-md-12">

      <h5 class="text-warning" style="font-weight:bold;">Catatan :</h5>
      <h5 class="text-warning">* Pastikan sudah mengisi informasi dokter.</h5>
      <h5 class="text-warning">* Hapus data resep akan otomatis meskipun belum ditekan tombol simpan</h5>
      <h5 class="text-warning">* Jika data obat tidak ada pada pencarian obat tunggal, tambahkan sebagai obat luar formularium</h5>



     <!-- SECTION 1 : NON RACIK -->
      <p class="resep-section-title">Obat Non Racik</p>

      <div class="table-responsive">
        <table id="tabel-non-racik-{{ $riwayatPasien->id }}" class="resep-table">

          <colgroup>
            <col style="width:200px">
            <col style="width:70px">
            <col style="width:100px">
            <col style="width:160px">
            <col style="width:160px">
            <col style="width:36px">
          </colgroup>

          <thead>
            <tr>
              <th>Nama Obat</th>
              <th>Jumlah</th>
              <th>Satuan</th>
              <th>Aturan Pakai</th>
              <th>Catatan</th>
              <th style="text-align:center;"><i class="icon-grid"></i></th>
            </tr>
          </thead>

          <tbody id="non-racik-body-{{ $riwayatPasien->id }}">

            @if(isset($dataResep))
              @foreach($dataResep as $dataResep1)
                @if(empty($dataResep1->racikan_reference) && $dataResep1->tipe !== 'LF')
                <tr>

                  <!-- NAMA OBAT -->
                  <td style="overflow-wrap:break-word; word-break:break-word; white-space:normal;">
                    <input type="hidden" name="id_obat[]"    value="{{ $dataResep1->obat_id }}">
                    <input type="hidden" name="tipe_obat[]"  value="NC">
                    <input type="hidden" name="nama_obat[]"  value="{{ $dataResep1->nama_obat }}">

                    <span style="overflow-wrap:break-word; word-break:break-word;">
                      {{ $dataResep1->nama_obat }}
                      {{ $dataResep1->master_obat && $dataResep1->master_obat->merek ? ' - ' . $dataResep1->master_obat->merek : '' }}
                    </span>

                    @if($dataResep1->master_obat == null)
                      <br>
                      <span style="font-size:11px;color:red;font-style:italic;">
                        Data master tidak ditemukan
                      </span>
                    @endif
                  </td>

                  <!-- JUMLAH -->
                  <td>
                    <input type="hidden" name="jumlah_obat[]" value="{{ $dataResep1->jumlah }}">
                    {{ $dataResep1->jumlah }}
                  </td>

                  <!-- SATUAN -->
                  <td>
                    <input type="hidden" name="nama_satuan[]" value="{{ $dataResep1->nama_satuan }}">
                    <input type="hidden" name="satuan_id[]"   value="{{ $dataResep1->satuan_id }}">
                    {{ $dataResep1->nama_satuan }}
                  </td>

                  
                  <!-- ATURAN PAKAI -->
                  <!-- - Belum disimpan (kosong) → input bisa diisi -->
                  <!-- Sudah disimpan (terisi)  → disabled, + hidden -->
                  <td>
                    @if(!empty($dataResep1->aturan_pakai))
                    <!-- Sudah disimpan → tampil disabled, kirim via hidden -->
                      <input type="hidden" name="aturan_pakai[]" value="{{ $dataResep1->aturan_pakai }}">
                      <input type="text" class="form-control" disabled
                             value="{{ $dataResep1->aturan_pakai }}">
                    @else
                    <!-- Belum diisi → editable -->
                      <input type="text" class="form-control" name="aturan_pakai[]"
                             value=""
                             placeholder="cth: 3x1 sehari">
                    @endif
                    <input type="hidden" name="dosis_obat[]" value="{{ $dataResep1->dosis }}">
                  </td>

                  <!-- CATATAN -->
                  <td>
                    <input type="hidden" name="keterangan_resep[]"     value="{{ $dataResep1->keterangan }}">
                    <input type="hidden" name="cara_pemberian_obat[]"  value="{{ $dataResep1->cara_pemberian }}">
                    <input type="hidden" name="waktu_pemberian_obat[]" value="{{ $dataResep1->waktu_pemberian }}">
                    <input type="hidden"
                           name="harga_obat[]"
                           class="harga-asli{{ $riwayatPasien->id }}"
                           value="{{ $dataResep1->harga_jual ?? '' }}">

                    {{ $dataResep1->keterangan }}
                  </td>

                  <!-- TOMBOL DELETE -->
                  <td style="text-align:center;">
                    <button type="button"
                            class="btn btn-danger btn-aksi btn-delete-obat"
                            onclick="hapusResep(this);">
                      <i class="icon-trash"></i>
                    </button>
                  </td>

                </tr>
                @endif
              @endforeach
            @endif

          </tbody>

          <tfoot>
            <tr style="display:none;">
              <th colspan="4" style="text-align:right;padding-right:10px;">Total :</th>
              <th id="subtotal{{ $riwayatPasien->id }}"
                  style="text-align:right;padding-right:10px;"></th>
              <th></th>
            </tr>
          </tfoot>

        </table>
      </div>

      @if ($riwayatPasien->log_status == 'Ready')
        <button type="button"
                id="btn-tambah{{ $riwayatPasien->id }}"
                class="btn btn-success btn-border"
                style="margin-top:8px;font-size:14px;">
          Tambah Obat
        </button>
      @endif


      <!-- SECTION 2 : LUAR FORMULARIUM -->
      <div class="section-luar-formularium">

        <p class="resep-section-title">Obat di Luar Formularium</p>

        <div class="table-responsive">
          <table id="tabel-luar-formularium-{{ $riwayatPasien->id }}" class="resep-table">

            <colgroup>
              <col style="width:200px">
              <col style="width:70px">
              <col style="width:100px">
              <col style="width:160px">
              <col style="width:160px">
              <col style="width:36px">
            </colgroup>

            <thead>
              <tr>
                <th>Nama Obat</th>
                <th>Jumlah</th>
                <th>Satuan</th>
                <th>Aturan Pakai</th>
                <th>Catatan</th>
                <th style="text-align:center;"><i class="icon-grid"></i></th>
              </tr>
            </thead>
            <tbody id="luar-formularium-body-{{ $riwayatPasien->id }}">
              @if(isset($dataResep))
                @foreach($dataResep as $lf)
                  @if($lf->tipe === 'LF')
                  <tr>
                    <td style="overflow-wrap:break-word; word-break:break-word; white-space:normal;">
                      <input type="hidden" name="id_obat[]"   value="">
                      <input type="hidden" name="tipe_obat[]" value="LF">
                      <input type="hidden" name="nama_obat[]" value="{{ $lf->nama_obat }}">
                      <span style="overflow-wrap:break-word; word-break:break-word;">{{ $lf->nama_obat }}</span>
                      <span class="badge-luar-formularium" style="margin-left:4px;">Luar Formularium</span>
                    </td>
                    <td>
                      <input type="hidden" name="jumlah_obat[]" value="{{ $lf->jumlah }}">
                      {{ $lf->jumlah }}
                    </td>
                    <td>
                      <input type="hidden" name="nama_satuan[]" value="{{ $lf->nama_satuan }}">
                      <input type="hidden" name="satuan_id[]"   value="">
                      {{ $lf->nama_satuan }}
                    </td>
                    <td>
                      <input type="hidden" name="aturan_pakai[]" value="{{ $lf->aturan_pakai }}">
                      <input type="hidden" name="dosis_obat[]"   value="">
                      {{ $lf->aturan_pakai }}
                    </td>
                    <td>
                      <input type="hidden" name="keterangan_resep[]"     value="{{ $lf->keterangan }}">
                      <input type="hidden" name="cara_pemberian_obat[]"  value="">
                      <input type="hidden" name="waktu_pemberian_obat[]" value="">
                      <input type="hidden" class="harga-asli{{ $riwayatPasien->id }}" name="harga_obat[]" value="0">
                      {{ $lf->keterangan }}
                    </td>
                    <td style="text-align:center;">
                      @if($riwayatPasien->log_status == 'Ready')
                        <button type="button" class="btn btn-danger btn-aksi btn-delete-obat" onclick="hapusResep(this);">
                          <i class="icon-trash"></i>
                        </button>
                      @endif
                    </td>
                  </tr>
                  @endif
                @endforeach
              @endif
            </tbody>
          </table>
        </div>

        @if ($riwayatPasien->log_status == 'Ready')
          <button type="button"
                  class="btn-luar-formularium"
                  onclick="addLuarFormulariumRow{{ $riwayatPasien->id }}()">
            + Tambah Obat di Luar Formularium
          </button>
        @endif

      </div>

      <hr style="margin:20px 0;">


   
      <!-- SECTION 3 : RACIK -->
      <p class="resep-section-title">Obat Racik</p>

      <div class="table-responsive">
        <table id="tabel-racik-{{ $riwayatPasien->id }}" class="resep-table">

          <colgroup>
            <col style="width:160px">
            <col style="width:200px">
            <col style="width:70px">
            <col style="width:100px">
            <col style="width:160px">
            <col style="width:36px">
          </colgroup>

          <thead>
            <tr>
              <th>Metode Racikan</th>
              <th>Nama Obat (Komposisi)</th>
              <th>Jumlah</th>
              <th>Satuan</th>
              <th>Dosis (mg/ml)</th>
              <th style="text-align:center;"><i class="icon-grid"></i></th>
            </tr>
          </thead>
          <tbody id="racik-body-{{ $riwayatPasien->id }}">
            @if(isset($dataResep))
              @php
                  // Ambil semua data racikan
                  $rawRacikan = collect($dataResep)->filter(function($item) {
                      return in_array($item->tipe, ['SD', 'EP']) || !empty($item->racikan_reference);
                  });
                  
                  // Kumpulkan parent dan pastikan format lama ter-handle dengan digroup
                  $racikanGroups = $rawRacikan->groupBy('racikan_reference');
              @endphp

              @foreach($racikanGroups as $groupId => $groupItems)
                @php
                    $parent = $groupItems->first();
                    
                    if (in_array($parent->tipe, ['SD', 'EP'])) {
                        $komponenList = $parent->komponen_racikan ?? collect();
                    } else {
                        $komponenList = $groupItems;
                    }
                    
                    $first = $komponenList->first();
                @endphp

                @if($komponenList->isNotEmpty())
                @foreach($komponenList as $index => $komponen)
                    @if($index == 0)
                      <!-- Group Row (First Component) -->
                      <tr class="racik-group-row">
                        <td>
                          <input type="hidden" name="metode_racikan[]" value="{{ $parent->metode_racikan ?? $parent->cara_pemberian }}">
                          <input type="text" class="form-control" disabled value="{{ $parent->metode_racikan ?? $parent->cara_pemberian }}">
                        </td>
                        <td>
                          <input type="hidden" name="id_obat_racik[]" value="{{ $komponen->obat_id }}">
                          <input type="hidden" name="nama_obat_racik[]" value="{{ $komponen->nama_obat }}">
                          <input type="text" class="form-control" disabled value="{{ $komponen->nama_obat }}">
                        </td>
                        <td>
                          <input type="hidden" name="jumlah_racik[]" value="{{ (float) $komponen->jumlah }}">
                          <input type="text" class="form-control" disabled value="{{ (float) $komponen->jumlah }}">
                        </td>
                        <td>
                          <input type="hidden" name="satuan_racik[]" value="{{ $komponen->nama_satuan }}">
                          <input type="text" class="form-control" disabled value="{{ $komponen->nama_satuan }}">
                        </td>
                        <td>
                          <input type="hidden" name="dosis_racik[]" value="{{ $komponen->dosis }}">
                          <input type="text" class="form-control" disabled value="{{ $komponen->dosis }}">
                        </td>
                        <td style="text-align:center;">
                          <!-- Kosong saat mode preview, hapus komponen individual tidak diizinkan -->
                        </td>
                      </tr>
                    @else
                      <!-- Extra Component Row -->
                      <tr class="racik-komposisi-row">
                        <td></td>
                        <td>
                          <input type="hidden" name="id_obat_racik[]" value="{{ $komponen->obat_id }}">
                          <input type="hidden" name="nama_obat_racik[]" value="{{ $komponen->nama_obat }}">
                          <input type="text" class="form-control" disabled value="{{ $komponen->nama_obat }}">
                        </td>
                        <td>
                          <input type="hidden" name="jumlah_racik[]" value="{{ (float) $komponen->jumlah }}">
                          <input type="text" class="form-control" disabled value="{{ (float) $komponen->jumlah }}">
                        </td>
                        <td>
                          <input type="hidden" name="satuan_racik[]" value="{{ $komponen->nama_satuan }}">
                          <input type="text" class="form-control" disabled value="{{ $komponen->nama_satuan }}">
                        </td>
                        <td>
                          <input type="hidden" name="dosis_racik[]" value="{{ $komponen->dosis }}">
                          <input type="text" class="form-control" disabled value="{{ $komponen->dosis }}">
                        </td>
                        <td style="text-align:center;">
                          <!-- Kosong saat mode preview, hapus komponen individual tidak diizinkan -->
                        </td>
                      </tr>
                    @endif
                @endforeach

                <!-- Extra Row -->
                <tr class="racik-extra-row">
                  <td></td>
                  <td>
                    <label class="racik-extra-label">Jumlah Racik</label>
                    <input type="hidden" name="jumlah_total_racik[]" value="{{ (float) ($parent->jumlah ?? $parent->waktu_pemberian) }}">
                    <input type="text" class="form-control" disabled value="{{ (float) ($parent->jumlah ?? $parent->waktu_pemberian) }}">
                  </td>
                  <td colspan="2">
                    <label class="racik-extra-label">Aturan Pakai</label>
                    <input type="hidden" name="aturan_pakai_racik[]" value="{{ $parent->aturan_pakai }}">
                    <input type="text" class="form-control" disabled value="{{ $parent->aturan_pakai }}">
                  </td>
                  <td>
                    <label class="racik-extra-label">Catatan</label>
                    <input type="hidden" name="catatan_racik[]" value="{{ $parent->keterangan }}">
                    <input type="text" class="form-control" disabled value="{{ $parent->keterangan }}">
                  </td>
                  <td style="text-align:center;vertical-align:bottom;padding-bottom:4px;">
                    <button type="button" class="btn btn-danger btn-aksi btn-hapus-grup-racik" onclick="hapusGrupRacik(this)">
                      <i class="icon-trash"></i>
                    </button>
                  </td>
                </tr>
                @endif
              @endforeach
            @endif
          </tbody>
        </table>
      </div>

      @if ($riwayatPasien->log_status == 'Ready')
        <button type="button"
                class="btn btn-success btn-border"
                style="margin-top:8px;font-size:14px;"
                onclick="addRacikGroup{{ $riwayatPasien->id }}()">
          Tambah Racikan
        </button>
      @endif

      <br><br>

      <a class="btn btn-info btn-border"
         href="{{ url('/spesialis/cetakResep') }}/{{ $riwayatPasien->log_pendaftaran_id }}"
         target="_blank">
        Cetak Resep
      </a>

    </div>
  </div>
</div>

@prepend('javascript')
<script type="text/javascript">

  var select2AjaxConfig = {
    url: '{{ url("/select2/pencarianObat") }}',
    dataType: 'json',
    delay: 800,
    data: function (params) {
      return { q: params.term, page: 50 };
    },
    processResults: function (data) {
      return { results: data.items };
    },
    cache: true
  };

  var select2AjaxConfigRacikan = {
    url: '{{ url("/select2/pencarianObatRacikan") }}',
    dataType: 'json',
    delay: 800,
    data: function (params) {
      return { q: params.term, page: 50 };
    },
    processResults: function (data) {
      return { results: data.items };
    },
    cache: true
  };

  function templateObat(data) {
    var satuan = data.master_obat_satuan ? 'Satuan : ' + data.master_obat_satuan['nama_satuan'] : '';
    var merek  = data.merek ? ' - ' + data.merek : '';
    return '<b>' + data.text + merek + '</b><br>' + satuan;
  }

  function initSelect2(selector) {
    $(selector).select2({
      ajax: select2AjaxConfig,
      placeholder: '-- Pencarian Obat --',
      minimumInputLength: 0,
      templateResult: templateObat,
      escapeMarkup: function(m) { return m; }
    });
  }

  // initSelect2 untuk dropdown komponen racikan (pakai endpoint tanpa filter stok global)
  function initSelect2Racikan(selector) {
    $(selector).select2({
      ajax: select2AjaxConfigRacikan,
      placeholder: '-- Pencarian Obat --',
      minimumInputLength: 0,
      templateResult: templateObat,
      escapeMarkup: function(m) { return m; }
    });
  }



  // ADD NON RACIK ROW 
  $('#btn-tambah{{ $riwayatPasien->id }}').click(function () {
    addNonRacikRow{{ $riwayatPasien->id }}('#non-racik-body-{{ $riwayatPasien->id }}');
  });

  function addNonRacikRow{{ $riwayatPasien->id }}(tbodySelector) {
    var row =
      '<tr>' +
        '<td>' +
          '<select class="form-control select2resep" name="id_obat[]" onchange="pilihObat(this)"></select>' +
          '<input type="hidden" name="tipe_obat[]" value="NC">' +
          '<input type="hidden" name="nama_obat[]">' +
          '<input type="hidden" name="merek_obat[]">' +
          '<input type="hidden" name="sediaan_obat[]">' +
        '</td>' +
        '<td>' +
          '<input type="text" class="form-control jumlah-obat" name="jumlah_obat[]" autocomplete="off" onkeyup="hitungRowResep(this)" placeholder="Jumlah">' +
        '</td>' +
        '<td>' +
          '<input type="text" class="form-control" name="nama_satuan[]" autocomplete="off" readonly placeholder="Auto">' +
          '<input type="hidden" name="satuan_id[]">' +
        '</td>' +
        '<td>' +
          '<input type="text" class="form-control" name="aturan_pakai[]" autocomplete="off" placeholder="Aturan Pakai">' +
          '<input type="hidden" name="dosis_obat[]" value="">' +
        '</td>' +
        '<td>' +
          '<input type="text" class="form-control" name="keterangan_resep[]" autocomplete="off" placeholder="Catatan">' +
          '<input type="hidden" name="cara_pemberian_obat[]">' +
          '<input type="hidden" name="waktu_pemberian_obat[]">' +
          '<input type="hidden" class="harga-asli{{ $riwayatPasien->id }}" name="harga_obat[]">' +
        '</td>' +
        '<td style="text-align:center;">' +
          '<button type="button" class="btn btn-danger btn-aksi btn-delete-obat" onclick="hapusResep(this);">' +
            '<i class="icon-trash"></i>' +
          '</button>' +
        '</td>' +
      '</tr>';

    $(tbodySelector).append(row);
    initSelect2($(tbodySelector).find('.select2resep').last());
  }

  //  LUAR FORMULARIUM                                        
  function addLuarFormulariumRow{{ $riwayatPasien->id }}() {
    var row =
      '<tr>' +
        '<td>' +
          '<input type="hidden" name="id_obat[]" value="">' +
          '<input type="hidden" name="tipe_obat[]" value="LF">' +
          '<input type="text" class="form-control" name="nama_obat[]" placeholder="Nama Obat" autocomplete="off">' +
        '</td>' +
        '<td>' +
          '<input type="text" class="form-control jumlah-obat" name="jumlah_obat[]" autocomplete="off" placeholder="Jumlah">' +
        '</td>' +
        '<td>' +
          '<input type="text" class="form-control" name="nama_satuan[]" placeholder="Satuan" autocomplete="off">' +
          '<input type="hidden" name="satuan_id[]" value="">' +
        '</td>' +
        '<td>' +
          '<input type="text" class="form-control" name="aturan_pakai[]" autocomplete="off" placeholder="Aturan Pakai">' +
          '<input type="hidden" name="dosis_obat[]" value="">' +
        '</td>' +
        '<td>' +
          '<input type="text" class="form-control" name="keterangan_resep[]" autocomplete="off" placeholder="Catatan">' +
          '<input type="hidden" name="cara_pemberian_obat[]">' +
          '<input type="hidden" name="waktu_pemberian_obat[]">' +
          '<input type="hidden" class="harga-asli{{ $riwayatPasien->id }}" name="harga_obat[]" value="0">' +
        '</td>' +
        '<td style="text-align:center;">' +
          '<button type="button" class="btn btn-danger btn-aksi btn-delete-obat" onclick="hapusResep(this);">' +
            '<i class="icon-trash"></i>' +
          '</button>' +
        '</td>' +
      '</tr>';

    $('#luar-formularium-body-{{ $riwayatPasien->id }}').append(row);
  }

  //  pilihObat                                                
  function pilihObat(a) {
    var data   = $(a).find(':selected').data();
    var parent = $(a).closest('tr');
    var selectedId = $(a).val();

    // Validasi duplikat obat non-racik
    if (selectedId) {
      var isDuplicate = false;
      $(a).closest('tbody').find('select[name="id_obat[]"]').each(function() {
        if (this !== a && $(this).val() === selectedId) {
          isDuplicate = true;
          return false;
        }
      });
      // Cek juga hidden input id_obat[] (untuk baris yang sudah tersimpan / readonly)
      if (!isDuplicate) {
        $(a).closest('tbody').find('input[type="hidden"][name="id_obat[]"]').each(function() {
          if (!$(this).closest('tr').is(parent) && $(this).val() === selectedId) {
            isDuplicate = true;
            return false;
          }
        });
      }
      if (isDuplicate) {
        swal({
          title: 'Obat Duplikat',
          text: 'Obat "' + (data.data.text || '') + '"sudah dipilih',
          icon: 'warning',
        });
        $(a).val(null).trigger('change');
        parent.find('input[name="nama_obat[]"]').val('');
        parent.find('input[name="merek_obat[]"]').val('');
        parent.find('input[name="sediaan_obat[]"]').val('');
        parent.find('input[name="jumlah_obat[]"]').val('');
        parent.find('input[name="nama_satuan[]"]').val('');
        parent.find('input[name="satuan_id[]"]').val('');
        parent.find('input[name="harga_obat[]"]').val('');
        parent.find('input[name="dosis_obat[]"]').val('');
        hitungBiayaResep(parent.closest('table')[0]);
        return;
      }
    }

    parent.find('input[name="nama_obat[]"]').val(data.data.text);
    parent.find('input[name="merek_obat[]"]').val(data.data.merek ?? '');
    parent.find('input[name="sediaan_obat[]"]').val(
      data.data.master_sediaan ? data.data.master_sediaan.nama_sediaan : ''
    );
    parent.find('input[name="jumlah_obat[]"]').val(1);
    parent.find('input[name="nama_satuan[]"]').val(
      data.data.master_obat_satuan ? data.data.master_obat_satuan.nama_satuan : ''
    );
    parent.find('input[name="satuan_id[]"]').val(
      data.data.master_obat_satuan ? data.data.master_obat_satuan.id : ''
    );
    parent.find('input[name="harga_obat[]"]').val(data.data.harga_jual);
    parent.find('input[name="dosis_obat[]"]').val(data.data.dosis ?? '');

    hitungBiayaResep(parent.closest('table')[0]);
  }


 
  // Hitung                                                     
  function hitungRowResep(a) {
    hitungBiayaResep(a.parentNode.parentNode.parentNode.parentNode);
  }

  function hitungBiayaResep(tabel) {
    var total = 0;
    $(tabel).find('tbody tr').each(function () {
      var harga  = numeral($(this).find('input[name="harga_obat[]"]').val()).value()  || 0;
      var jumlah = numeral($(this).find('input[name="jumlah_obat[]"]').val()).value() || 0;
      total += harga * jumlah;
    });
    $('#subtotal{{ $riwayatPasien->id }}').text(numeral(total).format());
  }



  // Hapus resep                                                 
  function hapusResep(a) {
    var tabel    = a.parentNode.parentNode.parentNode.parentNode;
    var rowIndex = a.parentNode.parentNode.rowIndex;
    tabel.deleteRow(rowIndex);
    hitungBiayaResep(tabel);
  }

  // RACIK                                                       
  function komposisiRowHtml() {
    return '<tr class="racik-komposisi-row">' +
      '<td></td>' +
      '<td>' +
        '<select class="form-control select2resep-racik" name="id_obat_racik[]" onchange="pilihObatRacik(this)">' +
          '<option value="">Pilih Obat</option>' +
        '</select>' +
      '</td>' +
      '<td><input type="text" class="form-control" placeholder="Jumlah" name="jumlah_racik[]"></td>' +
      '<td><input type="text" class="form-control" placeholder="Auto" name="satuan_racik[]" readonly></td>' +
      '<td><input type="text" class="form-control" placeholder="Dosis" name="dosis_racik[]"></td>' +
      '<td style="text-align:center;">' +
        '<button type="button" class="btn btn-danger btn-aksi" onclick="$(this).closest(\'tr\').remove()">' +
          '<i class="icon-trash"></i>' +
        '</button>' +
      '</td>' +
    '</tr>';
  }

  function pilihObatRacik(a) {
    var data   = $(a).find(':selected').data();
    var parent = a.parentNode.parentNode;
    $(parent).find('input[name="satuan_racik[]"]').val(
      data.data.master_obat_satuan ? data.data.master_obat_satuan.nama_satuan : ''
    );
  }

  function addKomposisiRacik{{ $riwayatPasien->id }}(btn) {
    var extraRow = $(btn).closest('tr').nextAll('.racik-extra-row').first();
    var newRow   = $(komposisiRowHtml()).insertBefore(extraRow);
    initSelect2Racikan(newRow.find('.select2resep-racik'));
  }

  function addRacikGroup{{ $riwayatPasien->id }}() {
    var group = $(
      '<tr class="racik-group-row">' +
        '<td>' +
          '<select class="form-control" name="metode_racikan[]">' +
            '<option value="">Pilih racikan</option>' +
            '<option>Puyer</option>' +
            '<option>Kapsul</option>' +
            '<option>Salep</option>' +
          '</select>' +
        '</td>' +
        '<td>' +
          '<select class="form-control select2resep-racik" name="id_obat_racik[]" onchange="pilihObatRacik(this)">' +
            '<option value="">Pilih Obat</option>' +
          '</select>' +
        '</td>' +
        '<td><input type="text" class="form-control" name="jumlah_racik[]" placeholder="Jumlah"></td>' +
        '<td><input type="text" class="form-control" name="satuan_racik[]" readonly placeholder="Auto"></td>' +
        '<td><input type="text" class="form-control" name="dosis_racik[]" placeholder="Dosis"></td>' +
        '<td style="text-align:center;">' +
          '<button type="button" class="btn btn-success btn-aksi" onclick="addKomposisiRacik{{ $riwayatPasien->id }}(this)">' +
            '<i class="icon-plus"></i>' +
          '</button>' +
        '</td>' +
      '</tr>' +
      '<tr class="racik-extra-row">' +
        '<td></td>' +
        '<td>' +
          '<label class="racik-extra-label">Jumlah Racik</label>' +
          '<input type="text" class="form-control" name="jumlah_total_racik[]" placeholder="Jumlah Racik">' +
        '</td>' +
        '<td colspan="2">' +
          '<label class="racik-extra-label">Aturan Pakai</label>' +
          '<input type="text" class="form-control" name="aturan_pakai_racik[]" placeholder="Aturan Pakai">' +
        '</td>' +
        '<td>' +
          '<label class="racik-extra-label">Catatan</label>' +
          '<input type="text" class="form-control" name="catatan_racik[]" placeholder="Catatan">' +
        '</td>' +
        '<td style="text-align:center;vertical-align:bottom;padding-bottom:4px;">' +
          '<button type="button" class="btn btn-danger btn-aksi btn-hapus-grup-racik" onclick="hapusGrupRacik(this)">' +
            '<i class="icon-trash"></i>' +
          '</button>' +
        '</td>' +
      '</tr>'
    );

    $('#racik-body-{{ $riwayatPasien->id }}').append(group);
    initSelect2Racikan(group.find('.select2resep-racik')); 
  }

  function hapusGrupRacik(btn) {
    var extraRow = $(btn).closest('tr.racik-extra-row');
    var prevRows = extraRow.prevAll('tr');
    var toDelete = [extraRow];

    prevRows.each(function () {
      toDelete.push(this);
      if ($(this).hasClass('racik-group-row')) return false;
    });

    $.each(toDelete, function () { $(this).remove(); });
  }

  // READY                                                       
  $(document).ready(function () {
    if ('{{ $riwayatPasien->log_status }}' === 'Done') {
      $('.btn-delete-obat').attr('disabled', true);
    }

    // Intercept form submission to inject racikan_items JSON
    var $form = $('#tabel-racik-{{ $riwayatPasien->id }}').closest('form');
    if ($form.length) {
        $form.on('submit', function(e) {
            // Hapus input racikan_items yang lama jika ada
            $(this).find('input[name="racikan_items"]').remove();

            var racikanData = {};
            var counter = 1;
            
            var today = new Date();
            var yyyy = today.getFullYear();
            var mm = String(today.getMonth() + 1).padStart(2, '0');
            var dd = String(today.getDate()).padStart(2, '0');
            var datePrefix = yyyy + mm + dd;
            
          // Loop per group racikan
          $('#racik-body-{{ $riwayatPasien->id }}').find('.racik-group-row').each(function() {
          var idPendaftaran = '{{ $riwayatPasien->id }}'; 
          var groupKey = datePrefix + '-' + idPendaftaran + '-' + String(counter++).padStart(3, '0');
          
          racikanData[groupKey] = [];
                
                var $groupRow = $(this);
                // Komposisi pertama di baris grup
                var metode = $groupRow.find('select[name="metode_racikan[]"], input[type="hidden"][name="metode_racikan[]"]').val();
                var obatId = $groupRow.find('select[name="id_obat_racik[]"], input[type="hidden"][name="id_obat_racik[]"]').val();
                var namaObat = $groupRow.find('select[name="id_obat_racik[]"] option:selected').text() || $groupRow.find('input[type="hidden"][name="nama_obat_racik[]"]').val();
                var jumlah = $groupRow.find('input[type="text"][name="jumlah_racik[]"], input[type="hidden"][name="jumlah_racik[]"]').first().val();
                var satuan = $groupRow.find('input[type="text"][name="satuan_racik[]"], input[type="hidden"][name="satuan_racik[]"]').first().val();
                var dosis = $groupRow.find('input[type="text"][name="dosis_racik[]"], input[type="hidden"][name="dosis_racik[]"]').first().val();
                
                // Cari baris ekstra untuk ambil aturan pakai dll
                var $extraRow = $groupRow.nextAll('.racik-extra-row').first();
                var jumlahRacik = $extraRow.find('input[type="text"][name="jumlah_total_racik[]"], input[type="hidden"][name="jumlah_total_racik[]"]').first().val();
                var aturanPakai = $extraRow.find('input[type="text"][name="aturan_pakai_racik[]"], input[type="hidden"][name="aturan_pakai_racik[]"]').first().val();
                var catatan = $extraRow.find('input[type="text"][name="catatan_racik[]"], input[type="hidden"][name="catatan_racik[]"]').first().val();

                if (obatId) {
                    racikanData[groupKey].push({
                        obat_id: obatId,
                        nama_obat: namaObat,
                        jumlah: jumlah,
                        satuan_id: '', 
                        nama_satuan: satuan,
                        dosis: dosis,
                        metode_racikan: metode,
                        jumlah_racik: jumlahRacik,
                        aturan_pakai: aturanPakai,
                        keterangan: catatan,
                        catatan_racik: catatan
                    });
                }
                
                var $next = $groupRow.next();
                while ($next.length && $next.hasClass('racik-komposisi-row')) {
                    var cObatId = $next.find('select[name="id_obat_racik[]"], input[type="hidden"][name="id_obat_racik[]"]').val();
                    var cNamaObat = $next.find('select[name="id_obat_racik[]"] option:selected').text() || $next.find('input[type="hidden"][name="nama_obat_racik[]"]').val();
                    var cJumlah = $next.find('input[type="text"][name="jumlah_racik[]"], input[type="hidden"][name="jumlah_racik[]"]').first().val();
                    var cSatuan = $next.find('input[type="text"][name="satuan_racik[]"], input[type="hidden"][name="satuan_racik[]"]').first().val();
                    var cDosis = $next.find('input[type="text"][name="dosis_racik[]"], input[type="hidden"][name="dosis_racik[]"]').first().val();
                    
                    if (cObatId) {
                        racikanData[groupKey].push({
                            obat_id: cObatId,
                            nama_obat: cNamaObat,
                            jumlah: cJumlah,
                            nama_satuan: cSatuan,
                            dosis: cDosis,
                            metode_racikan: metode,
                            jumlah_racik: jumlahRacik,
                            aturan_pakai: aturanPakai,
                            keterangan: catatan,
                            catatan_racik: catatan
                        });
                    }
                    $next = $next.next();
                }
            });

            if (Object.keys(racikanData).length > 0) {
                $('<input>').attr({
                    type: 'hidden',
                    name: 'racikan_items',
                    value: JSON.stringify(racikanData)
                }).appendTo(this);
            }
        });
        
    }
  });

</script>
@endpush