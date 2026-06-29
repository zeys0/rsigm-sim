<style>
  .track {
    fill: blueviolet;
    stroke-width: 1;
    cursor: pointer;
    font-size: 8pt;
    font-weight:normal;
  }

  /* .mukosa-svg {
    background-image: url('{{ asset("images/mukosa.jpg") }}')
  } */
</style>

@php
  $path = public_path('images/mukosa.jpg');
  $type = pathinfo($path, PATHINFO_EXTENSION);
  $dataImage = file_get_contents($path);
  $base64mukosa = 'data:image/' . $type . ';base64,' . base64_encode($dataImage);
@endphp

<div class="col-md-12">
  <center>
    <div id="mukosa_{{ $name }}" style="width: 600px; height: 400px;">
      <svg id="svg_mukosa_{{ $name }}" class="mukosa-svg" version="1.1" height="100%" width="100%">
        <image href="{{ $base64mukosa }}" x="0" y="-65" width="660" height="560" />
        <text x="45" y="185" class="track" stroke="blue" data-surface="M1" onclick="changeColorMukosa(this, `{{ $name }}`);">1</text>
        <text x="105" y="185" class="track" stroke="blue" data-surface="M2" onclick="changeColorMukosa(this, `{{ $name }}`);">2</text>
        <text x="385" y="185" class="track" stroke="blue" data-surface="M3" onclick="changeColorMukosa(this, `{{ $name }}`);">3</text>
        <text x="330" y="185" class="track" stroke="blue" data-surface="M4" onclick="changeColorMukosa(this, `{{ $name }}`);">4</text>
        <text x="216" y="48" class="track" stroke="blue" data-surface="M5" onclick="changeColorMukosa(this, `{{ $name }}`);">5</text>
        <text x="510" y="363" class="track" stroke="blue" data-surface="M6" onclick="changeColorMukosa(this, `{{ $name }}`);">6</text>
        <text x="163" y="93" class="track" stroke="blue" data-surface="M7" onclick="changeColorMukosa(this, `{{ $name }}`);">7</text>
        <text x="216" y="65" class="track" stroke="blue" data-surface="M8" onclick="changeColorMukosa(this, `{{ $name }}`);">8</text>
        <text x="265" y="95" class="track" stroke="blue" data-surface="M9" onclick="changeColorMukosa(this, `{{ $name }}`);">9</text>
        <text x="450" y="320" class="track" stroke="blue" data-surface="M10" onclick="changeColorMukosa(this, `{{ $name }}`);">10</text>
        <text x="508" y="345" class="track" stroke="blue" data-surface="M11" onclick="changeColorMukosa(this, `{{ $name }}`);">11</text>
        <text x="568" y="325" class="track" stroke="blue" data-surface="M12" onclick="changeColorMukosa(this, `{{ $name }}`);">12</text>
        <text x="164" y="122" class="track" stroke="blue" data-surface="M13" onclick="changeColorMukosa(this, `{{ $name }}`);">13</text>
        <text x="196" y="80" class="track" stroke="blue" data-surface="M14" onclick="changeColorMukosa(this, `{{ $name }}`);">14</text>
        <text x="265" y="129" class="track" stroke="blue" data-surface="M15" onclick="changeColorMukosa(this, `{{ $name }}`);">15</text>
        <text x="446" y="290" class="track" stroke="blue" data-surface="M16" onclick="changeColorMukosa(this, `{{ $name }}`);">16</text>
        <text x="494" y="325" class="track" stroke="blue" data-surface="M17" onclick="changeColorMukosa(this, `{{ $name }}`);">17</text>
        <text x="567" y="290" class="track" stroke="blue" data-surface="M18" onclick="changeColorMukosa(this, `{{ $name }}`);">18</text>
        <text x="177" y="155" class="track" stroke="blue" data-surface="M19" onclick="changeColorMukosa(this, `{{ $name }}`);">19</text>
        <text x="212" y="96" class="track" stroke="blue" data-surface="M20" onclick="changeColorMukosa(this, `{{ $name }}`);">20</text>
        <text x="249" y="155" class="track" stroke="blue" data-surface="M21" onclick="changeColorMukosa(this, `{{ $name }}`);">21</text>
        <text x="458" y="264" class="track" stroke="blue" data-surface="M22" onclick="changeColorMukosa(this, `{{ $name }}`);">22</text>
        <text x="525" y="308" class="track" stroke="blue" data-surface="M23" onclick="changeColorMukosa(this, `{{ $name }}`);">23</text>
        <text x="560" y="264" class="track" stroke="blue" data-surface="M24" onclick="changeColorMukosa(this, `{{ $name }}`);">24</text>
        <text x="480" y="277" class="track" stroke="blue" data-surface="M25" onclick="changeColorMukosa(this, `{{ $name }}`);">25</text>
        <text x="508" y="290" class="track" stroke="blue" data-surface="M26" onclick="changeColorMukosa(this, `{{ $name }}`);">26</text>
        <text x="535" y="277" class="track" stroke="blue" data-surface="M27" onclick="changeColorMukosa(this, `{{ $name }}`);">27</text>
        <text x="495" y="200" class="track" stroke="blue" data-surface="M28" onclick="changeColorMukosa(this, `{{ $name }}`);">28</text>
        <text x="525" y="200" class="track" stroke="blue" data-surface="M29" onclick="changeColorMukosa(this, `{{ $name }}`);">29</text>
        <text x="470" y="175" class="track" stroke="blue" data-surface="M30" onclick="changeColorMukosa(this, `{{ $name }}`);">30</text>
        <text x="547" y="175" class="track" stroke="blue" data-surface="M31" onclick="changeColorMukosa(this, `{{ $name }}`);">31</text>
        <text x="508" y="128" class="track" stroke="blue" data-surface="M32" onclick="changeColorMukosa(this, `{{ $name }}`);">32</text>
          <!-- Untuk 30, 31, 32 view berbeda -->
          <text x="173" y="329" class="track" stroke="blue" data-surface="M30a" onclick="changeColorMukosa(this, `{{ $name }}`);">30</text>
          <text x="254" y="329" class="track" stroke="blue" data-surface="M31a" onclick="changeColorMukosa(this, `{{ $name }}`);">31</text>
          <text x="213" y="373" class="track" stroke="blue" data-surface="M32a" onclick="changeColorMukosa(this, `{{ $name }}`);">32</text>
          <!-- Untuk 30, 31, 32 view berbeda -->
        <text x="195" y="300" class="track" stroke="blue" data-surface="M33" onclick="changeColorMukosa(this, `{{ $name }}`);">33</text>
        <text x="225" y="300" class="track" stroke="blue" data-surface="M34" onclick="changeColorMukosa(this, `{{ $name }}`);">34</text>
        <text x="212" y="240" class="track" stroke="blue" data-surface="M35" onclick="changeColorMukosa(this, `{{ $name }}`);">35</text>
        <text x="195" y="125" class="track" stroke="blue" data-surface="M36" onclick="changeColorMukosa(this, `{{ $name }}`);">36</text>
        <text x="225" y="125" class="track" stroke="blue" data-surface="M37" onclick="changeColorMukosa(this, `{{ $name }}`);">37</text>
        <text x="195" y="175" class="track" stroke="blue" data-surface="M38" onclick="changeColorMukosa(this, `{{ $name }}`);">38</text>
        <text x="225" y="175" class="track" stroke="blue" data-surface="M39" onclick="changeColorMukosa(this, `{{ $name }}`);">39</text>
        <text x="160" y="210" class="track" stroke="blue" data-surface="M40" onclick="changeColorMukosa(this, `{{ $name }}`);">40</text>
        <text x="265" y="210" class="track" stroke="blue" data-surface="M41" onclick="changeColorMukosa(this, `{{ $name }}`);">41</text>
        <text x="214" y="26" class="track" stroke="blue" data-surface="M42" onclick="changeColorMukosa(this, `{{ $name }}`);">42</text>
        <text x="507" y="385" class="track" stroke="blue" data-surface="M43" onclick="changeColorMukosa(this, `{{ $name }}`);">43</text>
      </svg>
    </div>
    <input type="hidden" id="mukosa_{{ $name }}_base64" name="mukosa_{{ $name }}_base64" value="{{ $data['mukosa_' . $name . '_base64'] ?? '' }}"/>
  </center>
</div style="margin-bottom: 20px;">
<div class="col-12">
  <div class="dropdown-divider"></div>
</div>
<div class="col-md-12">
  <div class="form-group">
    <div class="col-md-12">
      <div class="table-responsive">
        <table id="table_mukosa_{{ $name }}" class="display table table-striped" width="100%">
          <thead>
            <th style="text-align: center; width: 100px;">Nomor</th>
            <th style="text-align: left;">Keterangan</th>
            <th style="text-align: center; width: 70px;">Action</th>
          </thead>
          <tbody>
            @if($dataMukosa!=null)
              @php
                $mukosaAliasesV2 = ['M30a' => 'M30', 'M31a' => 'M31', 'M32a' => 'M32'];
                $mukosaGroupsV2 = [];
                foreach ($dataMukosa->odontogram_detail as $detail) {
                  $pos = $detail->posisi_gigi;
                  $canonical = $mukosaAliasesV2[$pos] ?? $pos;
                  if (!isset($mukosaGroupsV2[$canonical])) {
                    $mukosaGroupsV2[$canonical] = ['positions' => [], 'keterangan' => []];
                  }
                  $mukosaGroupsV2[$canonical]['positions'][] = $pos;
                  $mukosaGroupsV2[$canonical]['keterangan'][] = $detail->keterangan_odontogram_detail;
                }
              @endphp
              @foreach($mukosaGroupsV2 as $canonical => $group)
                @php
                  $displayNum = ltrim($canonical, 'M');
                  $ketUniq = array_unique(array_filter($group['keterangan']));
                  $ketDisplay = implode('; ', $ketUniq);
                @endphp
                <tr>
                  <td style="text-align: center;">
                    @foreach($group['positions'] as $pos)
                      <input type="hidden" name="mukosa[{{ $name }}][posisi_gigi][]" value="{{ $pos }}">
                    @endforeach
                    {{ $displayNum }}
                  </td>
                  <td>
                    @foreach($group['keterangan'] as $ket)
                      <input type="hidden" name="mukosa[{{ $name }}][keterangan_mukosa][]" value="{{ $ket }}">
                    @endforeach
                    {{ $ketDisplay }}
                  </td>
                  <td style="text-align: center;">
                    <button data-surface="{{ $canonical }}" type="button" class="btn btn-danger btn-xs btn-round" onclick="hapusRowMukosa(this, `{{ $name }}`);">
                      <i class="icon-trash"></i>
                    </button>
                  </td>
                </tr>
              @endforeach
            @endif
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

@if($dataMukosa!=null)
  @php $taggedMukosa = []; @endphp
  @foreach($dataMukosa->odontogram_detail as $dataMukosa2)
    @php
      $posTag = $dataMukosa2->posisi_gigi;
      $canonicalTag = $mukosaAliasesV2[$posTag] ?? $posTag;
    @endphp
    @if(!in_array($canonicalTag, $taggedMukosa))
      <script>tagMukosa('{{ $canonicalTag }}', '{{ $name }}');</script>
      @php $taggedMukosa[] = $canonicalTag; @endphp
    @endif
  @endforeach
@endif
