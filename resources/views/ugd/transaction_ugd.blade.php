@extends('layouts.master')

@section('css')
  <!-- code css here -->
  <style type="text/css">
    div.dataTables_wrapper div.dataTables_filter input {
      height: 18px !important;
    }

    .modal .modal-content .modal-body {
      padding: 15px;
    }

    .form-group {
      margin-bottom: 0.5rem;
    }

    .col-form-label {
     padding-top:     5px; 
     padding-bottom:  5px; 
    }

    .m-tabs-line .m-tabs__item {
      margin-right: 15px;
      margin-bottom: -1px;
    }

    .input-group-text {
      padding: .5rem 1rem;
    }

    .m-section {
     margin: 0px; 
    }

    .m-radio, .m-checkbox {
      margin-bottom: 5px;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
      top: 15px;
      right: 0px;
    }

    @media (min-width: 992px) {
      .modal-lg {
        max-width: 1100px;
      }
    }
  </style>
  <script src="https://cdn.jsdelivr.net/npm/signature_pad@2.3.2/dist/signature_pad.min.js"></script>
@endsection

@section('body')
  <!-- code body here -->
  <div class="animated fadeIn">
    <div class="row">
      <div class="col-md-12">
        <div class="m-portlet m-portlet--mobile">
          <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
              <div class="m-portlet__head-title">
                <h3 class="m-portlet__head-text card-title">Poli UGD
                  <small>Transaksi poli spesialist</small>
                </h3>
              </div>
            </div>
            <div class="m-portlet__head-tools">
              <ul class="m-portlet__nav">
                <li class="m-portlet__nav-item">
                  <a href="javascript:void(0);" class="m-portlet__nav-link btn btn-sm btn-secondary m-btn m-btn--pill btn-sm btn-refersh">
                    <i class="flaticon-refresh"></i> Refresh
                  </a>
                </li>
              </ul>
            </div>
          </div>
            <div class="m-portlet__body">
              <div class="row">
                <div class="col-lg-4  float-left">
                  <div class="form-group row">
                    <label class="col-sm-12 col-form-label">Tanggal Pendaftaran</label>
                    <div class="col-sm-12">
                      <div class="input-group input-group-sm">
                        <input type="text" name="tgl_trn_awal" value="{{ date('d-m-Y') }}" placeholder="Periode Awal" id="tgl_trn_awal" class="form-control form-control-sm tanggal" autocomplete="off">
                        <div class="input-group-append">
                          <span class="input-group-text" id="basic-addon2">S/D</span>
                        </div>
                        <input type="text" name="tgl_trn_akhir" value="{{ date('d-m-Y') }}" placeholder="Periode Akhir" id="tgl_trn_akhir" class="form-control form-control-sm tanggal" autocomplete="off">
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-lg-8 float-right">
                  <button type="button" id="btn-add" class="btn m-btn--pill btn-success m-btn--wide btn-sm float-right" style="min-width: 50px;">Add 
                    <i class="fa fa-plus-circle"></i>
                  </button>
                </div>
              </div>
              <!--begin: Datatable -->
              <div class="table-responsive">
                <table id="table-data" class="table table-sm table-striped- table-bordered table-hover table-checkable dataTable">
                  <thead>
                    <tr>
                      <th style="text-align: center;">Detail</th>
                      <th style="text-align: center;">No. RM</th>
                      <th style="text-align: center;">Nama Pasien</th>
                      <th style="text-align: center;">Tanggal kunjungan</th>
                      <th style="text-align: center;">Rujukan</th>
                      <th style="text-align: center;">Tipe</th>
                      <th style="text-align: center;">Poli Dept</th>
                      <th style="text-align: center;">Dokter</th>
                      <th style="text-align: center;">Status</th>
                    </tr>
                  </thead>
                  <tbody></tbody>
                </table> 
              </div>
              <!--end: Datatable -->
            </div>
        </div>
      </div>
      <!--/.col-->
    </div>
  </div>

  <div class="modal" id="modal-transaction">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Assesment UGD Gawat Gigi dan Mulut</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-md-12 col-12">
              <div class="form-group row">
                <label class="col-md-2 col-4 col-form-label">Dokter UGD</label>
                <div class="col-md-4 col-8">
                  <select id="id_dokter" name="id_dokter" class="form-control-sm select2" style="width: 100%">
                  </select>
                </div>
              </div>
              <div class="form-group row">
                <label class="col-md-2 col-4 col-form-label">Tanggal</label>
                <div class="col-md-4 col-8">
                  <div class="input-group date">
                    <input type="text" class="form-control form-control-sm m-input tanggal" value="{{ date('d-m-Y') }}" readonly placeholder="Tanggal"/>
                    <div class="input-group-append">
                      <span class="input-group-text">
                        <i class="la la-calendar-check-o"></i>
                      </span>
                    </div>
                  </div>
                </div>
              </div>
              <div class="form-group m-form__group row">
                <label class="col-md-2 col-4 col-form-label">Pukul</label>
                <div class="col-md-4 col-8">
                  <div class="input-group timepicker">
                    <input class="form-control form-control-sm m-input pukul" value="{{ date('H:i:s') }}" readonly placeholder="Pukul" type="text" />
                    <div class="input-group-append">
                      <span class="input-group-text">
                        <i class="la la-clock-o"></i>
                      </span>
                    </div>
                  </div>
                </div>
              </div>

              <ul class="nav nav-tabs  m-tabs-line m-tabs-line--2x m-tabs-line--success" role="tablist">
                      <li class="nav-item m-tabs__item">
                        <a class="nav-link m-tabs__link active" data-toggle="tab" href="#m_tabs_6_1" role="tab"><b>1.</b> Identitas</a>
                      </li>
                      <li class="nav-item m-tabs__item">
                        <a class="nav-link m-tabs__link" data-toggle="tab" href="#m_tabs_6_2" role="tab"><b>2.</b> Keluhan Utama</a>
                      </li>
                      <li class="nav-item m-tabs__item">
                        <a class="nav-link m-tabs__link" data-toggle="tab" href="#m_tabs_6_3" role="tab"><b>3.</b> Riwayat Penyakit</a>
                      </li>
                      <li class="nav-item m-tabs__item">
                        <a class="nav-link m-tabs__link" data-toggle="tab" href="#m_tabs_6_4" role="tab"><b>4.</b> Pemeriksaan</a>
                      </li>
                      <li class="nav-item m-tabs__item">
                        <a class="nav-link m-tabs__link" data-toggle="tab" href="#m_tabs_6_5" role="tab"><b>5.</b> Skala Nyeri</a>
                      </li>
                      <li class="nav-item m-tabs__item">
                        <a class="nav-link m-tabs__link" data-toggle="tab" href="#m_tabs_6_6" role="tab"><b>6.</b> Skala Psikologi</a>
                      </li>
                      <li class="nav-item m-tabs__item">
                        <a class="nav-link m-tabs__link" data-toggle="tab" href="#m_tabs_6_7" role="tab"><b>7.</b> Resiko Jatuh</a>
                      </li>
                      <li class="nav-item m-tabs__item">
                        <a class="nav-link m-tabs__link" data-toggle="tab" href="#m_tabs_6_8" role="tab"><b>8.</b> Status Lokalis</a>
                      </li>
                      <li class="nav-item m-tabs__item">
                        <a class="nav-link m-tabs__link" data-toggle="tab" href="#m_tabs_6_9" role="tab"><b>9.</b> Evaluasi</a>
                      </li>
                    </ul>
                    <div class="tab-content">
                      <div class="tab-pane active" id="m_tabs_6_1" role="tabpanel" style="min-height: 200px;">
                        <div class="row">
                          <div class="col-md-6 col-12">
                            <div class="form-group row">
                              <label for="example-text-input" class="col-md-4 col-12 col-form-label">Nama Pasien</label>
                              <div class="col-md-8 col-12">
                                <!-- <input class="form-control form-control-sm m-input" type="text" value="" placeholder="Nama Pasien"> -->
                                <select id="id_pasien" name="id_pasien" class="form-control-sm select2" style="width: 100%">
                                </select>
                              </div>
                            </div>
                            <div class="form-group row">
                              <label for="example-text-input" class="col-md-4 col-12 col-form-label">Alamat Pasien</label>
                              <div class="col-md-8 col-12">
                                <textarea class="form-control form-control-sm m-input" rows="6" placeholder="Alamat Pasien" style="height: 105px;"></textarea>
                              </div>
                            </div>
                            <div class="form-group row">
                              <label for="example-text-input" class="col-md-4 col-12 col-form-label">Nomor RM</label>
                              <div class="col-md-8 col-12">
                                <input class="form-control form-control-sm m-input" type="text" value="" placeholder="Nomor RM">
                              </div>
                            </div>
                          </div>
                          <div class="col-md-6 col-12">
                            <div class="form-group row">
                              <label for="example-text-input" class="col-md-4 col-12 col-form-label">Pangkat / Gol</label>
                              <div class="col-md-8 col-12">
                                <input class="form-control form-control-sm m-input" type="text" value="" placeholder="Pangkat / Gol">
                              </div>
                            </div>
                            <div class="form-group row">
                              <label for="example-text-input" class="col-md-4 col-12 col-form-label">Pekerjaan</label>
                              <div class="col-md-8 col-12">
                                <input class="form-control form-control-sm m-input" type="text" value="" placeholder="Pekerjaan">
                              </div>
                            </div>
                            <div class="form-group row">
                              <label for="example-text-input" class="col-md-4 col-12 col-form-label">Agama</label>
                              <div class="col-md-8 col-12">
                                <input class="form-control form-control-sm m-input" type="text" value="" placeholder="Agama">
                              </div>
                            </div>
                            <div class="form-group row">
                              <label for="example-text-input" class="col-md-4 col-12 col-form-label">Tanggal Lahir</label>
                              <div class="col-md-8 col-12">
                                <input class="form-control form-control-sm m-input" type="text" value="" placeholder="Tanggal Lahir">
                              </div>
                            </div>
                            <div class="form-group row">
                              <label for="example-text-input" class="col-md-4 col-12 col-form-label">Jenis Kelamin</label>
                              <div class="col-md-8 col-12">
                                <div class="m-radio-inline">
                                  <label class="m-radio">
                                    <input type="radio" name="example_3" value="1"> Laki-laki
                                    <span></span>
                                  </label>
                                  <label class="m-radio">
                                    <input type="radio" name="example_3" value="2"> Perempuan
                                    <span></span>
                                  </label>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="tab-pane" id="m_tabs_6_2" role="tabpanel" style="min-height: 200px;">
                        <div class="row">
                          <div class="col-md-12 col-12">
                            <div class="form-group row">
                              <label for="example-text-input" class="col-md-2 col-12 col-form-label">Keluhan Utama</label>
                              <div class="col-md-10 col-12">
                                <textarea class="form-control form-control-sm m-input" rows="20" placeholder="Keluhan Utama" style="height: 105px;"></textarea>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="tab-pane" id="m_tabs_6_3" role="tabpanel" style="min-height: 200px;">
                        <div class="row">
                          <div class="col-md-12 col-12">
                            <div class="form-group row">
                              <label for="example-text-input" class="col-md-2 col-12 col-form-label">Riwayat Penyakit</label>
                              <div class="col-md-10 col-12">
                                <div class="m-checkbox-list">
                                  <label class="m-checkbox">
                                    <input type="checkbox" checked="checked"> Tidak Ada
                                    <span></span>
                                  </label>
                                  <label class="m-checkbox">
                                    <input type="checkbox"> Hipertensi
                                    <span></span>
                                  </label>
                                  <label class="m-checkbox">
                                    <input type="checkbox"> Jantung
                                    <span></span>
                                  </label>
                                  <label class="m-checkbox">
                                    <input type="checkbox"> Paru-paru
                                    <span></span>
                                  </label>
                                  <label class="m-checkbox">
                                    <input type="checkbox"> Ginjal
                                    <span></span>
                                  </label>
                                  <label class="m-checkbox">
                                    <input type="checkbox"> Lainnya
                                    <span></span>
                                  </label>
                                  <input class="form-control form-control-sm m-input" type="text" value="" placeholder="Lainnya">
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="tab-pane" id="m_tabs_6_4" role="tabpanel" style="min-height: 200px;">
                        <div class="row">
                          <div class="col-md-12 col-12">
                            <div class="m-portlet m-portlet--tab">
                              <div class="m-portlet__head">
                                <div class="m-portlet__head-caption">
                                  <div class="m-portlet__head-title">
                                    <span class="m-portlet__head-icon m--hide">
                                      <i class="la la-gear"></i>
                                    </span>
                                    <h3 class="m-portlet__head-text">
                                      UMUM
                                    </h3>
                                  </div>
                                </div>
                              </div>
                              <div class="m-portlet__body">
                                <div class="m-section">
                                  <div class="row">
                                    <div class="col-md-4 col-12 float-left">
                                      <div class="form-group row">
                                        <span style="font-weight: bold; padding-left: 14px;">TRIAGE I - EMEREGENCY</span>
                                      </div>
                                      <div class="form-group row">
                                        <label for="example-text-input" class="col-md-2 col-12 col-form-label">Tensi</label>
                                        <div class="col-md-10 col-12">
                                          <div class="input-group form-control-sm">
                                            <input type="text" class="form-control form-control-sm m-input" placeholder="Tensi" aria-describedby="basic-addon2">
                                            <div class="input-group-append">
                                              <span class="input-group-text" id="basic-addon2" style="width: 80px;">mmgh</span>
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                      <div class="form-group row">
                                        <label for="example-text-input" class="col-md-2 col-12 col-form-label">Nadi</label>
                                        <div class="col-md-10 col-12">
                                          <div class="input-group form-control-sm">
                                            <input type="text" class="form-control form-control-sm m-input" placeholder="Nadi" aria-describedby="basic-addon2">
                                            <div class="input-group-append">
                                              <span class="input-group-text" id="basic-addon2" style="width: 80px;">x/mnt</span>
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                      <div class="form-group row">
                                        <label for="example-text-input" class="col-md-2 col-12 col-form-label">RR</label>
                                        <div class="col-md-10 col-12">
                                          <div class="input-group form-control-sm">
                                            <input type="text" class="form-control form-control-sm m-input" placeholder="RR" aria-describedby="basic-addon2">
                                            <div class="input-group-append">
                                              <span class="input-group-text" id="basic-addon2" style="width: 80px;">x/mnt</span>
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                      <div class="form-group row">
                                        <label for="example-text-input" class="col-md-2 col-12 col-form-label">Suhu</label>
                                        <div class="col-md-10 col-12">
                                          <div class="input-group form-control-sm">
                                            <input type="text" class="form-control form-control-sm m-input" placeholder="Suhu" aria-describedby="basic-addon2">
                                            <div class="input-group-append">
                                              <span class="input-group-text" id="basic-addon2" style="width: 80px;">&#176C</span>
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                    </div>
                                    <div class="col-md-4 col-12 float-left">
                                      <div class="form-group row">
                                        <span style="font-weight: bold; padding-left: 14px;">TRIAGE II - URGENTS</span>
                                      </div>
                                      <div class="form-group row">
                                        <label for="example-text-input" class="col-md-2 col-12 col-form-label">Tensi</label>
                                        <div class="col-md-10 col-12">
                                          <div class="input-group form-control-sm">
                                            <input type="text" class="form-control form-control-sm m-input" placeholder="Tensi" aria-describedby="basic-addon2">
                                            <div class="input-group-append">
                                              <span class="input-group-text" id="basic-addon2" style="width: 80px;">mmgh</span>
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                      <div class="form-group row">
                                        <label for="example-text-input" class="col-md-2 col-12 col-form-label">Nadi</label>
                                        <div class="col-md-10 col-12">
                                          <div class="input-group form-control-sm">
                                            <input type="text" class="form-control form-control-sm m-input" placeholder="Nadi" aria-describedby="basic-addon2">
                                            <div class="input-group-append">
                                              <span class="input-group-text" id="basic-addon2" style="width: 80px;">x/mnt</span>
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                      <div class="form-group row">
                                        <label for="example-text-input" class="col-md-2 col-12 col-form-label">RR</label>
                                        <div class="col-md-10 col-12">
                                          <div class="input-group form-control-sm">
                                            <input type="text" class="form-control form-control-sm m-input" placeholder="RR" aria-describedby="basic-addon2">
                                            <div class="input-group-append">
                                              <span class="input-group-text" id="basic-addon2" style="width: 80px;">x/mnt</span>
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                      <div class="form-group row">
                                        <label for="example-text-input" class="col-md-2 col-12 col-form-label">Suhu</label>
                                        <div class="col-md-10 col-12">
                                          <div class="input-group form-control-sm">
                                            <input type="text" class="form-control form-control-sm m-input" placeholder="Suhu" aria-describedby="basic-addon2">
                                            <div class="input-group-append">
                                              <span class="input-group-text" id="basic-addon2" style="width: 80px;">&#176C</span>
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                    </div>
                                    <div class="col-md-4 col-12 float-left">
                                      <div class="form-group row">
                                        <span style="font-weight: bold; padding-left: 14px;">TRIAGE III - ROUTINE CARE</span>
                                      </div>
                                      <div class="form-group row">
                                        <label for="example-text-input" class="col-md-2 col-12 col-form-label">Tensi</label>
                                        <div class="col-md-10 col-12">
                                          <div class="input-group form-control-sm">
                                            <input type="text" class="form-control form-control-sm m-input" placeholder="Tensi" aria-describedby="basic-addon2">
                                            <div class="input-group-append">
                                              <span class="input-group-text" id="basic-addon2" style="width: 80px;">mmgh</span>
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                      <div class="form-group row">
                                        <label for="example-text-input" class="col-md-2 col-12 col-form-label">Nadi</label>
                                        <div class="col-md-10 col-12">
                                          <div class="input-group form-control-sm">
                                            <input type="text" class="form-control form-control-sm m-input" placeholder="Nadi" aria-describedby="basic-addon2">
                                            <div class="input-group-append">
                                              <span class="input-group-text" id="basic-addon2" style="width: 80px;">x/mnt</span>
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                      <div class="form-group row">
                                        <label for="example-text-input" class="col-md-2 col-12 col-form-label">RR</label>
                                        <div class="col-md-10 col-12">
                                          <div class="input-group form-control-sm">
                                            <input type="text" class="form-control form-control-sm m-input" placeholder="RR" aria-describedby="basic-addon2">
                                            <div class="input-group-append">
                                              <span class="input-group-text" id="basic-addon2" style="width: 80px;">x/mnt</span>
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                      <div class="form-group row">
                                        <label for="example-text-input" class="col-md-2 col-12 col-form-label">Suhu</label>
                                        <div class="col-md-10 col-12">
                                          <div class="input-group form-control-sm">
                                            <input type="text" class="form-control form-control-sm m-input" placeholder="Suhu" aria-describedby="basic-addon2">
                                            <div class="input-group-append">
                                              <span class="input-group-text" id="basic-addon2" style="width: 80px;">&#176C</span>
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>

                            <!-- Extra Oral -->
                            <div class="m-portlet m-portlet--tab">
                              <div class="m-portlet__head">
                                <div class="m-portlet__head-caption">
                                  <div class="m-portlet__head-title">
                                    <span class="m-portlet__head-icon m--hide">
                                      <i class="la la-gear"></i>
                                    </span>
                                    <h3 class="m-portlet__head-text">
                                      EXTRA ORAL
                                    </h3>
                                  </div>
                                </div>
                              </div>
                              <div class="m-portlet__body">
                                <div class="m-section">
                                  <div class="row">
                                    <div class="col-md-4 col-12 float-left">
                                      <div class="form-group row">
                                        <span style="font-weight: bold; padding-left: 14px;">TRIAGE I - EMEREGENCY</span>
                                      </div>
                                      <div class="m-checkbox-list">
                                        <label class="m-checkbox">
                                          <input type="checkbox"> Laserasih fasial
                                          <span></span>
                                        </label>
                                        <label class="m-checkbox">
                                          <input type="checkbox"> Pembengkakan
                                          <span></span>
                                        </label>
                                        <label class="m-checkbox">
                                          <input type="checkbox"> Pendarahan
                                          <span></span>
                                        </label>
                                        <label class="m-checkbox">
                                          <input type="checkbox"> Trimus >1 jari
                                          <span></span>
                                        </label>
                                      </div>
                                    </div>
                                    <div class="col-md-4 col-12 float-left">
                                      <div class="form-group row">
                                        <span style="font-weight: bold; padding-left: 14px;">TRIAGE II - URGENTS</span>
                                      </div>
                                      <div class="m-checkbox-list">
                                        <label class="m-checkbox">
                                          <input type="checkbox"> Laserasih fasial
                                          <span></span>
                                        </label>
                                        <label class="m-checkbox">
                                          <input type="checkbox"> Pembengkakan
                                          <span></span>
                                        </label>
                                      </div>
                                    </div>
                                    <div class="col-md-4 col-12 float-left">
                                      <div class="form-group row">
                                        <span style="font-weight: bold; padding-left: 14px;">TRIAGE III - ROUTINE CARE</span>
                                      </div>
                                      <div class="m-checkbox-list">
                                        <label class="m-checkbox">
                                          <input type="checkbox"> TAK
                                          <span></span>
                                        </label>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>

                            <!-- Intra Oral -->
                            <div class="m-portlet m-portlet--tab">
                              <div class="m-portlet__head">
                                <div class="m-portlet__head-caption">
                                  <div class="m-portlet__head-title">
                                    <span class="m-portlet__head-icon m--hide">
                                      <i class="la la-gear"></i>
                                    </span>
                                    <h3 class="m-portlet__head-text">
                                      INTRA ORAL
                                    </h3>
                                  </div>
                                </div>
                              </div>
                              <div class="m-portlet__body">
                                <div class="m-section">
                                  <div class="row">
                                    <div class="col-md-4 col-12 float-left">
                                      <div class="form-group row">
                                        <span style="font-weight: bold; padding-left: 14px;">TRIAGE I - EMEREGENCY</span>
                                      </div>
                                      <div class="m-checkbox-list">
                                        <label class="m-checkbox">
                                          <input type="checkbox"> Luxasi gigi
                                          <span></span>
                                        </label>
                                        <label class="m-checkbox">
                                          <input type="checkbox"> Pupil Terbuka
                                          <span></span>
                                        </label>
                                        <label class="m-checkbox">
                                          <input type="checkbox"> Pendarahan
                                          <span></span>
                                        </label>
                                        <label class="m-checkbox">
                                          <input type="checkbox"> Trimus >1 jari
                                          <span></span>
                                        </label>
                                        <label class="m-checkbox">
                                          <input type="checkbox"> Lain-lainnya
                                          <span></span>
                                        </label>
                                        <input class="form-control form-control-sm m-input" type="text" value="" placeholder="Lain-lainnya">
                                      </div>
                                    </div>
                                    <div class="col-md-4 col-12 float-left">
                                      <div class="form-group row">
                                        <span style="font-weight: bold; padding-left: 14px;">TRIAGE II - URGENTS</span>
                                      </div>
                                      <div class="m-checkbox-list">
                                        <label class="m-checkbox">
                                          <input type="checkbox"> Luxasi gigi
                                          <span></span>
                                        </label>
                                        <label class="m-checkbox">
                                          <input type="checkbox"> Pupil Terbuka
                                          <span></span>
                                        </label>
                                        <label class="m-checkbox">
                                          <input type="checkbox"> Pendarahan masiv pas eco
                                          <span></span>
                                        </label>
                                        <label class="m-checkbox">
                                          <input type="checkbox"> Trauma dental mayor
                                          <span></span>
                                        </label>
                                        <label class="m-checkbox">
                                          <input type="checkbox"> Lain-lainnya
                                          <span></span>
                                        </label>
                                        <input class="form-control form-control-sm m-input" type="text" value="" placeholder="Lain-lainnya">
                                      </div>
                                    </div>
                                    <div class="col-md-4 col-12 float-left">
                                      <div class="form-group row">
                                        <span style="font-weight: bold; padding-left: 14px;">TRIAGE III - ROUTINE CARE</span>
                                      </div>
                                      <div class="m-checkbox-list">
                                        <label class="m-checkbox">
                                          <input type="checkbox"> Karies dental dengan nyeri
                                          <span></span>
                                        </label>
                                        <label class="m-checkbox">
                                          <input type="checkbox"> Trauma dental minor
                                          <span></span>
                                        </label>
                                        <label class="m-checkbox">
                                          <input type="checkbox"> Pendarahan post exo
                                          <span></span>
                                        </label>
                                        <label class="m-checkbox">
                                          <input type="checkbox"> Lain-lainnya
                                          <span></span>
                                        </label>
                                        <input class="form-control form-control-sm m-input" type="text" value="" placeholder="Lain-lainnya">
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="tab-pane" id="m_tabs_6_5" role="tabpanel" style="min-height: 200px;">
                        <div class="row">
                          <div class="col-md-6 col-12">
                            <div class="form-group row">
                              <label for="example-text-input" class="col-md-5 col-12 col-form-label">Apakah Pasien Mengalami Nyeri</label>
                              <div class="col-md-7 col-12">
                                <div class="m-radio-inline">
                                  <label class="m-radio">
                                    <input type="radio" name="example_3" value="1"> Tidak
                                    <span></span>
                                  </label>
                                  <label class="m-radio">
                                    <input type="radio" name="example_3" value="2"> Ya
                                    <span></span>
                                  </label>
                                </div>
                              </div>
                            </div>
                            <div class="form-group row">
                              <label for="example-text-input" class="col-md-5 col-12 col-form-label">Tingkat Nyeri</label>
                              <div class="col-md-2 col-12">
                                <input class="form-control form-control-sm m-input" type="text" value="0">
                              </div>
                              <div class="col-md-5 col-12">
                                <input class="form-control form-control-sm m-input" type="text" value="Tidak Nyeri" placeholder="Tingkat Nyeri" readonly>
                              </div>
                            </div>
                            <div class="form-group row">
                              <label for="example-text-input" class="col-md-5 col-12 col-form-label">Lokasi</label>
                              <div class="col-md-7 col-12">
                                <input class="form-control form-control-sm m-input" type="text" value="" placeholder="Lokasi">
                              </div>
                            </div>
                            <div class="form-group row">
                              <label for="example-text-input" class="col-md-5 col-12 col-form-label">Durasi</label>
                              <div class="col-md-7 col-12">
                                <input class="form-control form-control-sm m-input" type="text" value="" placeholder="Durasi">
                              </div>
                            </div>
                            <div class="form-group row">
                              <label for="example-text-input" class="col-md-5 col-12 col-form-label">Frekuensi</label>
                              <div class="col-md-7 col-12">
                                <input class="form-control form-control-sm m-input" type="text" value="" placeholder="Frekuensi">
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="tab-pane" id="m_tabs_6_6" role="tabpanel" style="min-height: 200px;">
                        <div class="row">
                          <div class="col-md-12 col-12">
                            <div class="form-group row">
                              <label for="example-text-input" class="col-md-2 col-12 col-form-label">Skala Psikologi</label>
                              <div class="col-md-10 col-12">
                                <div class="m-checkbox-list">
                                  <label class="m-checkbox">
                                    <input type="checkbox"> Marah
                                    <span></span>
                                  </label>
                                  <label class="m-checkbox">
                                    <input type="checkbox"> Cemas
                                    <span></span>
                                  </label>
                                  <label class="m-checkbox">
                                    <input type="checkbox"> Gelisah
                                    <span></span>
                                  </label>
                                  <label class="m-checkbox">
                                    <input type="checkbox"> Takut
                                    <span></span>
                                  </label>
                                  <label class="m-checkbox">
                                    <input type="checkbox"> Tidak Masalah
                                    <span></span>
                                  </label>
                                  <label class="m-checkbox">
                                    <input type="checkbox"> Kecenderungan Bunuh Diri
                                    <span></span>
                                  </label>
                                  <label class="m-checkbox">
                                    <input type="checkbox"> Depresi
                                    <span></span>
                                  </label>
                                  <label class="m-checkbox">
                                    <input type="checkbox"> Lain-lainnya
                                    <span></span>
                                  </label>
                                  <input class="form-control form-control-sm m-input" type="text" value="" placeholder="Lain-lainnya">
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="tab-pane" id="m_tabs_6_7" role="tabpanel" style="min-height: 200px;">
                        <div class="row">
                          <div class="col-md-6 col-12">
                            <div class="form-group row">
                              <label for="example-text-input" class="col-md-4 col-12 col-form-label">Resiko Jatuh</label>
                              <div class="col-md-8 col-12">
                                <div class="m-radio-inline">
                                  <label class="m-radio">
                                    <input type="radio" name="example_3" value="1"> Rendah
                                    <span></span>
                                  </label>
                                  <label class="m-radio">
                                    <input type="radio" name="example_3" value="2"> Tinggi
                                    <span></span>
                                  </label>
                                </div>
                              </div>
                            </div>
                            <div class="form-group row">
                              <label for="example-text-input" class="col-md-4 col-12 col-form-label">Alergi</label>
                              <div class="col-md-8 col-12">
                                <textarea class="form-control form-control-sm m-input" rows="4" placeholder="Alergi"></textarea>
                              </div>
                            </div>
                            <div class="form-group row">
                              <label for="example-text-input" class="col-md-4 col-12 col-form-label">Tinggi Badan</label>
                              <div class="col-md-8 col-12">
                                <input class="form-control form-control-sm m-input" type="text" value="" placeholder="Tinggi Badan">
                              </div>
                            </div>
                            <div class="form-group row">
                              <label for="example-text-input" class="col-md-4 col-12 col-form-label">Berat Badan</label>
                              <div class="col-md-8 col-12">
                                <input class="form-control form-control-sm m-input" type="text" value="" placeholder="Berat Badan">
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="tab-pane" id="m_tabs_6_8" role="tabpanel" style="min-height: 200px;">
                        <div class="row">
                          <div class="col-md-12 col-12">
                            <center>
                              <div id="odontogram-awal" class="hasSVG">
                                <svg version="1.1" width="620px" height="280px">
                                  <g transform="scale(1.5)">
                                    <g transform="translate(385,150)">
                                      <polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">38</text>
                                    </g>
                                    <g transform="translate(360,150)">
                                      <polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">37</text>
                                    </g>
                                    <g transform="translate(335,150)">
                                      <polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">36</text>
                                    </g>
                                    <g transform="translate(310,150)">
                                      <polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">35</text>
                                    </g>
                                    <g transform="translate(285,150)">
                                      <polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">34</text>
                                    </g>
                                    <g transform="translate(260,150)">
                                      <polygon points="0,0 20,0 15,10 5,10" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="5,10 15,10 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="15,10 20,0 20,20 15,10" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="0,0 5,10 5,10 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">33</text>
                                    </g>
                                    <g transform="translate(235,150)">
                                      <polygon points="0,0 20,0 15,10 5,10" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="5,10 15,10 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="15,10 20,0 20,20 15,10" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="0,0 5,10 5,10 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">32</text>
                                    </g>
                                    <g transform="translate(210,150)">
                                      <polygon points="0,0 20,0 15,10 5,10" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="5,10 15,10 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="15,10 20,0 20,20 15,10" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="0,0 5,10 5,10 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">31</text>
                                    </g>
                                    <g transform="translate(310,100)">
                                      <polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">75</text>
                                    </g>
                                    <g transform="translate(285,100)">
                                      <polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">74</text>
                                    </g>
                                    <g transform="translate(260,100)">
                                      <polygon points="0,0 20,0 15,10 5,10" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="5,10 15,10 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="15,10 20,0 20,20 15,10" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="0,0 5,10 5,10 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">73</text>
                                    </g>
                                    <g transform="translate(235,100)">
                                      <polygon points="0,0 20,0 15,10 5,10" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="5,10 15,10 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="15,10 20,0 20,20 15,10" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="0,0 5,10 5,10 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">72</text>
                                    </g>
                                    <g transform="translate(210,100)">
                                      <polygon points="0,0 20,0 15,10 5,10" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="5,10 15,10 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="15,10 20,0 20,20 15,10" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="0,0 5,10 5,10 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">71</text>
                                    </g>
                                    <g transform="translate(310,50)">
                                      <polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">65</text>
                                    </g>
                                    <g transform="translate(285,50)">
                                      <polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">64</text>
                                    </g>
                                    <g transform="translate(260,50)">
                                      <polygon points="0,0 20,0 15,10 5,10" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="5,10 15,10 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="15,10 20,0 20,20 15,10" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <polygon points="0,0 5,10 5,10 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon>
                                      <text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">63</text></g><g transform="translate(235,50)"><polygon points="0,0 20,0 15,10 5,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,10 15,10 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,10 20,0 20,20 15,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,10 5,10 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">62</text></g><g transform="translate(210,50)"><polygon points="0,0 20,0 15,10 5,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,10 15,10 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,10 20,0 20,20 15,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,10 5,10 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">61</text></g><g transform="translate(385,7)"><polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">28</text></g><g transform="translate(360,7)"><polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">27</text></g><g transform="translate(335,7)"><polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">26</text></g><g transform="translate(310,7)"><polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">25</text></g><g transform="translate(285,7)"><polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">24</text></g><g transform="translate(260,7)"><polygon points="0,0 20,0 15,10 5,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,10 15,10 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,10 20,0 20,20 15,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,10 5,10 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">23</text></g><g transform="translate(235,7)"><polygon points="0,0 20,0 15,10 5,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,10 15,10 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,10 20,0 20,20 15,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,10 5,10 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">22</text></g><g transform="translate(210,7)"><polygon points="0,0 20,0 15,10 5,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,10 15,10 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,10 20,0 20,20 15,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,10 5,10 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">21</text></g><g transform="translate(175,150)"><polygon points="0,0 20,0 15,10 5,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,10 15,10 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,10 20,0 20,20 15,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,10 5,10 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">41</text></g><g transform="translate(150,150)"><polygon points="0,0 20,0 15,10 5,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,10 15,10 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,10 20,0 20,20 15,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,10 5,10 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">42</text></g><g transform="translate(125,150)"><polygon points="0,0 20,0 15,10 5,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,10 15,10 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,10 20,0 20,20 15,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,10 5,10 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">43</text></g><g transform="translate(100,150)"><polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">44</text></g><g transform="translate(75,150)"><polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">45</text></g><g transform="translate(50,150)"><polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">46</text></g><g transform="translate(25,150)"><polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">47</text></g><g transform="translate(0,150)"><polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">48</text></g><g transform="translate(175,100)"><polygon points="0,0 20,0 15,10 5,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,10 15,10 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,10 20,0 20,20 15,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,10 5,10 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">81</text></g><g transform="translate(150,100)"><polygon points="0,0 20,0 15,10 5,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,10 15,10 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,10 20,0 20,20 15,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,10 5,10 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">82</text></g><g transform="translate(125,100)"><polygon points="0,0 20,0 15,10 5,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,10 15,10 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,10 20,0 20,20 15,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,10 5,10 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">83</text></g><g transform="translate(100,100)"><polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">84</text></g><g transform="translate(75,100)"><polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">85</text></g><g transform="translate(175,50)"><polygon points="0,0 20,0 15,10 5,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,10 15,10 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,10 20,0 20,20 15,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,10 5,10 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">51</text></g><g transform="translate(150,50)"><polygon points="0,0 20,0 15,10 5,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,10 15,10 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,10 20,0 20,20 15,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,10 5,10 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">52</text></g><g transform="translate(125,50)"><polygon points="0,0 20,0 15,10 5,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,10 15,10 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,10 20,0 20,20 15,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,10 5,10 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">53</text></g><g transform="translate(100,50)"><polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">54</text></g><g transform="translate(75,50)"><polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">55</text></g><g transform="translate(175,7)"><polygon points="0,0 20,0 15,10 5,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,10 15,10 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,10 20,0 20,20 15,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,10 5,10 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">11</text></g><g transform="translate(150,7)"><polygon points="0,0 20,0 15,10 5,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,10 15,10 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,10 20,0 20,20 15,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,10 5,10 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">12</text></g><g transform="translate(125,7)"><polygon points="0,0 20,0 15,10 5,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,10 15,10 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,10 20,0 20,20 15,10" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,10 5,10 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">13</text></g><g transform="translate(100,7)"><polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">14</text></g><g transform="translate(75,7)"><polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">15</text></g><g transform="translate(50,7)"><polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">16</text></g><g transform="translate(25,7)"><polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">17</text></g><g transform="translate(0,7)"><polygon points="0,0 20,0 15,5 5,5" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,15 15,15 20,20 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="15,5 20,0 20,20 15,15" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="0,0 5,5 5,15 0,20" fill="white" stroke="black" stroke-width="0.5"></polygon><polygon points="5,5 15,5 15,15 5,15" fill="white" stroke="black" stroke-width="0.5"></polygon><text x="6" y="35" fill="black" stroke="black" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">18</text></g></g></svg></div>
                              <button type="button" class="btn btn-outline-primary m-btn--pill btn-sm btn-all-element">
                                Semua Elemen Gigi
                              </button>
                              <hr>
                            </center>
                          </div>
                          <div class="col-md-6 col-12">
                            <div class="form-group row">
                              <label for="example-text-input" class="col-md-12 col-12 col-form-label">Diagnosa</label>
                              <div class="col-md-12 col-12">
                                <textarea class="form-control form-control-sm m-input" rows="20" placeholder="Diagnosa" style="height: 105px;"></textarea>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-6 col-12">
                            <div class="form-group row">
                              <label for="example-text-input" class="col-md-12 col-12 col-form-label">Rencana Bekerja</label>
                              <div class="col-md-12 col-12">
                                <textarea class="form-control form-control-sm m-input" rows="20" placeholder="Rencana Bekerja" style="height: 105px;"></textarea>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="tab-pane" id="m_tabs_6_9" role="tabpanel" style="min-height: 200px;">
                        <div class="row">
                          <div class="col-md-12 col-12">
                            <div class="form-group row">
                              <label for="example-text-input" class="col-md-2 col-12 col-form-label">Hasil Pemeriksaan</label>
                              <div class="col-md-10 col-12">
                                <textarea class="form-control form-control-sm m-input" rows="20" placeholder="Hasil Pemeriksaan" style="height: 105px;"></textarea>
                              </div>
                            </div>
                            <center>
                              Tanda Tangan
                              <br>

                              <br>
                              (..................................)
                            </center>
                          </div>
                        </div>
                      </div>
                    </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          <button type="button" class="btn btn-success">Save</button>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('javascript')
  <!-- javascript body here -->
  <script type="text/javascript">
    $('.tanggal').datepicker({
      format : "dd-mm-yyyy",
      autoclose : true
    });

    $('.pukul').timepicker({
      format : 'HH:mm',
      defaultTime: 'value',
      use24hours: true
    });

    $('#id_dokter').select2({
      placeholder: {
        text: '-- Pilih Nama Dokter --'
      }
    });

    $(document).ready(function () {
      refresh_data();

      $('#btn-add').on('click', function () {
        $('#modal-transaction').modal('show');
      })
    });

    function refresh_data(){
      tabel = $('#table-data').DataTable({
        destroy:        true,
        paginate:       true,
        info:           true,
        sort:           true,
        processing:     true,
        // serverSide:     true,
        // order:          [[1, 'asc']],
        // ajax:           {
        //                   url: "data_hutang_bayar?awal="        + $('#tanggal_awal').val()    +
        //                                         "&akhir="       + $('#tanggal_akhir').val()   +
        //                                         "&cabang="      + $('#cabang').val()          +
        //                                         "&supplier="    + $('#supplier').val(),
        //                   method: 'GET',
        //                 },
        // columns:        [
        //                   { data: 'DT_RowIndex',                class: 'text-center', width: '40px',  orderable: false,  searchable: false },
        //                   { data: 'kode_bayar',                 class: 'text-center'  },
        //                   { data: 'tanggal_bayar',              class: 'text-center', render: function (data, type, row) {return create_tanggal_indo(data);}},
        //                   { data: 'cabang.nama_cabang'          },
        //                   { data: 'karyawan.nama_karyawan'      },
        //                   { data: 'supplier.nama_supplier'      },
        //                   { data: 'total',                      class: 'text-right',  render: $.fn.dataTable.render.number(",", ".", 0) }
        //                 ],
        // fnInitComplete: function(oSettings, json) {
        //                   var api = this.api();
        //                   $(api.column(6).footer()).html(numeral(parseInt(json.total_sum.bayar)+parseInt(json.total_sum.debit)).format());
        //                 }
      });
    }

    $('#id_pasien').select2({
      ajax: {
        url:        'get_data_pasien',
        dataType:   'json',
        delay:      500,
        data: function (params) {
          return {
            q: params.term, // search term
            page: 30
          };
        },
        processResults: function (data, params) {
          // parse the results into the format expected by Select2
          // since we are using custom formatting functions we do not need to
          // alter the remote JSON data, except to indicate that infinite
          // scrolling can be used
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

    function formatRepo (repo) {
      if (repo.loading) {
        return repo.text;
      }

      var $container = $(
        "<div class='select2-result-repository clearfix'>" +
          "<div class='select2-result-repository__meta'>" +
            "<div class='select2-result-repository__title' style='font-weight: bold;'></div>" +
            "<div class='select2-result-repository__statistics'>" +
              "<div class='select2-result-repository__address'><i class='fa fa-home'></i> </div>" +
              "<div class='select2-result-repository__birthday'><i class='fa fa-birthday-cake'></i> </div>" +
              "<div class='select2-result-repository__phone'><i class='fa fa-phone'></i> </div>" +
            "</div>" +
          "</div>" +
        "</div>"
      );

      $container.find(".select2-result-repository__title").text(repo.nm);
      $container.find(".select2-result-repository__address").append(repo.almt);
      $container.find(".select2-result-repository__birthday").append(repo.tgl_lhr);
      $container.find(".select2-result-repository__phone").append(repo.telp);

      return $container;
    }

    function formatRepoSelection (repo) {
      return repo.nm || repo.nm;
    }

    $('#id_dokter').select2({
      ajax: {
        url:        'get_data_dokter',
        dataType:   'json',
        delay:      500,
        data: function (params) {
          return {
            q: params.term, // search term
            page: 30
          };
        },
        processResults: function (data, params) {
          // parse the results into the format expected by Select2
          // since we are using custom formatting functions we do not need to
          // alter the remote JSON data, except to indicate that infinite
          // scrolling can be used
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
      templateResult: formatRepoDokter,
      templateSelection: formatRepoSelectionDokter
    });

    function formatRepoDokter (repo) {
      if (repo.loading) {
        return repo.text;
      }

      var $container = $(
        "<div class='select2-result-repository clearfix'>" +
          "<div class='select2-result-repository__meta'>" +
            "<div class='select2-result-repository__title' style='font-weight: bold;'></div>" +
          "</div>" +
        "</div>"
      );

      $container.find(".select2-result-repository__title").text(repo.nm);

      return $container;
    }

    function formatRepoSelectionDokter (repo) {
      return repo.nm || repo.nm;
    }
  </script>
@endsection