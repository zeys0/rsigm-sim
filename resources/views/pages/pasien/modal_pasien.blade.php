<!-- Modal Detail Pasien -->
<div class="modal" id="modal-detail" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div id="header-modal" class="modal-header">
        <h4 class="modal-title" id="modal-title">Data Pasien Detail</h4>
      </div>
      <div class="modal-body" id="modal-body">
        <div class="row mb-5">
          <div class="col-md-6 col-12">
            <span class="no-rm"></span><br>
            <span class="tanggal-pendaftaran"></span><br>
            <span class="nomor-pendaftaran"></span><br>
            <span class="nama-pasien"></span><br>
          </div>
          <div class="col-md-6 col-12">
            <span class="umur"></span><br>
            <span class="kelamin"></span><br>
            <span class="status-nikah"></span>
            <br>
            <span class="telp"></span><br>
            <span class="alamat"> </span><br>
          </div>
        </div>
      </div>
      <div class="modal-footer text-center">
      </div>
    </div>
  </div>
</div>

<div class="modal" id="modal-faskes-perujuk">
  <div class="modal-dialog">
    <div class="modal-content">
      <div id="header-modal" class="modal-header">
        <h4 class="modal-title" id="modal-title">Tambah Faskes Perujuk</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">×</span>
        </button>
      </div>
      <div class="modal-body">
        <form id="form-detail-faskes-perujuk" data-parsley-validate method="POST"
          action="{{ url('faskesEksternal/store') }}">
          {{ csrf_field() }} {{ method_field('POST') }}
          <div class="row">
            <div class="col-md-12">
              <input id="id" name="id" type="hidden">

              <div class="form-group form-inline">
                <label class="col-md-4 col-form-label" style="text-align: left;">Nama</label>
                <div class="col-md-8 p-0">
                  <input type="text" id="nama" name="nama" class="form-control input-full required" placeholder="Nama"
                    required data-parsley-errors-messages-disabled>
                </div>
              </div>
              <div class="form-group form-inline">
                <label class="col-md-4 col-form-label" style="text-align: left;">Alamat</label>
                <div class="col-md-8 p-0">
                  <textarea rows="3" id="alamat" name="alamat" class="form-control input-full required"
                    placeholder="Alamat" required data-parsley-errors-messages-disabled></textarea>
                </div>
              </div>
              <div class="form-group form-inline">
                <label class="col-md-4 col-form-label" style="text-align: left;">Telepon</label>
                <div class="col-md-8 p-0">
                  <input type="text" id="telepon" name="telepon" class="form-control input-full required"
                    placeholder="Telepon" required data-parsley-errors-messages-disabled>
                </div>
              </div>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Kembali</button>
        <button id="btn-simpan-faskes-perujuk" type="button" class="btn btn-primary">Simpan</button>
      </div>
    </div>
  </div>
</div>

<div class="modal" id="modal-dokter-perujuk">
  <div class="modal-dialog">
    <div class="modal-content">
      <div id="header-modal" class="modal-header">
        <h4 class="modal-title" id="modal-title">Tambah Dokter Perujuk</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">×</span>
        </button>
      </div>
      <div class="modal-body">
        <form id="form-detail-dokter-perujuk" data-parsley-validate method="POST"
          action="{{ url('dokterEksternal/store') }}">
          {{ csrf_field() }} {{ method_field('POST') }}
          <div class="row">
            <div class="col-md-12">
              <input id="id" name="id" type="hidden">

              <div class="form-group form-inline">
                <label class="col-md-4 col-form-label" style="text-align: left;">Nama</label>
                <div class="col-md-8 p-0">
                  <input type="text" id="nama" name="nama" class="form-control input-full required" placeholder="Nama"
                    required data-parsley-errors-messages-disabled>
                </div>
              </div>
              <div class="form-group form-inline">
                <label class="col-md-4 col-form-label" style="text-align: left;">Alamat</label>
                <div class="col-md-8 p-0">
                  <textarea row="2" id="alamat" name="alamat" class="form-control input-full required"
                    placeholder="Alamat" required data-parsley-errors-messages-disabled></textarea>
                </div>
              </div>
              <div class="form-group form-inline">
                <label class="col-md-4 col-form-label" style="text-align: left;">Telepon</label>
                <div class="col-md-8 p-0">
                  <input type="text" id="telepon" name="telepon" class="form-control input-full required"
                    placeholder="Telepon" required data-parsley-errors-messages-disabled>
                </div>
              </div>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Kembali</button>
        <button id="btn-simpan-dokter-perujuk" type="button" class="btn btn-primary">Simpan</button>
      </div>
    </div>
  </div>
</div>
