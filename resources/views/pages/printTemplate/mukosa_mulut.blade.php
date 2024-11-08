<table>
  <tr>
    <td colspan="2">
      <div style="width: 176mm; text-align: center; position: relative;">
        <img src="images/mukosa.jpg" style="width: 120mm;">
        <div class="mukosa-number" style="left: 35mm; top: 31.5mm;">1</div>
        <div class="mukosa-number" style="left: 45mm; top: 31.5mm;">2</div>
        <div class="mukosa-number" style="left: 97mm; top: 31.5mm;">3</div>
        <div class="mukosa-number" style="left: 87mm; top: 31.5mm;">4</div>
        <div class="mukosa-number" style="left: 66mm; top: 6.5mm;">5</div>
        <div class="mukosa-number" style="left: 120mm; top: 64.5mm;">6</div>
        <div class="mukosa-number" style="left: 56.5mm; top: 15mm;">7</div>
        <div class="mukosa-number" style="left: 66mm; top: 10mm;">8</div>
        <div class="mukosa-number" style="left: 75mm; top: 15.5mm;">9</div>
        <div class="mukosa-number" style="left: 109mm; top: 56.5mm;">10</div>
        <div class="mukosa-number" style="left: 120mm; top: 61.2mm;">11</div>
        <div class="mukosa-number" style="left: 131mm; top: 58mm;">12</div>
        <div class="mukosa-number" style="left: 57mm; top: 20.5mm;">13</div>
        <div class="mukosa-number" style="left: 63mm; top: 12.5mm;">14</div>
        <div class="mukosa-number" style="left: 75.5mm; top: 22mm;">15</div>
        <div class="mukosa-number" style="left: 108.5mm; top: 51mm;">16</div>
        <div class="mukosa-number" style="left: 117.5mm; top: 57.5mm;">17</div>
        <div class="mukosa-number" style="left: 131mm; top: 51mm;">18</div>
        <div class="mukosa-number" style="left: 59.5mm; top: 26.5mm;">19</div>
        <div class="mukosa-number" style="left: 66mm; top: 15.5mm;">20</div>
        <div class="mukosa-number" style="left: 72.5mm; top: 26.5mm;">21</div>
        <div class="mukosa-number" style="left: 111mm; top: 46.5mm;">22</div>
        <div class="mukosa-number" style="left: 123mm; top: 54.5mm;">23</div>
        <div class="mukosa-number" style="left: 129mm; top: 46.5mm;">24</div>
        <div class="mukosa-number" style="left: 115mm; top: 49mm;">25</div>
        <div class="mukosa-number" style="left: 120mm; top: 52mm;">26</div>
        <div class="mukosa-number" style="left: 125mm; top: 49mm;">27</div>
        <div class="mukosa-number" style="left: 117mm; top: 36mm;">28</div>
        <div class="mukosa-number" style="left: 123mm; top: 36mm;">29</div>
        <div class="mukosa-number" style="left: 113mm; top: 30mm;">30</div>
        <div class="mukosa-number" style="left: 58.5mm; top: 58mm;">30</div>
        <div class="mukosa-number" style="left: 73.5mm; top: 58mm;">31</div>
        <div class="mukosa-number" style="left: 127mm; top: 30mm;">31</div>
        <div class="mukosa-number" style="left: 66mm; top: 66mm;">32</div>
        <div class="mukosa-number" style="left: 120mm; top: 21.5mm;">32</div>
        <div class="mukosa-number" style="left: 63mm; top: 55mm;">33</div>
        <div class="mukosa-number" style="left: 69mm; top: 55mm;">34</div>
        <div class="mukosa-number" style="left: 66mm; top: 42mm;">35</div>
        <div class="mukosa-number" style="left: 63mm; top: 21mm;">36</div>
        <div class="mukosa-number" style="left: 69mm; top: 21mm;">37</div>
        <div class="mukosa-number" style="left: 63mm; top: 29mm;">38</div>
        <div class="mukosa-number" style="left: 69mm; top: 29mm;">39</div>
        <div class="mukosa-number" style="left: 56.5mm; top: 36.5mm;">40</div>
        <div class="mukosa-number" style="left: 75.5mm; top: 36.5mm;">41</div>
        <div class="mukosa-number" style="left: 66mm; top: 03mm;">42</div>
        <div class="mukosa-number" style="left: 119.7mm; top: 68.5mm;">43</div>
      </div>
    </td>
  </tr>
</table>
<table>
  <tr>
    <td style="font-weight: bold; width: 200px;">Nomor</td>
    <td style="font-weight: bold; width: 500px;">Keterangan</td>
  </tr>
  @foreach($data as $mukosa)
    <tr>
      <td>{{ $mukosa->posisi_gigi }}</td>
      <td>{{ $mukosa->keterangan_odontogram_detail }}</td>
    </tr>
  @endforeach
</table>
