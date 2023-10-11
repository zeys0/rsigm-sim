@extends('layouts.master')

@section('css')
  <!-- code css here -->
  <style>
    /* .watermark {
      opacity: 0.5;
      position: absolute;
      transform: rotate(-45deg);
      overflow: hidden;
    }
    .watermark-text {
      transform: rotate(-45deg);

    } */

    .watermarked {
    position: relative;
    overflow: hidden;
    }

    .watermarked img {
    width: 100%;
    }

    .watermarked::before {
    position: absolute;
    top: -75%;
    left: -75%;
    
    display: block;
    width: 150%;
    height: 150%;
    
    transform: rotate(-45deg);
    content: attr(data-watermark);
    
    opacity: 0.7;
    line-height: 3em;
    letter-spacing: 2px;
    color: #000;
    }

    #header-modal {
      background-color: #31CE36;
      color: #fff;
    }

    .nav-pills.nav-secondary .nav-link.active {
      background: #28a745;
      border: 1px solid #28a745;
    }

    .form-check,
    .form-group {
      padding: 5px;
    }

    .form-inline label {
      display: -ms-flexbox;
      display: flex;
      -ms-flex-align: center;
      align-items: left;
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
          <h2 class="text-white pb-2 fw-bold">I-Care</h2>
        </div>
      </div>
    </div>
  </div>
  <div class="page-inner mt--5">
    <div class="row mt--2">
      <div class="col-md-12">
        <div class="card full-height">
          <div class="card-body">
            <div class="row d-flex">
              <div class="col-md-12">
                <div class="alert alert-primary" role="alert">
                  <i class="fas fa-info-circle mr-2"></i>
                  Silahkan tulis nama pasien pada field di bawah untuk mencari pasien untuk melihat riwayat FKTRL
                </div>
              </div>
            </div>
            <div class="row d-flex">
              <div class="col-md-5">
                <div class="form-group">
                  <label for="tanggal_awal">Nama Pasien</label>
                  <!-- <input type="text" class="form-control" name="pasien" id="pasien"
                    placeholder="Tulis Nama Pasien Disini"> -->
                    <select id="pasien_jenis_id" name="pasien_jenis_id" class="form-group input-full required select2" style="width: 100%;">
                       
                        <option value="TEKS">tes</option>
                        <option value="TEKS">tes</option>
                        <option value="TEKS">tes</option>
                        <option value="TEKS">tes</option>
                    </select>
                </div>
              </div>
            </div>
            <div class="row d-flex">
              <div class="col-md-3">
                <div class="form-group">
                  <button type="button" class="btn btn-success" id="search-button" data-toggle="modal"
                    data-target="#history-modal"><i class="fas fa-search"></i> Cari Pasien</button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Modal Konfirmasi -->
  <div class="modal" id="confirmation-modal">
    <div class="modal-dialog">
      <div class="modal-content">
        <div id="header-modal" class="modal-header">
          <h4 class="modal-title" id="modal-title">Konfirmasi Persetujuan Pasien</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true" class="text-white">×</span>
          </button>
        </div>
        <div class="modal-body">
          <h5><b>Saya sebagai Dokter Penanggung Jawab Pasien, telah:</b></h5>
          <ol>
            <li class="pl-1">Meminta persetujuan pasien dan pasien telah menyetujui untuk melihat riwayat pelayanan
              kesehatannya</li>
            <li class="pl-1">Bertanggung jawab sepenuhnya atas informasi yang saya dapatkan sesuai dengan UU No.27 Tahun
              2022 tentang PDP dan Kode Etik Kedokteran</li>
          </ol>
        </div>
        <div class="modal-footer">
          <button id="btn-simpan" type="button" class="btn btn-success" data-toggle="modal" data-target="#history-modal">
            Setuju
          </button>
          <button type="button" class="btn btn-outline-danger pull-left" data-dismiss="modal">
            Tidak Setuju
          </button>
        </div>
      </div>
    </div>
  </div>

<!-- Modal Halaman Riwayat Pasien -->
  <div class="modal" id="history-modal">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div id="header-modal" class="modal-header">
          <h4 class="modal-title" id="modal-title">Riwayat Pasien [Nama Pasien]</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true" class="text-white">×</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="watermarked" data-watermark="TEKS untuk nutupi tu wa ga">
              <iframe src="https://dvlp.bpjs-kesehatan.go.id/ihs/history?token=e6b610b4-2960-46a3-8420-de879756dce3 " frameborder="0" width="100%" style="height: 75vh;"
                id="riwayat-pasien"></iframe>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@push('javascript')
  <!-- javascript body here -->

  <script type="text/javascript">
    $(document).ready(function() {
        document.querySelectorAll('.watermarked').forEach(function (el) {
            el.dataset.watermark = (el.dataset.watermark + ' ').repeat(300);
        });
    });
  </script>
@endpush
