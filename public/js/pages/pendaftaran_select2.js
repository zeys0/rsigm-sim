$('#mahasiswa_id').select2({
  ajax: {
    url: '{{ url("master/optionMahasiswa") }}',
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
  placeholder: '-- Pilih Nama Mahasiswa --',
  minimumInputLength: 0,
  templateResult: formatRepoMahasiswa,
  templateSelection: formatRepoMahasiswaSelection
});

function formatRepoMahasiswa(repo) {
  if (repo.loading) {
    return repo.text;
  }

  var $container = $(
    "<div class='select2-result-repository clearfix'>" +
    "<div class='select2-result-repository__meta'>" +
    "<div class='select2-result-repository__title' style='font-weight: bold;'></div>" +
    "<div class='select2-result-repository__statistics'>" +
    "<div class='select2-result-repository__number'>NIM: </div>" +
    "<div class='select2-result-repository__money'><i class='fas fa-money-bill'></i> </div>" +
    "</div>" +
    "</div>" +
    "</div>"
  );

  $container.find(".select2-result-repository__title").text(repo.name);
  $container.find(".select2-result-repository__number").append(repo.username);
  $container.find(".select2-result-repository__money").append(numeral(repo.deposit).format('0,0'));

  return $container;
}

function formatRepoMahasiswaSelection(repo) {
  return repo.name || repo.name;
}

$('#supervisor_id').select2({
  ajax: {
    url: '{{ url("master/optionDokter") }}',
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
  placeholder: '-- Pilih Nama Supervisor --',
  minimumInputLength: 0,
  templateResult: formatRepoSupervisor,
  templateSelection: formatRepoSupervisorSelection
});

function formatRepoSupervisor(repo) {
  if (repo.loading) {
    return repo.text;
  }

  var $container = $(
    "<div class='select2-result-repository clearfix'>" +
    "<div class='select2-result-repository__meta'>" +
    "<div class='select2-result-repository__title' style='font-weight: bold;'></div>" +
    "<div class='select2-result-repository__statistics'>" +
    "<div class='select2-result-repository__username'> </div>" +
    "</div>" +
    "</div>" +
    "</div>"
  );

  $container.find(".select2-result-repository__title").text(repo.name);

  return $container;
}

function formatRepoSupervisorSelection(repo) {
  return repo.name || repo.name;
}

$('#pasien_id').select2({
  ajax: {
    url: $('#source-data-pasien').val(),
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
    cache: false
  },
  placeholder: '-- Pilih Nama Pasien --',
  minimumInputLength: 0,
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

function identitasOption() {
  $('#ktp').val('');
  $('#sim').val('');
  $('#passport').val('');
  switch ($('#identitas').val()) {
    case 'KTP':
      $('#identitas-ktp').show();
      $('#identitas-sim').hide();
      $('#identitas-passport').hide();
      break;

    case 'SIM':
      $('#identitas-ktp').hide();
      $('#identitas-sim').show();
      $('#identitas-passport').hide();
      break;

    case 'Passport':
      $('#identitas-ktp').hide();
      $('#identitas-sim').hide();
      $('#identitas-passport').show();
      break;

    default:
      $('#identitas-ktp').show();
      $('#identitas-sim').hide();
      $('#identitas-passport').hide();
      break;
  }
};

$('#provinsi_id').select2({
  ajax: {
    url: '{{ url("wilayah/provinsi") }}',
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
  placeholder: '-- Pilih Provinsi --',
  minimumInputLength: 0,
  templateResult: formatRepoWilayahProvinsi,
  templateSelection: formatRepoSelection
}).on('change', function () {
  var data = $(this).find('option:selected').text();
  $('#provinsi_nama').val(data);
});

function formatRepoWilayahProvinsi(repo) {
  if (repo.loading) {
    return repo.text;
  }

  var $container = $(
    "<div class='select2-result-repository clearfix'>" +
    "<div class='select2-result-repository__meta'>" +
    "<div id='provinsi_nama' class='select2-result-repository__title' style='font-weight: bold;'></div>" +
    "</div>" +
    "</div>" +
    "</div>"
  );

  $container.find(".select2-result-repository__title").text(repo.nama);

  return $container;
}

$('#kota_id').select2({
  ajax: {
    url: '{{ url("wilayah/kota") }}',
    dataType: 'json',
    delay: 500,
    data: function (params) {
      return {
        q: params.term, // search term
        provinsi_id: $('#provinsi_id').val(),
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
  placeholder: '-- Pilih Kota --',
  minimumInputLength: 0,
  templateResult: formatRepoWilayahKota,
  templateSelection: formatRepoSelection
}).on('change', function () {
  var data = $(this).find('option:selected').text();
  $('#kota_nama').val(data);
});

function formatRepoWilayahKota(repo) {
  if (repo.loading) {
    return repo.text;
  }

  var $container = $(
    "<div class='select2-result-repository clearfix'>" +
    "<div class='select2-result-repository__meta'>" +
    "<div id='kota_nama' class='select2-result-repository__title' style='font-weight: bold;'></div>" +
    "<div class='select2-result-repository__address'><i class='icon-map'></i> </div>" +
    "</div>" +
    "</div>" +
    "</div>"
  );

  $container.find(".select2-result-repository__title").text(repo.nama);
  $container.find(".select2-result-repository__address").append('PROVINSI : ' + repo.wilayah_provinsi.nama);

  return $container;
}

$('#kecamatan_id').select2({
  ajax: {
    url: '{{ url("wilayah/kecamatan") }}',
    dataType: 'json',
    delay: 500,
    data: function (params) {
      return {
        q: params.term, // search term
        provinsi_id: $('#provinsi_id').val(),
        kota_id: $('#kota_id').val(),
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
  placeholder: '-- Pilih Kecamatan --',
  minimumInputLength: 0,
  templateResult: formatRepoWilayahKecamatan,
  templateSelection: formatRepoSelection
}).on('change', function () {
  var data = $(this).find('option:selected').text();
  $('#kecamatan_nama').val(data);
});

function formatRepoWilayahKecamatan(repo) {
  if (repo.loading) {
    return repo.text;
  }

  var $container = $(
    "<div class='select2-result-repository clearfix'>" +
    "<div class='select2-result-repository__meta'>" +
    "<div id='kecamatan_id' class='select2-result-repository__title' style='font-weight: bold;'></div>" +
    "<div class='select2-result-repository__address'><i class='icon-map'></i> </div>" +
    "<div class='select2-result-repository__birthday'><i class='icon-present'></i> </div>" +
    "</div>" +
    "</div>" +
    "</div>"
  );

  $container.find(".select2-result-repository__title").text(repo.nama);
  $container.find(".select2-result-repository__address").append('PROVINSI : ' + repo.wilayah_kota.wilayah_provinsi
    .nama);
  $container.find(".select2-result-repository__birthday").append('KOTA : ' + repo.wilayah_kota.nama);

  return $container;
}

$('#kelurahan_id').select2({
  ajax: {
    url: '{{ url("wilayah/kelurahan") }}',
    dataType: 'json',
    delay: 500,
    data: function (params) {
      return {
        q: params.term, // search term
        provinsi_id: $('#provinsi_id').val(),
        kota_id: $('#kota_id').val(),
        kecamatan_id: $('#kecamatan_id').val(),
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
  placeholder: '-- Pilih Kelurahan --',
  minimumInputLength: 0,
  templateResult: formatRepoWilayahKelurahan,
  templateSelection: formatRepoSelection
}).on('change', function () {
  var data = $(this).find('option:selected').text();
  $('#kelurahan_nama').val(data);
});

function formatRepoWilayahKelurahan(repo) {
  if (repo.loading) {
    return repo.text;
  }

  var $container = $(
    "<div class='select2-result-repository clearfix'>" +
    "<div class='select2-result-repository__meta'>" +
    "<div id='kelurahan_nama' class='select2-result-repository__title' style='font-weight: bold;'></div>" +
    "<div class='select2-result-repository__address'><i class='icon-map'></i> </div>" +
    "<div class='select2-result-repository__birthday'><i class='icon-present'></i> </div>" +
    "<div class='select2-result-repository__phone'><i class='icon-note'></i> </div>" +
    "</div>" +
    "</div>" +
    "</div>"
  );

  $container.find(".select2-result-repository__title").text(repo.nama);
  $container.find(".select2-result-repository__address").append('PROVINSI : ' + repo.wilayah_kecamatan
    .wilayah_kota.wilayah_provinsi.nama);
  $container.find(".select2-result-repository__birthday").append('KOTA : ' + repo.wilayah_kecamatan.wilayah_kota
    .nama);
  $container.find(".select2-result-repository__phone").append('KECAMATAN : ' + repo.wilayah_kecamatan.nama);

  return $container;
}

function formatRepoSelection(repo) {
  return repo.nama || repo.nama;
}
