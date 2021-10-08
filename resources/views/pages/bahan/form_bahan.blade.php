<div class="col-md-12">
  <div class="form-group">
    <div class="col-md-12">
      <div class="table-responsive">
        <table id="tabel-data-bahan-{{$riwayatPasien->id}}" class="display table" width="100%">
          <thead>
            <th style="text-align: left; width: 200px;">Nama Bahan</th>
            <th style="text-align: left; width: 200px;">Jumlah</th>
            <th style="text-align: left;">Harga</th>
            <th style="text-align: center; width: 40px;">
              <i class="icon-grid"></i>
            </th>
          </thead>
          <tbody>
            @foreach($dataBahan as $dataBahans)
              <tr>
                <td style="text-align: left;">
                  <input type="hidden" name="nama_bahan[]" value="{{ $dataBahans->nama_bahan }}">
                  <input type="hidden" name="kode_bahan[]" value="{{ $dataBahans->kode_bahan }}">
                  <input type="hidden" name="id_bahan[]" value="{{ $dataBahans->id }}">
                  {{ $dataBahans->nama_bahan }}
                </td>
                <td style="text-align: right;">
                    <input type="hidden" name="jumlah_bahan[]" value="{{ $dataBahans->jumlah_bahan }}">
                    {{ $dataBahans->jumlah_bahan }}</td>
                </td>
                <td style="text-align: right;">
                    <input type="hidden" class="harga-asli-bahan{{ $riwayatPasien->id }}" name="harga_jual_bahan[]" value="{{ $dataBahans->harga_jual ?? 'Data belum tersedia'}}">
                    
                    <input type="hidden" name="harga_beli_bahan[]" value="{{ $dataBahans->harga_beli }}">
                    <input type="hidden" name="harga_pokok_bahan[]" value="{{ $dataBahans->harga_pokok }}">

                    {{ number_format($dataBahans->harga_jual) ?? 'Data belum tersedia' }}</td style="text-align: right;">
                <td style="text-align: center;">
                  <button type="button" class="btn btn-danger btn-xs btn-round" onclick="hapus_row_bahan{{ $riwayatPasien->id }}(this, 'tabel-data-bahan-{{$riwayatPasien->id}}');">
                    <i class="icon-trash"></i>
                  </button>
                </td>
              </tr>
            @endforeach
              <tr>
                <th colspan="2" style="text-align: right; padding-right: 23px !important; font-size: 18px;">
                  Total : 
                </th>
                <th id="subtotalbahan{{$riwayatPasien->id}}" style="text-align: right; padding-right: 10px !important; font-size: 18px;"></th>
                <th></th>
              </tr>
          </tbody>
        </table>
      </div>
      <button type="button"  id="btn-tambah-bahan{{$riwayatPasien->id}}" class="btn btn-success btn-border btn-round btn-md float-center">Tambah Bahan</button>
    </div>
  </div>
</div>


<script type="text/javascript">
  $('#btn-tambah-bahan{{$riwayatPasien->id}}').click(function (evt) {
    addIntoTableBahan{{ $riwayatPasien->id }}({{ $riwayatPasien->id }});
  });

  var listBahan{{$riwayatPasien->id}} = '';

  @foreach($bahanList as $bahanLists)
    listBahan{{$riwayatPasien->id}} += "<option value='{{ $bahanLists->id }}' data-harga-jual-bahan='{{ $bahanLists->harga_jual ?? 'Data belum tersedia' }}' data-kode-bahan='{{ $bahanLists->kode_bahan }}' data-harga-beli-bahan='{{ $bahanLists->harga_beli }}' data-harga-pokok-bahan='{{ $bahanLists->harga_pokok }}'>{{ $bahanLists->nama_bahan }}</option>";
  @endforeach ;

  var selectBahan{{$riwayatPasien->id}} = '<select style="border-color: #a8a9ad !important; padding: 0.275rem .75rem;" class="form-control select-obat"  name="id_bahan[]" onchange="addHargaBahan{{$riwayatPasien->id}}(this)">' +
    '<option value="" selected>-- Pilih Bahan --</option>' +
    listBahan{{ $riwayatPasien->id }} +
    '</select>';

  function addIntoTableBahan{{ $riwayatPasien->id }}(riwayatId) { 
    var rows        = document.getElementById("tabel-data-bahan-{{$riwayatPasien->id}}").rows.length;
    var action  =   "hapus_row_bahan" + riwayatId + "(this, 'tabel-data-bahan-" + riwayatId + "')";
    var tambah 	=   '<tr>' +
                      '<td style="padding: 2px 2px !important;">' + selectBahan{{ $riwayatPasien->id }} + '</td>'+
                      '<td style="padding: 2px 2px !important;">' +
                      '<input type="text" autocomplete="off" style="border-color: #a8a9ad !important; padding: 0.275rem .75rem;"  class=" jumlah-bahan form-control text-right" name="jumlah_bahan[]" onkeyup="changeHargaBahan' + riwayatId + '(this)">' +
                      '</td>'+
                      '<td style="padding: 2px 2px !important;">' +
                      '<input type="text" style="border-color: #a8a9ad !important; padding: 0.275rem .75rem;"  class="form-control harga' + riwayatId + ' text-right" name="harga_jual_bahan" disabled>' +
                      '<input type="text" class="form-control harga-asli-bahan' + riwayatId + ' text-right" name="harga_jual_bahan[]" hidden>' +
                      '<input type="hidden" name="nama_bahan[]" class="nama-bahan">' +
                      '<input type="hidden" name="kode_bahan[]" class="kode-bahan">' +
                      '<input type="hidden" name="harga_beli_bahan[]" class="harga-beli-bahan">' +
                      '<input type="hidden" name="harga_pokok_bahan[]" class="harga-pokok-bahan">' +
                      '</td>'+
                      '<td style="text-align: center;">'+
                        '<button type="button" class="btn btn-danger btn-xs btn-round" onclick="' + action +';">' +
                          '<i class="icon-trash"></i>'+		
                        '</button>'+
                      '</td>'+
                    '</tr>';
    $('#tabel-data-bahan-' + riwayatId + ' tr:last').before(tambah);
  }

  function hapus_row_bahan{{ $riwayatPasien->id }}(r, tableNameId) {
    var i           = r.parentNode.parentNode.rowIndex;
    document.getElementById(tableNameId).deleteRow(i);
    calculateSumBahan{{ $riwayatPasien->id }}();
  };

  function addHargaBahan{{ $riwayatPasien->id }}(select){
    var hargaSatuan = $(select).find(':selected').data('harga-jual-bahan');
    var jumlahBahan = $(select).closest("tr").find("input.jumlah-bahan").val();
    var namaBahan =  $(select).find(':selected').html(); 
    var kodeBahan = $(select).find(':selected').data('kode-bahan');
    var hargaBeliBahan = $(select).find(':selected').data('harga-beli-bahan');
    var hargaPokokBahan = $(select).find(':selected').data('harga-pokok-bahan');
    var hargaTotal = ( hargaSatuan * jumlahBahan );
    var hargaRibuan = numeral(hargaTotal).format('0,0');
    $(select).closest("tr").find("input.harga{{ $riwayatPasien->id }}").val(hargaRibuan);
    $(select).closest("tr").find("input.harga-asli-bahan{{ $riwayatPasien->id }}").val(hargaTotal);
    $(select).closest("tr").find("input.nama-bahan").val(namaBahan);
    $(select).closest("tr").find("input.kode-bahan").val(kodeBahan);
    $(select).closest("tr").find("input.harga-beli-bahan").val(hargaBeliBahan);
    $(select).closest("tr").find("input.harga-pokok-bahan").val(hargaPokokBahan);
    calculateSumBahan{{ $riwayatPasien->id }}();
  };

  function changeHargaBahan{{ $riwayatPasien->id }}(select){
    var hargaSatuan = $(select).closest("tr").find(':selected').data('harga-jual-bahan');
    var jumlahBahan = $(select).val();
    var hargaTotal = ( hargaSatuan * jumlahBahan );
    var hargaRibuan = numeral(hargaTotal).format('0,0');
    $(select).closest("tr").find("input.harga{{ $riwayatPasien->id }}").val(hargaRibuan);
    $(select).closest("tr").find("input.harga-asli-bahan{{ $riwayatPasien->id }}").val(hargaTotal);
    calculateSumBahan{{ $riwayatPasien->id }}();
  }

  function calculateSumBahan{{ $riwayatPasien->id }}() {
    var sum = 0;
    $(".harga-asli-bahan{{ $riwayatPasien->id }}").each(function() {
      if(!isNaN(this.value) && this.value.length!=0) {
        sum += parseFloat(this.value);
      }
    });
    //.toFixed() method will roundoff the final sum to 2 decimal places
    $("#subtotalbahan{{ $riwayatPasien->id }}").html((sum).toLocaleString());
	}

  $(document).ready(function(e){
    calculateSumBahan{{ $riwayatPasien->id }}();
  });

</script>