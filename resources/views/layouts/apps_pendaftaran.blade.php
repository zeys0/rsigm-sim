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
            google: {
                "families": ["Lato:300,400,700,900"]
            },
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
    <link rel="stylesheet" href="{{ asset('atlantis/js/plugin/datepicker/css/bootstrap-datepicker.css?v=001') }}">
    <link rel="stylesheet" href="{{ asset('atlantis/js/plugin/select2/dist/css/select2.css?v=001') }}">
    <link rel="stylesheet" href="{{ asset('atlantis/css/custom.css?v=001') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/fancyapps/fancybox@3.5.7/dist/jquery.fancybox.min.css" />
    <link rel="stylesheet" href="{{ asset('atlantis/js/plugin/wickedpicker/dist/wickedpicker.min.css') }}">
    <script src="{{ asset('atlantis/js/core/jquery.3.2.1.min.js') }}"></script>

    <style>
        #overlay {
            background: rgba(225, 225, 225, 0.5);
            z-index: 100000;
            position: fixed;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            display: block;
        }

        .input-table {
          padding: 8px 2px;
          background: transparent !important;
          border: transparent !important;
          opacity: 1 !important;
        }

        .input-table:disabled{
          padding: 8px 2px;
          background: transparent !important;
          border: transparent !important;
          opacity: 1 !important;
        }

        .rupiah {
            text-align: right;
        }

        .star {
            margin: 25% 50%;
            transform-origin: 50% 50%;
            animation: 2s rotateRight infinite linear;
        }

        @keyframes rotateRight {
            100% {
                transform: rotate(360deg);
            }
        }

        .parsley-error {
            border-color: #dc3545 !important;
        }

        .form-inline label {
            white-space: normal;
        }

        .list-group-item:hover {
            background-color: #28a745;
            color: white;
        }

        a:not([href]):not([tabindex]) {
            color: white !important;
        }

        .main-panel {
            width: 100% !important;
            height: auto !important;
        }

        #title-step-1 {
            padding-bottom: 2em !important;
        }

        @media (max-width: 575.98px) {
            .nav-tabs>li {
                display: inline-flex !important;
                text-align: center !important;
                float: left !important;
            }

            .nav-tabs>li>h4 {
                font-size: 16px;
                padding: 0px 3px;
                text-align: center;
            }

            #maincardfooter, #cardfootersuccess {
                padding: 0 0 3em 0;
            }

            .footer {
                font-size: 13px !important;
                margin-top: -2em !important;
            }

            #title-step-1 {
                padding-bottom: 10px !important;
                margin-top: -10px !important;
            }

            .mt-mobile-3 {
                margin-top: -2em !important;
            }
        }

    </style>
    @stack("css")
</head>

<body>
    <div id="overlay" style="display: none;"><img src="{{URL::asset('assets/img/favicon.png')}}" class="star"></div>
    <div class="wrapper">
        <div class="main-header">
            <div class="logo-header" data-background-color="white">
                <a href="{{ url('#') }}" class="logo">
                    <img src="{{ asset('assets/img/logo_rsi.png') }}" alt="navbar brand" class="navbar-brand"
                        style="width: 160px;">
                </a>
            </div>
        </div>

        <div class="main-panel">
            <div class="content">
                @yield("body")
            </div>
            <footer class="footer">
                <div class="container-fluid">
                    <nav class="pull-left">
                        <ul class="nav">
                            <li class="nav-item">
                                <a class="nav-link" href="#"
                                    style="color: #28a745; font-weight: bold; padding-left: 0px;">
                                    RSIGM Sultan Agung Web Apps © 2018 - 2019
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </footer>
        </div>
    </div>
    <!--   Core JS Files   -->
    <script src="{{ asset('atlantis/js/core/jquery.3.2.1.min.js') }}"></script>
    <script src="{{ asset('atlantis/js/core/popper.min.js') }}"></script>
    <script src="{{ asset('atlantis/js/core/bootstrap.min.js') }}"></script>
    <script src="{{ asset('js/jquery.form.js') }}"></script>

    <!-- jQuery UI -->
    <script src="{{ asset('atlantis/js/plugin/jquery-ui-1.12.1.custom/jquery-ui.min.js') }}"></script>
    <script src="{{ asset('atlantis/js/plugin/jquery-ui-touch-punch/jquery.ui.touch-punch.min.js') }}"></script>
    <script src="{{ asset('atlantis/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/gh/fancyapps/fancybox@3.5.7/dist/jquery.fancybox.min.js"></script>

    <script src="{{ asset('atlantis/js/plugin/datepicker/js/bootstrap-datepicker.js') }}"></script>
    <script src="{{ asset('atlantis/js/plugin/datatables/datatables.min.js') }}"></script>
    <script src="{{ asset('atlantis/js/plugin/select2/dist/js/select2.full.min.js')}}"></script>
    <script src="{{ asset('atlantis/js/plugin/numeraljs/numeral.js') }}"></script>

    <!-- Sweet Alert -->
    <script src="{{ asset('atlantis/js/plugin/sweetalert/sweetalert.min.js') }}"></script>
    <script src="{{ asset('atlantis/js/plugin/parsleyjs/dist/parsley.min.js') }}"></script>
    <script src="{{ asset('atlantis/js/plugin/wickedpicker/dist/wickedpicker.min.js') }}"></script>

    <!-- Atlantis JS -->
    <script src="{{ asset('atlantis/js/atlantis.min.js') }}"></script>
    <script>
        $('.rupiah').on('keyup',function(){
          var awal 	  = numeral($(this).val()).value();
          $(this).val(numeral(awal).format());
          $('#' + $(this).attr('id') + '_asli').val(awal);
        });

        $('.tanggal').datepicker({
            format: "dd-mm-yyyy",
            autoclose: true
        });

        function create_tanggal_indo(tanggal) {
            var tahun = (tanggal).substring(0, 4);
            var bulan = (tanggal).substring(5, 7);
            var tanggal = (tanggal).substring(8, 10);
            return tanggal + '-' + bulan + '-' + tahun;
        };
    </script>
    @stack("javascript")
</body>

</html>
