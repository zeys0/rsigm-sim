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
      </div>
    </div>
  </div>
</div>
<div class="page-inner mt--5">

  <div class="row">
    <div class="col-md-6">
      <div class="card">
        <div class="card-header">
          <div class="card-title">Sebaran pasien berdasarkan jenis kelamin</div>
        </div>
        <div class="card-body">
            <canvas id="sebaranberdasarkanjeniskelamin"></canvas>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card">
        <div class="card-header">
          <div class="card-title">Sebaran pasien berdasarkan tipe pasien</div>
        </div>
        <div class="card-body">
          <canvas id="sebaranberdasarkantipepasien"></canvas>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card">
        <div class="card-header">
          <div class="card-title">Sebaran pasien berdasarkan usia pasien</div>
        </div>
        <div class="card-body pb-0">
          <canvas id="sebaranberdasarkanusiapasien"></canvas>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card">
        <div class="card-header">
          <div class="card-title">Sebaran pasien berdasarkan pendidikan pasien</div>
        </div>
        <div class="card-body pb-0">
          <canvas id="sebaranberdasarkanpendidikanpasien"></canvas>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card">
        <div class="card-header">
          <div class="card-title">Sebaran pasien berdasarkan pekerjaan pasien</div>
        </div>
        <div class="card-body pb-0">
          <canvas id="sebaranberdasarkanpekerjaanpasien"></canvas>
        </div>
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
        sebaranJenisKelamin();
        sebaranTipePasien();
        sebaranUsiaPasien();
        sebaranPendidikanPasien();
        sebaranPekerjaanPasien();
    })

    async function sebaranJenisKelamin() {
        $.ajax({
            url: "{{ url('demografi/getSebaranJenisKelamin') }}",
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

    async function sebaranTipePasien() {
        $.ajax({
            url: "{{ url('demografi/getSebaranTipePasien') }}",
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

    async function sebaranUsiaPasien() {
        $.ajax({
            url: "{{ url('demografi/getSebaranUsiaPasien') }}",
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

    async function sebaranPendidikanPasien() {
        $.ajax({
            url: "{{ url('demografi/getSebaranPendidikanPasien') }}",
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

    async function sebaranPekerjaanPasien() {
        $.ajax({
            url: "{{ url('demografi/getSebaranPekerjaanPasien') }}",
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
            },
        };

        var destination = document.getElementById(element).getContext('2d');
        var chart = new Chart(destination, config)
    }

    function generateColor() {
        var r = Math.floor(Math.random() * 255);
        var g = Math.floor(Math.random() * 255);
        var b = Math.floor(Math.random() * 255);
        return "rgb(" + r + "," + g + "," + b + ")";
    }
</script>
@endpush
