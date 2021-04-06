@extends('layouts.master')

@section('css')
<style>
  .card .separator-dashed, .card-light .separator-dashed {
    margin: 5px 0;
  }
</style>
@endsection

@section('body')
<div class="panel-header bg-primary-gradient">
  <div class="page-inner py-5">
    <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
      <div>
        <h2 class="text-white pb-2 fw-bold">Demografi</h2>
        <h5 class="text-white op-7 mb-3">RSIGM Sultan Agung</h5>
      </div>
      <div class="ml-md-auto py-2 py-md-0">
        <button type="button" onclick="window.location.reload()" class="btn btn-white btn-border btn-round mr-2" style="border: 2px solid white !important;">
          <i class="la flaticon-add-user"></i> Refresh
        </button>
        <button type="button" id="btn_filter_all" data-from="all" class="btn btn-white btn-border btn-round mr-2" style="border: 2px solid white !important;">
          <i class="la flaticon-reload"></i> Filter Semua Data
        </button>
      </div>
    </div>
  </div>
</div>
<div class="page-inner mt--5">

  <div class="row">
    <div class="col-md-6">
      <div class="card">
        <div class="card-header">
          <div class="card-title">Sebaran pasien berdasarkan jenis kelamin
            <button class="btn btn-success btn-sm float-right modal-btn" data-from="jeniskelamin"><i class="icon-calendar"></i></button>
          </div>
        </div>
        <div class="card-body" id="container-sebaranberdasarkanjeniskelamin">
            <canvas id="sebaranberdasarkanjeniskelamin"></canvas>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card">
        <div class="card-header">
          <div class="card-title">Sebaran pasien berdasarkan tipe pasien
            <button class="btn btn-success btn-sm float-right modal-btn" data-from="tipepasien"><i class="icon-calendar"></i></button>
          </div>
        </div>
        <div class="card-body" id="container-sebaranberdasarkantipepasien">
          <canvas id="sebaranberdasarkantipepasien"></canvas>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card">
        <div class="card-header">
          <div class="card-title">Sebaran pasien berdasarkan usia pasien
            <button class="btn btn-success btn-sm float-right modal-btn" data-from="usiapasien"><i class="icon-calendar"></i></button>
          </div>
        </div>
        <div class="card-body pb-0" id="container-sebaranberdasarkanusiapasien">
          <canvas id="sebaranberdasarkanusiapasien"></canvas>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card">
        <div class="card-header">
          <div class="card-title">Sebaran pasien berdasarkan pendidikan pasien
            <button class="btn btn-success btn-sm float-right modal-btn" data-from="pendidikanpasien"><i class="icon-calendar"></i></button>
          </div>
        </div>
        <div class="card-body pb-0" id="container-sebaranberdasarkanpendidikanpasien">
          <canvas id="sebaranberdasarkanpendidikanpasien"></canvas>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card">
        <div class="card-header">
          <div class="card-title">Sebaran pasien berdasarkan pekerjaan pasien
            <button class="btn btn-success btn-sm float-right modal-btn" data-from="pekerjaanpasien"><i class="icon-calendar"></i></button>
          </div>
        </div>
        <div class="card-body pb-0" id="container-sebaranberdasarkanpekerjaanpasien">
          <canvas id="sebaranberdasarkanpekerjaanpasien"></canvas>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="modal" id="demografiModal">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content ">
            <div id="header-modal" class="modal-header">
                <h4 class="modal-title" id="modal-title">Periode Demografi</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="form-detail" data-parsley-validate method="POST" action="">
                    {{ csrf_field() }}
                    <input type="hidden" name="fromdata" id="fromdata" value="">
                  <div class="row">
                      <div class="col-md-12">
                        <div class="form-group">
                          <label class="col-12 col-form-label" style="text-align: left;">Tanggal Awal</label>
                          <div class="col-12 p-0 input-group">
                            <input id="tanggal_awal" name="tanggal_awal" type="text" class="form-control tanggal" autocomplete="off" value="{{ date('01-m-Y') }}">
                            <div class="input-group-prepend">
                              <span class="input-group-text">
                              <i class="icon-calendar"></i>
                              </span>
                            </div>
                          </div>
                        </div>
                        <div class="form-group">
                          <label class="col-12 col-form-label" style="text-align: left;">Tanggal Akhir</label>
                          <div class="col-12 p-0 input-group">
                              <input id="tanggal_akhir" name="tanggal_akhir" type="text" class="form-control tanggal" autocomplete="off" value="{{ date('d-m-Y') }}">
                              <div class="input-group-prepend">
                                <span class="input-group-text">
                                <i class="icon-calendar"></i>
                                </span>
                              </div>
                          </div>
                        </div>
                      </div>
                  </div>
                </form>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Batal</button>
              <button id="btn-filter" type="button" class="btn btn-primary">Filter</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('javascript') 
<script src="{{ asset('atlantis/js/plugin/jquery-ui-touch-punch/jquery.ui.touch-punch.min.js') }}"></script>
<script src="{{ asset('atlantis/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js') }}"></script>
<script src="{{ asset('atlantis/js/plugin/jquery.sparkline/jquery.sparkline.min.js') }}"></script>
<script src="{{ asset('atlantis/js/plugin/chart.js/chart.min.js') }}"></script>
<script src="{{ asset('atlantis/js/atlantis.min.js') }}"></script>
<script>

    $(document).ready(function() {
        sebaranJenisKelamin(true);
        sebaranTipePasien(true);
        sebaranUsiaPasien(true);
        sebaranPendidikanPasien(true);
        sebaranPekerjaanPasien(true);
    })

    async function sebaranJenisKelamin(all = false) {
        var tipe = (all) ? '&type=all' : '';

        $.ajax({
            url: "{{ url('demografi/getSebaranJenisKelamin') }}?awal=" + $('#tanggal_awal').val() + '&akhir=' + $('#tanggal_akhir').val() + tipe,
            method: "GET",
            success: function (res) {
                var values = [];
                var labels = [];
                var title = 'Sebaran Berdasarkan Jenis Kelamin';

                $.each(res, function(idx, val) {
                    values.push(val.total);
                    labels.push(val.label);
                });

                var data = {
                    labels: labels,
                    datasets: [
                        {
                            label: title,
                            data: values,
                            backgroundColor: ["#50A3BF", "#E72E9D"] //
                        }
                    ]
                }

                render('pie', data, title, 'sebaranberdasarkanjeniskelamin')
            }
        })
    }

    async function sebaranTipePasien(all = false) {
        var tipe = (all) ? '&type=all' : '';

        $.ajax({
            url: "{{ url('demografi/getSebaranTipePasien') }}?awal=" + $('#tanggal_awal').val() + '&akhir=' + $('#tanggal_akhir').val() + tipe,
            method: "GET",
            success: function (res) {
                var values_lk = [];
                var values_pr = [];
                var labels = [];
                var colors_lk = [];
                var colors_pr = [];
                var title = 'Sebaran Berdasarkan Tipe Pasien';

                $.each(res, function(idx, val) {
                    if (val.jk == 'Perempuan') {
                        values_pr.push(val.total_jk);
                        colors_pr.push("#E72E9D")
                    } else {
                        values_lk.push(val.total_jk);
                        colors_lk.push("#50A3BF")
                    }

                    if (!labels.includes(val.label)) {
                        labels.push(val.label);
                    }
                });

                var data = {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Perempuan',
                            data: values_pr,
                            backgroundColor: colors_pr
                        },
                        {
                            label: 'Laki-laki',
                            data: values_lk,
                            backgroundColor: colors_lk
                        }
                    ]
                }

                render('bar', data, title, 'sebaranberdasarkantipepasien')
            }
        })
    }

    async function sebaranUsiaPasien(all = false) {
        var tipe = (all) ? '&type=all' : '';

        $.ajax({
            url: "{{ url('demografi/getSebaranUsiaPasien') }}?awal=" + $('#tanggal_awal').val() + '&akhir=' + $('#tanggal_akhir').val() + tipe,
            method: "GET",
            success: function (res) {
                var values_lk = [];
                var values_pr = [];
                var labels = [];
                var colors_lk = [];
                var colors_pr = [];
                var title = 'Sebaran Berdasarkan Usia Pasien';

                $.each(res, function(idx, val) {
                    if (val.jk == 'Perempuan') {
                        values_pr.push(val.total);
                        colors_pr.push("#E72E9D")
                    } else {
                        values_lk.push(val.total);
                        colors_lk.push("#50A3BF")
                    }

                    if (!labels.includes(val.label)) {
                        labels.push(val.label);
                    }
                });

                var data = {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Perempuan',
                            data: values_pr,
                            backgroundColor: colors_pr
                        },
                        {
                            label: 'Laki-laki',
                            data: values_lk,
                            backgroundColor: colors_lk
                        }
                    ]
                }

                render('bar', data, title, 'sebaranberdasarkanusiapasien')
            }
        })
    }

    async function sebaranPendidikanPasien(all = false) {
        var tipe = (all) ? '&type=all' : '';

        $.ajax({
            url: "{{ url('demografi/getSebaranPendidikanPasien') }}?awal=" + $('#tanggal_awal').val() + '&akhir=' + $('#tanggal_akhir').val() + tipe,
            method: "GET",
            success: function (res) {
                var values_lk = [];
                var values_pr = [];
                var labels = [];
                var colors_lk = [];
                var colors_pr = [];
                var title = 'Sebaran Berdasarkan Pendidikan Pasien';

                $.each(res, function(idx, val) {
                    if (val.jk == 'Perempuan') {
                        values_pr.push(val.total);
                        colors_pr.push("#E72E9D")
                    } else {
                        values_lk.push(val.total);
                        colors_lk.push("#50A3BF")
                    }

                    if (!labels.includes(val.label)) {
                        labels.push(val.label);
                    }
                });

                var data = {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Perempuan',
                            data: values_pr,
                            backgroundColor: colors_pr
                        },
                        {
                            label: 'Laki-laki',
                            data: values_lk,
                            backgroundColor: colors_lk
                        }
                    ]
                }

                render('bar', data, title, 'sebaranberdasarkanpendidikanpasien')
            }
        })
    }

    async function sebaranPekerjaanPasien(all = false) {
        var tipe = (all) ? '&type=all' : '';

        $.ajax({
            url: "{{ url('demografi/getSebaranPekerjaanPasien') }}?awal=" + $('#tanggal_awal').val() + '&akhir=' + $('#tanggal_akhir').val() + tipe,
            method: "GET",
            success: function (res) {
                var values_lk = [];
                var values_pr = [];
                var labels = [];
                var colors_lk = [];
                var colors_pr = [];
                var title = 'Sebaran Berdasarkan Pekerjaan Pasien';

                $.each(res, function(idx, val) {
                    if (val.jk == 'Perempuan') {
                        values_pr.push(val.total);
                        colors_pr.push("#E72E9D")
                    } else {
                        values_lk.push(val.total);
                        colors_lk.push("#50A3BF")
                    }

                    if (!labels.includes(val.label)) {
                        labels.push(val.label);
                    }
                });

                var data = {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Perempuan',
                            data: values_pr,
                            backgroundColor: colors_pr
                        },
                        {
                            label: 'Laki-laki',
                            data: values_lk,
                            backgroundColor: colors_lk
                        }
                    ]
                }

                render('bar', data, title, 'sebaranberdasarkanpekerjaanpasien')
            }
        })
    }



    async function render(type, data, title, element) {
        var config = {
            type: type,
            data: data,
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                    },
                    title: {
                        display: true,
                        text: title
                    }
                },
                scales: {
                    y: {
                        weight: 1,
                        ticks: {
                            stepSize: 1
                        },
                        scaleLabel: {
                            display: true,
                            labelString: 'probability'
                        }
                    }
                }
            },
        };

        $('#' + element).remove();
        $('#container-' + element).append("<canvas id='"+element+"'></canvas>");
        var destination = document.getElementById(element).getContext('2d');
        var chart = new Chart(destination, config)
    }

    $(document).on('click', '.modal-btn', function() {
        var fromdata = $(this).data('from');
        $('#fromdata').val("");
        $('#fromdata').val(fromdata);
        $('#demografiModal').modal('show');
    })

    $('#btn_filter_all').on('click', function() {
        var fromdata = $(this).data('from');
        $('#fromdata').val("");
        $('#fromdata').val(fromdata);
        $('#demografiModal').modal('show');
    })

    $("#btn-filter").on('click', function() {
        var fromdata = $('#fromdata').val();
        filterData(fromdata);
        $('#demografiModal').modal('hide');
    })

    function filterData(fromdata) {
        switch(fromdata) {
            case 'jeniskelamin':
                sebaranJenisKelamin();
                break;
            case 'tipepasien':
                sebaranTipePasien();
                break;
            case 'usiapasien':
                sebaranUsiaPasien();
                break;
            case 'pendidikanpasien':
                sebaranPendidikanPasien();
                break;
            case 'pekerjaanpasien':
                sebaranPekerjaanPasien();
                break;
            case 'all':
                filterAllData();
        }
    }

    function filterAllData() {
        sebaranJenisKelamin(false);
        sebaranTipePasien(false);
        sebaranUsiaPasien(false);
        sebaranPendidikanPasien(false);
        sebaranPekerjaanPasien(false);
    }
</script>
@endpush
