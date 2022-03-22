<div class="row" style="margin-bottom: 15px;">
  <div class="col-md-12 col-12 row">
    <div class="col-md-6">
      <div class="form-group form-inline">
        <label class="col-md-4 col-form-label" style="text-align: left;">KTP/No. BPJS</label>
        <div class="col-md-8 p-0">
          <div class="input-group">
            <input type="text" id="cari_peserta" list="samplePeserta" name="cari_peserta" class="form-control" placeholder="KTP/No. BPJS" aria-label="" aria-describedby="basic-addon1" value="">
            <datalist id="samplePeserta">
              <option value="0002084317389"></option>
              <option value="0002078635026"></option>
            </datalist>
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
    <button class="btn btn-default btn-border m-2" type="button" data-toggle="modal" data-target="#modal-pengajuan">Pengajuan SEP</button>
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

<!-- Modal Detail Pasien -->
<div class="modal" id="modal-pengajuan" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div id="header-modal" class="modal-header">
        <h4 class="modal-title" id="modal-title">Pengajuan SEP</h4>
      </div>
      <div class="modal-body" id="modal-body">
        <div class="row">
          <div class="col-12">
            <div class="form-group form-inline">
              <label class="col-md-4 col-form-label" style="text-align: left;">No. BPJS</label>
              <div class="col-md-8">
                <input type="text" id="pengajuan_nomor_peserta_bpjs" name="pengajuan_nomor_peserta_bpjs" class="form-control input-full readonly" placeholder="No. BPJS" value="">
              </div>
            </div>
            <div class="form-group form-inline">
              <label class="col-md-4 col-form-label" style="text-align: left;">NIK</label>
              <div class="col-md-8">
                <input type="text" id="pengajuan_nik_pasien_bpjs" name="pengajuan_nik_pasien_bpjs" class="form-control input-full readonly" placeholder="NIK" value="">
              </div>
            </div>
            <div class="form-group form-inline">
              <label class="col-md-4 col-form-label" style="text-align: left;">Nama Pasien</label>
              <div class="col-md-8">
                <input type="text" id="pengajuan_nama_pasien_bpjs" name="pengajuan_nama_pasien_bpjs" class="form-control input-full readonly" placeholder="Nama Pasien" value="">
              </div>
            </div>
            <div class="form-group form-inline">
              <label class="col-md-4 col-form-label" style="text-align: left;">Jenis Pelayanan</label>
              <div class="col-md-8">
                <select id="jenis_pengajuan" name="jenis_pengajuan" class="form-control input-full">
                  <option value="2" selected>Rawat Jalan</option>
                  <option value="1">Rawat Inap</option>
                </select>
              </div>
            </div>
            <div class="form-group form-inline">
              <label class="col-md-4 col-form-label" style="text-align: left;">Tanggal Pengajuan</label>
              <div class="col-md-8">
                <input type="text" id="tanggal_pengajuan" name="tanggal_pengajuan" class="form-control input-full tanggal" placeholder="Tanggal Pengajuan" value="{{ date('d-m-Y') }}">
              </div>
            </div>
            <div class="form-group form-inline">
              <label class="col-md-4 col-form-label" style="text-align: left;">Keterangan</label>
              <div class="col-md-8">
                <textarea type="text" id="keterangan_pengajuan" name="keterangan_pengajuan" class="form-control input-full" placeholder="Keterangan" rows="4"></textarea>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer text-center">
        <button type="button" class="btn btn-default" style="position: absolute; left: 15px;" data-dismiss="modal">Kembali</button>
        <button type="button" class="btn btn-success" onclick="pengajuanSep();">Lakukan Pengajuan</button>
      </div>
    </div>
  </div>
</div>

<script>
  disabledReadonly();

  function disabledReadonly() {
    $('.readonly').attr('readonly', 'readonly');
  };

  function cariPeserta() {
    if ($('#cari_peserta').val() != '') {
      $('#overlay').show();
      $.ajax({
        url: "{{ url('/bpjsService/cariPeserta') }}/" + $('#cari_peserta').val(),
        type: "get",
        success: function (response) {
          clearPeserta();
          if (response.code == 200) {
            $('#peserta_nik_pasien_bpjs').val(response.data.peserta.nik);
            $('#peserta_nomor_peserta_bpjs').val(response.data.peserta.noKartu);
            $('#peserta_nama_pasien_bpjs').val(response.data.peserta.nama);
            $('#pengajuan_nik_pasien_bpjs').val(response.data.peserta.nik);
            $('#pengajuan_nomor_peserta_bpjs').val(response.data.peserta.noKartu);
            $('#pengajuan_nama_pasien_bpjs').val(response.data.peserta.nama);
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
    if ($('#cari_peserta').val() != '') {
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
    if ($('#cari_peserta').val() != '') {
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

  function pengajuanSep() {
    $('#overlay').show();
    $.ajax({
      type: 'ajax',
      method: 'post',
      url: '{{ action("BpjsVclaimController@postPengajuanSep") }}',
      data: {
        "_token":       "{{ csrf_token() }}",
        "noKartu":      $('#pengajuan_nomor_peserta_bpjs').val(),
        "jnsPelayanan": $('#jenis_pengajuan').val(),
        "tglSep":       $('#tanggal_pengajuan').val(),
        "keterangan":   $('#keterangan_pengajuan').val()
      },
      async: true,
      dataType: 'json',
      success: function (response) {
        if (response.status) {
          swal({
            title: response.message,
            type: 'success',
            icon: 'success'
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
          title: response.message,
          type: 'error',
          icon: 'error'
        });
        $('#overlay').hide();
      }
    });
  }

  function clearPeserta() {
    $('#peserta_nik_pasien_bpjs').val('');
    $('#peserta_nomor_peserta_bpjs').val('');
    $('#peserta_nama_pasien_bpjs').val('');
    $('#pengajuan_nik_pasien_bpjs').val('');
    $('#pengajuan_nomor_peserta_bpjs').val('');
    $('#pengajuan_nama_pasien_bpjs').val('');
    $('#peserta_jenis_peserta_bpjs').val('');
    $('#peserta_tanggal_lahir_bpjs').val('');
    $('#peserta_hak_kelas_bpjs').val('');
    $('#peserta_kode_faskes').val('');
    $('#peserta_nama_faskes').val('');
    $('#peserta_jenis_kelamin_bpjs').val('');
    $('#list-rujukan-peserta').html('');
    $('#list-sep-peserta').html('');
  }
</script>
