<style>
  table tr, td, label, span {
    white-space: normal !important;
  }

  table tr, td, .form-check label, .form-group label {
    font-weight: normal !important;
  }
</style>

<table class="table table-bordered mt-2" style="width: 100%; table-layout: fixed;">
  <colgroup>
    <col style="width:25%">
    <col style="width:25%">
    <col style="width:25%">
    <col style="width:25%">
  </colgroup>
  <thead>
    <tr>
      <th>DIAGNOSA</th>
      <th>INTERVENSI DAN TUJUAN</th>
      <th>IMPLEMENTASI</th>
      <th>EVALUASI</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_pre_check_1" name="ibs9_pre_check_1" class="form-check-input"
            {!! isset($data['ibs9_pre_check_1']) && $data['ibs9_pre_check_1'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Cemas berhubungan dengan krisis situasi takut akan kecacatan dan keselamatan.</span>
          </label>
        </div>
      </td>
      <td>
        <b>Mangemen Kecemasan(I02038)</b>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check2" name="ibs9_check2" class="form-check-input" />
            <span class="form-check-sign">Penurunan Cemas</span>
          </label>

          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check3" name="ibs9_check3" class="form-check-input" />
            <span class="form-check-sign">
              Teaching : Procedur<br>
              LUARAN : Kontrol Cemas<br>
              <ul style="margin-block-start: 0em !important; margin-block-end: 0em !important; padding-inline-start: 20px;">
                <li>Pasien Kooperatif</li>
                <li>Vital Sign dalam mengontrol cemas</li>
                <li>Mampu identifikasi dan mengendalikan cemas</li>
              </ul>
            </span>
          </label>
        </div>
      </td>
      <td>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check4" name="ibs9_check4" class="form-check-input" />
            <span class="form-check-sign">Mengidentifikasi & melakukan pendekatan yang sesuai</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check4" name="ibs9_check4" class="form-check-input" />
            <span class="form-check-sign">Melakukan Vital Sign</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check4" name="ibs9_check4" class="form-check-input" />
            <span class="form-check-sign">Mengorientasi dan menjelaskan prosedur</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check4" name="ibs9_check4" class="form-check-input" />
            <span class="form-check-sign">Berkolaborasi pemberian sedative</span>
          </label>
        </div>
      </td>
      <td>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check5" name="ibs9_check5" class="form-check-input" />
            <span class="form-check-sign">Mengatakan siap untuk operasi, Kooperatif</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check5" name="ibs9_check5" class="form-check-input" />
            <span class="form-check-sign">Tenang</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check5" name="ibs9_check5" class="form-check-input" />
            <span class="form-check-sign">
              Tekanan Darah
              <br>
              <div class="input-group">
                <input type="text" id="" name="" class="form-control" placeholder="Sistole" value=""/>
                <div class="input-group-append">
                  <span class="input-group-text">mmHG</span>
                </div>
              </div>
              <div class="input-group">
                <input type="text" id="" name="" class="form-control" placeholder="Diastole" value=""/>
                <div class="input-group-append">
                  <span class="input-group-text">mmHG</span>
                </div>
              </div>
              Denyut Jantung
              <div class="input-group">
                <input type="text" id="" name="" class="form-control" placeholder="Denyut Jantung" value=""/>
                <div class="input-group-append">
                  <span class="input-group-text">/Menit</span>
                </div>
              </div>
            </span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check5" name="ibs9_check5" class="form-check-input" />
            <span class="form-check-sign">Masalah teratasi, hentikan intervensi</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check5" name="ibs9_check5" class="form-check-input" />
            <span class="form-check-sign">Masalah belum teratasi, lanjutkan intevensi</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check5" name="ibs9_check5" class="form-check-input" />
            <span class="form-check-sign">
              <input type="text" class="form-control" placeholder="Lainnya" />
            </span>
          </label>
        </div>
      </td>
    </tr>
    <tr>
      <td>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check1" name="ibs9_check1" class="form-check-input" />
            <span class="form-check-sign">Resiko kekurangan volume cairan berhubungan dengan puasa</span>
          </label>
        </div>
      </td>
      <td>
        <div class="form-check">
          <b>Managemen Cairan (I03002)</b>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check1" name="ibs9_check1" class="form-check-input" />
            <span class="form-check-sign">Monitoring TTV</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check1" name="ibs9_check1" class="form-check-input" />
            <span class="form-check-sign">
              Terapi Intra Vena<br>
              LUARAN : Hidrasi<br>
              <ul style="margin-block-start: 0em !important; margin-block-end: 0em !important; padding-inline-start: 20px;">
                <li>TD dalam batas normal</li>
                <li>Turgor kulit baik</li>
                <li>Membran mukosa lembab</li>
              </ul>
            </span>
          </label>
        </div>
      </td>
      <td>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check1" name="ibs9_check1" class="form-check-input" />
            <span class="form-check-sign">Memonitor TTV</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check1" name="ibs9_check1" class="form-check-input" />
            <span class="form-check-sign">Memastikan infus lancar (IV line adekuat)</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check1" name="ibs9_check1" class="form-check-input" />
            <span class="form-check-sign">Memastikan kebutuhan cairan pasien</span>
          </label>
        </div>
      </td>
      <td>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check5" name="ibs9_check5" class="form-check-input" />
            <span class="form-check-sign">
              Tekanan Darah
              <br>
              <div class="input-group">
                <input type="text" id="" name="" class="form-control" placeholder="Sistole" value=""/>
                <div class="input-group-append">
                  <span class="input-group-text">mmHG</span>
                </div>
              </div>
              <div class="input-group">
                <input type="text" id="" name="" class="form-control" placeholder="Diastole" value=""/>
                <div class="input-group-append">
                  <span class="input-group-text">mmHG</span>
                </div>
              </div>
            </span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check5" name="ibs9_check5" class="form-check-input" />
            <span class="form-check-sign">Turgo kulit baik</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check5" name="ibs9_check5" class="form-check-input" />
            <span class="form-check-sign">Infus cairan lancar, cairan cukup</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check5" name="ibs9_check5" class="form-check-input" />
            <span class="form-check-sign">Masalah teratasi, hentikan intervensi</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check5" name="ibs9_check5" class="form-check-input" />
            <span class="form-check-sign">Masalah belum teratasi, lanjutkan intervensi</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check5" name="ibs9_check5" class="form-check-input" />
            <span class="form-check-sign">
              <input type="text" class="form-control" placeholder="Lainnya" />
            </span>
          </label>
        </div>
      </td>
    </tr>
    <tr>
      <td>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check1" name="ibs9_check1" class="form-check-input" />
            <span class="form-check-sign">Kurang pengetahuan berhubungan dengan prosedur pembedahanan</span>
          </label>
        </div>
      </td>
      <td>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check1" name="ibs9_check1" class="form-check-input" />
            <span class="form-check-sign"><b>Persiapan pembedahan</b></span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check1" name="ibs9_check1" class="form-check-input" />
            <span class="form-check-sign">
              Koordinasi operasi<br>
              LUARAN : Kontrol resiko<br>
              <ul style="margin-block-start: 0em !important; margin-block-end: 0em !important; padding-inline-start: 20px;">
                <li>Tepat dan prosedur operasi</li>
              </ul>
            </span>
          </label>
        </div>
      </td>
      <td>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check1" name="ibs9_check1" class="form-check-input" />
            <span class="form-check-sign">Memastikan persiapan bedah lengkap</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check1" name="ibs9_check1" class="form-check-input" />
            <span class="form-check-sign">Mengidentifikasi dan koordinasi operasi dengan operator</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check1" name="ibs9_check1" class="form-check-input" />
            <span class="form-check-sign">Memastikan pasien tetap prosedur</span>
          </label>
        </div>
      </td>
      <td>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check5" name="ibs9_check5" class="form-check-input" />
            <span class="form-check-sign">Prosedur sesuai dengan identitas pasien</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check5" name="ibs9_check5" class="form-check-input" />
            <span class="form-check-sign">Persiapan bedah lengkap</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check5" name="ibs9_check5" class="form-check-input" />
            <span class="form-check-sign">Masalah teratasi, hentikan intervensi</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check5" name="ibs9_check5" class="form-check-input" />
            <span class="form-check-sign">Masalah belum teratasi, lanjutkan intervensi</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check5" name="ibs9_check5" class="form-check-input" />
            <span class="form-check-sign">
              <input type="text" class="form-control" placeholder="Lainnya" />
            </span>
          </label>
        </div>
      </td>
    </tr>
    <tr>
      <td>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check5" name="ibs9_check5" class="form-check-input" />
            <span class="form-check-sign">
              <textarea class="form-control" id="" name="" rows="4" placeholder=""></textarea>
            </span>
          </label>
        </div>
      </td>
      <td>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check5" name="ibs9_check5" class="form-check-input" />
            <span class="form-check-sign">
              <textarea class="form-control" id="" name="" rows="4" placeholder=""></textarea>
            </span>
          </label>
        </div>
      </td>
      <td>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check5" name="ibs9_check5" class="form-check-input" />
            <span class="form-check-sign">
              <textarea class="form-control" id="" name="" rows="4" placeholder=""></textarea>
            </span>
          </label>
        </div>
      </td>
      <td>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check5" name="ibs9_check5" class="form-check-input" />
            <span class="form-check-sign">
              <textarea class="form-control" id="" name="" rows="4" placeholder=""></textarea>
            </span>
          </label>
        </div>
      </td>
    </tr>
  </tbody>
</table>
