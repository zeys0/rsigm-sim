<div class="row" style="margin-bottom: 15px;">
  <div class="col-md-12 col-12 row">
    <div class="col-md-6">
      <div class="form-group form-inline" style="align-items: flex-start;">
        <label class="col-md-4 col-form-label" style="text-align: left;">Pencarian Data</label>
        <div class="col-md-8 p-0">
          <div class="input-group" style="margin-bottom: 5px;">
            <input type="text" id="cari_sep" name="cari_sep" class="form-control" placeholder="Pencarian Data" aria-label="" aria-describedby="basic-addon1" value="">
            <div class="input-group-prepend">
              <button class="btn btn-default btn-border" type="button" style="border-radius: 0px 5px 5px 0px;" onclick="cariSep();">Cari</button>
            </div>
          </div>
          <span style="color: #28a745; font-style: italic;">* No.Rujukan / No.Peserta / NIK / No.SPRI</span>
        </div>
      </div>
    </div>
  </div>
  <div class="col-12">
    <hr>
  </div>
  <div class="col-md-12 col-12 form-inline">
    <div class="col-md-6">
      <table style="width: 100%;">
        <tr>
          <td style="width: 140px;">NIK</td>
          <td style="width: 20px;">:</td>
          <td id="nik_pasien_bpjs_text"></td>
        </tr>
        <tr>
          <td>No. BPJS</td>
          <td>:</td>
          <td id="nomor_peserta_bpjs_text"></td>
        </tr>
        <tr>
          <td>Jenis Peserta</td>
          <td>:</td>
          <td id="jenis_peserta_bpjs_text"></td>
        </tr>
        <tr>
          <td>Hak Kelas</td>
          <td>:</td>
          <td id="hak_kelas_bpjs_text"></td>
        </tr>
        <tr>
          <td>Nama Pasien</td>
          <td>:</td>
          <td id="nama_pasien_bpjs_text"></td>
        </tr>
        <tr>
          <td>Tanggal Lahir</td>
          <td>:</td>
          <td id="tanggal_lahir_bpjs_text"></td>
        </tr>
        <tr>
          <td>Jenis Kelamin</td>
          <td>:</td>
          <td id="jenis_kelamin_bpjs_text"></td>
        </tr>
      </table>
    </div>
    <div class="col-md-6">
      <table style="width: 100%;">
        <tr>
          <td style="width: 140px;">Status Peserta</td>
          <td style="width: 20px;">:</td>
          <td id="status_peserta_text"></td>
        </tr>
        <tr>
          <td>No. Kunjungan</td>
          <td>:</td>
          <td id="nomor_kunjungan_text"></td>
        </tr>
        <tr>
          <td>Tgl. Kunjungan</td>
          <td>:</td>
          <td id="tanggal_kunjungan_text"></td>
        </tr>
        <tr>
          <td>Faskes Perujuk</td>
          <td>:</td>
          <td id="nama_faskes_text"></td>
        </tr>
        <tr>
          <td>Diagnosa</td>
          <td>:</td>
          <td id="nama_diagnosa_text"></td>
        </tr>
        <tr>
          <td>Layanan</td>
          <td>:</td>
          <td id="nama_layanan_text"></td>
        </tr>
        <tr>
          <td>Poli Rujukan</td>
          <td>:</td>
          <td id="nama_poli_rujukan_text"></td>
        </tr>
      </table>
    </div>
    <input type="hidden" id="nik_pasien_bpjs" name="nik_pasien_bpjs" class="readonly" placeholder="NIK" value="">
    <input type="hidden" id="nomor_peserta_bpjs" name="nomor_peserta_bpjs" class="readonly" placeholder="No. BPJS" value="">
    <input type="hidden" id="jenis_peserta_bpjs" name="jenis_peserta_bpjs" class="readonly" placeholder="Jenis Peserta" value="">
    <input type="hidden" id="hak_kelas_bpjs" name="hak_kelas_bpjs" class="readonly" placeholder="Hak Kelas" value="">
    <input type="hidden" id="nama_pasien_bpjs" name="nama_pasien_bpjs" class="readonly" placeholder="Nama Pasien" value="">
    <input type="hidden" id="tanggal_lahir_bpjs" name="tanggal_lahir_bpjs" class="readonly" placeholder="Tanggal Lahir" value="">
    <input type="hidden" id="jenis_kelamin_bpjs" name="jenis_kelamin_bpjs" class="readonly" placeholder="Jenis Kelamin" value="">
    <input type="hidden" id="status_peserta" name="status_peserta" class="readonly" placeholder="Nomor Kunjungan" value="">
    <input type="hidden" id="nomor_kunjungan" name="nomor_kunjungan" class="readonly" placeholder="Nomor Kunjungan" value="">
    <input type="hidden" id="tanggal_kunjungan" name="tanggal_kunjungan" class="readonly" placeholder="yyyy-mm-dd" value="">
    <input type="hidden" id="asal_faskes" name="asal_faskes" class="readonly" placeholder="Kode Faskes" value="">
    <input type="hidden" id="kode_faskes" name="kode_faskes" class="readonly" placeholder="Kode Faskes" value="">
    <input type="hidden" id="nama_faskes" name="nama_faskes" class="readonly" placeholder="Nama Faskes" value="">
    <input type="hidden" id="kode_diagnosa" name="kode_diagnosa" class="readonly" placeholder="Kode Diagnosa" value="">
    <input type="hidden" id="nama_diagnosa" name="nama_diagnosa" class="readonly" placeholder="Nama Diagnosa" value="">
    <input type="hidden" id="kode_layanan" name="" value="">
    <input type="hidden" id="nama_layanan" name="" class="readonly" placeholder="Layanan" value="">
    <input type="hidden" id="kode_poli_rujukan" name="kode_poli_rujukan" class="readonly" placeholder="Kode Poli Rujukan" value="">
    <input type="hidden" id="nama_poli_rujukan" name="nama_poli_rujukan" class="readonly" placeholder="Nama Poli Rujukan" value="">
  </div>
  <div class="col-12 form-pasien-baru" style="display: none;">
    <hr>
  </div>
  <div class="col-md-12 col-12 row form-pasien-baru" style="display: none;">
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
          <input type="hidden" value="false" name="instalasi_pasien_luar" id="instalasi_pasien_luar">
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
          <input type="hidden" id="pasien_jenis_id" name="pasien_jenis_id" value="2" placeholder="Jenis Pasien">
          <input type="text" id="pasien_jenis" name="" class="form-control input-full" value="BPJS" placeholder="Jenis Pasien" disabled>
        </div>
      </div>
      <div class="form-group form-inline">
        <label class="col-md-4 col-form-label" style="text-align: left;">NIK</label>
        <div class="col-md-8 p-0">
          <input type="text" id="ktp" name="ktp" class="form-control input-full" value="" placeholder="NIK">
          <input type="hidden" id="ktp_old" name="ktp_old" class="form-control input-full" value="" placeholder="NIK">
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
        <div class="col-md-8 form-inline p-0">
          <div style="width: calc(100% - 50px) !important;">
            <select id="provinsi_id" name="provinsi_id" class="form-group input-full required" style="width: 100%;">
            </select>
          </div>
          <button id="btn-tambahProvinsi" type="button" class="btn btn-sm btn-success ml-2" style="height: 42px; width: 42px;"><i class="fas fa-plus"></i></button>
          <input type="hidden" id="provinsi_nama" name="provinsi_nama" class="form-control input-full" value="">
        </div>
      </div>
      <div class="form-group form-inline">
        <label class="col-md-4 col-form-label" style="text-align: left;">Kota</label>
        <div class="col-md-8 form-inline p-0">
          <div style="width: calc(100% - 50px) !important;">
            <select id="kota_id" name="kota_id" class="form-group input-full required" style="width: 100%;">
            </select>
            <input type="hidden" id="kota_nama" name="kota_nama" class="form-control input-full" value="">
          </div>
          <button id="btn-tambahKota" type="button" class="btn btn-sm btn-success ml-2" style="height: 42px; width: 42px;"><i class="fas fa-plus"></i></button>
        </div>
      </div>
      <div class="form-group form-inline">
        <label class="col-md-4 col-form-label" style="text-align: left;">Kecamatan</label>
        <div class="col-md-8 form-inline p-0">
          <div style="width: calc(100% - 50px) !important;">
            <select id="kecamatan_id" name="kecamatan_id" class="form-group input-full required" style="width: 100%;">
            </select>
            <input type="hidden" id="kecamatan_nama" name="kecamatan_nama" class="form-control input-full" value="">
          </div>
          <button id="btn-tambahKecamatan" type="button" class="btn btn-sm btn-success ml-2" style="height: 42px; width: 42px;"><i class="fas fa-plus"></i></button>
        </div>
      </div>
      <div class="form-group form-inline">
        <label class="col-md-4 col-form-label" style="text-align: left;">Kelurahan</label>
        <div class="col-md-8 form-inline p-0">
          <div style="width: calc(100% - 50px) !important;">
            <select id="kelurahan_id" name="kelurahan_id" class="form-group input-full required" style="width: 100%;">
            </select>
            <input type="hidden" id="kelurahan_nama" name="kelurahan_nama" class="form-control input-full" value="">
          </div>
          <button id="btn-tambahKelurahan" type="button" class="btn btn-sm btn-success ml-2" style="height: 42px; width: 42px;"><i class="fas fa-plus"></i></button>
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
  <div class="col-12 form-pasien-lama" style="display: none;">
    <hr>
  </div>
  <div class="col-md-12 col-12 form-inline form-pasien-lama" style="display: none;">
    <div class="col-md-6">
      <input type="hidden" name="pasien_id" id="pasien_lama_pasien_id" value=""/>
      <table style="width: 100%;">
        <tr>
          <td style="width: 140px;">Nomor RM</td>
          <td style="width: 20px;">:</td>
          <td id="pasien_lama_nomor_rm"></td>
        </tr>
        <tr>
          <td>Nama Pasien</td>
          <td>:</td>
          <td id="pasien_lama_nama_pasien"></td>
        </tr>
        <tr>
          <td>Jenis Pasien</td>
          <td>:</td>
          <td id="pasien_lama_jenis_pasien"></td>
        </tr>
        <tr>
          <td>NIK</td>
          <td>:</td>
          <td id="pasien_lama_nik"></td>
        </tr>
        <tr>
          <td>Jenis Kelamin</td>
          <td>:</td>
          <td id="pasien_lama_jenis_kelamin"></td>
        </tr>
        <tr>
          <td>Status Pernikahan</td>
          <td>:</td>
          <td id="pasien_lama_status_pernikahan"></td>
        </tr>
        <tr>
          <td>Tanggal Lahir</td>
          <td>:</td>
          <td id="pasien_lama_tanggal_lahir"></td>
        </tr>
        <tr>
          <td>Golongan Darah</td>
          <td>:</td>
          <td id="pasien_lama_golongan_darah"></td>
        </tr>
        <tr>
          <td>Agama</td>
          <td>:</td>
          <td id="pasien_lama_agama"></td>
        </tr>
        <tr>
          <td>Provinsi</td>
          <td>:</td>
          <td id="pasien_lama_provinsi"></td>
        </tr>
      </table>
    </div>
    <div class="col-md-6">
      <table style="width: 100%;">
        <tr>
          <td style="width: 140px;">Kota</td>
          <td style="width: 20px;">:</td>
          <td id="pasien_lama_kota"></td>
        </tr>
        <tr>
          <td>Kecamatan</td>
          <td>:</td>
          <td id="pasien_lama_kecamatan"></td>
        </tr>
        <tr>
          <td>Kelurahan</td>
          <td>:</td>
          <td id="pasien_lama_kelurahan"></td>
        </tr>
        <tr>
          <td style="height: 46px; vertical-align: top;">Alamat</td>
          <td style="height: 46px; vertical-align: top;">:</td>
          <td id="pasien_lama_alamat" style="height: 46px; vertical-align: top;"></td>
        </tr>
        <tr>
          <td>Telepon</td>
          <td>:</td>
          <td id="pasien_lama_telepon"></td>
        </tr>
        <tr>
          <td>Ras Pasien</td>
          <td>:</td>
          <td id="pasien_lama_ras"></td>
        </tr>
        <tr>
          <td>Pendidikan Terakhir</td>
          <td>:</td>
          <td id="pasien_lama_pendidikan_terakhir"></td>
        </tr>
        <tr>
          <td>Pekerjaan</td>
          <td>:</td>
          <td id="pasien_lama_pekerjaan"></td>
        </tr>
        <tr>
          <td>Alergi</td>
          <td>:</td>
          <td id="pasien_lama_alergi"></td>
        </tr>
      </table>
    </div>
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
          if (response.status==true) {
            switch (response.type) {
              case 'Rujukan':
                var peserta = response.data.data.rujukan.peserta;

                $('#asal_faskes').val(response.data.data.asalFaskes);
                $('#asal_faskes_text').html(response.data.data.asalFaskes);
                $('#nomor_kunjungan').val(response.data.data.rujukan.noKunjungan);
                $('#nomor_kunjungan_text').html(response.data.data.rujukan.noKunjungan);
                $('#tanggal_kunjungan').val(response.data.data.rujukan.tglKunjungan);
                $('#keluhan').val(response.data.data.rujukan.keluhan);
                $('#tanggal_kunjungan_text').html(response.data.data.rujukan.tglKunjungan);
                $('#kode_faskes').val(response.data.data.rujukan.provPerujuk.kode);
                $('#nama_faskes').val(response.data.data.rujukan.provPerujuk.kode + ' - ' + response.data.data.rujukan.provPerujuk.nama);
                $('#nama_faskes_text').html(response.data.data.rujukan.provPerujuk.kode + ' - ' + response.data.data.rujukan.provPerujuk.nama);
                $('#kode_diagnosa').val(response.data.data.rujukan.diagnosa.kode);
                $('#nama_diagnosa').val(response.data.data.rujukan.diagnosa.kode + ' - ' + response.data.data.rujukan.diagnosa.nama);
                $('#nama_diagnosa_text').html(response.data.data.rujukan.diagnosa.kode + ' - ' + response.data.data.rujukan.diagnosa.nama);
                $('#kode_layanan').val(response.data.data.rujukan.pelayanan.kode);
                $('#nama_layanan').val(response.data.data.rujukan.pelayanan.kode + ' - ' + response.data.data.rujukan.pelayanan.nama);
                $('#nama_layanan_text').html(response.data.data.rujukan.pelayanan.kode + ' - ' + response.data.data.rujukan.pelayanan.nama);
                $('#kode_poli_rujukan').val(response.data.data.rujukan.poliRujukan.kode);
                $('#nama_poli_rujukan').val(response.data.data.rujukan.poliRujukan.kode + ' - ' + response.data.data.rujukan.poliRujukan.nama);
                $('#nama_poli_rujukan_text').html(response.data.data.rujukan.poliRujukan.kode + ' - ' + response.data.data.rujukan.poliRujukan.nama);
                break;

              case 'Peserta':
                var peserta = response.data.data.peserta;
                break;

              case 'Nik':
                var peserta = response.data.data.peserta;
                break;

              case 'Spri':
                var peserta = response.data.data.peserta;
                break;

              default:
                swal('Type response tidak dikenali.', 'Pastikan inputan pencarian dengan data yang sesuai!', 'error');
                $('overlay').hide();
                break;
            }

            $('#nik_pasien_bpjs').val(peserta.nik);
            $('#nik_pasien_bpjs_text').html(peserta.nik);
            $('#nomor_peserta_bpjs').val(peserta.noKartu);
            $('#nomor_peserta_bpjs_text').html(peserta.noKartu);
            $('#nama_pasien_bpjs').val(peserta.nama);
            $('#nama_pasien_bpjs_text').html(peserta.nama);
            $('#jenis_peserta_bpjs').val(peserta.jenisPeserta.keterangan);
            $('#jenis_peserta_bpjs_text').html(peserta.jenisPeserta.keterangan);
            $('#tanggal_lahir_bpjs').val(peserta.tglLahir);
            $('#tanggal_lahir_bpjs_text').html(peserta.tglLahir);
            $('#hak_kelas_bpjs').val(peserta.hakKelas.keterangan);
            $('#hak_kelas_bpjs_text').html(peserta.hakKelas.keterangan);
            $('#status_peserta').val(peserta.statusPeserta.keterangan);
            $('#status_peserta_text').html(peserta.statusPeserta.keterangan);
            if (peserta.sex=='L') {
              $('#jenis_kelamin_bpjs').val('LAKI-LAKI');
              $('#jenis_kelamin_bpjs_text').html('LAKI-LAKI');
            } else {
              $('#jenis_kelamin_bpjs').val('PEREMPUAN');
              $('#jenis_kelamin_bpjs_text').html('PEREMPUAN');
            }

            if (response.data.pasien) {
              $('#pasien_lama_pasien_id').val(response.data.pasien.id);
              $('#pasien_lama_nomor_rm').html(response.data.pasien.nomor_rm);
              $('#pasien_lama_nama_pasien').html(response.data.pasien.nama);
              $('#pasien_lama_jenis_pasien').html(response.data.pasien.pasien_jenis_id);
              $('#pasien_lama_nik').html(response.data.pasien.ktp);
              $('#pasien_lama_jenis_kelamin').html(response.data.pasien.kelamin);
              $('#pasien_lama_status_pernikahan').html(response.data.pasien.status_pernikahan);
              $('#pasien_lama_tanggal_lahir').html(response.data.pasien.tanggal_lahir);
              $('#pasien_lama_golongan_darah').html(response.data.pasien.golongan_darah);
              $('#pasien_lama_agama').html(response.data.pasien.agama);

              $('#pasien_lama_provinsi').html(response.data.pasien.provinsi_nama);
              $('#pasien_lama_kota').html(response.data.pasien.kota_nama);
              $('#pasien_lama_kecamatan').html(response.data.pasien.kecamatan_nama);
              $('#pasien_lama_kelurahan').html(response.data.pasien.kelurahan_nama);
              $('#pasien_lama_alamat').html(response.data.pasien.alamat);
              $('#pasien_lama_telepon').html(response.data.pasien.telp);
              if (response.data.pasien.ras != null) {
                $('#pasien_lama_ras').html(response.data.pasien.ras.ras);
              }
              $('#pasien_lama_pendidikan_terakhir').html(response.data.pasien.pasien_pendidikan.pendidikan);
              $('#pasien_lama_pekerjaan').html(response.data.pasien.pasien_pekerjaan.pekerjaan);
              $('#pasien_lama_alergi').html(response.data.pasien.alergi);

              $('#nama').val(response.data.pasien.nama);
              $('#ktp').val(response.data.pasien.ktp);
              $('#ktp_old').val(response.data.pasien.ktp);

              $('.form-pasien-lama').show();
            } else {
              $('#nama').val(peserta.nama);
              $('#ktp').val(peserta.nik);
              $('#ktp_old').val(peserta.nik);
              $('#tanggal_lahir').val(create_tanggal_indo(peserta.tglLahir));
              $('#informasi_umur').html(peserta.umur.umurSekarang);
              $('.form-pasien-baru').show();
            }
            $('#overlay').hide();
          } else {
            clearPasien();
            swal({
              title: response.message,
              icon: 'error'
            });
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
    }).then((Confrim) => {
      if (Confrim) {
        $('#overlay').show();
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
