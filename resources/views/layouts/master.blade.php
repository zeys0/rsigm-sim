<!DOCTYPE html>
<html lang="en" >
  <!-- begin::Head -->
    <head>
      <meta charset="utf-8" />
      <title>RSIGM Sultan Agung</title>
      <meta name="description" content="Sistem Informasi Manajemen Rumah Sakit Gigi dan Mulut">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
      <meta name="csrf-token" content="{{ csrf_token() }}">

      <!--begin::Web font -->
      <script src="https://ajax.googleapis.com/ajax/libs/webfont/1.6.16/webfont.js"></script>
      <script>
        WebFont.load({
          google: {"families": ["Poppins:300,400,500,600,700", "Roboto:300,400,500,600,700", "Source Sans Pro:300,400,500,600,700"]},
          active: function () {
            sessionStorage.fonts = true;
          }
        });
      </script>
      <!--end::Web font -->

      <!--begin::Base Styles -->  
        <!--begin::Page Vendors -->
        <link href="{{ asset('assets/metronic/vendors/custom/fullcalendar/fullcalendar.bundle.css') }}" rel="stylesheet" type="text/css" />
        <link href="{{ asset('assets/metronic/vendors/custom/datatables/datatables.bundle.css') }}" rel="stylesheet" type="text/css" />
        <!-- pre-loader -->
        <link href="{{ asset('assets/plugins/pre-loader/normalize.css') }}" rel="stylesheet">
        <link href="{{ asset('assets/plugins/pre-loader/main.css') }}" rel="stylesheet">  
        <!-- Duallistbox -->
        <link href="{{ asset('assets/plugins/duallistbox/bootstrap-duallistbox.css') }}"rel="stylesheet" >
        <link href="{{ asset('assets/metronic/vendors/base/vendors.bundle.css') }}" rel="stylesheet" type="text/css" />
        <link href="{{ asset('assets/metronic/demo/default/base/style.bundle.css') }}" rel="stylesheet" type="text/css" />
        <link href="{{ asset('assets/custom/css/my.css') }}" rel="stylesheet" type="text/css" />
        <link href="{{ asset('assets/metronic/vendors/select2/dist/css/select2.css') }}" rel="stylesheet" type="text/css" />
        <link href="{{ asset('assets/metronic/vendors/nouislider/distribute/nouislider.css') }}" rel="stylesheet" type="text/css" />
      <!--end::Base Styles -->
      <link rel="shortcut icon" href="{{ asset('assets/img/favicon.png') }}" />
      <style>

        ::placeholder { /* Chrome, Firefox, Opera, Safari 10.1+ */
          color: #a4a2bb !important;
          opacity: 1; /* Firefox */
        }

        table.dataTable.table-sm .sorting:before, table.dataTable.table-sm .sorting_asc:before, table.dataTable.table-sm .sorting_desc:before {
          top: 3px;
          right: 0.7em;
        }

        table.dataTable.table-sm .sorting:after, table.dataTable.table-sm .sorting_asc:after, table.dataTable.table-sm .sorting_desc:after {
          top: 3px;
        }

        table.dataTable thead .sorting:after, table.dataTable thead .sorting_asc:after, table.dataTable thead .sorting_desc:after, table.dataTable thead .sorting_asc_disabled:after, table.dataTable thead .sorting_desc_disabled:after {
          right: 0.2em;
        }
      </style>
      @yield("css")
    </head>
  <!-- end::Head -->
  <!-- end::Body -->
    <body  class="m-page--fluid m--skin- m-content--skin-light2 m-header--fixed m-header--fixed-mobile m-aside-left--enabled m-aside-left--skin-dark m-aside-left--fixed m-aside-left--offcanvas m-footer--push m-aside--offcanvas-default"  >
      <!-- begin:: Page -->
        <div class="m-grid m-grid--hor m-grid--root m-page">
          <!-- BEGIN: Header -->
            <header id="m_header" class="m-grid__item    m-header "  m-minimize-offset="200" m-minimize-mobile-offset="200" >
              <div class="m-container m-container--fluid m-container--full-height">
                <div class="m-stack m-stack--ver m-stack--desktop">
                  <!-- BEGIN: Brand -->
                  <div class="m-stack__item m-brand  m-brand--skin-light ">
                    <div class="m-stack m-stack--ver m-stack--general">
                      <div class="m-stack__item m-stack__item--middle m-brand__logo">
                        <a href="{{url('/')}}" class="m-brand__logo-wrapper">
                          <img alt="" src="{{ asset('assets/img/logo_rsi.png') }}" style="width: 100px;"/>
                        </a>
                      </div>
                      <div class="m-stack__item m-stack__item--middle m-brand__tools">
                      <!-- BEGIN: Left Aside Minimize Toggle -->
                      <a href="#" id="m_aside_left_minimize_toggle" class="m-brand__icon m-brand__toggler m-brand__toggler--left m--visible-desktop-inline-block">
                        <span></span>
                      </a>
                      <!-- END -->
                      <!-- BEGIN: Responsive Aside Left Menu Toggler -->
                      <a href="#" id="m_aside_left_offcanvas_toggle" class="m-brand__icon m-brand__toggler m-brand__toggler--left m--visible-tablet-and-mobile-inline-block">
                        <span></span>
                      </a>
                      <!-- END -->
                      <!-- BEGIN: Topbar Toggler -->
                      <a id="m_aside_header_topbar_mobile_toggle" href="#" class="m-brand__icon m--visible-tablet-and-mobile-inline-block">
                        <i class="flaticon-more"></i>
                      </a>
                      <!-- BEGIN: Topbar Toggler -->
                    </div>
                  </div>
                </div>
                <!-- END: Brand -->
                <div class="m-stack__item m-stack__item--fluid m-header-head" id="m_header_nav">					
                  <!-- BEGIN: Topbar -->
                  <div id="m_header_topbar" class="m-topbar  m-stack m-stack--ver m-stack--general m-stack--fluid">
                    <div class="m-stack__item m-topbar__nav-wrapper">
                      <ul class="m-topbar__nav m-nav m-nav--inline">
                        <li class="m-nav__item m-topbar__user-profile m-topbar__user-profile--img  m-dropdown m-dropdown--medium m-dropdown--arrow m-dropdown--header-bg-fill m-dropdown--align-right m-dropdown--mobile-full-width m-dropdown--skin-light" m-dropdown-toggle="click">
                          <a href="#" class="m-nav__link m-dropdown__toggle">
                            <span class="m-topbar__userpic">
                              <img src="{{ asset('assets/img/user-green.png') }}" class="m--img-rounded m--marginless m--img-centered" alt=""/>
                            </span>
                            <span class="m-topbar__username m--hide">Nick</span>
                          </a>
                          <div class="m-dropdown__wrapper">
                              <span class="m-dropdown__arrow m-dropdown__arrow--right m-dropdown__arrow--adjust"></span>
                              <div class="m-dropdown__inner">
                                <div class="m-dropdown__header m--align-center" style="background: url('{{ asset('assets/img/rsi-front.jpg') }}'); background-size: cover;">
                                  <div class="m-card-user m-card-user--skin-dark">
                                    <div class="m-card-user__pic">
                                      <img src="{{ asset('assets/img/user-green.png') }}" class="m--img-rounded m--marginless" alt=""/>
                                    </div>
                                    <div class="m-card-user__details">
                                      <span class="m-card-user__name m--font-weight-500">
                                        {{ Session::get('fullname') }}
                                        {{ Session::get('email') }}
                                      </span>
                                      <a href="" class="m-card-user__email m--font-weight-300 m-link">
                                      </a>
                                    </div>
                                  </div>
                                </div>
                                <div class="m-dropdown__body">
                                  <div class="m-dropdown__content">
                                    <ul class="m-nav m-nav--skin-light">
                                      <li class="m-nav__item">
                                        <a href="{{url('logout')}}" class="btn m-btn--pill btn-danger m-btn m-btn--custom m-btn--label-brand m-btn--bolder btn-logout">
                                          Logout
                                        </a>
                                      </li>
                                    </ul>
                                  </div>
                                </div>
                              </div>
                          </div>
                        </li>
                      </ul>
                    </div>
                  </div>
                  <!-- END: Topbar -->
                </div>
              </div>
            </header>
          <!-- END: Header -->	

          <!-- begin::Body -->
            <div class="m-grid__item m-grid__item--fluid m-grid m-grid--ver-desktop m-grid--desktop m-body">
              <div id="loader-wrapper">
                <div id="loader"></div>
                <div class="loader-section"></div>
              </div>
                @include("layouts.sidebar")

                <div class="m-grid__item m-grid__item--fluid m-wrapper">
                  <div class="m-content" id="main-content">
                    @yield("body")
                  </div>
                </div>
            </div>
          <!-- end:: Body -->

          <!-- begin::Footer -->
            <footer class="m-grid__item	m-footer ">
              <div class="m-container m-container--fluid m-container--full-height m-page__container">
                <div class="m-stack m-stack--flex-tablet-and-mobile m-stack--ver m-stack--desktop">
                  <div class="m-stack__item m-stack__item--left m-stack__item--middle m-stack__item--last">
                    <span class="m-footer__copyright">
                      <a href="#" title="RSIGM Sultan Agung Web Apps">RSIGM Sultan Agung Web Apps</a> © 2018 - 2019
                    </span>
                  </div>
                  <div class="m-stack__item m-stack__item--right m-stack__item--middle m-stack__item--first">
                    <ul class="m-footer__nav m-nav m-nav--inline m--pull-right">
                      <li class="m-nav__item m-nav__item">
                        <a href="#" class="m-nav__link" data-toggle="m-tooltip" title="" data-placement="left" data-original-title="Support Center">
                          <i class="m-nav__link-icon flaticon-info m--icon-font-size-lg3"></i>
                        </a>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>
            </footer>
          <!-- end::Footer -->
        </div>
        <!-- end:: Page -->

        <!-- Form Modal -->
          <div class="modal fade" id="form-modal" role="dialog" data-backdrop="static" aria-labelledby="form-modal" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
              <div class="modal-content">
                <div class="modal-header">
                  <h4 class="modal-title" id="form-modal-title" style="font-size: 18px;"></h4>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                  </button>
                </div>
                <div class="modal-body">
                  <div id="form-modal-content"></div>
                </div>
              </div>
            </div>
          </div>
        <!-- Form Modal -->

        <!-- begin::Scroll Top -->
          <div id="m_scroll_top" class="m-scroll-top">
            <i class="la la-arrow-up"></i>
          </div>
        <!-- end::Scroll Top -->

        <!--begin::Base Scripts -->
          <script src="{{ asset('assets/metronic/vendors/base/vendors.bundle.js') }}" type="text/javascript"></script>
          <script src="{{ asset('assets/metronic/demo/default/base/scripts.bundle.js') }}" type="text/javascript"></script>
        <!--end::Base Scripts -->   
        
        <!--begin::Page Vendors -->
          <script src="{{ asset('assets/metronic/vendors/custom/fullcalendar/fullcalendar.bundle.js') }}" type="text/javascript"></script>
        <!--end::Page Vendors -->  

        <!--begin:: Custom JS -->
        <script src="{{ asset('assets/metronic/vendors/custom/datatables/datatables.bundle.js') }}" type="text/javascript"></script>
        <script src="{{ asset('assets/plugins/chosen/chosen.jquery.js') }}" type="text/javascript"></script>
        <script src="{{ asset('assets/plugins/numeral/numeral.min.js') }}" type="text/javascript"></script>

        <script src="{{ asset('assets/plugins/pace/pace.min.js') }}"></script>
        <script src="{{ asset('assets/plugins/pre-loader/modernizr-2.6.2.min.js') }}"></script>
        <script src="{{ asset('assets/plugins/pre-loader/main.js') }}"></script>
        <script src="{{ asset('assets/metronic/vendors/select2/dist/js/select2.full.js') }}" type="text/javascript"></script>
        <script src="{{ asset('assets/metronic/vendors/nouislider/distribute/nouislider.js') }}" type="text/javascript"></script>

        <!-- Duallistbox -->
        <script src="{{ asset('assets/plugins/duallistbox/jquery.bootstrap-duallistbox.js') }}"></script>
        <script src="{{ asset('assets/plugins/jquery.form/jquery.form.js') }}"></script>

        <script>
          $('.rupiah').on('keyup',function(){
            var awal 	= numeral($(this).val()).value();
            $(this).val(numeral(awal).format());
          });

          $('.tanggal').datepicker({
            format : "dd-mm-yyyy",
            autoclose : true
          });

          function create_tanggal_indo(tanggal) {
            var tahun 	= (tanggal).substring(0,4);
            var bulan 	= (tanggal).substring(5,7);
            var tanggal = (tanggal).substring(8,10);
            return tanggal + '-' + bulan + '-' + tahun;
          };

        //   $('.select2').select2({
        //     placeholder: {
        //       text: 'Select an option',
        //       allowClear: true
        //     }
        //   });
        </script>
        @yield("javascript")
      </body>
    <!-- end::Body -->
</html>
