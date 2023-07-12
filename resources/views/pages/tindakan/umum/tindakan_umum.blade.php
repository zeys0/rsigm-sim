@extends('layouts.master')

@section('body')
<div class="panel-header bg-primary-gradient">
  <div class="page-inner py-5">
    <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
      <div>
        <h2 class="text-white pb-2 fw-bold">{{ $title }}</h2>
        <h5 class="text-white op-7 mb-3">{{ $subtitle }}</h5>
      </div>
      <div class="ml-md-auto py-2 py-md-0">
        <button type="button" id="btn-tambah" class="btn btn-white btn-border btn-round mr-2" style="border: 2px solid white !important; margin-bottom: 10px;">
          Tambah Data
        </button>
      </div>
    </div>
  </div>
</div>
<div class="page-inner mt--5">
  <div class="row mt--2">
    <div class="col-md-12">
      <div class="card full-height">
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-striped" id="tabel-data">
              <thead>
                <th>No</th>
                <th style="text-align: center !important;">Kode</th>
                <th style="text-align: center !important;">Tindakan</th>
                <th style="text-align: center !important;">Anastesi</th>
                <th style="text-align: center !important;">Tarif</th>
                <th style="text-align: center !important;"><i class="icon-grid"></i></th>
              </thead>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal -->
<div class="modal" id="modal-detail" tabindex="-1" role="dialog" aria-labelledby="modal-detailLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header" id="header-modal">
        <h5 class="modal-title modal-title-tindakan" id="modal-detailLabel">Tambah Tindakan</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form id="form-data" action="" method="post" data-parsley-validate>
          <div class="col-12">
            <input name="_token" value="{{ csrf_token() }}" type="hidden"/>
            <input type="hidden" id="id" name="id"/>
            <div class="form-group row">
              <label class="col-md-2">Kode</label>
              <div class="col-md-10">
                <input type="text" name="kode_tindakan" id="kode_tindakan" class="form-control required" placeholder="Kode" />
              </div>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-12">
                        <form action="" method="post" id="formTindakan" data-parsley-validate>
                            <input name="_token" value="{{ csrf_token() }}" type="hidden" class="ignore">
                            <input name="_method" value="POST" type="hidden" class="ignore">
                            <input type="text" id="type-submit" hidden>
                            <input type="hidden" id="id" name="id" class="ignore">
                            <input type="hidden" id="tarif_id" name="tarif_id" class="ignore">
                            <div class="form-group row align-items-center">
                                <div class="col-md-2">
                                    <label for="kode">Kode</label>
                                </div>
                                <div class="col-md-10">
                                    <input type="text" name="kode" id="kode" class="form-control ignore required"
                                        placeholder="Kode Tindakan">
                                </div>
                            </div>
                            <div class="form-group row align-items-center">
                                <div class="col-md-2">
                                    <label for="tindakan">Tindakan</label>
                                </div>
                                <div class="col-md-10">
                                    <input type="text" name="tindakan" id="tindakan"
                                        class="form-control ignore required" placeholder="Tindakan">
                                </div>
                            </div>
                            <div class="form-group row align-items-center">
                              <label class="col-md-2" style="text-align: left;">Tindakan Lab</label>
                              <div class="col-md-10">
                                <div class="form-check" style="justify-content: left;">
                                  <label class="form-radio-label">
                                    <input class="form-radio-input ignore" type="radio" name="tindakan_lab"
                                      value="1" required data-parsley-errors-messages-disabled onchange="isTindakanLab(this)">
                                    <span class="form-radio-sign"> &nbsp;&nbsp;Ya</span>
                                  </label>
                                  <label class="form-radio-label">
                                    <input class="form-radio-input ignore" type="radio" name="tindakan_lab"
                                      value="0" required data-parsley-errors-messages-disabled checked onchange="isTindakanLab(this)">
                                    <span class="form-radio-sign"> &nbsp;&nbsp;Tidak</span>
                                  </label>
                                </div>
                              </div>
                            </div>
                            <div class="form-group row align-items-center">
                              <label class="col-md-2" style="text-align: left;">Anastesi</label>
                              <div class="col-md-10">
                                <div class="form-check" style="justify-content: left;">
                                  <label class="form-radio-label">
                                    <input class="form-radio-input ignore" type="radio" name="anastesi"
                                      value="1" required data-parsley-errors-messages-disabled onchange="isAnastesi(this)">
                                    <span class="form-radio-sign"> &nbsp;&nbsp;Ya</span>
                                  </label>
                                  <label class="form-radio-label">
                                    <input class="form-radio-input ignore" type="radio" name="anastesi"
                                      value="0" required data-parsley-errors-messages-disabled checked onchange="isAnastesi(this)">
                                    <span class="form-radio-sign"> &nbsp;&nbsp;Tidak</span>
                                  </label>
                                </div>
                              </div>
                            </div>
                            <div class="form-group row align-items-center">
                                <div class="col-md-2">
                                    <label for="jenis_tarif">Jenis Tarif</label>
                                </div>
                                <div class="col-md-10">
                                    <!-- <input type="text" name="tindakan" id="tindakan" class="form-control required" placeholder="Tindakan"> -->
                                    <select name="jenis_tarif" id="jenis_tarif" class="form-control required">
                                        <option value="pilih" disabled selected hidden>Pilih Jenis Tarif</option>
                                        @foreach($jenisTarifList as $jenisTarif)
                                        <option value="{{ $jenisTarif->id }}">{{ $jenisTarif->nama_tarif_jenis }}
                                        </option>';
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <div class="form-group row align-items-center">
                                        <div class="col-md-4">
                                            <label for="fixed">Fixed Cost</label>
                                        </div>
                                        <div class="col-md-8">
                                            <input type="number" name="fixed" id="fixed_asli"
                                                class="form-control required" placeholder="Rp" value="0" hidden>
                                            <input type="text" id="fixed" class="form-control rupiah required"
                                                placeholder="Rp" value="0" onkeyup="number_format();">
                                        </div>
                                    </div>
                                    <!-- kondisi tarif/cost (dsc cost, lab cost)-->
                                    <div class="form-group row align-items-center" id="variable_cost_element">
                                      <div class="col-md-4">
                                          <label for="variable">Variable Cost</label>
                                      </div>
                                      <div class="col-md-8">
                                          <input type="number" name="variable" id="variable_asli"
                                              class="form-control required" placeholder="Rp" value="0" hidden>
                                          <input type="text" id="variable" class="form-control rupiah required"
                                              placeholder="Rp" value="0" onkeyup="number_format();">
                                      </div>
                                    </div>
                                    <!-- Tindakan lab cost -->
                                    <div class="form-group row align-items-center" id="dsc_cost_element">
                                      <div class="col-md-4">
                                          <label for="dsc_cost">DSC Cost</label>
                                      </div>
                                      <div class="col-md-8">
                                          <input type="number" name="dsc_cost" id="dsc_cost_asli"
                                              class="form-control required" placeholder="Rp" value="0" hidden>
                                          <input type="text" id="dsc_cost" class="form-control rupiah required"
                                              placeholder="Rp" value="0" onkeyup="number_format();">
                                      </div>
                                    </div>
                                    <div class="form-group row align-items-center" id="lab_cost_element">
                                      <div class="col-md-4">
                                          <label for="lab_cost">Lab Dental Cost</label>
                                      </div>
                                      <div class="col-md-8">
                                          <input type="number" name="lab_cost" id="lab_cost_asli"
                                              class="form-control required" placeholder="Rp" value="0" hidden>
                                          <input type="text" id="lab_cost" class="form-control rupiah required"
                                              placeholder="Rp" value="0" onkeyup="number_format();">
                                      </div>
                                    </div>
                                    <!-- End tindakan lab cost -->
                                    <!-- end kondisi tarif/cost -->
                                    <div class="form-group row align-items-center">
                                        <div class="col-md-4">
                                            <label for="laba">Laba</label>
                                        </div>
                                        <div class="col-md-8">
                                            <input type="number" name="laba" id="laba_asli"
                                                class="form-control required" placeholder="Rp" value="0" hidden>
                                            <input type="text" id="laba" class="form-control rupiah required"
                                                placeholder="Rp" value="0" onkeyup="number_format();">
                                        </div>
                                    </div>
                                    <div class="form-group row align-items-center">
                                        <div class="col-md-4">
                                            <label for="total">Total Cost</label>
                                        </div>
                                        <div class="col-md-8">
                                            <input type="number" name="total" id="total_asli"
                                                class="form-control required" placeholder="Rp" value="0" hidden>
                                            <input type="text" id="total" class="form-control rupiah required"
                                                placeholder="Rp" value="0" disabled onkeyup="number_format();">
                                        </div>
                                    </div>
                                    <div class="form-group row align-items-center">
                                        <div class="col-md-4">
                                            <label for="harga">Harga Jual</label>
                                        </div>
                                        <div class="col-md-8">
                                            <input type="number" name="harga" id="harga_asli"
                                                class="form-control required" placeholder="Rp" value="0" hidden>
                                            <input type="text" id="harga" class="form-control rupiah required"
                                                placeholder="Rp" value="0" disabled onkeyup="number_format();">
                                        </div>
                                    </div>
                                    <div class="form-group row align-items-center">
                                        <div class="col-md-4">
                                            <label for="tarif">Tarif</label>
                                        </div>
                                        <div class="col-md-8">
                                            <input type="number" name="tarif" id="tarif_asli"
                                                class="form-control required" placeholder="Rp" value="0" hidden>
                                            <input type="text" id="tarif" class="form-control rupiah required"
                                                placeholder="Rp" value="0" disabled onkeyup="number_format();">
                                        </div>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="form-group row align-items-center">
                                        <div class="col-md-4">
                                            <label for="medis">Jasa Medis</label>
                                        </div>
                                        <div class="col-md-8">
                                            <input type="number" name="medis" id="medis_asli"
                                                class="form-control required" placeholder="Rp" value="0" hidden>
                                            <input type="text" id="medis" class="form-control rupiah required"
                                                placeholder="Rp" value="0" onkeyup="number_format();">
                                        </div>
                                    </div>
                                    <div class="form-group row align-items-center">
                                        <div class="col-md-4">
                                            <label for="jasmed_dokter_bedah">Dokter Bedah</label>
                                        </div>
                                        <div class="col-md-8">
                                            <input type="number" name="jasmed_dokter_bedah" id="jasmed_dokter_bedah_asli"
                                                class="form-control required" placeholder="Rp" value="0" hidden>
                                            <input type="text" id="jasmed_dokter_bedah" class="form-control rupiah required"
                                                placeholder="Rp" value="0" disabled onkeyup="number_format();">
                                        </div>
                                    </div>
                                    <div class="form-group row align-items-center">
                                        <div class="col-md-4">
                                            <label for="jasmed_dokter_anastesi">Dokter Anastesi</label>
                                        </div>
                                        <div class="col-md-8">
                                            <input type="number" name="jasmed_dokter_anastesi" id="jasmed_dokter_anastesi_asli"
                                                class="form-control required" placeholder="Rp" value="0" hidden>
                                            <input type="text" id="jasmed_dokter_anastesi" class="form-control rupiah required"
                                                placeholder="Rp" value="0" disabled onkeyup="number_format();">
                                        </div>
                                    </div>
                                    <div class="form-group row align-items-center">
                                        <div class="col-md-4">
                                            <label for="jasmed_perawat_anastesi">Perawat Anastesi</label>
                                        </div>
                                        <div class="col-md-8">
                                            <input type="number" name="jasmed_perawat_anastesi" id="jasmed_perawat_anastesi_asli"
                                                class="form-control required" placeholder="Rp" value="0" hidden>
                                            <input type="text" id="jasmed_perawat_anastesi" class="form-control rupiah required"
                                                placeholder="Rp" value="0" disabled onkeyup="number_format();">
                                        </div>
                                    </div>
                                    <div class="form-group row align-items-center">
                                        <div class="col-md-4" style="height: calc(2.5rem + 2px);">

                                        </div>
                                    </div>
                                    <div class="form-group row align-items-center">
                                        <div class="col-md-4">
                                            <label for="pembulatan">Pembulatan</label>
                                        </div>
                                        <div class="col-md-8">
                                            <input type="number" name="pembulatan" id="pembulatan_asli"
                                                class="form-control required" placeholder="Rp" value="0" hidden>
                                            <input type="text" id="pembulatan" class="form-control rupiah required"
                                                placeholder="Rp" value="0" onkeyup="number_format();">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <br>
                            <button type="button" class="btn btn-primary" id="btn-simpan">Tambahkan tindakan</button>
                        </form>
                    </div>
                    <div class="col-12">
                        <div class="table-responsive">
                            <table class="table table-striped" id="table_tarif" style="width: 100%;">
                                <thead>
                                    <th style="text-align: center !important;">Jenis Tarif</th>
                                    <th style="text-align: center !important;">Fixed Cost</th>
                                    <th style="text-align: center !important;">Variable Cost</th>
                                    <th style="text-align: center !important;">Total Cost</th>
                                    <th style="text-align: center !important;">Laba</th>
                                    <th style="text-align: center !important;">Harga Jual</th>
                                    <th style="text-align: center !important;">Jasa Medis</th>
                                    <th style="text-align: center !important;">Tarif</th>
                                    <th style="text-align: center !important;">Pembulatan</th>
                                    <th style="text-align: center !important;"><i class="icon-grid"></i></th>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
              </div>
            </div>
            <div class="form-group row">
              <label class="col-md-2" style="text-align: left;">Anastesi</label>
              <div class="col-md-10">
                <div class="form-check" style="justify-content: left;">
                  <label class="form-radio-label">
                    <input id="anastesi_true" class="form-radio-input" type="radio" name="anastesi" value="1" required data-parsley-errors-messages-disabled />
                    <span class="form-radio-sign"> &nbsp;&nbsp;Ya</span>
                  </label>
                  <label class="form-radio-label">
                    <input id="anastesi_false" class="form-radio-input" type="radio" name="anastesi" value="0" required data-parsley-errors-messages-disabled checked />
                    <span class="form-radio-sign"> &nbsp;&nbsp;Tidak</span>
                  </label>
                </div>
              </div>
            </div>
            <div class="table-responsive">
              <table class="table table-striped table-bordered" id="tabel-tarif" style="width: 100%;">
                <thead style="border-top: solid 1px #e5e5e5; border-bottom: solid 1px #e5e5e5;">
                  <th style="text-align: center !important;">Jenis Tarif</th>
                  <th style="text-align: center !important;">Harga Jual</th>
                  <th style="text-align: center !important;">Lab Dental Cost</th>
                  <th style="text-align: center !important;">Jasa Medis</th>
                  <th style="text-align: center !important;">Tarif</th>
                  <th style="text-align: center !important;">Pembulatan</th>
                  <th style="text-align: center !important; width: 50px;"><i class="icon-grid"></i></th>
                </thead>
              </table>
            </div>
            <button type="button" class="btn btn-primary btn-border" id="btn-add-tarif">Tambah Jenis Tarif</button>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Kembali</button>
        <button type="button" class="btn btn-success" id="btn-simpan">Simpan</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal -->
<div class="modal" id="modal-tarif" tabindex="-1" role="dialog" aria-labelledby="modal-detailLabel" aria-hidden="true">
  <div class="modal-dialog" role="document" style="min-width: 700px;">
    <div class="modal-content" style="box-shadow: -5px 3px #585858; border: solid 1px !important;">
      <div class="modal-header">
        <h5 class="modal-title modal-title-tarif">Tarif Tindakan</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form id="form-data-tarif" action="" method="post" data-parsley-validate>
          <div class="row">
            <div class="col-md-6 col-12">
              <div class="form-group row">
                <label class="col-md-4" for="jenis_tarif">Jenis Tarif</label>
                <div class="col-md-8">
                  <input type="hidden" id="tarif_id" name="tarif_id" value=""/>
                  <select name="jenis_tarif_id" id="jenis_tarif_id" class="form-control required">
                    <option value="" disabled selected>Pilih Jenis Tarif</option>
                    @foreach($jenisTarifList as $jenisTarif)
                      <option value="{{ $jenisTarif->id }}">{{ $jenisTarif->nama_tarif_jenis }}</option>';
                    @endforeach
                  </select>
                </div>
              </div>
              <div class="form-group row">
                <div class="col-md-4">
                  <label for="fixed">Fixed Cost</label>
                </div>
                <div class="col-md-8">
                  <input type="text" id="fixed_cost" name="fixed_cost" class="form-control rupiah required" placeholder="Fixed Cost" value="0" onkeyup="hitung_tarif();">
                </div>
              </div>
              <div class="form-group row">
                <div class="col-md-4">
                  <label for="variable">DSC Cost</label>
                </div>
                <div class="col-md-8">
                  <input type="text" id="dsc_cost" name="dsc_cost" class="form-control rupiah required" placeholder="DSC Cost" value="0" onkeyup="hitung_tarif();">
                </div>
              </div>
              <div class="form-group row">
                <div class="col-md-4">
                  <label for="variable">Total Cost</label>
                </div>
                <div class="col-md-8">
                  <input type="text" id="total_cost" name="total_cost" class="form-control rupiah required" placeholder="Total Cost" value="0" disabled/>
                </div>
              </div>
              <div class="form-group row">
                <div class="col-md-4">
                  <label for="variable">Laba</label>
                </div>
                <div class="col-md-8">
                  <input type="text" id="laba" name="laba" class="form-control rupiah required" placeholder="Laba" value="0" onkeyup="hitung_tarif();"/>
                </div>
              </div>
              <div class="form-group row">
                <div class="col-md-4">
                  <label for="variable">Harga Jual</label>
                </div>
                <div class="col-md-8">
                  <input type="text" id="harga_jual" name="harga_jual" class="form-control rupiah required" placeholder="Harga Jual" value="0" disabled/>
                </div>
              </div>
            </div>
            <div class="col-md-6 col-12">
              <div class="form-group row">
                <label class="col-md-4">Lab Dental Cost</label>
                <div class="col-md-8">
                  <input type="text" id="lab_cost" name="lab_cost" class="form-control rupiah required" placeholder="Lab Dental Cost" value="0" onkeyup="hitung_tarif();">
                </div>
              </div>
              <div class="form-group row">
                <label class="col-md-4">Jasa Medis</label>
                <div class="col-md-8">
                  <input type="text" id="jasa_medis" name="jasa_medis" class="form-control rupiah required" placeholder="Rp" value="0" onkeyup="hitung_tarif();">
                </div>
              </div>
              <div class="form-group row" style="justify-content: flex-end;">
                <label class="col-md-5">Dokter Anastesi</label>
                <div class="col-md-6">
                  <input type="text" id="jasmed_dokter_anastesi" name="jasmed_dokter_anastesi" class="form-control rupiah required" placeholder="Rp" value="0" onkeyup="hitung_tarif();">
                </div>
              </div>
              <div class="form-group row" style="justify-content: flex-end;">
                <label class="col-md-5">Dokter Spesialis</label>
                <div class="col-md-6">
                  <input type="text" id="jasmed_dokter_bedah" name="jasmed_dokter_bedah" class="form-control rupiah required" placeholder="Rp" value="0" onkeyup="hitung_tarif();">
                </div>
              </div>
              <div class="form-group row" style="justify-content: flex-end;">
                <label class="col-md-5">Perawat Anastesi</label>
                <div class="col-md-6">
                  <input type="text" id="jasmed_perawat_anastesi" name="jasmed_perawat_anastesi" class="form-control rupiah required" placeholder="Rp" value="0" onkeyup="hitung_tarif();">
                </div>
              </div>
              <div class="form-group row">
                <label class="col-md-4">Tarif</label>
                <div class="col-md-8">
                  <input type="text" id="tarif" name="tarif" class="form-control rupiah required" placeholder="Tarif" value="0" disabled />
                </div>
              </div>
              <div class="form-group row">
                <label class="col-md-4">Pembulatan</label>
                <div class="col-md-8">
                  <input type="text" id="tarif_pembulatan" name="tarif_pembulatan" class="form-control rupiah required" placeholder="Pembulatan" value="0" disabled />
                </div>
              </div>
            </div>
            <div class="col-12">
              <b>Keterangan :</b><br>
              Total Cost = Fixed Cost + DSC Cost<br>
              Harga Jual = Total Cost + Laba<br>
              Total Tarif = Harga Jual + Jasa Medis + Lab Dental Cost<br>
              Pembulatan keatas per Rp. 1.000,-
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Kembali</button>
        <button type="button" class="btn btn-success" id="btn-simpan-tarif">Tambahkan Tarif</button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('javascript')
<script>
  $(document).ready(function () {
    var tabel = $('#tabel-data').DataTable({
      processing: true,
      serverSide: true,
      order: [[1, 'asc']],
      ajax: {
        url: "{{ url('admin/tindakan/data') }}",
        data: {
          type: "{{ $type }}"
        },
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        method: 'POST'
      },
      columns: [
        { data: 'DT_RowIndex', searchable: false, orderable: false, width: '40px', class: 'text-center', },
        { data: 'kode_tindakan', name: 'kode_tindakan', width: '120px' },
        { data: 'tindakan', name: 'tindakan', },
        { data: 'anastesi', name: 'anastesi', },
        { data: 'list_harga', name: 'list_harga', class: 'text-right', width: '300px', },
        { data: 'action', name: 'action', orderable: false, searchable: false, width: '50px', class: 'text-center'},
      ]
    });

    $('#tabel-data').on('click', '#btn-edit', function(){
      $('#overlay').show();
      $.ajax({
        type:     'ajax',
        method:   'get',
        url:      '{{ url("/getTindakanDetail") }}/' + $(this).data('id'),
        async:    true,
        dataType: 'json',
        success:  function(response){
          $('#id').val(response.id);
          $('#kode_tindakan').val(response.kode_tindakan);
          $('#tindakan').val(response.tindakan);
          $('#form-data').attr('action', '{{ url("admin/tindakan/update") }}');
          $('.modal-title-tindakan').html('Edit Data');
          reset_table_tarif();
          for (let index = 0; index < response.master_tarif.length; index++) {
            var addTable =  '<tr>' +
                              '<td>' +
                                '<input type="hidden" name="tarif_id[]" value="' + response.master_tarif[index].id + '"/>' +
                                '<input type="hidden" name="jenis_tarif_id[]" value="' + response.master_tarif[index].tarif_jenis_id + '"/>' +
                                '<input type="hidden" name="fixed_cost[]" value="' + response.master_tarif[index].fixed_cost + '"/>' +
                                '<input type="hidden" name="dsc_cost[]" value="' + response.master_tarif[index].dsc_cost + '"/>' +
                                '<input type="hidden" name="total_cost[]" value="' + response.master_tarif[index].total_cost + '"/>' +
                                '<input type="hidden" name="laba[]" value="' + response.master_tarif[index].laba + '"/>' +
                                '<input type="hidden" name="harga_jual[]" value="' + response.master_tarif[index].harga_jual + '"/>' +
                                '<input type="hidden" name="lab_cost[]" value="' + response.master_tarif[index].lab_cost + '"/>' +
                                '<input type="hidden" name="jasa_medis[]" value="' + response.master_tarif[index].jasa_medis + '"/>' +
                                '<input type="hidden" name="jasmed_dokter_anastesi[]" value="' + response.master_tarif[index].jasmed_dokter_anastesi + '"/>' +
                                '<input type="hidden" name="jasmed_dokter_bedah[]" value="' + response.master_tarif[index].jasmed_dokter_bedah + '"/>' +
                                '<input type="hidden" name="jasmed_perawat_anastesi[]" value="' + response.master_tarif[index].jasmed_perawat_anastesi + '"/>' +
                                '<input type="hidden" name="tarif[]" value="' + response.master_tarif[index].tarif + '"/>' +
                                '<input type="hidden" name="tarif_pembulatan[]" value="' + response.master_tarif[index].tarif_pembulatan + '"/>' +
                                '<input type="hidden" name="hapus_tarif[]" value="Tidak"/>' +
                                response.master_tarif[index].jenis_tarif['nama_tarif_jenis'] +
                              '</td>' +
                              '<td class="text-right">' + numeral(response.master_tarif[index].harga_jual).format() + '</td>' +
                              '<td class="text-right">' + numeral(response.master_tarif[index].lab_cost).format() + '</td>' +
                              '<td class="text-right">' + numeral(response.master_tarif[index].jasa_medis).format() + '</td>' +
                              '<td class="text-right">' + numeral(response.master_tarif[index].tarif).format() + '</td>' +
                              '<td class="text-right">' + numeral(response.master_tarif[index].tarif_pembulatan).format() + '</td>' +
                              '<td class="text-right">' +
                                '<div class="btn-group">' +
                                  '<button type="button" class="btn btn-warning btn-xs" id="btn-edit-tarif" data-id="' + response.master_tarif[index].id + '">' +
                                    '<i class="icon-note"></i>' +
                                  '</button>' +
                                  '<button type="button" class="btn btn-xs btn-danger" id="btn-delete-tarif" onclick="hapus_tarif(this);">' +
                                    '<i class="icon-trash"></i>' +
                                  '</button>' +
                                '</div>' +
                              '</td>' +
                            '</tr>';
            $('#tabel-tarif').append(addTable);
          }
          $('#btn-save').attr('style', 'background-color: #ffc107; border-color: #ffc107;');
          $('#modal-detail').modal('show');
          $('#overlay').hide();
        },
        error: function(){
          swal("Error", "", "error");
          $('#overlay').hide();
        }
      });
    });

    $('#tabel-data').on('click', '#btn-hapus', function () {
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
        if (Delete) {
          $('#overlay').show();
          $.ajax({
            type: 'ajax',
            method: 'post',
            url: '{{ action("TindakanController@delete") }}',
            data: {
                "_token": "{{ csrf_token() }}",
                "id": $(this).data('id')
            },
            async: true,
            dataType: 'json',
            success: function (response) {
              tabel.ajax.reload();
              swal({
                title: response.message,
                type: 'success',
                icon: 'success'
              });
              $('#overlay').hide();
            },
            error: function () {
              tabel.ajax.reload();
              swal({
                title: response.message,
                type: 'error',
                icon: 'error'
              });
              $('#overlay').hide();
            }
          });
        } else {
          swal.close();
        }
      });
    });

    $('#tabel-tarif').on('click', '#btn-edit-tarif', function(){
      $('#overlay').show();
      $.ajax({
        type:     'ajax',
        method:   'get',
        url:      '{{ url("/getTarifDetail") }}/' + $(this).data('id'),
        async:    true,
        dataType: 'json',
        success:  function(response){
          $('#tarif_id').val(response.id);
          $('#jenis_tarif_id').val(numeral(response.tarif_jenis_id).format());
          $('#fixed_cost').val(numeral(response.fixed_cost).format());
          $('#dsc_cost').val(numeral(response.dsc_cost).format());
          $('#total_cost').val(numeral(response.total_cost).format());
          $('#laba').val(numeral(response.laba).format());
          $('#harga_jual').val(numeral(response.harga_jual).format());
          $('#lab_cost').val(numeral(response.lab_cost).format());
          $('#jasa_medis').val(numeral(response.jasa_medis).format());
          $('#jasmed_dokter_anastesi').val(numeral(response.jasmed_dokter_anastesi).format());
          $('#jasmed_dokter_bedah').val(numeral(response.jasmed_dokter_bedah).format());
          $('#jasmed_perawat_anastesi').val(numeral(response.jasmed_perawat_anastesi).format());
          $('#tarif').val(numeral(response.tarif).format());
          $('#tarif_pembulatan').val(numeral(response.tarif_pembulatan).format());
          hitung_tarif();
          $('.modal-title-tarif').html('Edit Data Tarif');
          $('#modal-tarif').modal('show');
          $('#overlay').hide();
        },
        error: function(){
          swal("Error", "", "error");
          $('#overlay').hide();
        }
      });
    });

    $('#btn-add-tarif').on('click', function(){
      $('#tarif_id').val(0);
      $('#jenis_tarif_id').val(null).trigger('change');
      $('#fixed_cost').val(0);
      $('#dsc_cost').val(0);
      $('#total_cost').val(0);
      $('#laba').val(0);
      $('#harga_jual').val(0);
      $('#lab_cost').val(0);
      $('#jasa_medis').val(0);
      $('#jasmed_dokter_anastesi').val(0);
      $('#jasmed_dokter_bedah').val(0);
      $('#jasmed_perawat_anastesi').val(0);
      $('#tarif').val(0);
      $('#tarif_pembulatan').val(0);
      $('.modal-title-tarif').html('Tambah Data Tarif');
      $('#modal-tarif').modal('show');
      hitung_tarif();
    });

    $('#btn-simpan-tarif').on('click', function(){
      let jenisTarif = $("#jenis_tarif_id").select2().find(":selected").data();
      // 0 =  tambah tarif baru
      // 0 != edit tarif
      if ($('#tarif_id').val()==0) {
        var addTable =  '<tr>' +
                          '<td>' +
                            '<input type="hidden" name="tarif_id[]" value="' + $('#tarif_id').val() + '"/>' +
                            '<input type="hidden" name="jenis_tarif_id[]" value="' + jenisTarif.data.id + '"/>' +
                            '<input type="hidden" name="fixed_cost[]" value="' + $('#fixed_cost').val() + '"/>' +
                            '<input type="hidden" name="dsc_cost[]" value="' + $('#dsc_cost').val() + '"/>' +
                            '<input type="hidden" name="total_cost[]" value="' + $('#total_cost').val() + '"/>' +
                            '<input type="hidden" name="laba[]" value="' + $('#laba').val() + '"/>' +
                            '<input type="hidden" name="harga_jual[]" value="' + $('#harga_jual').val() + '"/>' +
                            '<input type="hidden" name="lab_cost[]" value="' + $('#lab_cost').val() + '"/>' +
                            '<input type="hidden" name="jasa_medis[]" value="' + $('#jasa_medis').val() + '"/>' +
                            '<input type="hidden" name="jasmed_dokter_anastesi[]" value="' + $('#jasmed_dokter_anastesi').val() + '"/>' +
                            '<input type="hidden" name="jasmed_dokter_bedah[]" value="' + $('#jasmed_dokter_bedah').val() + '"/>' +
                            '<input type="hidden" name="jasmed_perawat_anastesi[]" value="' + $('#jasmed_perawat_anastesi').val() + '"/>' +
                            '<input type="hidden" name="tarif[]" value="' + $('#tarif').val() + '"/>' +
                            '<input type="hidden" name="tarif_pembulatan[]" value="' + $('#tarif_pembulatan').val() + '"/>' +
                            '<input type="hidden" name="hapus_tarif[]" value="Tidak"/>' +
                            jenisTarif.data.text +
                          '</td>' +
                          '<td class="text-right">' + $('#harga_jual').val() + '</td>' +
                          '<td class="text-right">' + $('#lab_cost').val() + '</td>' +
                          '<td class="text-right">' + $('#jasa_medis').val() + '</td>' +
                          '<td class="text-right">' + $('#tarif').val() + '</td>' +
                          '<td class="text-right">' + $('#tarif_pembulatan').val() + '</td>' +
                          '<td class="text-right">' +
                            '<div class="btn-group">' +
                              '<button type="button" class="btn btn-warning btn-xs" id="btn-edit-tarif">' +
                                '<i class="icon-note"></i>' +
                              '</button>' +
                              '<button type="button" class="btn btn-xs btn-danger" id="btn-delete-tarif" onclick="hapus_tarif(this);">' +
                                '<i class="icon-trash"></i>' +
                              '</button>' +
                            '</div>' +
                          '</td>' +
                        '</tr>';
        $('#tabel-tarif').append(addTable);
      } else {
        var tabelTarif   = document.getElementById("tabel-tarif");
        var rows  = tabelTarif.rows.length;
        if (rows>1){
          for (i = 1; i < rows; i++) {
            if (tabelTarif.rows[i].cells[0].getElementsByTagName("input")[0].value == $('#tarif_id').val()) {
              tabelTarif.rows[i].cells[0].getElementsByTagName("input")[1].value = jenisTarif.data.id;
              tabelTarif.rows[i].cells[0].getElementsByTagName("input")[2].value = $('#fixed_cost').val();
              tabelTarif.rows[i].cells[0].getElementsByTagName("input")[3].value = $('#dsc_cost').val();
              tabelTarif.rows[i].cells[0].getElementsByTagName("input")[4].value = $('#total_cost').val();
              tabelTarif.rows[i].cells[0].getElementsByTagName("input")[5].value = $('#laba').val();
              tabelTarif.rows[i].cells[0].getElementsByTagName("input")[6].value = $('#harga_jual').val();
              tabelTarif.rows[i].cells[0].getElementsByTagName("input")[7].value = $('#lab_cost').val();
              tabelTarif.rows[i].cells[0].getElementsByTagName("input")[8].value = $('#jasa_medis').val();
              tabelTarif.rows[i].cells[0].getElementsByTagName("input")[9].value = $('#jasmed_dokter_anastesi').val();
              tabelTarif.rows[i].cells[0].getElementsByTagName("input")[10].value = $('#jasmed_dokter_bedah').val();
              tabelTarif.rows[i].cells[0].getElementsByTagName("input")[11].value = $('#jasmed_perawat_anastesi').val();
              tabelTarif.rows[i].cells[0].getElementsByTagName("input")[12].value = $('#tarif').val();
              tabelTarif.rows[i].cells[0].getElementsByTagName("input")[13].value = $('#tarif_pembulatan').val();
              tabelTarif.rows[i].cells[1].innerHTML = numeral($('#harga_jual').val()).format();
              tabelTarif.rows[i].cells[2].innerHTML = numeral($('#lab_cost').val()).format();
              tabelTarif.rows[i].cells[3].innerHTML = numeral($('#jasa_medis').val()).format();
              tabelTarif.rows[i].cells[4].innerHTML = numeral($('#tarif').val()).format();
              tabelTarif.rows[i].cells[5].innerHTML = numeral($('#tarif_pembulatan').val()).format();
            }
          }
        }
      }
      $('#modal-tarif').modal('hide');
    });

    $('#btn-tambah').on('click', function () {
      $('#form-data')[0].reset();
      $('#header-modal').css('background-color', '#31CE36');
      $('#header-modal').css('color', '#fff');
      $('#btn-simpan').attr('class', 'btn btn-success float-right');
      $('#btn-simpan').html('Simpan');
      $('.modal-title').text('Tambah data');
      $('#form-data').attr('action', '{{ url("admin/tindakan/create") }}');
      $('#form-data')[0].reset();
      $("#tabel-tarif").find("tr:gt(0)").remove();
      $('#form-data').parsley().validate();
      $('#modal-detail').modal('show');
      $('#kode').focus();
    });

    $('#btn-simpan').on('click', function () {
      if ($('#form-data').parsley().validate() == true) {
        $('#overlay').show();
        $('#form-data').ajaxForm({
          data: {
            type: "{{ $type }}",
          },
          success: function (response) {
            if (response.status == true) {
              tabel.ajax.reload();
              swal(
                response.message,
                '',
                'success'
              );
              $('#modal-detail').modal('hide');
            } else {
              tabel.ajax.reload();
              swal(
                response.message,
                '',
                'error'
              );
            }
            $('#overlay').hide();
          },
          error: function () {
            swal({
              title: $('.modal-title').html(),
              type: 'error',
              icon: 'error'
            });
            $('#overlay').hide();
          }
        }).submit();
      }
    });
  });

  function reset_table_tarif(){
    var tabelTarif   = document.getElementById("tabel-tarif");
    var rows  = tabelTarif.rows.length;
    if (rows>1){
      for (i = 1; i < rows; i++) {
        tabelTarif.deleteRow(1);
      }
    }
  };

  function hapus_tarif(r) {
    var test = r.parentNode.parentNode.parentNode;
    test.getElementsByTagName("input")[14].value = "Hapus";
    test.style.display = 'none';
  };

  function hitung_tarif() {
    var checkLab = document.getElementById("lab_true").checked;
    if (checkLab) {
      $('#lab_cost').removeAttr('disabled');
    } else {
      $('#lab_cost').attr('disabled', 'disabled');
    }

    var checkAnestesi = document.getElementById("anastesi_true").checked;
    if (checkAnestesi) {
      $('#jasa_medis').attr('disabled', 'disabled');

      $('#jasmed_dokter_anastesi').removeAttr('disabled');
      $('#jasmed_dokter_bedah').removeAttr('disabled');
      $('#jasmed_perawat_anastesi').removeAttr('disabled');
      var jasa_medis = numeral($('#jasmed_dokter_anastesi').val()).value() + numeral($('#jasmed_dokter_bedah').val()).value() + numeral($('#jasmed_perawat_anastesi').val()).value();
      $('#jasa_medis').val(numeral(jasa_medis).format());
    } else {
      $('#jasmed_dokter_anastesi').val(0);
      $('#jasmed_dokter_bedah').val(0);
      $('#jasmed_perawat_anastesi').val(0);

      $('#jasa_medis').removeAttr('disabled');
      $('#jasmed_dokter_anastesi').attr('disabled', 'disabled');
      $('#jasmed_dokter_bedah').attr('disabled', 'disabled');
      $('#jasmed_perawat_anastesi').attr('disabled', 'disabled');
    }

    var total_cost      = numeral($('#fixed_cost').val()).value() + numeral($('#dsc_cost').val()).value();
    var harga_jual      = total_cost + numeral($('#laba').val()).value();
    var tarif           = harga_jual + numeral($('#lab_cost').val()).value() + numeral($('#jasa_medis').val()).value();
    var tarif_pembulatan= Math.ceil(tarif / 1000) * 1000;

    $('#total_cost').val(numeral(total_cost).format());
    $('#harga_jual').val(numeral(harga_jual).format());
    $('#tarif').val(numeral(tarif).format());
    $('#tarif_pembulatan').val(numeral(tarif_pembulatan).format());
  };
</script>
@endpush
