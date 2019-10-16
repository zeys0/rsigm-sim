<div class="row">
  <div class="col-md-12">
    <div class="card" style="margin-top: 30px;">
      <div class="card-header-custom">
        ORAL SCREENING
        <button type="button" data-riwayat_pasien_id="{{$riwayatId->id}}" data-log_type="{{$riwayatId->log_type}}" class="btn btn-white btn-border btn-round btn-sm float-right" onclick="open_modal(this);">
          <i class="icon-action-redo"> Rujukan</i>
        </button>
      </div>
      <div class="card-body">
        <form id="form_pendaftaran" method="POST" action="{{ url('igd/update') }}">
          {{ csrf_field() }} {{ method_field('POST') }}
          <div class="row">
            <div class="col-md-12 col-12">
              <div class="row">
                <div class="col-md-2 col-12">
                  <ul class="nav flex-column nav-pills nav-secondary" id="pills-tab" role="tablist" aria-orientation="vertical">
                    <li class="nav-item" style="background-color: white;">
                      <a class="nav-link active" id="btn-tab-1-{{$riwayatId->id}}" data-toggle="pill" href="#area-tab-1-{{$riwayatId->id}}" role="tab" style="text-align: left; padding-left: 5px;">
                        1. Ortodogram Awal
                      </a>
                    </li>
                    <li class="nav-item" style="background-color: white;">
                      <a class="nav-link" id="btn-tab-2-{{$riwayatId->id}}" data-toggle="pill" href="#area-tab-2-{{$riwayatId->id}}" role="tab" style="text-align: left; padding-left: 5px;">
                        2. Rujukan
                      </a>
                    </li>
                  </ul>
                </div>
                <div class="col-md-10 col-12">
                  <div class="tab-content mt-2 mb-3" id="pills-tabContent" style="border: 1px solid #ebedf2; margin-top: 0px !important; padding-top: 10px !important; padding-bottom: 10px !important; box-shadow: 0px 5px 10px 0px rgba(69,65,78,0.1)">
                    <div class="tab-pane fade show active" id="area-tab-1-{{$riwayatId->id}}" role="tabpanel" style="min-height: 300px;">
                      <div class="row">
                        <div class="col-12">
                          <div class="table-responsive">
                            <table id="tabel-data" class="display table table-striped" width="100%">
                              <thead>
                                <tr>
                                  <th style="text-align: center; vertical-align: middle;">No</th>
                                  <th style="text-align: center; vertical-align: middle;">No Pendaftaran</th>
                                  <th style="text-align: center; vertical-align: middle;">Tgl. Daftar</th>
                                  <th style="text-align: center; vertical-align: middle;">Nomor RM</th>
                                  <th style="text-align: center; vertical-align: middle;">Nama Pasien</th>
                                  <th style="text-align: center; vertical-align: middle;">Alamat Lengkap</th>
                                  <th style="text-align: center; vertical-align: middle;">Kelamin</th>
                                  <th style="text-align: center; vertical-align: middle;"><i class="icon-grid"></i></th>
                                </tr>
                              </thead>
                            </table>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="tab-pane fade" id="area-tab-2-{{$riwayatId->id}}" role="tabpanel" style="min-height: 300px;">
                      <div class="row">
                        <div class="col-12">
                          <div class="form-group form-inline">
                            <label class="col-md-4 col-form-label" style="text-align: left;">Keluhan Utama</label>
                            <div class="col-md-8">
                              <textarea id="keluhan_utama" name="keluhan_utama" rows="6" class="form-control input-full" placeholder="Keluhan Utama"></textarea>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-12">
                  <div class="form-group form-inline">
                    <div class="btn-group" style="margin-top: 20px;">
                      <button id="btn-batal" type="button" class="btn btn-lg btn-warning">Batal</button>
                      <button id="btn-simpan" type="submit" class="btn btn-lg btn-success">Simpan</button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
