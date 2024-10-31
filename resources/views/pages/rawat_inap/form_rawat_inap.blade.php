
<div class="row">
    <div class="col-md-12">
        <div class="card mt-5">
            <div class="card-header-custom">
                Rawat Inap
                <button type="button" data-riwayat_pasien_id="{{$riwayatPasien->id}}"
                  data-log-pendaftaran-id="{{$riwayatPasien->log_pendaftaran_id}}"
                  log_type="Rawat Inap"
                  class="btn btn-white btn-border btn-round btn-sm float-right mr-1" onclick="open_modal_rujukan_eksternal(this);">
                  <i class="fas fa-paper-plane"> Rujukan Eksternal</i>
                </button>
                <button type="button" data-riwayat_pasien_id="{{$riwayatPasien->id}}"
                  data-log-pendaftaran-id="{{$riwayatPasien->log_pendaftaran_id}}"
                  class="btn btn-white btn-border btn-round btn-sm float-right mr-1" onclick="open_modal_rujukan_internal(this);">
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
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-2 col-12">
                        <ul class="nav flex-column nav-pills nav-secondary" id="pills-tab" role="tablist"
                            aria-orientation="vertical">
                            <li class="nav-item" style="background-color: white;">
                                <a class="nav-link active" id="btn-tab-1-{{$riwayatPasien->id}}" data-toggle="pill"
                                    href="#area-tab-1-{{$riwayatPasien->id}}" role="tab"
                                    style="text-align: left; padding-left: 5px;">
                                    1. Informasi
                                </a>
                            </li>
                            <li class="nav-item" style="background-color: white;">
                                <a class="nav-link" id="btn-tab-2-{{$riwayatPasien->id}}" data-toggle="pill"
                                    href="#area-tab-2-{{$riwayatPasien->id}}" role="tab"
                                    style="text-align: left; padding-left: 5px;">
                                    2. Tindakan
                                </a>
                            </li>
                        </ul>
                    </div>

                    <div class="col-md-10 col-12">
                        <div class="tab-content" id="pills-tabContent"
                            style="border: 1px solid #ebedf2; margin-top: 0px !important; padding-top: 10px !important; padding-bottom: 10px !important; box-shadow: 0px 5px 10px 0px rgba(69,65,78,0.1)">
                            <div class="tab-pane fade show active" id="area-tab-1-{{$riwayatPasien->id}}"
                                role="tabpanel" style="min-height: 300px;">
                                <div class="card-body">
                                    <form id="form-{{$riwayatPasien->id}}" method="POST"
                                        action="{{ url('rawatInap/update') }}">
                                        {{ csrf_field() }} {{ method_field('POST') }}
                                        <input type="hidden" name="log_id" value="{{$riwayatPasien->log_id}}">
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="form-group form-inline row">
                                                    <label class="col-form-label col-md-2 col-12" style="text-align: left;">Nomor Ruangan</label>
                                                    <div class="col-md-10 col-12">
                                                        @if($dataDetail->status=='Ready')
                                                            <select id="kamar_id-{{$riwayatPasien->id}}" name="kamar_id" class="form-group input-full required select2" style="width: 100%;">
                                                                @foreach($kamarList as $kamar)
                                                                <option value="{{ $kamar->id }}" {{ $kamar->id==$dataDetail->kamar_id ? 'selected' : '' }} {{ $kamar->status_kamar=='Not Ready' ? 'disabled' : '' }}>
                                                                    {{ $kamar->kamar_type->type}} - {{ $kamar->nomor }} @if(isset($bookedRoom[$kamar->id])) {{ '(' . $bookedRoom[$kamar->id] . ')' }} @endif
                                                                </option>
                                                                @endforeach
                                                            </select>
                                                        @else
                                                            <input class="form-control input-full"
                                                                value="{{ $dataDetail->kamar!=null ? $dataDetail->kamar->kamar_type->type : '~' }} | {{ $dataDetail->kamar!=null ? $dataDetail->kamar->nomor : '~'}}"
                                                                readonly>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="form-group form-inline row">
                                                    <label class="col-form-label col-md-2 col-12"
                                                        style="text-align: left;">Dokter (DPJP)</label>
                                                    <div class="col-md-10 col-12">
                                                        @if($dataDetail->status=='Ready')
                                                            <select id="dokter_id-{{$riwayatPasien->id}}" name="dokter_id"
                                                                class="form-group input-full required select2"
                                                                style="width: 100%;">
                                                                <option value="" disabled>Pilih Dokter</option>
                                                                @foreach($dokterList as $dokter)
                                                                    <option value="{{ $dokter->id }}">{{ $dokter->name ?? 'Tidak ada data' }} </option>
                                                                @endforeach
                                                            </select>
                                                        @else
                                                            <input class="form-control input-full"
                                                                value="{{$dataDetail->dokter->name ?? 'Tidak ada data'}}" readonly>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="form-group form-inline row">
                                                    <label class="col-form-label col-md-2 col-12"
                                                        style="text-align: left;">Keterangan</label>
                                                    <div class="col-md-10 col-12">
                                                        <textarea id="keterangan-{{$riwayatPasien->id}}"
                                                            name="keterangan"
                                                            class="form-control form-group input-full required" rows="6"
                                                            style="width: 100%; height: 145px;" @if($dataDetail->status!='Ready') readonly @endif>{{ $dataDetail->information }}</textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="area-tab-2-{{$riwayatPasien->id}}" role="tabpanel"
                                style="min-height: 300px;">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-12">
                                            <form id="form-rawat-inap2-{{$riwayatPasien->id}}" method="POST"
                                                action="{{ url('rawatInap/insertTindakan') }}">
                                                {{ csrf_field() }} {{ method_field('POST') }}
                                                <input type="hidden" name="log_id" value="{{$riwayatPasien->log_id}}">
                                                <input type="hidden" name="log_pendaftaran_id" value="{{$riwayatPasien->log_pendaftaran_id}}">
                                                <div class="row">
                                                    <div class="col-12">
                                                        <div class="form-group form-inline row">
                                                            <input type="hidden" name="pasien_id" value="{{$riwayatPasien->pasien_id}}">
                                                            <label class="col-form-label col-md-2 col-12" style="text-align: left;">Layanan / Tindakan</label>
                                                            <div class="col-md-10 col-12">
                                                                <select id="tindakan_id-{{$riwayatPasien->id}}"
                                                                    name="tindakan_id"
                                                                    class="form-group input-full required select2"
                                                                    style="width: 100%;"
                                                                    onchange="rawatInap{{$riwayatPasien->id}}()">
                                                                    @foreach($tindakanList as $tindakan)
                                                                        <option value="{{ $tindakan->id }}"> {{ $tindakan->tindakan }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="form-group form-inline row">
                                                            <label class="col-form-label col-md-2 col-12"
                                                                style="text-align: left;">Tenaga Medis</label>
                                                            <div class="col-md-10 col-12">
                                                                <div class="input-group" style="display: flex;">
                                                                    <div class="input-group-prepend">
                                                                        <button class="btn btn-default btn-border"
                                                                            type="button"
                                                                            onclick="addKaryawanList('tenaga_medis-{{$riwayatPasien->id}}');">
                                                                            <i class="fas fa-plus"></i>
                                                                        </button>
                                                                    </div>
                                                                    <div style="flex-grow: 2; flex-basis: 5em">
                                                                        <select
                                                                            id="tenaga_medis_id-{{$riwayatPasien->id}}[]"
                                                                            name="tenaga_medis_id[]"
                                                                            class="form-group input-full select2"
                                                                            style="width: 100%;display:block;">
                                                                            @foreach($dokterList as $dokter)
                                                                                <option value="{{ $dokter->id }}" {{$dataDetail->dokter_id == $dokter->id  ? 'selected' : ''}}> {{ $dokter->name ?? 'Tidak ada data' }}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </div>
                                                                    <div style="flex-grow: 2; flex-basis: 5em">
                                                                        <select id="sebagai-{{$riwayatPasien->id}}[]"
                                                                            name="sebagai[]"
                                                                            class="form-group input-full select2"
                                                                            style="width: 100%;display:block;">
                                                                            <option value="Dokter Umum">Dokter Umum
                                                                            </option>
                                                                            <option value="Dokter Spesialis">Dokter
                                                                                Spesialis</option>
                                                                            <option value="Perawat">Perawat</option>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group form-inline row">
                                                            <label class="col-form-label col-md-2 col-12" style="text-align: left;">Jumlah</label>
                                                            <div class="col-md-10 col-12">
                                                                <input type="number" id="jumlah-tindakan-{{ $riwayatPasien->id }}" name="jumlah"
                                                                    class="form-control input-full required" placeholder="Jumlah" min="1" value="1"
                                                                    onkeyup="rawatInap{{$riwayatPasien->id}}()" onclick="rawatInap{{$riwayatPasien->id}}()" />
                                                            </div>
                                                        </div>
                                                        <div class="form-group form-inline row">
                                                            <label class="col-form-label col-md-2 col-12" style="text-align: left;">Total Biaya</label>
                                                            <div class="col-md-10 col-12">
                                                                <input type="text" id="biaya-tindakan-{{ $riwayatPasien->id }}" name="biaya_tindakan"
                                                                    class="form-control input-full required" placeholder="Biaya" value="0" style="font-weight: bold;"
                                                                    readonly />
                                                                <input type="hidden" id="informasi-biaya-tindakan-{{ $riwayatPasien->id }}" name="informasi_biaya_tindakan" value="" />
                                                            </div>
                                                        </div>
                                                        <div class="form-group form-inline row">
                                                            <label class="col-form-label col-md-2 col-12"
                                                                style="text-align: left;">Keterangan</label>
                                                            <div class="col-md-10 col-12">
                                                                <textarea
                                                                    id="keterangan-tindakan-{{$riwayatPasien->id}}"
                                                                    name="keterangan_tindakan"
                                                                    class="form-group input-full required" rows="6"
                                                                    style="width: 100%; height: 145px;"></textarea>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-12">
                                                        <div class="form-group">
                                                            <button type="button" class="btn btn-success float-right"
                                                                onclick="submit_form('form-rawat-inap2-{{$riwayatPasien->id}}');"
                                                                @if(strtolower($riwayatPasien->log_status) == 'done') disabled='disabled' @endif>Simpan Tindakan</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                            <div class="dropdown-divider"></div>
                                            <div class="table-responsive">
                                                <table id="tabel-data-{{$riwayatPasien->id}}"
                                                    class="display table table-striped" width="100%">
                                                    <thead>
                                                        <tr>
                                                            <th style="vertical-align: middle;">Tanggal</th>
                                                            <th style="vertical-align: middle;">Layanan / Tindakan</th>
                                                            <th style="vertical-align: middle;">Tenaga Medis</th>
                                                            <th style="vertical-align: middle;">Harga</th>
                                                            <th style="vertical-align: middle; text-align: center;"><i class="icon-grid"></i></th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @php
                                                        $total = 0 ;
                                                        @endphp
                                                        @foreach ($dataDetail->rawat_inap_layanan as $rawatInapTindakan)
                                                        <tr>
                                                            <td>{{ $rawatInapTindakan->created_at }}</td>
                                                            <td>{{ $rawatInapTindakan->layanan->tindakan }} (*{{ $rawatInapTindakan->jumlah }})</td>
                                                            <td>
                                                                @foreach ($rawatInapTindakan->tenaga_medis as
                                                                $rawatInapTenagaMedis)
                                                                {{ $rawatInapTenagaMedis->karyawan->name ?? 'Tidak ada data' }} (
                                                                {{ $rawatInapTenagaMedis->sebagai }} )<br>
                                                                @endforeach
                                                            </td>
                                                            <td style="text-align: right;">
                                                                {{ number_format($rawatInapTindakan->total_tarif != 0 ? $rawatInapTindakan->total_tarif : $rawatInapTindakan->tarif_pembulatan) }}
                                                            </td>
                                                            <td class="text-center">
                                                                <!-- Delete Tindakan Button -->
                                                                <button onclick="deleteTindakan({{$rawatInapTindakan->id}}, {{$riwayatPasien->log_pendaftaran_id}})" class="btn btn-danger btn-sm text-center" @if((strtolower($riwayatPasien->log_status) != 'ready') || ($rawatInapTindakan->status_tindakan == 'Done')) disabled='disabled' @endif><i class="icon-trash"></i></button>
                                                            </td>
                                                        </tr>
                                                        @php
                                                        if($rawatInapTindakan->total_tarif == 0){
                                                            $total += $rawatInapTindakan->tarif_pembulatan;
                                                        } else {
                                                            $total += $rawatInapTindakan->total_tarif;
                                                        }
                                                        @endphp
                                                        @endforeach
                                                        <tr>
                                                            <td colspan="3"
                                                                style="text-align: right; font-weight: bold; font-size: 18px;">
                                                                Total :</td>
                                                            <td colspan="2"
                                                                style="text-align: right; font-weight: bold; font-size: 18px;">
                                                                <strong> Rp. {{ number_format($total) }} </strong></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        @if($dataDetail->status=='Ready')
                        <div class="form-group" style="margin-top: 20px;">
                            <button type="button"
                                class="btn btn-lg btn-warning" onclick="open_reset_modal();">Reset</button>
                            <button type="button" class="btn btn-lg btn-secondary"
                                onclick="submit_form('form-{{$riwayatPasien->id}}');">Simpan</button>
                            <button type="button" class="btn btn-lg btn-success float-right"
                                onclick="open_finalize_modal('{{$riwayatPasien->id}}');">Finalisasi</button>
                        </div>
                        @endif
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

@include(
  'components.kunjungan_finalize_modal',
  [
    'riwayatId'   => $riwayatPasien->id,
    'unit'        => $riwayatPasien->master_unit->unit,
    'pasienName'  => $dataDetail->pasien->nama,
    'dokterName'  => ''
  ]
)

<script>
    function addKaryawanList(targetAppend) {
        var action = "addKaryawanList('tenaga_medis-{{$riwayatPasien->id}}')";
        var karyawanList = '<div class="input-group" style=" display:flex;">' +
            '<div class="input-group-prepend">' +
                '<button class="btn btn-default btn-border" type="button" onclick="$(this).parent(\'div\').parent(\'div\').remove();">' +
                    '<i class="fas fa-minus"></i>' +
                '</button>' +
            '</div>' +
            '<div style="flex-grow:2;flex-basis: 5em;">' +
                '<select id="tenaga_medis_id-{{$riwayatPasien->id}}[]" name="tenaga_medis_id[]" class="form-group input-full select2" style="width: 100%;">' +
                    '@foreach($karyawanList as $dokter)' +
                        '<option value="{{ $dokter->id }}">{{ $dokter->name ?? "Tidak ada data" }}</option>' +
                    '@endforeach' +
                '</select>' +
            '</div>' +
                    '<div style="flex-grow:2;flex-basis: 5em;">' +
                        '<select id="sebagai-{{$riwayatPasien->id}}[]" name="sebagai[]" class="form-group input-full select2" style="width: 100%;">' +
                            '<option value="Dokter Umum">Dokter Umum</option>' +
                            '<option value="Dokter Spesialis">Dokter Spesialis</option>' +
                            '<option value="Perawat">Perawat</option>' +
                        '</select>' +
                    '</div>' +
                '</div>' +
            '</div>';
        $('#' + targetAppend).append(karyawanList);
        $('.select2').select2({
            placeholder: {
                text: 'Select an option',
                allowClear: true
            }
        });
        $('.select2').trigger('change');
    }

    function rawatInap{{$riwayatPasien->id}}()
    {
        let tindakan = $('#tindakan_id-{{ $riwayatPasien->id }}').val();
        $.ajax({
            type: "ajax",
            url: "{{ url('rawatInap/detailTindakan') }}",
            method: "POST",
            data: {
                'tindakanId' : tindakan,
            },
            headers: {
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            success: function (data) {
                let jumlah = $('#jumlah-tindakan-{{ $riwayatPasien->id }}').val();
                var biaya = parseInt(jumlah) * parseInt(data.tarif_pembulatan);
                $('#biaya-tindakan-{{ $riwayatPasien->id }}').val(biaya);
                $('#informasi-biaya-tindakan-{{ $riwayatPasien->id }}').val(JSON.stringify(data));
                $('#sebagai-{{$riwayatPasien->id}}').val(data.jenis_tarif.nama_alias).trigger('change');
            },
            error: function (data) {
                swal({
                    title: 'Tarif tindakan belum disetting!',
                    type: 'warning',
                    icon: 'warning'
                });
                $('#biaya-tindakan-{{ $riwayatPasien->id }}').val(0);
                $('#informasi-biaya-tindakan-{{ $riwayatPasien->id }}').val('');
            }
        });
    }

    function addItemIntoTableRawatInap(riwayatId) {
        alert(($('#tenaga_medis_id-' + riwayatId)).length);
        var action = "hapus_row_oral_screening(this, 'tabel-data-" + riwayatId + "')";
        var tambah = '<tr>' +
                '<td>{{ date("Y-m-d H:i") }}</td>' +
                '<td>' +
                    $('#tindakan_id-' + riwayatId).val() +
                '</td>' +
                '<td>' +
                    $('#tenaga_medis_id-' + riwayatId[1]).val() +
                '</td>' +
                '<td>' +
                    $('#keterangan-tindakan-' + riwayatId).val() +
                '</td>' +
                '<td style="text-align: center;">' +
                    '<button id="btn-hapus" type="button" class="btn btn-danger btn-xs btn-round" onclick="' + action + ';">' +
                        '<i class="icon-trash"></i>' +
                    '</button>' +
                '</td>' +
            '</tr>';
        $('#tabel-data-' + riwayatId).append(tambah);
    }

    $(document).ready(function() {
        @if($dataDetail->dokter_id != null)
            $('#dokter_id-{{$riwayatPasien->id}}').val("{{ $dataDetail->dokter_id }}").trigger('change');
        @endif
        @if($dataDetail->kamar_id != null)
            $('#kamar_id-{{$riwayatPasien->id}}').val("{{ $dataDetail->kamar_id }}").trigger('change');
        @endif
        $('#tindakan_id-{{$riwayatPasien->id}}').val("{{ $tindakanList[0]->id }}").trigger('change');
    })

    @if(strtolower($riwayatPasien->log_status) != 'done')
    function deleteTindakan(id, log_pendaftaran_id)
    {
        swal({
            title: 'Hapus data',
            text: "Apakah anda yakin akan menghapus data ini ?",
            type: 'warning',
            icon: "warning",
            showLoaderOnConfirm: true,
            buttons: {
                cancel: {
                    visible: true,
                    text: 'Batal',
                    className: 'btn btn-warning'
                },
                confirm: {
                    text: 'Hapus',
                    className: 'btn btn-danger'
                }
            }
        }).then((Delete) => {
            if(Delete) {
                $.ajax({
                    type: 'ajax',
                    method: 'POST',
                    url: '{{ url("deleteTindakan") }}',
                    data: {
                        "_token" : "{{ csrf_token() }}",
                        "id"     : id,
                        "log_pendaftaran_id" : log_pendaftaran_id
                    },
                    async: true,
                    dataType: 'json',
                    success: function (response) {
                        if (response.status) {
                            swal({
                                title: response.message,
                                type: 'success',
                                icon: 'success'
                            });
                        } else {
                            swal({
                                title: response.message,
                                type: 'error',
                                icon: 'error'
                            });
                        }
                        window.location.reload();
                    },
                    error: function (response) {
                        swal({
                            title: response.message,
                            type: 'error',
                            icon: 'error'
                        });
                    }
                });
            }
        })
    }
    @endif
</script>
