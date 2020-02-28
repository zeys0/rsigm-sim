<div class="row">
    <div class="col-md-12">
        <div class="card" style="margin-top: 30px;">
            <div class="card-header-custom">
                Farmasi
                <a href="{{ url('rujukanEksternal/add/' . $riwayatPasien->log_pendaftaran_id) }}"
                    data-riwayat_pasien_id="{{$riwayatPasien->id}}"
                    data-log-pendaftaran-id="{{$riwayatPasien->log_pendaftaran_id}}"
                    class="btn btn-white btn-border btn-round btn-sm float-right mr-1">
                    <i class="fas fa-paper-plane"> Rujukan Eksternal</i>
                </a>
                <button type="button" data-riwayat_pasien_id="{{$riwayatPasien->id}}"
                    data-log_type="{{$riwayatPasien->log_type}}"
                    class="btn btn-white btn-border btn-round btn-sm float-right" onclick="open_modal(this);">
                    <i class="icon-action-redo"> Rujukan</i>
                </button>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-2 col-12">
                        <ul class="nav flex-column nav-pills nav-secondary" id="pills-tab" role="tablist"
                            aria-orientation="vertical">
                            <li class="nav-item" style="background-color: white;">
                                <a class="nav-link active" id="btn-tab-1-xx1" data-toggle="pill" href="#area-tab-1-xx1"
                                    role="tab" style="text-align: left; padding-left: 5px;">
                                    1. Sub menu
                                </a> 
                            </li>
                        </ul>
                    </div>
                    <div class="col-md-10 col-12">
                        <div class="tab-content" id="pills-tabContent"
                            style="border: 1px solid #ebedf2; margin-top: 0px !important; padding-top: 10px !important; padding-bottom: 10px !important; box-shadow: 0px 5px 10px 0px rgba(69,65,78,0.1)">
                            <div class="tab-pane fade show active" id="area-tab-1-xx1" role="tabpanel"
                                style="min-height: 300px;">
                                <div class="card-body">
                                    <form id="form-farmasi" method="POST" action="">
                                        {{ csrf_field() }} {{ method_field('POST') }}
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 col-12">
                        <div class="dropdown-divider"></div>
                        <div class="row">
                            <div class="col-md-6 col-12">
                                <b>Rujukan Dari</b>
                                <table>
                                    @if($riwayatPasien->rujukan_ke<>null)
                                        <tr>
                                            <td>Poli/Unit</td>
                                            <td>:</td>
                                            <td>{{ $riwayatPasien->rujukan_ke->riwayat_pasien_asal->log_type }}</td>
                                        </tr>
                                        <tr>
                                            <td>Keterangan</td>
                                            <td>:</td>
                                            <td>{{ $riwayatPasien->rujukan_ke->description }}</td>
                                        </tr>
                                        @endif
                                </table>
                            </div>
                            <div class="col-md-6 col-12">
                                <b>Rujukan Ke</b>
                                <table>
                                    @if ($riwayatPasien->rujukan_dari<>null)
                                        <tr>
                                            <td>Poli/Unit</td>
                                            <td>:</td>
                                            <td>{{ $riwayatPasien->rujukan_dari->riwayat_pasien_rujukan->log_type }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Keterangan</td>
                                            <td>:</td>
                                            <td>{{ $riwayatPasien->rujukan_dari->description }}</td>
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
