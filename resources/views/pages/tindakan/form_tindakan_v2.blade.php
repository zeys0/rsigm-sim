<div class="col-12">
  <input type="hidden" name="log_id" value="{{$riwayatPasien->log_id}}">
  <input type="hidden" name="unit_id" value="{{$riwayatPasien->unit_id}}">
  @if($riwayatPasien->unit_id == 6)
  <div class="form-group form-inline">
    <div  class="form-check">
      <label class="form-check-label col-md-12 col-12">
        <input class="form-check-input" id="custom_tindakan" type="checkbox" />
        <span class="form-check-sign">Custom Tindakan</span>
      </label>
    </div>
  </div>
  <div class="form-group form-inline">
    <label class="col-form-label col-md-2 col-12" style="text-align: left; padding-right: 0px;">Nama Tindakan</label>
    <div class="col-md-10 col-12">
      <input type="text" id="nama-tindakan" name="nama_tindakan" class="form-control input-full required" placeholder="Nama tindakan" />
    </div>
  </div>
  <div class="form-group form-inline">
    <label class="col-form-label col-md-2 col-12" style="text-align: left;">Tindakan</label>
    <div class="col-md-10 col-12">
      <div class="input-group layanan" style="display: flex;">
        <div class="input-group-prepend">
          <div id="btn_tindakan">
            <button class="btn btn-default btn-border" id="btn_addTindakanDental" type="button" onclick="addTindakanDental('tindakan_dental');">
              <i class="fas fa-plus"></i>
            </button>
          </div>
        </div>
        <div style="flex-grow: 2; flex-basis: 5em;">
          <select id="tindakan_id" name="tindakan_id[]"
            class="form-control input-full required select2" style="width: 100%; display: block;" onchange="spesialis(this)">
            @foreach($tindakanList as $tindakanList1)
              <option value="{{ $tindakanList1->id }}">{{ $tindakanList1->tindakan }}</option>
            @endforeach
          </select>
        </div>
        <div style="flex-grow: 2; flex-basis: 5em; padding-left: 5px;">
            <input type="number" id="jumlah-tindakan" name="jumlah[]" class="form-control input-full required" placeholder="Jumlah"  min="1" value="1" onkeyup="spesialis()" onclick="spesialis()" />
        </div>
        <div style="flex-grow: 2; flex-basis: 5em; padding-left: 5px;">
            <input type="text" id="biaya-tindakan" name="biaya_tindakan[]" class="form-control input-full required" placeholder="Total Biaya" value="0" style="font-weight: bold;" readonly/>
            <input type="hidden" id="informasi-biaya-tindakan" name="informasi_biaya_tindakan[]" value=""/>
        </div>
      </div>
      <div id="tindakan_dental"></div>
    </div>

  </div>
  @else
  <div class="form-group form-inline">
    <label class="col-form-label col-md-3 col-12" style="text-align: left;">Layanan / Tindakan</label>
    <div class="col-md-9 col-12">
      <select id="tindakan_id" name="tindakan_id"
        class="form-control input-full required select2" style="width: 100%;" onchange="spesialis()">
        @foreach($tindakanList as $tindakanList1)
          <option value="{{ $tindakanList1->id }}">{{ $tindakanList1->tindakan }}</option>
        @endforeach
      </select>
    </div>
  </div>
  @endif
  @if ($riwayatPasien->unit_id==20)
    <div class="form-group form-inline">
      <label class="col-form-label col-md-3 col-12" style="text-align: left;">Tenaga Medis</label>
      <div class="col-md-9 col-12" id="tenaga_medis">
        <div class="input-group layanan" style="display: flex;">
          <div style="flex-grow: 2; padding-right: 5px;">
            <input type="hidden" name="tenaga_medis_id[]" class="tenaga-medis-utama"" value=""/>
            <input type="text" class="form-control input-full tindakan style="width: 100%;" value="" readonly/>
          </div>
          <div style="flex-grow: 2; padding-left: 5px;">
            <input type="hidden" name="sebagai[]" value="Dokter Gigi Muda"/>
            <input type="text" class="form-control input-full sebagai" style="width: 100%;" value="Dokter Gigi Muda" readonly/>
          </div>
        </div>
      </div>
    </div>
  @elseif ($riwayatPasien->unit_id==6)
  <input type="hidden" id="tenaga_medis_id" name="tenaga_medis_id[]" class="tenaga-medis-utama" value="">
  @else
    <div class="form-group form-inline">
      <label class="col-form-label col-md-3 col-12" style="text-align: left;">Tenaga Medis</label>
      <div class="col-md-9 col-12" id="tenaga_medis">
        <div class="input-group layanan" style="display: flex;">
          <div class="input-group-prepend">
            <button class="btn btn-default btn-border" type="button" onclick="addKaryawanList('tenaga_medis');">
              <i class="fas fa-plus"></i>
            </button>
          </div>
          <div style="flex-grow: 2; flex-basis: 5em; padding-right: 5px;">
            <select id="tenaga_medis_id" name="tenaga_medis_id[]" class="form-control input-full select2 tindakan tenaga-medis-utama" style="width: 100%;display:block;" required onchange="spesialis(this);">
              @foreach($tenagaMedisList as $medis)
                <option value="{{ $medis->id }}"> {{ $medis->name }} </option>
              @endforeach
            </select>
          </div>
          <div style="flex-grow: 2; flex-basis: 5em; padding-left: 5px;">
            <select id="sebagai" name="sebagai[]" class="form-control input-full select2 sebagai" style="width: 100%;display:block;" required>
              <option value="Dokter Umum">Dokter Umum </option>
              <option value="Dokter Spesialis">Dokter Spesialis</option>
              <option value="Perawat">Perawat</option>
            </select>
          </div>
        </div>
      </div>
    </div>
  @endif
  <!-- <div class="form-group form-inline">
    <label class="col-form-label col-md-3 col-12" style="text-align: left;">Jumlah</label>
    <div class="col-md-9 col-12">
      <input type="number" id="jumlah-tindakan" name="jumlah" class="form-control input-full required" placeholder="Jumlah"  min="1" value="1" onkeyup="spesialis()" onclick="spesialis()" />
    </div>
  </div> -->
  <!-- <div class="form-group form-inline">
    <label class="col-form-label col-md-3 col-12" style="text-align: left;">Total Biaya</label>
    <div class="col-md-9 col-12">
      <input type="text" id="biaya-tindakan" name="biaya_tindakan" class="form-control input-full required" placeholder="Biaya" value="0" style="font-weight: bold;" readonly/>
      <input type="hidden" id="informasi-biaya-tindakan" name="informasi_biaya_tindakan" value=""/>
    </div>
  </div> -->
  <div class="form-group form-inline">
    <label class="col-form-label col-md-2 col-12" style="text-align: left;">Keterangan</label>
    <div class="col-md-10 col-12">
      <textarea id="keterangan-tindakan" name="keterangan_tindakan" class="form-control input-full required" placeholder="Keterangan" rows="3" style="width: 100%;"></textarea>
    </div>
  </div>
</div>
<div class="col-12">
  <button type="button" class="btn btn-success float-right" onclick="simpanRekamMedis();" style="margin-right: 20px;" @if($status == 'Done') disabled="disabled" @endif>Simpan Tindakan</button>
</div>
<div class="col-12">
  <div class="dropdown-divider"></div>
</div>

<div class="col-md-12">
  <div class="form-group">
    <div class="col-md-12">
      <div class="table-responsive">
        <table id="tabel-data-{{$riwayatPasien->id}}" class="display table table-striped" width="100%">
          <thead>
            <th>Tanggal</th>
            @if ($riwayatPasien->unit_id==6)
            <th>Nama Tindakan</th>
            @endif
            <th>Tindakan</th>
            @if ($riwayatPasien->unit_id==6)
              <th style="width: 150px;">Biaya</th>
            @else
              <th class="text-right" style="width: 150px;">Biaya</th>
            @endif
            <th class="text-center" style="width: 50px;">
              <i class="icon-grid"></i>
            </th>
          </thead>

          <tbody>
            @php
            $total = 0;
            @endphp
            <!-- dd($data[7]->tindakan_dental); -->

            @foreach ($data as $dataDetail)
            <tr>
              <td style="width: 130px;">{{ date('Y-m-d H:i', strtotime($dataDetail->created_at)) }}</td>
              <td>{{ $dataDetail->nama_tindakan }}</td>
              @if ($riwayatPasien->unit_id==6)
                <td>
                  @foreach ($dataDetail->tindakan_dental as $dataDetailDental)
                    <li>{{ $dataDetailDental->nama_tindakan }} (*{{ $dataDetailDental->jumlah }})</li>
                  @endforeach
                </td>
                <td>
                  @foreach ($dataDetail->tindakan_dental as $dataDetailDental)
                    <li>{{ number_format($dataDetailDental->total_tarif != 0 ? $dataDetailDental->total_tarif : $dataDetailDental->tarif_pembulatan, 0, ',', '.') }}</li>
                  @endforeach
                </td>
              @else
                <td style="text-align: right;">{{ number_format($dataDetail->total_tarif != 0 ? $dataDetail->total_tarif : $dataDetail->tarif_pembulatan, 0, ',', '.') }}</td>
              @endif
              <td class="text-center">
                <button type="button" @if(strtolower($status) != 'done') onclick="deleteTindakan({{$dataDetail->id}}, {{$riwayatPasien->log_pendaftaran_id}})" @endif class="btn btn-danger btn-xs" @if((strtolower($status) == 'done') || ($dataDetail->status_tindakan == 'Done')) disabled='disabled' @endif><i class="icon-trash"></i></button>
              </td>
              @php
              if($dataDetail->total_tarif == 0){
                $total += $dataDetail->tarif_pembulatan;
              } else {
                $total += $dataDetail->total_tarif;
              }
              @endphp
            </tr>
            @endforeach

            <tr>
              <td colspan="3" style="text-align: right; font-weight: bold; font-size: 18px;">Total :</td>
              <td style="text-align: right; font-weight: bold; font-size: 18px; width: 150px;"> <strong>Rp. {{ number_format($total, 0 ,',', '.') }} </strong></td>
              <th class="text-center" style="width: 50px;">
                <i class="icon-grid"></i>
              </th>
            </tr>
          </tbody>
        </table>
        <span style="position: absolute; font-size: 10px; right: 13px; bottom: -8px; color: #b9b0b0;">Page Tindakan v.2</span>
      </div>
    </div>
  </div>
</div>


<script>
  $(document).ready(function () {
    $('#tindakan_id').val(null).trigger('change');

    $('.select2').select2({
      placeholder: {
        text: 'Select an option',
        allowClear: true,
      },
    });
    $('.select2').trigger('change');

    $('#custom_tindakan').on('click', function () {
      if (this.checked) {
        console.log('check passed');
        this.value = 1;
        $('#tindakan_id').select2('destroy');
        $('#btn_tindakan').html(`<button class="btn btn-default btn-border" id="btn_addTindakanDentalCustom" type="button" onclick="addTindakanDentalCustom('tindakan_dental');"><i class="fas fa-plus"></i></button>`);
        $('#tindakan_id').replaceWith('<input type="text" id="nama_tindakan" name="tindakan[]" class="form-control input-full required" placeholder="Tindakan" style="font-weight: bold;"/>');
        $("#biaya-tindakan").attr("readonly", false).val(0);
        $("#jumlah-tindakan").val(1);
        $("#nama-tindakan").val('');
        $("#keterangan-tindakan").val('');
        $("#informasi-biaya-tindakan").val('');
      } else {
        this.value = 0;
        $('#nama_tindakan').replaceWith('<select id="tindakan_id" name="tindakan_id[]" class="form-control input-full required select2" style="width: 100%;" onchange="spesialis()"> @foreach($tindakanList as $tindakanList1) <option value="{{ $tindakanList1->id }}">{{ $tindakanList1->tindakan }}</option> @endforeach </select> ')
        $('#btn_tindakan').html(`<button class="btn btn-default btn-border" type="button" onclick="addTindakanDental('tindakan_dental');"><i class="fas fa-plus"></i></button>`);
        $("#biaya-tindakan").attr("readonly", true).val(0);
        $('#tindakan_id').val(null).trigger('change');
        $("#jumlah-tindakan").val(1);
        $("#nama-tindakan").val('');
        $("#keterangan-tindakan").val('');
        $("#informasi-biaya-tindakan").val('');
        $('.select2').select2({
          placeholder: {
            text: 'Select an option',
            allowClear: true,
          },
        });
        $('.select2').trigger('change');
      }
      $('#tindakan_dental').html('');
    });
  });

  function addKaryawanList(targetAppend) {
    var action = "addKaryawanList('tenaga_medis')";
    var karyawanList =  '<div class="input-group layanan" style="display:flex; margin-top: 10px;">' +
                          '<div class="input-group-prepend">' +
                            '<button class="btn btn-default btn-border" type="button" onclick="$(this).parent(\'div\').parent(\'div\').remove();">' +
                              '<i class="fas fa-minus"></i>' +
                            '</button>' +
                          '</div>' +
                          '<div style="flex-grow:2;flex-basis: 5em; padding-right: 5px;">' +
                            '<select name="tenaga_medis_id[]" class="form-control input-full select2 tindakan" style="width: 100%;" required onchange="spesialis(this);">' +
                              '@foreach($tenagaMedisList as $medis)' +
                                '<option value="{{ $medis->id }}">{{ $medis->name }}</option>' +
                              '@endforeach' +
                            '</select>' +
                          '</div>' +
                            '<div style="flex-grow:2;flex-basis: 5em; padding-left: 5px;">' +
                              '<select name="sebagai[]" class="form-control input-full select2 sebagai" style="width: 100%;" required>' +
                                '<option value="Dokter Umum">Dokter Umum</option>' +
                                '<option value="Dokter Spesialis">Dokter Spesialis</option>' +
                                '<option value="Perawat">Perawat</option>' +
                              '</select>' +
                            '</div>' +
                          '</div>' +
                        '</div>';
    $('#' + targetAppend).append(karyawanList);
    $('.select2').select2({
      placeholder: {
        text: 'Select an option',
        allowClear: true,
      },
    });
    $('.select2').trigger('change');
  };

  var num = 0;
  function addTindakanDental(targetAppend) {
    var tindakanList =  '<div class="input-group layanan" style="display:flex; margin-top: 10px;">' +
                          '<div class="input-group-prepend">' +
                            '<button class="btn btn-default btn-border" type="button" onclick="$(this).parent(\'div\').parent(\'div\').remove();">' +
                              '<i class="fas fa-minus"></i>' +
                            '</button>' +
                          '</div>' +
                          '<div style="flex-grow: 2; flex-basis: 5em;">' +
                            '<select name="tindakan_id[]" data-id="'+num+'" class="form-control input-full required select2" style="width: 100%;" onchange="spesialisDental(this)">' +
                              '@foreach($tindakanList as $tindakanList1)' +
                                '<option value="{{ $tindakanList1->id }}">{{ $tindakanList1->tindakan }}</option>' +
                              '@endforeach' +
                            '</select>' +
                          '</div>' +
                          '<div style="flex-grow: 2; flex-basis: 5em; padding-left: 5px;">' +
                              '<input type="number" name="jumlah[]" data-id="'+num+'" class="form-control input-full required jumlah-tindakan" placeholder="Jumlah" min="1" value="1" onchange="biaya(this)"/>' +
                          '</div>' +
                          '<div style="flex-grow: 2; flex-basis: 5em; padding-left: 5px;">' +
                              '<input type="text" name="biaya_tindakan[]" data-id="'+num+'" class="form-control input-full required biaya-tindakan" placeholder="Total Biaya" value="0" style="font-weight: bold;" readonly/>' +
                              '<input type="hidden" class="informasi-biaya-tindakan" name="informasi_biaya_tindakan[]" data-id="'+num+'" value=""/>' +
                              '<input type="hidden" class="harga-awal" name="harga_awal" value="" data-id="'+num+'"/>' +
                          '</div>' +
                        '</div>';

    $('#' + targetAppend).append(tindakanList);
    $('#' + targetAppend).find('select[data-id="'+num+'"]').select2({
      placeholder: {
        text: 'Select an option',
        allowClear: true,
      },
    }).val(null).trigger('change');
    num++;
  };

  function biaya(el) {
    let formId = el.getAttribute('data-id')
    let jumlah = el.value
    let harga = $('#tindakan_dental').find('.harga-awal[data-id="'+formId+'"]').val()
    var biaya = parseInt(jumlah) * parseInt(harga);
    $('#tindakan_dental').find('.biaya-tindakan[data-id="'+formId+'"]').val(biaya)
  }

  function spesialisDental(el) {
    let formId = el.getAttribute('data-id')
    let tindakan = el.value;
    let tenagaMedis = $('.tenaga-medis-utama').val();

    if(tindakan == null || tenagaMedis == null) {
      // nothing
    } else {
      $.ajax({
        // type: 'ajax',
        method: 'GET',
        url: '{{ action("SpesialisController@dataTindakanSpesialis") }}',
        data: {
          "_token"     : "{{ csrf_token() }}",
          "tindakanId"   : tindakan,
          "tenagaMedisId": tenagaMedis
        },
        async: true,
        dataType: 'json',
        success: function (response) {
          if (response.listTarifTindakan==null) {
            // swal('Tarif tindakan belum disetting!', '', 'warning');
            $('#tindakan_dental').find('.biaya-tindakan[data-id="'+formId+'"]').val(0)
            $('#tindakan_dental').find('.informasi-biaya-tindakan[data-id="'+formId+'"]').val('');
          } else {
            let jumlah = $('.jumlah-tindakan[data-id="'+formId+'"]').val();
            var biaya = parseInt(jumlah) * parseInt(response.listTarifTindakan.tarif_pembulatan);
            $('#tindakan_dental').find('.biaya-tindakan[data-id="'+formId+'"]').val(biaya)
            let formHarga = $('#tindakan_dental').find('.biaya-tindakan[data-id="'+formId+'"]').val()
            $('#tindakan_dental').find('.harga-awal[data-id="'+formId+'"]').val(formHarga)
            $('#tindakan_dental').find('.informasi-biaya-tindakan[data-id="'+formId+'"]').val(JSON.stringify(response.listTarifTindakan));
            $('#sebagai').val(response.listTarifTindakan.jenis_tarif.nama_alias).trigger('change');
          }
        },
        error: function (response) {
          swal({
            title: response.message,
            type: 'error',
            icon: 'error'
          });
        }
      });
    }
  }

  function addTindakanDentalCustom(targetAppend) {
    // var action = "addTindakanDentalCustom('tindakan_dental_custom')";

    var tindakanListCustom =  '<div class="input-group layanan" style="display:flex; margin-top: 10px;">' +
                                '<div class="input-group-prepend">' +
                                  '<button class="btn btn-default btn-border" type="button" onclick="$(this).parent(\'div\').parent(\'div\').remove();">' +
                                    '<i class="fas fa-minus"></i>' +
                                  '</button>' +
                                '</div>' +
                                '<div style="flex-grow: 2; flex-basis: 5em;">' +
                                  '<input type="text" name="tindakan[]" class="form-control input-full required" placeholder="Tindakan" style="font-weight: bold;"/>' +
                                '</div>' +
                                '<div style="flex-grow: 2; flex-basis: 5em; padding-left: 5px;">' +
                                    '<input type="number" id="jumlah-tindakan" name="jumlah[]" class="form-control input-full required" placeholder="Jumlah"  min="1" value="1" onkeyup="spesialis()" onclick="spesialis()" />' +
                                '</div>' +
                                '<div style="flex-grow: 2; flex-basis: 5em; padding-left: 5px;">' +
                                    '<input type="text" name="biaya_tindakan[]" class="form-control input-full required" placeholder="Total Biaya" value="0" style="font-weight: bold;"/>' +
                                    '<input type="hidden" id="informasi-biaya-tindakan" name="informasi_biaya_tindakan[]" value=""/>' +
                                '</div>' +
                              '</div>';

    $('#' + targetAppend).append(tindakanListCustom);
    $('.select2').select2({
      placeholder: {
        text: 'Select an option',
        allowClear: true,
      },
    });
    $('.select2').trigger('change');
  }

  function spesialis() {
    let tindakan = $('#tindakan_id').val();
    let tenagaMedis = $('.tenaga-medis-utama').val();

    if(tindakan == null || tenagaMedis == null) {
      // nothing
    } else {
      $.ajax({
        // type: 'ajax',
        method: 'GET',
        url: '{{ action("SpesialisController@dataTindakanSpesialis") }}',
        data: {
          "_token"     : "{{ csrf_token() }}",
          "tindakanId"   : tindakan,
          "tenagaMedisId": tenagaMedis
        },
        async: true,
        dataType: 'json',
        success: function (response) {
          if (response.listTarifTindakan==null) {
            swal('Tarif tindakan belum disetting!', '', 'warning');
            $('#biaya-tindakan').val(0);
            $('#informasi-biaya-tindakan').val('');
          } else {
            let jumlah = $('#jumlah-tindakan').val();
            var biaya = parseInt(jumlah) * parseInt(response.listTarifTindakan.tarif_pembulatan);
            $('#biaya-tindakan').val(biaya);
            $('#informasi-biaya-tindakan').val(JSON.stringify(response.listTarifTindakan));
            $('#sebagai').val(response.listTarifTindakan.jenis_tarif.nama_alias).trigger('change');
          }
        },
        error: function (response) {
          swal({
            title: response.message,
            type: 'error',
            icon: 'error'
          });
        }
      });
    }
  }

  function deleteTindakan(id, log_pendaftaran_id){
    swal({
      title: 'Hapus data',
      text: "Apakah anda yakin akan menghapus data ini ?",
      type: 'warning',
      icon: "warning",
      showLoaderOnConfirm: true,
      buttons: {
        cancel: {
          visible: true,
          text: 'Batal',
          className: 'btn btn-warning'
        },
        confirm: {
          text: 'Hapus',
          className: 'btn btn-danger'
        }
      }
    }).then((Delete) => {
      if(Delete) {
        $.ajax({
          type: 'ajax',
          method: 'POST',
          url: '{{ url("deleteTindakan") }}',
          data: {
            "_token" : "{{ csrf_token() }}",
            "id"     : id,
            "log_pendaftaran_id" : log_pendaftaran_id
          },
          async: true,
          dataType: 'json',
          success: function (response) {
            if (response.status) {
              swal({
                title: response.message,
                type: 'success',
                icon: 'success'
              });
            } else {
              swal({
                title: response.message,
                type: 'error',
                icon: 'error'
              });
            }
            window.location.reload();
          },
          error: function (response) {
            swal({
              title: response.message,
              type: 'error',
              icon: 'error'
            });
          }
        });
      }
    })
  }
</script>
