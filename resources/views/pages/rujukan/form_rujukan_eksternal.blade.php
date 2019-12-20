@extends('layouts.master')

@section('css')
<!-- code css here -->
<style>
</style>
@endsection

@section('body')
<div class="panel-header bg-primary-gradient">
  <div class="page-inner py-5">
    <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
      <div>
        <h2 class="text-white pb-2 fw-bold">Form Rujukan Eksternal</h2>
        <h5 class="text-white op-7 mb-3">Transaksi Pencatatan Pendaftaran Seluruh Pasien RSIGM Sultan Agung</h5>
      </div>
    </div>
  </div>
</div>
<div class="page-inner mt--5">
  <div class="row mt--2">
    <div class="col-md-12">
      <div class="card full-height">
        <div class="card-body">
          <form class="m-form m-form--label-align-left- m-form--state-" id="form_pendaftaran" method="POST" action="{{ url('rujukan_eksternal/create') }}">
            {{ csrf_field() }} {{ method_field('POST') }}
            <div class="row">
              <div class="col-md-6">
                <div class="form-group form-inline">
                  <label class="col-md-4 col-form-label" style="text-align: left;">Pasien</label>
                  <div class="col-md-8 p-0">
                    <select id="pasien_id" name="pasien_id" class="form-group input-full required select2" style="width: 100%;">

                    </select>
                  </div>
                </div>
                <div class="form-group form-inline">
                  <label class="col-md-4 col-form-label" style="text-align: left;">RS Tujuan</label>
                  <div class="col-md-8 p-0">
                    <input type="text" id="faskes_tujuan" name="faskes_tujuan" class="form-control input-full" value="" placeholder="RS Tujuan">
                  </div>
                </div>
                <div class="form-group form-inline">
                  <label class="col-md-4 col-form-label" style="text-align: left;">Petugas Penerima</label>
                  <div class="col-md-8 p-0">
                    <input type="text" id="petugas_penerima" name="petugas_penerima" class="form-control input-full" value="" placeholder="Petugas Penerima">
                  </div>
                </div>
                <div class="form-group form-inline">
                  <label class="col-md-4 col-form-label" style="text-align: left;">Tanggal Transfer</label>
                  <div class="col-md-8 p-0">
                    <input type="text" id="tanggal_rujukan" name="tanggal_rujukan" class="form-control input-full tanggal" placeholder="Tanggal Transfer" value="{{ date('d-m-Y') }}">
                  </div>
                </div>
                <div class="form-group form-inline">
                  <label class="col-md-4 col-form-label" style="text-align: left;">Alasan Transfer</label>
                  <div class="col-md-8 p-0">
                    <div class="form-check" style="justify-content: left;">
                      <label class="form-radio-label">
                        <input class="form-radio-input" type="radio" id="alasan_rujukan" name="alasan_rujukan" value="Alih Rawat">
                        <span class="form-radio-sign"> &nbsp;&nbsp;Alih Rawat</span>
                      </label>
                      <label class="form-radio-label">
                        <input class="form-radio-input" type="radio" id="alasan_rujukan" name="alasan_rujukan" value="Fasilitas Penunjang">
                        <span class="form-radio-sign"> &nbsp;&nbsp;Fasilitas Penunjang</span>
                      </label>
                    </div>
                  </div>
                </div>
                <div class="form-group form-inline">
                  <label class="col-md-4 col-form-label" style="text-align: left;">Atas Rekomendasi</label>
                  <div class="col-md-8 p-0">
                    <div class="form-check" style="justify-content: left;">
                      <label class="form-radio-label">
                        <input class="form-radio-input" type="radio" id="atas_rekomendasi_rujukan" name="atas_rekomendasi_rujukan" value="Advice Dokter">
                        <span class="form-radio-sign"> &nbsp;&nbsp;Advice Dokter</span>
                      </label>
                      <label class="form-radio-label">
                        <input class="form-radio-input" type="radio" id="atas_rekomendasi_rujukan" name="atas_rekomendasi_rujukan" value="Permintaan Pasien/Keluarga">
                        <span class="form-radio-sign"> &nbsp;&nbsp;Permintaan Pasien/Keluarga</span>
                      </label>
                      <label class="form-radio-label">
                        <input class="form-radio-input" type="radio" id="atas_rekomendasi_rujukan" name="atas_rekomendasi_rujukan" value="Kondisi Klinis">
                        <span class="form-radio-sign"> &nbsp;&nbsp;Kondisi Klinis</span>
                      </label>
                      <label class="form-radio-label">
                        <input class="form-radio-input" type="radio" id="atas_rekomendasi_rujukan" name="atas_rekomendasi_rujukan" value="Lainnya">
                        <span class="form-radio-sign"> &nbsp;&nbsp;Lainnya</span>
                      </label>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group form-inline">
                  <label class="col-md-4 col-form-label" style="text-align: left;">Kategori Transfer</label>
                  <div class="col-md-8 p-0">
                    <div class="form-check" style="justify-content: left;">
                      <label class="form-radio-label">
                        <input class="form-radio-input" type="radio" id="kategori_rujukan" name="kategori_rujukan" value="Level 0">
                        <span class="form-radio-sign"> &nbsp;&nbsp;Level 0</span>
                      </label>
                      <label class="form-radio-label">
                        <input class="form-radio-input" type="radio" id="kategori_rujukan" name="kategori_rujukan" value="Level 0,5">
                        <span class="form-radio-sign"> &nbsp;&nbsp;Level 0,5</span>
                      </label>
                      <label class="form-radio-label">
                        <input class="form-radio-input" type="radio" id="kategori_rujukan" name="kategori_rujukan" value="Level 1">
                        <span class="form-radio-sign"> &nbsp;&nbsp;Level 1</span>
                      </label>
                      <label class="form-radio-label">
                        <input class="form-radio-input" type="radio" id="kategori_rujukan" name="kategori_rujukan" value="Level 2">
                        <span class="form-radio-sign"> &nbsp;&nbsp;Level 2</span>
                      </label>
                      <label class="form-radio-label">
                        <input class="form-radio-input" type="radio" id="kategori_rujukan" name="kategori_rujukan" value="Level 3">
                        <span class="form-radio-sign"> &nbsp;&nbsp;Level 3</span>
                      </label>
                    </div>
                  </div>
                </div>
                <div class="form-group form-inline">
                  <label class="col-md-4 col-form-label" style="text-align: left;">Pendamping Selama Rujuk</label>
                  <div class="col-md-8 p-0">
                    <div class="form-check" style="justify-content: left;">
                      <label class="form-radio-label">
                        <input class="form-radio-input" type="radio" id="pendamping_rujukan" name="pendamping_rujukan" value="Dokter">
                        <span class="form-radio-sign"> &nbsp;&nbsp;Dokter</span>
                      </label>
                      <label class="form-radio-label">
                        <input class="form-radio-input" type="radio" id="pendamping_rujukan" name="pendamping_rujukan" value="Perawat">
                        <span class="form-radio-sign"> &nbsp;&nbsp;Perawat</span>
                      </label>
                      <label class="form-radio-label">
                        <input class="form-radio-input" type="radio" id="pendamping_rujukan" name="pendamping_rujukan" value="Lainnya">
                        <span class="form-radio-sign"> &nbsp;&nbsp;Lainnya</span>
                      </label>
                    </div>
                  </div>
                </div>
                <div class="form-group form-inline">
                  <label class="col-md-4 col-form-label" style="text-align: left;">Kompetensi Pendamping</label>
                  <div class="col-md-8 p-0">
                    <div class="form-check" style="justify-content: left;">
                      <label class="form-radio-label">
                        <input class="form-radio-input" type="radio" id="kompetensi_pendamping_rujukan" name="kompetensi_pendamping_rujukan" value="ATLS">
                        <span class="form-radio-sign"> &nbsp;&nbsp;ATLS</span>
                      </label>
                      <label class="form-radio-label">
                        <input class="form-radio-input" type="radio" id="kompetensi_pendamping_rujukan" name="kompetensi_pendamping_rujukan" value="ACLS">
                        <span class="form-radio-sign"> &nbsp;&nbsp;ACLS</span>
                      </label>
                      <label class="form-radio-label">
                        <input class="form-radio-input" type="radio" id="kompetensi_pendamping_rujukan" name="kompetensi_pendamping_rujukan" value="ATCN">
                        <span class="form-radio-sign"> &nbsp;&nbsp;ATCN</span>
                      </label>
                      <label class="form-radio-label">
                        <input class="form-radio-input" type="radio" id="kompetensi_pendamping_rujukan" name="kompetensi_pendamping_rujukan" value="BT&CLS">
                        <span class="form-radio-sign"> &nbsp;&nbsp;BT&CLS</span>
                      </label>
                      <label class="form-radio-label">
                        <input class="form-radio-input" type="radio" id="kompetensi_pendamping_rujukan" name="kompetensi_pendamping_rujukan" value="BLS">
                        <span class="form-radio-sign"> &nbsp;&nbsp;BLS</span>
                      </label>
                      <label class="form-radio-label">
                        <input class="form-radio-input" type="radio" id="kompetensi_pendamping_rujukan" name="kompetensi_pendamping_rujukan" value="APN">
                        <span class="form-radio-sign"> &nbsp;&nbsp;APN</span>
                      </label>
                      <label class="form-radio-label">
                        <input class="form-radio-input" type="radio" id="kompetensi_pendamping_rujukan" name="kompetensi_pendamping_rujukan" value="EN">
                        <span class="form-radio-sign"> &nbsp;&nbsp;EN</span>
                      </label>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group form-inline">
                  <label class="col-md-4 col-form-label" style="text-align: left;">Indikasi Medis</label>
                  <div class="col-md-8 p-0">
                    <textarea id="indikasi_medis" name="indikasi_medis" rows="3" class="form-control input-full" placeholder="Indikasi Medis"></textarea>
                  </div>
                </div>
                <div class="form-group form-inline">
                  <label class="col-md-4 col-form-label" style="text-align: left;">Riwayat Penyakit</label>
                  <div class="col-md-8 p-0">
                    <textarea id="riwayat_penyakit" name="riwayat_penyakit" rows="3" class="form-control input-full" placeholder="Riwayat Pasien"></textarea>
                  </div>
                </div>
                <div class="form-group form-inline">
                  <label class="col-md-4 col-form-label" style="text-align: left;">Riwayat Alergi</label>
                  <div class="col-md-8 p-0">
                    <textarea id="riwayat_alergi" name="riwayat_alergi" rows="3" class="form-control input-full" placeholder="Riwayat Alergi"></textarea>
                  </div>
                </div>
                <div class="form-group form-inline">
                  <label class="col-md-4 col-form-label" style="text-align: left;">Diagnosa</label>
                  <div class="col-md-8 p-0">
                    <textarea id="diagnosa" name="diagnosa" rows="3" class="form-control input-full" placeholder="Diagnosa"></textarea>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group form-inline">
                  <label class="col-md-4 col-form-label" style="text-align: left;">Tindakan</label>
                  <div class="col-md-8 p-0">
                    <textarea id="tindakan" name="tindakan" rows="3" class="form-control input-full" placeholder="Tindakan"></textarea>
                  </div>
                </div>
                <div class="form-group form-inline">
                  <label class="col-md-4 col-form-label" style="text-align: left;">Obat</label>
                  <div class="col-md-8 p-0">
                    <textarea id="obat" name="obat" rows="3" class="form-control input-full" placeholder="Obat"></textarea>
                  </div>
                </div>
                <div class="form-group form-inline">
                  <label class="col-md-4 col-form-label" style="text-align: left;">Cairan</label>
                  <div class="col-md-8 p-0">
                    <textarea id="cairan" name="cairan" rows="3" class="form-control input-full" placeholder="Cairan"></textarea>
                  </div>
                </div>
                <div class="form-group form-inline">
                  <label class="col-md-4 col-form-label" style="text-align: left;">Catatan Tambahan</label>
                  <div class="col-md-8 p-0">
                    <textarea id="catatan_tambahan" name="catatan_tambahan" rows="3" class="form-control input-full" placeholder="Catatan Tambahan"></textarea>
                  </div>
                </div>
              </div>
            </div>
            <div class="dropdown-divider"></div>
            <center><h3>Monitoring Pasien <button type="button" class="btn btn-default btn-sm">Tambah</button></h3></center>
            <div class="table-responsive">
              <table id="tabel-data-rujukan" class="display table table-striped" width="100%">
                <thead>
                  <tr>
                    <th style="vertical-align: middle;">Keadaan Umum</th>
                    <th style="vertical-align: middle;">Td</th>
                    <th style="vertical-align: middle;">Nadi</th>
                    <th style="vertical-align: middle;">Pernapasan</th>
                    <th style="vertical-align: middle;">Suhu</th>
                    <th style="vertical-align: middle;">Nyeri</th>
                    <th style="vertical-align: middle;">SpO2</th>
                    <th style="vertical-align: middle;">Keterangan</th>
                    <th style="vertical-align: middle;">Action</th>
                  </tr>
                </thead>
                <tbody>
                  
                </tbody>
              </table>
            </div>
            <div class="row">
              <div class="col-md-6">
                <div class="form-group form-inline">
                  <div class="btn-group" style="margin-top: 20px;">
                    <button id="btn-batal" type="button" class="btn btn-lg btn-warning">Batal</button>
                    <button id="btn-simpan" type="button" class="btn btn-lg btn-success">Simpan</button>
                    <button id="btn-cetak" type="button" class="btn btn-lg btn-primary">Cetak</button>
                  </div>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('javascript')
<!-- javascript body here -->

<script type="text/javascript">
  $('.tanggal').datepicker({
    format: "dd-mm-yyyy",
    autoclose: true
  });

  $('.select2').select2({
    placeholder: {
      text: 'Select an option',
      allowClear: true
    }
  });

  $('.select2').val(null).trigger('change');

  $('#btn-simpan').on('click', function () {
    swal({
      title: "Simpan Data?",
      type: "info",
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
          text: 'Simpan',
          className: 'btn btn-success'
        }
      }
    }).then((Confirm) => {
      if (Confirm) {
        $('#overlay').show();
        var dataForm = $("#form_pendaftaran").serialize();
        $.ajax({
          headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
          url: "{{ url('rujukan_eksternal/create') }}",
          type: "post",
          data: dataForm,
          success: function (response) {
            if (response.status == true) {
              $('#overlay').hide();
              swal({
                title: response.message,
                type: "success",
                icon: "success",
                showCancelButton: false,
                showLoaderOnConfirm: true,
                buttons: {
                  confirm: {
                    text: 'Ok',
                    className: 'btn btn-info'
                  }
                }
              }).then((Confirm) => {
                if (Confirm) {
                  // location.replace(`{{ url("pendaftaran") }}/${response.pendaftaranId}`);
                  $('#overlay').hide();
                  swal({
                    title: response.message,
                    type: 'success',
                    icon: 'success'
                  });
                }
              });
            } else {
              $('#overlay').hide();
              swal({
                title: response.message,
                type: 'error',
                icon: 'error'
              });
            }
          },
          error: function (jqXHR, textStatus, errorThrown) {
            if (jqXHR.status == 422) {
              $('#overlay').hide();
              swal({
                title: jqXHR.responseJSON.message,
                text: Object.values(jqXHR.responseJSON.errors).map(error => error[0]).join('\n'),
                type: 'error',
                icon: 'error'
              });
            }
          }
        });
      } else {
        $('#overlay').hide();
        swal.close();
      }
    });
  });

  $('#btn-batal').on('click', function () {
    location.reload();
  });

  $('#pasien_id').select2({
    ajax: {
      url: '{{ url("master/optionPasien") }}',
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
      cache: true
    },
    placeholder: '-- Pilih Nama Pasien --',
    minimumInputLength: 3,
    templateResult: formatRepo,
    templateSelection: formatRepoSelection
  });

  function formatRepo(repo) {
    if (repo.loading) {
      return repo.text;
    }

    var $container = $(
      "<div class='select2-result-repository clearfix'>" +
      "<div class='select2-result-repository__meta'>" +
      "<div class='select2-result-repository__title' style='font-weight: bold;'></div>" +
      "<div class='select2-result-repository__statistics'>" +
      "<div class='select2-result-repository__address'><i class='icon-map'></i> </div>" +
      "<div class='select2-result-repository__birthday'><i class='icon-present'></i> </div>" +
      "<div class='select2-result-repository__phone'><i class='icon-note'></i> </div>" +
      "</div>" +
      "</div>" +
      "</div>"
    );

    $container.find(".select2-result-repository__title").text(repo.nama);
    $container.find(".select2-result-repository__address").append(repo.alamat);
    $container.find(".select2-result-repository__birthday").append(create_tanggal_indo(repo.tanggal_lahir));
    $container.find(".select2-result-repository__phone").append(repo.nomor_rm);

    return $container;
  }

  function formatRepoSelection(repo) {
    return repo.nama || repo.nama;
  }
</script>
@endpush
