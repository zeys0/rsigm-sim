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
            top: 40%;
            left: 50%;
            width: 30em;
            height: 18em;
            margin-top: -18em;
            /*set to a negative number 1/2 of your height*/
            margin-left: -15em;
            /*set to a negative number 1/2 of your width*/
        }
    </style>
</head>

<body class="login_page">
    <div class="wrapper">
        <div id="overlay"></div>
        <center>
            <div class="box_login" style="max-width: 400px;">
                <form id="form-login" method="post" action="{{ route('register') }}">
                    {{ csrf_field() }} {{ method_field('POST') }}
                    <div>
                        <center>
                            <img src="{{ asset('assets\img\logo.png') }}" style="height: 100px; width: 100px;">
                            <br><br>
                            <span style="font-size: 20px;">RSIGM Sultan Agung</span>
                            <br><br>
                        </center>
                    </div>
                    <div class="form-group">
                        <div class="input-icon">
                            <span class="input-icon-addon">
                                <i class="icon-mustache"></i>
                            </span>

                            <input id="name" type="text"
                                class="form-control{{ $errors->has('name') ? ' is-invalid' : '' }}" name="name"
                                value="{{ old('name') }}" placeholder="Nama" required autofocus>

                            @if ($errors->has('name'))
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $errors->first('name') }}</strong>
                            </span>
                            @endif
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="input-icon">
                            <span class="input-icon-addon">
                                <i class="icon-user"></i>
                            </span>
                            <input id="username" type="text"
                                class="form-control{{ $errors->has('username') ? ' is-invalid' : '' }}" name="username"
                                value="{{ old('username') }}" placeholder="Username" required>

                            @if ($errors->has('username'))
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $errors->first('username') }}</strong>
                            </span>
                            @endif
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="input-icon">
                            <span class="input-icon-addon">
                                <i class="icon-envelope"></i>
                            </span>
                            <input id="email" type="text"
                                class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" name="email"
                                value="{{ old('email') }}" placeholder="E-Mail" required autofocus>
                            @if ($errors->has('email'))
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $errors->first('email') }}</strong>
                            </span>
                            @endif
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="input-icon">
                            <span class="input-icon-addon">
                                <i class="icon-key"></i>
                            </span>
                            <input id="password" type="password"
                                class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}" name="password"
                                placeholder="Password" required>
                            @if ($errors->has('password'))
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $errors->first('password') }}</strong>
                            </span>
                            @endif
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="input-icon">
                            <span class="input-icon-addon">
                                <i class="icon-key"></i>
                            </span>
                            <input id="password-confirm" type="password" class="form-control"
                                name="password_confirmation" placeholder="Konfirmasi Password" required>
                        </div>
                    </div>
                    <div class="form-group" style="font-size: 14px; font-weight: bold; margin-bottom: 15px;">
                        <div class="form-check">
                            <label class="form-check-label float-left" style="margin-right: 0px;">
                                <a href="/"><span class="form-check-sign float-right">Login</span></a>
                            </label>
                            <label class="form-check-label float-right" style="margin-right: 0px;">
                                <a href="{{ route('password.request') }}"><span class="form-check-sign float-right">Lupa
                                        Password ?</span></a>
                            </label>
                        </div>
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn form-control btn-success btn-round">Register</button>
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
</body>

</html>
