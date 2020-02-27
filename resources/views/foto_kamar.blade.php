<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="description" content="Sistem Informasi Manajemen Rumah Sakit Gigi dan Mulut">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>RSIGM Sultan Agung</title>
    <link rel="icon" href="{{ asset('assets/img/favicon.png') }}" type="image/x-icon" />
    <link rel="stylesheet" href="{{ asset('atlantis/css/bootstrap.min.css') }}">
</head>
<body>
  <center>
  <div class="col-md-8 col-12" style="text-align: center; padding-top: 20px;">
    <div class="row" style="padding: 40px;">
      @foreach($kamar as $kamar)
        <div class="col-md-6 col-12" style="margin-bottom: 25px;">
          <h2>{{ $kamar->type }}</h2>
          <p style="margin-bottom: 0px; font-size: 18px;">Terdiri dari {{ $kamar->total }} Kamar</p>
          <p style="color: green; font-size: 18px;">(Tersedia {{ $kamar->total - $kamar->terisi }} Kamar)</p>
          @if($kamar->type=='Kelas 1 - Khadijah')
            <img src="{{ asset('images/kelas_1.jpeg') }}" style="width: 100%;">
          @elseif($kamar->type=='Kelas 2 - Asiyah')
            <img src="{{ asset('images/kelas_2.jpeg') }}" style="width: 100%;">
          @elseif($kamar->type=='Kelas 2 - Maryam')
            <img src="{{ asset('images/kelas_3.jpeg') }}" style="width: 100%;">
          @else
            <img src="{{ asset('images/kelas_2.png') }}" style="width: 100%;">
          @endif
        </div>
      @endforeach
    </div>
  </div>
  </center>
</body>