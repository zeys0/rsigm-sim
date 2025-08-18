<!-- Modal tambah provinsi -->
<div class="modal" id="provinsiModal" >
  <div class="modal-dialog" >
    <div class="modal-content">
      <div id="header-modal" class="modal-header">
        <h5 class="modal-title" id="modal-title">Tambah Data Provinsi</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
      </div>
      <div class="modal-body">
        <form id="form-tambahProvinsi" data-parsley-validate method="POST" action="{{ url('wilayah/addprovinsi') }}">
          {{ csrf_field() }} {{ method_field('POST') }}
          <input id="id" name="id" type="hidden">
            <div class="form-group form-inline">
              <label class="col-md-4" for="provinsi">Provinsi</label>
                <input type="text" id="provinsi" name="provinsi" onkeyup="this.value = this.value.toUpperCase()" class="col-md-8 form-control input-full required"  data-parsley-errors-messages-disabled>
            </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-warning" data-dismiss="modal">Batal</button>
        <button id="btn-simpanProvinsi" type="button" class="btn btn-success">Simpan</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal tambah kota -->
<div class="modal" id="kotaModal" >
  <div class="modal-dialog" >
    <div class="modal-content">
      <div id="header-modal" class="modal-header">
        <h5 class="modal-title" id="modal-title">Tambah Data Kota</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
      </div>
      <div class="modal-body">
        <form id="form-tambahKota" data-parsley-validate method="POST" action="{{ url('wilayah/addkota') }}">
          {{ csrf_field() }} {{ method_field('POST') }}
          <input id="id" name="id" type="hidden">
            <div class="form-group form-inline">
              <label class="col-md-4" for="provinsi">Provinsi</label>
              <input type="hidden" id="provinsiKota" name="provinsiKota" class="col-md-8 form-control input-full"  data-parsley-errors-messages-disabled>
              <input type="text" readonly id="provinsiKotaNama" name="provinsiKotaNama" class="col-md-8 form-control input-full"  data-parsley-errors-messages-disabled>
            </div>
            <div class="form-group form-inline">
              <label class="col-md-4" for="kota">Kota</label>
                <input type="text" id="kota" name="kota" onkeyup="this.value = this.value.toUpperCase()" class="col-md-8 form-control input-full" data-parsley-errors-messages-disabled>
            </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-warning" data-dismiss="modal">Batal</button>
        <button id="btn-simpanKota" type="button" class="btn btn-success">Simpan</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal tambah kecamatan -->
<div class="modal" id="kecamatanModal" >
  <div class="modal-dialog" >
    <div class="modal-content">
      <div id="header-modal" class="modal-header">
        <h5 class="modal-title" id="modal-title">Tambah Data Kecamatan</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
      </div>
      <div class="modal-body">
        <form id="form-tambahKecamatan" data-parsley-validate method="POST" action="{{ url('wilayah/addkecamatan') }}">
          {{ csrf_field() }} {{ method_field('POST') }}
          <input id="id" name="id" type="hidden">
            <div class="form-group form-inline">
              <label class="col-md-4" for="provinsi">Provinsi</label>
                <input type="text" readonly id="provinsiKotaNama2" name="provinsiKotaNama2" class="col-md-8 form-control input-full required" data-parsley-errors-messages-disabled>
            </div>
            <div class="form-group form-inline">
              <label class="col-md-4" for="kota">Kota</label>
                <input type="hidden" readonly id="kotaKecamatan" name="kotaKecamatan" class="col-md-8 form-control input-full required" data-parsley-errors-messages-disabled>
                <input type="text" readonly id="kotaKecamatanNama" name="kotaKecamatanNama" class="col-md-8 form-control input-full required" data-parsley-errors-messages-disabled>
            </div>
            <div class="form-group form-inline">
              <label class="col-md-4" for="kecamatan">Kecamatan</label>
                <input type="text" id="kecamatan" name="kecamatan" onkeyup="this.value = this.value.toUpperCase()" class="col-md-8 form-control input-full required" data-parsley-errors-messages-disabled>
            </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-warning" data-dismiss="modal">Batal</button>
        <button id="btn-simpanKecamatan" type="button" class="btn btn-success">Simpan</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal tambah kelurahan -->
<div class="modal" id="kelurahanModal" >
  <div class="modal-dialog" >
    <div class="modal-content">
      <div id="header-modal" class="modal-header">
        <h5 class="modal-title" id="modal-title">Tambah Data Kelurahan</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
      </div>
      <div class="modal-body">
        <form id="form-tambahKelurahan" data-parsley-validate method="POST" action="{{ url('wilayah/addkelurahan') }}">
          {{ csrf_field() }} {{ method_field('POST') }}
          <input id="id" name="id" type="hidden">
            <div class="form-group form-inline">
              <label class="col-md-4" for="provinsi">Provinsi</label>
                <input type="text" readonly id="provinsiKotaNama3" name="provinsiKotaNama3" class="col-md-8 form-control input-full required" data-parsley-errors-messages-disabled>
            </div>
            <div class="form-group form-inline">
              <label class="col-md-4" for="kota">Kota</label>
                <input type="text" readonly id="kotaKecamatanNama2" name="kotaKecamatanNama2" class="col-md-8 form-control input-full required" data-parsley-errors-messages-disabled>
            </div>
            <div class="form-group form-inline">
              <label class="col-md-4" for="kecamatan">Kecamatan</label>
                <input type="hidden" readonly id="kecamatanKelurahan" name="kecamatanKelurahan" value="1101010" class="col-md-8 form-control input-full required" required data-parsley-errors-messages-disabled>
                <input type="text" readonly id="kecamatanKelurahanNama" name="kecamatanKelurahanNama" value="1101010" class="col-md-8 form-control input-full required" required data-parsley-errors-messages-disabled>
            </div>
            <div class="form-group form-inline">
              <label class="col-md-4" for="kelurahan">Kelurahan</label>
                <input type="text" id="kelurahan" name="kelurahan" onkeyup="this.value = this.value.toUpperCase()" class="col-md-8 form-control input-full required" data-parsley-errors-messages-disabled>
            </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-warning" data-dismiss="modal">Batal</button>
        <button id="btn-simpanKelurahan" type="button" class="btn btn-success">Simpan</button>
      </div>
    </div>
  </div>
</div>
