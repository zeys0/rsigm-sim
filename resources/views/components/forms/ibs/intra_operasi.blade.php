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
            <input type="checkbox" id="ibs9_intra_check_1" name="ibs9_intra_check_1" class="form-check-input"
            {!! isset($data['ibs9_intra_check_1']) && $data['ibs9_intra_check_1'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Devisit volume cairan berhubungan dengan kehilangan volume cairan selama operasi</span>
          </label>
        </div>
      </td>
      <td>
        <b>Mangemen Cairan (I03002)</b>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_2" name="ibs9_intra_check_2" class="form-check-input"
            {!! isset($data['ibs9_intra_check_2']) && $data['ibs9_intra_check_2'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">
              Manajemen cairan<br>
              LUARAN : Keseimbangan Cairan<br>
              <ul style="margin-block-start: 0em !important; margin-block-end: 0em !important; padding-inline-start: 20px;">
                <li>VS Normal</li>
                <li>Turgor baik</li>
                <li>Cairan masuk keluar seimbang</li>
              </ul>
            </span>
          </label>
        </div>
      </td>
      <td>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_3" name="ibs9_intra_check_3" class="form-check-input"
            {!! isset($data['ibs9_intra_check_3']) && $data['ibs9_intra_check_3'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Memonitoring hidrasi</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_4" name="ibs9_intra_check_4" class="form-check-input"
            {!! isset($data['ibs9_intra_check_4']) && $data['ibs9_intra_check_4'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Memonitoring TTV</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_5" name="ibs9_intra_check_5" class="form-check-input"
            {!! isset($data['ibs9_intra_check_5']) && $data['ibs9_intra_check_5'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Kolaborasi pemberia cairan kristaloid</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_6" name="ibs9_intra_check_6" class="form-check-input"
            {!! isset($data['ibs9_intra_check_6']) && $data['ibs9_intra_check_6'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Mempertahankan keseimbangan input/output</span>
          </label>
        </div>
      </td>
      <td>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_7" name="ibs9_intra_check_7" class="form-check-input"
            {!! isset($data['ibs9_intra_check_7']) && $data['ibs9_intra_check_7'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">
              Input Cairan
              <div class="input-group">
                <input type="text" id="ibs9_intra_input_1" name="ibs9_intra_input_1" class="form-control" placeholder="Jumlah" value="{{ $data['ibs9_intra_input_1'] ?? '' }}"/>
                <div class="input-group-append">
                  <span class="input-group-text">ml</span>
                </div>
              </div>
            </span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_8" name="ibs9_intra_check_8" class="form-check-input"
            {!! isset($data['ibs9_intra_check_8']) && $data['ibs9_intra_check_8'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">
              Output Cairan
              <div class="input-group">
                <input type="text" id="ibs9_intra_input_2" name="ibs9_intra_input_2" class="form-control" placeholder="Jumlah" value="{{ $data['ibs9_intra_input_2'] ?? '' }}"/>
                <div class="input-group-append">
                  <span class="input-group-text">ml</span>
                </div>
              </div>
            </span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_9" name="ibs9_intra_check_9" class="form-check-input"
            {!! isset($data['ibs9_intra_check_9']) && $data['ibs9_intra_check_9'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">
              Tekanan Darah
              <br>
              <div class="input-group">
                <input type="text" id="ibs9_intra_input_3" name="ibs9_intra_input_3" class="form-control" placeholder="Sistole" value="{{ $data['ibs9_intra_input_3'] ?? '' }}"/>
                <div class="input-group-append">
                  <span class="input-group-text">mmHG</span>
                </div>
              </div>
              <div class="input-group">
                <input type="text" id="ibs9_intra_input_4" name="ibs9_intra_input_4" class="form-control" placeholder="Diastole" value="{{ $data['ibs9_intra_input_4'] ?? '' }}"/>
                <div class="input-group-append">
                  <span class="input-group-text">mmHG</span>
                </div>
              </div>
              Denyut Jantung
              <div class="input-group">
                <input type="text" id="ibs9_intra_input_5" name="ibs9_intra_input_5" class="form-control" placeholder="Denyut Jantung" value="{{ $data['ibs9_intra_input_5'] ?? '' }}"/>
                <div class="input-group-append">
                  <span class="input-group-text">/Menit</span>
                </div>
              </div>
            </span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_10" name="ibs9_intra_check_10" class="form-check-input"
            {!! isset($data['ibs9_intra_check_10']) && $data['ibs9_intra_check_10'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Masalah teratasi, hentikan intervensi</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_11" name="ibs9_intra_check_11" class="form-check-input"
            {!! isset($data['ibs9_intra_check_11']) && $data['ibs9_intra_check_11'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Masalah belum teratasi, lanjutkan intevensi</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_12" name="ibs9_intra_check_12" class="form-check-input"
            {!! isset($data['ibs9_intra_check_12']) && $data['ibs9_intra_check_12'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">
              <input type="text" id="ibs9_intra_input_6" name="ibs9_intra_input_6" class="form-control" placeholder="Lainnya" value="{{ $data['ibs9_intra_input_6'] ?? '' }}"/>
            </span>
          </label>
        </div>
      </td>
    </tr>
    <tr>
      <td>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_13" name="ibs9_intra_check_13" class="form-check-input"
            {!! isset($data['ibs9_intra_check_13']) && $data['ibs9_intra_check_13'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Pola Nafas tidak efektif berhubungan dengan penurunan tekanan inspirasi/ekspirasi karena pengaruh anestesi</span>
          </label>
        </div>
      </td>
      <td>
        <div class="form-check">
          <b>Manajemen Jalan Nafas (I05052)</b>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_14" name="ibs9_intra_check_14" class="form-check-input"
            {!! isset($data['ibs9_intra_check_14']) && $data['ibs9_intra_check_14'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Manajemen jalan nafas</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_15" name="ibs9_intra_check_15" class="form-check-input"
            {!! isset($data['ibs9_intra_check_15']) && $data['ibs9_intra_check_15'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Insersi dan stabilitas alat bernafas</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_16" name="ibs9_intra_check_16" class="form-check-input"
            {!! isset($data['ibs9_intra_check_16']) && $data['ibs9_intra_check_16'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">
              Ekstubasi ........<br>
              LUARAN : Kontrol respiratori<br>
              <ul style="margin-block-start: 0em !important; margin-block-end: 0em !important; padding-inline-start: 20px;">
                <li>Jalan nafas adekuat</li>
                <li>Saturasi normal</li>
              </ul>
            </span>
          </label>
        </div>
      </td>
      <td>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_17" name="ibs9_intra_check_17" class="form-check-input"
            {!! isset($data['ibs9_intra_check_17']) && $data['ibs9_intra_check_17'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Memonitor ventilasi</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_18" name="ibs9_intra_check_18" class="form-check-input"
            {!! isset($data['ibs9_intra_check_18']) && $data['ibs9_intra_check_18'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Menginsersi dan stabilitas alat bantu nafas</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_19" name="ibs9_intra_check_19" class="form-check-input"
            {!! isset($data['ibs9_intra_check_19']) && $data['ibs9_intra_check_19'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Memonitor keakuratan fungsi alat bantu nafas</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_20" name="ibs9_intra_check_20" class="form-check-input"
            {!! isset($data['ibs9_intra_check_20']) && $data['ibs9_intra_check_20'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">
              Ekstubasi
              <input type="text" id="ibs9_intra_input_7" name="ibs9_intra_input_7" class="form-control" placeholder="Ekstubasi" value="{{ $data['ibs9_intra_input_7'] ?? '' }}"/>
            </span>
          </label>
        </div>
      </td>
      <td>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_21" name="ibs9_intra_check_21" class="form-check-input"
            {!! isset($data['ibs9_intra_check_21']) && $data['ibs9_intra_check_21'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">
              Saturasi<br>
              <input type="text" id="ibs9_intra_input_8" name="ibs9_intra_input_8" class="form-control" placeholder="Saturasi" value="{{ $data['ibs9_intra_input_8'] ?? '' }}"/>
            </span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_22" name="ibs9_intra_check_22" class="form-check-input"
            {!! isset($data['ibs9_intra_check_22']) && $data['ibs9_intra_check_22'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Masalah teratasi, hentikan intervensi</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_23" name="ibs9_intra_check_23" class="form-check-input"
            {!! isset($data['ibs9_intra_check_23']) && $data['ibs9_intra_check_23'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Masalah belum teratasi, lanjutkan intervensi</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_24" name="ibs9_intra_check_24" class="form-check-input"
            {!! isset($data['ibs9_intra_check_24']) && $data['ibs9_intra_check_24'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">
              <input type="text" id="ibs9_intra_input_9" name="ibs9_intra_input_9" class="form-control" placeholder="Lainnya" value="{{ $data['ibs9_intra_input_9'] ?? '' }}"/>
            </span>
          </label>
        </div>
      </td>
    </tr>
    <tr>
      <td>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_25" name="ibs9_intra_check_25" class="form-check-input"
            {!! isset($data['ibs9_intra_check_25']) && $data['ibs9_intra_check_25'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Resiko pendarahan berhubungan dengan tindakan invasif</span>
          </label>
        </div>
      </td>
      <td>
        <div class="form-check">
          <b>Persiapan Pendarahan</b>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_26" name="ibs9_intra_check_26" class="form-check-input"
            {!! isset($data['ibs9_intra_check_26']) && $data['ibs9_intra_check_26'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">
              LUARAN : Kontrol Pendarahan<br>
              <ul style="margin-block-start: 0em !important; margin-block-end: 0em !important; padding-inline-start: 20px;">
                <li>An anemis</li>
                <li>V/S normal</li>
                <li>Pendarahan Tratasi</li>
              </ul>
            </span>
          </label>
        </div>
      </td>
      <td>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_27" name="ibs9_intra_check_27" class="form-check-input"
            {!! isset($data['ibs9_intra_check_27']) && $data['ibs9_intra_check_27'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Memonitor KU/VS</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_28" name="ibs9_intra_check_28" class="form-check-input"
            {!! isset($data['ibs9_intra_check_28']) && $data['ibs9_intra_check_28'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Memonitor jumlah pendarahan</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_29" name="ibs9_intra_check_29" class="form-check-input"
            {!! isset($data['ibs9_intra_check_29']) && $data['ibs9_intra_check_29'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">
              Kolaborasu Pemberian anti koagulasi
              <input type="text" id="ibs9_intra_input_10" name="ibs9_intra_input_10" class="form-control" placeholder="Lainnya" value="{{ $data['ibs9_intra_input_10'] ?? '' }}"/>
            </span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_30" name="ibs9_intra_check_30" class="form-check-input"
            {!! isset($data['ibs9_intra_check_30']) && $data['ibs9_intra_check_30'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Memonitor terjadinya anemia</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_31" name="ibs9_intra_check_31" class="form-check-input"
            {!! isset($data['ibs9_intra_check_31']) && $data['ibs9_intra_check_31'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Melakukan penghentian pendarahan</span>
          </label>
        </div>
      </td>
      <td>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_32" name="ibs9_intra_check_32" class="form-check-input"
            {!! isset($data['ibs9_intra_check_32']) && $data['ibs9_intra_check_32'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Tidak anemis</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_33" name="ibs9_intra_check_33" class="form-check-input"
            {!! isset($data['ibs9_intra_check_33']) && $data['ibs9_intra_check_33'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">
              VS
              <input type="text" id="ibs9_intra_input_11" name="ibs9_intra_input_11" class="form-control" placeholder="Estubasi" value="{{ $data['ibs9_intra_input_11'] ?? '' }}"/>
            </span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_34" name="ibs9_intra_check_34" class="form-check-input"
            {!! isset($data['ibs9_intra_check_34']) && $data['ibs9_intra_check_34'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Pendarahan terkontrol</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_35" name="ibs9_intra_check_35" class="form-check-input"
            {!! isset($data['ibs9_intra_check_35']) && $data['ibs9_intra_check_35'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Masalah teratasi, hentikan intervensi</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_36" name="ibs9_intra_check_36" class="form-check-input"
            {!! isset($data['ibs9_intra_check_36']) && $data['ibs9_intra_check_36'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Masalah belum teratasi, lanjutkan intervensi</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_37" name="ibs9_intra_check_37" class="form-check-input"
            {!! isset($data['ibs9_intra_check_37']) && $data['ibs9_intra_check_37'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Monitor pendarahan</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_38" name="ibs9_intra_check_38" class="form-check-input"
            {!! isset($data['ibs9_intra_check_38']) && $data['ibs9_intra_check_38'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Kolaborasi cek HB</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_39" name="ibs9_intra_check_39" class="form-check-input"
            {!! isset($data['ibs9_intra_check_39']) && $data['ibs9_intra_check_39'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Kolaorasi pemberian trasfusi</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_40" name="ibs9_intra_check_40" class="form-check-input"
            {!! isset($data['ibs9_intra_check_40']) && $data['ibs9_intra_check_40'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Hentikan Intervensi</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_41" name="ibs9_intra_check_41" class="form-check-input"
            {!! isset($data['ibs9_intra_check_41']) && $data['ibs9_intra_check_41'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">
              <input type="text" id="ibs9_intra_input_12" name="ibs9_intra_input_12" class="form-control" placeholder="Lainnya" value="{{ $data['ibs9_intra_input_12'] ?? '' }}"/>
            </span>
          </label>
        </div>
      </td>
    </tr>
    <tr>
      <td>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_42" name="ibs9_intra_check_42" class="form-check-input"
            {!! isset($data['ibs9_intra_check_42']) && $data['ibs9_intra_check_42'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Resiko infeksi berhubungan dengan paparan lingkungan prosedur invasive</span>
          </label>
        </div>
      </td>
      <td>
        <div class="form-check">
          <b>Pencegahan Infeksi (I09025)</b>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_43" name="ibs9_intra_check_43" class="form-check-input"
            {!! isset($data['ibs9_intra_check_43']) && $data['ibs9_intra_check_43'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Kontrol infeksi intraoperatif</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_44" name="ibs9_intra_check_44" class="form-check-input"
            {!! isset($data['ibs9_intra_check_44']) && $data['ibs9_intra_check_44'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">
              Kontrol infeksi<br>
              LUARAN : perlindungan terhadap infeksi<br>
            </span>
          </label>
        </div>
      </td>
      <td>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_45" name="ibs9_intra_check_45" class="form-check-input"
            {!! isset($data['ibs9_intra_check_45']) && $data['ibs9_intra_check_45'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Melakukan Scrubing, Growing, Drapping</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_46" name="ibs9_intra_check_46" class="form-check-input"
            {!! isset($data['ibs9_intra_check_46']) && $data['ibs9_intra_check_46'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Membatasi jumlah orang di area operasi</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_47" name="ibs9_intra_check_47" class="form-check-input"
            {!! isset($data['ibs9_intra_check_47']) && $data['ibs9_intra_check_47'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Mempertahankan sterilitas kamar operasi dan instrument</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_48" name="ibs9_intra_check_48" class="form-check-input"
            {!! isset($data['ibs9_intra_check_48']) && $data['ibs9_intra_check_48'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">
              Berkolaborasi pemberian antibiotic
              <input type="text" id="ibs9_intra_input_13" name="ibs9_intra_input_13" class="form-control" placeholder="Antibiotic" value="{{ $data['ibs9_intra_input_13'] ?? '' }}"/>
            </span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_49" name="ibs9_intra_check_49" class="form-check-input"
            {!! isset($data['ibs9_intra_check_49']) && $data['ibs9_intra_check_49'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Melakukan penghentian pendarahan</span>
          </label>
        </div>
      </td>
      <td>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_50" name="ibs9_intra_check_50" class="form-check-input"
            {!! isset($data['ibs9_intra_check_50']) && $data['ibs9_intra_check_50'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Tim melakukan prosedur aseptic</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_51" name="ibs9_intra_check_51" class="form-check-input"
            {!! isset($data['ibs9_intra_check_51']) && $data['ibs9_intra_check_51'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Prosedur dan alat terjaga sterilitasnya</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_52" name="ibs9_intra_check_52" class="form-check-input"
            {!! isset($data['ibs9_intra_check_52']) && $data['ibs9_intra_check_52'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Masalah teratasi, hentikan intervensi</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_53" name="ibs9_intra_check_53" class="form-check-input"
            {!! isset($data['ibs9_intra_check_53']) && $data['ibs9_intra_check_53'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Masalah belum teratasi, lanjutkan intervensi</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_54" name="ibs9_intra_check_54" class="form-check-input"
            {!! isset($data['ibs9_intra_check_54']) && $data['ibs9_intra_check_54'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Kontrol infeksi di Rawat Inap/Rawat Jalan</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_55" name="ibs9_intra_check_55" class="form-check-input"
            {!! isset($data['ibs9_intra_check_55']) && $data['ibs9_intra_check_55'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Hentikan Intervensi</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_56" name="ibs9_intra_check_56" class="form-check-input"
            {!! isset($data['ibs9_intra_check_56']) && $data['ibs9_intra_check_56'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">
              <textarea class="form-control" id="ibs9_intra_area_1" name="ibs9_intra_area_1" rows="4" placeholder="">{{ $data['ibs9_intra_area_1'] ?? '' }}</textarea>
            </span>
          </label>
        </div>
      </td>
    </tr>
    <tr>
      <td>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_57" name="ibs9_intra_check_57" class="form-check-input"
            {!! isset($data['ibs9_intra_check_57']) && $data['ibs9_intra_check_57'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">
              <textarea class="form-control" id="ibs9_intra_area_2" name="ibs9_intra_area_2" rows="4" placeholder="">{{ $data['ibs9_intra_area_2'] ?? '' }}</textarea>
            </span>
          </label>
        </div>
      </td>
      <td>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_58" name="ibs9_intra_check_58" class="form-check-input"
            {!! isset($data['ibs9_intra_check_58']) && $data['ibs9_intra_check_58'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">
              <textarea class="form-control" id="ibs9_intra_area_3" name="ibs9_intra_area_3" rows="4" placeholder="">{{ $data['ibs9_intra_area_3'] ?? '' }}</textarea>
            </span>
          </label>
        </div>
      </td>
      <td>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_59" name="ibs9_intra_check_59" class="form-check-input"
            {!! isset($data['ibs9_intra_check_59']) && $data['ibs9_intra_check_59'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">
              <textarea class="form-control" id="ibs9_intra_area_4" name="ibs9_intra_area_4" rows="4" placeholder="">{{ $data['ibs9_intra_area_4'] ?? '' }}</textarea>
            </span>
          </label>
        </div>
      </td>
      <td>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_intra_check_60" name="ibs9_intra_check_60" class="form-check-input"
            {!! isset($data['ibs9_intra_check_60']) && $data['ibs9_intra_check_60'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">
              <textarea class="form-control" id="ibs9_intra_area_5" name="ibs9_intra_area_5" rows="4" placeholder="">{{ $data['ibs9_intra_area_5'] ?? '' }}</textarea>
            </span>
          </label>
        </div>
      </td>
    </tr>
  </tbody>
</table>
