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
            <input type="checkbox" id="ibs9_pre_check_2" name="ibs9_pre_check_2" class="form-check-input"
              {!! isset($data['ibs9_pre_check_2']) && $data['ibs9_pre_check_2'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Penurunan Cemas</span>
          </label>

          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_pre_check_3" name="ibs9_pre_check_3" class="form-check-input"
              {!! isset($data['ibs9_pre_check_3']) && $data['ibs9_pre_check_3'] == 'on' ? 'checked="checked" ' : '' !!}
            />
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
            <input type="checkbox" id="ibs9_pre_check_4" name="ibs9_pre_check_4" class="form-check-input"
              {!! isset($data['ibs9_pre_check_4']) && $data['ibs9_pre_check_4'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Mengidentifikasi & melakukan pendekatan yang sesuai</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_pre_check_5" name="ibs9_pre_check_5" class="form-check-input"
              {!! isset($data['ibs9_pre_check_5']) && $data['ibs9_pre_check_5'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Melakukan Vital Sign</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_pre_check_6" name="ibs9_pre_check_6" class="form-check-input"
              {!! isset($data['ibs9_pre_check_6']) && $data['ibs9_pre_check_6'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Mengorientasi dan menjelaskan prosedur</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_pre_check_7" name="ibs9_pre_check_7" class="form-check-input"
              {!! isset($data['ibs9_pre_check_7']) && $data['ibs9_pre_check_7'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Berkolaborasi pemberian sedative</span>
          </label>
        </div>
      </td>
      <td>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_pre_check_8" name="ibs9_pre_check_8" class="form-check-input"
              {!! isset($data['ibs9_pre_check_8']) && $data['ibs9_pre_check_8'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Mengatakan siap untuk operasi, Kooperatif</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_pre_check_9" name="ibs9_pre_check_9" class="form-check-input"
              {!! isset($data['ibs9_pre_check_9']) && $data['ibs9_pre_check_9'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Tenang</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_pre_check_10" name="ibs9_pre_check_10" class="form-check-input"
              {!! isset($data['ibs9_pre_check_10']) && $data['ibs9_pre_check_10'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">
              Tekanan Darah
              <br>
              <div class="input-group">
                <input type="text" id="ibs9_pre_input_1" name="ibs9_pre_input_1" class="form-control" placeholder="Sistole" value="{{ $data['ibs9_pre_input_1'] ?? '' }}"/>
                <div class="input-group-append">
                  <span class="input-group-text">mmHG</span>
                </div>
              </div>
              <div class="input-group">
                <input type="text" id="ibs9_pre_input_2" name="ibs9_pre_input_2" class="form-control" placeholder="Diastole" value="{{ $data['ibs9_pre_input_2'] ?? '' }}"/>
                <div class="input-group-append">
                  <span class="input-group-text">mmHG</span>
                </div>
              </div>
              Denyut Jantung
              <div class="input-group">
                <input type="text" id="ibs9_pre_input_3" name="ibs9_pre_input_3" class="form-control" placeholder="Denyut Jantung" value="{{ $data['ibs9_pre_input_3'] ?? '' }}"/>
                <div class="input-group-append">
                  <span class="input-group-text">/Menit</span>
                </div>
              </div>
            </span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_pre_check_11" name="ibs9_pre_check_11" class="form-check-input"
              {!! isset($data['ibs9_pre_check_11']) && $data['ibs9_pre_check_11'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Masalah teratasi, hentikan intervensi</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_pre_check_12" name="ibs9_pre_check_12" class="form-check-input"
              {!! isset($data['ibs9_pre_check_12']) && $data['ibs9_pre_check_12'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Masalah belum teratasi, lanjutkan intevensi</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_pre_check_13" name="ibs9_pre_check_13" class="form-check-input"
              {!! isset($data['ibs9_pre_check_13']) && $data['ibs9_pre_check_13'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">
              <input type="text" id="ibs9_pre_input_4" name="ibs9_pre_input_4" class="form-control" placeholder="Lainnya" value="{{ $data['ibs9_pre_input_4'] ?? '' }}"/>
            </span>
          </label>
        </div>
      </td>
    </tr>
    <tr>
      <td>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_pre_check_14" name="ibs9_pre_check_14" class="form-check-input"
              {!! isset($data['ibs9_pre_check_14']) && $data['ibs9_pre_check_14'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Resiko kekurangan volume cairan berhubungan dengan puasa</span>
          </label>
        </div>
      </td>
      <td>
        <div class="form-check">
          <b>Manajemen Cairan (I03002)</b>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_pre_check_15" name="ibs9_pre_check_15" class="form-check-input"
              {!! isset($data['ibs9_pre_check_15']) && $data['ibs9_pre_check_15'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Monitoring TTV</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_pre_check_16" name="ibs9_pre_check_16" class="form-check-input"
              {!! isset($data['ibs9_pre_check_16']) && $data['ibs9_pre_check_16'] == 'on' ? 'checked="checked" ' : '' !!}
            />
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
            <input type="checkbox" id="ibs9_pre_check_17" name="ibs9_pre_check_17" class="form-check-input"
              {!! isset($data['ibs9_pre_check_17']) && $data['ibs9_pre_check_17'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Memonitor TTV</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_pre_check_18" name="ibs9_pre_check_18" class="form-check-input"
              {!! isset($data['ibs9_pre_check_18']) && $data['ibs9_pre_check_18'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Memastikan infus lancar (IV line adekuat)</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_pre_check_19" name="ibs9_pre_check_19" class="form-check-input"
              {!! isset($data['ibs9_pre_check_19']) && $data['ibs9_pre_check_19'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Memastikan kebutuhan cairan pasien</span>
          </label>
        </div>
      </td>
      <td>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_pre_check_20" name="ibs9_pre_check_20" class="form-check-input"
              {!! isset($data['ibs9_pre_check_20']) && $data['ibs9_pre_check_20'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">
              Tekanan Darah
              <br>
              <div class="input-group">
                <input type="text" id="ibs9_pre_input_5" name="ibs9_pre_input_5" class="form-control" placeholder="Sistole" value="{{ $data['ibs9_pre_input_5'] ?? '' }}"/>
                <div class="input-group-append">
                  <span class="input-group-text">mmHG</span>
                </div>
              </div>
              <div class="input-group">
                <input type="text" id="ibs9_pre_input_6" name="ibs9_pre_input_6" class="form-control" placeholder="Diastole" value="{{ $data['ibs9_pre_input_6'] ?? '' }}"/>
                <div class="input-group-append">
                  <span class="input-group-text">mmHG</span>
                </div>
              </div>
            </span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_pre_check_21" name="ibs9_pre_check_21" class="form-check-input"
              {!! isset($data['ibs9_pre_check_21']) && $data['ibs9_pre_check_21'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Turgor kulit baik</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_pre_check_22" name="ibs9_pre_check_22" class="form-check-input"
              {!! isset($data['ibs9_pre_check_22']) && $data['ibs9_pre_check_22'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Infus cairan lancar, cairan cukup</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_pre_check_23" name="ibs9_pre_check_23" class="form-check-input"
              {!! isset($data['ibs9_pre_check_23']) && $data['ibs9_pre_check_23'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Masalah teratasi, hentikan intervensi</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_pre_check_24" name="ibs9_pre_check_24" class="form-check-input"
              {!! isset($data['ibs9_pre_check_24']) && $data['ibs9_pre_check_24'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Masalah belum teratasi, lanjutkan intervensi</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_pre_check_25" name="ibs9_pre_check_25" class="form-check-input"
              {!! isset($data['ibs9_pre_check_25']) && $data['ibs9_pre_check_25'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">
              <input type="text" id="ibs9_pre_input_7" name="ibs9_pre_input_7" class="form-control" placeholder="Lainnya" value="{{ $data['ibs9_pre_input_7'] ?? '' }}"/>
            </span>
          </label>
        </div>
      </td>
    </tr>
    <tr>
      <td>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_pre_check_26" name="ibs9_pre_check_26" class="form-check-input"
              {!! isset($data['ibs9_pre_check_26']) && $data['ibs9_pre_check_26'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Kurang pengetahuan berhubungan dengan prosedur pembedahan</span>
          </label>
        </div>
      </td>
      <td>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_pre_check_27" name="ibs9_pre_check_27" class="form-check-input"
              {!! isset($data['ibs9_pre_check_27']) && $data['ibs9_pre_check_27'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign"><b>Persiapan pembedahan</b></span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_pre_check_28" name="ibs9_pre_check_28" class="form-check-input"
              {!! isset($data['ibs9_pre_check_28']) && $data['ibs9_pre_check_28'] == 'on' ? 'checked="checked" ' : '' !!}
            />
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
            <input type="checkbox" id="ibs9_pre_check_29" name="ibs9_pre_check_29" class="form-check-input"
              {!! isset($data['ibs9_pre_check_29']) && $data['ibs9_pre_check_29'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Memastikan persiapan bedah lengkap</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_pre_check_30" name="ibs9_pre_check_30" class="form-check-input"
              {!! isset($data['ibs9_pre_check_30']) && $data['ibs9_pre_check_30'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Mengidentifikasi dan koordinasi operasi dengan operator</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_pre_check_31" name="ibs9_pre_check_31" class="form-check-input"
              {!! isset($data['ibs9_pre_check_31']) && $data['ibs9_pre_check_31'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Memastikan pasien tetap prosedur</span>
          </label>
        </div>
      </td>
      <td>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_pre_check_32" name="ibs9_pre_check_32" class="form-check-input"
              {!! isset($data['ibs9_pre_check_32']) && $data['ibs9_pre_check_32'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Prosedur sesuai dengan identitas pasien</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_pre_check_33" name="ibs9_pre_check_33" class="form-check-input"
              {!! isset($data['ibs9_pre_check_33']) && $data['ibs9_pre_check_33'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Persiapan bedah lengkap</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_pre_check_34" name="ibs9_pre_check_34" class="form-check-input"
              {!! isset($data['ibs9_pre_check_34']) && $data['ibs9_pre_check_34'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Masalah teratasi, hentikan intervensi</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_pre_check_35" name="ibs9_pre_check_35" class="form-check-input"
              {!! isset($data['ibs9_pre_check_35']) && $data['ibs9_pre_check_35'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Masalah belum teratasi, lanjutkan intervensi</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_pre_check_36" name="ibs9_pre_check_36" class="form-check-input"
              {!! isset($data['ibs9_pre_check_36']) && $data['ibs9_pre_check_36'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">
              <input type="text" id="ibs9_pre_input_8" name="ibs9_pre_input_8" class="form-control" placeholder="Lainnya" value="{{ $data['ibs9_pre_input_8'] ?? '' }}"/>
            </span>
          </label>
        </div>
      </td>
    </tr>
    <tr>
      <td>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_pre_check_37" name="ibs9_pre_check_37" class="form-check-input"
              {!! isset($data['ibs9_pre_check_37']) && $data['ibs9_pre_check_37'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">
              <textarea class="form-control" id="ibs9_pre_area_1" name="ibs9_pre_area_1" rows="4" placeholder="">{{ $data['ibs9_pre_area_1'] ?? '' }}</textarea>
            </span>
          </label>
        </div>
      </td>
      <td>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_pre_check_38" name="ibs9_pre_check_38" class="form-check-input"
              {!! isset($data['ibs9_pre_check_38']) && $data['ibs9_pre_check_38'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">
              <textarea class="form-control" id="ibs9_pre_area_2" name="ibs9_pre_area_2" rows="4" placeholder="">{{ $data['ibs9_pre_area_2'] ?? '' }}</textarea>
            </span>
          </label>
        </div>
      </td>
      <td>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_pre_check_39" name="ibs9_pre_check_39" class="form-check-input"
              {!! isset($data['ibs9_pre_check_39']) && $data['ibs9_pre_check_39'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">
              <textarea class="form-control" id="ibs9_pre_area_3" name="ibs9_pre_area_3" rows="4" placeholder="">{{ $data['ibs9_pre_area_3'] ?? '' }}</textarea>
            </span>
          </label>
        </div>
      </td>
      <td>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_pre_check_40" name="ibs9_pre_check_40" class="form-check-input"
              {!! isset($data['ibs9_pre_check_40']) && $data['ibs9_pre_check_40'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">
              <textarea class="form-control" id="ibs9_pre_area_4" name="ibs9_pre_area_4" rows="4" placeholder="">{{ $data['ibs9_pre_area_4'] ?? '' }}</textarea>
            </span>
          </label>
        </div>
      </td>
    </tr>
  </tbody>
</table>
