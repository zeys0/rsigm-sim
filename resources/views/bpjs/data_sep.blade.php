@extends('layouts.master')

@section('css')
  <!-- code css here -->
  <style>
    .nav-pills.nav-secondary .nav-link.active {
      background: #28a745;
      border: 1px solid #28a745;
    }

    .form-check, .form-group {
      padding: 5px;
    }

    .form-inline label {
      display: -ms-flexbox;
      display: flex;
      -ms-flex-align: center;
      align-items: flex-start;
      -ms-flex-pack: center;
      justify-content: left;
      margin-bottom: 0;
      vertical-align: top;
    }

    @media (min-width: 992px) {
      .modal-lg {
        width: 950px !important;
        max-width: 950px !important;
      }
    }

    @media (min-width: 1200px) {
      .modal-lg {
        width: 1100px !important;
        max-width: 1100px !important;
      }
    }
  </style>
@endsection

@section('body')
  <div class="panel-header bg-primary-gradient">
    <div class="page-inner py-5">
      <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
        <div>
          <h2 class="text-white pb-2 fw-bold">Data Kunjungan Pasien BPJS</h2>
          <h5 class="text-white op-7 mb-3">Ini adalah data yang ada di server BPJS</h5>
        </div>
      </div>
    </div>
  </div>
  <div class="page-inner mt--5">
    <div class="row mt--2">
      <div class="col-md-12">
        <div class="card full-height">
          <div class="card-body">
            <div class="row">
              <div style="width: 220px; padding: 0px 10px;">
                <div class="form-group">
                  <label class="form-label" style="text-align: left;">Jenis Pelayanan</label>
                  <select id="filter" name="filter" class="form-control">
                    <option value="2" selected>Rawat Jalan</option>
                    <option value="1">Rawat Inap</option>
                  </select>
                </div>
              </div>
              <div style="width: 180px; padding: 0px 10px; display: none;">
                <div class="form-group">
                  <label for="nama" class="form-label" style="text-align: left;">Tanggal Awal</label>
                  <div class="input-icon">
                    <input id="tanggal_awal" name="tanggal_awal" type="text" class="form-control tanggal" autocomplete="off" value="01{{ date('-m-Y') }}">
                    <span class="input-icon-addon">
                      <i class="icon-calendar"></i>
                    </span>
                  </div>
                </div>
              </div>
              <div style="width: 180px; padding: 0px 10px;">
                <div class="form-group">
                  <label for="nama" class="form-label" style="text-align: left;">Tanggal Akhir</label>
                  <div class="input-icon">
                    <input id="tanggal_akhir" name="tanggal_akhir" type="text" class="form-control tanggal" autocomplete="off" value="{{ date('d-m-Y') }}">
                    <span class="input-icon-addon">
                      <i class="icon-calendar"></i>
                    </span>
                  </div>
                </div>
              </div>
              <div class="col-4" style="padding-top: 30px;">
                <div class="form-group">
                  <button type="button" id="btn-cari" class="btn btn-default btn-border btn-round">
                    <i class="fas fa-search"></i> Cari
                  </button>
                </div>
              </div>
              <div class="col-12">
                <hr>
              </div>
              <div class="col-12">
                <div class="table-responsive">
                  <table id="tabel-data" class="display table table-striped" width="100%">
                    <thead>
                      <tr>
                        <th style="vertical-align: middle;">No.Rujukan</th>
                        <th style="vertical-align: middle;">Pasien</th>
                        <th style="vertical-align: middle;">Poli & Diagnosa</th>
                        <th style="vertical-align: middle;">Tanggal Pembuatan</th>
                        <th style="vertical-align: middle;">Tanggal Pulang</th>
                        <th style="vertical-align: middle; text-align: center;">
                          <i class="icon-grid"></i>
                        </th>
                      </tr>
                    </thead>
                    <tbody id="body-tabel-data"></tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- History Modal -->
  <div class="modal" id="history-modal">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div id="header-modal" class="modal-header" style="background-color: #31CE36;color: #fff;">
          <h4 class="modal-title" id="modal-title">Riwayat Pasien [Nama Pasien]</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true" class="text-white">×</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="watermarked" data-watermark="RSIGM Sultan Agung • {{auth()->user()->nama_dokter_bpjs ?? "Nama Dokter Belum Diatur"}} • {{date("d F Y")}}">
            <iframe src="" id="icare-iframe"
              frameborder="0" width="100%" style="height: 75vh;" id="riwayat-pasien"></iframe>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@push('javascript')
  <!-- javascript body here -->
  <script type="text/javascript">
    $(document).ready(function () {
      $('#btn-cari').on('click', function(){
        $('#overlay').show();
        $.ajax({
          type: "ajax",
          method: 'GET',
          url: "{{ action('BpjsVclaimController@dataApi') }}",
          data: {
            'awal' : $('#tanggal_awal').val(),
            'akhir' : $('#tanggal_akhir').val(),
            'filter' : $('#filter').val()
          },
          success: function (response) {
            $('#overlay').hide();
            $('#body-tabel-data').html(response);
          },
          error: function (jqXHR, textStatus, errorThrown) {
            console.log(textStatus, errorThrown);
            $('#overlay').hide();
          }
        });
      });

      $('#tabel-data').on('click', '#btn-hapus', function () {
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
          if (Delete) {
            $('#overlay').show();
            $.ajax({
              url: "{{ url('/bpjsService/deleteSepPeserta') }}",
              data: {
                'log_pendaftaran_id': 0,
                'no_sep': $(this).data('id')
              },
              type: "get",
              success: function (response) {
                $('#overlay').hide();
              },
              error: function (jqXHR, textStatus, errorThrown) {
                console.log(textStatus, errorThrown);
                $('#overlay').hide();
              }
            });
          } else {
            swal.close();
          }
        });
      });

      $('#tabel-data').on('click', '#btn-cetak', function () {
        let url = "{{ url('/bpjsService/printSep/') }}/" + $(this).data('id');
        window.open(url, '_blank');
      });

      $('#tabel-data').on('click', '#btn-icare', function () {
        $('#overlay').show();
        $('#icare-iframe').attr("src", "")
        $.ajax({
          url: "{{action('ICareController@getBPJSUrl')}}",
          type: 'GET',
          data: {
            no_kartu : $(this).data('no-kartu')
          },
          success: (res) => {
            if (res.code != 200) {
              return swal({
                title: "Gagal membuka I-Care",
                text: res.message,
                icon: 'error'
              })
            }
            $('#icare-iframe').attr("src", res.data.url)
            $('#modal-title').text(`History Pasien ${$(this).data('nama-pasien')}`)
            $('#history-modal').modal('show')
          },
          error: (err) => {
            console.log(err);
          },
          complete: () => $('#overlay').hide()
        });
      });
    });
  </script>
@endpush
