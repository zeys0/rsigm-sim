<div class="col-md-12">
  <div class="form-group">
    <div class="col-md-12">
      <div class="table-responsive">
        <table id="tabel-data-obat-{{$riwayatPasien->id}}" class="display table table-striped" width="100%">
          <thead>
            <th style="text-align: left; width: 200px;">Nama Obat</th>
            <th style="text-align: left;">Dosis</th>
            <th style="text-align: left;">Jumlah</th>
            <th style="text-align: left;">Cara Pemberian</th>
            <th style="text-align: left;">Waktu Pemberian</th>
            <th style="text-align: left;">Harga</th>
            <th style="text-align: center; width: 70px;">Action</th>
          </thead>
          <tbody>
            @foreach($dataResep as $dataResep1)
              <tr>
                <td style="text-align: left;">
                  <input type="hidden" name="nama_obat[]" value="{{ $dataResep1->nama_obat }}">
                  <input type="hidden" name="id_obat[]" value="{{ $dataResep1->obat_id }}">
                  {{ $dataResep1->nama_obat }}
                  <br>
                  {{ $dataResep1->harga_jual }}
                </td>
                <td>
                    <input type="hidden" name="dosis_obat[]" value="{{ $dataResep1->dosis }}">
                    {{ $dataResep1->dosis }}</td>
                </td>
                <td>
                    <input type="hidden" name="jumlah_obat[]" value="{{ $dataResep1->jumlah }}">
                    {{ $dataResep1->jumlah }}</td>
                </td>
                <td>
                    <input type="hidden" name="cara_pemberian_obat[]" value="{{ $dataResep1->cara_pemberian }}">
                    {{ $dataResep1->cara_pemberian }}</td>
                </td>
                <td>
                    <input type="hidden" name="waktu_pemberian_obat[]" value="{{ $dataResep1->waktu_pemberian }}">
                    {{ $dataResep1->waktu_pemberian }}</td>
                </td>
                <td>
                    <input type="hidden" name="harga_obat[]" value="{{ $dataResep1->harga_jual }}">
                    {{ $dataResep1->harga_jual }}</td>
                <td style="text-align: center;">
                  <button type="button" class="btn btn-danger btn-xs btn-round" onclick="hapus_row_obat(this, 'tabel-data-obat{{$riwayatPasien->id}}');">
                    <i class="icon-trash"></i>
                  </button>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <button type="button"  id="btn-tambah" class="btn btn-success btn-border btn-round btn-md float-center">Tambah Obat</button>
    </div>
  </div>
</div>

<?php 
  $selectObat   = '<select class="form-control select-obat" name="id_obat[]" onchange="add_harga(this)">';
    $selectObat .= '<option value="" selected>-- Pilih Obat --</option>';
    foreach ($obatList as $obatList1) {
      $selectObat .= '<option value="' . $obatList1->id . '" data-harga="' . $obatList1->harga_jual . '">' . $obatList1->nama_obat . '</option>';
    } 
  $selectObat   .= '</select>';
?>

<script type="text/javascript">
  $('#btn-tambah').click(function (evt) {
    addIntoTableResep( {{ $riwayatPasien->id }});
  });

  function addIntoTableResep(riwayatId) {
    var rows        = document.getElementById("tabel-data-obat-{{$riwayatPasien->id}}").rows.length;
    var action  =   "hapus_row_obat(this, 'tabel-data-obat-" + riwayatId + "')";
    var tambah 	=   '<tr>' +
                      '<td>{!! $selectObat !!}</td>'+
                      '<td>' +
                      '<input type="text" autocomplete="off" class="form-control" name="dosis_obat[]">' +
                      '</td>'+
                      '<td>' +
                      '<input type="text" autocomplete="off" class="form-control text-right" name="jumlah_obat[]">' +
                      '</td>'+
                      '<td>' +
                      '<input type="text" autocomplete="off" class="form-control" name="cara_pemberian_obat[]">' +
                      '</td>'+
                      '<td>' +
                      '<input type="text" autocomplete="off" class="form-control" name="waktu_pemberian_obat[]">' +
                      '</td>'+
                      '<td>' +
                      '<input type="text" class="form-control harga text-right" name="harga" disabled>' +
                      '<input type="text" class="form-control harga-asli text-right" name="harga_obat[]" hidden>' +
                      '<input type="hidden" name="nama_obat[]" class="nama-obat">' +
                      '</td>'+
                      '<td style="text-align: center;">'+
                        '<button type="button" class="btn btn-danger btn-xs btn-round" onclick="' + action +';">' +
                          '<i class="icon-trash"></i>'+		
                        '</button>'+
                      '</td>'+
                    '</tr>';
    $('#tabel-data-obat-' + riwayatId).append(tambah);
  }

  function hapus_row_obat(r, tableNameId) {
    var i           = r.parentNode.parentNode.rowIndex;
    document.getElementById(tableNameId).deleteRow(i);
  };

  function add_harga(select){
    // console.log($(select));
    var hargaAsli =  $(select).find(':selected').data('harga');
    var namaObat =  $(select).find(':selected').html();
    var harga = numeral(hargaAsli).format('0,0');
    $(select).closest("tr").find("input.harga").val(harga);
    $(select).closest("tr").find("input.harga-asli").val(hargaAsli);
    $(select).closest("tr").find("input.nama-obat").val(namaObat);
  };

</script>