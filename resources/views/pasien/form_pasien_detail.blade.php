<div class="row">
  <div class="col-md-12 col-12">
    <div class="col-md-6 col-12 float-left">
      <div class="form-group row">
        <label class="col-md-4 col-12 col-form-label">Nomor RM</label>
        <div class="col-md-8 col-12">
          <input id="pasien_id" name="pasien_id" type="hidden" value="<?=$pasien->id?>">
          <input id="nomor_rm" name="nomor_rm" class="form-control form-control-sm m-input" type="text" value="<?=$pasien->nomor_rm?>" placeholder="Nomor RM" readonly>
        </div>
      </div>
      <div class="form-group row">
        <label class="col-md-4 col-12 col-form-label">Nama Pasien</label>
        <div class="col-md-8 col-12">
          <input id="nama" name="nama" class="form-control form-control-sm m-input" type="text" value="<?=$pasien->nama?>" placeholder="Nama Pasien" readonly>
        </div>
      </div>
      <div class="form-group row">
        <label class="col-md-4 col-12 col-form-label">Alamat Lengkap</label>
        <div class="col-md-8 col-12">
          <textarea id="alamat" name="alamat" class="form-control form-control-sm m-input" rows="6" placeholder="Alamat Lengkap" style="height: 105px;" readonly><?=$pasien->alamat?></textarea>
        </div>
      </div>
      <div class="form-group row">
        <label class="col-md-4 col-12 col-form-label">Agama</label>
        <div class="col-md-8 col-12">
          <input id="agama" name="agama" class="form-control form-control-sm m-input" type="text" value="<?=$pasien->agama?>" placeholder="Agama" readonly>
        </div>
      </div>
      <div class="form-group row">
        <label class="col-md-4 col-12 col-form-label">Golongan Darah</label>
        <div class="col-md-8 col-12">
          <div class="m-radio-inline">
            <label class="m-radio">
              <input id="golongan_darah" name="golongan_darah" type="radio" <?=($pasien->golongan_darah=='A' ? 'checked="checked"' : '') ?> value="A"> A
              <span></span>
            </label>
            <label class="m-radio">
              <input id="golongan_darah" name="golongan_darah" type="radio" <?=($pasien->golongan_darah=='B' ? 'checked="checked"' : '') ?> value="B"> B
              <span></span>
            </label>
            <label class="m-radio">
              <input id="golongan_darah" name="golongan_darah" type="radio" <?=($pasien->golongan_darah=='AB' ? 'checked="checked"' : '') ?> value="AB"> AB
              <span></span>
            </label>
            <label class="m-radio">
              <input id="golongan_darah" name="golongan_darah" type="radio" <?=($pasien->golongan_darah=='O' ? 'checked="checked"' : '') ?> value="O"> O
              <span></span>
            </label>
          </div>
        </div>
      </div>
      <div class="form-group row">
        <label class="col-md-4 col-12 col-form-label">Tanggal Lahir</label>
        <div class="col-md-8 col-12">
          <div class="input-group date">
            <input id="tanggal_lahir" name="tanggal_lahir" type="text" class="form-control form-control-sm m-input" value="<?= date('d-m-Y', strtotime($pasien->tanggal_lahir)) ?>" placeholder="Tanggal Lahir" readonly/>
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
              <input id="kelamin" name="kelamin" type="radio" value="Laki-laki" <?=($pasien->kelamin=='Laki-laki' ? 'checked="checked"' : '') ?>> Laki-laki
              <span></span>
            </label>
            <label class="m-radio">
              <input id="kelamin" name="kelamin" type="radio" value="Perempuan" <?=($pasien->kelamin=='Perempuan' ? 'checked="checked"' : '') ?>> Perempuan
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
              <input id="status_pernikahan" name="status_pernikahan" type="radio" value="Belum Menikah" <?=($pasien->status_pernikahan=='Belum Menikah' ? 'checked="checked"' : '') ?>> Belum Menikah
              <span></span>
            </label>
            <label class="m-radio">
              <input id="status_pernikahan" name="status_pernikahan" type="radio" value="Sudah Menikah" <?=($pasien->status_pernikahan=='Sudah Menikah' ? 'checked="checked"' : '') ?>> Sudah Menikah
              <span></span>
            </label>
          </div>
        </div>
      </div>
      <div class="form-group row">
        <label class="col-md-4 col-12 col-form-label">Pekerjaan</label>
        <div class="col-md-8 col-12">
          <input id="pekerjaan" name="pekerjaan" class="form-control form-control-sm m-input" type="text" value="<?=$pasien->pekerjaan?>" placeholder="Pekerjaan" readonly>
        </div>
      </div>
      <div class="form-group row">
        <label class="col-md-4 col-12 col-form-label">Telepon</label>
        <div class="col-md-8 col-12">
          <input id="telp" name="telp" class="form-control form-control-sm m-input" type="text" value="<?=$pasien->telp?>" placeholder="Telepon" readonly>
        </div>
      </div>
      <div class="form-group row">
        <label class="col-md-4 col-12 col-form-label">KTP</label>
        <div class="col-md-8 col-12">
          <div class="m-input-icon m-input-icon--right">
            <input type="text" id="ktp" name="ktp" class="form-control form-control-sm m-input" placeholder="KTP" value="<?=$pasien->ktp?>" readonly>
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
            <input type="text" id="sim" name="sim" class="form-control form-control-sm m-input" placeholder="SIM" value="<?=$pasien->sim?>" readonly>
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
            <input type="text" id="passport" name="passport" class="form-control form-control-sm m-input" placeholder="Passport" value="<?=$pasien->passport?>" readonly>
            <span class="m-input-icon__icon m-input-icon__icon--right">
              <span id="passport_icon"></span>
            </span>
          </div>
        </div>
      </div>
      <div class="form-group row">
        <label class="col-md-4 col-12 col-form-label">Alergi</label>
        <div class="col-md-8 col-12">
          <textarea id="alergi" name="alergi" class="form-control form-control-sm m-input" rows="6" placeholder="Alergi" style="height: 105px;" readonly><?=$pasien->alergi?></textarea>
        </div>
      </div>
    </div>
  </div>
  
  <div class="col-md-12 col-12">
    <div class="m-separator m-separator--dashed"></div>
    <div class="table-responsive">
      <table id="table-data-riwayat" class="table table-sm table-striped- table-bordered table-hover table-checkable dataTable">
        <thead>
          <tr>
            <th style="text-align: center;">No</th>
            <th style="text-align: center;">Tanggal</th>
            <th style="text-align: center;">Log</th>
            <th style="text-align: center;">Log ID</th>
            <th style="text-align: center;">nomor_referensi</th>
            <th style="text-align: center;">Action</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table> 
    </div>
  </div>
</div>

<script type="text/javascript">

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

  var tabel = $('#table-data-riwayat').DataTable({
    destroy:        true,
    paginate:       true,
    info:           true,
    sort:           true,
    processing:     true,
    serverSide:     true,
    order:          [[1, 'desc']],
    ajax:           {
                      headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                      url: "master/storeRiwayat",
                      method: 'POST',
                      data: {
                        'id' : $('#pasien_id').val()
                      }
                    },
    columns:        [
                      { data: 'DT_RowIndex',      class: 'text-center',   width: '40px',  orderable: false,  searchable: false },
                      { data: 'datetime',         class: 'text-center'},
                      { data: 'log_type'          },
                      { data: 'log_id'            },
                      { data: 'nomor_referensi'   },
                      { data: 'action',           class: 'text-center',   width: '60px',  orderable: false,  searchable: false }
                    ]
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
</script>