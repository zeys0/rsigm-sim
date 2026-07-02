@if($riwayatPasien->log_status != 'Done')
<div class="form-group form-inline form-check mb-3 col-12">
  <label class="col-md-4 col-form-label" style="text-align: left;">{{ $label ?? 'ICD9' }}@if($required)<span class="text-danger" style="margin-left: 5px;">*</span>@endif</label>
  <div class="col-md-8">
    <select id="icd9operasiselect" name="icd9operasiselect" class="form-control" style="width: 100%" data-parsley-errors-messages-disabled>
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
    <tbody id="tableicd9operasidata">
      @if(isset($data['icd9operasiid']) && count($data['icd9operasiid']) > 0)
      @for($icd9operasiDataIndex = 0; $icd9operasiDataIndex < count($data['icd9operasiid']); $icd9operasiDataIndex++)
      <tr id="{{ $data['icd9operasikode'][$icd9operasiDataIndex] }}" style="background: @if($icd9operasiDataIndex % 2 == 0) '#F2F2F2' @else '#FFFFF' @endif">
        <td>
          <input type='hidden' name='icd9operasiid[]' value='{{ $data["icd9operasiid"][$icd9operasiDataIndex] }}'>
          <input type='hidden' name='icd9operasikode[]' value='{{ $data["icd9operasikode"][$icd9operasiDataIndex] }}'>
          {{ $data["icd9operasikode"][$icd9operasiDataIndex] }}
        </td>
        <td>
          <input type='hidden' name='icd9operasinama[]' value='{{ $data["icd9operasinama"][$icd9operasiDataIndex] }}'>
          {{ $data["icd9operasinama"][$icd9operasiDataIndex] }}
          @php
          $kode = $data["icd9operasikode"][$icd9operasiDataIndex];
          @endphp
        </td>
        @if($riwayatPasien->log_status != 'Done')
        <td width="20px" style="vertical-align: middle !important;">
          <button class="btn btn-danger btn-xs" type="button" onclick="removeIcd9operasi(this)"><i class="fas fa-trash"></i></button>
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
    checkIfTableIcd9OperasiEmpty();
    $('#icd9operasiselect').select2({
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

  $('#icd9operasiselect').on('change', function () {
    checkIfTableIcd9OperasiEmpty();
    let val = $(this).val().split('|');
    let background = $('#tableicd9operasidata').children().length % 2 == 0 ? '#F2F2F2' : '#fff';
    let element = `<tr id="${val[1]}" style='background: ${background}'>
        <td>
          <input type='hidden' name='icd9operasiid[]' value='${val[0]}'>
          <input type='hidden' name='icd9operasikode[]' value='${val[1]}'>
          ${val[1]}
        </td>
        <td>
          <input type='hidden' name='icd9operasinama[]' value='${val[2]}'>
          ${val[2]}
        </td>
        <td width="20px" style="vertical-align: middle !important"><button class="btn btn-danger btn-xs" onclick="removeIcd9operasi(this)"><i class="fas fa-trash"></i></button></td>
      </tr>`
    $('#tableicd9operasidata').append(element);
    $('#icd9operasiselect').val(null);
  })

  function removeIcd9operasi(r) {
    var i = r.parentNode.parentNode;
    i.remove();
    checkIfTableIcd9OperasiEmpty();
  }

  function checkIfTableIcd9OperasiEmpty() {
    let background = $('#tableicd9operasidata').children().length % 2 == 0 ? '#F2F2F2' : '#fff';
    if ($('#tableicd9operasidata').children().length == 0) {
      let element = `<tr id="icd9nodata" style='background: ${background}'>
        <td colspan='3' class='text-center'>Belum ada data ICD9 yang tersimpan</td>
      </tr>`
      $('#tableicd9operasidata').append(element);
    } else {
      $('#icd9nodata').remove();
    }
  }
</script>
@endpush
