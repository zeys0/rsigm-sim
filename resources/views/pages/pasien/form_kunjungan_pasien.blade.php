@extends('layouts.master_a')

@section('css')
<!-- code css here -->
<style>  
  .card-header-custom {
    width: calc(100% - 30px);
    padding-left: 10px;
    margin-top: -20px;
    margin-left: 15px !important;
    padding: 10px;
    border-radius: 5px;
    font-size: 14px;
    font-weight: bold;
    background: linear-gradient(-45deg,#57ca71,#28a745)!important;
    color: white;
  }
</style>
@endsection

@section('body')
<div class="panel-header bg-primary-gradient">
  <div class="page-inner py-5">
    <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
      <div>
        <h2 class="text-white pb-2 fw-bold">Form Kunjungan Pasien</h2>
        <h5 class="text-white op-7 mb-3">RSIGM Sultan Agung</h5>
      </div>
    </div>
  </div>
</div>
<div class="page-inner mt--5">
  <div class="row mt--2">
    <div class="col-md-12">
      <div class="card full-height">
        <div class="card-body">
          <div class="col-12">
            <div class="row">
              <div class="col-md-6 col-12">
                <h4><strong>Data Pasien</strong> ({{ $dataPendaftaran->id }})</h4>
                <span><strong><i class="icon-notebook"></i> {{$dataPendaftaran->pasien->nomor_rm}}</strong></span><br>
                <span><i class="icon-user"></i> {{$dataPendaftaran->pasien->nama}}</span><br>
                <span><i class="icon-map"></i> {{$dataPendaftaran->pasien->alamat}}</span><br>
                <span><i class="icon-present"></i> {{ Carbon\Carbon::create(date('Y-m-d', strtotime($dataPendaftaran->pasien->tanggal_lahir)))->locale('id')->isoFormat('Do MMMM YYYY') }} ( {{ Carbon\Carbon::parse(date('Y-m-d', strtotime($dataPendaftaran->pasien->tanggal_lahir)))->age }} Tahun )</span><br>
                <span>{!! $dataPendaftaran->pasien->kelamin=='Laki-laki' ? '<i class="icon-symbol-male"></i> Laki-laki' : '<i class="icon-symbol-female"></i> Perempuan' !!}</span><br>
                <span>{!! $dataPendaftaran->pasien->status_pernikahan=='Belum Menikah' ? '<i class="flaticon-like-1"></i> Belum Menikah' : '<i class="fas fa-heart" style="color: red;"></i> Menikah' !!}</span><br>
                <span><i class="icon-phone"></i> {{$dataPendaftaran->pasien->telp}}</span><br>
                <span><i class="fas fa-exclamation-triangle" style="color:#ebb134"></i> Alergi : {{$dataPendaftaran->pasien->alergi}}</span><br>
              </div>
              <div class="col-md-6 col-12">
                <form id="form_rujukan" method="POST" action="{{ url('rujukan/create') }}">
                  <div class="form-group form-inline">
                    <!-- Karena belum ada inisialisasi user ketika bekerja berada di Poli/Unit mana, maka masih berupa inputan -->
                    <label class="col-md-4 col-form-label" style="text-align: left;">Rujukan Dari</label>
                    <div class="col-md-8 p-0">
                      <select id="master_unit_dari" name="master_unit_dari" class="form-group input-full required select2" style="width: 100%;">
                        @foreach($instalasi as $instalasi1)
                          <option value="{{$instalasi1->id}}">{{$instalasi1->unit}}</option>
                        @endforeach
                      </select>
                    </div>
                  </div>
                  <div class="form-group form-inline">
                    <label class="col-md-4 col-form-label" style="text-align: left;">Rujukan Ke</label>
                    <div class="col-md-8 p-0">
                      <select id="master_unit_ke" name="master_unit_ke" class="form-group input-full required select2" style="width: 100%;">
                        @foreach($instalasi as $instalasi2)
                          <option value="{{$instalasi2->id}}">{{$instalasi2->unit}}</option>
                        @endforeach
                      </select>
                    </div>
                  </div>
                  <div class="form-group form-inline">
                    <label class="col-md-4 col-form-label" style="text-align: left;">Dokter Rujukan (Optional)</label>
                    <div class="col-md-8 p-0">
                      <select id="dokter_id" name="dokter_id" class="form-group input-full required select2" style="width: 100%;">
                        @foreach($dokter as $dokter1)
                          <option value="{{$dokter1->id}}">{{$dokter1->nama}}</option>
                        @endforeach
                      </select>
                    </div>
                  </div>
                  <div class="form-group form-inline">
                    <label class="col-md-4 col-form-label" style="text-align: left;">Keterangan</label>
                    <div class="col-md-8 p-0">
                      <textarea id="description" name="description" class="form-control input-full" placeholder="Keterangan" rows="3"></textarea>
                    </div>
                  </div>
                  <div class="form-group form-inline float-right">
                    <div class="btn-group">
                      <button id="btn-tambah" type="button" class="btn btn-default">Tambah</button>
                    </div>
                  </div>
                  <!-- <span style="width: 100%; position: absolute; bottom: 10px; right: 20px; text-align: right; font-size: 26px; font-weight: bold;">
                    GrandTotal : Rp. 0
                  </span> -->
                </form>
              </div>
            </div>
          </div>
          
          <div class="dropdown-divider"></div>
          @for ($i = 0; $i < count($form); $i++)
              {!! $form[$i] !!}
          @endfor
          <div id="card-content">
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('javascript')
<!-- javascript body here -->

<script type="text/javascript">
  var xxx = 0;
  $('.select2').select2({
    placeholder: {
      text: 'Select an option',
      allowClear: true
    }
  });

  $('.select2').val(null).trigger('change');

  $('#btn-tambah').on('click', function () {
    xxx = xxx + 1;
    if (xxx==1) {
      $.ajax({
        url: "{{ url('testAddForm?id=1') }}",
        type: "get",
        success: function (response) {
          $('#card-content').append(response);
        },
        error: function (jqXHR, textStatus, errorThrown) {
          console.log(textStatus, errorThrown);
        }
      });
    } else {
      $.ajax({
        url: "{{ url('testAddForm2') }}" + $(this).val(),
        type: "get",
        success: function (response) {
          $('#card-content').append(response);
        },
        error: function (jqXHR, textStatus, errorThrown) {
          console.log(textStatus, errorThrown);
        }
      });
      xxx = 0;
    }
    // alert(xxx);
  });
</script>
@endpush