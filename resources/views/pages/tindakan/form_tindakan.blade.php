  <div class="col-12">
      <input type="hidden" name="log_id" value="{{$riwayatPasien->log_id}}">
      <div class="form-group form-inline">
          <label class="col-form-label col-md-3 col-12" style="text-align: left;">Layanan / Tindakan</label>
          <div class="col-md-9 col-12">
              <select id="tindakan_id-{{ $RiwayatId }}" name="tindakan_id"
                  class="form-group input-full required select2" style="width: 100%;">
                  @foreach($tindakanList as $tindakanList1)
                  <option value="{{ $tindakanList1->id }}">{{ $tindakanList1->tindakan }}</option>
                  @endforeach
              </select>
          </div>
      </div>
      <div class="form-group form-inline">
          <label class="col-form-label col-md-3 col-12" style="text-align: left;">Tenaga Medis</label>
          <div class="col-md-9 col-12" id="tenaga_medis-{{ $RiwayatId }}">
            <div class="input-group" style="display: flex;">
                <div class="input-group-prepend">
                    <button class="btn btn-default btn-border"
                        type="button"
                        onclick="addKaryawanList('tenaga_medis-{{$riwayatPasien->id}}');">
                        <i class="fas fa-plus"></i>
                    </button>
                </div>
                <div style="flex-grow: 2; flex-basis: 5em">
                    <select
                        id="tenaga_medis_id-{{$riwayatPasien->id}}[]"
                        name="tenaga_medis_id[]"
                        class="form-group input-full select2"
                        style="width: 100%;display:block;" required>
                        @foreach($dokterList as $dokter)
                        <option value="{{ $dokter->id }}">
                            {{ $dokter->nama }}</option> 
                        @endforeach
                    </select>
                </div>
                <div style="flex-grow: 2; flex-basis: 5em">
                    <select id="sebagai-{{$riwayatPasien->id}}[]"
                        name="sebagai[]"
                        class="form-group input-full select2"
                        style="width: 100%;display:block;" required>
                        <option value="Dokter Umum">Dokter Umum
                        </option>
                        <option value="Dokter Spesialis">Dokter
                            Spesialis</option>
                        <option value="Perawat">Perawat</option>
                    </select>
                </div>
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
        var action = "addKaryawanList('tenaga_medis-{{$riwayatPasien->id}}')";
        var karyawanList = '<div class="input-group" style=" display:flex;">' +
            '<div class="input-group-prepend">' +
            '<button class="btn btn-default btn-border" type="button" onclick="$(this).parent(\'div\').parent(\'div\').remove();">' +
            '<i class="fas fa-minus"></i>' +
            '</button>' +
            '</div>' +
            '<div style="flex-grow:2;flex-basis: 5em;">' +
            '<select id="tenaga_medis_id-{{$riwayatPasien->id}}[]" name="tenaga_medis_id[]" class="form-group input-full select2" style="width: 100%;" required>' +
            '@foreach($dokterList as $dokter)' +
            '<option value="{{ $dokter->id }}">{{ $dokter->nama }}</option>' +
            '@endforeach' +
            '</select>' +
            '</div>' +
            '<div style="flex-grow:2;flex-basis: 5em;">' +
            '<select id="sebagai-{{$riwayatPasien->id}}[]" name="sebagai[]" class="form-group input-full select2" style="width: 100%;" required>' +
            '<option value="Dokter Umum">Dokter Umum</option>' +
            '<option value="Dokter Spesialis">Dokter Spesialis</option>' +
            '<option value="Perawat">Perawat</option>' +
            '</select>' +
            '</div>' +
            '</div>' +
            '</div>';
        $('#' + targetAppend).append(karyawanList);
        $('.select2').select2({
            placeholder: {
                text: 'Select an option',
                allowClear: true
            }
        });
        $('.select2').trigger('change');
    }

  </script>
