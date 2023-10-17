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
            @foreach($dataResep as $dataResep1)
              <tr>
                <td style="text-align: left;" class="align-middle">
                  <input type="hidden" name="nama_obat[]" value="{{ $dataResep1->nama_obat }}">
                  <input type="hidden" name="id_obat[]" value="{{ $dataResep1->obat_id }}">
                  {{ $dataResep1->nama_obat }}
                  <br>
                  @if($dataResep1->master_obat != null)
                    <span style="font-size: 12px; color: blue; font-style: italic;">{{ number_format($dataResep1->master_obat->harga_jual) }} / {{ $dataResep1->master_obat->master_obat_satuan->nama_satuan }}</span>
                  @else
                    <span style="font-size: 12px; color: blue; font-style: italic;">Data belum tersedia</span>
                  @endif
                </td>
                <td class="align-middle">
                    <input type="hidden" name="dosis_obat[]" value="{{ $dataResep1->dosis }}">
                    {{ $dataResep1->dosis }}
                </td>
                <td style="text-align: right;" class="align-middle">
                    <input type="hidden" name="jumlah_obat[]" value="{{ $dataResep1->jumlah }}">
                    {{ $dataResep1->jumlah }}
                </td>
                <td class="align-middle">
                    <input type="hidden" name="cara_pemberian_obat[]" value="{{ $dataResep1->cara_pemberian }}">
                    {{ $dataResep1->cara_pemberian }}
                </td>
                <td class="align-middle">
                    <input type="hidden" name="waktu_pemberian_obat[]" value="{{ $dataResep1->waktu_pemberian }}">
                    {{ $dataResep1->waktu_pemberian }}
                </td>
                <td style="text-align: right;" class="align-middle">
                    <input type="hidden" class="harga-asli{{ $riwayatPasien->id }}" name="harga_obat[]" value="{{ $dataResep1->harga_jual ?? 'Data belum tersedia'}}">
                    {{ number_format($dataResep1->harga_jual) ?? 'Data belum tersedia' }}
                </td>
                <td style="text-align: center;" class="align-middle">
                  <button type="button" class="btn btn-danger btn-delete-obat btn-xs btn-round" onclick="hapus_row_obat{{ $riwayatPasien->id }}(this, 'tabel-data-obat-{{$riwayatPasien->id}}', {{$dataResep1->id}});">
                    <i class="icon-trash"></i>
                  </button>
                </td>
              </tr>
            @endforeach
              <tr>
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
    </div>
  </div>
</div>

@prepend('javascript')

<script type="text/javascript">
  $('#btn-tambah{{$riwayatPasien->id}}').click(function (evt) {
    addIntoTableResep{{ $riwayatPasien->id }}({{ $riwayatPasien->id }});
    // $('.select2resep').select2();
  });

  var listObat{{$riwayatPasien->id}} = '';

  @foreach($obatList as $obatList2)
    listObat{{$riwayatPasien->id}} += "<option value='{{ $obatList2->id }}' data-harga='{{ $obatList2->harga_jual ?? 'Data belum tersedia' }}'>{{ $obatList2->nama_obat }}</option>";
  @endforeach ;

  var selectObat{{$riwayatPasien->id}} = '<select class="form-control select-obat custom-input select2resep"  name="id_obat[]" onchange="addHarga{{$riwayatPasien->id}}(this)">' +
    '<option value="" selected>-- Pilih Obat --</option>' +
    listObat{{ $riwayatPasien->id }} +
    '</select>';

  function addIntoTableResep{{ $riwayatPasien->id }}(riwayatId) {
    var rows        = document.getElementById("tabel-data-obat-{{$riwayatPasien->id}}").rows.length;
    var action  =   "hapus_row_obat" + riwayatId + "(this, 'tabel-data-obat-" + riwayatId + "')";
    var tambah 	=   '<tr>' +
                      '<td style="padding: 2px 2px !important;"><select class="form-control select-obat custom-input select2resep"  name="id_obat[]" onchange="addHarga{{$riwayatPasien->id}}(this)">' +
                        '</select>' + 
                      '</td>'+
                      '<td style="padding: 2px 2px !important;">' +
                        '<input type="text" autocomplete="off" style="border-color: #a8a9ad !important; padding: 0.57rem .75rem;"  class="form-control custom-input" name="dosis_obat[]">' +
                      '</td>'+
                      '<td style="padding: 2px 2px !important;">' +
                        '<input type="text" autocomplete="off" style="border-color: #a8a9ad !important; padding: 0.57rem .75rem;"  class=" jumlah-obat form-control custom-input text-right" name="jumlah_obat[]" min="1" onkeyup="changeHarga' + riwayatId + '(this)">' +
                      '</td>'+
                      '<td style="padding: 2px 2px !important;">' +
                        '<input type="text" autocomplete="off" style="border-color: #a8a9ad !important; padding: 0.57rem .75rem;"  class="form-control custom-input" name="nama_satuan[]">' +
                        '<input type="hidden" name="satuan_id[]">' +
                      '</td>'+
                      '<td style="padding: 2px 2px !important;">' +
                          '<input type="text" autocomplete="off" style="border-color: #a8a9ad !important; padding: 0.57rem .75rem;"  class="form-control custom-input" name="etiket[]">' +
                      '</td>'+
                      '<td style="padding: 2px 2px !important;">' +
                        '<input type="text" autocomplete="off" style="border-color: #a8a9ad !important; padding: 0.57rem .75rem;"  class="form-control custom-input" name="keterangan[]">' +
                        '<input type="text" autocomplete="off" style="border-color: #a8a9ad !important; padding: 0.57rem .75rem;"  class="form-control custom-input" name="cara_pemberian_obat[]">' +
                        '<input type="text" autocomplete="off" style="border-color: #a8a9ad !important; padding: 0.57rem .75rem;"  class="form-control custom-input" name="waktu_pemberian_obat[]">' +
                        '<input type="text" style="border-color: #a8a9ad !important; padding: 0.57rem .75rem;" class="form-control custom-input harga' + riwayatId + ' text-right" name="harga" disabled>' +
                        '<input type="text" class="form-control harga-asli' + riwayatId + ' text-right" name="harga_obat[]" hidden>' +
                        '<input type="hidden" name="nama_obat[]" class="nama-obat">' +
                      '</td>'+
                      '<td style="text-align: center;">'+
                        '<button type="button" class="btn btn-danger btn-delete-obat btn-xs btn-round" onclick="' + action +';">' +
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

    function hapus_row_obat{{ $riwayatPasien->id }}(r, tableNameId, resep_detail_id = null) {
      if (resep_detail_id !== null) {
        swal({
          title: "Hapus Obat?",
          icon: "info",
          showCancelButton: true,
          showLoaderOnConfirm: true,
          buttons: {
            cancel: {
              visible: true,
              text: 'Tidak',
              className: 'btn btn-warning'
            },
            confirm: {
              text: 'Hapus',
              className: 'btn btn-danger'
            }
          }
        })
        .then((Confirm) => {
          if (Confirm) {
            $.ajax({
                url: "{{ url('/') }}/" + deleteResepUrl{{ $riwayatPasien->id }}() + "/delete_resep",
                method: "POST",
                data: {
                  id: resep_detail_id,
                  pendaftaran_id: "{{ $riwayatPasien->log_pendaftaran_id }}"
                },
                headers: {
                  "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                success: function(data) {
                  if (data.status) {
                    swal({
                      title: data.message,
                      text: data.notes,
                      type: "success",
                      icon: "success",
                    }).then((Confirm) => {
                      window.location.reload();
                    })
                  } else {
                    swal({
                      title: data.message,
                      text: data.notes,
                      type: "error",
                      icon: "error",
                    }).then((Confirm) => {
                      window.location.reload();
                    })
                  }
                }
            });
          }
        })
      } else {
        var i           = r.parentNode.parentNode.rowIndex;
        document.getElementById(tableNameId).deleteRow(i);
        calculateSum{{ $riwayatPasien->id }}();
      }
    };

  function addHarga{{ $riwayatPasien->id }}(select){
    var hargaSatuan = $(select).find(':selected').data('harga');
    var jumlahObat = $(select).closest("tr").find("input.jumlah-obat").val();
    var namaObat =  $(select).find(':selected').html();
    var hargaTotal = ( hargaSatuan * jumlahObat );
    var hargaRibuan = numeral(hargaTotal).format('0,0');
    $(select).closest("tr").find("input.harga{{ $riwayatPasien->id }}").val(hargaRibuan);
    $(select).closest("tr").find("input.harga-asli{{ $riwayatPasien->id }}").val(hargaTotal);
    $(select).closest("tr").find("input.nama-obat").val(namaObat);
    calculateSum{{ $riwayatPasien->id }}();
  };

  function changeHarga{{ $riwayatPasien->id }}(select){
    var hargaSatuan = $(select).closest("tr").find(':selected').data('harga');
    var jumlahObat = $(select).val();
    var hargaTotal = ( hargaSatuan * jumlahObat );
    var hargaRibuan = numeral(hargaTotal).format('0,0');
    if (jumlahObat == 0 || jumlahObat == '') {
      $(select).val(1);
      jumlahObat = 1;
      $(select).tooltip({
        title: 'Jumlah obat tidak boleh sama dengan 0',
        placement: "bottom",
      });
    } else {
      $(select).tooltip('disable');
    }
    $(select).closest("tr").find("input.harga{{ $riwayatPasien->id }}").val(hargaRibuan);
    $(select).closest("tr").find("input.harga-asli{{ $riwayatPasien->id }}").val(hargaTotal);
    calculateSum{{ $riwayatPasien->id }}();
  }

  function calculateSum{{ $riwayatPasien->id }}() {
    var sum = 0;
    $(".harga-asli{{ $riwayatPasien->id }}").each(function() {
      if(!isNaN(this.value) && this.value.length!=0) {
        sum += parseFloat(this.value);
      }
    });
    //.toFixed() method will roundoff the final sum to 2 decimal places
    $("#subtotal{{ $riwayatPasien->id }}").html((sum).toLocaleString());
	}

  function deleteResepUrl{{ $riwayatPasien->id }}() {
    if ('{{$riwayatPasien->log_type}}' == 'IGD') {
      return 'igd';
    } else if ('{{$riwayatPasien->log_type}}' == 'Klinik Integrasi') {
      return 'klinikIntegrasi';
    } else {
      return 'spesialis';
    }
  }

  $(document).ready(function(e){
    calculateSum{{ $riwayatPasien->id }}();
    if('{{ $riwayatPasien->log_status }}' == 'Done') {
      $('.btn-delete-obat').attr('disabled', true);
    }
  });
</script>

@endprepend
