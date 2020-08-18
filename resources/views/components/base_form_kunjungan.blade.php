<div class="row">
    <div class="col-md-12">
          <div class="card mt-5">
                <div class="card-header-custom">
                    {{ $title }}
                    @if ($title == "Oral Screening")
                        @if($riwayatPasien->log_pendaftaran_id == $data['log_pendaftaran_id'])
                            <a href="{{ url('rujukanEksternal/add/' . $riwayatPasien->log_pendaftaran_id) }}" data-riwayat_pasien_id="{{$riwayatPasien->id}}" data-log-pendaftaran-id="{{$riwayatPasien->log_pendaftaran_id}}" class="btn btn-white btn-border btn-round btn-sm float-right mr-1">
                                <i class="fas fa-paper-plane"> Rujukan Eksternal</i>
                            </a>
                            <button type="button" data-riwayat_pasien_id="{{$riwayatPasien->id}}" data-log_type="{{$riwayatPasien->log_type}}" data-rujukan_dari_unit_id="{{ $riwayatPasien->master_unit->tarif_jenis_id }}" class="btn btn-white btn-border btn-round btn-sm float-right mr-1" onclick="open_modal(this);">
                                <i class="icon-action-redo"> Pemeriksaan Penunjang</i>
                            </button>
                        @endif
                    @elseif ($title <> "Radiologi")
                        @if($data['status']!== 'Done')
                            <a href="{{ url('rujukanEksternal/add/' . $riwayatPasien->log_pendaftaran_id) }}" data-riwayat_pasien_id="{{$riwayatPasien->id}}" data-log-pendaftaran-id="{{$riwayatPasien->log_pendaftaran_id}}" class="btn btn-white btn-border btn-round btn-sm float-right mr-1">
                                <i class="fas fa-paper-plane"> Rujukan Eksternal</i>
                            </a>
                            <button type="button" data-riwayat_pasien_id="{{$riwayatPasien->id}}" data-log_type="{{$riwayatPasien->log_type}}" data-rujukan_dari_unit_id="{{ $riwayatPasien->master_unit->tarif_jenis_id }}" class="btn btn-white btn-border btn-round btn-sm float-right mr-1" onclick="open_modal(this);">
                                <i class="fas fa-share"> Pemeriksaan Penunjang</i>
                            </button>
                        @endif
                    @endif
                </div>
                <div class="card-body">
                    {{ $slot }}
                </div>
          </div>
    </div>
</div>
