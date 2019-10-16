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
        <form id="form-oral-secreening-{{$riwayatId->id}}" method="POST" action="{{ url('oralScreening/update') }}">
          {{ csrf_field() }} {{ method_field('POST') }}
          <input type="hidden" name="log_id" value="{{$riwayatId->log_id}}">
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
                    <div class="tab-pane fade show active" id="area-tab-1-{{$riwayatId->id}}" role="tabpanel" style="min-height: 300px; padding: 0px 15px;">
                      <div class="row"> 
                        <div class="col-12">
                          <div class="row">
                            <div class="col-md-6 col-12">
                              <div class="form-group form-inline">
                                <label class="col-form-label" style="text-align: left;">Element Gigi</label>
                                <select id="element_gigi-{{$riwayatId->id}}" name="element_gigi" class="form-group input-full required select2" style="width: 100%;">
                                  <option value="Element1">Element 1</option>
                                  <option value="Element2">Element 2</option>
                                  <option value="Element3">Element 3</option>
                                  <option value="Element4">Element 4</option>
                                  <option value="Element5">Element 5</option>
                                </select>
                              </div>
                            </div>
                            <div class="col-md-6 col-12">
                              <div class="form-group form-inline">
                                <label class="col-form-label" style="text-align: left;">Sisi Gigi</label>
                                <select id="sisi_gigi-{{$riwayatId->id}}" name="sisi_gigi" class="form-group input-full required select2" style="width: 100%;">
                                  <option value="Sisi1">Sisi 1</option>
                                  <option value="Sisi2">Sisi 2</option>
                                  <option value="Sisi3">Sisi 3</option>
                                  <option value="Sisi4">Sisi 4</option>
                                  <option value="Sisi5">Sisi 5</option>
                                </select>
                              </div>
                            </div>
                            <div class="col-md-6 col-12">
                              <div class="form-group form-inline">
                                <label class="col-form-label" style="text-align: left;">Diagnosa</label>
                                <select id="diagnosa_gigi-{{$riwayatId->id}}" name="diagnosa_gigi" class="form-group input-full required select2" style="width: 100%;">
                                  <option value="Diagnosa1">Diagnosa 1</option>
                                  <option value="Diagnosa2">Diagnosa 2</option>
                                  <option value="Diagnosa3">Diagnosa 3</option>
                                  <option value="Diagnosa4">Diagnosa 4</option>
                                  <option value="Diagnosa5">Diagnosa 5</option>
                                </select>
                              </div>
                            </div>
                            <div class="col-md-6 col-12">
                              <div class="form-group form-inline">
                                <label class="col-form-label" style="text-align: left;">Tindakan</label>
                                <select id="tindakan-{{$riwayatId->id}}" name="tindakan" class="form-group input-full required select2" style="width: 100%;">
                                  <option value="Tindakan1">Tindakan 1</option>
                                  <option value="Tindakan2">Tindakan 2</option>
                                  <option value="Tindakan3">Tindakan 3</option>
                                  <option value="Tindakan4">Tindakan 4</option>
                                  <option value="Tindakan5">Tindakan 5</option>
                                </select>
                              </div>
                            </div>
                          </div>
                          <button type="button" class="btn btn-info float-right" onclick="addItemIntoTable({{$riwayatId->id}});">Tambah</button>
                          <div class="table-responsive">
                            <table id="tabel-data-{{$riwayatId->id}}" class="display table table-striped" width="100%">
                              <thead>
                                <tr>
                                  <th style="vertical-align: middle;">Element Gigi</th>
                                  <th style="vertical-align: middle;">Sisi Gigi</th>
                                  <th style="vertical-align: middle;">Diagnosa Gigi</th>
                                  <th style="vertical-align: middle;">Tindakan</th>
                                  <th style="text-align: center; vertical-align: middle; width: 50px;"><i class="icon-grid"></i></th>
                                </tr>
                              </thead>
                              <tbody>
                                @foreach ($information as $information)
                                  <tr>
                                    <td>
                                      <input type="hidden" name="element[]" class="form-control input-sm" value="{{ $information->element }}">
                                      <input type="hidden" name="sisi[]" class="form-control input-sm" value="{{ $information->sisi }}">
                                      <input type="hidden" name="diagnosa[]" class="form-control input-sm" value="{{ $information->diagnosa }}">
                                      <input type="hidden" name="tindakan[]" class="form-control input-sm" value="{{ $information->tindakan }}">
                                      {{ $information->element }}
                                    </td>
                                    <td>{{ $information->sisi }}</td>
                                    <td>{{ $information->diagnosa }}</td>
                                    <td>{{ $information->tindakan }}</td>
                                    <td style="text-align: center;">
                                      <button id="btn-hapus" type="button" class="btn btn-danger btn-sm" onClick="hapus_row_oral_screening(this, 'tabel-data-{{$riwayatId->id}}');">
                                        <i class="icon-trash"></i>
                                      </button>
                                    </td>
                                  </tr>
                                @endforeach
                              </tbody>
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
                      <button type="button" class="btn btn-lg btn-warning">Batal</button>
                      <button type="button" class="btn btn-lg btn-success" onclick="submit_form('form-oral-secreening-{{$riwayatId->id}}');">Simpan</button>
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

<script>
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
                        '<button id="btn-hapus" type="button" class="btn btn-danger btn-sm" onclick="' + action +';">' +
                          '<i class="icon-trash"></i>'+		
                        '</button>'+ 
                      '</td>'+
                    '</tr>';
    $('#tabel-data-' + riwayatId).append(tambah);
  }
</script>