<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Error {{ $code ?? 'Error' }}</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    body { font-family: Arial, sans-serif; background: #f8f9fa; color: #333; text-align: center; padding: 60px; }
    .container { background: #fff; padding: 40px 30px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.07); display: inline-block; }
    h1 { font-size: 48px; margin-bottom: 10px; color: #dc3545; }
    p { font-size: 20px; margin-bottom: 30px; }
    .btn { display: inline-block; margin: 0 10px; padding: 10px 24px; font-size: 16px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; }
    .btn-back { background: #007bff; color: #fff; }
    .btn-refresh { background: #28a745; color: #fff; }
    .btn:hover { opacity: 0.9; }
  </style>
</head>
<body>
  <div class="container">
    <h1>{{ $code ?? 'Error' }}</h1>
    <p>{{ $message ?? 'Terjadi kesalahan.' }}</p>
    <a href="javascript:history.back()" class="btn btn-back">Kembali</a>
    <a href="javascript:location.reload()" class="btn btn-refresh">Refresh</a>
  </div>
</body>
</html>
