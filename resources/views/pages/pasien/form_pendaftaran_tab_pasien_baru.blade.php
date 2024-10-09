@if($id == 5)
<div class="row">
  <div class="col-md-6">
    <div class="form-group form-inline">
      <label class="col-md-4 col-form-label" style="text-align: left;">Nama Pasien</label>
      <div class="col-md-8 p-0">
        <input type="text" id="nama" name="nama" class="form-control input-full" value="" placeholder="Nama Pasien">
      </div>
    </div>
    <div class="form-group form-inline">
      <label class="col-md-4 col-form-label" style="text-align: left;">KTP</label>
      <div class="col-md-8 p-0">
        <div class="input-icon" id="identitas-ktp-luar">
          <input type="text" id="ktp_luar" name="ktp" class="form-control input-full" placeholder="33221803********" value="">
          <span id="ktp_luar_icon" class="input-icon-addon"></span>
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
  </div>
  <div class="col-md-6">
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
      <label class="col-md-4 col-form-label" style="text-align: left;">Telepon</label>
      <div class="col-md-8 p-0">
        <input type="text" id="telp" name="telp" class="form-control input-full" placeholder="081234******" value="" required>
      </div>
    </div>
    <div class="form-group form-inline">
      <label class="col-md-4 col-form-label" style="text-align: left;">Alamat</label>
      <div class="col-md-8 p-0">
        <textarea id="alamat" name="alamat" rows="2" class="form-control input-full" placeholder="Jalan Kaligawe Raya No 4"></textarea>
      </div>
    </div>
  </div>
</div>
@else
<div class="row">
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
        <select id="pasien_jenis_id" name="pasien_jenis_id" class="form-group input-full required select2" style="width: 100%;">
          @foreach($dataPasienJenis as $pasienJenis)
            <option value="{{ $pasienJenis->id }}">{{ $pasienJenis->nama_pasien_jenis }}</option>
          @endforeach
        </select>
      </div>
    </div>
    <div class="form-group form-inline">
      <label for="" class="col-md-4 col-form-label" style="text-align: left;">KTP</label>
      <div class="col-md-8 p-0">
        <input type="text" id="ktp" name="ktp" class="form-control input-full" value="" placeholder="33221803********">
        <div class="text-danger">* Ktp wajib diisi</div>
      </div>
    </div>
    <div class="form-group form-inline">
      <div class="col-md-4" style="padding-left: 10px; padding-right: 10px;">
        <select id="identitas" class="input-full" style="height: 42px; color: #495057; font-weight: bold; border: transparent;" onChange="identitasOption();">
          <!-- <option value="KTP" selected>KTP</option> -->
          <option value="SIM">SIM</option>
          <option value="Passport">Passport</option>
        </select>
      </div>
      <div class="col-md-8 p-0">
        <!-- <div class="input-icon" id="identitas-ktp">
          <input type="pokok" id="ktp" name="ktp" class="form-control input-full" placeholder="33221803********" value="">
          <span id="ktp_icon" class="input-icon-addon"></span>
        </div> -->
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
    <div class="form-group form-inline form-pasien-baru">
      <label class="col-md-4 col-form-label pl-0" style="text-align: left;">Agama</label>
      <div class="col-md-8 p-0">
          <select id="agama" name="agama" class="form-group input-full required select2" style="width: 100%;">
              <option value="Islam" selected>Islam</option>
              <option value="Kristen">Kristen</option>
              <option value="Khatolik">Khatolik</option>
              <option value="Hindu">Hindu</option>
              <option value="Budha">Budha</option>
              <option value="Khonghucu">Khonghucu</option>
              <option value="Lainnya">Lainnya</option>
          </select>
      </div>
  </div>
  <div class="form-group form-inline form-pasien-baru" id="custom-religion-group" >
      <label class="col-md-4 col-form-label pl-0" style="text-align: left;">Agama (Custom)</label>
      <div class="col-md-8 p-0">
          <input type="text" id="custom_agama" name="custom_agama" class="form-control input-full" placeholder="Masukkan Agama">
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

@push('javascript')

<script type="text/javascript">
  $('#agama').on('change', function() {
    if ($(this).val() === 'Lainnya') {
        $('#custom-religion-group').show(); // Show custom religion input
    } else {
        $('#custom-religion-group').hide(); // Hide custom religion input
        $('#custom_agama').val(''); // Clear custom religion input
    }
});
</script>
@endpush

@endif
