<form id="form_cppt_dpjp" method="POST" action="/logRekamMedisCppt">
  @csrf
  <div class="col-12">
    <input type="hidden" name="cppt_id" value="">
    <input type="hidden" name="log_rekam_medis_id" value="{{ $detail->id ?? '' }}">
    <input type="hidden" name="log_pendaftaran_id" value="{{ $detail->log_pendaftaran_id ?? '' }}">
    <input type="hidden" name="dokter_id" value="">
    <input type="hidden" name="tipe" value="CPPT DPJP">
    <div class="form-group row">
      <label for="cppt_subjective" class="col-md-4 col-12 col-form-label">Subjective</label>
      <div class="col-md-8">
        <textarea class="form-control" id="cppt_subjective" name="cppt_subjective" rows="3"></textarea>
      </div>
    </div>
    <div class="form-group row">
      <label for="cppt_objective" class="col-md-4 col-12 col-form-label">Objective</label>
      <div class="col-md-8">
        <textarea class="form-control" id="cppt_objective" name="cppt_objective" rows="3"></textarea>
      </div>
    </div>
    <div class="form-group row">
      <label class="col-md-4 col-12 col-form-label">
        Assessment/Diagnosa
      </label>
      <div class="col-md-8">
        <select id="cppt_assessment" name="cppt_assessment" class="form-control" style="width: 100%" data-parsley-errors-messages-disabled>
        </select>
      </div>
    </div>
    <div class="form-group">
      <table class="table table-striped table-bordered" style="width: 100%">
        <thead>
          <tr>
            <th style="width: 100px; background-color: #495057; color: white;">Kode ICD10</th>
            <th style="background-color: #495057; color: white;">Nama ICD10</th>
            <th class="text-center" style="width: 50px; background-color: #495057; color: white;">
              <i class="icon-grid"></i>
            </th>
          </tr>
        </thead>
        <tbody id="cppt_table_assessment">
        </tbody>
      </table>
    </div>
    <div class="form-group row">
      <label for="cppt_diagnosa_primer" class="col-md-4 col-12 col-form-label">Diagnosa Primer</label>
      <div class="col-md-8">
        <input type="text" class="form-control" id="cppt_diagnosa_primer" name="cppt_diagnosa_primer">
      </div>
    </div>
    <div class="form-group row">
      <label for="cppt_diagnosa_sekunder" class="col-md-4 col-12 col-form-label">Diagnosa Sekunder</label>
      <div class="col-md-8">
        <input type="text" class="form-control" id="cppt_diagnosa_sekunder" name="cppt_diagnosa_sekunder">
      </div>
    </div>
    <div class="form-group row">
      <label class="col-md-4 col-form-label">
        Planning
      </label>
      <div class="col-md-8">
        <select id="cppt_planning" name="cppt_planning" class="form-control" style="width: 100%" data-parsley-errors-messages-disabled>
        </select>
      </div>
    </div>
    <div class="form-group">
      <table class="table table-striped table-bordered" style="width: 100%">
        <thead>
          <tr>
            <th style="width: 100px; background-color: #495057; color: white;">Kode ICD9</th>
            <th style="background-color: #495057; color: white;">Nama ICD9</th>
            <th class="text-center" style="width: 50px; background-color: #495057; color: white;">
              <i class="icon-grid"></i>
            </th>
          </tr>
        </thead>
        <tbody id="cppt_table_planning">
        </tbody>
      </table>
    </div>
    <div class="form-group row">
      <label for="cppt_anjuran" class="col-md-4 col-12 col-form-label">Anjuran</label>
      <div class="col-md-8">
        <textarea class="form-control" id="cppt_anjuran" name="cppt_anjuran" rows="3"></textarea>
      </div>
    </div>
    <hr>
    <div class="form-group row">
      <label for="cppt_intruksi_ppa" class="col-md-4 col-12 col-form-label">Intruksi PPA Termasuk Pasca Tindakan</label>
      <div class="col-md-8">
        <textarea class="form-control" id="cppt_intruksi_ppa" name="cppt_intruksi_ppa" rows="3"></textarea>
      </div>
    </div>
  </div>
</form>

@push('javascript')
<script>
  $('#cpptModal').on('shown.bs.modal', function () {
    if (!$('#cppt_planning').hasClass("select2-hidden-accessible")) {
      $('#cppt_planning').select2({
        ajax: {
          url: '{{ url("dataIcd/getIcd9") }}',
          dataType: 'json',
          type: 'GET',
          delay: 500,
          data: function (params) {
            return {
              q: params.term,
              page: params.page || 30
            };
          },
          processResults: function (data) {
            return {
              results: data // pastikan data format [{id, text}]
            };
          },
          cache: true
        },
        placeholder: "Pilih ICD9",
        minimumInputLength: 2,
        allowClear: true,
        width: '100%',
        dropdownParent: $('#cpptModal') // penting biar muncul di atas modal
      });
    };

    if (!$('#cppt_assessment').hasClass("select2-hidden-accessible")) {
      $('#cppt_assessment').select2({
        ajax: {
          url: '{{ url("dataIcd/getIcd10") }}',
          dataType: 'json',
          type: 'GET',
          delay: 500,
          data: function (params) {
            return {
              q: params.term,
              page: params.page || 30
            };
          },
          processResults: function (data) {
            return {
              results: data // pastikan data format [{id, text}]
            };
          },
          cache: true
        },
        placeholder: "Pilih ICD10",
        minimumInputLength: 2,
        allowClear: true,
        width: '100%',
        dropdownParent: $('#cpptModal') // penting biar muncul di atas modal
      });
    };
  });

  $('#cppt_assessment').on('change', function () {
    let val = $(this).val().split('|');
    let background = $('#cppt_table_assessment').children().length % 2 == 0 ? '#F2F2F2' : '#fff';
    let element = `<tr id="${val[1]}" style='background: ${background}'>
        <td>
          <input type='hidden' name='icd10id[]' value='${val[0]}'>
          <input type='hidden' name='icd10kode[]' value='${val[1]}'>
          ${val[1]}
        </td>
        <td>
          <input type='hidden' name='icd10nama[]' value='${val[2]}'>
          ${val[2]}
        </td>
        <td width="20px" style="vertical-align: middle !important">
          <button class="btn btn-danger btn-xs" onclick="removeIcd10(this)">
            <i class="fas fa-trash"></i>
          </button>
        </td>
      </tr>`
    $('#cppt_table_assessment').append(element);
    $('#cppt_assessment').val(null);
  });

  function removeIcd10(r) {
    var i = r.parentNode.parentNode;
    i.remove();
    checkIfTableIcd10Empty();
  };

  function checkIfTableIcd10Empty() {
    let background = $('#cppt_table_assessment').children().length % 2 == 0 ? '#F2F2F2' : '#fff';
    if ($('#cppt_table_assessment').children().length == 0) {
      let element = `<tr id="icd10nodata" style='background: ${background}'>
        <td colspan='4' class='text-center'>Belum ada data ICD10 yang tersimpan</td>
      </tr>`
      $('#cppt_table_assessment').append(element);
    } else {
      $('#icd10nodata').remove();
    }
  };

  $('#cppt_planning').on('change', function () {
    let val = $(this).val().split('|');
    let background = $('#cppt_table_planning').children().length % 2 == 0 ? '#F2F2F2' : '#fff';
    let element = `<tr id="${val[1]}" style='background: ${background}'>
        <td>
          <input type='hidden' name='icd9id[]' value='${val[0]}'>
          <input type='hidden' name='icd9kode[]' value='${val[1]}'>
          ${val[1]}
        </td>
        <td>
          <input type='hidden' name='icd9nama[]' value='${val[2]}'>
          ${val[2]}
        </td>
        <td width="20px" style="vertical-align: middle !important; text-align: center;">
          <button class="btn btn-danger btn-xs" onclick="removeIcd10(this)">
            <i class="fas fa-trash"></i>
          </button>
        </td>
      </tr>`
    $('#cppt_table_planning').append(element);
    $('#cppt_planning').val(null);
  });

  function removeIcd9(r) {
    var i = r.parentNode.parentNode;
    i.remove();
  };
</script>
@endpush
