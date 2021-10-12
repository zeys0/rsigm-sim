@extends('layouts.master')

@section('css')
<!-- code css here -->
<style>
    .card-header-custom {
        width: calc(100% - 30px);
        margin-top: -25px;
        margin-left: 15px !important;
        padding: 10px 10px 10px 10px;
        border-radius: 5px;
        font-size: 20px;
        font-weight: bold;
        background: linear-gradient(-45deg, #57ca71, #28a745) !important;
        color: white;
        vertical-align: middle;
    }

    .btn-border.btn-white {
        color: #fff !important;
        border: 2px solid #fff !important;
        font-size: 12px;
    }

    .select2-container--default .select2-selection--single {
        background-color: #fff;
        border: 1px solid #aaa;
        border-radius: 0px;
    }

    .select2-container .select2-selection--single {
        box-sizing: border-box;
        cursor: pointer;
        display: block;
        height: 44px;
        user-select: none;
        -webkit-user-select: none;
    }

</style>
@endsection

@section('body')
<div class="panel-header bg-primary-gradient">
    <div class="page-inner py-5">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
            <div>
                <h2 class="text-white pb-2 fw-bold">Form Kunjungan Pasien</h2>
                <h5 class="text-white op-7 mb-3">RSIGM Sultan Agung</h5>
            </div>
        </div>
    </div>
</div>
<div class="page-inner mt--5">
    <div class="row mt--2">
        <div class="col-md-12">
            <div class="card full-height mb-5">
                <div class="card-body">
                    <div class="col-12">
                        <div class="row">
                            <div class="col-12">
                                <h4>
                                    <strong>Data Pasien</strong> ( Nomor Pendaftaran : {{ $logPendaftaran->id }},
                                    Tanggal Pendaftaran : {{ date('Y-m-d', strtotime($logPendaftaran->datetime)) }} )
                                </h4>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 col-12">
                                <span>
                                    <strong>
                                        Nomor Pendaftaran: 3322-ldgo
                                    </strong>
                                </span>
                                <br>
                                <span>
                                    Tanggal Order: 17/01/2021</span><br>
                                <span>
                                    Poli/Unit: -
                                </span>
                                <br>
                                <span>Dokter: Dr. Joko Sastroamidjojo</span>
                                <br>
                                <span>Pasien: Adies Qwarta Mahendra</span>
                                <br>
                            </div>
                            <div class="col-md-4 col-12">
                                <span>
                                    No. Telepon : 081234567890
                                </span>
                                <br>
                                <span>
                                    No. HP: 085712347890
                                </span>
                                <span>
                                   Estimasi: 7 hari
                                </span>
                                <span>
                                    Tanggal Selesai: 24/01/2021
                                </span>
                                <span>
                                    Type Order: Eksternal
                                </span>
                                <br>
                            </div>
                            <div class="col-md-4 col-12" style="display: none;">
                                <table style="width: 100%; font-weight: bold;">
                                    <tr>
                                        <td>Biaya Layanan</td>
                                        <td>:</td>
                                        <td style="text-align: right;">0</td>
                                    </tr>
                                    <tr>
                                        <td>Biaya Farmasi</td>
                                        <td>:</td>
                                        <td style="text-align: right;">0</td>
                                    </tr>
                                    <tr>
                                        <td style="border-top: solid 1px #575962; font-size: 20px;">Total Biaya</td>
                                        <td style="border-top: solid 1px #575962; font-size: 20px;">:</td>
                                        <td style="border-top: solid 1px #575962; font-size: 20px; text-align: right;">100,000,000</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="dropdown-divider"></div>
                    <div class="tab-content mb-3" id="pills-tabContent">
                        @for ($i = 0; $i < count($form); $i++)
                            <div class="tab-pane fade {{ $i == 0 ? 'show active' : '' }}" id="pills-kunjungan-{{ $riwayatPasienList[$i]->id }}" role="tabpanel" aria-labelledby="pills-tab-kunjungan-{{ $riwayatPasienList[$i]->id }}">
                                {!! $form[$i] !!}
                            </div>
                        @endfor
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Kunjungan Reset Modal -->
<div class="modal fade" id="kunjungan-reset-modal">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header card-success text-center" style="font-size: 20px;">
                <div class="modal-title" style="font-size: 20px;">
                    Reset Data
                </div>
            </div>
            <div class="modal-body">
                <div class="text-center">
                    <div>Seluruh data yang belum disimpan akan terhapus. Apakah anda yakin untuk mereset data?</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-warning" onclick="window.location.reload()">Reset</button>
            </div>
        </div>
    </div>
</div>
<!-- Kunjungan Reset Modal -->

<!-- Edit Alergi Modal -->
<div class="modal fade" id="edit-alergi-modal">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form id="form-alergi" method="POST" action="{{ url('admin/pasien/updateAlergi')}}" data-parsley-validate>
        {{ csrf_field() }} {{ method_field('POST') }}
        <div class="modal-header card-success text-center" style="font-size: 20px;">
          <div class="modal-title" style="font-size: 20px;">Edit Data Alergi</div>
        </div>
        <div class="modal-body">
          <div class="form-group form-inline">
            <label class="col-md-5 col-12 col-form-label p-0" style="text-align: left;">Alergi Pasien</label>
            <div class="col-md-7 col-12 p-0">
              <textarea id="alergi" name="alergi" rows="2" class="form-control input-full" placeholder="Masukkan alergi pasien">{{$logPendaftaran->pasien->alergi}}</textarea>
              <input type="text" id="id" name="id" class="form-control input-full" placeholder="Alergi" value="{{$logPendaftaran->pasien->id}}" hidden>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Batal</button>
          <button id="btn-simpan" type="button" class="btn btn-success">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>
<!-- Edit Alergi Modal -->
@endsection

@push('javascript')
<!-- javascript body here -->

<script type="text/javascript">
    var xxx = 0;

    function setFormAndButtonActive() {
        $('#' + window.localStorage.getItem('FormActive')).click();
        $('#' + window.localStorage.getItem('ButtonActive')).click();
    }

    $('.select2').select2({
        placeholder: {
            text: 'Select an option',
            allowClear: true
        },
    });

    $('#unit_id').on('change', function () {
        if ($('#unit_id').val() === '1') {
            $('#option_teknik_radiologi').show();
            $('#teknik_radiologi_id').attr('required');
        } else {
            $('#option_teknik_radiologi').hide();
            $('#teknik_radiologi_id').removeAttr('required');
        }
    });

    // $('.select2').val(null).trigger('change');

    function open_modal(a) {
      $('#form-rujukan')[0].reset();
      $('#dokter_asal_id').val(null).trigger('change');
      $('#unit_id').val(null).trigger('change');
      $('#teknik_radiologi_id').val(null).trigger('change');
      $('#dokter_id').val(null).trigger('change');
      $('#rujukan_dari_unit_id').val($(a).data('rujukan_dari_unit_id'));
      $('.modal-title').html('Rujukan Dari : ' + $(a).data('log_type'));
      $('#rujukan_riwayat_pasien_asal_id').val($(a).data('riwayat_pasien_id'));
      $('#modal-rujukan').modal('show');
    };

    function simpan_rujukan() {
      if ($('#form-rujukan').parsley().validate()==true){
        $('#overlay').show();
        $('#form-rujukan').ajaxForm({
            success: function (response) {
                $('#overlay').hide();
                if (response.status == true) {
                location.reload();
                } else {
                    swal({
                        title: response.message,
                        type: 'error',
                        icon: 'error'
                    });
                }
          },
          error: function () {
                swal({
                title: 'Transaksi Error',
                type: 'error',
                icon: 'error'
                });
          }
        }).submit();
      }
    };

    function submit_form(formNameId, data) {
        $('#overlay').show();
        $('#' + formNameId).ajaxForm({
            data: data,
            success: function (response) {
                if (response.status === true) {
                    $('#overlay').hide();
                    swal({
                        title: response.message,
                        type: 'success',
                        icon: 'success'
                    }).then((Confirm) => {
                        location.reload();
                    })
                } else {
                    $('#overlay').hide();
                    swal({
                        title: response.message,
                        type: 'warning',
                        icon: 'warning'
                    });
                }
            },
            error: function () {
                $('#overlay').hide();
                swal({
                    title: 'Transaksi Error',
                    type: 'error',
                    icon: 'error'
                });
            }
        }).submit();
    }

    function hapus_row_oral_screening(r, tableNameId) {
        var i = r.parentNode.parentNode.rowIndex;
        document.getElementById(tableNameId).deleteRow(i);
    };

    function open_reset_modal() {
        $('#kunjungan-reset-modal').modal('show');
    };

    function open_alergi_modal() {
        $('#edit-alergi-modal').modal('show');
    };

    function open_finalize_modal(riwayatId) {
        $('#kunjungan-finalize-modal-' + riwayatId).modal('show');
    };

    function finalize(formNameId) {
        submit_form(formNameId, {
            finalize: 1
        });
    }

    function getFormFocus(targetForm) {
        document.getElementById(targetForm).scrollIntoView();
    }

    $('#btn-simpan').on('click', function () {
        if ($('#form-alergi').parsley().validate() == true) {
            $('#overlay').show();
            $('#form-alergi').ajaxForm({
                success: function (response) {
                    if (response.status == true) {
                        location.reload();
                        swal({
                            title: response.message,
                            type: 'success',
                            icon: 'success'
                        });
                        $('#form-alergi')[0].reset();
                        $('#edit-alergi-modal').modal('hide');
                    } else {
                        location.reload();
                        swal({
                            title: response.message,
                            type: 'error',
                            icon: 'error'
                        });
                    }
                    $('#overlay').hide();
                },
                error: function () {
                    swal({
                        title: "Data Gagal Disimpan",
                        type: 'error',
                        icon: 'error'
                    });
                    $('#overlay').hide();
                }
            }).submit();
        }
    });

    function setFormActive(a) {
        window.localStorage.setItem('FormActive', $(a).attr('id'));
    };

    function setButtonActive(a) {
        window.localStorage.setItem('ButtonActive', $(a).attr('id'));
    };

    $(document).ready(function () {
        setFormAndButtonActive();
        setListPemeriksaanRadiologi();
    });

    $(document).ready(function () {
        // numeral.locale('id');
        var grandTotal = $('#billingGrandTotalAsli').val();
        var hargaSetelahDiskon = $('#billingSetelahDiskon').val();
        var bayar = numeral($('#billingBayar').val()).value();
        if (hargaSetelahDiskon == 0) {
            var diskon = 0;
            var hargaSetelahDiskon = grandTotal - diskon;
        } else {
            var diskon = grandTotal - hargaSetelahDiskon;
            var hargaSetelahDiskon = $('#billingSetelahDiskon').val();
        }
        $('#billingBayar').val(numeral(bayar).format('0,0'));
        $('#billingGrandTotal').val(numeral(grandTotal).format('0,0'));
        $('#billingSetelahDiskon').val(numeral(hargaSetelahDiskon).format('0,0'));
        $('#billingDiskon').val(numeral(diskon).format('0,0'));
        var kembalian = numeral(bayar).value() - (grandTotal - diskon);
        if (kembalian < 0) {
            $('#billingKembalian').val(numeral(kembalian).format('0,0'));
            $('#btn-simpan-billing').prop('disabled', true);
        } else {
            $('#billingKembalian').val(numeral(kembalian).format('0,0'));
            $('#btn-simpan-billing').prop('disabled', false);
        }
    });

    $(document).ready(function(){
        $("select[name='dokter_id']").select2();
        $("select[name='perawat_id']").select2();
    });

    function cetak_oral_screening(id) {
        window.open("{{ url('oralScreening/print/pdf/oralscreening') }}/" + id);
    }

    function setListPemeriksaanRadiologi() {
        $('.teknik_radiologi').select2({
            ajax: {
                url: "{{ url('radiologi/list_tindakan') }}",
                dataType: 'json',
                delay: 500,
                data: function (params) {
                    return {
                        q: params.term, // search term
                        page: 30
                    };
                },
                processResults: function (data, params) {
                    params.page = params.page || 1;

                    return {
                        results: data.items,
                        pagination: {
                            more: (params.page * 30) < data.total_count
                        }
                    };
                },
                cache: false
            },
            placeholder: 'Pilih Tindakan Radiologi',
            allowClear: true,
            minimumInputLength: 0,
            templateResult: formatRepoRadiologi,
        }).on('click', function () {
        var data = $(this).find('option:selected').text();
        $('#radiologi_nama').val(data);
      });

      function formatRepoRadiologi(repo) {
        if (repo.loading) {
          console.log(repo.text);
          return repo.text;
        }

        var $container = $(
          "<div class='select2-result-repository clearfix'>" +
          "<div class='select2-result-repository__meta'>" +
          "<div class='select2-result-repository__title' style='font-weight: bold;'></div>" +
          "<div class='select2-result-repository__address'></div>" +
          "<div class='select2-result-repository__birthday'></div>" +
          "<div class='select2-result-repository__phone'></div>" +
          "</div>" +
          "</div>" +
          "</div>"
        );

        $container.find(".select2-result-repository__title").text(repo.tindakan);
        $container.find(".select2-result-repository__address").append(' Tarif Umum : Rp ' + numeral(repo.select_master_tarif.tarif_jenis_id == 1 ? repo.select_master_tarif.tarif_pembulatan : 0).format('0,0'));
        $container.find(".select2-result-repository__birthday").append(' Tarif Spesialis : Rp ' + numeral(repo.select_master_tarif.tarif_jenis_id == 2 ? repo.select_master_tarif.tarif_pembulatan : 0).format('0,0'));

        return $container;
      }
    }

    $('#btn-tambah-new-pemeriksaan-radiologi').on('click', function() {
        $('#field-pemeriksaan-radiologi').append(`
        <div class="col-md-12" style="display:flex; padding-left: 0px;">    
            <div class="col-md-5"></div>
            <div class="col-md-6 col-12 p-0" style="margin-left: 6px;">
                <select id="teknik_radiologi_id" name="teknik_radiologi_id[]" class="form-control select2 teknik_radiologi required" style="width: 100%">
                </select>
            </div>
            <button type="button" class="btn btn-sm btn-danger ml-2 btn-delete-pemeriksaan-radiologi" style="height: 40px; margin-bottom: 10px;"><i class="fas fa-trash"></i></button>
        </div>
        `);
        setListPemeriksaanRadiologi();
    });

    $(document).on('click', '.btn-delete-pemeriksaan-radiologi', function() {
        console.log($(this).parent());
        $(this).parent().remove();
    })
</script>
@endpush
