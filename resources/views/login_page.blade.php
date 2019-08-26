<!DOCTYPE html>
<html lang="en" class="wf-poppins-n3-active wf-poppins-n4-active wf-poppins-n5-active wf-poppins-n6-active wf-poppins-n7-active wf-roboto-n3-active wf-roboto-n4-active wf-roboto-n5-active wf-roboto-n6-active wf-roboto-n7-active wf-sourcesanspro-n3-active wf-sourcesanspro-n4-active wf-sourcesanspro-n5-active wf-sourcesanspro-n6-active wf-sourcesanspro-n7-active wf-active"><!-- begin::Head --><head>
  <meta charset="utf-8">
    <title>Login User | RSIGM Sultan Agung</title>
    <meta name="description" content="Sistem Informasi Manajemen Rumah Sakit Gigi dan Mulut">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!--begin::Web font -->
    <script src="https://ajax.googleapis.com/ajax/libs/webfont/1.6.16/webfont.js"></script>
    <link rel="stylesheet" href="http://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700%7CRoboto:300,400,500,600,700%7CSource+Sans+Pro:300,400,500,600,700" media="all">
    <script>
      WebFont.load({
        google: {"families": ["Poppins:300,400,500,600,700", "Roboto:300,400,500,600,700", "Source Sans Pro:300,400,500,600,700"]},
          active: function () {
            sessionStorage.fonts = true;
          }
        }
      );
    </script>
    <!--end::Web font -->
    <!--begin::Base Styles -->
    <link href="{{ asset('assets/metronic/vendors/base/vendors.bundle.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('assets/metronic/demo/default/base/style.bundle.css') }}" rel="stylesheet" type="text/css">
    <!--end::Base Styles -->
    <link rel="shortcut icon" href="http://simrsgm.local/assets/img/favicon.png">
    <style type="text/css">
      span.im-caret {
        -webkit-animation: 1s blink step-end infinite;
        animation: 1s blink step-end infinite;
      }

      @keyframes blink {
        from, to {
          border-right-color: black;
        }
        
        50% {
          border-right-color: transparent;
        }
      }

      @-webkit-keyframes blink {
        from, to {
          border-right-color: black;
        }

        50% {
          border-right-color: transparent;
        }
      }

      span.im-static {
        color: grey;
      }

      div.im-colormask {
        display: inline-block;
        border-style: inset;
        border-width: 2px;
        -webkit-appearance: textfield;
        -moz-appearance: textfield;
        appearance: textfield;
      }

      div.im-colormask > input {
        position: absolute;
        display: inline-block;
        background-color: transparent;
        color: transparent;
        -webkit-appearance: caret;
        -moz-appearance: caret;
        appearance: caret;
        border-style: none;
        left: 0; /*calculated*/
      }

      div.im-colormask > input:focus {
        outline: none;
      }

      div.im-colormask > input::-moz-selection{
        background: none;
      }

      div.im-colormask > input::selection{
        background: none;
      }

      div.im-colormask > input::-moz-selection{
        background: none;
      }

      div.im-colormask > div {
        color: black;
        display: inline-block;
        width: 100px; /*calculated*/
      }
    </style>
    <style type="text/css">
      @-webkit-keyframes chartjs-render-animation{from{opacity:0.99}to{opacity:1}}@keyframes chartjs-render-animation{from{opacity:0.99}to{opacity:1}}.chartjs-render-monitor{-webkit-animation:chartjs-render-animation 0.001s;animation:chartjs-render-animation 0.001s;}
    </style>
  </head>
    <!-- end::Head -->
    <!-- end::Body -->
    <body class="m--skin- m-header--fixed m-header--fixed-mobile m-aside-left--enabled m-aside-left--skin-dark m-aside-left--offcanvas m-footer--push m-aside--offcanvas-default">
      <!-- begin:: Page -->
      <div class="m-grid m-grid--hor m-grid--root m-page">
        <div class="m-grid__item m-grid__item--fluid m-grid m-grid--hor m-login m-login--signin m-login--2 m-login-2--skin-2" id="m_login" style="background-image: url('http://simrsgm.local/assets/metronic/app/media/img//bg/bg-3.jpg');">
          <div class="m-grid__item m-grid__item--fluid m-login__wrapper">
            <div class="m-login__container">
              <div class="m-login__logo">
                <a href="#">
                  <img src="http://simrsgm.local/assets/img/logo.png" style="height: 100px;">
                </a>
              </div>
              <div class="m-login__signin">      
                <div class="m-login__head">
                  <h3 class="m-login__title">RSIGM Sultan Agung</h3>
                  <div class="m-login__desc">Silahkan login untuk mengakses aplikasi</div>
                </div>
                
                <form action="{{ url('login') }}" id="form_login" name="form_login" class="m-login__form m-form" method="post" accept-charset="utf-8">
                  {{ csrf_field() }} {{ method_field('POST') }}
                  <div class="form-group m-form__group">
                    <input type="text" name="username" value="" placeholder="Username" autocomplete="off" class="form-control m-input" required="">
                  </div>
                  <div class="form-group m-form__group">
                    <input type="password" name="password" value="" placeholder="Password" id="password" class="form-control m-input m-login__form-input--last" required="">
                  </div>

                  <div class="row m-login__form-sub">
                    <div class="col m--align-left m-login__form-left">
                      <label class="m-checkbox  m-checkbox--focus">
                        <input type="checkbox" name="remember"> Remember me
                        <span></span>
                      </label>
                    </div>
                    
                    <div class="col m--align-right m-login__form-right">
                      <a href="javascript:;" id="m_login_forget_password" class="m-link">
                        Lupa Password ?
                      </a>
                    </div>
                  </div>

                  <div class="m-login__form-action">
                    <button type="submit" value="login" name="submit" id="submit" class="btn btn-success m-btn m-btn--pill btn-sm btn-block">
                      Masuk
                    </button>
                  </div>
                  <center>
                    <span id="message">{{ Session::get('message') }}</span>
                  </center>
                </form>
              </div>

              <div class="m-login__forget-password">
                <div class="m-login__head">
                  <h3 class="m-login__title">Lupa Password ?</h3>
                  <div class="m-login__desc">Masukkan nama pengguna untuk mereset password</div>
                </div>

                <form action="http://simrsgm.local/access/recover" id="form_recover" name="form_recover" class="m-login__form m-form" method="post" accept-charset="utf-8">                                                                                                     
                  <div class="form-group m-form__group">
                    <input type="text" name="username" value="" placeholder="Username" autocomplete="off" class="form-control m-input" required="">
                  </div>
                  <div class="m-login__form-action">
                    <button type="submit" value="login" name="submit" id="submit-recover-password" class="btn btn-success m-btn m-btn--pill btn-sm m-btn--custom m-btn--air  m-login__btn m-login__btn--primaryr">Reset Password</button>
                    &nbsp;&nbsp;
                    <button id="m_login_forget_password_cancel" class="btn btn-outline-secondary m-btn m-btn--pill btn-sm m-btn--custom m-login__btn">Cancel</button>
                  </div>
                </form>
              </div>

              <div class="m-login__account">
                RSIGM Sultan Agung Web Apps - © 2018 - 2019
                <small><br> | Engine Ver : 5.8 | Server Ver : 8.0.0</small>
                <br>
                <small>
                  Tampilan Terbaik Gunakan 
                  <a style="color:#536c79;text-decoration: underline;" href="https://www.google.com/chrome/browser/desktop/" target="blank">Google Chrome</a> 
                  Terbaru
                </small>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- end:: Page -->
    <!--begin::Base Scripts -->
    <script src="{{ asset('assets/metronic/vendors/base/vendors.bundle.js') }}" type="text/javascript"></script>
    <script src="{{ asset('assets/metronic/demo/default/base/scripts.bundle.js') }}" type="text/javascript"></script>
    <!--end::Base Scripts -->   
    <!--begin::Page Snippets -->
    <script src="{{ asset('assets/metronic/snippets/custom/pages/user/login.js') }}" type="text/javascript"></script>
    <!--end::Page Snippets -->
    <!--begin:: Custom JS -->
    <script src="{{ asset('assets/plugins/numeral/numeral.min.js') }}" type="text/javascript"></script>
    <!--end:: Custom JS -->
    <!-- end::Body -->
    <script type="text/javascript">
      $(document).ready(function(){
      });
    </script>
  </body>
</html>