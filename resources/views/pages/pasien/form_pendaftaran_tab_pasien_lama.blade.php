<div class="row">
  <div class="col-md-12 col-12 row">
    <div class="col-md-6">
      <div class="form-group form-inline">
        <label class="col-md-4 col-form-label" style="text-align: left;">Cari Nama Pasien</label>
        <div class="col-md-8 p-0">
          <select id="pasien_id" name="pasien_id" class="form-group input-full required select2" style="width: 100%;">
          </select>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      @if($id == '5')
      <input type="hidden" id="source-data-pasien" value='{{ url("master/optionPasienLuar") }}'>
      <input type="hidden" id="source-get-data-pasien" value='{{ url("master/getDetailPasienLuar?id=") }}'>
      @else
      <input type="hidden" id="source-data-pasien" value='{{ url("master/optionPasien") }}'>
      <input type="hidden" id="source-get-data-pasien" value='{{ url("master/getDetailPasien?id=") }}'>
      @endif
    </div>
  </div>
  <div class="col-md-12 col-12 row">
    <div class="col-md-6">
      <div class="form-group form-inline">
        <div class="col-md-12">
          <span id="informasi1"></span>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="form-group form-inline">
        <div class="col-md-12">
          <span id="informasi2"></span>
        </div>
      </div>
    </div>
  </div>
</div>
