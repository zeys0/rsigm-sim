<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <title>Reset Password</title>
  <style>
    body {
      text-align: center;
      margin: auto;
    }

    h1 {
      font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';
    }

    p {
      font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';
      box-sizing: border-box;
      color: #3d4852;
      font-size: 16px;
      line-height: 1.5em;
      margin-top: 0;
      text-align: left;
    }

    p>a {
      font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif, 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol';
      box-sizing: border-box;
      border-radius: 3px;
      color: #fff;
      display: inline-block;
      text-decoration: none;
      background-color: #3490dc;
      border-top: 10px solid #3490dc;
      border-right: 18px solid #3490dc;
      border-bottom: 10px solid #3490dc;
      border-left: 18px solid #3490dc;
      margin: 0 auto;
    }

  .isi {
    background-color: #ffffff;
    margin: 0 auto;
    padding: 0;
    width: 570px;
  }
  </style>
</head>

<body>
  <div class="isi">
    <h1>Dear {{$email}},</h1>
    <p>Anda menerima email ini karena kami menerima permintaan reset password untuk akun anda.</p>
    <p>
      <a href="{{ url(config('app.url').route('password.reset', ['token' => $token, 'email' => $email], false)) }}">
        Reset Password
      </a>
    </p>
    <p>Jika anda tidak mengirimkan permintaan untuk reset password, abaikan email ini.</p>
    <p>Terima Kasih,</p>
    <p>Aplikasi SIM RSIGM</p>
  </div>
</body>

</html>
