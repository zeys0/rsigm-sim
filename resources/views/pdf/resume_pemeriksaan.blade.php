<table cellpadding="0" cellspacing="0" border="1" style="margin-top: 10px;">
  <tr>
    <td colspan="2" style="width: 300px; text-align: center; font-weight: bold; padding: 4px 10px;">RESUME PEMERIKSAAN</td>
    <td style="width: 200px;text-align: center; font-weight: bold; padding: 4px 10px;">ICD CODE</td>
  </tr>
  <tr>
    <td colspan="2" style="width: 300px; padding: 4px 10px;">
      Anamnesa :<br>
      <div style="text-align: justify; padding-left: 10px;">
        @if(isset($data->informationDsc->subjective))
          {{ $data->informationDsc->subjective }}
        @elseif(isset($data->informationDsc->cppt_subjective))
          {{ $data->informationDsc->cppt_subjective }}
        @else
          ~
        @endif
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
        @if(isset($data->informationDsc->objective))
          {{ $data->informationDsc->objective }}
        @elseif(isset($data->informationDsc->cppt_objective))
          {{ $data->informationDsc->cppt_objective }}
        @else
          ~
        @endif
      </div>
    </td>
    <td style="width: 200px; padding: 4px;"></td>
  </tr>
  <tr>
    <td colspan="2" style="width: 300px; padding: 4px 10px;">
      Diagnosa Primer :
      @if(isset($data->icd10CpptDefault))
        {{-- Rawat Inap: ICD10 dari CPPT default --}}
        @foreach($data->icd10CpptDefault as $icd10)
          <div style="text-align: justify; padding-left: 10px;">
            {{ $icd10->nama_icd10 }}<br>
          </div>
        @endforeach
        <div style="text-align: justify; padding-left: 10px;">
          {{ $data->informationDsc->cppt_diagnosa_primer ?? '' }}
        </div>
      @elseif(isset($data->informationDsc->icd10nama))
        {{-- Non Rawat Inap: dari JSON information, filter primer --}}
        @for($i = 0; $i < count($data->informationDsc->icd10nama); $i++)
          @if(!isset($data->informationDsc->icd10tipe) || $data->informationDsc->icd10tipe[$i] == 'primer')
            <div style="text-align: justify; padding-left: 10px;">
              {{ $data->informationDsc->icd10nama[$i] }}<br>
            </div>
          @endif
        @endfor
        <div style="text-align: justify; padding-left: 10px;">
          {{ $data->informationDsc->assesment_freetext ?? '' }}
        </div>
      @else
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
      @endif
    </td>
    <td style="width: 200px; padding: 4px;">
      @if(isset($data->icd10CpptDefault))
        @foreach($data->icd10CpptDefault as $icd10)
          <div style="text-align: justify; padding-left: 10px;">
            {{ $icd10->kode_icd10 }}<br>
          </div>
        @endforeach
      @elseif(isset($data->informationDsc->icd10kode))
        @for($i = 0; $i < count($data->informationDsc->icd10kode); $i++)
          @if(!isset($data->informationDsc->icd10tipe) || $data->informationDsc->icd10tipe[$i] == 'primer')
            <div style="text-align: justify; padding-left: 10px;">
              {{ $data->informationDsc->icd10kode[$i] }}<br>
            </div>
          @endif
        @endfor
      @else
        @if(isset($data->icd10))
          @foreach($data->icd10 as $icd10)
            @if($icd10->tipe_icd10 == 'primer')
              {{ $icd10->kode_icd10 }}<br>
            @endif
          @endforeach
        @endif
      @endif
    </td>
  </tr>
  <tr>
    <td colspan="2" style="width: 300px; padding: 4px 10px;">
      Diagnosa Sekunder :
      @if(isset($data->icd10CpptDefault))
        {{-- Rawat Inap: dari teks cppt_diagnosa_sekunder --}}
        <div style="text-align: justify; padding-left: 10px;">
          {{ $data->informationDsc->cppt_diagnosa_sekunder ?? '' }}
        </div>
      @elseif(isset($data->informationDsc->icd10nama))
        {{-- Non Rawat Inap: dari JSON information, filter sekunder --}}
        @for($i = 0; $i < count($data->informationDsc->icd10nama); $i++)
          @if(isset($data->informationDsc->icd10tipe) && $data->informationDsc->icd10tipe[$i] == 'sekunder')
            <div style="text-align: justify; padding-left: 10px;">
              {{ $data->informationDsc->icd10nama[$i] }}<br>
            </div>
          @endif
        @endfor
        <div style="text-align: justify; padding-left: 10px;">
          {{ $data->informationDsc->assesment_freetext_2 ?? '' }}
        </div>
      @else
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
      @endif
    </td>
    <td style="width: 200px; padding: 4px; padding-left: 10px;">
      @if(isset($data->icd10CpptDefault))
        {{-- Rawat Inap: tidak ada kode ICD10 sekunder terpisah di CPPT --}}
      @elseif(isset($data->informationDsc->icd10kode))
        @for($i = 0; $i < count($data->informationDsc->icd10kode); $i++)
          @if(isset($data->informationDsc->icd10tipe) && $data->informationDsc->icd10tipe[$i] == 'sekunder')
            {{ $data->informationDsc->icd10kode[$i] }}<br>
          @endif
        @endfor
      @else
        @if(isset($data->icd10))
          @foreach($data->icd10 as $icd10)
            @if($icd10->tipe_icd10 == 'sekunder')
              {{ $icd10->kode_icd10 }}<br>
            @endif
          @endforeach
        @endif
      @endif
    </td>
  </tr>
  <tr>
    <td colspan="2" style="width: 300px; padding: 4px 10px;">
      Terapi/Tindakan :
      @if(isset($data->icd9CpptDefault))
        {{-- Rawat Inap: ICD9 dari CPPT default --}}
        @foreach($data->icd9CpptDefault as $icd9)
          <div style="text-align: justify; padding-left: 10px;">
            {{ $icd9->nama_icd9 }}<br>
          </div>
        @endforeach
        <div style="text-align: justify; padding-left: 10px;">
          {{ $data->informationDsc->cppt_planning ?? '' }}
        </div>
      @elseif(isset($data->informationDsc->icd9nama))
        {{-- Non Rawat Inap: dari JSON information --}}
        @for($i = 0; $i < count($data->informationDsc->icd9nama); $i++)
          <div style="text-align: justify; padding-left: 10px;">
            {{ $data->informationDsc->icd9nama[$i] }}<br>
          </div>
        @endfor
        <div style="text-align: justify; padding-left: 10px;">
          {{ $data->informationDsc->planning_freetext ?? '' }}
        </div>
      @else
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
      @endif
    </td>
    <td style="width: 200px; padding: 4px; padding-left: 10px;">
      @if(isset($data->icd9CpptDefault))
        @foreach($data->icd9CpptDefault as $icd9)
          {{ $icd9->kode_icd9 }}<br>
        @endforeach
      @elseif(isset($data->informationDsc->icd9kode))
        @for($i = 0; $i < count($data->informationDsc->icd9kode); $i++)
          {{ $data->informationDsc->icd9kode[$i] }}<br>
        @endfor
      @else
        @if(isset($data->icd9))
          @foreach($data->icd9 as $icd9)
            {{ $icd9->kode_icd9 }}<br>
          @endforeach
        @endif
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
