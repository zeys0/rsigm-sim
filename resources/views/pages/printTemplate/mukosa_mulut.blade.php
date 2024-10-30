<table>
  <tr>
    <td colspan="2">
      <div style="width: 720px; text-align: center; position: relative;">
        <img src="images/mukosa.jpg" style="width: 550px;">
        <div class="mukosa-number" style="left: 120px; top: 145px;">1</div>
        <div class="mukosa-number" style="left: 170px; top: 145px;">2</div>
        <div class="mukosa-number" style="left: 350px; top: 145px;">3</div>
        <div class="mukosa-number" style="left: 400px; top: 145px;">4</div>
        <div class="mukosa-number" style="left: 260px; top: 032px;">5</div>
        <div class="mukosa-number" style="left: 508px; top: 295px;">6</div>
        <div class="mukosa-number" style="left: 217px; top: 070px;">7</div>
        <div class="mukosa-number" style="left: 260px; top: 047px;">8</div>
        <div class="mukosa-number" style="left: 302px; top: 072px;">9</div>
        <div class="mukosa-number" style="left: 459px; top: 260px;">10</div>
        <div class="mukosa-number" style="left: 508px; top: 281px;">11</div>
        <div class="mukosa-number" style="left: 558px; top: 265px;">12</div>
        <div class="mukosa-number" style="left: 219px; top: 094px;">13</div>
        <div class="mukosa-number" style="left: 245px; top: 058px;">14</div>
        <div class="mukosa-number" style="left: 304px; top: 100px;">15</div>
        <div class="mukosa-number" style="left: 456px; top: 235px;">16</div>
        <div class="mukosa-number" style="left: 495px; top: 265px;">17</div>
        <div class="mukosa-number" style="left: 558px; top: 235px;">18</div>
        <div class="mukosa-number" style="left: 230px; top: 122px;">19</div>
        <div class="mukosa-number" style="left: 260px; top: 072px;">20</div>
        <div class="mukosa-number" style="left: 290px; top: 122px;">21</div>
        <div class="mukosa-number" style="left: 466px; top: 213px;">22</div>
        <div class="mukosa-number" style="left: 522px; top: 250px;">23</div>
        <div class="mukosa-number" style="left: 551px; top: 213px;">24</div>
        <div class="mukosa-number" style="left: 485px; top: 225px;">25</div>
        <div class="mukosa-number" style="left: 508px; top: 235px;">26</div>
        <div class="mukosa-number" style="left: 530px; top: 225px;">27</div>
        <div class="mukosa-number" style="left: 495px; top: 160px;">28</div>
        <div class="mukosa-number" style="left: 520px; top: 160px;">29</div>
        <div class="mukosa-number" style="left: 475px; top: 137px;">30</div>
        <div class="mukosa-number" style="left: 225px; top: 267px;">30</div>
        <div class="mukosa-number" style="left: 295px; top: 267px;">31</div>
        <div class="mukosa-number" style="left: 541px; top: 137px;">31</div>
        <div class="mukosa-number" style="left: 260px; top: 303px;">32</div>
        <div class="mukosa-number" style="left: 508px; top: 100px;">32</div>
        <div class="mukosa-number" style="left: 250px; top: 240px;">33</div>
        <div class="mukosa-number" style="left: 270px; top: 240px;">34</div>
        <div class="mukosa-number" style="left: 260px; top: 192px;">35</div>
        <div class="mukosa-number" style="left: 250px; top: 094px;">36</div>
        <div class="mukosa-number" style="left: 270px; top: 094px;">37</div>
        <div class="mukosa-number" style="left: 250px; top: 140px;">38</div>
        <div class="mukosa-number" style="left: 270px; top: 140px;">39</div>
        <div class="mukosa-number" style="left: 217px; top: 168px;">40</div>
        <div class="mukosa-number" style="left: 304px; top: 168px;">41</div>
        <div class="mukosa-number" style="left: 260px; top: 014px;">42</div>
        <div class="mukosa-number" style="left: 508px; top: 315px;">43</div>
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
