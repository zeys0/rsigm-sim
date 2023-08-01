<div class="form-group form-inline form-check mb-3">
  <label class="col-md-4 col-form-label" style="text-align: left;">{{ $label ?? 'ICD10' }}@if($required)<span class="text-danger" style="margin-left: 5px;">*</span>@endif</label>
  <div class="col-md-8">
    <select id="icd10select" name="icd10select" class="form-control" style="width: 100%" data-parsley-errors-messages-disabled>
    </select>
  </div>
</div>
<div class="form-group form-inline form-check" style="padding-left: 15px; padding-right: 15px">
  <table class="table table-striped table-bordered" style="width: 100%">
    <thead>
      <tr>
        <th>Kode ICD10</th>
        <th>Nama ICD10</th>
        <th>Tipe ICD10</th>
        <th class="text-center"><i class="icon-grid"></i></th>
      </tr>
    </thead>
    <tbody id="tableicd10data">
      @if(isset($data['icd10id']) && count($data['icd10id']) > 0)
      @for($icd10DataIndex = 0; $icd10DataIndex < count($data['icd10id']); $icd10DataIndex++)
      <tr id="{{ $data['icd10kode'][$icd10DataIndex] }}" style="background: @if($icd10DataIndex % 2 == 0) '#F2F2F2' @else '#FFFFF' @endif">
        <td>
          <input type='hidden' name='icd10id[]' value='{{ $data["icd10id"][$icd10DataIndex] }}'>
          <input type='hidden' name='icd10kode[]' value='{{ $data["icd10kode"][$icd10DataIndex] }}'>
          {{ $data["icd10kode"][$icd10DataIndex] }}
        </td>
        <td>
          <input type='hidden' name='icd10nama[]' value='{{ $data["icd10nama"][$icd10DataIndex] }}'>
          {{ $data["icd10nama"][$icd10DataIndex] }}
          @php
          $kodeicd10 = $data["icd10kode"][$icd10DataIndex];
          @endphp
        </td>
        <td width="50px">
          <select name="icd10tipe[]" class="form-control">
            <option value="primer" @if($data['icd10tipe'][$icd10DataIndex] == 'primer') selected="'selected" @endif>Primer</option>
            <option value="sekunder" @if($data['icd10tipe'][$icd10DataIndex] == 'sekunder') selected="'selected" @endif>Sekunder</option>
          </select>
        </td>
        <!-- <td width="20px" style="vertical-align: middle !important;">
          <button class="btn btn-danger btn-xs" type="button" onclick="removeIcd10('{{ $kodeicd10 }}')"><i class="fas fa-trash"></i></button>
        </td> -->
        <td width="20px" style="vertical-align: middle !important;">
          <button class="btn btn-danger btn-xs" type="button" onclick="hapus_icd10(this)"><i class="fas fa-trash"></i></button>
        </td>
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
    $('#icd10select').select2({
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

  $('#icd10select').on('change', function () {
    checkIfTableIcd10Empty();
    let val = $(this).val().split('|');
    let background = $('#tableicd10data').children().length % 2 == 0 ? '#F2F2F2' : '#fff';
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
        <td width="50px">
          <select name="icd10tipe[]" class="form-control">
            <option value="primer">Primer</option>
            <option value="sekunder">Sekunder</option>
          </select>
        </td>
        <td width="20px" style="vertical-align: middle !important"><button class="btn btn-danger btn-xs" type="button" onclick="hapus_icd10(this)"><i class="fas fa-trash"></i></button></td>
      </tr>`
    $('#tableicd10data').append(element);
    $('#icd10select').val(null);
  })

  function hapus_icd10(buttonElement){
    // let i = r.parentNode.parentNode.rowIndex;
    // document.getElementById("tableicd10data").deleteRow(i);
    let row = buttonElement.closest('tr');

    // Delete the row from the table
    if (row) {
        row.remove();
    }
  }

  function checkIfTableIcd10Empty() {
    console.log($('#tableicd10data').children().length);
    let background = $('#tableicd10data').children().length % 2 == 0 ? '#F2F2F2' : '#fff';
    if ($('#tableicd10data').children().length == 0) {
      let element = `<tr id="icd10nodata" style='background: ${background}'>
        <td colspan='4' class='text-center'>Belum ada data ICD10 yang tersimpan</td>
      </tr>`
      $('#tableicd10data').append(element);
    } else {
      $('#icd10nodata').remove();
    }
  }
</script>
@endpush
