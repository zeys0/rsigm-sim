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
            <input type="checkbox" id="ibs9_check1_xx" name="ibs9_check1_xx" class="form-check-input"
            {!! isset($data['ibs9_check1_xx']) && $data['ibs9_check1_xx'] == 'on' ? 'checked="checked" ' : '' !!}
            />
            <span class="form-check-sign">Devisit volume cairan berhubungan dengan kehilangan volume cairan selama operasi</span>
          </label>
        </div>
      </td>
      <td>
        <b>Mangemen Cairan (I03002)</b>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check3" name="ibs9_check3" class="form-check-input" />
            <span class="form-check-sign">
              Management cairan<br>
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
            <input type="checkbox" id="ibs9_check4" name="ibs9_check4" class="form-check-input" />
            <span class="form-check-sign">Memonitoring hidrasi</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check4" name="ibs9_check4" class="form-check-input" />
            <span class="form-check-sign">Memonitoring TTV</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check4" name="ibs9_check4" class="form-check-input" />
            <span class="form-check-sign">Kolaborasi pemberia cairan kristaloid</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check4" name="ibs9_check4" class="form-check-input" />
            <span class="form-check-sign">Mempertahankan keseimbangan input/output</span>
          </label>
        </div>
      </td>
      <td>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check5" name="ibs9_check5" class="form-check-input" />
            <span class="form-check-sign">
              Input Cairan
              <div class="input-group">
                <input type="text" id="" name="" class="form-control" placeholder="Jumlah" value=""/>
                <div class="input-group-append">
                  <span class="input-group-text">ml</span>
                </div>
              </div>
            </span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check5" name="ibs9_check5" class="form-check-input" />
            <span class="form-check-sign">
              Output Cairan
              <div class="input-group">
                <input type="text" id="" name="" class="form-control" placeholder="Jumlah" value=""/>
                <div class="input-group-append">
                  <span class="input-group-text">ml</span>
                </div>
              </div>
            </span>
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
            <span class="form-check-sign">Pola Nafas tidak efektif berhubungan dengan penurunan tekanan inspirasi/ekspirasi karena pengaruh anestesi</span>
          </label>
        </div>
      </td>
      <td>
        <div class="form-check">
          <b>Managemen Jalan Nafas (I05052)</b>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check1" name="ibs9_check1" class="form-check-input" />
            <span class="form-check-sign">Managemen jalan nafas</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check1" name="ibs9_check1" class="form-check-input" />
            <span class="form-check-sign">Insersi dan stabilitas alat bernafas</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check1" name="ibs9_check1" class="form-check-input" />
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
            <input type="checkbox" id="ibs9_check1" name="ibs9_check1" class="form-check-input" />
            <span class="form-check-sign">Memonitor ventilasi</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check1" name="ibs9_check1" class="form-check-input" />
            <span class="form-check-sign">Menginsersi dan stabilitas alat bantu nafas</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check1" name="ibs9_check1" class="form-check-input" />
            <span class="form-check-sign">Memonitor keakuratan fungsi alat bantu nafas</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check1" name="ibs9_check1" class="form-check-input" />
            <span class="form-check-sign">
              Ekstubasi
              <input type="text" class="form-control" placeholder="Ekstubasi"/>
            </span>
          </label>
        </div>
      </td>
      <td>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check5" name="ibs9_check5" class="form-check-input" />
            <span class="form-check-sign">
              Saturasi<br>
              <input type="text" id="" name="" value="" class="form-control" placeholder="Saturasi" >
            </span>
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
            <span class="form-check-sign">Resiko pendarahan berhubungan dengan tindakan invasif</span>
          </label>
        </div>
      </td>
      <td>
        <div class="form-check">
          <b>Persiapan Pendarahan</b>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check1" name="ibs9_check1" class="form-check-input" />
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
            <input type="checkbox" id="ibs9_check1" name="ibs9_check1" class="form-check-input" />
            <span class="form-check-sign">Memonitor KU/VS</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check1" name="ibs9_check1" class="form-check-input" />
            <span class="form-check-sign">Memonitor jumlah pendarahan</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check1" name="ibs9_check1" class="form-check-input" />
            <span class="form-check-sign">
              Kolaborasu Pemberian anti koagulasi
              <input type="text" class="form-control" placeholder="Lainnya" />
            </span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check1" name="ibs9_check1" class="form-check-input" />
            <span class="form-check-sign">Memonitor terjadinya anemia</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check1" name="ibs9_check1" class="form-check-input" />
            <span class="form-check-sign">Melakukan penghentian pendarahan</span>
          </label>
        </div>
      </td>
      <td>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check5" name="ibs9_check5" class="form-check-input" />
            <span class="form-check-sign">Tidak anemis</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check5" name="ibs9_check5" class="form-check-input" />
            <span class="form-check-sign">
              VS
              <input type="text" class="form-control" placeholder="Estubasi" />
            </span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check5" name="ibs9_check5" class="form-check-input" />
            <span class="form-check-sign">Pendarahan terkontrol</span>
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
            <span class="form-check-sign">Monitor pendarahan</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check5" name="ibs9_check5" class="form-check-input" />
            <span class="form-check-sign">Kolaborasi cek HB</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check5" name="ibs9_check5" class="form-check-input" />
            <span class="form-check-sign">Kolaorasi pemberian trasfusi</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check5" name="ibs9_check5" class="form-check-input" />
            <span class="form-check-sign">Hentikan Intervensi</span>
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
            <span class="form-check-sign">Resiko infeksi berhubungan dengan paparan lingkungan prosedur invasive</span>
          </label>
        </div>
      </td>
      <td>
        <div class="form-check">
          <b>Pencegahan Infeksi (I09025)</b>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check1" name="ibs9_check1" class="form-check-input" />
            <span class="form-check-sign">Kontrol infeksi intraoperatif</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check1" name="ibs9_check1" class="form-check-input" />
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
            <input type="checkbox" id="ibs9_check1" name="ibs9_check1" class="form-check-input" />
            <span class="form-check-sign">Melakukan Scrubing, Growing, Drapping</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check1" name="ibs9_check1" class="form-check-input" />
            <span class="form-check-sign">Membatasi jumlah orang di area operasi</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check1" name="ibs9_check1" class="form-check-input" />
            <span class="form-check-sign">Mempertahankan sterilitas kamar operasi dan instrument</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check1" name="ibs9_check1" class="form-check-input" />
            <span class="form-check-sign">
              Berkolaborasi pemberian antibiotic
              <input type="text" class="form-control" placeholder="Antibiotic" />
            </span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check1" name="ibs9_check1" class="form-check-input" />
            <span class="form-check-sign">Melakukan penghentian pendarahan</span>
          </label>
        </div>
      </td>
      <td>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check5" name="ibs9_check5" class="form-check-input" />
            <span class="form-check-sign">Tim melakukan prosedur aseptic</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check5" name="ibs9_check5" class="form-check-input" />
            <span class="form-check-sign">Prosedur dan alt terjaga sterilitasnya</span>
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
            <span class="form-check-sign">Kontrol infeksi di Rawat Inap/Rawat Jalan</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check5" name="ibs9_check5" class="form-check-input" />
            <span class="form-check-sign">Hentikan Intervensi</span>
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
