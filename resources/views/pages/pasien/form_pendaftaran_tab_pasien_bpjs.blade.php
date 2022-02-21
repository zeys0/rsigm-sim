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
        <label class="col-md-4 col-form-label" style="text-align: left;">Status Peserta</label>
        <div class="col-md-8 p-0">
          <input type="text" id="status_peserta" name="status_peserta" class="form-control input-full readonly" placeholder="Nomor Kunjungan" value="">
        </div>
      </div>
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
    </div>
  </div>
  <div class="col-12">
    <hr>
  </div>
  <div class="col-md-12 col-12 row" id="form-pasien-baru" style="display: none;">
    <div class="col-12">
      <div class="col-12">
        <div class="form-group" style="width: 100%; text-align: center; border: solid 1px green; color: green; margin: 5px 0px 10px 10px; height: 42px; font-size: 20px; border-radius: 5px;" id="info-pasien">
          Pasien belum terdaftar, silahkan input data pendaftaran pasien baru
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="form-group form-inline">
        <label class="col-md-4 col-form-label" style="text-align: left;">Nomor RM</label>
        <div class="col-md-8 p-0">
          <input type="text" id="nomor_rm" name="nomor_rm" class="form-control input-full" value="-- Auto --" disabled="disabled" placeholder="Nomor RM">
        </div>
      </div>
      <div class="form-group form-inline">
        <label class="col-md-4 col-form-label" style="text-align: left;">Nama Pasien</label>
        <div class="col-md-8 p-0">
          <input type="text" id="nama" name="nama" class="form-control input-full" value="" placeholder="Nama Pasien">
        </div>
      </div>
      <div class="form-group form-inline">
        <label class="col-md-4 col-form-label" style="text-align: left;">Jenis Pasien</label>
        <div class="col-md-8 p-0">
          <input type="text" id="pasien_jenis_id" name="pasien_jenis_id" class="form-control input-full" value="BPJS" placeholder="Jenis Pasien">
        </div>
      </div>
      <div class="form-group form-inline">
        <div class="col-md-4" style="padding-left: 10px; padding-right: 10px;">
          <select id="identitas" class="input-full" style="height: 42px; color: #495057; font-weight: bold; border: transparent;" onChange="identitasOption();">
            <option value="KTP" selected>KTP</option>
            <option value="SIM">SIM</option>
            <option value="Passport">Passport</option>
          </select>
        </div>
        <div class="col-md-8 p-0">
          <div class="input-icon" id="identitas-ktp">
            <input type="pokok" id="ktp" name="ktp" class="form-control input-full" placeholder="33221803********" value="">
            <span id="ktp_icon" class="input-icon-addon"></span>
          </div>
          <div class="input-icon" id="identitas-sim">
            <input type="text" id="sim" name="sim" class="form-control input-full" placeholder="970214******" value="">
            <span id="sim_icon" class="input-icon-addon"></span>
          </div>
          <div class="input-icon" id="identitas-passport">
            <input type="text" id="passport" name="passport" class="form-control input-full" placeholder="A456****" value="">
            <span id="passport_icon" class="input-icon-addon"></span>
          </div>
        </div>
      </div>
      <div class="form-group form-inline">
        <label class="col-md-4 col-form-label" style="text-align: left;">Jenis Kelamin</label>
        <div class="col-md-8 p-0">
          <div class="form-check" style="justify-content: left;">
            <label class="form-radio-label">
              <input class="form-radio-input" type="radio" id="kelamin" name="kelamin" value="Laki-laki">
              <span class="form-radio-sign"> &nbsp;&nbsp;Laki-laki</span>
            </label>
            <label class="form-radio-label">
              <input class="form-radio-input" type="radio" id="kelamin" name="kelamin" value="Perempuan">
              <span class="form-radio-sign"> &nbsp;&nbsp;Perempuan</span>
            </label>
          </div>
        </div>
      </div>
      <div class="form-group form-inline">
        <label class="col-md-4 col-form-label" style="text-align: left;">Status Pernikahan</label>
        <div class="col-md-8 p-0">
          <div class="form-check" style="justify-content: left;">
            <label class="form-radio-label">
              <input class="form-radio-input" type="radio" id="status_pernikahan" name="status_pernikahan" value="Belum Menikah">
              <span class="form-radio-sign"> &nbsp;&nbsp;Belum Menikah</span>
            </label>
            <label class="form-radio-label">
              <input class="form-radio-input" type="radio" id="status_pernikahan" name="status_pernikahan" value="Sudah Menikah">
              <span class="form-radio-sign"> &nbsp;&nbsp;Sudah Menikah</span>
            </label>
          </div>
        </div>
      </div>
      <div class="form-group form-inline">
        <label class="col-md-4 col-form-label" style="text-align: left;">Tanggal Lahir</label>
        <div class="col-md-8 p-0">
          <input type="text" id="tanggal_lahir" name="tanggal_lahir" class="form-control input-full tanggal" placeholder="Tanggal Lahir" value="{{ date('d-m-Y') }}" onchange="getUmur(this);">
          <span id="informasi_umur" style="font-weight: bold; color: green;">Umur : 0 Tahun.</span>
        </div>
      </div>
      <div class="form-group form-inline">
        <label class="col-md-4 col-form-label" style="text-align: left;">Golongan Darah</label>
        <div class="col-md-8 p-0">
          <div class="form-check" style="justify-content: left;">
            <label class="form-radio-label">
              <input class="form-radio-input" type="radio" id="golongan_darah" name="golongan_darah" value="A">
              <span class="form-radio-sign"> &nbsp;&nbsp;A</span>
            </label>
            <label class="form-radio-label">
              <input class="form-radio-input" type="radio" id="golongan_darah" name="golongan_darah" value="B">
              <span class="form-radio-sign"> &nbsp;&nbsp;B</span>
            </label>
            <label class="form-radio-label">
              <input class="form-radio-input" type="radio" id="golongan_darah" name="golongan_darah" value="AB">
              <span class="form-radio-sign"> &nbsp;&nbsp;AB</span>
            </label>
            <label class="form-radio-label">
              <input class="form-radio-input" type="radio" id="golongan_darah" name="golongan_darah" value="O">
              <span class="form-radio-sign"> &nbsp;&nbsp;O</span>
            </label>
            <label class="form-radio-label">
              <input class="form-radio-input" type="radio" id="golongan_darah" name="golongan_darah" value="Tidak Tahu">
              <span class="form-radio-sign"> &nbsp;&nbsp;Tidak Tahu</span>
            </label>
          </div>
        </div>
      </div>
      <div class="form-group form-inline">
        <label class="col-md-4 col-form-label" style="text-align: left;">Agama</label>
        <div class="col-md-8 p-0">
          <select id="agama" name="agama" class="form-group input-full required select2" style="width: 100%;">
            <option value="Islam" selected>Islam</option>
            <option value="Kristen">Kristen</option>
            <option value="Khatolik">Khatolik</option>
            <option value="Hindu">Hindu</option>
            <option value="Budha">Budha</option>
          </select>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="form-group form-inline">
        <label class="col-md-4 col-form-label" style="text-align: left;">Provinsi</label>
        <div class="col-md-6 p-0">
          <select id="provinsi_id" name="provinsi_id" class="form-group input-full required" style="width: 100%;">
          </select>
          <input type="hidden" id="provinsi_nama" name="provinsi_nama" class="form-control input-full" value="">
        </div>
        <!-- Button trigger modal -->
        <div class="col-md-1">
          <button id="btn-tambahProvinsi" type="button" class="btn btn-sm btn-success ml-2" style="height: 42px;"><i class="fas fa-plus"></i></button>
        </div>

      </div>
      <div class="form-group form-inline">
        <label class="col-md-4 col-form-label" style="text-align: left;">Kota</label>
        <div class="col-md-6 p-0">
          <select id="kota_id" name="kota_id" class="form-group input-full required" style="width: 100%;">
          </select>
          <input type="hidden" id="kota_nama" name="kota_nama" class="form-control input-full" value="">
        </div>
        <!-- Button trigger modal -->
        <div class="col-md-1">
          <button id="btn-tambahKota" type="button" class="btn btn-sm btn-success ml-2" style="height: 42px;"><i class="fas fa-plus"></i></button>
        </div>
      </div>
      <div class="form-group form-inline">
        <label class="col-md-4 col-form-label" style="text-align: left;">Kecamatan</label>
        <div class="col-md-6 p-0">
          <select id="kecamatan_id" name="kecamatan_id" class="form-group input-full required" style="width: 100%;">
          </select>
          <input type="hidden" id="kecamatan_nama" name="kecamatan_nama" class="form-control input-full" value="">
        </div>
        <!-- Button trigger modal -->
        <div class="col-md-1">
          <button id="btn-tambahKecamatan" type="button" class="btn btn-sm btn-success ml-2" style="height: 42px;"><i class="fas fa-plus"></i></button>
        </div>
      </div>
      <div class="form-group form-inline">
        <label class="col-md-4 col-form-label" style="text-align: left;">Kelurahan</label>
        <div class="col-md-6 p-0">
          <select id="kelurahan_id" name="kelurahan_id" class="form-group input-full required" style="width: 100%;">
          </select>
          <input type="hidden" id="kelurahan_nama" name="kelurahan_nama" class="form-control input-full" value="">
        </div>
        <!-- Button trigger modal -->
        <div class="col-md-1">
          <button id="btn-tambahKelurahan" type="button" class="btn btn-sm btn-success ml-2" style="height: 42px;"><i class="fas fa-plus"></i></button>
        </div>
      </div>
      <div class="form-group form-inline">
        <label class="col-md-4 col-form-label" style="text-align: left;">Alamat</label>
        <div class="col-md-8 p-0">
          <textarea id="alamat" name="alamat" rows="2" class="form-control input-full" placeholder="Jalan Kaligawe Raya No 4"></textarea>
        </div>
      </div>
      <div class="form-group form-inline">
        <label class="col-md-4 col-form-label" style="text-align: left;">Telepon</label>
        <div class="col-md-8 p-0">
          <input type="text" id="telp" name="telp" class="form-control input-full" placeholder="081234******" value="" required>
        </div>
      </div>
      <div class="form-group form-inline">
        <label class="col-md-4 col-form-label" style="text-align: left;">Ras Pasien</label>
        <div class="col-md-8 p-0">
          <select id="ras_id" name="ras_id" class="form-group input-full required select2" style="width: 100%;">
            @foreach($rasList as $ras)
              <option value="{{ $ras->id }}">{{ $ras->ras }}</option>
            @endforeach
          </select>
        </div>
      </div>
      <div class="form-group form-inline">
        <label class="col-md-4 col-form-label" style="text-align: left;">Pendidikan Terakhir</label>
        <div class="col-md-8 p-0">
          <select id="pendidikan_id" name="pendidikan_id" class="form-group input-full required select2" style="width: 100%;">
            @foreach($pendidikanList as $pendidikan)
              <option value="{{ $pendidikan->id }}">{{ $pendidikan->pendidikan }}</option>
            @endforeach
          </select>
        </div>
      </div>
      <div class="form-group form-inline">
        <label class="col-md-4 col-form-label" style="text-align: left;">Pekerjaan</label>
        <div class="col-md-8 p-0">
          <select id="pekerjaan_id" name="pekerjaan_id" class="form-group input-full required select2" style="width: 100%;">
            @foreach($pekerjaanList as $pekerjaan)
              <option value="{{ $pekerjaan->id }}">{{ $pekerjaan->pekerjaan }}</option>
            @endforeach
          </select>
        </div>
      </div>
      <div class="form-group form-inline">
        <label class="col-md-4 col-form-label" style="text-align: left;">Alergi</label>
        <div class="col-md-8 p-0">
          <textarea id="alergi" name="alergi" rows="2" class="form-control input-full" placeholder="Alergi"></textarea>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-12">
    <hr>
  </div>
  <div class="col-md-12 col-12 row">
    <div class="col-md-6">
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
          if (response.status) {
            $('#nomor_kunjungan').val(response.data.sep.rujukan.noKunjungan);
            $('#tanggal_kunjungan').val(response.data.sep.rujukan.tglKunjungan);
            $('#kode_faskes').val(response.data.sep.rujukan.provPerujuk.kode);
            $('#nama_faskes').val(response.data.sep.rujukan.provPerujuk.kode + ' - ' + response.data.sep.rujukan.provPerujuk.nama);
            $('#kode_diagnosa').val(response.data.sep.rujukan.diagnosa.kode);
            $('#nama_diagnosa').val(response.data.sep.rujukan.diagnosa.kode + ' - ' + response.data.sep.rujukan.diagnosa.nama);
            $('#nama_layanan').val(response.data.sep.rujukan.pelayanan.kode + ' - ' + response.data.sep.rujukan.pelayanan.nama);
            $('#kode_poli_rujukan').val(response.data.sep.rujukan.poliRujukan.kode);
            $('#nama_poli_rujukan').val(response.data.sep.rujukan.poliRujukan.kode + ' - ' + response.data.sep.rujukan.poliRujukan.nama);

            $('#nik_pasien_bpjs').val(response.data.sep.rujukan.peserta.nik);
            $('#nomor_peserta_bpjs').val(response.data.sep.rujukan.peserta.noKartu);
            $('#nama_pasien_bpjs').val(response.data.sep.rujukan.peserta.nama);
            $('#jenis_peserta_bpjs').val(response.data.sep.rujukan.peserta.jenisPeserta.keterangan);
            $('#tanggal_lahir_bpjs').val(response.data.sep.rujukan.peserta.tglLahir);
            $('#hak_kelas_bpjs').val(response.data.sep.rujukan.peserta.hakKelas.keterangan);
            $('#status_peserta').val(response.data.sep.rujukan.peserta.statusPeserta.keterangan);
            if (response.data.sep.rujukan.peserta.sex=='L') {
              $('#jenis_kelamin_bpjs').val('LAKI-LAKI');
            } else {
              $('#jenis_kelamin_bpjs').val('PEREMPUAN');
            }
            if (response.data.pasien) {
              $('#form-pasien-baru').show();
            } else {
              $('#form-pasien-baru').show();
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
