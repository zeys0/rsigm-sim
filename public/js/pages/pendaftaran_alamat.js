// btn simpanProvinsi
$('#btn-simpanProvinsi').on('click', function () {
  if ($('#form-tambahProvinsi').parsley().validate() == true) {
    $('#overlay').show();
    $('#form-tambahProvinsi').ajaxForm({
      success: function (response) {
        if (response.status == true) {
          swal({
            title: response.message,
            type: 'success',
            icon: 'success'
          });
          $('#form-tambahProvinsi')[0].reset();
          $('#provinsiModal').modal('hide');
        } else {
          swal({
            title: response.message,
            type: 'error',
            icon: 'error'
          });
        }
        $('#overlay').hide();
      },
      error: function (jqXHR, textStatus, errorThrown) {
        if (jqXHR.status == 422) {
          swal({
            title: jqXHR.responseJSON.message,
            text: Object.values(jqXHR.responseJSON.errors).map(
              error => error[0]).join('\n'),
            type: 'error',
            icon: 'error'
          });
        }
        $('#overlay').hide();
      }
    }).submit();
  }
});

// btn simpanKota
$('#btn-simpanKota').on('click', function () {
  if ($('#form-tambahKota').parsley().validate() == true) {
    $('#overlay').show();
    $('#form-tambahKota').ajaxForm({
      success: function (response) {
        if (response.status == true) {
          swal({
            title: response.message,
            type: 'success',
            icon: 'success'
          });
          $('#form-tambahKota')[0].reset();
          $('#kotaModal').modal('hide');
        } else {
          swal({
            title: response.message,
            type: 'error',
            icon: 'error'
          });
        }
        $('#overlay').hide();
      },
      error: function (jqXHR, textStatus, errorThrown) {
        if (jqXHR.status == 422) {
          swal({
            title: jqXHR.responseJSON.message,
            text: Object.values(jqXHR.responseJSON.errors).map(
              error => error[0]).join('\n'),
            type: 'error',
            icon: 'error'
          });
        }
        $('#overlay').hide();
      }
    }).submit();
  }
});

// btn simpanKecamatan
$('#btn-simpanKecamatan').on('click', function () {
  if ($('#form-tambahKecamatan').parsley().validate() == true) {
    $('#overlay').show();
    $('#form-tambahKecamatan').ajaxForm({
      success: function (response) {
        if (response.status == true) {
          swal({
            title: response.message,
            type: 'success',
            icon: 'success'
          });
          $('#form-tambahKecamatan')[0].reset();
          $('#kecamatanModal').modal('hide');
        } else {
          swal({
            title: response.message,
            type: 'error',
            icon: 'error'
          });
        }
        $('#overlay').hide();
      },
      error: function (jqXHR, textStatus, errorThrown) {
        if (jqXHR.status == 422) {
          swal({
            title: jqXHR.responseJSON.message,
            text: Object.values(jqXHR.responseJSON.errors).map(
              error => error[0]).join('\n'),
            type: 'error',
            icon: 'error'
          });
        }
        $('#overlay').hide();
      }
    }).submit();
  }
});

// btn simpanKelurahan
$('#btn-simpanKelurahan').on('click', function () {
  if ($('#form-tambahKelurahan').parsley().validate() == true) {
    $('#overlay').show();
    $('#form-tambahKelurahan').ajaxForm({
      success: function (response) {
        if (response.status == true) {
          swal({
            title: response.message,
            type: 'success',
            icon: 'success'
          });
          $('#form-tambahKelurahan')[0].reset();
          $('#kelurahanModal').modal('hide');
        } else {
          swal({
            title: response.message,
            type: 'error',
            icon: 'error'
          });
        }
        $('#overlay').hide();
      },
      error: function (jqXHR, textStatus, errorThrown) {
        if (jqXHR.status == 422) {
          swal({
            title: jqXHR.responseJSON.message,
            text: Object.values(jqXHR.responseJSON.errors).map(
              error => error[0]).join('\n'),
            type: 'error',
            icon: 'error'
          });
        }
        $('#overlay').hide();
      }
    }).submit();
  }
});

//button tambah provinsi, menampilkan modal
$('#btn-tambahProvinsi').on('click', function () {
  $('#header-modal').css('background-color', '#31CE36');
  $('#header-modal').css('color', '#fff');
  $('#modal-title').html('Tambah Provinsi');
  $('#form-tambahProvinsi')[0].reset();
  $('#form-tambahProvinsi').parsley().validate();
  $('#provinsiModal').modal('show');
});

//button tambah kota, menampilkan modal
$('#btn-tambahKota').on('click', function () {
  $('#header-modal').css('background-color', '#31CE36');
  $('#header-modal').css('color', '#fff');
  $('#modal-title').html('Tambah Kota');
  $('#form-tambahKota')[0].reset();
  var data = $('#provinsi_id').select2('data')
  if (data.length > 0) {
    $('#provinsiKota').val(data[0].id);
    $('#provinsiKotaNama').val(data[0].text);
    $('#form-tambahKota').parsley().validate();
    $('#kotaModal').modal('show');
  } else {
    swal({
      title: "Silakan Pilih Provinsi Dulu",
      type: 'error',
      icon: 'error',
    });
  }
});

//button tambah kecamatan, menampilkan modal
$('#btn-tambahKecamatan').on('click', function () {
  $('#header-modal').css('background-color', '#31CE36');
  $('#header-modal').css('color', '#fff');
  $('#modal-title').html('Tambah Kecamatan');
  $('#form-tambahKecamatan')[0].reset();
  var data = $('#provinsi_id').select2('data')
  var data2 = $('#kota_id').select2('data')
  if (data.length > 0 && data2.length > 0) {
    $('#provinsiKotaNama2').val(data[0].text);
    $('#kotaKecamatan').val(data2[0].id);
    $('#kotaKecamatanNama').val(data2[0].text);
    $('#form-tambahKecamatan').parsley().validate();
    $('#kecamatanModal').modal('show');
  } else {
    swal({
      title: "Silakan pilih provinsi dan kota dulu",
      type: 'error',
      icon: 'error',
    });
  }
});

//button tambah kelurahan, menampilkan modal
$('#btn-tambahKelurahan').on('click', function () {
  $('#header-modal').css('background-color', '#31CE36');
  $('#header-modal').css('color', '#fff');
  $('#modal-title').html('Tambah Kelurahan');
  $('#form-tambahKelurahan')[0].reset();
  var data = $('#provinsi_id').select2('data')
  var data2 = $('#kota_id').select2('data')
  var data3 = $('#kecamatan_id').select2('data')
  if (data.length > 0 && data2.length > 0 && data3.length > 0) {
    $('#provinsiKotaNama3').val(data[0].text);
    $('#kotaKecamatanNama2').val(data2[0].text);
    $('#kecamatanKelurahan').val(data3[0].id);
    $('#kecamatanKelurahanNama').val(data3[0].text);
    $('#form-tambahKelurahan').parsley().validate();
    $('#kelurahanModal').modal('show');
  } else {
    swal({
      title: "Silakan pilih provinsi, kota, dan kecamatan dulu",
      type: 'error',
      icon: 'error',
    });
  }
});
