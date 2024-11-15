<div class="row">
  <div class="col-md-6">
    <div class="form-group form-inline">
      <label class="col-md-6 col-form-label" style="text-align: left;">Jumlah Pasien Masuk</label>
      <div class="col-md-6 p-0">
        <input type="text" id="jumlah_pasien_masuk" name="jumlah_pasien_masuk" class="form-control input-full" placeholder="Jumlah Pasien Masuk" value="{{ $sumPasien }}"/>
      </div>
    </div>
    <div class="form-group form-inline">
      <label class="col-md-6 col-form-label" style="text-align: left;">Jumlah Lama Dirawat</label>
      <div class="col-md-6 p-0">
        <input type="text" id="jumlah_pasien_dirawat" name="jumlah_pasien_dirawat" class="form-control input-full" placeholder="Jumlah Pasien Dirawat" value="{{ $sumHari }}"/>
      </div>
    </div>
  </div>
</div>
<div class="row mt-4 mb-4">
  <div class="col-md-6">
    <div class="form-group form-inline">
      <label class="col-12 col-form-label" style="text-align: left; font-weight: bold; font-size: 16px !important;">Rincian Hari Perawatan per Kelas</label>
    </div>
    @foreach($rawatInap as $ranap)
      <div class="form-group form-inline">
        <label class="col-md-6 col-form-label" style="text-align: left;">{{ $ranap->keterangan }}</label>
        <div class="col-md-6 p-0">
          <input type="text" id="" name="" class="form-control input-full" placeholder="Jumlah Pasien Masuk" value="{{ $ranap->total_hari_perawatan }}"/>
        </div>
      </div>
    @endforeach
  </div>
  <div class="col-md-6">
    <div class="form-group form-inline">
      <label class="col-12 col-form-label" style="text-align: left; font-weight: bold; font-size: 16px !important;">Rincian Pasien per Kelas</label>
    </div>
    @foreach($rawatInap as $ranap)
      <div class="form-group form-inline">
        <label class="col-md-6 col-form-label" style="text-align: left;">{{ $ranap->keterangan }}</label>
        <div class="col-md-6 p-0">
          <input type="text" id="" name="" class="form-control input-full" placeholder="Jumlah Pasien Masuk" value="{{ $ranap->jumlah_pasien }}"/>
        </div>
      </div>
    @endforeach
  </div>
</div>
