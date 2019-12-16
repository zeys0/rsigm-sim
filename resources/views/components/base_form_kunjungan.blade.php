<div class="row" id="title-{{$riwayatPasien->id}}" style="height: 45px;"></div>
<div class="row">
    <div class="col-md-12">
        <div class="card mt-5">
            <div class="card-header-custom">
                {{ $title }}
                @if ($title<>"Radiologi")
                  @if ($title=="Oral Screening")
                    @if($riwayatPasien->log_pendaftaran_id<>$data['log_pendaftaran_id'])
                    @else
                    <button type="button" data-riwayat_pasien_id="{{$riwayatPasien->id}}" data-log_type="{{$riwayatPasien->log_type}}" class="btn btn-white btn-border btn-round btn-sm float-right" onclick="open_modal(this);">
                      <i class="icon-action-redo"> Rujukan</i>
                    </button>
                    @endif
                  @else
                  <button type="button" data-riwayat_pasien_id="{{$riwayatPasien->id}}" data-log_type="{{$riwayatPasien->log_type}}" class="btn btn-white btn-border btn-round btn-sm float-right" onclick="open_modal(this);">
                    <i class="icon-action-redo"> Rujukan</i>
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
