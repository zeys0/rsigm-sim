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
    <script src="{{ asset('atlantis/js/plugin/parsleyjs/dist/parsley.min.js') }}"></script>
    <script src="{{ asset('atlantis/js/plugin/select2/dist/js/select2.full.min.js')}}"></script>
    <script src="{{ asset('assets/plugins/moment/moment.min.js') }}"></script>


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

        .btn-grey {
            color: #6c757d;
            background: rgb(108 117 125 0.2) !important;
            border: solid 1px #6c757d !important;
        }

        .hidden {
            display: none;
        }

        .drawer {
          cursor: url("{{ asset('/images/pencil_32.png') }}"), auto;
        }

        input[type="radio"] {
          filter: hue-rotate(270deg);
        }

        .select2-container .select2-selection--single .select2-selection__rendered {
          white-space: nowrap !important;
        }
    </style>
    @yield("css")
</head>

<body>
  @if(config('app.env')!='production')
    <div style="text-transform: uppercase; position: fixed; top: 20px; left: -40px; z-index: 9999; background-color: #ff0000a3; font-weight: bold; font-size: 16px; transform: rotate(314deg); color: #fdf503; border: solid 1px #fd0303; text-align: center; width: 150px;">{{ config('app.env', 'DEV') }}</div>
  @endif
    <div id="overlay" style="display: none;"><img src="{{URL::asset('assets/img/favicon.png')}}" class="star"></div>
    <div class="wrapper">
        <div class="main-header">
            <div class="logo-header" data-background-color="white">
                <a href="{{ url('/') }}" class="logo">
                    <img src="{{ asset('assets/img/logo_rsi.png') }}" alt="navbar brand" class="navbar-brand"
                        style="width: 160px;">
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
                        @include('layouts.notification_layout')
                        <li class="nav-item dropdown hidden-caret">
                            <a class="dropdown-toggle profile-pic" data-toggle="dropdown" href="#"
                                aria-expanded="false">
                                <div class="avatar-sm"
                                    style="border: 1px solid #28a745; border-radius: 20px; padding: 3px;">
                                    <img src="{{ asset('atlantis/img/doctor_male.png') }}" alt="..."
                                        class="avatar-img rounded-circle">
                                </div>
                            </a>
                            <ul class="dropdown-menu dropdown-user animated fadeIn">
                                <div class="dropdown-user-scroll scrollbar-outer">
                                    <li>
                                        <div class="user-box">
                                            <div class="avatar-lg"
                                                style="border: 1px solid #28a745; border-radius: 30px; padding: 3px;">
                                                <img src="{{ asset('atlantis/img/doctor_male.png') }}"
                                                    alt="image profile" class="avatar-img rounded">
                                            </div>
                                            <div class="u-text">
                                                <h4>{{ Auth::user()->name }}</h4>
                                                <p class="text-muted">{{ Auth::user()->email }}</p>
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item"
                                            href="{{ url('/user/' . auth()->user()->id . '/profil') }}">Ganti
                                            Password</a>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault();
                                            document.getElementById('logout-form').submit();">
                                            {{ __('Logout') }}
                                        </a>

                                        <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                            style="display: none;">
                                            @csrf
                                        </form>
                                    </li>
                                </div>
                            </ul>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>

        @include('components/admin/sidebar')

        <div class="main-panel">
            <div class="content">
                @yield("body")
                @include('components.forms.modal_assign_tab')
                @stack("modal")
            </div>
            <footer class="footer">
                <div class="container-fluid navbar navbar-expand-lg">
                        <a class="navbar" href="#"
                            style="color: #28a745; font-weight: bold; padding-left: 0px;">
                            RSIGM Sultan Agung Web Apps © 2018 - 2019
                        </a>
                        <div class="collapse navbar-collapse">
                            <a href="#" class="navbar ml-auto" style="color: #28a745; font-weight: bold; padding-left: 0px;">Versi Aplikasi 0.4.4</a>
                        </div>
                </div>
            </footer>
        </div>
    </div>
    <!--   Core JS Files   -->
    <script src="{{ asset('atlantis/js/core/jquery.3.2.1.min.js') }}"></script>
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
    <script src="{{ asset('atlantis/js/plugin/imask/imask.min.js') }}"></script>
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

        document.addEventListener('DOMContentLoaded', () => {
          document.querySelectorAll('.time-mask').forEach((el) => {
            IMask(el, {
              mask: 'HH{:}MM',
              overwrite: true,
              autofix: true,
              blocks: {
                HH: { mask: IMask.MaskedRange, from: 0, to: 23, maxLength: 2 },
                MM: { mask: IMask.MaskedRange, from: 0, to: 59, maxLength: 2 }
              },
              lazy: false,
              placeholderChar: '0'
            });
          });
        });

        console.log('time-mask count:', document.querySelectorAll('.time-mask').length);

        window.Parsley.addValidator('time', {
          validateString: function (value) {
            return /^([01]\d|2[0-3]):([0-5]\d)$/.test(value);
          },
          messages: {
            en: 'Format jam harus HH:MM (00:00 – 23:59)'
          }
        });

        document.querySelectorAll('.time-mask').forEach(function (el) {
          el.addEventListener('input', function () {
            const parsley = $(el).parsley();
            parsley.validate();
            if (parsley.isValid()) {
              parsley.reset();
            }
          });
        });

        var options = {
            now: "12:35", //hh:mm 24 hour format only, defaults to current time
            twentyFour: true, //Display 24 hour format, defaults to false
            upArrow: 'wickedpicker__controls__control-up', //The up arrow class selector to use, for custom CSS
            downArrow: 'wickedpicker__controls__control-down', //The down arrow class selector to use, for custom CSS
            close: 'wickedpicker__close', //The close class selector to use, for custom CSS
            hoverState: 'hover-state', //The hover state class to use, for custom CSS
            title: 'Setting Jam', //The Wickedpicker's title,
            showSeconds: false, //Whether or not to show seconds,
            secondsInterval: 1, //Change interval for seconds, defaults to 1 ,
            minutesInterval: 1, //Change interval for minutes, defaults to 1
            beforeShow: null, //A function to be called before the Wickedpicker is shown
            show: null, //A function to be called when the Wickedpicker is shown
            clearable: false, //Make the picker's input clearable (has clickable "x")
        };

        $('.jam').wickedpicker(options);

        function create_tanggal_indo(tanggal) {
            const tgl = new Date(tanggal);
            var month = '' + (tgl.getMonth() + 1),
            day = '' + tgl.getDate(),
            year = tgl.getFullYear();

            if (month.length < 2)
              month = '0' + month;
            if (day.length < 2)
              day = '0' + day;

            return [day, month, year].join('-');
        };

        var current = location.pathname;
        $('#nav li a').each(function () {
            var $this = $(this);
            if ($this.attr('href') == current) {
                $this.addClass('active');
                if (($(this).closest("li").closest("ul").closest("li").closest("ul").closest("li")).attr(
                        'class') == 'nav-item') {
                    $(this).closest("li").closest("ul").closest("li").closest("ul").closest("li").addClass(
                        'active');
                }
                $(this).closest("li").closest("ul").closest("li").closest("div").addClass('show');

                if (($(this).closest("li").closest("ul").closest("li")).attr('class') == 'nav-item') {
                    $(this).closest("li").closest("ul").closest("li").addClass('active');
                }
                $(this).closest("li").closest("ul").closest("div").addClass('show');
                $(this).closest("li").addClass('active');
            }
        });

        function getNotification()
        {
            $.ajax({
                url: "{{ url('getNotification') }}",
                method: 'GET',
                headers: {
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                },
                success: function(data) {
                    var count = data.count
                    var lists = '';

                    if (count > 0) {
                        $("#notif-count-title").html("Anda mendapatkan " + count + " notifikasi");
                        $.each(data.lists.reverse(), function(idx, val) {
                            lists += val
                        })
                        $("#notif-center-field").html(lists);
                    } else {
                        $("#notif-count-title").html("Tidak ada notifikasi");
                    }

                    $("#notif-count").html(count);
                }
            });
        }

        function readNotification(id)
        {
            $.ajax({
                url: "{{ url('readNotification') }}",
                method: 'POST',
                data: { id:id },
                headers: {
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                },
                success: function(data) {
                    window.location.reload();
                }
            });
        }
    </script>
    @stack("javascript")
</body>

</html>
