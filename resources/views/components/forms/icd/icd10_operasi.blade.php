@if($riwayatPasien->log_status != 'Done')
<div class="form-group form-inline form-check mb-3 col-12">
  <label class="col-md-4 col-form-label" style="text-align: left;">{{ $label ?? 'ICD10' }}@if($required)<span class="text-danger" style="margin-left: 5px;">*</span>@endif</label>
  <div class="col-md-8">
    <select id="icd10operasiselect" name="icd10operasiselect" class="form-control" style="width: 100%" data-parsley-errors-messages-disabled>
    </select>
  </div>
</div>
@endif
<div class="form-group form-inline form-check col-12" style="padding-left: 15px; padding-right: 15px">
  <table class="table table-striped table-bordered" style="width: 100%">
    <thead>
      <tr>
        <th>Kode ICD10</th>
        <th>Nama ICD10</th>
        <th>Tipe ICD10</th>
        @if($riwayatPasien->log_status != 'Done')<th class="text-center"><i class="icon-grid"></i></th>@endif
      </tr>
    </thead>
    <tbody id="tableicd10operasidata">
      @if(isset($data['icd10operasiid']) && count($data['icd10operasiid']) > 0)
      @for($icd10operasiDataIndex = 0; $icd10operasiDataIndex < count($data['icd10operasiid']); $icd10operasiDataIndex++)
      <tr id="{{ $data['icd10operasikode'][$icd10operasiDataIndex] }}" style="background: @if($icd10operasiDataIndex % 2 == 0) '#F2F2F2' @else '#FFFFF' @endif">
        <td>
          <input type='hidden' name='icd10operasiid[]' value='{{ $data["icd10operasiid"][$icd10operasiDataIndex] }}'>
          <input type='hidden' name='icd10operasikode[]' value='{{ $data["icd10operasikode"][$icd10operasiDataIndex] }}'>
          {{ $data["icd10operasikode"][$icd10operasiDataIndex] }}
        </td>
        <td>
          <input type='hidden' name='icd10operasinama[]' value='{{ $data["icd10operasinama"][$icd10operasiDataIndex] }}'>
          {{ $data["icd10operasinama"][$icd10operasiDataIndex] }}
          @php
          $kodeicd10operasi = $data["icd10operasikode"][$icd10operasiDataIndex];
          @endphp
        </td>
        <td width="50px">
          <select name="icd10operasitipe[]" class="form-control">
            <option value="primer" @if($data['icd10operasitipe'][$icd10operasiDataIndex] == 'primer') selected="'selected" @endif>Primer</option>
            <option value="sekunder" @if($data['icd10operasitipe'][$icd10operasiDataIndex] == 'sekunder') selected="'selected" @endif>Sekunder</option>
          </select>
        </td>
        @if($riwayatPasien->log_status != 'Done')
        <td width="20px" style="vertical-align: middle !important;">
          <button class="btn btn-danger btn-xs" type="button" onclick="removeIcd10operasi(this)"><i class="fas fa-trash"></i></button>
        </td>
        @endif
      </tr>
      @endfor
      @endif
    </tbody>
  </table>
</div>
<div class="col-md-12">
  <hr>
</div>
@push('javascript')
<script>
  $(document).ready(function() {
    checkIfTableIcd10Empty();
    $('#icd10operasiselect').select2({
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
        processResults: function (data, params) {
          return {
            results: data
          }
        },
        cache: true
      },
      placeholder: "Pilih ICD10",
      minimumInputLength: 2,
      allowClear: true
    });
  })

  $('#icd10operasiselect').on('change', function () {
    checkIfTableIcd10Empty();
    let val = $(this).val().split('|');
    let background = $('#tableicd10operasidata').children().length % 2 == 0 ? '#F2F2F2' : '#fff';
    let element = `<tr id="${val[1]}" style='background: ${background}'>
        <td>
          <input type='hidden' name='icd10operasiid[]' value='${val[0]}'>
          <input type='hidden' name='icd10operasikode[]' value='${val[1]}'>
          ${val[1]}
        </td>
        <td>
          <input type='hidden' name='icd10operasinama[]' value='${val[2]}'>
          ${val[2]}
        </td>
        <td width="50px">
          <select name="icd10operasitipe[]" class="form-control">
            <option value="primer">Primer</option>
            <option value="sekunder">Sekunder</option>
          </select>
        </td>
        <td width="20px" style="vertical-align: middle !important"><button class="btn btn-danger btn-xs" onclick="removeIcd10operasi(this)"><i class="fas fa-trash"></i></button></td>
      </tr>`
    $('#tableicd10operasidata').append(element);
    $('#icd10operasiselect').val(null);
  })

  function removeIcd10operasi(r) {
    var i = r.parentNode.parentNode;
    i.remove();
    checkIfTableIcd10operasiEmpty();
  }

  function checkIfTableIcd10operasiEmpty() {
    console.log($('#tableicd10operasidata').children().length);
    let background = $('#tableicd10operasidata').children().length % 2 == 0 ? '#F2F2F2' : '#fff';
    if ($('#tableicd10operasidata').children().length == 0) {
      let element = `<tr id="icd10nodata" style='background: ${background}'>
        <td colspan='4' class='text-center'>Belum ada data ICD10 yang tersimpan</td>
      </tr>`
      $('#tableicd10operasidata').append(element);
    } else {
      $('#icd10nodata').remove();
    }
  }
</script>
@endpush
