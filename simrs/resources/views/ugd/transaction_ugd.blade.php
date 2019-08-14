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

    @media (min-width: 992px) {
      .modal-lg {
        max-width: 1100px;
      }
    }
  </style>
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
                        <input type="text" name="tgl_trn_awal" value="01-08-2019" placeholder="Periode Awal" id="tgl_trn_awal" class="form-control form-control-sm calendar" autocomplete="off">
                        <div class="input-group-append">
                          <span class="input-group-text" id="basic-addon2">S/D</span>
                        </div>
                        <input type="text" name="tgl_trn_akhir" value="14-08-2019" placeholder="Periode Akhir" id="tgl_trn_akhir" class="form-control form-control-sm calendar" autocomplete="off">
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
                <label for="example-text-input" class="col-md-2 col-4 col-form-label">Dokter UGD</label>
                <div class="col-md-4 col-8">
                  <select id="id_peg" class="form-control-sm select2" style="width: 100%">
                    <?php 
                      foreach ($peg as $peg) {
                        echo '<option value="' . $peg->id . '">' . $peg->nm . '</option>';
                      }
                    ?>
                  </select>
                </div>
              </div>
              <div class="form-group row">
                <label for="example-text-input" class="col-md-2 col-4 col-form-label">Tanggal</label>
                <div class="col-md-4 col-8">
                  <input class="form-control form-control-sm m-input" type="text" value="" placeholder="Tanggal">
                </div>
              </div>
              <div class="form-group row">
                <label for="example-text-input" class="col-md-2 col-4 col-form-label">Pukul</label>
                <div class="col-md-4 col-8">
                  <input class="form-control form-control-sm m-input" type="text" value="" placeholder="Pukul">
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
                        <a class="nav-link m-tabs__link" data-toggle="tab" href="#m_tabs_6_7" role="tab"><b>7.</b> Status Lokalis</a>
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
                                <input class="form-control form-control-sm m-input" type="text" value="" placeholder="Nama Pasien">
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
                            <div class="form-group row">
                              <label for="example-text-input" class="col-md-2 col-12 col-form-label">-</label>
                              <div class="col-md-10 col-12">
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="tab-pane" id="m_tabs_6_5" role="tabpanel" style="min-height: 200px;">
                        <div class="row">
                          <div class="col-md-12 col-12">
                            <div class="form-group row">
                              <label for="example-text-input" class="col-md-2 col-12 col-form-label">-</label>
                              <div class="col-md-10 col-12">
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
                          <div class="col-md-12 col-12">
                            <div class="form-group row">
                              <label for="example-text-input" class="col-md-2 col-12 col-form-label">-</label>
                              <div class="col-md-10 col-12">

                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="tab-pane" id="m_tabs_6_8" role="tabpanel" style="min-height: 200px;">
                        <div class="row">
                          <div class="col-md-12 col-12">
                            <div class="form-group row">
                              <label for="example-text-input" class="col-md-2 col-12 col-form-label">-</label>
                              <div class="col-md-10 col-12">
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="tab-pane" id="m_tabs_6_9" role="tabpanel" style="min-height: 200px;">
                        <div class="row">
                          <div class="col-md-12 col-12">
                            <div class="form-group row">
                              <label for="example-text-input" class="col-md-2 col-12 col-form-label">-</label>
                              <div class="col-md-10 col-12">
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          <button type="button" class="btn btn-primary">Save</button>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('javascript')
  <!-- javascript body here -->
  <script type="text/javascript">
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
  </script>
@endsection