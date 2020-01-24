<div class="col-12">
    <form id="form-rawat-inap2-{{$riwayatPasien->id}}" method="POST" action="{{ url('rawatInap/insertTindakan') }}">
        {{ csrf_field() }} {{ method_field('POST') }}
        <input type="hidden" name="log_id" value="{{$riwayatPasien->log_id}}">
        <div class="row">
            <div class="col-12">
                <div class="form-group form-inline row">
                    <label class="col-form-label col-md-2 col-12" style="text-align: left;">Layanan / Tindakan</label>
                    <div class="col-md-10 col-12">
                        <select id="tindakan_id-{{$riwayatPasien->id}}" name="tindakan_id"
                            class="form-group input-full required select2" style="width: 100%;">
                            @foreach($tindakanList as $tindakan)
                            <option value="{{ $tindakan->idterapi_gigi }}">{{ $tindakan->nama_terapi }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="form-group form-inline row">
                    <label class="col-form-label col-md-2 col-12" style="text-align: left;">Tenaga Medis</label>
                    <div class="col-md-10 col-12" id="tenaga_medis-{{$riwayatPasien->id}}">
                        <div class="input-group">
                            <div class="input-group-prepend" style="width: 10%;">
                                <button class="btn btn-default btn-border" type="button" style="width: 100%;"
                                    onclick="addKaryawanList('tenaga_medis-{{$riwayatPasien->id}}');">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                            <select id="tenaga_medis_id-{{$riwayatPasien->id}}[]" name="tenaga_medis_id[]"
                                class="form-group input-full required select2" style="width: 90%;">
                                @foreach($karyawanList as $dokter)
                                <option value="{{ $dokter->id }}">{{ $dokter->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="form-group form-inline row">
                    <label class="col-form-label col-md-2 col-12" style="text-align: left;">Keterangan</label>
                    <div class="col-md-10 col-12">
                        <textarea id="keterangan-tindakan-{{$riwayatPasien->id}}" name="keterangan_tindakan"
                            class="form-group input-full required" rows="6"
                            style="width: 100%; height: 145px;"></textarea>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <button type="button" class="btn btn-success"
                    onclick="submit_form('form-rawat-inap2-{{$riwayatPasien->id}}');"
                    style="margin-left: 5px;">Simpan</button>
            </div>
        </div>
    </form>
    <div class="dropdown-divider"></div>
    <div class="table-responsive">
        <table id="tabel-data-{{$riwayatPasien->id}}" class="display table table-striped" width="100%">
            <thead>
                <tr>
                    <th style="vertical-align: middle;">Tanggal</th>
                    <th style="vertical-align: middle;">Layanan / Tindakan</th>
                    <th style="vertical-align: middle;">Tenaga Medis</th>
                    <th style="vertical-align: middle;">Keterangan</th>
                    <!-- <th style="text-align: center; vertical-align: middle; width: 50px;"><i class="icon-grid"></i></th> -->
                </tr>
            </thead>
            <tbody>
                @foreach ($dataDetail->rawat_inap_layanan as $rawatInapTindakan)
                <tr>
                    <td>{{ $rawatInapTindakan->created_at }}</td>
                    <td>{{ $rawatInapTindakan->layanan->tindakan }}</td>
                    <td>
                        @foreach ($rawatInapTindakan->tenaga_medis as $rawatInapTenagaMedis)
                        {{ $rawatInapTenagaMedis->karyawan->nama }}<br>
                        @endforeach
                    </td>
                    <td>{{ $rawatInapTindakan->keterangan }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
