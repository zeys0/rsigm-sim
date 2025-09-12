<style>
  .nav-tabs .nav-item.show .nav-link, .nav-tabs .nav-link.active {
    color: #ffffff;
    background-color: #2e81ea;
    border-color: #dee2e6 #dee2e6 #fff;
    font-weight: bold;
  }
</style>

@for ($i = 0; $i < 2; $i++)
  <div class="col-12">
    <div class="card" style="box-shadow: 1px 1px 3px 0px rgba(69, 65, 78, .5); border: solid 1px #eaebef;">
      <div class="card-body">
        <div class="d-flex justify-content-end">
          <button type="button" class="btn btn-xs btn-warning mr-2" title="Edit">
            <i class="fas fa-edit"></i>
          </button>
          <button type="button" class="btn btn-xs btn-danger" title="Delete">
            <i class="fas fa-trash-alt"></i>
          </button>
        </div>
        <div class="alert alert-info mt-2" role="alert">
          <div class="row">
            <div class="col-auto mr-auto">
              <span>
                <strong>
                  <i class="fas fa-check-circle text-info mr-2" style="font-size: 20px;"></i>Dokumen telah diverifikasi oleh Dr. Nama Dokter pada 02 Agustus 2025, 17:00
                </strong>
              </span>
            </div>
          </div>
        </div>
        <table style="width: 100%;">
          <tr>
            <td style="width: 250px; font-weight: bold;">Tanggal dan Jam</td>
            <td style="width: 020px; text-align: center; font-weight: bold;">:</td>
            <td>02 Agustus 2025, 17:00</td>
          </tr>
          <tr>
            <td style="width: 250px; font-weight: bold;">Profesional Pemberi Asuhan</td>
            <td style="width: 020px; text-align: center; font-weight: bold;">:</td>
            <td>Nama Nakes Ybs</td>
          </tr>
        </table>
        <div class="collapse" id="detailCollapse{{ $i }}">
          <table style="width: 100%;">
            <tr>
              <td style="width: 250px; font-weight: bold;">Subjective</td>
              <td style="width: 020px; text-align: center; font-weight: bold;">:</td>
              <td>02 Agustus 2025, 17:00</td>
            </tr>
            <tr>
              <td style="width: 250px; font-weight: bold;">Objective</td>
              <td style="width: 020px; text-align: center; font-weight: bold;">:</td>
              <td>Nama Nakes Ybs</td>
            </tr>
            <tr>
              <td style="width: 250px; font-weight: bold;">Diagnosa Primer</td>
              <td style="width: 020px; text-align: center; font-weight: bold;">:</td>
              <td>Nama Nakes Ybs</td>
            </tr>
            <tr>
              <td style="width: 250px; font-weight: bold;">Diagnosa Sekunder</td>
              <td style="width: 020px; text-align: center; font-weight: bold;">:</td>
              <td>Nama Nakes Ybs</td>
            </tr>
            <tr>
              <td style="width: 250px; font-weight: bold;">Planning</td>
              <td style="width: 020px; text-align: center; font-weight: bold;">:</td>
              <td>Nama Nakes Ybs</td>
            </tr>
            <tr>
              <td style="width: 250px; font-weight: bold;">Intruksi PPA Termasuk Pasca Tindakan</td>
              <td style="width: 020px; text-align: center; font-weight: bold;">:</td>
              <td>Nama Nakes Ybs</td>
            </tr>
            <tr>
              <td style="width: 250px; font-weight: bold;">Ditulis oleh</td>
              <td style="width: 020px; text-align: center; font-weight: bold;">:</td>
              <td>Nama Nakes Ybs</td>
            </tr>
          </table>
          <hr>
          <div class="col-12 d-flex justify-content-between mb-4 p-0">
            <button type="button" id="cppt_dsc" data-name="cppt_dsc" data-id="18366" data-pendaftaran="70089" class="btn btn-default btn-border"
              onclick="window.open(`/pdf/cpptDsc/70089/cppt_dsc`, '_blank')">
              Cetak CPPT
            </button>

            <button type="button" id="cppt_dsc" data-name="cppt_dsc" data-id="18366" data-pendaftaran="70089" class="btn btn-info"
              onclick="alert(`Fitur ini sedang dalam pengembangan.`)">
              Verifikasi DPJP
            </button>
          </div>

        </div>
        <div class="d-flex justify-content-end">
          <button class="btn btn-link p-0" type="button" data-bs-toggle="collapse" data-bs-target="#detailCollapse{{ $i }}" aria-expanded="false" aria-controls="detailCollapse{{ $i }}">
          <span class="toggle-text">
            Detail <i class="fas fa-arrow-down ml-2"></i>
          </span>
          <script>
            document.addEventListener('DOMContentLoaded', function () {
              document.querySelectorAll('[data-bs-toggle="collapse"]').forEach(function(btn) {
                var target = document.querySelector(btn.getAttribute('data-bs-target'));
                var icon = btn.querySelector('i');
                btn.addEventListener('click', function() {
                  setTimeout(function() {
                    if (target.classList.contains('show')) {
                      icon.classList.remove('fa-arrow-down');
                      icon.classList.add('fa-arrow-up');
                    } else {
                      icon.classList.remove('fa-arrow-up');
                      icon.classList.add('fa-arrow-down');
                    }
                  }, 350); // match Bootstrap collapse transition
                });
              });
            });
          </script>
        </button>
        </div>
      </div>
    </div>
  </div>
@endfor
<!-- Button trigger modal -->
<div class="col-12 mb-4">
  <button type="button" class="btn btn-primary btn-border" data-toggle="modal" data-target="#cpptModal">
    Tambah CPPT
  </button>
</div>

<!-- Modal -->
<div class="modal fade" id="cpptModal" tabindex="-1" role="dialog" aria-labelledby="cpptModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">

      <!-- Header -->
      <div class="modal-header card-success">
        <h3 class="modal-title" id="cpptModalLabel">Tambah CPPT</h3>
        <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <!-- Body -->
      <div class="modal-body p-4">
        <form id="formCppt">
          <!-- Tabs -->
          <ul class="nav nav-tabs" id="cpptTab" role="tablist" style="border-bottom: none;">
            <li class="nav-item">
              <a class="nav-link active" id="pasien-tab" data-toggle="tab" href="#pasien" role="tab">SOAP DPJP</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" id="diagnosa-tab" data-toggle="tab" href="#diagnosa" role="tab">SOAP Perawat</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" id="terapi-tab" data-toggle="tab" href="#terapi" role="tab">ADIME Nutrisionis</a>
            </li>
          </ul>

          <!-- Tab Content -->
          <div class="tab-content py-4" id="cpptTabContent" style="border: 1px solid #dee2e6;">
            <div class="tab-pane fade show active" id="pasien" role="tabpanel" aria-labelledby="pasien-tab">
              @include('components.forms.form_cppt_dpjp', ['detail' => $detail ?? null])
            </div>
            <div class="tab-pane fade" id="diagnosa" role="tabpanel" aria-labelledby="diagnosa-tab">
              @include('components.forms.form_cppt_perawat', ['detail' => $detail ?? null])
            </div>
            <div class="tab-pane fade" id="terapi" role="tabpanel" aria-labelledby="terapi-tab">
              @include('components.forms.form_cppt_nutrisionis', ['detail' => $detail ?? null])
            </div>
          </div>
        </form>
      </div>

      <!-- Footer -->
      <div class="modal-footer px-4">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        <button type="submit" form="formCppt" class="btn btn-primary">Simpan CPPT</button>
      </div>
    </div>
  </div>
</div>



@push('javascript')
<!-- Pastikan Bootstrap JS sudah dimuat -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@endpush
