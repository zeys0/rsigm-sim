
@php
  $dataMukosa = $data->pluck('posisi_gigi')->toArray();
  $check = (in_array('39', $dataMukosa)) ? 'color: red !important;' : '';
@endphp
<table>
  <tr>
    <td colspan="2">
      <div style="width: 176mm; text-align: center; position: relative;">
        <img src="images/mukosa.jpg" style="width: 120mm;">
        <div class="mukosa-number" style="left: 35mm; top: 31.5mm; {{ (in_array('1', $dataMukosa)) ? 'color: red;' : '' }}">1</div>
        <div class="mukosa-number" style="left: 45mm; top: 31.5mm; {{ (in_array('2', $dataMukosa)) ? 'color: red;' : '' }}">2</div>
        <div class="mukosa-number" style="left: 97mm; top: 31.5mm; {{ (in_array('3', $dataMukosa)) ? 'color: red;' : '' }}">3</div>
        <div class="mukosa-number" style="left: 87mm; top: 31.5mm; {{ (in_array('4', $dataMukosa)) ? 'color: red;' : '' }}">4</div>
        <div class="mukosa-number" style="left: 66mm; top: 6.5mm; {{ (in_array('5', $dataMukosa)) ? 'color: red;' : '' }}">5</div>
        <div class="mukosa-number" style="left: 120mm; top: 64.5mm; {{ (in_array('6', $dataMukosa)) ? 'color: red;' : '' }}">6</div>
        <div class="mukosa-number" style="left: 56.5mm; top: 15mm; {{ (in_array('7', $dataMukosa)) ? 'color: red;' : '' }}">7</div>
        <div class="mukosa-number" style="left: 66mm; top: 10mm; {{ (in_array('8', $dataMukosa)) ? 'color: red;' : '' }}">8</div>
        <div class="mukosa-number" style="left: 75mm; top: 15.5mm; {{ (in_array('9', $dataMukosa)) ? 'color: red;' : '' }}">9</div>
        <div class="mukosa-number" style="left: 109mm; top: 56.5mm; {{ (in_array('10', $dataMukosa)) ? 'color: red;' : '' }}">10</div>
        <div class="mukosa-number" style="left: 120mm; top: 61.2mm; {{ (in_array('11', $dataMukosa)) ? 'color: red;' : '' }}">11</div>
        <div class="mukosa-number" style="left: 131mm; top: 58mm; {{ (in_array('12', $dataMukosa)) ? 'color: red;' : '' }}">12</div>
        <div class="mukosa-number" style="left: 57mm; top: 20.5mm; {{ (in_array('13', $dataMukosa)) ? 'color: red;' : '' }}">13</div>
        <div class="mukosa-number" style="left: 63mm; top: 12.5mm; {{ (in_array('14', $dataMukosa)) ? 'color: red;' : '' }}">14</div>
        <div class="mukosa-number" style="left: 75.5mm; top: 22mm; {{ (in_array('15', $dataMukosa)) ? 'color: red;' : '' }}">15</div>
        <div class="mukosa-number" style="left: 108.5mm; top: 51mm; {{ (in_array('16', $dataMukosa)) ? 'color: red;' : '' }}">16</div>
        <div class="mukosa-number" style="left: 117.5mm; top: 57.5mm; {{ (in_array('17', $dataMukosa)) ? 'color: red;' : '' }}">17</div>
        <div class="mukosa-number" style="left: 131mm; top: 51mm; {{ (in_array('18', $dataMukosa)) ? 'color: red;' : '' }}">18</div>
        <div class="mukosa-number" style="left: 59.5mm; top: 26.5mm; {{ (in_array('19', $dataMukosa)) ? 'color: red;' : '' }}">19</div>
        <div class="mukosa-number" style="left: 66mm; top: 15.5mm; {{ (in_array('20', $dataMukosa)) ? 'color: red;' : '' }}">20</div>
        <div class="mukosa-number" style="left: 72.5mm; top: 26.5mm; {{ (in_array('21', $dataMukosa)) ? 'color: red;' : '' }}">21</div>
        <div class="mukosa-number" style="left: 111mm; top: 46.5mm; {{ (in_array('22', $dataMukosa)) ? 'color: red;' : '' }}">22</div>
        <div class="mukosa-number" style="left: 123mm; top: 54.5mm; {{ (in_array('23', $dataMukosa)) ? 'color: red;' : '' }}">23</div>
        <div class="mukosa-number" style="left: 129mm; top: 46.5mm; {{ (in_array('24', $dataMukosa)) ? 'color: red;' : '' }}">24</div>
        <div class="mukosa-number" style="left: 115mm; top: 49mm; {{ (in_array('25', $dataMukosa)) ? 'color: red;' : '' }}">25</div>
        <div class="mukosa-number" style="left: 120mm; top: 52mm; {{ (in_array('26', $dataMukosa)) ? 'color: red;' : '' }}">26</div>
        <div class="mukosa-number" style="left: 125mm; top: 49mm; {{ (in_array('27', $dataMukosa)) ? 'color: red;' : '' }}">27</div>
        <div class="mukosa-number" style="left: 117mm; top: 36mm; {{ (in_array('28', $dataMukosa)) ? 'color: red;' : '' }}">28</div>
        <div class="mukosa-number" style="left: 123mm; top: 36mm; {{ (in_array('29', $dataMukosa)) ? 'color: red;' : '' }}">29</div>
        <div class="mukosa-number" style="left: 113mm; top: 30mm; {{ (in_array('30', $dataMukosa)) ? 'color: red;' : '' }}">30</div>
        <div class="mukosa-number" style="left: 58.5mm; top: 58mm; {{ (in_array('30', $dataMukosa)) ? 'color: red;' : '' }}">30</div>
        <div class="mukosa-number" style="left: 73.5mm; top: 58mm; {{ (in_array('31', $dataMukosa)) ? 'color: red;' : '' }}">31</div>
        <div class="mukosa-number" style="left: 127mm; top: 30mm; {{ (in_array('31', $dataMukosa)) ? 'color: red;' : '' }}">31</div>
        <div class="mukosa-number" style="left: 66mm; top: 66mm; {{ (in_array('32', $dataMukosa)) ? 'color: red;' : '' }}">32</div>
        <div class="mukosa-number" style="left: 120mm; top: 21.5mm; {{ (in_array('31', $dataMukosa)) ? 'color: red;' : '' }}">32</div>
        <div class="mukosa-number" style="left: 63mm; top: 55mm; {{ (in_array('33', $dataMukosa)) ? 'color: red;' : '' }}">33</div>
        <div class="mukosa-number" style="left: 69mm; top: 55mm; {{ (in_array('34', $dataMukosa)) ? 'color: red;' : '' }}">34</div>
        <div class="mukosa-number" style="left: 66mm; top: 42mm; {{ (in_array('35', $dataMukosa)) ? 'color: red;' : '' }}">35</div>
        <div class="mukosa-number" style="left: 63mm; top: 21mm; {{ (in_array('36', $dataMukosa)) ? 'color: red;' : '' }}">36</div>
        <div class="mukosa-number" style="left: 69mm; top: 21mm; {{ (in_array('37', $dataMukosa)) ? 'color: red;' : '' }}">37</div>
        <div class="mukosa-number" style="left: 63mm; top: 30mm; {{ (in_array('38', $dataMukosa)) ? 'color: red;' : '' }}">38</div>
        <div class="mukosa-number" style="left: 69mm; top: 30mm; {{ (in_array('39', $dataMukosa)) ? 'color: red;' : '' }}">39</div>
        <div class="mukosa-number" style="left: 56.5mm; top: 36.5mm; {{ (in_array('40', $dataMukosa)) ? 'color: red;' : '' }}">40</div>
        <div class="mukosa-number" style="left: 75.5mm; top: 36.5mm; {{ (in_array('41', $dataMukosa)) ? 'color: red;' : '' }}">41</div>
        <div class="mukosa-number" style="left: 66mm; top: 03mm; {{ (in_array('42', $dataMukosa)) ? 'color: red;' : '' }}">42</div>
        <div class="mukosa-number" style="left: 119.7mm; top: 68.5mm; {{ (in_array('43', $dataMukosa)) ? 'color: red;' : '' }}">43</div>
      </div>
    </td>
  </tr>
</table>
<table cellpadding="0" cellspacing="0">
  <tr>
    <td style="font-weight: bold; width: 20mm; border: solid 1px; padding: 4px 10px; text-align: center;">Nomor</td>
    <td style="font-weight: bold; width: 136mm; border: solid 1px; padding: 4px 10px;">Keterangan</td>
  </tr>
  @foreach($data as $mukosa)
    <tr style="background-color: {{ $loop->odd ? '#d6d6d6' : '#ffffff' }};">
      <td style="width: 20mm; border: solid 1px; padding: 4px 10px; text-align: center;">{{ $mukosa->posisi_gigi }}</td>
      <td style="width: 136mm; border: solid 1px; padding: 4px 10px;">{{ $mukosa->keterangan_odontogram_detail }}</td>
    </tr>
  @endforeach
</table>
