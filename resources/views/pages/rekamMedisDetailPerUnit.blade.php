@extends('layouts.master')

@section('css')
  <!-- code css here -->
  <style>
    .card-header-custom {
      width: calc(100% - 30px);
      margin-top: -25px;
      margin-left: 15px !important;
      padding: 10px 10px 10px 10px;
      border-radius: 5px;
      font-size: 20px;
      font-weight: bold;
      background: linear-gradient(-45deg, #57ca71, #28a745) !important;
      color: white;
      vertical-align: middle;
    }

    .btn-border.btn-white {
      color: #fff !important;
      border: 2px solid #fff !important;
      font-size: 12px;
    }

    .select2-container--default .select2-selection--single {
      background-color: #fff;
      border: 1px solid #aaa;
      border-radius: 0px;
    }

    .select2-container .select2-selection--single {
      box-sizing: border-box;
      cursor: pointer;
      display: block;
      height: 44px;
      user-select: none;
      -webkit-user-select: none;
    }

    input::placeholder{
      color: rgb(199, 198, 198) !important;
      font-weight: normal !important;
    }

    textarea::placeholder{
      color: rgb(199, 198, 198) !important;
      font-weight: normal !important;
    }

    .form-inline {
      align-items: flex-start;
    }
  </style>
@endsection

@section('body')
<div class="panel-header bg-primary-gradient">
    <div class="page-inner py-5">
      <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
        <div>
          <h2 class="text-white pb-2 fw-bold">{{ $logRekamMedis->tipe}}</h2>
          <h5 class="text-white op-7 mb-3">Halaman detail rekam medis pasien</h5>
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
                <div class="col-12">
                  <h4>
                    <strong>Data Pasien</strong> ( Nomor Pendaftaran : {{ $logRekamMedis->pendaftaran->id }},
                    Tanggal Pendaftaran : {{ date('Y-m-d', strtotime($logRekamMedis->pendaftaran->datetime)) }} )
                  </h4>
                </div>
              </div>
              <div class="row">
                @if($logRekamMedis->pasien != null)
                  <div class="col-md-4 col-12">
                    <strong>Pasien Luar</strong>
                    <br>
                    <span><i class="fas fa-user"></i>&nbsp;&nbsp;{{$logRekamMedis->pasien}}</span>
                    <br>
                    <span><i class="fas fa-phone"></i>&nbsp;&nbsp;{{ $logRekamMedis->telepon }}</span>
                    <br>
                    <span><i class="fas fa-tablet-alt"></i>&nbsp;&nbsp;{{ $logRekamMedis->handphone }}</span>
                  </div>
                  <div class="col-md-8 col-12">
                    <strong>Faskes Perujuk</strong>
                    <br>
                    <span><i class="fas fa-hospital-alt"></i>&nbsp;&nbsp;{{$logRekamMedis->pendaftaran->faskesEksternal->nama}}</span>
                    <br>
                    <strong>Dokter Perujuk</strong>
                    <br>
                    <span><i class="fas fa-user-md"></i>&nbsp;&nbsp;{{$logRekamMedis->pendaftaran->dokterEksternal->nama}}</span>
                  </div>
                @else
                  <div class="col-md-4 col-12">
                    <span>
                      <strong>
                        @if($logRekamMedis->pendaftaran->pasien_type == 'pasien')
                          <i class="icon-notebook"></i>&nbsp;&nbsp;Nomor RM:
                          {{$logRekamMedis->pendaftaran->pasien->nomor_rm}}
                        @else
                          Pasien Luar
                        @endif
                      </strong>
                    </span>
                    <br>
                    <span><i class="icon-user"></i>&nbsp;&nbsp;{{$logRekamMedis->pendaftaran->pasien->nama}}</span>
                    <br>
                    <span>
                      <i class="icon-present"></i>
                      &nbsp;&nbsp;{{ Carbon\Carbon::create(date('Y-m-d', strtotime($logRekamMedis->pendaftaran->pasien->tanggal_lahir)))->locale('id')->isoFormat('Do MMMM YYYY') }}
                      ({{ Carbon\Carbon::parse(date('Y-m-d', strtotime($logRekamMedis->pendaftaran->pasien->tanggal_lahir)))->age }} Tahun )
                    </span>
                    <br>
                    @if($logRekamMedis->pendaftaran->pasien->kelamin=='Laki-laki')
                      <span><i class="icon-symbol-male"></i>&nbsp;&nbsp;Laki-laki</span>
                    @else
                      <span><i class="icon-symbol-female"></i>&nbsp;&nbsp;Perempuan</span>
                    @endif
                    <br>
                    @if($logRekamMedis->pendaftaran->pasien_type == 'pasien')
                      @if($logRekamMedis->pendaftaran->pasien->status_pernikahan=='Belum Menikah')
                        <span><i class="flaticon-like-1"></i>&nbsp;&nbsp;Belum Menikah</span>
                      @else
                        <span><i class="fas fa-heart" style="color: red;"></i>&nbsp;&nbsp;Menikah</span>
                      @endif
                    @endif
                    <br>
                  </div>
                  <div class="col-md-4 col-12">
                    <span>
                      <i class="icon-phone"></i>&nbsp;&nbsp;{{ $logRekamMedis->pendaftaran->pasien->telp }}
                    </span>
                    <br>
                    <span>
                      <i class="icon-map"></i>&nbsp;&nbsp;
                      {{$logRekamMedis->pendaftaran->pasien->alamat}},&nbsp;
                      @if($logRekamMedis->pendaftaran->pasien->kelurahan_nama == null)
                        {{$logRekamMedis->pendaftaran->pasien->wilayah_kelurahan->nama ?? ''}},&nbsp;
                        {{$logRekamMedis->pendaftaran->pasien->wilayah_kelurahan->wilayah_kecamatan->nama ?? ''}},&nbsp;
                        {{$logRekamMedis->pendaftaran->pasien->wilayah_kelurahan->wilayah_kecamatan->wilayah_kota->nama ?? ''}},&nbsp;
                        {{$logRekamMedis->pendaftaran->pasien->wilayah_kelurahan->wilayah_kecamatan->wilayah_kota->wilayah_provinsi->nama ?? ''}}
                      @else
                        {{$logRekamMedis->pendaftaran->pasien->kelurahan_nama ?? ''}},&nbsp;
                        {{$logRekamMedis->pendaftaran->pasien->kecamatan_nama ?? ''}},&nbsp;
                        {{$logRekamMedis->pendaftaran->pasien->kota_nama ?? ''}},&nbsp;
                        {{$logRekamMedis->pendaftaran->pasien->provinsi_nama ?? ''}}
                      @endif
                    </span>
                    <br>
                  </div>
                @endif
              </div>
                @if($logRekamMedis->pendaftaran->pasien_type == 'pasien')
                  <div class="alert alert-warning my-3" role="alert">
                    <div class="row">
                      <div class="col-auto mr-auto">
                        @if($logRekamMedis->pendaftaran->pasien->alergi=='-')
                          <span>
                            <strong>
                              <i class="fas fa-exclamation-triangle" style="color:#ebb134"></i>&nbsp;&nbsp;Pasien Tidak Memiliki Alergi
                            </strong>
                          </span>
                        @else
                          <span>
                            <strong>
                              <i class="fas fa-exclamation-triangle" style="color:#ebb134"></i>&nbsp;&nbsp;Alergi :
                            </strong>
                            {{$logRekamMedis->pendaftaran->pasien->alergi}}
                          </span>
                        @endif
                      </div>
                      <div class="col-auto ml-auto">
                        <button type="button" class="btn btn-xs btn-warning" onclick="open_alergi_modal()"><i class="icon-note"></i></a>
                      </div>
                    </div>
                  </div>
                @endif
            </div>
            <div class="col-md-12 col-12">
              <div class="dropdown-divider"></div>
            </div>
            <div class="col-md-12 col-12">
              <form id="form-rekam-medis" data-parsley-validate method="POST" action="{{ action('LogRekamMedisController@update') }}">
                {{ csrf_field() }} {{ method_field('POST') }}
                <input type="hidden" name="rekam_medis_id" value="{{ $logRekamMedis->id }}">
                <input type="hidden" name="pasien_id" value="{{ $logRekamMedis->pasien_id }}">
                <input type="hidden" name="unit_id" value="{{ $logRekamMedis->unit_id }}">
                <input type="hidden" name="log_pendaftaran_id" value="{{ $logRekamMedis->log_pendaftaran_id }}">

                <div class="row">
                  <!-- tab-nav-side -->
                    <div class="col-md-2 col-12">
                      <ul class="nav flex-column nav-pills nav-secondary" id="pills-tab" role="tablist" aria-orientation="vertical">
                        @foreach ($formRekamMedis as $tabName => $tab)
                          <li class="nav-item" style="background-color: white;">
                            <a
                              class="nav-link {{ $loop->first ? 'active' : '' }}"
                              id="btn-tab-{{ $loop->index }}-{{ $logRekamMedis->id }}"
                              data-toggle="pill"
                              href="#area-tab-{{ $loop->index }}-{{ $logRekamMedis->id }}"
                              role="tab"
                              style="text-align: left; padding-left: 5px;"
                              onclick="setButtonActive(this);"
                            >{{ $tabName }}
                            </a>
                          </li>
                        @endforeach
                      </ul>
                    </div>
                  <!-- tab-nav-side -->

                  <!-- tab-content -->
                  <div class="col-md-10 col-12">
                    <div class="tab-content" id="pills-tabContent" style="border: 1px solid #ebedf2; margin-top: 0px !important; padding-top: 10px !important; padding-bottom: 10px !important; box-shadow: 0px 5px 10px 0px rgba(69,65,78,0.1)">
                        @foreach ($formRekamMedis as $tabName => $tab)
                          @if ($tab['type'] == 'normal')
                            <div class="tab-pane fade {{ $loop->index == 0 ? 'show active' : '' }}" id="area-tab-{{ $loop->index }}-{{ $logRekamMedis->id }}" role="tabpanel" style="min-height: 300px;">
                              @foreach ($tab['content'] as $column)
                                @include('components.forms.tabs.section_content_v2', [
                                  'tab' => $tab,
                                  'column' => $column,
                                  'data' => $information,
                                ])
                              @endforeach
                            </div>
                          @elseif ($tab['type'] == 'section')
                            <div class="tab-pane fade {{ $loop->index == 0 ? 'show active' : '' }}" id="area-tab-{{ $loop->index }}-{{ $logRekamMedis->id }}" role="tabpanel" style="min-height: 300px;">
                              @foreach ($tab['content'] as $column)
                                <div class="card-header">
                                  <div class="card-title">{{ $column['section'] }}</div>
                                </div>
                                <div class="card-body">
                                  <div class="row">
                                    @foreach ($column['content'] as $sectionedColumn)
                                      @include('components.forms.tabs.section_content_v2', [
                                        'tab' => $column['content'],
                                        'column' => $sectionedColumn,
                                        'data' => $information,
                                      ])
                                    @endforeach
                                  </div>
                                </div>
                              @endforeach
                            </div>
                          @elseif ($tab['type'] == 'tindakan_dental')
                            <div class="tab-pane fade {{ $loop->index == 0 ? 'show active' : '' }}" id="area-tab-{{ $loop->index }}-{{ $logRekamMedis->id }}" role="tabpanel" style="min-height: 300px;">
                              <div class="row">
                                @include('pages.tindakan.form_tindakan_lab_dental_rujukan',
                                  [
                                    'log_type'        => $logRekamMedis->tipe,
                                    'riwayatId'       => $logRekamMedis->id,
                                    'master_tarif_id' => $logRekamMedis->master_unit->tarif_jenis_id,
                                    'status'          => $logRekamMedis->status,
                                    'data'            => $logRekamMedis->tindakan,
                                  ]
                                )
                              </div>
                            </div>
                          @elseif ($tab['type'] == 'table')
                            <div class="tab-pane fade {{ $loop->index == 0 ? 'show active' : '' }}" id="area-tab-{{ $loop->index }}-{{ $logRekamMedis->id }}" role="tabpanel" style="min-height: 300px;">
                              <div class="row">
                                @include(
                                  'components.forms.tabs.tab_content_table',
                                  [
                                    'tab' => $tab['content'],
                                    'tabIndex' => $loop->index,
                                    'data' => $data,
                                    'dataTindakan' => $dataTindakan,
                                    'status' => $riwayatPasien['status']
                                  ]
                                )
                              </div>
                            </div>
                          @elseif ($tab['type'] == 'table2')
                            <div class="tab-pane fade {{ $loop->index == 0 ? 'show active' : '' }}" id="area-tab-{{ $loop->index }}-{{ $logRekamMedis->id }}" role="tabpanel" style="min-height: 300px;">
                              <div class="row">
                                @include('pages.tindakan.form_tindakan_v2',
                                  [
                                    'log_type'        => $logRekamMedis->tipe,
                                    'riwayatId'       => $logRekamMedis->id,
                                    'master_tarif_id' => $logRekamMedis->master_unit->tarif_jenis_id,
                                    'status'          => $logRekamMedis->status,
                                    'data'            => $logRekamMedis->tindakan,
                                  ]
                                )
                              </div>
                            </div>
                          @elseif ($tab['type'] == 'odontogram')
                            <div class="tab-pane fade {{ $loop->index == 0 ? 'show active' : '' }}" id="area-tab-{{ $loop->index }}-{{ $logRekamMedis->id }}" role="tabpanel" style="min-height: 300px;">
                              <div class="row">
                                @include('pages.odontogram.form_odontogram_v2', ['name' => ($tab['name'] ?? 'odontogram') . '_' . $logRekamMedis->id, 'log_type' => $logRekamMedis->tipe, 'dataOdontogram' => $logRekamMedis->odontogram ])
                              </div>
                            </div>
                          @elseif ($tab['type'] == 'mukosa')
                            <div class="tab-pane fade {{ $loop->index == 0 ? 'show active' : '' }}" id="area-tab-{{ $loop->index }}-{{ $logRekamMedis->id }}" role="tabpanel" style="min-height: 300px;">
                              <div class="row">
                                @include('pages.odontogram.form_mukosa_v2', ['name' => ($tab['name'] ?? 'mukosa') . '_' . $logRekamMedis->id, 'log_type' => $logRekamMedis->tipe, 'dataMukosa' => $logRekamMedis->mukosa ])
                              </div>
                            </div>
                          @elseif ($tab['type'] == 'bahan')
                            @include('components.forms.tabs.tab_content_bahan', [
                              'tab' => $tab['content'],
                              'tabIndex' => $loop->index,
                              'data' => $logRekamMedis->bahan
                            ])
                          @elseif ($tab['type'] == 'resep')
                            @include('components.forms.tabs.tab_content_resep', [
                              'tab' => $tab['content'],
                              'tabIndex' => $loop->index,
                              'data' => $logRekamMedis->resep
                            ])
                          @elseif ($tab['type'] == 'tindakanradiologi')
                            @include('components.forms.tabs.tab_content_tindakan_radiologi', [
                              'tab' => $tab['content'],
                              'tabIndex' => $loop->index,
                              'data' => $data
                            ])
                          @endif

                        @endforeach
                      </div>
                  </div>
                  <!-- tab-content -->
                </div>
                @if($logRekamMedis->status !== 'Done')
                <div class="row">
                  <div class="col-md-12">
                    <div class="form-group form-inline" style="margin-top: 20px; justify-content: space-between;">
                        <div>
                          <button type="button" class="btn btn-lg btn-warning" onclick="">Reset</button>
                          <button type="button" class="btn btn-lg btn-secondary" onclick="simpanRekamMedis();">Simpan</button>
                        </div>
                        <button type="button" class="btn btn-lg btn-success" onclick="finalize_modal()">Finalisasi</button>
                    </div>
                  </div>
                </div>
                @endif
              </form>
              <!-- Kunjungan Finalize Modal -->
              <div class="modal fade" id="rekam-medis-finalize-modal">
                <div class="modal-dialog modal-dialog-centered">
                  <div class="modal-content">
                    <div class="modal-header card-success text-center" style="font-size: 20px;">
                      <div class="modal-title" style="font-size: 20px;">
                        Finalisasi Data {{$logRekamMedis->tipe}}
                      </div>
                    </div>
                    <div class="modal-body">
                      <div class="text-center">
                        <div class="alert alert-warning" role="alert" style="font-size: 20px;">
                          Setelah finalisasi, data tidak dapat diubah lagi
                          <br>
                          Apakah anda yakin untuk melakukan finalisasi?
                        </div>
                      </div>
                    </div>
                    <div class="modal-footer">
                      <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Batal</button>
                      <button type="button" class="btn btn-success" data-dismiss="modal"
                        onclick="finalize()">Finalisasi</button>
                    </div>
                  </div>
                </div>
              </div>
              <!-- Kunjungan Finalize Modal -->
              <div class="col-md-12 col-12">
                <div class="dropdown-divider"></div>
                <div class="row">
                  <div class="col-md-6 col-12">
                    <b>Rujukan Dari</b>
                    <table>
                      @if ($logRekamMedis->rujukan_ke !== null)
                        <tr>
                          <td>Poli/Unit</td>
                          <td>:</td>
                          <td>{{ $logRekamMedis->rujukan_ke->riwayat_pasien_asal->log_type }}</td>
                        </tr>
                        <tr>
                          <td>Keterangan</td>
                          <td>:</td>
                          <td>{{ $logRekamMedis->rujukan_ke->description }}</td>
                        </tr>
                      @endif
                    </table>
                  </div>
                  <div class="col-md-6 col-12">
                    <b>Rujukan Ke</b>
                    <table>
                      @if ($logRekamMedis->rujukan_dari !== null)
                        <tr>
                          <td>Poli/Unit</td>
                          <td>:</td>
                          <td>{{ $logRekamMedis->rujukan_dari->riwayat_pasien_rujukan->log_type }}</td>
                        </tr>
                        <tr>
                          <td>Keterangan</td>
                          <td>:</td>
                          <td>{{ $logRekamMedis->rujukan_dari->description }}</td>
                        </tr>
                      @endif
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@push('javascript')
	<!-- javascript body here -->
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

    function setFormAndButtonActive() {
      $('#' + window.localStorage.getItem('FormActive')).click();
      $('#' + window.localStorage.getItem('ButtonActive')).click();
    };

    function create_tanggal_indo(tanggal) {
      const tgl = new Date(tanggal);
      return tgl.getDate().toString().padStart(2, '0') + '-' + tgl.getMonth() + 1 + '-' + tgl.getFullYear();
    };

    $('.readonly').attr('readonly', 'readonly');

    async function setFormActive(a) {
      window.localStorage.setItem('FormActive', $(a).attr('id'));
    };

    async function setButtonActive(a) {
      window.localStorage.setItem('ButtonActive', $(a).attr('id'));
    };

    function finalize_modal(riwayatId) {
      $('#rekam-medis-finalize-modal').modal('show');
    };

    function finalize() {
        submit_form({finalize : 1});
    };

    function simpanRekamMedis() {
      swal({
        title: 'Simpan Data',
        showLoaderOnConfirm: true,
        buttons: {
          cancel: {
            visible: true,
            text: 'Batal',
            className: 'btn btn-warning'
          },
          confirm: {
            text: 'Simpan',
            className: 'btn btn-success'
          }
        }
      }).then((Simpan) => {
        if (Simpan) {
            submit_form();
        } else {
            swal.close();
        }
      });
    }

    async function submit_form(data) {
      $('#overlay').show();
      $('.readonly').removeAttr('readonly');
      if (typeof captureAllOdontogramBase64 === 'function') {
        await captureAllOdontogramBase64();
      }
      $('#form-rekam-medis').ajaxForm({
        data: data,
        success: function (response) {
          $('#overlay').hide();
          if (response.status == true) {
            setFormAndButtonActive();
            swal({
              title: response.message,
              type: 'success',
              icon: 'success'
            }).then((Confirm) => {
              location.reload();
            });
            $('.readonly').attr('readonly', 'readonly');
          } else {
            swal({
              title: response.message,
              type: 'error',
              icon: 'error'
            });
          }
        },
        error: function () {
          swal({
            title: 'Transaksi Error',
            type: 'error',
            icon: 'error'
          });
        }
      }).submit();
    }
  </script>
@endpush
