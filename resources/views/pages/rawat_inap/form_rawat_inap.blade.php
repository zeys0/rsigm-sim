<div class="row">
  <div class="col-md-12">
    <div class="card" style="margin-top: 30px;">
      <div class="card-header-custom">
        RAWAT INAP
        <button type="button" data-riwayat_pasien_id="{{$riwayatPasien->id}}" data-log_type="{{$riwayatPasien->log_type}}" class="btn btn-white btn-border btn-round btn-sm float-right" onclick="open_modal(this);">
          <i class="icon-action-redo"> Rujukan</i>
        </button>
      </div>
      <div class="card-body">
        <form id="form-oral-screening-{{$riwayatPasien->id}}" method="POST" action="{{ url('oralScreening/update') }}">
          {{ csrf_field() }} {{ method_field('POST') }}
          <input type="hidden" name="log_id" value="{{$riwayatPasien->log_id}}">
          <div class="row">
            <div class="col-md-2 col-12">
              <ul class="nav flex-column nav-pills nav-secondary" id="pills-tab" role="tablist" aria-orientation="vertical">
                <li class="nav-item" style="background-color: white;">
                  <a class="nav-link active" id="btn-tab-1-xx1" data-toggle="pill" href="#area-tab-1-xx1" role="tab" style="text-align: left; padding-left: 5px;">
                    1. Informasi
                  </a>
                </li>
                <li class="nav-item" style="background-color: white;">
                  <a class="nav-link" id="btn-tab-2-xx2" data-toggle="pill" href="#area-tab-1-xx2" role="tab" style="text-align: left; padding-left: 5px;">
                    2. Tindakan
                  </a>
                </li>
              </ul>
            </div>

            <div class="col-md-10 col-12">
              <div class="tab-content" id="pills-tabContent" style="border: 1px solid #ebedf2; margin-top: 0px !important; padding-top: 10px !important; padding-bottom: 10px !important; box-shadow: 0px 5px 10px 0px rgba(69,65,78,0.1)">
                <div class="tab-pane fade show active" id="area-tab-1-xx1" role="tabpanel" style="min-height: 300px;">
                  <div class="card-body">
                    <div class="row">
                      <div class="col-12">
                        <div class="form-group form-inline row">
                          <label class="col-form-label col-md-2 col-12" style="text-align: left;">Nomor Ruangan</label>
                          <div class="col-md-10 col-12">
                            <select id="kamar_id-{{$riwayatPasien->id}}" name="kamar_id" class="form-group input-full required select2" style="width: 100%;">
                              @foreach($kamarList as $kamar)
                              <option value="{{ $kamar->id }}">{{ $kamar->kamar_type->type}} - {{ $kamar->nomor }}</option>
                              @endforeach
                            </select>
                          </div>
                        </div>
                        <div class="form-group form-inline row">
                          <label class="col-form-label col-md-2 col-12" style="text-align: left;">Dokter (DPJP)</label>
                          <div class="col-md-10 col-12">
                            <select id="dokter_id-{{$riwayatPasien->id}}" name="dokter_id" class="form-group input-full required select2" style="width: 100%;">
                              @foreach($dokterList as $dokter)
                              <option value="{{ $dokter->id }}">{{ $dokter->nama }}</option>
                              @endforeach
                            </select>
                          </div>
                        </div>
                        <div class="form-group form-inline row">
                          <label class="col-form-label col-md-2 col-12" style="text-align: left;">Keterangan</label>
                          <div class="col-md-10 col-12">
                            <textarea id="keterangan-{{$riwayatPasien->id}}" name="keterangan" class="form-group input-full required" rows="6" style="width: 100%; height: 145px;"></textarea>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="tab-pane fade" id="area-tab-1-xx2" role="tabpanel" style="min-height: 300px;">
                  <div class="card-body">
                    <div class="row">
                      <div class="col-12">
                        <div class="row">
                          <div class="col-12">
                            <div class="form-group form-inline row">
                              <label class="col-form-label col-md-2 col-12" style="text-align: left;">Layanan / Tindakan</label>
                              <div class="col-md-10 col-12">
                                <select id="tindakan_id-{{$riwayatPasien->id}}" name="tindakan_id" class="form-group input-full required select2" style="width: 100%;">
                                  @foreach($tindakanList as $tindakan)
                                  <option value="{{ $tindakan->idterapi_gigi }}">{{ $tindakan->nama_terapi }}</option>
                                  @endforeach
                                </select>
                              </div>
                            </div>
                            <div class="form-group form-inline row">
                              <label class="col-form-label col-md-2 col-12" style="text-align: left;">Tenaga Medis</label>
                              <div class="col-md-10 col-12" id="tenaga_medis-{{$riwayatPasien->id}}">
                                <div class="input-group">
                                  <div class="input-group-prepend" style="width: 10%;">
                                    <button class="btn btn-default btn-border" type="button" style="width: 100%;" onclick="addKaryawanList('tenaga_medis-{{$riwayatPasien->id}}');">
                                      <i class="fas fa-plus"></i>
                                    </button>
                                  </div>
                                  <select id="dokter_id-{{$riwayatPasien->id}}" name="dokter_id" class="form-group input-full required select2" style="width: 90%;">
                                    @foreach($dokterList as $dokter)
                                    <option value="{{ $dokter->id }}">{{ $dokter->nama }}</option>
                                    @endforeach
                                  </select>
                                </div>
                              </div>
                            </div>
                            <div class="form-group form-inline row">
                              <label class="col-form-label col-md-2 col-12" style="text-align: left;">Keterangan</label>
                              <div class="col-md-10 col-12">
                                <textarea id="element_gigi-{{$riwayatPasien->id}}" name="element_gigi" class="form-group input-full required" rows="6" style="width: 100%; height: 145px;"></textarea>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="dropdown-divider"></div>
                        <div class="table-responsive">
                          <table id="tabel-data-{{$riwayatPasien->id}}" class="display table table-striped" width="100%">
                            <thead>
                              <tr>
                                <th style="vertical-align: middle;">No.</th>
                                <th style="vertical-align: middle;">Tanggal</th>
                                <th style="vertical-align: middle;">Layanan / Tindakan</th>
                                <th style="vertical-align: middle;">Tenaga Medis</th>
                                <th style="vertical-align: middle;">Keterangan</th>
                                <th style="text-align: center; vertical-align: middle; width: 50px;"><i class="icon-grid"></i></th>
                              </tr>
                            </thead>
                            <tbody>
          
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-12">
              <div class="form-group form-inline">
                <div class="btn-group" style="margin-top: 20px;">
                  <button type="button" class="btn btn-lg btn-warning">Batal</button>
                  <button type="button" class="btn btn-lg btn-success" onclick="submit_form('form-oral-screening-{{$riwayatPasien->id}}');">Simpan</button>
                </div>
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
  function addKaryawanList(targetAppend){
    var action        = "addKaryawanList('tenaga_medis-{{$riwayatPasien->id}}')";
    var karyawanList  = '<div class="input-group" style="margin-top: 5px;">' +
                          '<div class="input-group-prepend" style="width: 10%;">' +
                            '<button class="btn btn-default btn-border" type="button" style="width: 100%;" onclick="' + action + '">' +
                              '<i class="fas fa-plus"></i>' +
                            '</button>' +
                          '</div>' +
                          '<select id="dokter_id-{{$riwayatPasien->id}}" name="dokter_id" class="form-group input-full required select2" style="width: 90%;">' +
                            '@foreach($dokterList as $dokter)' +
                            '<option value="{{ $dokter->id }}">{{ $dokter->nama }}</option>' +
                            '@endforeach' +
                          '</select>' +
                        '</div>';
    $('#' + targetAppend).append(karyawanList);
  }
  
  function addItemIntoTable(riwayatId) {
    var action  =   "hapus_row_oral_screening(this, 'tabel-data-" + riwayatId + "')";
    var tambah 	=   '<tr>' + 
                      '<td>' + 
                        '<input type="hidden" name="element[]" class="form-control input-sm" value="'   + $('#element_gigi-' + riwayatId).val()  + '">' + 
                        '<input type="hidden" name="sisi[]" class="form-control input-sm" value="'      + $('#sisi_gigi-' + riwayatId).val()     + '">' +
                        '<input type="hidden" name="diagnosa[]" class="form-control input-sm" value="'  + $('#diagnosa_gigi-' + riwayatId).val() + '">' +
                        '<input type="hidden" name="tindakan[]" class="form-control input-sm" value="'  + $('#tindakan-' + riwayatId).val() + '">' +
                        $('#element_gigi-' + riwayatId).val() +
                      '</td>'+
                      '<td>' + 
                        $('#sisi_gigi-' + riwayatId).val() + 
                      '</td>'+
                      '<td>' + 
                        $('#diagnosa_gigi-' + riwayatId).val() + 
                      '</td>'+
                      '<td>' + 
                        $('#tindakan-' + riwayatId).val() + 
                      '</td>'+
                      '<td style="text-align: center;">'+
                        '<button id="btn-hapus" type="button" class="btn btn-danger btn-xs btn-round" onclick="' + action +';">' +
                          '<i class="icon-trash"></i>'+		
                        '</button>'+ 
                      '</td>'+
                    '</tr>';
    $('#tabel-data-' + riwayatId).append(tambah);
  }
</script>