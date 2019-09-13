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
            <span><i class="fa flaticon-placeholder"></i></span>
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
            <span><i class="fa flaticon-layers"></i></span>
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
            <span><i class="fa flaticon-layers"></i></span>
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
                        <a class="nav-link m-tabs__link active show" data-toggle="tab" href="#m_portlet_base_demo_1_1_tab_content" role="tab" aria-selected="true" onclick="clear_form();">
                          <i class="la la-user-plus"></i> Pasien Baru
                        </a>
                      </li>
                      <li class="nav-item m-tabs__item">
                        <a class="nav-link m-tabs__link" data-toggle="tab" href="#m_portlet_base_demo_1_2_tab_content" role="tab" aria-selected="false" onclick="clear_form();">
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
                                <input id="nama" name="nama" class="form-control form-control-sm m-input" type="text" value="" placeholder="Nama Pasien" onchange="writeInformationPasien();">
                              </div>
                            </div>
                            <div class="form-group row">
                              <label class="col-md-4 col-12 col-form-label">Alamat Lengkap</label>
                              <div class="col-md-8 col-12">
                                <textarea id="alamat" name="alamat" class="form-control form-control-sm m-input" rows="6" placeholder="Alamat Lengkap" style="height: 105px;" onchange="writeInformationPasien();"></textarea>
                              </div>
                            </div>
                            <div class="form-group row">
                              <label class="col-md-4 col-12 col-form-label">Agama</label>
                              <div class="col-md-8 col-12">
                                <input id="agama" name="agama" class="form-control form-control-sm m-input" type="text" value="" placeholder="Agama" onchange="writeInformationPasien();">
                              </div>
                            </div>
                            <div class="form-group row">
                              <label class="col-md-4 col-12 col-form-label">Golongan Darah</label>
                              <div class="col-md-8 col-12">
                                <div class="m-radio-inline">
                                  <label class="m-radio">
                                    <input id="golongan_darah" name="golongan_darah" type="radio" name="example_3" value="A" checked="checked" onchange="writeInformationPasien();"> A
                                    <span></span>
                                  </label>
                                  <label class="m-radio">
                                    <input id="golongan_darah" name="golongan_darah" type="radio" name="example_3" value="B" onchange="writeInformationPasien();"> B
                                    <span></span>
                                  </label>
                                  <label class="m-radio">
                                    <input id="golongan_darah" name="golongan_darah" type="radio" name="example_3" value="AB" onchange="writeInformationPasien();"> AB
                                    <span></span>
                                  </label>
                                  <label class="m-radio">
                                    <input id="golongan_darah" name="golongan_darah" type="radio" name="example_3" value="O" onchange="writeInformationPasien();"> O
                                    <span></span>
                                  </label>
                                </div>
                              </div>
                            </div>
                            <div class="form-group row">
                              <label class="col-md-4 col-12 col-form-label">Tanggal Lahir</label>
                              <div class="col-md-8 col-12">
                                <div class="input-group date">
                                  <input id="tanggal_lahir" name="tanggal_lahir" type="text" class="form-control form-control-sm m-input tanggal" value="{{ date('d-m-Y') }}" placeholder="Tanggal Lahir" onchange="writeInformationPasien();"/>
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
                                    <input id="kelamin" name="kelamin" type="radio" value="Laki-laki" checked="checked" onchange="writeInformationPasien();"> Laki-laki
                                    <span></span>
                                  </label>
                                  <label class="m-radio">
                                    <input id="kelamin" name="kelamin" type="radio" value="Perempuan" onchange="writeInformationPasien();"> Perempuan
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
                                    <input id="status_pernikahan" name="status_pernikahan" type="radio" value="Belum Menikah" checked="checked" onchange="writeInformationPasien();"> Belum Menikah
                                    <span></span>
                                  </label>
                                  <label class="m-radio">
                                    <input id="status_pernikahan" name="status_pernikahan" type="radio" value="Sudah Menikah" onchange="writeInformationPasien();"> Sudah Menikah
                                    <span></span>
                                  </label>
                                </div>
                              </div>
                            </div>
                            <div class="form-group row">
                              <label class="col-md-4 col-12 col-form-label">Pekerjaan</label>
                              <div class="col-md-8 col-12">
                                <input id="pekerjaan" name="pekerjaan" class="form-control form-control-sm m-input" type="text" value="" placeholder="Pekerjaan" onchange="writeInformationPasien();">
                              </div>
                            </div>
                            <div class="form-group row">
                              <label class="col-md-4 col-12 col-form-label">Telepon</label>
                              <div class="col-md-8 col-12">
                                <input id="telp" name="telp" class="form-control form-control-sm m-input" type="text" value="" placeholder="Telepon" onchange="writeInformationPasien();">
                              </div>
                            </div>
                            <div class="form-group row">
                              <label class="col-md-4 col-12 col-form-label">KTP</label>
                              <div class="col-md-8 col-12">
                                <div class="m-input-icon m-input-icon--right">
                                  <input type="text" id="ktp" name="ktp" class="form-control form-control-sm m-input" placeholder="KTP" onchange="writeInformationPasien();">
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
                                  <input type="text" id="sim" name="sim" class="form-control form-control-sm m-input" placeholder="SIM" onchange="writeInformationPasien();">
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
                                  <input type="text" id="passport" name="passport" class="form-control form-control-sm m-input" placeholder="Passport" onchange="writeInformationPasien();">
                                  <span class="m-input-icon__icon m-input-icon__icon--right">
                                    <span id="passport_icon"></span>
                                  </span>
                                </div>
                              </div>
                            </div>
                            <div class="form-group row">
                              <label class="col-md-4 col-12 col-form-label">Alergi</label>
                              <div class="col-md-8 col-12">
                                <textarea id="alergi" name="alergi" class="form-control form-control-sm m-input" rows="6" placeholder="Alergi" style="height: 105px;" onchange="writeInformationPasien();"></textarea>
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
                        <div class="col-md-12 col-12">
                          <div class="col-md-4 col-12 float-left">
                            <span id="informasi7">
                            </span>
                          </div>
                          <div class="col-md-4 col-12 float-left">
                            <span id="informasi8">
                            </span>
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
                      </span>
                    </div>
                    <div class="col-md-4 col-12 float-right">
                      <span id="informasi2">
                      </span>
                    </div>
                  </div>

                  <div class="m-separator m-separator--dashed"></div>

                  <div class="m-section row">
                    <div class="col-md-6 col-12">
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
                      <div class="form-group row" id="option_igd">
                        <label class="col-md-4 col-12 col-form-label">Pilihan Tipe</label>
                        <div class="col-md-8 col-12">
                          <select id="igd_type" name="igd_type" class="form-control-sm select2" style="width: 100%">
                            <option value="Dental">Dental</option>
                            <option value="General">General</option>
                          </select>
                        </div>
                      </div>
                      <div class="form-group row" id="option_unit">
                        <label class="col-md-4 col-12 col-form-label">Pilihan Unit</label>
                        <div class="col-md-8 col-12">
                          <select id="unit_id" name="unit_id" class="form-control-sm select2" style="width: 100%">
                            <?php
                              foreach ($unit as $unit) {
                                echo '<option value="' . $unit->id . '">' . $unit->unit . '</option>';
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

                    <div class="col-md-6 col-12">
                      <div class="form-group row">
                        <label class="m-checkbox">
                          <input id="oral_secreening" name="oral_secreening" type="checkbox" /> Lakukan Oral Screening
                          <span></span>
                        </label>
                      </div>
                      <div class="form-group row" id="alert_oral_screening">
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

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
                      <span id="informasi4">
                      </span>
                    </div>
                    <div class="col-md-4 col-12 float-right">
                      <span id="informasi5">
                      </span>
                    </div>
                    <div class="col-md-4 col-12 float-right">
                      <span id="informasi3">
                      </span>
                    </div>
                  </div>

                  <div class="m-separator m-separator--dashed"></div>
                  <div class="m-section row"></div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="m-portlet__foot m-portlet__foot--fit">
        <div class="m-form__actions">
          <div class="row">
            <div class="col-md-6 col-12 m--align-left">
              <a href="#" class="btn btn-secondary m-btn m-btn--custom m-btn--icon" data-wizard-action="prev">
                <span>
                  <i class="la la-arrow-left"></i>&nbsp;&nbsp;
                  <span>Kembali</span>
                </span>
              </a>
            </div>
            <div class="col-md-6 col-12 m--align-right">
              <a href="#" id="btn-submit" class="btn btn-success m-btn m-btn--custom m-btn--icon" data-wizard-action="submit">
                <span>
                  <i class="la la-check"></i>&nbsp;&nbsp;
                  <span>Simpan</span>
                </span>
              </a>
              <a href="#" class="btn btn-success m-btn m-btn--custom m-btn--icon" data-wizard-action="next">
                <span>
                  <span>Lanjut</span>&nbsp;&nbsp;
                  <i class="la la-arrow-right"></i>
                </span>
              </a>
            </div>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>

<script type="text/javascript">

  instalasi_option();

  $('.tanggal').datepicker({
    format : "dd-mm-yyyy",
    autoclose : true
  });

  $('.select2').select2({
    placeholder: {
      text: 'Select an option',
      allowClear: true
    }
  });

  $('.select2').val(null).trigger('change');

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
                swal({
                  title: response.message,
                  type: 'success'
                });
                refresh_data();
                refresh_form();
                $('#modal-transaction').modal('hide');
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

  $('#pasien_id').on('change', function(){
    writeInformationPasien();
    $('#instalasi_id').trigger('change');
  });

  $('#instalasi_id').on('change', function(){
    // Search riwayat pasien Oral Screening
    var alertMessage = '';
    if ($('#instalasi_id').val() != 1 && $('#instalasi_id').val() != null) {
      if ($('#pasien_id').val() != null) {
        $.ajax({
          url: "pendaftaran/getLastRiwayatPasien?id=" + $('#pasien_id').val(),
          type: "get",
          success: function (response) {
            if (response.status == false) {
              if (response.data==null) {
                  alertMessage =  '<div class="m-alert m-alert--icon alert alert-warning" role="alert" style="width: 100%;"> ' +
                                    '<div class="m-alert__icon">' +
                                      '<i class="la la-warning"></i>' +
                                    '</div>' +
                                    '<div class="m-alert__text">' +
                                      '<strong>Pasien belum pernah melakukan Oral Screening.</strong>' +
                                    '</div>' +
                                  '</div>';
              } else {
                  alertMessage =  '<div class="m-alert m-alert--icon alert alert-warning" role="alert" style="width: 100%;"> ' +
                                    '<div class="m-alert__icon">' +
                                      '<i class="la la-warning"></i>' +
                                    '</div>' +
                                    '<div class="m-alert__text">' +
                                      '<strong>Sudah lebih dari 3 Bulan!<br>Pasien terakhir melakukan Oral Screening pada tanggal : ' + create_tanggal_indo(response.data['datetime']) + '</strong>' +
                                    '</div>' +
                                  '</div>';
              }
              
              $('#alert_oral_screening').html(alertMessage);
              $('#oral_secreening').attr('checked', 'checked');
            } else {
              // alert('y');
              alertMessage = '<div class="m-alert m-alert--icon alert alert-success" role="alert" style="width: 100%;"> ' +
                '<div class="m-alert__icon">' +
                '<i class="la la-check"></i>' +
                '</div>' +
                '<div class="m-alert__text">' +
                '<strong>Pasien terakhir melakukan Oral Screening pada tanggal : ' + create_tanggal_indo(response.data['datetime']) + '</strong>' +
                '</div>' +
                '</div>';
              $('#alert_oral_screening').html(alertMessage);
              $('#oral_secreening').removeAttr('checked');
            }
          }
        });
      } else {
        alertMessage =  '<div class="m-alert m-alert--icon alert alert-warning" role="alert" style="width: 100%;"> ' +
                          '<div class="m-alert__icon">' +
                            '<i class="la la-warning"></i>' +
                          '</div>' +
                          '<div class="m-alert__text">' +
                            '<strong>Pasien Baru harus melakukan Oral Screening !</strong>' +
                          '</div>' +
                        '</div>';
        $('#alert_oral_screening').html(alertMessage);
        $('#oral_secreening').attr('checked', 'checked');
      }
    } else {
      alertMessage = '';
      $('#alert_oral_screening').html(alertMessage);
      $('#oral_secreening').removeAttr('checked');
    }
    
    instalasi_option();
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

  function writeInformationPasien() {
    if ($('#pasien_id').val()!=null) {
      $.ajax({
        url: "master/getDetailPasien?id=" + $('#pasien_id').val(),
        type: "get",
        success: function (response) {
          var informasi1 =  '<b>' + response.nama + '</b><br>' +
                            response.alamat + '<br>' +
                            response.agama + '<br>' +
                            'Gol. Darah : ' + response.golongan_darah + '<br>';
          var informasi2 =  create_tanggal_indo(response.tanggal_lahir) + '<br>' +
                            response.kelamin + '<br>' +
                            response.status_pernikahan + '<br>' +
                            response.telp + '<br>' + 
                            'Alergi : ' + response.alergi;
          $('#informasi1').html(informasi1);
          $('#informasi2').html(informasi2);
          $('#informasi4').html(informasi1);
          $('#informasi5').html(informasi2);
          $('#informasi7').html(informasi1);
          $('#informasi8').html(informasi2);
        }
      });
    } else {
      var informasi1 =  '<b>' + $('#nama').val() + '</b> (Pasien Baru)<br>' +
                        $('#alamat').val()  + '<br>' +
                        $('#agama').val()  + '<br>' +
                        'Gol. Darah : ' + $('#golongan_darah').val()  + '<br>';
      var informasi2 =  $('#tanggal_lahir').val() + '<br>' +
                        $('#kelamin').val()  + '<br>' +
                        $('#status_pernikahan').val()  + '<br>' +
                        $('#telp').val()  + '<br>' + 
                        'Alergi : ' + $('#alergi').val() ;
      $('#informasi1').html(informasi1);
      $('#informasi2').html(informasi2);
      $('#informasi4').html(informasi1);
      $('#informasi5').html(informasi2);
      $('#informasi7').html(informasi1);
      $('#informasi8').html(informasi2);
    }
  }
  
  function clear_form() {
    $('#m_form')[0].reset();
    $('.select2').val(null).trigger('change');
    $('#informasi1').html('');
    $('#informasi2').html('');
    $('#informasi4').html('');
    $('#informasi5').html('');
    $('#informasi7').html('');
    $('#informasi8').html('');
  }

  function instalasi_option(){
    switch ($('#instalasi_id').val())
    {
      case '1':
        $('#igd_type').removeAttr('disabled');
        $('#unit_id').attr('disabled', 'disabled');
        break;
      case '2':
        $('#igd_type').attr('disabled', 'disabled');
        $('#unit_id').removeAttr('disabled');
        break;
      case '3': 
        $('#igd_type').attr('disabled', 'disabled');
        $('#unit_id').removeAttr('disabled');
        break;
      case '': 
        $('#igd_type').attr('disabled', 'disabled');
        $('#unit_id').attr('disabled', 'disabled');
        break;
      default: 
        $('#igd_type').attr('disabled', 'disabled');
        $('#unit_id').attr('disabled', 'disabled');
    }
  }
</script>