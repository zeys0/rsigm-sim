<style>
  .select2-container .select2-selection--single {
    height: 41px;
    border-radius: 4px;
  }
</style>

<div class="col-md-12">
  <div class="form-group">
    <div class="col-md-12">
      <div class="table-responsive">
        <table id="tabel-data-obat-{{$detail->id}}" class="display table" width="100%">
          <thead>
            <th style="text-align: left; min-width: 300px;">Nama Obat</th>
            <th style="text-align: left;">Dosis</th>
            <th style="text-align: left;">Jumlah</th>
            <th style="text-align: left;">Aturan Pakai</th>
            <th style="text-align: center; width: 40px;">
              <i class="icon-grid"></i>
            </th>
          </thead>
          <tbody>
            @if(isset($data[$name . 'id_obat']) && count($data[$name . 'id_obat'])>0)
              @for($i = 0; $i < count($data[$name . 'id_obat']); $i++)
                <tr>
                  <td style="padding: 2px 12px !important;">
                    <input type="hidden" name="{{ $name }}id_obat[]" value="{{ $data[$name . 'id_obat'][$i] }}">
                    {{ $data[$name . 'nama_obat'][$i] }}
                  </td>
                  <td style="padding: 2px 12px !important;">
                    <input type="hidden" name="{{ $name }}dosis_obat[]" value="{{ $data[$name . 'dosis_obat'][$i] }}">
                    {{ $data[$name . 'dosis_obat'][$i] }}
                  </td>
                  <td style="padding: 2px 12px !important;">
                    <input type="hidden" name="{{ $name }}jumlah_obat[]" value="{{ $data[$name . 'jumlah_obat'][$i] }}">
                    {{ $data[$name . 'jumlah_obat'][$i] }}
                  </td>
                  <td style="padding: 2px 12px !important;">
                    {{ $data[$name . 'keterangan_resep'][$i] }}
                    <input type="hidden" name="{{ $name }}keterangan_resep[]" value="{{ $data[$name . 'keterangan_resep'][$i] }}">
                    <input type="hidden" name="{{ $name }}nama_obat[]" value="{{ $data[$name . 'nama_obat'][$i] }}">
                  </td>
                  <td style="text-align: center;">
                    <button type="button" class="btn btn-danger btn-delete-obat btn-xs btn-round" onclick="hapusResep(this);">
                      <i class="icon-trash"></i>
                    </button>
                  </td>
                </tr>
              @endfor
            @endif
          </tbody>
        </table>
      </div>
      @if ($detail->status == 'Ready')
        <button type="button"  id="btn-tambah{{$detail->id}}" class="btn btn-success btn-border float-center">Tambah Obat</button>
      @endif
    </div>
  </div>
</div>

@prepend('javascript')

<script type="text/javascript">
  $('#btn-tambah{{$detail->id}}').click(function (evt) {
    addIntoTableResep{{ $detail->id }}({{ $detail->id }});
  });

  function addIntoTableResep{{ $detail->id }}(riwayatId) {
    var tambah 	=   '<tr>' +
                      '<td style="padding: 2px 2px !important;">' +
                        '<select class="form-control select-obat select2resep"  name="{{ $name }}id_obat[]" onchange="pilihObat(this)" style="width: 100%;">' +
                        '</select>' +
                      '</td>'+
                      '<td style="padding: 2px 2px !important;">' +
                        '<input type="text" autocomplete="off" style="border-color: #a8a9ad !important; padding: 0.57rem .75rem;"  class="form-control" name="{{ $name }}dosis_obat[]">' +
                      '</td>'+
                      '<td style="padding: 2px 2px !important;">' +
                        '<input type="text" autocomplete="off" style="border-color: #a8a9ad !important; padding: 0.57rem .75rem;"  class=" jumlah-obat form-control text-right" name="{{ $name }}jumlah_obat[]" min="1" onkeyup="hitungRowResep(this)">' +
                      '</td>'+
                      '<td style="padding: 2px 2px !important;">' +
                        '<input type="text" autocomplete="off" style="border-color: #a8a9ad !important; padding: 0.57rem .75rem;"  class="form-control" name="{{ $name }}keterangan_resep[]">' +
                        '<input type="hidden" class="form-control" name="{{ $name }}nama_obat[]">' +
                      '</td>'+
                      '<td style="text-align: center;">'+
                        '<button type="button" class="btn btn-danger btn-delete-obat btn-xs btn-round" onclick="hapusResep(this);">' +
                          '<i class="icon-trash"></i>'+
                        '</button>'+
                      '</td>'+
                    '</tr>';
    $('#tabel-data-obat-' + riwayatId + ' tr:last').after(tambah);

    $('.select2resep').select2({
      ajax: {
        url: '{{ url("/select2/pencarianObat") }}',
        dataType: 'json',
        delay: 1000,
        data: function (params) {
          return {
            q: params.term,
            page: 30
          };
        },
        processResults: function (data) {
          return {
            results: data.items
          };
        },
        cache: true
      },
      placeholder: '-- Pencarian Obat --',
      minimumInputLength: 0,
      templateResult: template,
      escapeMarkup: function(m) {
          return m;
      }
    });

    function template(data) {
      if (data.master_obat_satuan != null) {
        return '<b>' + data.text + '</b><br>' +
          'Satuan : ' + data.master_obat_satuan['nama_satuan'] + '<br>' +
          'Harga : Rp. ' + numeral(data.harga_jual).format();
      }
      return '<b>' + data.text + '</b><br>' +
        'Harga : Rp. ' + numeral(data.harga_jual).format();
    };
  }

  function pilihObat(a) {
    let data = $(a).find(':selected').data();
    let parent = a.parentNode.parentNode;
    let tabel = a.parentNode.parentNode.parentNode.parentNode;
    console.log(data);
    console.log(parent);
    parent.getElementsByTagName("input")[1].value = 1;
    parent.getElementsByTagName("input")[3].value = data.data.text;
  };

  function hapusResep(a) {
    let tabel = a.parentNode.parentNode.parentNode.parentNode;
    let rowTabel = a.parentNode.parentNode.rowIndex;
    tabel.deleteRow(rowTabel);
  };

  $(document).ready(function(e){
    if('{{ $detail->log_status }}' == 'Done') {
      $('.btn-delete-obat').attr('disabled', true);
    }
  });
</script>

@endprepend
