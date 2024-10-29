<!DOCTYPE html>
<html lang="en">

<head>
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <title>RSIGM Sultan Agung</title>
  <meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
  <link rel="icon" href="{{ asset('assets/img/favicon.png') }}" type="image/x-icon" />

  <!-- Fonts and icons -->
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

  <!-- CSS Files -->
  <link rel="stylesheet" href="{{ asset('atlantis/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('atlantis/css/atlantis.css') }}">

  <style type="text/css">
    .login_page {
      background-image: url("{{ asset('atlantis/img/bg-3.jpg') }}");
      background-repeat: no-repeat;
      background-size: cover;
      height: auto;
    }

    .box_login {
      position: fixed;
      top: 15%;
      left: 50%;
      width: 30em;
      height: 18em;
      margin-left: -15em;
    }
  </style>
</head>

<body class="login_page">
  <div class="wrapper">
    <div id="overlay"></div>
    <center>
      <div class="box_login" style="max-width: 400px;">
        <form id="form-login" method="POST" accept-charset="UTF-8" data-parsley-validate>
          {{ csrf_field() }}
          <div>
            <center>
              <img src="{{ asset('assets\img\logo.png') }}" style="height: 100px; width: 100px;">
              <br>
              <span style="font-size: 20px;">RSIGM Sultan Agung</span>
              <br>
            </center>
          </div>
          <input type="hidden" name="token" value="{{ request()->token }}">
          <div class="form-group">
            <div class="input-icon">
              <span class="input-icon-addon">
                <i class="icon-user"></i>
              </span>
              <input id="email" type="email" class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}"
                name="email" value="{{ $email ?? old('email') }}" required autofocus readonly
                data-parsley-errors-messages-disabled>
            </div>
          </div>

          <div class="form-group">
            <div class="input-icon">
              <span class="input-icon-addon">
                <i class="icon-key"></i>
              </span>
              <input id="password" type="password"
                class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}" name="password"
                placeholder="Ketik Password Baru" required data-parsley-errors-messages-disabled>
            </div>
          </div>
          <div class="form-group">
            <div class="input-icon">
              <span class="input-icon-addon">
                <i class="icon-key"></i>
              </span>
              <input id="confirmPassword" type="password" class="form-control" name="confirmPassword"
                placeholder="Konfirmasi Password Baru" required data-parsley-errors-messages-disabled>
              <small id="password_confirm_error" class="text-danger text-muted mt-2"></small>
            </div>
          </div>
          <div class="form-group">
            <button type="button" id="button-simpan" class="btn form-control btn-success btn-round">Reset
              Password</button>
          </div>

        </form>
      </div>
    </center>
  </div>
  <!-- ./wrapper -->
  <!--   Core JS Files   -->
  <script src="{{ asset('atlantis/js/core/jquery.3.2.1.min.js') }}"></script>
  <script src="{{ asset('atlantis/js/core/bootstrap.min.js') }}"></script>
  <!-- jQuery UI -->
  <script src="{{ asset('atlantis/js/plugin/jquery-ui-1.12.1.custom/jquery-ui.min.js') }}"></script>
  <!-- Atlantis JS -->
  <script src="{{ asset('atlantis/js/atlantis.min.js') }}"></script>
  <script src="{{ asset('js/jquery.form.js') }}"></script>
  <script src="{{ asset('atlantis/js/plugin/parsleyjs/dist/parsley.min.js') }}"></script>
  <script src="{{ asset('atlantis/js/plugin/sweetalert/sweetalert.min.js') }}"></script>
  <script class="text/javascript">

    $(document).ready(function () {

      $('#form-login').on('keyup', function () {

        var kosong = 0;
        $('.required').each(function (i, obj) {
          if ($(this).val() == '') {
            kosong = kosong + 1;
          }
        });
        if (kosong > 0) {
          $('#button-simpan').prop('disabled', true);
        } else {
          $('#confirmPassword').on('keyup', function () {
            if ($('#confirmPassword').val() != $('#password').val()) {
              $('#password_confirm_error').html('Password tidak sesuai');
              $('#button-simpan').prop('disabled', true);
            } else {
              $('#password_confirm_error').html('');
              $('#button-simpan').prop('disabled', false);
            }
          })
        }
      });
      $('#form-login').parsley().validate();
      $('#button-simpan').click(function () {
        if ($('#form-login').parsley().validate() == true) {
          $('#form-login').ajaxForm({
            url: '{{ url("password/reset_password_proses") }}',
            success: function (response) {
              if (response.status == true) {
                swal({
                  title: response.message,
                  type: 'success',
                  icon: 'success'
                }).then(function() {
                  window.location.href = '{{ url("login") }}';
                });

              } else {
                swal({
                  title: response.message,
                  type: 'error',
                  icon: 'error'
                });
              }
            }
          }).submit();
        }
      });

    });


  </script>

</body>

</html>
