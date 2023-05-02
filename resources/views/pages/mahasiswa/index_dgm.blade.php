@extends('layouts.master')

@section('body')
<div class="panel-header bg-primary-gradient">
    <div class="page-inner py-5">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
            <div>
                <h2 class="text-white pb-2 fw-bold">Dashboard</h2>
                <h5 class="text-white op-7 mb-3">Dokter Gigi Muda (DGM)</h5>
            </div>
        </div>
    </div>
</div>
<div class="page-inner mt--5">
    <div class="row mt--2">
        <div class="col-md-4">
            <div class="card full-height">
                <div class="card-header">
                    <h3>Saldo</h3>
                </div>
                <div class="card-body">
                    <h3>Rp{{ Auth()->user()->created_at <= '2022-09-01 00:00:00' ? number_format(Auth()->user()->deposit) : 0}}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card full-height">
                <div class="card-header">
                    <h3>Pengeluaran Bulan Ini</h3>
                </div>
                <div class="card-body">
                    <h3>Rp{{ $dataPengeluaran }}</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="card full-height">
                <div class="card-header">
                    <h3>Grafik Pengeluaran Bulanan Semester {{ $semester }}</h3>
                </div>
                <div class="card-body">
                    <canvas id="grafik-bulanan-dgm-bulanan"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-12">
            <div class="card full-height">
                <div class="card-header">
                    <h3>10 Transaksi Terakhir</h3>
                </div>
                <div class="card-body">
                    <div class="table-responseive">
                        <table class="table">
                            <thead>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Keterangan</th>
                                <th>Masuk</th>
                                <th>Keluar</th>
                                <th>Saldo</th>
                            </thead>
                            <tbody>
                                @if($listTransaksi)
                                    @foreach($listTransaksi as $transaksi)
                                      <!-- untuk mahasiswa September 2022, deposit in out dan saldo dibuat 0 -->
                                      @if (Auth()->user()->created_at >= '2022-09-01 00:00:00')
                                        @php
                                          $transaksi->deposit_in = 0;
                                          $transaksi->deposit_out = 0;
                                          $transaksi->saldo = 0;
                                        @endphp
                                      @endif
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ date('d M Y', strtotime($transaksi->tanggal)) }}</td>
                                            <td>
                                              @foreach(explode(',', $transaksi->tindakan) as $list)
                                                @if ($list == "Deposit masuk")
                                                  "Top Up Prospektif"
                                                @else
                                                  - {{ $list }} <br>
                                                @endif
                                              @endforeach
                                            </td>
                                            <td>{{ number_format($transaksi->deposit_in) }}</td>
                                            <td>{{ number_format($transaksi->deposit_out) }}</td>
                                            <td>{{ number_format($transaksi->saldo) }}</td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="6" style="text-align: center;">Belum ada data</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('javascript')
<script src="{{ asset('atlantis/js/plugin/chart.js/chart.min.js') }}"></script>
<script>
    @if($semester == 'Genap')
        var bulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni'];
    @elseif ($semester == 'Ganjil')
        var bulan = ['Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    @endif

    var chart = $('#grafik-bulanan-dgm-bulanan');
    var config = {
        type: 'line',
        data: {
            labels: bulan,
            datasets: [{
                label: 'Pengeluaran',
                borderColor: "#1d7af3",
                pointBorderColor: "#FFF",
                pointBackgroundColor: "#1d7af3",
                pointBorderWidth: 2,
                pointHoverRadius: 4,
                pointHoverBorderWidth: 1,
                pointRadius: 4,
                backgroundColor: 'transparent',
                fill: true,
                borderWidth: 2,
                data: [{{ implode(",", $riwayatPengeluaran) }}]
            }]
        },
        options : {
            responsive: true,
            scales: {
                yAxes: [{
                ticks: {
                    beginAtZero:true,
                    stepSize: 10
                }
                }]
            },
            maintainAspectRatio: false,
            legend: {
                position: 'bottom',
                display: false,
                labels : {
                padding: 10,
                fontColor: '#1d7af3',
                }
            },
            tooltips: {
                bodySpacing: 4,
                mode:"nearest",
                intersect: 0,
                position:"nearest",
                xPadding:10,
                yPadding:10,
                caretPadding:10
            },
            layout:{
                padding:{left:15,right:15,top:15,bottom:15}
            }
        }
    }
    var finalChart = new Chart(chart, config);
</script>

@endpush
