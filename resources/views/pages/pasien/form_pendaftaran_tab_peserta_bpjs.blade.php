<div class="row" style="margin-bottom: 15px;">
  <div class="col-md-12 col-12 row">
    <div class="col-md-6">
      <div class="form-group form-inline">
        <label class="col-md-4 col-form-label" style="text-align: left;">KTP/No. BPJS</label>
        <div class="col-md-8 p-0">
          <div class="input-group">
            <input type="text" id="cari_peserta" name="cari_peserta" class="form-control" placeholder="KTP/No. BPJS" aria-label="" aria-describedby="basic-addon1" value="3515183103690002">
            <div class="input-group-prepend">
              <button class="btn btn-default btn-border" type="button" style="border-radius: 0px 5px 5px 0px;" onclick="cariPeserta();">Cari</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-12">
    <hr>
  </div>
  <div class="col-md-12 col-12 row">
    <div class="col-md-6">
      <div class="form-group form-inline">
        <label class="col-md-4 col-form-label" style="text-align: left;">NIK</label>
        <div class="col-md-8 p-0">
          <input type="text" id="peserta_nik_pasien_bpjs" name="peserta_nik_pasien_bpjs" class="form-control input-full readonly" placeholder="NIK" value="">
        </div>
      </div>
      <div class="form-group form-inline">
        <label class="col-md-4 col-form-label" style="text-align: left;">No. BPJS</label>
        <div class="col-md-8 p-0">
          <input type="text" id="peserta_nomor_peserta_bpjs" name="peserta_nomor_peserta_bpjs" class="form-control input-full readonly" placeholder="No. BPJS" value="">
        </div>
      </div>
      <div class="form-group form-inline">
        <label class="col-md-4 col-form-label" style="text-align: left;">Jenis Peserta</label>
        <div class="col-md-8 p-0">
          <input type="text" id="peserta_jenis_peserta_bpjs" name="peserta_jenis_peserta_bpjs" class="form-control input-full readonly" placeholder="Jenis Peserta" value="">
        </div>
      </div>
      <div class="form-group form-inline">
        <label class="col-md-4 col-form-label" style="text-align: left;">Hak Kelas</label>
        <div class="col-md-8 p-0">
          <input type="text" id="peserta_hak_kelas_bpjs" name="peserta_hak_kelas_bpjs" class="form-control input-full readonly" placeholder="Hak Kelas" value="">
        </div>
      </div>
    </div>

    <div class="col-md-6">
      <div class="form-group form-inline">
        <label class="col-md-4 col-form-label" style="text-align: left;">Nama Pasien</label>
        <div class="col-md-8 p-0">
          <input type="text" id="peserta_nama_pasien_bpjs" name="peserta_nama_pasien_bpjs" class="form-control input-full readonly" placeholder="Nama Pasien" value="">
        </div>
      </div>
      <div class="form-group form-inline">
        <label class="col-md-4 col-form-label" style="text-align: left;">Tanggal Lahir</label>
        <div class="col-md-8 p-0">
          <input type="text" id="peserta_tanggal_lahir_bpjs" name="peserta_tanggal_lahir_bpjs" class="form-control input-full readonly" placeholder="Tanggal Lahir" value="">
        </div>
      </div>
      <div class="form-group form-inline">
        <label class="col-md-4 col-form-label" style="text-align: left;">Jenis Kelamin</label>
        <div class="col-md-8 p-0">
          <input type="text" id="peserta_jenis_kelamin_bpjs" name="peserta_jenis_kelamin_bpjs" class="form-control input-full readonly" placeholder="Jenis Kelamin" value="">
        </div>
      </div>
      <div class="form-group form-inline" style="display: none;">
        <label class="col-md-4 col-form-label" style="text-align: left;">Kode Faskes</label>
        <div class="col-md-8 p-0">
          <input type="text" id="peserta_kode_faskes" name="peserta_kode_faskes" class="form-control input-full readonly" placeholder="Kode Faskes" value="">
        </div>
      </div>
      <div class="form-group form-inline">
        <label class="col-md-4 col-form-label" style="text-align: left;">Faskes Tingkat I</label>
        <div class="col-md-8 p-0">
          <input type="text" id="peserta_nama_faskes" name="peserta_nama_faskes" class="form-control input-full readonly" placeholder="Faskes Tingkat I" value="">
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-12 col-12 px-4">
    <button class="btn btn-default btn-border m-2" type="button" onclick="cariDataRujukan();">Cari Data Rujukan Peserta</button>
  </div>
  <div class="col-md-12 col-12 px-4">
    <div class="table-responsive m-2" id="list-rujukan-peserta" style="padding-right: 32px;">
    </div>
  </div>
  <div class="col-md-12 col-12 px-4">
    <button class="btn btn-default btn-border m-2" type="button" onclick="cariDataSep();">Cari Data History Layanan Peserta</button>
  </div>
  <div class="col-md-12 col-12 px-4">
    <div class="table-responsive m-2" id="list-sep-peserta" style="padding-right: 32px;">
    </div>
  </div>
</div>

<script>
  disabledReadonly();

  function disabledReadonly() {
    $('.readonly').attr('readonly', 'readonly');
  };

  function cariPeserta() {
    if ($('#cari_sep').val() != '') {
      $('#overlay').show();
      $.ajax({
        url: "{{ url('/bpjsService/cariPeserta') }}/" + $('#cari_peserta').val(),
        type: "get",

        success: function (response) {
          if (response.code == 200) {
            $('#peserta_nik_pasien_bpjs').val(response.data.peserta.nik);
            $('#peserta_nomor_peserta_bpjs').val(response.data.peserta.noKartu);
            $('#peserta_nama_pasien_bpjs').val(response.data.peserta.nama);
            $('#peserta_jenis_peserta_bpjs').val(response.data.peserta.jenisPeserta.keterangan);
            $('#peserta_tanggal_lahir_bpjs').val(response.data.peserta.tglLahir);
            $('#peserta_hak_kelas_bpjs').val(response.data.peserta.hakKelas.keterangan);
            $('#peserta_kode_faskes').val(response.data.peserta.provUmum.kdProvider);
            $('#peserta_nama_faskes').val(response.data.peserta.provUmum.nmProvider);
            if (response.data.peserta.sex=='L') {
              $('#peserta_jenis_kelamin_bpjs').val('LAKI-LAKI');
            } else {
              $('#peserta_jenis_kelamin_bpjs').val('PEREMPUAN');
            }
            $('#overlay').hide();
          } else {
            clearPeserta();
            swal(response.flag, response.message, 'error' );
            $('#overlay').hide();
          }
        },
        error: function (jqXHR, textStatus, errorThrown) {
          console.log(textStatus, errorThrown);
          $('#overlay').hide();
        }
      });
    }
  };

  function cariDataRujukan() {
    if ($('#cari_sep').val() != '') {
      $('#overlay').show();
      $.ajax({
        url: "{{ url('/bpjsService/cariListRujukanPeserta') }}/" + $('#peserta_nomor_peserta_bpjs').val(),
        type: "get",
        success: function (response) {
          $('#list-rujukan-peserta').html(response);
          $('#overlay').hide();
        },
        error: function (jqXHR, textStatus, errorThrown) {
          console.log(textStatus, errorThrown);
          $('#overlay').hide();
        }
      });
    }
  };

  function cariDataSep() {
    if ($('#cari_sep').val() != '') {
      $('#overlay').show();
      $.ajax({
        url: "{{ url('/bpjsService/cariSepPeserta') }}/" + $('#peserta_nomor_peserta_bpjs').val(),
        type: "get",
        success: function (response) {
          $('#list-sep-peserta').html(response);
          $('#overlay').hide();
        },
        error: function (jqXHR, textStatus, errorThrown) {
          console.log(textStatus, errorThrown);
          $('#overlay').hide();
        }
      });
    }
  };

  function deleteDataSep(nomorSep) {
    $('#overlay').show();
    $.ajax({
      url: "{{ url('/bpjsService/deleteSepPeserta') }}/" + nomorSep,
      type: "get",
      success: function (response) {
        // $('#list-sep-peserta').html(response);
        $('#overlay').hide();
      },
      error: function (jqXHR, textStatus, errorThrown) {
        console.log(textStatus, errorThrown);
        $('#overlay').hide();
      }
    });
  };

  function clearPeserta() {
    $('#peserta_nik_pasien_bpjs').val('');
    $('#peserta_nomor_peserta_bpjs').val('');
    $('#peserta_nama_pasien_bpjs').val('');
    $('#peserta_jenis_peserta_bpjs').val('');
    $('#peserta_tanggal_lahir_bpjs').val('');
    $('#peserta_hak_kelas_bpjs').val('');
    $('#peserta_kode_faskes').val('');
    $('#peserta_nama_faskes').val('');
    $('#peserta_jenis_kelamin_bpjs').val('');
  }
</script>
