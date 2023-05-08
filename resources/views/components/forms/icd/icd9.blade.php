<div class="form-group form-inline form-check">
  <label class="col-md-4 col-form-label" style="text-align: left;">ICD9</label>
  <div class="col-md-8">
    <select id="icd9select" name="icd9select" class="form-control select2" style="width: 100%" data-parsley-errors-messages-disabled>
      <option value="">Select an options</option>
      @foreach($dataIcd9 as $icd9)
      <option value="{{ $icd9->id }}|{{ $icd9->kode_icd9 }}|{{ $icd9->nama_icd9 }}">{{ $icd9->nama_icd9 }}</option>
      @endforeach
    </select>
  </div>
</div>
<hr>
<div class="form-group form-inline form-check" style="padding-left: 15px; padding-right: 15px">
  <table class="table table-striped" style="width: 100%" id="tableicd9data">
  </table>
</div>
@push('javascript')
<script>
  $('#icd9select').on('change', function () {
    let val = $(this).val().split('|');
    let background = $('#tableicd9data').children().length % 2 == 0 ? '#F2F2F2' : '#fff';
    let element = `<tr id="${val[1]}" style='background: ${background}'>
        <td>
          <input type='hidden' name='icd9id[]' value='${val[0]}'>
          <input type='hidden' name='icd9kode[]' value='${val[1]}'>
          <input type='hidden' name='icd9nama[]' value='${val[2]}'>
           ${val[2]}</td>
        <td width="20px"><button class="btn btn-danger btn-xs" onclick="removeIcd9('${val[1]}')"><i class="fas fa-trash"></i></button></td>
      </tr>`
    $('#tableicd9data').append(element);
  })

  function removeIcd9(code) {
    $('#' + code).remove();
  }
</script>
@endpush
