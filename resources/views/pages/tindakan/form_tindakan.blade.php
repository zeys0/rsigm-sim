@if($status != 'Done')
  <div class="col-12">
      <input type="hidden" name="log_id" value="{{$riwayatPasien->log_id}}">
      <input type="hidden" name="unit_id" value="{{$riwayatPasien->unit_id}}">
      <input type="hidden" id="is_anastesi-{{ $riwayatId }}" name="isAnastesi" value="0">
      <div class="form-group form-inline">
          <label class="col-form-label col-md-3 col-12" style="text-align: left;">Layanan / Tindakan</label>
          <div class="col-md-9 col-12">
              <select id="tindakan_id-{{ $riwayatId }}" name="tindakan_id"
                  class="form-control input-full required select2" style="width: 100%;"
                  onchange="spesialis{{$riwayatId}}()">
                  @foreach($tindakanList as $tindakanList1)
                    <option value="{{ $tindakanList1->id }}">{{ $tindakanList1->tindakan }}</option>
                  @endforeach
              </select>
          </div>
      </div>
      @if ($riwayatPasien->unit_id==20)
          <div class="form-group form-inline">
              <label class="col-form-label col-md-3 col-12" style="text-align: left;">Tenaga Medis</label>
              <div class="col-md-9 col-12" id="tenaga_medis-{{ $riwayatId }}">
              <div class="input-group layanan" style="display: flex;">
                  <div style="flex-grow: 2; padding-right: 5px;">
                      <input type="hidden" name="tenaga_medis_id[]" class="tenaga-medis-utama-{{$riwayatPasien->id}}" value="{{$finalisasi->mahasiswa_id}}"/>
                      <input type="text" class="form-control input-full tindakan" style="width: 100%;" value="{{$finalisasi->mahasiswa->name}}" readonly />
                  </div>
                  <div style="flex-grow: 2; padding-left: 5px;">
                      <input type="hidden" name="sebagai[]" value="Dokter Gigi Muda"/>
                      <input type="text" class="form-control input-full sebagai" style="width: 100%;" value="Dokter Gigi Muda" readonly/>
                  </div>
              </div>
              </div>
          </div>
      @else
          <div class="form-group form-inline">
              <label class="col-form-label col-md-3 col-12" style="text-align: left;">Tenaga Medis</label>
              <div class="col-md-9 col-12" id="tenaga_medis-{{ $riwayatId }}">
              <div class="input-group layanan" style="display: flex;">
                  <div class="input-group-prepend">
                      <button class="btn btn-default btn-border"
                          type="button"
                          onclick="addKaryawanList('tenaga_medis-{{$riwayatPasien->id}}');">
                          <i class="fas fa-plus"></i>
                      </button>
                  </div>
                  <div style="flex-grow: 2; flex-basis: 5em; padding-right: 5px;">
                      <select id="tenaga_medis_id-{{$riwayatPasien->id}}" name="tenaga_medis_id[]" class="form-control input-full select2 tindakan tenaga-medis-utama-{{$riwayatPasien->id}}" style="width: 100%;display:block;" required onchange="spesialis{{$riwayatId}}(this);">
                          @foreach($tenagaMedisList as $medis)
                              <option value="{{ $medis->id }}" {{ $medis->id == $data['dokter_id'] ? 'selected' : '' }}> {{ $medis->name }} </option>
                          @endforeach
                      </select>
                  </div>
                  <div style="flex-grow: 2; flex-basis: 5em; padding-left: 5px;">
                      <select id="sebagai-{{$riwayatPasien->id}}" name="sebagai[]" class="form-control input-full select2 sebagai" style="width: 100%;display:block;" required>
                          <option value="Dokter Umum">Dokter Umum </option>
                          <option value="Dokter Spesialis">Dokter Spesialis</option>
                          <option value="Perawat">Perawat</option>
                          <option value="Dokter Bedah">Dokter Bedah</option>
                          <option value="Dokter Anastesi">Dokter Anastesi</option>
                          <option value="Perawat Anastesi">Perawat Anastesi</option>
                      </select>
                  </div>
              </div>
              </div>
          </div>
      @endif
      <div class="form-group form-inline">
          <label class="col-form-label col-md-3 col-12" style="text-align: left;">Jumlah</label>
          <div class="col-md-9 col-12">
              <input type="number" id="jumlah-tindakan-{{ $riwayatId }}" name="jumlah" class="form-control input-full required" placeholder="Jumlah"  min="1" value="1" onkeyup="updateTarifByJumlah(this)" onclick="updateTarifByJumlah(this)" />
          </div>
      </div>
      <div class="form-inline">
          <div class="col-md-9 col-12">
              <input type="hidden" id="biaya-tindakan-{{ $riwayatId }}" name="biaya_tindakan" class="form-control input-full required" placeholder="Biaya" value="0" style="font-weight: bold;" readonly/>
              <input type="hidden" id="informasi-biaya-tindakan-{{ $riwayatId }}" name="informasi_biaya_tindakan" value=""/>
          </div>
      </div>
      <div class="form-group form-inline">
          <label class="col-form-label col-md-3 col-12" style="text-align: left;">Keterangan</label>
          <div class="col-md-9 col-12">
              <textarea id="keterangan-tindakan-{{ $riwayatId }}" name="keterangan_tindakan"
                  class="form-control input-full required" placeholder="Keterangan" rows="3"
                  style="width: 100%;"></textarea>
          </div>
      </div>
      @if($log_type === "Klinik Integrasi")
      <div class="form-group form-inline align-items-start">
          <label class="col-form-label col-md-3 col-12" style="text-align: left; margin-top: -8px">Persetujuan Tindakan</label>
          <div class="col-md-9 col-12">
              <label class="form-check-label float-left col-12 row">
                <input
                  @if(Auth()->user()->tipe == 'Mahasiswa')
                  disabled="disabled"
                  @endif
                  type="checkbox"
                  id="persetujuan_klinik_integrasi_tidak_setuju"
                  name="persetujuan_klinik_integrasi_tidak_setuju"
                  onchange="checkPersetujuan(this)"
                  class="form-check-input" data-parsley-errors-messages-disabled
                  @if(isset($information->persetujuan_klinik_integrasi_tidak_setuju) && $information->persetujuan_klinik_integrasi_tidak_setuju === "on") checked="checked" @endif
                />
                <span class="form-check-sign">Tidak Disetujui</span>
              </label>
              <div class="row mt-3 align-items-center">
                <div class="col-5" style="padding-left: 33px;"><span class="form-check-sign" style="font-weight: 600">Keterangan Tidak Disetujui</span></div>
                <div class="col-7">
                  <input
                    @if(Auth()->user()->tipe == 'Mahasiswa')
                    disabled="disabled"
                    @endif
                    type="text"
                    class="form-control w-100"
                    placeholder="Keterangan Tidak Disetujui"
                    name="catatan_persetujuan_klinik_integrasi_tidak_setuju"
                    id="catatan_persetujuan_klinik_integrasi_tidak_setuju"
                    data-parsley-errors-messages-disabled
                    value="{{ $information->catatan_persetujuan_klinik_integrasi_tidak_setuju ?? '' }}"
                  />
                </div>
              </div>
              <label class="form-check-label float-left col-12 row">
                <input
                  @if(Auth()->user()->tipe == 'Mahasiswa')
                  disabled="disabled"
                  @endif
                  type="checkbox"
                  id="persetujuan_klinik_integrasi_ok1"
                  name="persetujuan_klinik_integrasi_ok1"
                  class="form-check-input" data-parsley-errors-messages-disabled
                  @if(isset($information->persetujuan_klinik_integrasi_ok1) && $information->persetujuan_klinik_integrasi_ok1 === "on") checked="checked" @endif
                />
                <span class="form-check-sign">OK1</span>
              </label>
              <label class="form-check-label float-left col-12 row">
                <input
                  @if(Auth()->user()->tipe == 'Mahasiswa')
                  disabled="disabled"
                  @endif
                  type="checkbox"
                  id="persetujuan_klinik_integrasi_ok2"
                  name="persetujuan_klinik_integrasi_ok2"
                  class="form-check-input" data-parsley-errors-messages-disabled
                  @if(isset($information->persetujuan_klinik_integrasi_ok2) && $information->persetujuan_klinik_integrasi_ok2 === "on") checked="checked" @endif
                />
                <span class="form-check-sign">OK2</span>
              </label>
          </div>
      </div>
      @endif
  </div>
  <div class="col-12">
      <button type="button" class="btn btn-success float-right" onclick="submit_form('form-{{ $riwayatId }}');"
          style="margin-right: 20px;" @if($status == 'Done') disabled="disabled" @endif>Simpan Tindakan</button>
  </div>
  <div class="col-12">
      <div class="dropdown-divider"></div>
  </div>
@endif

@push('javascript')
  <script>
    $(document).ready(function () {
      $('#tindakan_id-{{ $riwayatId }}').val(null).trigger('change');
    });

    function addKaryawanList(targetAppend) {
        var action = "addKaryawanList('tenaga_medis-{{$riwayatPasien->id}}')";
        var karyawanList =  '<div class="input-group layanan" style="display:flex; margin-top: 10px;">' +
                                '<div class="input-group-prepend">' +
                                    '<button class="btn btn-default btn-border" type="button" onclick="$(this).parent(\'div\').parent(\'div\').remove();">' +
                                      '<i class="fas fa-minus"></i>' +
                                    '</button>' +
                                '</div>' +
                                '<div style="flex-grow:2;flex-basis: 5em; padding-right: 5px;">' +
                                    '<select name="tenaga_medis_id[]" class="form-control input-full select2 tindakan" style="width: 100%;" required onchange="spesialis{{$riwayatId}}(this);">' +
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
                                            '<option value="Dokter Bedah">Dokter Bedah</option>' +
                                            '<option value="Dokter Anastesi">Dokter Anastesi</option>' +
                                            '<option value="Perawat Anastesi">Perawat Anastesi</option>' +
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
    };

    function spesialis{{$riwayatId}}() {
        let tindakan = $('#tindakan_id-{{ $riwayatId }}').val();
        let tenagaMedis = $('.tenaga-medis-utama-{{$riwayatPasien->id}}').val();

        if(tindakan == null || tenagaMedis == null) {
            // nothing
        } else {
            $.ajax({
                type: 'ajax',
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
                        $('#biaya-tindakan-{{ $riwayatId }}').val(0);
                        $('#informasi-biaya-tindakan-{{ $riwayatId }}').val('');
                    } else {
                        let jumlah = $('#jumlah-tindakan-{{ $riwayatId }}').val();
                        var biaya = parseInt(jumlah) * parseInt(response.listTarifTindakan.tarif_pembulatan);
                        $('#biaya-tindakan-{{ $riwayatId }}').val(biaya);
                        $('#informasi-biaya-tindakan-{{ $riwayatId }}').val(JSON.stringify(response.listTarifTindakan));
                        $('#sebagai-{{$riwayatPasien->id}}').val(response.listTarifTindakan.jenis_tarif.nama_alias).trigger('change');
                        $('#is_anastesi-{{ $riwayatId }}').val(response.listTarifTindakan.master_tindakan.anastesi);
                        if (response.listTarifTindakan.master_tindakan.anastesi == 1) {
                          var karyawanList =  '<div class="input-group layanan" style="display:flex; margin-top: 10px;">' +
                                                  '<div class="input-group-prepend">' +
                                                      '<button class="btn btn-default btn-border" type="button" onclick="$(this).parent(\'div\').parent(\'div\').remove();">' +
                                                          '<i class="fas fa-minus"></i>' +
                                                      '</button>' +
                                                  '</div>' +
                                                  '<div style="flex-grow:2;flex-basis: 5em; padding-right: 5px;">' +
                                                      '<select name="tenaga_medis_id[]" class="form-control input-full select2 tindakan" style="width: 100%;" required>' +
                                                          '@foreach($tenagaMedisList as $medis)' +
                                                              '<option value="{{ $medis->id }}">{{ $medis->name }}</option>' +
                                                          '@endforeach' +
                                                      '</select>' +
                                                  '</div>' +
                                                      '<div style="flex-grow:2;flex-basis: 5em; padding-left: 5px;">' +
                                                          '<select name="sebagai[]" class="form-control input-full select2 sebagai" style="width: 100%;" required>' +
                                                              '<option value="Dokter Anastesi">Dokter Anastesi</option>' +
                                                          '</select>' +
                                                      '</div>' +
                                                  '</div>' +
                                              '</div>' +
                                              '<div class="input-group layanan" style="display:flex; margin-top: 10px;">' +
                                                  '<div class="input-group-prepend">' +
                                                      '<button class="btn btn-default btn-border" type="button" onclick="$(this).parent(\'div\').parent(\'div\').remove();">' +
                                                          '<i class="fas fa-minus"></i>' +
                                                      '</button>' +
                                                  '</div>' +
                                                  '<div style="flex-grow:2;flex-basis: 5em; padding-right: 5px;">' +
                                                      '<select name="tenaga_medis_id[]" class="form-control input-full select2 tindakan" style="width: 100%;" required>' +
                                                          '@foreach($tenagaMedisList as $medis)' +
                                                              '<option value="{{ $medis->id }}">{{ $medis->name }}</option>' +
                                                          '@endforeach' +
                                                      '</select>' +
                                                  '</div>' +
                                                      '<div style="flex-grow:2;flex-basis: 5em; padding-left: 5px;">' +
                                                          '<select name="sebagai[]" class="form-control input-full select2 sebagai" style="width: 100%;" required>' +
                                                            '<option value="Perawat Anastesi">Perawat Anastesi</option>' +
                                                          '</select>' +
                                                      '</div>' +
                                                  '</div>' +
                                              '</div>';
                            $('#tenaga_medis-{{$riwayatPasien->id}}').append(karyawanList);
                            $('.select2').select2({
                                placeholder: {
                                    text: 'Select an option',
                                    allowClear: true,
                                },
                            });
                        }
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

    function updateTarifByJumlah(a) {
      jumlah = $(a).val();
      tarif = $.parseJSON($('#informasi-biaya-tindakan-{{ $riwayatId }}').val()).tarif_pembulatan;

      totalTarif = jumlah * tarif;

      $('#biaya-tindakan-{{ $riwayatId }}').val(totalTarif);
    }

    function deleteTindakan(id, log_pendaftaran_id) {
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
                      "log_pendaftaran_id": log_pendaftaran_id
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
                          window.location.reload();
                      } else {
                          swal({
                              title: response.message,
                              type: 'error',
                              icon: 'error'
                          });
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
      })
    }

    function checkPersetujuan(e) {
      if($(e).is(':checked')) {
        $('#catatan_persetujuan_klinik_integrasi_tidak_setuju').attr('required', true);
      } else {
        $('#catatan_persetujuan_klinik_integrasi_tidak_setuju').attr('required', false);
      }
    }
  </script>
@endpush
