<table cellpadding="0" cellspacing="0" border="1" style="margin-top: 10px;">
  <tr>
    <td colspan="2" style="width: 300px; text-align: center; font-weight: bold; padding: 4px 10px;">RESUME PEMERIKSAAN</td>
    <td style="width: 200px;text-align: center; font-weight: bold; padding: 4px 10px;">ICD CODE</td>
  </tr>
  <tr>
    <td colspan="2" style="width: 300px; padding: 4px 10px;">
      Anamnesa :<br>
      <div style="text-align: justify; padding-left: 10px;">
        {{ $data->informationDsc->subjective ?? '' }}
      </div>
    </td>
    <td style="width: 200px; padding: 4px;">
      <div style="vertical-align: top;">
        <img src="images/radio-uncheck.png" style="width: 10px; margin-top: 5px; margin-left: 5px;"> Kasus Baru
      </div>
      <div>
        <img src="images/radio-uncheck.png" style="width: 10px; margin-top: 5px; margin-left: 5px;"> Kasus Lama
      </div>
    </td>
  </tr>
  <tr>
    <td colspan="2" style="width: 300px; padding: 4px 10px;">
      Pemeriksaan Fisik & Penunjang serta Rangkuman Hasilnya :<br>
      <br>
      <div style="text-align: justify; padding-left: 10px;">
        {!! $data->pemeriksaanFisik ?? '' !!}
      </div>
      <br>
      <div style="text-align: justify; padding-left: 10px;">
        {{ $data->informationDsc->objective ?? '' }}
      </div>
    </td>
    <td style="width: 200px; padding: 4px;"></td>
  </tr>
  <tr>
    <td colspan="2" style="width: 300px; padding: 4px 10px;">
      Diagnosa Primer :
      @if(isset($data->icd10))
        @foreach($data->icd10 as $icd10)
          @if($icd10->tipe_icd10 == 'primer')
            <div style="text-align: justify; padding-left: 10px;">
              {{ $icd10->nama_icd10 }}<br>
            </div>
          @endif
        @endforeach
      @endif
      <div style="text-align: justify; padding-left: 10px;">
        {{ $data->informationDsc->assesment_freetext ?? '' }}
      </div>
    </td>
    <td style="width: 200px; padding: 4px;">
      @if(isset($data->icd10))
        @foreach($data->icd10 as $icd10)
          @if($icd10->tipe_icd10 == 'primer')
            {{ $icd10->kode_icd10 }}<br>
          @endif
        @endforeach
      @endif
    </td>
  </tr>
  <tr>
    <td colspan="2" style="width: 300px; padding: 4px 10px;">
      Diagnosa Sekunder :
      @if(isset($data->icd10))
        @foreach($data->icd10 as $icd10)
          @if($icd10->tipe_icd10 == 'sekunder')
            <div style="text-align: justify; padding-left: 10px;">
              {{ $icd10->nama_icd10 }}<br>
            </div>
          @endif
        @endforeach
      @endif
      <div style="text-align: justify; padding-left: 10px;">
        {{ $data->informationDsc->assesment_freetext_2 ?? '' }}
      </div>
    </td>
    <td style="width: 200px; padding: 4px;">
      @if(isset($data->icd10))
        @foreach($data->icd10 as $icd10)
          @if($icd10->tipe_icd10 == 'sekunder')
            {{ $icd10->kode_icd10 }}<br>
          @endif
        @endforeach
      @endif
    </td>
  </tr>
  <tr>
    <td colspan="2" style="width: 300px; padding: 4px 10px;">
      Terapi/Tindakan :
      @if(isset($data->icd9))
        @foreach($data->icd9 as $icd9)
          <div style="text-align: justify; padding-left: 10px;">
            {{ $icd9->nama_icd9 }}<br>
          </div>
        @endforeach
      @endif
      <div style="text-align: justify; padding-left: 10px;">
        {{ $data->informationDsc->planning_freetext ?? '' }}
      </div>
    </td>
    <td style="width: 200px; padding: 4px;">
      @if(isset($data->icd9))
        @foreach($data->icd9 as $icd9)
          {{ $icd9->kode_icd9 }}<br>
        @endforeach
      @endif
    </td>
  </tr>
  <tr>
    <td style="width: 220px; padding: 4px 10px; vertical-align: top;">
      Anjuran
    </td>
    <td style="width: 190px; padding: 4px; text-align: center;">

      <br>
      Pasien/Keluarga Pasien
      <br>
      <br>
      <br>
      ( .................................... )
    </td>
    <td style="width: 200px; padding: 4px; text-align: center;">
      Semarang, {{ Carbon\Carbon::create(date('Y-m-d', strtotime($tanggal)))->locale('id')->isoFormat('Do MMMM YYYY') }}
      <br>
      DPJP
      <br>
      <br>
      <br>
      {{ $dpjp }}
    </td>
  </tr>
</table>
<div style="margin-top: 10px;">
  Catatan: Mohon Kolom Diagnosa dan Anamnesa diisi lengkap dan terperinci
</div>
