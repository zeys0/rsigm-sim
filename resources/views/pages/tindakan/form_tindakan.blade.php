  <div class="col-12">
      <input type="hidden" name="log_id" value="{{$riwayatPasien->log_id}}">
      <div class="form-group form-inline">
          <label class="col-form-label col-md-3 col-12" style="text-align: left;">Layanan / Tindakan</label>
          <div class="col-md-9 col-12">
              <select id="tindakan_id-{{ $RiwayatId }}" name="tindakan_id"
                  class="form-group input-full required select2" style="width: 100%;">
                  @foreach($tindakanList as $tindakanList)
                  <option value="{{ $tindakanList->id }}">{{ $tindakanList->tindakan }}</option>
                  @endforeach
              </select>
          </div>
      </div>
      <div class="form-group form-inline">
          <label class="col-form-label col-md-3 col-12" style="text-align: left;">Tenaga Medis</label>
          <div class="col-md-9 col-12" id="tenaga_medis-{{ $RiwayatId }}">
              <div class="input-group">
                  <div class="input-group-prepend" style="width: 10%;">
                      <button class="btn btn-default btn-border" type="button" style="width: 100%;"
                          onclick="addKaryawanList('tenaga_medis-{{ $RiwayatId }}');">
                          <i class="fas fa-plus"></i>
                      </button>
                  </div>
                  <select id="tenaga_medis_id-{{ $RiwayatId }}[]" name="tenaga_medis_id[]"
                      class="form-group input-full required select2" style="width: 90%;">
                      @foreach($dokterList as $dokterList1)
                      <option value="{{ $dokterList1->id }}">{{ $dokterList1->nama }}</option>
                      @endforeach
                  </select>
              </div>
          </div>
      </div>
      <div class="form-group form-inline">
          <label class="col-form-label col-md-3 col-12" style="text-align: left;">Keterangan</label>
          <div class="col-md-9 col-12">
              <textarea id="keterangan-tindakan-{{ $RiwayatId }}" name="keterangan_tindakan"
                  class="form-group input-full required" placeholder="Keterangan" rows="3"
                  style="width: 100%;"></textarea>
          </div>
      </div>
  </div>
  <div class="col-12">
      <button type="button" class="btn btn-success float-right" onclick="submit_form('form-{{ $RiwayatId }}');"
          style="margin-right: 20px;">Simpan Tindakan</button>
  </div>
  <div class="col-12">
      <div class="dropdown-divider"></div>
  </div>

  <script>
      function addKaryawanList(targetAppend) {
          var action = "addKaryawanList('tenaga_medis-{{ $RiwayatId }}')";
          var karyawanList = '<div id="newKaryawanList" class="input-group" style="margin-top: 5px;">' +
              '<div class="input-group-prepend" style="width: 10%;">' +
              '<button class="btn btn-default btn-border" type="button" style="width: 100%;"' +
              'onclick = "$(this).parent(\'div\').parent(\'div\').remove();"> ' +
              '<i class="fas fa-minus"></i>' +
              '</button>' +
              '</div>' +
              '<select id="tenaga_medis_id-{{ $RiwayatId }}[]" name="tenaga_medis_id[]" class="form-group input-full required select2" style="width: 90%;">' +
              '@foreach($dokterList as $dokterList2)' +
              '<option value="{{ $dokterList2->id }}">{{ $dokterList2->nama }}</option>' +
              '@endforeach' +
              '</select>' +
              '</div>';
          $('#' + targetAppend).append(karyawanList);
          $('.select2').select2();
      }

  </script>
