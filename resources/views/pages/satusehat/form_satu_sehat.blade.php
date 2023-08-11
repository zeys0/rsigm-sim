@extends('layouts.master')

@section('css')
<!-- code css here -->
@endsection

@section('body')
<div class="panel-header bg-primary-gradient">
  <div class="page-inner py-5">
    <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
      <div>
        <h2 class="text-white pb-2 fw-bold">Satu Sehat</h2>
      </div>
    </div>
  </div>
</div>
<div class="col-md-12 col-12">
  <div class="card m-0">
    <div class="card-body pt-2 pb-0">
      <div class="row">
        <div class="col-md-12 col-12">
        </div>
      </div>
      <div class="row">
        <div class="col-md-4 col-12 mb-2">
          <div class="row">
            <div class="col-md-12 col-12">
              <!-- <div class="card mb-2 p-1 px-2" style="border: solid 1px grey;"> -->
                <div class="text-center">
                  <form action="javascript:void(0)" id="form-panggil">
                    <input type="hidden" name="antrian_id" id="antrian-id">
                    <label for="">interval</label>
                    <div class="form-group row p-0 pt-1 text-left">
                      <div class="col-sm-9">
                        <input type="text" name="menit" id="menit"
                          class="form-control form-control-sm" placeholder="menit...">
                      </div>
                      <button for="menit" class="btn btn-sm btn-info">Set</button>
                    </div>
                    <hr style="border: 1px solid;">
                    <div class="form-group row p-0 pt-5 text-left">
                      <div class="col-sm-9">
                        <input type="text" name="kosong" class="form-control form-control-sm">
                      </div>
                      <div class="pt-3 ml-5">
                        <button for="" class="btn btn-sm btn-info mr-2">Load History</button>
                      <button for="" class="btn btn-sm btn-info">Load Condition</button>
                      </div>
                    </div>
                    <hr style="border: 1px solid;">
                    <div class="form-group row p-0 pt-5 text-left">
                      <label for="">Token</label>
                      <div class="col-sm-9">
                        <input type="text" class="form-control form-control-sm">
                      </div>
                      <div class="input-group mb-3 mt-3 col-sm-">
                        <!-- <div class="input-group-prepend">
                          <label class="input-group-text" for="inputGroupSelect01">UUID</label>
                        </div> -->
                        <label for="" class="mr-3">UUID</label>
                        <select class="custom-select col-sm-9" id="inputGroupSelect01">
                          <option selected>Choose...</option>
                          <option value="1">One</option>
                          <option value="2">Two</option>
                          <option value="3">Three</option>
                        </select>
                      </div>
                    </div>
                  </form>
                </div>
              <!-- </div> -->
            </div>

            <div class="row">
              <div class="col-md-12 col-12">
                <button type="button" class="btn py-2 btn-block btn-primary mb-2" id="panggil-antrian-selanjutnya">
                  Load Data
                </button>
              </div>
              <div class="col-md-12 col-12">
                <button type="button" class="btn py-2 btn-block btn-success mb-2" id="panggil-ulang">
                  Test Kirim
                </button>
              </div>
              <div class="col-md-12 col-12">
                <button type="submit" class="btn py-2 btn-block btn-danger mb-2" id="selesai-antrian"
                  form="form-panggil">
                  Cek Nik Dokter
                </button>
              </div>
              <div class="col-md-12 col-12">
                <button type="button" class="btn py-2 btn-block btn-warning mb-2" id="lewati-antrian-button">
                  API KYC
                </button>
              </div>
              <div class="col-md-12 col-12">
                <button type="button" class="btn py-2 btn-block btn-info mb-2" id="lewati-antrian-button">
                  Run
                </button>
              </div>
              <div class="col-md-12 col-12">
                <button type="button" class="btn py-2 btn-block btn-secondary mb-2" id="lewati-antrian-button">
                  Re-Send
                </button>
              </div>
            </div>

          </div>
        </div>
        <!-- cek -->
        <div class="col-md-8 col-12">
          <div class="card mb-3 mt-3" style="border: solid 2px #48abf7;">
            <div class="card-body">
              <div class="table-responsive">
                <input type="hidden" id="skip" value="0">
                <table id="loket-antrian-datatables" class="table table-striped table-hover" style="width: 100%;">
                  <thead>
                    <!-- <tr>
                      <th>Nomor Antrian</th>
                      <th>NIK</th>
                    </tr> -->
                  </thead>
                  <tbody>
                    <tr>
                      <td>Lorem ipsum dolor sit amet consectetur adipisicing elit. Blanditiis quod voluptate, quia dolores voluptas quae, natus necessitatibus provident eos impedit error iure, unde officia doloremque hic ab vero quos delectus.</td>
                      <td>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Sunt temporibus, ipsum rem similique ab expedita consequatur illum soluta facere quisquam ipsam reiciendis dicta velit accusantium aliquam laborum modi! Et, est!</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

          <div class="card mb-3" style="border: solid 2px #48abf7;">
            <!-- <div class="card-header text-center py-2" style="background-color: #48abf7;">
              <div class="card-title">Daftar Konten Bawah</div>
            </div> -->
            <div class="card-body">
              <div class="table-responsive">
                <input type="hidden" id="skip" value="0">
                <table id="data-bawah" class="table table-striped table-hover" style="width: 100%;">
                  <thead>
                    <tr>
                      <th>Tanggal</th>
                      <th>Keterangan</th>
                    </tr>
                  </thead>
                  <tbody>
                    @for($i = 0; $i < 3; $i++)
                    <tr>
                      <td>2023-06-23</td>
                      <td>BRIDGE_DATA_IHS</td>
                    </tr>
                    @endfor
                  </tbody>
                </table>
              </div>
            </div>
          </div>

        </div>
        <!-- end cek -->
      </div>
    </div>
  </div>
</div>
@endsection
