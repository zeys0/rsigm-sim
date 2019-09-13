<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="description" content="Sistem Informasi Manajemen Rumah Sakit Gigi dan Mulut">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>RSIGM Sultan Agung</title>
    <link rel="icon" href="{{ asset('assets/img/favicon.png') }}" type="image/x-icon" />
    
    <script src="{{ asset('atlantis/js/plugin/webfont/webfont.min.js')}}"></script>
    <script>
      WebFont.load({
        google: { "families": ["Lato:300,400,700,900"] },
        custom: {
          "families": [
            "Flaticon",
            "Font Awesome 5 Solid",
            "Font Awesome 5 Regular",
            "Font Awesome 5 Brands",
            "simple-line-icons"
          ],
          urls: ["{{ asset('atlantis/css/fonts.min.css') }}"]
        },
        active: function () {
          sessionStorage.fonts = true;
        }
      });
    </script>

    <link rel="stylesheet" href="{{ asset('atlantis/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('atlantis/css/atlantis.min.css') }}">
    <style>
      .sidebar.sidebar-style-2 .nav.nav-primary>.nav-item.active>a {
        background: #28a745!important;
        box-shadow: 4px 4px 10px 0 rgba(0,0,0,.1),4px 4px 15px -5px rgba(21,114,232,.4)!important;
      }

      .bg-primary-gradient {
        background: linear-gradient(-45deg,#57ca71,#28a745)!important;
      }

      .pb-5, .py-5 {
        padding-bottom: 2rem!important;
      }
      
      .pt-5, .py-5 {
        padding-top: 1.5rem!important;
      }

      .main-panel>.content {
        min-height: 82vh;
      }

      @media (min-width: 992px) {
        .page-inner {
          padding-right: 1rem;
          padding-left: 1rem;
        }
      }
    </style>
    @yield("css")
  </head>

  <body>
    <div class="wrapper">
      <div class="main-header">
        <div class="logo-header" data-background-color="white">
          <a href="{{ url('/') }}" class="logo">
            <img src="{{ asset('assets/img/logo_rsi.png') }}" alt="navbar brand" class="navbar-brand" style="width: 160px;">
          </a>
          <button class="navbar-toggler sidenav-toggler ml-auto" type="button" data-toggle="collapse"
            data-target="collapse" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon">
              <i class="icon-menu"></i>
            </span>
          </button>
          <button class="topbar-toggler more"><i class="icon-options-vertical"></i></button>
          <div class="nav-toggle">
            <button class="btn btn-toggle toggle-sidebar">
              <i class="icon-menu"></i>
            </button>
          </div>
        </div>

        <nav class="navbar navbar-header navbar-expand-lg" data-background-color="white">
          <div class="container-fluid">
            <ul class="navbar-nav topbar-nav ml-md-auto align-items-center">
              <li class="nav-item dropdown hidden-caret">
                <a class="dropdown-toggle profile-pic" data-toggle="dropdown" href="#" aria-expanded="false">
                  <div class="avatar-sm" style="border: 1px solid #28a745; border-radius: 20px; padding: 3px;">
                    <img src="{{ asset('atlantis/img/doctor_male.png') }}" alt="..." class="avatar-img rounded-circle">
                  </div>
                </a>
                <ul class="dropdown-menu dropdown-user animated fadeIn">
                  <div class="dropdown-user-scroll scrollbar-outer">
                    <li>
                      <div class="user-box">
                        <div class="avatar-lg" style="border: 1px solid #28a745; border-radius: 30px; padding: 3px;">
                          <img src="{{ asset('atlantis/img/doctor_male.png') }}" alt="image profile" class="avatar-img rounded">
                        </div>
                        <div class="u-text">
                          <h4>Hizrian</h4>
                          <p class="text-muted">hello@example.com</p>
                        </div>
                      </div>
                    </li>
                    <li>
                      <div class="dropdown-divider"></div>
                      <a class="dropdown-item" href="#">Ganti Password</a>
                      <div class="dropdown-divider"></div>
                      <a class="dropdown-item" href="#">Logout</a>
                    </li>
                  </div>
                </ul>
              </li>
            </ul>
          </div>
        </nav>
      </div>

      @include("layouts.sidebar_a")

      <div class="main-panel">
        <div class="content">
          <div class="panel-header bg-primary-gradient">
            <div class="page-inner py-5">
              <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
                <div>
                  <h2 class="text-white pb-2 fw-bold">Dashboard</h2>
                  <h5 class="text-white op-7 mb-3">Dashboard Utama RSGM Sultan Agung</h5>
                </div>
                <div class="ml-md-auto py-2 py-md-0">
                  <a href="#" class="btn btn-white btn-border btn-round mr-2" style="border: 2px solid white !important;">
                    <i class="la flaticon-add-user"></i> Pendaftaran
                  </a>
                </div>
              </div>
            </div>
          </div>
          <div class="page-inner mt--5">
            <div class="row mt--2">
              <div class="col-md-6">
                <div class="card full-height">
                  <div class="card-body">
                    <div class="card-title">Overall statistics</div>
                    <div class="card-category">Daily information about statistics in system</div>
                    <div class="d-flex flex-wrap justify-content-around pb-2 pt-4">
                      <div class="px-2 pb-2 pb-md-0 text-center">
                        <div id="circles-1"></div>
                        <h6 class="fw-bold mt-3 mb-0">New Users</h6>
                      </div>
                      <div class="px-2 pb-2 pb-md-0 text-center">
                        <div id="circles-2"></div>
                        <h6 class="fw-bold mt-3 mb-0">Sales</h6>
                      </div>
                      <div class="px-2 pb-2 pb-md-0 text-center">
                        <div id="circles-3"></div>
                        <h6 class="fw-bold mt-3 mb-0">Subscribers</h6>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="card full-height">
                  <div class="card-body">
                    <div class="card-title">Total income & spend statistics</div>
                    <div class="row py-3">
                      <div class="col-md-4 d-flex flex-column justify-content-around">
                        <div>
                          <h6 class="fw-bold text-uppercase text-success op-8">Total Income</h6>
                          <h3 class="fw-bold">$9.782</h3>
                        </div>
                        <div>
                          <h6 class="fw-bold text-uppercase text-danger op-8">Total Spend</h6>
                          <h3 class="fw-bold">$1,248</h3>
                        </div>
                      </div>
                      <div class="col-md-8">
                        <div id="chart-container">
                          <canvas id="totalIncomeChart"></canvas>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <footer class="footer">
          <div class="container-fluid">
            <nav class="pull-left">
              <ul class="nav">
                <li class="nav-item">
                  <a class="nav-link" href="#">
                    RSIGM Sultan Agung Web Apps © 2018 - 2019
                  </a>
                </li>
              </ul>
            </nav>
            <div class="copyright ml-auto">
              2018, made with <i class="fa fa-heart heart text-danger"></i> by <a
                href="https://www.themekita.com">ThemeKita</a>
            </div>
          </div>
        </footer>
      </div>
    </div>
    <!--   Core JS Files   -->
    <script src="{{ asset('atlantis/js/core/jquery.3.2.1.min.js') }}"></script>
    <script src="{{ asset('atlantis/js/core/popper.min.js') }}"></script>
    <script src="{{ asset('atlantis/js/core/bootstrap.min.js') }}"></script>

    <!-- jQuery UI -->
    <script src="{{ asset('atlantis/js/plugin/jquery-ui-1.12.1.custom/jquery-ui.min.js') }}"></script>
    <script src="{{ asset('atlantis/js/plugin/jquery-ui-touch-punch/jquery.ui.touch-punch.min.js') }}"></script>

    <!-- jQuery Scrollbar -->
    <script src="{{ asset('atlantis/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js') }}"></script>

    <!-- Chart JS -->
    <script src="{{ asset('atlantis/js/plugin/chart.js/chart.min.js') }}"></script>

    <!-- jQuery Sparkline -->
    <script src="{{ asset('atlantis/js/plugin/jquery.sparkline/jquery.sparkline.min.js') }}"></script>

    <!-- Chart Circle -->
    <script src="{{ asset('atlantis/js/plugin/chart-circle/circles.min.js') }}"></script>

    <!-- Datatables -->
    <script src="{{ asset('atlantis/js/plugin/datatables/datatables.min.js') }}"></script>

    <!-- Bootstrap Notify -->
    <script src="{{ asset('atlantis/js/plugin/bootstrap-notify/bootstrap-notify.min.js') }}"></script>

    <!-- jQuery Vector Maps -->
    <script src="{{ asset('atlantis/js/plugin/jqvmap/jquery.vmap.min.js') }}"></script>
    <script src="{{ asset('atlantis/js/plugin/jqvmap/maps/jquery.vmap.world.js') }}"></script>

    <!-- Sweet Alert -->
    <script src="{{ asset('atlantis/js/plugin/sweetalert/sweetalert.min.js') }}"></script>

    <!-- Atlantis JS -->
    <script src="{{ asset('atlantis/js/atlantis.min.js') }}"></script>
    <script>
      Circles.create({
        id: 'circles-1',
        radius: 45,
        value: 60,
        maxValue: 100,
        width: 7,
        text: 5,
        colors: ['#f1f1f1', '#FF9E27'],
        duration: 400,
        wrpClass: 'circles-wrp',
        textClass: 'circles-text',
        styleWrapper: true,
        styleText: true
      })

      Circles.create({
        id: 'circles-2',
        radius: 45,
        value: 70,
        maxValue: 100,
        width: 7,
        text: 36,
        colors: ['#f1f1f1', '#2BB930'],
        duration: 400,
        wrpClass: 'circles-wrp',
        textClass: 'circles-text',
        styleWrapper: true,
        styleText: true
      })

      Circles.create({
        id: 'circles-3',
        radius: 45,
        value: 40,
        maxValue: 100,
        width: 7,
        text: 12,
        colors: ['#f1f1f1', '#F25961'],
        duration: 400,
        wrpClass: 'circles-wrp',
        textClass: 'circles-text',
        styleWrapper: true,
        styleText: true
      })

      var totalIncomeChart = document.getElementById('totalIncomeChart').getContext('2d');

      var mytotalIncomeChart = new Chart(totalIncomeChart, {
        type: 'bar',
        data: {
          labels: ["S", "M", "T", "W", "T", "F", "S", "S", "M", "T"],
          datasets: [{
            label: "Total Income",
            backgroundColor: '#ff9e27',
            borderColor: 'rgb(23, 125, 255)',
            data: [6, 4, 9, 5, 4, 6, 4, 3, 8, 10],
          }],
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          legend: {
            display: false,
          },
          scales: {
            yAxes: [{
              ticks: {
                display: false //this will remove only the label
              },
              gridLines: {
                drawBorder: false,
                display: false
              }
            }],
            xAxes: [{
              gridLines: {
                drawBorder: false,
                display: false
              }
            }]
          },
        }
      });

      $('#lineChart').sparkline([105, 103, 123, 100, 95, 105, 115], {
        type: 'line',
        height: '70',
        width: '100%',
        lineWidth: '2',
        lineColor: '#ffa534',
        fillColor: 'rgba(255, 165, 52, .14)'
      });
    </script>
  </body>

</html>