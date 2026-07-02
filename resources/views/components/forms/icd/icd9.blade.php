@php
  $selectName = $name ?? 'icd9select';
  $tableName = 'table-' . $name ?? 'table-icd9select';
@endphp

@if($riwayatPasien->log_status != 'Done')
<div class="form-group form-inline form-check mb-3 col-12">
  <label class="col-md-4 col-form-label" style="text-align: left;">
    {{ $label ?? 'ICD9' }}
    @if($required)<span class="text-danger" style="margin-left: 5px;">*</span>@endif
  </label>
  <div class="col-md-8">
    <select id="{{ $selectName }}" name="{{ $selectName }}" class="form-control" style="width: 100%" data-parsley-errors-messages-disabled>
    </select>
  </div>
</div>
@endif
<div class="form-group form-inline form-check col-12" style="padding-left: 15px; padding-right: 15px">
  <table class="table table-striped table-bordered" style="width: 100%">
    <thead>
      <tr>
        <th>Kode ICD9</th>
        <th>Nama ICD9</th>
        @if($riwayatPasien->log_status != 'Done')<th class="text-center"><i class="icon-grid"></i></th>@endif
      </tr>
    </thead>
    <tbody id="{{ $tableName }}">
      @if(isset($data['icd9id']) && count($data['icd9id']) > 0)
      @for($icd9DataIndex = 0; $icd9DataIndex < count($data['icd9id']); $icd9DataIndex++)
      <tr id="{{ $data['icd9kode'][$icd9DataIndex] }}" style="background: @if($icd9DataIndex % 2 == 0) '#F2F2F2' @else '#FFFFF' @endif">
        <td>
          <input type='hidden' name='icd9id[]' value='{{ $data["icd9id"][$icd9DataIndex] }}'>
          <input type='hidden' name='icd9kode[]' value='{{ $data["icd9kode"][$icd9DataIndex] }}'>
          {{ $data["icd9kode"][$icd9DataIndex] }}
        </td>
        <td>
          <input type='hidden' name='icd9nama[]' value='{{ $data["icd9nama"][$icd9DataIndex] }}'>
          {{ $data["icd9nama"][$icd9DataIndex] }}
          @php
          $kode = $data["icd9kode"][$icd9DataIndex];
          @endphp
        </td>
        @if($riwayatPasien->log_status != 'Done')
        <td width="20px" style="vertical-align: middle !important;">
          <button class="btn btn-danger btn-xs" type="button" onclick="removeIcd9(this)"><i class="fas fa-trash"></i></button>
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
    checkIfTableIcd9Empty();
    $('#{{ $selectName }}').select2({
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
        processResults: function (data, params) {
          return {
            results: data
          }
        },
        cache: true
      },
      placeholder: "Pilih ICD9",
      minimumInputLength: 2,
      allowClear: true
    });
  })

  $('#{{ $selectName }}').on('change', function () {
    checkIfTableIcd9Empty();
    let val = $(this).val().split('|');
    let background = $('#{{ $tableName }}').children().length % 2 == 0 ? '#F2F2F2' : '#fff';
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
        <td width="20px" style="vertical-align: middle !important"><button class="btn btn-danger btn-xs" onclick="removeIcd10(this)"><i class="fas fa-trash"></i></button></td>
      </tr>`
    $('#{{ $tableName }}').append(element);
    $('#{{ $selectName }}').val(null);
  })

  function removeIcd9(r) {
    var i = r.parentNode.parentNode;
    i.remove();
    checkIfTableIcd9Empty();
  }

  function checkIfTableIcd9Empty() {
    let background = $('#{{ $tableName }}').children().length % 2 == 0 ? '#F2F2F2' : '#fff';
    if ($('#{{ $tableName }}').children().length == 0) {
      let element = `<tr id="icd9nodata" style='background: ${background}'>
        <td colspan='3' class='text-center'>Belum ada data ICD9 yang tersimpan</td>
      </tr>`
      $('#{{ $tableName }}').append(element);
    } else {
      $('#icd9nodata').remove();
    }
  }
</script>
@endpush
