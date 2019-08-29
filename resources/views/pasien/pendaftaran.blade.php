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

    .m-wizard.m-wizard--2 .m-wizard__head {
      position: relative;
      margin: 2rem 0 2rem 0;
      padding: 0 5rem;
    }

    .m-form .m-form__actions {
      padding: 20px 20px;
    }

    .m-form .form-control-label.col-form-label, .m-form label.col-form-label {
      padding-top: 0.5rem;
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
                <h3 class="m-portlet__head-text card-title">Pendaftaran Pasien
                  <small>Transaksi Pendaftaran Pasien</small>
                </h3>
              </div>
            </div>
            <div class="m-portlet__head-tools">
              <ul class="m-portlet__nav">
                <li class="m-portlet__nav-item">
                  <button type="button" id="btn-add" class="btn m-btn--pill btn-success m-btn--wide btn-sm float-right" style="min-width: 50px;"> 
                    <i class="fa fa-plus-circle"> Tambah Data</i>
                  </button>
                </li>
              </ul>
            </div>
          </div>
            <div class="m-portlet__body">
              <!--begin: Datatable -->
              <div class="table-responsive">
                <table id="table-data" class="table table-sm table-striped- table-bordered table-hover table-checkable dataTable">
                  <thead>
                    <tr>
                      <th style="text-align: center;">Detail</th>
                      <th style="text-align: center;">Instalasi</th>
                      <th style="text-align: center;">No. RM</th>
                      <th style="text-align: center;">Nama Pasien</th>
                      <th style="text-align: center;">Alamat Lengkap</th>
                      <th style="text-align: center;">Tgl. Lahir</th>
                      <th style="text-align: center;">JK</th>
                      <th style="text-align: center;">Tgl. Daftar</th>
                      <th style="text-align: center;">Action</th>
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
            <h5 class="modal-title" id="exampleModalLabel">REGISTRASI</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">×</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="row">
              <div class="col-md-12 col-12">
                <!--begin: Form Wizard-->
                <div class="m-wizard m-wizard--2 m-wizard--success" id="m_wizard">
                  <div class="m-portlet__padding-x">
                  </div>
                  <div class="m-wizard__head m-portlet__padding-x">
                    <div class="m-wizard__progress">
                      <div class="progress">
                        <div class="progress-bar" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                      </div>
                    </div>
                    <div class="m-wizard__nav">
                      <div class="m-wizard__steps">
                        <div class="m-wizard__step m-wizard__step--current" m-wizard-target="m_wizard_form_step_1">
                          <a href="#" class="m-wizard__step-number">
                            <span><i class="fa  flaticon-placeholder"></i></span>
                          </a>
                          <div class="m-wizard__step-info">
                            <div class="m-wizard__step-title">
                              1. Biodata Pasien
                            </div>
                            <div class="m-wizard__step-desc">
                            </div>
                          </div>
                        </div>
                        <div class="m-wizard__step" m-wizard-target="m_wizard_form_step_2">
                          <a href="#" class="m-wizard__step-number">
                            <span><i class="fa  flaticon-layers"></i></span>
                          </a>
                          <div class="m-wizard__step-info">
                            <div class="m-wizard__step-title">
                              2. Pilih Instalasi
                            </div>
                            <div class="m-wizard__step-desc">
                            </div>
                          </div>
                        </div>
                        <div class="m-wizard__step" m-wizard-target="m_wizard_form_step_3">
                          <a href="#" class="m-wizard__step-number">
                            <span><i class="fa  flaticon-layers"></i></span>
                          </a>
                          <div class="m-wizard__step-info">
                            <div class="m-wizard__step-title">
                              3. Konfirmasi
                            </div>
                            <div class="m-wizard__step-desc">
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="m-wizard__form">
                    <form class="m-form m-form--label-align-left- m-form--state-" id="m_form" method="POST" action="{{ url('pendaftaran/create') }}">
                    {{ csrf_field() }} {{ method_field('POST') }}
                      <div class="m-portlet__body" style="border-bottom: 1px solid #e9ecef;">
                        <!--begin: Form Wizard Step 1-->
                        <div class="m-wizard__form-step m-wizard__form-step--current" id="m_wizard_form_step_1" style="min-height: 450px;">
                          <div class="row">
                            <div class="col-md-12 col-12">
                              <div class="m-portlet m-portlet--tabs">
                                <div class="m-portlet__head">
                                  <div class="m-portlet__head-tools">
                                    <ul class="nav nav-tabs m-tabs-line m-tabs-line--success m-tabs-line--2x" role="tablist">
                                      <li class="nav-item m-tabs__item">
                                        <a class="nav-link m-tabs__link active show" data-toggle="tab" href="#m_portlet_base_demo_1_1_tab_content" role="tab" aria-selected="true">
                                          <i class="la la-user-plus"></i> Pasien Baru
                                        </a>
                                      </li>
                                      <li class="nav-item m-tabs__item">
                                        <a class="nav-link m-tabs__link" data-toggle="tab" href="#m_portlet_base_demo_1_2_tab_content" role="tab" aria-selected="false">
                                          <i class="la la-user"></i> Pasien Lama
                                        </a>
                                      </li>
                                    </ul>
                                  </div>
                                </div>
                                <div class="m-portlet__body">
                                  <div class="tab-content">
                                    <div class="tab-pane active show" id="m_portlet_base_demo_1_1_tab_content" role="tabpanel">
                                      <div class="row">
                                        <div class="col-md-12 col-12">
                                          <div class="col-md-6 col-12 float-left">
                                            <div class="form-group row">
                                              <label class="col-md-4 col-12 col-form-label">Nomor RM</label>
                                              <div class="col-md-8 col-12">
                                                <input id="nomor_rm" name="nomor_rm" class="form-control form-control-sm m-input" type="text" value="-- Auto --" placeholder="Nomor RM" disabled>
                                              </div>
                                            </div>
                                            <div class="form-group row">
                                              <label class="col-md-4 col-12 col-form-label">Nama Pasien</label>
                                              <div class="col-md-8 col-12">
                                                <input id="nama" name="nama" class="form-control form-control-sm m-input" type="text" value="" placeholder="Nama Pasien">
                                              </div>
                                            </div>
                                            <div class="form-group row">
                                              <label class="col-md-4 col-12 col-form-label">Alamat Lengkap</label>
                                              <div class="col-md-8 col-12">
                                                <textarea id="alamat" name="alamat" class="form-control form-control-sm m-input" rows="6" placeholder="Alamat Lengkap" style="height: 105px;"></textarea>
                                              </div>
                                            </div>
                                            <div class="form-group row">
                                              <label class="col-md-4 col-12 col-form-label">Agama</label>
                                              <div class="col-md-8 col-12">
                                                <input id="agama" name="agama" class="form-control form-control-sm m-input" type="text" value="" placeholder="Agama">
                                              </div>
                                            </div>
                                            <div class="form-group row">
                                              <label class="col-md-4 col-12 col-form-label">Golongan Darah</label>
                                              <div class="col-md-8 col-12">
                                                <div class="m-radio-inline">
                                                  <label class="m-radio">
                                                    <input id="golongan_darah" name="golongan_darah" type="radio" name="example_3" value="A" checked="checked"> A
                                                    <span></span>
                                                  </label>
                                                  <label class="m-radio">
                                                    <input id="golongan_darah" name="golongan_darah" type="radio" name="example_3" value="B"> B
                                                    <span></span>
                                                  </label>
                                                  <label class="m-radio">
                                                    <input id="golongan_darah" name="golongan_darah" type="radio" name="example_3" value="AB"> AB
                                                    <span></span>
                                                  </label>
                                                  <label class="m-radio">
                                                    <input id="golongan_darah" name="golongan_darah" type="radio" name="example_3" value="O"> O
                                                    <span></span>
                                                  </label>
                                                </div>
                                              </div>
                                            </div>
                                            <div class="form-group row">
                                              <label class="col-md-4 col-12 col-form-label">Tanggal Lahir</label>
                                              <div class="col-md-8 col-12">
                                                <div class="input-group date">
                                                  <input id="tanggal_lahir" name="tanggal_lahir" type="text" class="form-control form-control-sm m-input tanggal" value="{{ date('d-m-Y') }}" placeholder="Tanggal Lahir"/>
                                                  <div class="input-group-append">
                                                    <span class="input-group-text">
                                                      <i class="la la-calendar-check-o"></i>
                                                    </span>
                                                  </div>
                                                </div>
                                              </div>
                                            </div>
                                            <div class="form-group row">
                                              <label class="col-md-4 col-12 col-form-label">Jenis Kelamin</label>
                                              <div class="col-md-8 col-12">
                                                <div class="m-radio-inline">
                                                  <label class="m-radio">
                                                    <input id="kelamin" name="kelamin" type="radio" value="Laki-laki" checked="checked"> Laki-laki
                                                    <span></span>
                                                  </label>
                                                  <label class="m-radio">
                                                    <input id="kelamin" name="kelamin" type="radio" value="Perempuan"> Perempuan
                                                    <span></span>
                                                  </label>
                                                </div>
                                              </div>
                                            </div>
                                          </div>
                                          <div class="col-md-6 col-12 float-right">
                                            <div class="form-group row">
                                              <label class="col-md-4 col-12 col-form-label">Status Pernikahan</label>
                                              <div class="col-md-8 col-12">
                                                <div class="m-radio-inline">
                                                  <label class="m-radio">
                                                    <input id="status_pernikahan" name="status_pernikahan" type="radio" value="Belum Menikah" checked="checked"kelamin> Belum Menikah
                                                    <span></span>
                                                  </label>
                                                  <label class="m-radio">
                                                    <input id="status_pernikahan" name="status_pernikahan" type="radio" value="Sudah Menikah"> Sudah Menikah
                                                    <span></span>
                                                  </label>
                                                </div>
                                              </div>
                                            </div>
                                            <div class="form-group row">
                                              <label class="col-md-4 col-12 col-form-label">Pekerjaan</label>
                                              <div class="col-md-8 col-12">
                                                <input id="pekerjaan" name="pekerjaan" class="form-control form-control-sm m-input" type="text" value="" placeholder="Pekerjaan">
                                              </div>
                                            </div>
                                            <div class="form-group row">
                                              <label class="col-md-4 col-12 col-form-label">Telepon</label>
                                              <div class="col-md-8 col-12">
                                                <input id="telp" name="telp" class="form-control form-control-sm m-input" type="text" value="" placeholder="Telepon">
                                              </div>
                                            </div>
                                            <div class="form-group row">
                                              <label class="col-md-4 col-12 col-form-label">KTP</label>
                                              <div class="col-md-8 col-12">
                                                <div class="m-input-icon m-input-icon--right">
                                                  <input type="text" id="ktp" name="ktp" class="form-control form-control-sm m-input" placeholder="KTP">
                                                  <span class="m-input-icon__icon m-input-icon__icon--right">
                                                    <span id="ktp_icon"></span>
                                                  </span>
                                                </div>
                                              </div>
                                            </div>
                                            <div class="form-group row">
                                              <label class="col-md-4 col-12 col-form-label">SIM</label>
                                              <div class="col-md-8 col-12">
                                                <div class="m-input-icon m-input-icon--right">
                                                  <input type="text" id="sim" name="sim" class="form-control form-control-sm m-input" placeholder="SIM">
                                                  <span class="m-input-icon__icon m-input-icon__icon--right">
                                                    <span id="sim_icon"></span>
                                                  </span>
                                                </div>
                                              </div>
                                            </div>
                                            <div class="form-group row">
                                              <label class="col-md-4 col-12 col-form-label">Passport</label>
                                              <div class="col-md-8 col-12">
                                                <div class="m-input-icon m-input-icon--right">
                                                  <input type="text" id="passport" name="passport" class="form-control form-control-sm m-input" placeholder="Passport">
                                                  <span class="m-input-icon__icon m-input-icon__icon--right">
                                                    <span id="passport_icon"></span>
                                                  </span>
                                                </div>
                                              </div>
                                            </div>
                                            <div class="form-group row">
                                              <label class="col-md-4 col-12 col-form-label">Alergi</label>
                                              <div class="col-md-8 col-12">
                                                <textarea id="alergi" name="alergi" class="form-control form-control-sm m-input" rows="6" placeholder="Alergi" style="height: 105px;"></textarea>
                                              </div>
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                    </div>
                                    <div class="tab-pane" id="m_portlet_base_demo_1_2_tab_content" role="tabpanel">
                                      <div class="row">
                                        <div class="col-md-12 col-12">
                                          <div class="col-md-6 col-12 float-left">
                                            <div class="form-group row">
                                              <label class="col-md-4 col-12 col-form-label">Nama Pasien</label>
                                              <div class="col-md-8 col-12">
                                                <select id="pasien_id" name="pasien_id" class="form-control-sm select2" style="width: 100%">
                                                </select>
                                              </div>
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                        <!--end: Form Wizard Step 1-->

                        <!--begin: Form Wizard Step 2-->
                        <div class="m-wizard__form-step" id="m_wizard_form_step_2" style="min-height: 450px;">
                          <div class="row">
                            <div class="col-md-12 col-12">
                              <div class="m-portlet">
                                <div class="m-portlet__head">
                                  <div class="m-portlet__head-caption">
                                    <div class="m-portlet__head-title">
                                      <h3 class="m-portlet__head-text">
                                        Profil Pasien
                                      </h3>
                                    </div>
                                  </div>
                                </div>
                                <div class="m-portlet__body">
                                  <div class="m-section row" style="font-size: 14px;">
                                    <div class="col-md-4 col-12 float-left">
                                      <span id="informasi1">
                                        <b>Nama Pasien</b><br>
                                        Alamat Lengkap<br>
                                        Pekerjaan<br>
                                        Agama<br>
                                        Golongan Darah<br>
                                        Umur<br>
                                      </span>
                                    </div>
                                    <div class="col-md-4 col-12 float-right">
                                      <span id="informasi2">
                                        Tanggal Lahir<br>
                                        Jenis Kelamin<br>
                                        Status Pernikahan<br>
                                        Nomor Telepon<br>
                                        Tanda Pengenal<br>
                                        Alergi<br>
                                      </span>
                                    </div>
                                    <div class="col-md-4 col-12 float-right">
                                      <span id="informasi3">
                                        
                                      </span>
                                    </div>
                                  </div>

                                  <div class="m-separator m-separator--dashed"></div>

                                  <div class="m-section row">
                                    <div class="col-md-6 col-12 float-left">
                                      <div class="form-group row">
                                        <label class="col-md-4 col-12 col-form-label">Pilihan Instalasi</label>
                                        <div class="col-md-8 col-12">
                                          <select id="instalasi_id" name="instalasi_id" class="form-control-sm select2" style="width: 100%">
                                            <?php
                                              foreach ($instalasi as $instalasi) {
                                                echo '<option value="' . $instalasi->id . '">' . $instalasi->nama . '</option>';
                                              }
                                            ?>
                                          </select>
                                        </div>
                                      </div>
                                      <div class="form-group row">
                                        <label class="col-md-4 col-12 col-form-label">Keluhan</label>
                                        <div class="col-md-8 col-12">
                                          <textarea id="keluhan" name="keluhan" class="form-control form-control-sm m-input" rows="6" placeholder="Keluhan" style="height: 105px;"></textarea>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                        <!--end: Form Wizard Step 2-->

                        <!--begin: Form Wizard Step 3-->
                        <div class="m-wizard__form-step" id="m_wizard_form_step_3" style="min-height: 450px;">
                          <div class="row">
                            <div class="col-md-12 col-12">
                              <div class="m-portlet">
                                <div class="m-portlet__head">
                                  <div class="m-portlet__head-caption">
                                    <div class="m-portlet__head-title">
                                      <h3 class="m-portlet__head-text">
                                        Profil Pasien
                                      </h3>
                                    </div>
                                  </div>
                                </div>
                                <div class="m-portlet__body">
                                  <div class="m-section row" style="font-size: 14px;">
                                    <div class="col-md-4 col-12 float-left">
                                      <span id="informasi1">
                                        <b>Nama Pasien</b><br>
                                        Alamat Lengkap<br>
                                        Pekerjaan<br>
                                        Agama<br>
                                        Golongan Darah<br>
                                        Umur<br>
                                      </span>
                                    </div>
                                    <div class="col-md-4 col-12 float-right">
                                      <span id="informasi2">
                                        Tanggal Lahir<br>
                                        Jenis Kelamin<br>
                                        Status Pernikahan<br>
                                        Nomor Telepon<br>
                                        Tanda Pengenal<br>
                                        Alergi<br>
                                      </span>
                                    </div>
                                    <div class="col-md-4 col-12 float-right">
                                      <span id="informasi3">
                                      </span>
                                    </div>
                                  </div>

                                  <div class="m-separator m-separator--dashed"></div>

                                  <div class="m-section row">

                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                        <!--end: Form Wizard Step 3-->
                      </div>

                      <!--begin: Form Actions -->
                      <div class="m-portlet__foot m-portlet__foot--fit">
                        <div class="m-form__actions">
                          <div class="row">
                            <div class="col-md-6 col-12 m--align-left">
                              <a href="#" class="btn btn-secondary m-btn m-btn--custom m-btn--icon" data-wizard-action="prev">
                                <span>
                                  <i class="la la-arrow-left"></i>&nbsp;&nbsp;
                                  <span>Back</span>
                                </span>
                              </a>
                            </div>
                            <div class="col-md-6 col-12 m--align-right">
                              <a href="#" id="btn-submit" class="btn btn-success m-btn m-btn--custom m-btn--icon" data-wizard-action="submit">
                                <span>
                                  <i class="la la-check"></i>&nbsp;&nbsp;
                                  <span>Submit</span>
                                </span>
                              </a>
                              <a href="#" class="btn btn-success m-btn m-btn--custom m-btn--icon" data-wizard-action="next">
                                <span>
                                  <span>Save & Continue</span>&nbsp;&nbsp;
                                  <i class="la la-arrow-right"></i>
                                </span>
                              </a>
                            </div>
                          </div>
                        </div>
                      </div>
                      <!--end: Form Actions -->
                    </form>
                  </div>
                </div>
              <!--end: Form Wizard-->
              </div>
            </div>
          </div>
        </div>
    </div>
  </div>
@endsection

@section('javascript')
  <!-- javascript body here -->
  <script src="{{asset('assets/metronic/demo/default/custom/crud/wizard/wizard.js')}}" type="text/javascript"></script>
  <script type="text/javascript">
    var informasiPasien1;
    var informasiPasien2;
    // $('#id_dokter').select2({
    //   placeholder: {
    //     text: '-- Pilih Nama Dokter --'
    //   }
    // });

    $(document).ready(function () {
      refresh_data();

      $('#btn-add').on('click', function () {
        $('#modal-transaction').modal('show');
      });

      $('#id_pasien').on('change', function(){
        $.ajax({
          type:     'ajax',
          method:   'get',
          url:      'get_data_detail_pasien?id=' + $(this).val(),
          async:    true,
          dataType: 'json',
          success:  function(response){
            $('#almt').val(response.almt);
            $('#kd').val(response.kd);
            $('#kerja').val(response.kerja);
            $('#agama').val(response.agama);
            $('#tgl_lhr').val(response.tgl_lhr);
            document.klmnsForm.klmn.value=response.klmn;
          }
        });
      });

      $('#ktp').on('change', function(){
        if ($(this).val()!=''){
          $.ajax({
            url: "pendaftaran/checkKtp?id=" + $(this).val(),
            type: "get",
            success: function (response) {
              if(response.status==true){
                $('#ktp_icon').html(response.note);
              }else{
                $('#ktp_icon').html(response.note);
              }
            },
            error: function(jqXHR, textStatus, errorThrown) {
              console.log(textStatus, errorThrown);
            }
          });
        } else {
          $('#ktp_icon').html('');
        }
      });

      $('#sim').on('change', function(){
        if ($(this).val()!=''){
          $.ajax({
            url: "pendaftaran/checkSim?id=" + $(this).val(),
            type: "get",
            success: function (response) {
              if(response.status==true){
                $('#sim_icon').html(response.note);
              }else{
                $('#sim_icon').html(response.note);
              }
            },
            error: function(jqXHR, textStatus, errorThrown) {
              console.log(textStatus, errorThrown);
            }
          });
        } else {
          $('#sim_icon').html('');
        }
      });

      $('#passport').on('change', function(){
        if ($(this).val()!=''){
          $.ajax({
            url: "pendaftaran/checkPassport?id=" + $(this).val(),
            type: "get",
            success: function (response) {
              if(response.status==true){
                $('#passport_icon').html(response.note);
              }else{
                $('#passport_icon').html(response.note);
              }
            },
            error: function(jqXHR, textStatus, errorThrown) {
              console.log(textStatus, errorThrown);
            }
          });
        } else {
          $('#passport_icon').html('');
        }
      });

      $('#btn-submit').on('click',function(){
        swal({
            title: 'Simpan data pendaftaran?',
            text: "",
            type: "question",
            showCancelButton: true,
            confirmButtonText: 'Simpan'
        }).then(function(result) {
            if (result.value) {
              var dataForm = $("#m_form").serialize();
              $.ajax({
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                url: "pendaftaran/create",
                type: "post",
                data: dataForm ,
                success: function (response) {
                  if(response.status==true){
                    // swal({
                    //   title:    response.message,
                    //   type:     'success'
                    // });
                    // $('#modal-transaction').modal('hide');
                    // $('#m_form')[0].reset();
                    // refresh_data();
                    swal({
                      title: response.message,
                      type: 'success',
                      showCancelButton: false,
                      confirmButtonText: 'OK'
                    }).then(function(result) {
                      location.reload();
                    });
                  }else{
                    swal({
                      title:    response.message,
                      type:     'error'
                    });
                  }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                  console.log(textStatus, errorThrown);
                }
              });
            }
        });
      });
    });

    function refresh_data(){
      tabel = $('#table-data').DataTable({
        destroy:        true,
        paginate:       true,
        info:           true,
        sort:           true,
        processing:     true,
        serverSide:     true,
        order:          [[6, 'desc']],
        ajax:           {
                          headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                          url: "pendaftaran/store",
                          method: 'POST',
                        },
        columns:        [
                          { data: 'DT_RowIndex',            class: 'text-center',   width: '40px',  orderable: false,  searchable: false },
                          { data: 'master_instalasi.nama',  },
                          { data: 'pasien.nomor_rm',        class: 'text-center'    },
                          { data: 'pasien.nama',            },
                          { data: 'pasien.alamat'           },
                          { data: 'pasien.tanggal_lahir',   class: 'text-center',   render: function (data, type, row) 
                            {
                              return create_tanggal_indo(data);
                            }
                          },
                          { data: 'pasien.kelamin'          },
                          { data: 'created_at',             class: 'text-center',   render: function (data, type, row) 
                            {
                              return create_tanggal_indo(data);
                            }
                          },
                          { data: 'action',                 class: 'text-center',   width: '60px',  orderable: false,  searchable: false }
                        ]
      });
    }

    $('#pasien_id').select2({
      ajax: {
        url:        'master/optionPasien',
        dataType:   'json',
        delay:      500,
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

      $container.find(".select2-result-repository__title").text(repo.nama);
      $container.find(".select2-result-repository__address").append(repo.alamat);
      $container.find(".select2-result-repository__birthday").append(repo.tanggal_lahir);
      $container.find(".select2-result-repository__phone").append(repo.nomor_rm);

      return $container;
    }

    function formatRepoSelection (repo) {
      return repo.nama || repo.nama;
    }
  </script>
@endsection