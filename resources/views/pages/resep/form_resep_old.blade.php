<style>
  .select2-container .select2-selection--single {
    height: 41px;
    border-radius: 4px;
  }
</style>
<div class="col-md-12">
  <div class="form-group">
    <div class="col-md-12">
        <h5 class="text-warning" id="catatan-belum-memilih-dokter" style="font-weight: bold;">Catatan : </h5>
        <h5 class="text-warning" id="catatan-belum-memilih-dokter">* Pastikan sudah mengisi informasi dokter.</h5>
        <h5 class="text-warning" id="catatan-belum-memilih-dokter">* Hapus data resep akan otomatis meskipun belum ditekan tombol simpan</h5>
      <div class="table-responsive">
        <table id="tabel-data-obat-{{$riwayatPasien->id}}" class="display table" width="100%">
          <thead>
            <th style="text-align: left; width: 200px;">Nama Obat</th>
            <th style="text-align: left;">Dosis</th>
            <th style="text-align: left;">Jumlah</th>
            <th style="text-align: left;">Satuan</th>
            <th style="text-align: left;">ETiket</th>
            <th style="text-align: left;">Keterangan</th>
            <th style="text-align: center; width: 40px;">
              <i class="icon-grid"></i>
            </th>
          </thead>
          <tbody>
            @if(isset($dataResep))
              @foreach($dataResep as $dataResep1)
                <tr>
                  <td style="padding: 2px 2px !important;">
                    <input type="hidden" name="id_obat[]" value="{{ $dataResep1->obat_id }}">
                    {{ $dataResep1->nama_obat }}
                    <br>
                    @if($dataResep1->master_obat != null)
                      <span style="font-size: 12px; color: blue; font-style: italic;">{{ number_format($dataResep1->master_obat->harga_jual) }} / {{ $dataResep1->master_obat->master_obat_satuan->nama_satuan }}</span>
                    @else
                      <span style="font-size: 12px; color: blue; font-style: italic;">Data belum tersedia</span>
                    @endif
                  </td>
                  <td style="padding: 2px 2px !important;">
                    <input type="hidden" name="dosis_obat[]" value="{{ $dataResep1->dosis }}">
                    {{ $dataResep1->dosis }}
                  </td>
                  <td style="padding: 2px 2px !important;">
                    <input type="hidden" name="jumlah_obat[]" value="{{ $dataResep1->jumlah }}">
                    {{ $dataResep1->jumlah }}
                  </td>
                  <td style="padding: 2px 2px !important;">
                    {{ $dataResep1->nama_satuan }}
                    <input type="hidden" name="nama_satuan[]" value="{{ $dataResep1->nama_satuan }}">
                    <input type="hidden" name="satuan_id[]" value="{{ $dataResep1->satuan_id }}">
                  </td>
                  <td style="padding: 2px 2px !important;">
                    {{ $dataResep1->etiket }}
                    <input type="hidden" name="etiket[]" value="{{ $dataResep1->etiket }}">
                  </td>
                  <td style="padding: 2px 2px !important;">
                    {{ $dataResep1->keterangan }}
                    <input type="hidden" name="keterangan_resep[]" value="{{ $dataResep1->keterangan }}">
                    <input type="hidden" name="cara_pemberian_obat[]" value="{{ $dataResep1->cara_pemberian }}">
                    <input type="hidden" name="waktu_pemberian_obat[]" value="{{ $dataResep1->waktu_pemberian }}">
                    <input type="hidden" class="harga-asli{{ $riwayatPasien->id }}" name="harga_obat[]" value="{{ $dataResep1->harga_jual ?? 'Data belum tersedia'}}">
                    <input type="hidden" name="nama_obat[]" value="{{ $dataResep1->nama_obat }}">
                  </td>
                  <td style="text-align: center;">
                    <button type="button" class="btn btn-danger btn-delete-obat btn-xs btn-round" onclick="hapusResep(this);">
                      <i class="icon-trash"></i>
                    </button>
                  </td>
                </tr>
              @endforeach
            @endif
              <tr style="display: none;">
                <th colspan="5" style="text-align: right; padding-right: 23px !important; font-size: 18px;">
                  Total :
                </th>
                <th id="subtotal{{$riwayatPasien->id}}" style="text-align: right; padding-right: 10px !important; font-size: 18px;"></th>
                <th></th>
              </tr>
          </tbody>
        </table>
      </div>
      @if ($riwayatPasien->log_status == 'Ready')
        <button type="button"  id="btn-tambah{{$riwayatPasien->id}}" class="btn btn-success btn-border float-center">Tambah Obat</button>
      @endif
      <a class="btn btn-info btn-border float-center" href="{{ url('/spesialis/cetakResep') }}/{{ $riwayatPasien->log_pendaftaran_id }}" target="_blank">Cetak Resep</a>
    </div>
  </div>
</div>

@prepend('javascript')

<script type="text/javascript">
  $('#btn-tambah{{$riwayatPasien->id}}').click(function (evt) {
    addIntoTableResep{{ $riwayatPasien->id }}({{ $riwayatPasien->id }});
    // $('.select2resep').select2();
  });

  function addIntoTableResep{{ $riwayatPasien->id }}(riwayatId) {
    var tambah 	=   '<tr>' +
                      '<td style="padding: 2px 2px !important;">' +
                        '<select class="form-control select-obat select2resep"  name="id_obat[]" onchange="pilihObat(this)">' +
                        '</select>' +
                      '</td>'+
                      '<td style="padding: 2px 2px !important;">' +
                        '<input type="text" autocomplete="off" style="border-color: #a8a9ad !important; padding: 0.57rem .75rem;"  class="form-control" name="dosis_obat[]">' +
                      '</td>'+
                      '<td style="padding: 2px 2px !important;">' +
                        '<input type="text" autocomplete="off" style="border-color: #a8a9ad !important; padding: 0.57rem .75rem;"  class=" jumlah-obat form-control text-right" name="jumlah_obat[]" min="1" onkeyup="hitungRowResep(this)">' +
                      '</td>'+
                      '<td style="padding: 2px 2px !important;">' +
                        '<input type="text" autocomplete="off" style="border-color: #a8a9ad !important; padding: 0.57rem .75rem;"  class="form-control" name="nama_satuan[]">' +
                        '<input type="hidden" class="form-control" name="satuan_id[]">' +
                      '</td>'+
                      '<td style="padding: 2px 2px !important;">' +
                          '<input type="text" autocomplete="off" style="border-color: #a8a9ad !important; padding: 0.57rem .75rem;"  class="form-control" name="etiket[]">' +
                      '</td>'+
                      '<td style="padding: 2px 2px !important;">' +
                        '<input type="text" autocomplete="off" style="border-color: #a8a9ad !important; padding: 0.57rem .75rem;"  class="form-control" name="keterangan_resep[]">' +
                        '<input type="hidden" class="form-control" name="cara_pemberian_obat[]">' +
                        '<input type="hidden" class="form-control" name="waktu_pemberian_obat[]">' +
                        '<input type="hidden" class="form-control" name="harga_obat[]">' +
                        '<input type="hidden" class="form-control" name="nama_obat[]">' +
                      '</td>'+
                      '<td style="text-align: center;">'+
                        '<button type="button" class="btn btn-danger btn-delete-obat btn-xs btn-round" onclick="hapusResep(this);">' +
                          '<i class="icon-trash"></i>'+
                        '</button>'+
                      '</td>'+
                    '</tr>';
    $('#tabel-data-obat-' + riwayatId + ' tr:last').before(tambah);

    $('.select2resep').select2({
      ajax: {
        url: '{{ url("/select2/pencarianObat") }}',
        dataType: 'json',
        delay: 1000,
        data: function (params) {
          return {
            q: params.term,
            page: 50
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
    parent.getElementsByTagName("input")[2].value = data.data.master_obat_satuan.nama_satuan;
    parent.getElementsByTagName("input")[3].value = data.data.master_obat_satuan.id;
    parent.getElementsByTagName("input")[8].value = data.data.harga_jual;
    parent.getElementsByTagName("input")[9].value = data.data.text;
    hitungBiayaResep(tabel);
  };

  function hitungRowResep(a) {
    let tabel = a.parentNode.parentNode.parentNode.parentNode;
    hitungBiayaResep(tabel);
  };

  function hitungBiayaResep(tabel) {
    let rows = tabel.rows.length;
    let total_biaya = 0;

    for (i = 1; i < (rows-1); i++) {
      data_harga = numeral(tabel.rows[i].getElementsByTagName("input")[1].value).value();
      data_qty = numeral(tabel.rows[i].getElementsByTagName("input")[8].value).value();
      data_total = data_harga * data_qty;
      total_biaya = total_biaya + data_total;
      tabel.rows[rows-1].cells[1].innerHTML = numeral(total_biaya).format();
    }
  };

  function hapusResep(a) {
    let tabel = a.parentNode.parentNode.parentNode.parentNode;
    let rowTabel = a.parentNode.parentNode.rowIndex;
    tabel.deleteRow(rowTabel);
    hitungBiayaResep(tabel);
  };

  $(document).ready(function(e){
    if('{{ $riwayatPasien->log_status }}' == 'Done') {
      $('.btn-delete-obat').attr('disabled', true);
    }
  });
</script>

@endprepend
