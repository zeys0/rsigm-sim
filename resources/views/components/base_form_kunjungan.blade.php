<div class="row">
    <div class="col-md-12">
          <div class="card mt-5">
                <div class="card-header-custom">
                    {{ $title }}
                    @if (($title != "Radiologi") && ($title != "Lab Dental") && (strpos($title, "Oral Screening") === false ))
                        @if($data['status']!== 'Done')
                            <!-- <a href="{{ url('rujukanEksternal/add/' . $riwayatPasien->log_pendaftaran_id) }}" data-riwayat_pasien_id="{{$riwayatPasien->id}}" data-log-pendaftaran-id="{{$riwayatPasien->log_pendaftaran_id}}" class="btn btn-white btn-border btn-round btn-sm float-right mr-1">
                                <i class="fas fa-paper-plane"> Rujukan Eksternal</i>
                            </a>
                            open_modal_rujukan_eksternal(a) -->
                          <button type="button" data-riwayat_pasien_id="{{$riwayatPasien->id}}" data-log_type="{{$riwayatPasien->log_type}}"
                            data-rujukan_dari_unit_id="{{ $riwayatPasien->master_unit->id }}" data-jenis_tarif_id="{{ $riwayatPasien->master_unit->tarif_jenis_id }}"
                            data-jenis_tarif_nama="{{ $riwayatPasien->master_unit->masterJenisTarif->nama_tarif_jenis }}" class="btn btn-white btn-border btn-round btn-sm float-right mr-1" onclick="open_modal_rujukan_eksternal(this);">
                              <i class="fas fa-paper-plane"> Rujukan Eksternal</i>
                          </button>
                          <button type="button" data-riwayat_pasien_id="{{$riwayatPasien->id}}" data-log_type="{{$riwayatPasien->log_type}}"
                            data-rujukan_dari_unit_id="{{ $riwayatPasien->master_unit->id }}" data-jenis_tarif_id="{{ $riwayatPasien->master_unit->tarif_jenis_id }}"
                            data-jenis_tarif_nama="{{ $riwayatPasien->master_unit->masterJenisTarif->nama_tarif_jenis }}" class="btn btn-white btn-border btn-round btn-sm float-right mr-1" onclick="open_modal_rujukan_internal(this);">
                              <i class="fas fa-paper-plane"> Rujukan Internal</i>
                          </button>
                            <button type="button"
                              data-riwayat_pasien_id="{{$riwayatPasien->id}}"
                              data-log_type="{{$riwayatPasien->log_type}}"
                              data-rujukan_jenis_tarif_id="{{ $riwayatPasien->master_unit->tarif_jenis_id }}"
                              data-rujukan_dari_unit_id="{{ $riwayatPasien->master_unit->id }}"
                              data-rujukan_jenis_tarif_nama="{{ $riwayatPasien->master_unit->masterJenisTarif->nama_tarif_jenis }}"
                              class="btn btn-white btn-border btn-round btn-sm float-right mr-1" onclick="open_modal(this);">
                                <i class="fas fa-share"> Pemeriksaan Penunjang</i>
                            </button>
                            <button type="button" data-riwayat_pasien_id="{{$riwayatPasien->id}}" data-log_type="{{$riwayatPasien->log_type}}"
                              data-rujukan_dari_unit_id="{{ $riwayatPasien->master_unit->id }}" data-jenis_tarif_id="{{ $riwayatPasien->master_unit->tarif_jenis_id }}"
                              data-jenis_tarif_nama="{{ $riwayatPasien->master_unit->masterJenisTarif->nama_tarif_jenis }}" class="btn btn-white btn-border btn-round btn-sm float-right mr-1" onclick="open_modal2(this);">
                                <i class="fas fa-medkit"> Lab Dental</i>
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
