<div class="row" style="margin-bottom: 15px;">
  <div class="col-md-12 col-12 row">
    <div class="col-md-6">
      <div class="form-group form-inline">
        <label class="col-md-4 col-form-label" style="text-align: left;">Cari SEP</label>
        <div class="col-md-8 p-0">
          <div class="input-group">
            <input type="text" id="cari_sep" name="cari_sep" class="form-control" placeholder="Cari SEP" aria-label="" aria-describedby="basic-addon1" value="0173B0300122P000026">
            <div class="input-group-prepend">
              <button class="btn btn-default btn-border" type="button" style="border-radius: 0px 5px 5px 0px;" onclick="cariSep();">Cari</button>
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
          <input type="text" id="nik_pasien_bpjs" name="nik_pasien_bpjs" class="form-control input-full readonly" placeholder="NIK" value="">
        </div>
      </div>
      <div class="form-group form-inline">
        <label class="col-md-4 col-form-label" style="text-align: left;">No. BPJS</label>
        <div class="col-md-8 p-0">
          <input type="text" id="nomor_peserta_bpjs" name="nomor_peserta_bpjs" class="form-control input-full readonly" placeholder="No. BPJS" value="">
        </div>
      </div>
      <div class="form-group form-inline">
        <label class="col-md-4 col-form-label" style="text-align: left;">Jenis Peserta</label>
        <div class="col-md-8 p-0">
          <input type="text" id="jenis_peserta_bpjs" name="jenis_peserta_bpjs" class="form-control input-full readonly" placeholder="Jenis Peserta" value="">
        </div>
      </div>
      <div class="form-group form-inline">
        <label class="col-md-4 col-form-label" style="text-align: left;">Hak Kelas</label>
        <div class="col-md-8 p-0">
          <input type="text" id="hak_kelas_bpjs" name="hak_kelas_bpjs" class="form-control input-full readonly" placeholder="Hak Kelas" value="">
        </div>
      </div>
      <div class="form-group form-inline">
        <label class="col-md-4 col-form-label" style="text-align: left;">Nama Pasien</label>
        <div class="col-md-8 p-0">
          <input type="text" id="nama_pasien_bpjs" name="nama_pasien_bpjs" class="form-control input-full readonly" placeholder="Nama Pasien" value="">
        </div>
      </div>
      <div class="form-group form-inline">
        <label class="col-md-4 col-form-label" style="text-align: left;">Tanggal Lahir</label>
        <div class="col-md-8 p-0">
          <input type="text" id="tanggal_lahir_bpjs" name="tanggal_lahir_bpjs" class="form-control input-full readonly" placeholder="Tanggal Lahir" value="">
        </div>
      </div>
      <div class="form-group form-inline">
        <label class="col-md-4 col-form-label" style="text-align: left;">Jenis Kelamin</label>
        <div class="col-md-8 p-0">
          <input type="text" id="jenis_kelamin_bpjs" name="jenis_kelamin_bpjs" class="form-control input-full readonly" placeholder="Jenis Kelamin" value="">
        </div>
      </div>
    </div>

    <div class="col-md-6">
      <div class="form-group form-inline">
        <label class="col-md-4 col-form-label" style="text-align: left;">No. Kunjungan</label>
        <div class="col-md-8 p-0">
          <input type="text" id="nomor_kunjungan" name="nomor_kunjungan" class="form-control input-full readonly" placeholder="Nomor Kunjungan" value="">
        </div>
      </div>
      <div class="form-group form-inline">
        <label class="col-md-4 col-form-label" style="text-align: left;">Tgl. Kunjungan</label>
        <div class="col-md-8 p-0">
          <input type="text" id="tanggal_kunjungan" name="tanggal_kunjungan" class="form-control input-full readonly" placeholder="yyyy-mm-dd" value="">
        </div>
      </div>
      <div class="form-group form-inline" style="display: none;">
        <label class="col-md-4 col-form-label" style="text-align: left;">Kode Faskes</label>
        <div class="col-md-8 p-0">
          <input type="text" id="kode_faskes" name="kode_faskes" class="form-control input-full readonly" placeholder="Kode Faskes" value="">
        </div>
      </div>
      <div class="form-group form-inline">
        <label class="col-md-4 col-form-label" style="text-align: left;">Faskes Perujuk</label>
        <div class="col-md-8 p-0">
          <input type="text" id="nama_faskes" name="nama_faskes" class="form-control input-full readonly" placeholder="Nama Faskes" value="">
        </div>
      </div>
      <div class="form-group form-inline" style="display: none;">
        <label class="col-md-4 col-form-label" style="text-align: left;">Kode Diagnosa</label>
        <div class="col-md-8 p-0">
          <input type="text" id="kode_diagnosa" name="kode_diagnosa" class="form-control input-full readonly" placeholder="Kode Diagnosa" value="">
        </div>
      </div>
      <div class="form-group form-inline">
        <label class="col-md-4 col-form-label" style="text-align: left;">Diagnosa</label>
        <div class="col-md-8 p-0">
          <input type="text" id="nama_diagnosa" name="nama_diagnosa" class="form-control input-full readonly" placeholder="Nama Diagnosa" value="">
        </div>
      </div>
      <div class="form-group form-inline">
        <label class="col-md-4 col-form-label" style="text-align: left;">Layanan</label>
        <div class="col-md-8 p-0">
          <input type="text" id="nama_layanan" name="nama_layanan" class="form-control input-full readonly" placeholder="Layanan" value="">
        </div>
      </div>
      <div class="form-group form-inline" style="display: none;">
        <label class="col-md-4 col-form-label" style="text-align: left;">Kode Poli Rujukan</label>
        <div class="col-md-8 p-0">
          <input type="text" id="kode_poli_rujukan" name="kode_poli_rujukan" class="form-control input-full readonly" placeholder="Kode Poli Rujukan" value="">
        </div>
      </div>
      <div class="form-group form-inline">
        <label class="col-md-4 col-form-label" style="text-align: left;">Poli Rujukan</label>
        <div class="col-md-8 p-0">
          <input type="text" id="nama_poli_rujukan" name="nama_poli_rujukan" class="form-control input-full readonly" placeholder="Nama Poli Rujukan" value="">
        </div>
      </div>
      <div class="form-group form-inline">
        <label class="col-md-4 col-form-label" style="text-align: left;">Faskes BPJS</label>
        <div class="col-md-8 p-0">
          <select id="faskes_bpjs" name="faskes_bpjs" class="form-control" style="width: 100%;">
          </select>
        </div>
      </div>
      <div class="form-group form-inline">
        <label class="col-md-4 col-form-label" style="text-align: left;">Diagnosa</label>
        <div class="col-md-8 p-0">
          <select id="diagnosa_bpjs" name="diagnosa_bpjs" class="form-control" style="width: 100%;">
          </select>
        </div>
      </div>
      <div class="form-group form-inline">
        <label class="col-md-4 col-form-label" style="text-align: left;">Poli</label>
        <div class="col-md-8 p-0">
          <select id="poli_bpjs" name="poli_bpjs" class="form-control" style="width: 100%;">
          </select>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-12 col-12 px-4">
    <button class="btn btn-default btn-border m-2" type="button" onclick="createSEP();">Buat SEP</button>
  </div>
</div>

<script>
  disabledReadonly();

  function disabledReadonly() {
    $('.readonly').attr('readonly', 'readonly');
  };

  function cariSep() {
    if ($('#cari_sep').val() != '') {
      $('#overlay').show();
      $.ajax({
        url: "{{ url('/bpjsService/cariSep') }}/" + $('#cari_sep').val(),
        type: "get",

        success: function (response) {
          if (response.code == 200) {
            $('#nomor_kunjungan').val(response.data.rujukan.noKunjungan);
            $('#tanggal_kunjungan').val(response.data.rujukan.tglKunjungan);
            $('#kode_faskes').val(response.data.rujukan.provPerujuk.kode);
            $('#nama_faskes').val(response.data.rujukan.provPerujuk.kode + ' - ' + response.data.rujukan.provPerujuk.nama);
            $('#kode_diagnosa').val(response.data.rujukan.diagnosa.kode);
            $('#nama_diagnosa').val(response.data.rujukan.diagnosa.kode + ' - ' + response.data.rujukan.diagnosa.nama);
            $('#nama_layanan').val(response.data.rujukan.pelayanan.kode + ' - ' + response.data.rujukan.pelayanan.nama);
            $('#kode_poli_rujukan').val(response.data.rujukan.poliRujukan.kode);
            $('#nama_poli_rujukan').val(response.data.rujukan.poliRujukan.kode + ' - ' + response.data.rujukan.poliRujukan.nama);

            $('#nik_pasien_bpjs').val(response.data.rujukan.peserta.nik);
            $('#nomor_peserta_bpjs').val(response.data.rujukan.peserta.noKartu);
            $('#nama_pasien_bpjs').val(response.data.rujukan.peserta.nama);
            $('#jenis_peserta_bpjs').val(response.data.rujukan.peserta.jenisPeserta.keterangan);
            $('#tanggal_lahir_bpjs').val(response.data.rujukan.peserta.tglLahir);
            $('#hak_kelas_bpjs').val(response.data.rujukan.peserta.hakKelas.keterangan);
            if (response.data.rujukan.peserta.sex=='L') {
              $('#jenis_kelamin_bpjs').val('LAKI-LAKI');
            } else {
              $('#jenis_kelamin_bpjs').val('PEREMPUAN');
            }
            $('#overlay').hide();
          } else {
            clearPasien();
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

  function createSEP() {
    swal({
      title: 'Buat SEP',
      text: "Apakah anda yakin akan membuat SEP atas Rujukan ini ?",
      type: 'info',
      icon: "info",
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
    }).then((Delete) => {
      if (Delete) {
        // $('#overlay').show();
        $.ajax({
          type: 'ajax',
          method: 'POST',
          url: '{{ url("/bpjsService/createSep") }}',
          data: {
            "_token": "{{ csrf_token() }}"
          },
          async: true,
          dataType: 'json',
          success: function (response) {
            swal({
              title: response.message,
              type: 'success',
              icon: 'success'
            });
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
      } else {
        swal.close();
      }
    });
  };

  function clearPasien() {
    $('#nomor_kunjungan').val('');
    $('#tanggal_kunjungan').val('');
    $('#kode_faskes').val('');
    $('#nama_faskes').val('');
    $('#kode_diagnosa').val('');
    $('#nama_diagnosa').val('');
    $('#nama_layanan').val('');
    $('#kode_poli_rujukan').val('');
    $('#nama_poli_rujukan').val('');
    $('#nik_pasien_bpjs').val('');
    $('#nomor_peserta_bpjs').val('');
    $('#nama_pasien_bpjs').val('');
    $('#jenis_peserta_bpjs').val('');
    $('#hak_kelas_bpjs').val('');
    $('#tanggal_lahir_bpjs').val('');
    $('#jenis_kelamin_bpjs').val('');
  }
</script>
