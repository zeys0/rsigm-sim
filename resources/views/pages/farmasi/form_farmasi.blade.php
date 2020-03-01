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
                    <div class="col-md-12 ">
                        <div class="tab-content" id="pills-tabContent"
                            style="border: 1px solid #ebedf2; margin-top: 0px !important; padding-top: 10px !important; padding-bottom: 10px !important; box-shadow: 0px 5px 10px 0px rgba(69,65,78,0.1)">
                            <div class="tab-pane fade show active" id="area-tab-1-xx1" role="tabpanel"
                                style="min-height: 300px;">
                                <div class="card-body">
                                    <form id="form-farmasi" method="POST" action="">
                                        {{ csrf_field() }} {{ method_field('POST') }}
                                        <span style="font-size: 20px;">{{$dataSpesialis['nama']}}<b></b></span>
                                        <hr class="mb-3" style="margin-top: -1px;">
                                        <div class="table-responsive mb-3">
                                            <table class="table table-striped table-bordered">
                                                <thead>
                                                    <th>No</th>
                                                    <th>Nama Obat</th>
                                                    <th>Dosis</th>
                                                    <th>Jumlah</th>
                                                    <th>Cara Pemmberian</th>
                                                    <th>Waktu Pemberian</th>
                                                    <th>Harga Jual</th> 
                                                </thead>
                                                <tbody>
                                                    @foreach($logFarmasi->logFarmasiDetail as $farmasi) 
                                                    <tr>
                                                        <input type="hidden" name="id[]" value="{{ $farmasi->id}}">
                                                        <input type="hidden" name="log_farmasi_id[]" value="{{ $farmasi->log_farmasi_id}}">
                                                        <input type="hidden" name="obat[]" value="{{ $farmasi->obat_id}}">
                                                        <td>{{ $loop->iteration }}</td>
                                                        <td>{{$farmasi->nama_obat}}</td>
                                                        <td>
                                                            <input type="number" min="0" class="form-control"
                                                            name="dosis[]"
                                                            value="{{ $farmasi->dosis }}">
                                                        </td>
                                                        <td>
                                                            <input type="number" min="0" class="form-control"
                                                            name="jumlah[]"
                                                            value="{{ $farmasi->jumlah }}">
                                                        </td>
                                                        <td>
                                                            <input type="text" class="form-control"
                                                            name="cara_pemberian[]"
                                                            value="{{ $farmasi->cara_pemberian }}">
                                                        </td>
                                                        <td> 
                                                            <input type="text" class="form-control"
                                                            name="waktu_pemberian[]"
                                                            value="{{ $farmasi->waktu_pemberian }}">
                                                        </td>
                                                        <td>
                                                            <input type="number" class="form-control"
                                                            name="harga_jual[]"
                                                            value="{{ $farmasi->harga_jual }}">
                                                        </td> 
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>

                                        </div>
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
