<div class="form-group form-inline form-check">
  <label class="col-md-4 col-form-label" style="text-align: left;">{{ $label ?? 'ICD9' }}@if($required)<span class="text-danger" style="margin-left: 5px;">*</span>@endif</label>
  <div class="col-md-8">
    <select id="icd9select" name="icd9select" class="form-control" style="width: 100%" data-parsley-errors-messages-disabled>
    </select>
  </div>
</div>
<div class="form-group form-inline form-check mb-3">
  <label class="col-md-4 col-form-label" style="text-align: left;"></label>
  <div class="col-md-8">
    <textarea name="planning_freetext" id="planning_freetext" rows="3" class="form-control input-full" placeholder="Planning">{{ (isset($data['planning_freetext']) ? $data['planning_freetext'] : '') }}</textarea>
  </div>
</div>
<div class="form-group form-inline form-check" style="padding-left: 15px; padding-right: 15px">
  <table class="table table-striped table-bordered" style="width: 100%">
    <thead>
      <tr>
        <th>Kode ICD9</th>
        <th>Nama ICD9</th>
        <th class="text-center"><i class="icon-grid"></i></th>
      </tr>
    </thead>
    <tbody id="tableicd9data">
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
        <td width="20px" style="vertical-align: middle !important;">
          <button class="btn btn-danger btn-xs" type="button" onclick="removeIcd9(this)"><i class="fas fa-trash"></i></button>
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
    checkIfTableIcd9Empty();
    $('#icd9select').select2({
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

  $('#icd9select').on('change', function () {
    checkIfTableIcd9Empty();
    let val = $(this).val().split('|');
    let background = $('#tableicd9data').children().length % 2 == 0 ? '#F2F2F2' : '#fff';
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
    $('#tableicd9data').append(element);
    $('#icd9select').val(null);
  })

  function removeIcd9(r) {
    var i = r.parentNode.parentNode;
    i.remove();
    checkIfTableIcd9Empty();
  }

  function checkIfTableIcd9Empty() {
    let background = $('#tableicd9data').children().length % 2 == 0 ? '#F2F2F2' : '#fff';
    if ($('#tableicd9data').children().length == 0) {
      let element = `<tr id="icd9nodata" style='background: ${background}'>
        <td colspan='3' class='text-center'>Belum ada data ICD9 yang tersimpan</td>
      </tr>`
      $('#tableicd9data').append(element);
    } else {
      $('#icd9nodata').remove();
    }
  }
</script>
@endpush
