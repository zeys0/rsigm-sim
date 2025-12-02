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
            <span class="form-check-sign">Resiko aspirasi berhubungan dengan tingkat kesadaran</span>
          </label>
        </div>
      </td>
      <td>
        <b>Pencegahan aspirasi (I05066)</b>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check3" name="ibs9_check3" class="form-check-input" />
            <span class="form-check-sign">
              Pencegahan aspirasi<br>
              LUARAN : Status respirasi<br>
              <ul style="margin-block-start: 0em !important; margin-block-end: 0em !important; padding-inline-start: 20px;">
                <li>jalan nafas adekuat</li>
                <li>Reflex menelan aktif</li>
              </ul>
            </span>
          </label>
        </div>
      </td>
      <td>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check4" name="ibs9_check4" class="form-check-input" />
            <span class="form-check-sign">Monitor kesadaran dan reflex menelan</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check4" name="ibs9_check4" class="form-check-input" />
            <span class="form-check-sign">Melakukan suction sesuai kebutuhan</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check4" name="ibs9_check4" class="form-check-input" />
            <span class="form-check-sign">Mengatur posisi untuk optimalisasi panten jalan nafas</span>
          </label>
        </div>
      </td>
      <td>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check5" name="ibs9_check5" class="form-check-input" />
            <span class="form-check-sign">Reflex menelan efektif</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check5" name="ibs9_check5" class="form-check-input" />
            <span class="form-check-sign">Tidak terjadi aspirasi</span>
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
            <span class="form-check-sign">Resiko cidera berhubungan dengan tingkat kesadaran pasien</span>
          </label>
        </div>
      </td>
      <td>
        <div class="form-check">
          <b>Pencegahan Cedera (I01039)</b>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check1" name="ibs9_check1" class="form-check-input" />
            <span class="form-check-sign">
              Manajemen lingkungan<br>
              LUARAN : Kontrol cidera<br>
              <ul style="margin-block-start: 0em !important; margin-block-end: 0em !important; padding-inline-start: 20px;">
                <li>Pasien terbebas cidera</li>
                <li>Pasien kooperatif</li>
              </ul>
            </span>
          </label>
        </div>
      </td>
      <td>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check1" name="ibs9_check1" class="form-check-input" />
            <span class="form-check-sign">Mengatur posisi yang sesuai dengan anestesi</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check1" name="ibs9_check1" class="form-check-input" />
            <span class="form-check-sign">Memasang siderile</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check1" name="ibs9_check1" class="form-check-input" />
            <span class="form-check-sign">Mengkaji dan memonitor tingkat kesadaran</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check1" name="ibs9_check1" class="form-check-input" />
            <span class="form-check-sign">Mendampingi pasien yang belum sadar penuh</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check1" name="ibs9_check1" class="form-check-input" />
            <span class="form-check-sign">Melibatkan keluarga untuk menunggu pasien (anak-anak)</span>
          </label>
        </div>
      </td>
      <td>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check5" name="ibs9_check5" class="form-check-input" />
            <span class="form-check-sign">Pasien compos mentis</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check5" name="ibs9_check5" class="form-check-input" />
            <span class="form-check-sign">
              Aldrete score<br>
              <input type="text" id="" name="" value="" class="form-control" placeholder="Aldrete score" >
            </span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check5" name="ibs9_check5" class="form-check-input" />
            <span class="form-check-sign">Tidak terjadi cidera jatuh</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check5" name="ibs9_check5" class="form-check-input" />
            <span class="form-check-sign">Pasien kooperatif dan komunikatif</span>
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
            <span class="form-check-sign">Nyeri akut berhubungan dengan agent injury fisik, luka operasi</span>
          </label>
        </div>
      </td>
      <td>
        <div class="form-check">
          <b>Manajemen Nyeri (I01004)</b>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check1" name="ibs9_check1" class="form-check-input" />
            <span class="form-check-sign">
              LUARAN : Kontrol Nyeri<br>
              <ul style="margin-block-start: 0em !important; margin-block-end: 0em !important; padding-inline-start: 20px;">
                <li>Pasien tenang</li>
                <li>Nyeri berkurang</li>
                <li>HR dlm batas normnal</li>
              </ul>
            </span>
          </label>
        </div>
      </td>
      <td>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check1" name="ibs9_check1" class="form-check-input" />
            <span class="form-check-sign">Melakukan pengkajian nyeri</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check1" name="ibs9_check1" class="form-check-input" />
            <span class="form-check-sign">Menganjurkan untuk melakukan distraksi relaksasi</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check1" name="ibs9_check1" class="form-check-input" />
            <span class="form-check-sign">
              Kolaborasi pemberian analgesik<br>
              <input type="text" class="form-control" placeholder="Pemberian Analgetik" />
            </span>
          </label>
        </div>
      </td>
      <td>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check5" name="ibs9_check5" class="form-check-input" />
            <span class="form-check-sign">
              Skala nyeri<br>
              <input type="text" class="form-control" placeholder="Skala nyeri" />
            </span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check5" name="ibs9_check5" class="form-check-input" />
            <span class="form-check-sign">Pasien tampak tenang</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check5" name="ibs9_check5" class="form-check-input" />
            <span class="form-check-sign">Menyatakan nyeri hilang</span>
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
            <span class="form-check-sign">Menegement Nyeri</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check5" name="ibs9_check5" class="form-check-input" />
            <span class="form-check-sign">Rawat Inap/Jalan</span>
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
            <span class="form-check-sign">Mual berhubungan dengan efek pemberian obat anestesi</span>
          </label>
        </div>
      </td>
      <td>
        <div class="form-check">
          <b>Manajemen Mual (I01070)</b>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check1" name="ibs9_check1" class="form-check-input" />
            <span class="form-check-sign">Management muntah</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check1" name="ibs9_check1" class="form-check-input" />
            <span class="form-check-sign">Mutah terkontrol</span>
          </label>
        </div>
      </td>
      <td>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check1" name="ibs9_check1" class="form-check-input" />
            <span class="form-check-sign">Memberikan posisi yang tepat</span>
          </label>
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check1" name="ibs9_check1" class="form-check-input" />
            <span class="form-check-sign">
              Berkolaborasi pemberian obat antiemetic<br>
              <input type="text" class="form-control" placeholder="Obat Antiemetic" />
            </span>
          </label>
        </div>
      </td>
      <td>
        <div class="form-check">
          <label class="form-check-label d-flex">
            <input type="checkbox" id="ibs9_check5" name="ibs9_check5" class="form-check-input" />
            <span class="form-check-sign">Muntah terkontrol</span>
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
