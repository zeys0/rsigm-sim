<script src="{{ asset('odontogram/odontogram-master/old/odontograma_archivos/jquery-1.js') }}" type="text/javascript"></script>
<script src="{{ asset('odontogram/odontogram-master/old/odontograma_archivos/jquery.js') }}" type="text/javascript"></script>
<script src="{{ asset('odontogram/odontogram-master/old/odontograma_archivos/jquery_002.js') }}" type="text/javascript"></script>
<script src="{{ asset('odontogram/odontogram-master/old/odontograma_archivos/jquery_004.js') }}" type="text/javascript"></script>
<script src="{{ asset('odontogram/odontogram-master/old/odontograma_archivos/jquery_003.js') }}" type="text/javascript"></script>
<style>
  .track {
    fill: blueviolet;
    stroke-width: 1;
    cursor: pointer;
    font-size: 8pt; 
    font-weight:normal;
  }
</style>

<div class="col-md-12">
  <center>
    <div id="svgselect" style="width: 600px; height: 400px;">
      <svg version="1.1" height="100%" width="100%" style="background-image: url({{ asset('images/mukosa.jpg') }}">
        <text x="45" y="185" class="track" stroke="blue" id="M1">1</text>
        <text x="105" y="185" class="track" stroke="blue" id="M2">2</text>
        <text x="385" y="185" class="track" stroke="blue" id="M3">3</text>
        <text x="330" y="185" class="track" stroke="blue" id="M4">4</text>
        <text x="216" y="48" class="track" stroke="blue" id="M5">5</text>
        <text x="510" y="363" class="track" stroke="blue" id="M6">6</text>
        <text x="163" y="93" class="track" stroke="blue" id="M7">7</text>
        <text x="216" y="65" class="track" stroke="blue" id="M8">8</text>
        <text x="265" y="95" class="track" stroke="blue" id="M9">9</text>
        <text x="450" y="320" class="track" stroke="blue" id="M10">10</text>
        <text x="508" y="345" class="track" stroke="blue" id="M11">11</text>
        <text x="568" y="325" class="track" stroke="blue" id="M12">12</text>
        <text x="164" y="122" class="track" stroke="blue" id="M13">13</text>
        <text x="196" y="80" class="track" stroke="blue" id="M14">14</text>
        <text x="265" y="129" class="track" stroke="blue" id="M15">15</text>
        <text x="446" y="290" class="track" stroke="blue" id="M16">16</text>
        <text x="494" y="325" class="track" stroke="blue" id="M17">17</text>
        <text x="567" y="290" class="track" stroke="blue" id="M18">18</text>
        <text x="177" y="155" class="track" stroke="blue" id="M19">19</text>
        <text x="212" y="96" class="track" stroke="blue" id="M20">20</text>
        <text x="249" y="155" class="track" stroke="blue" id="M21">21</text>
        <text x="458" y="264" class="track" stroke="blue" id="M22">22</text>
        <text x="525" y="308" class="track" stroke="blue" id="M23">23</text>
        <text x="560" y="264" class="track" stroke="blue" id="M24">24</text>
        <text x="480" y="277" class="track" stroke="blue" id="M25">25</text>
        <text x="508" y="290" class="track" stroke="blue" id="M26">26</text>
        <text x="535" y="277" class="track" stroke="blue" id="M27">27</text>
        <text x="495" y="200" class="track" stroke="blue" id="M28">28</text>
        <text x="525" y="200" class="track" stroke="blue" id="M29">29</text>
        <text x="470" y="175" class="track" stroke="blue" id="M30">30</text>
        <text x="547" y="175" class="track" stroke="blue" id="M31">31</text>
        <text x="508" y="128" class="track" stroke="blue" id="M32">32</text>
          <!-- Untuk 30, 31, 32 view berbeda -->
          <text x="173" y="329" class="track" stroke="blue" id="M30a">30</text>
          <text x="254" y="329" class="track" stroke="blue" id="M31a">31</text>
          <text x="213" y="373" class="track" stroke="blue" id="M32a">32</text>
          <!-- Untuk 30, 31, 32 view berbeda -->
        <text x="195" y="300" class="track" stroke="blue" id="M33">33</text>
        <text x="225" y="300" class="track" stroke="blue" id="M34">34</text>
        <text x="212" y="240" class="track" stroke="blue" id="M35">35</text>
        <text x="195" y="125" class="track" stroke="blue" id="M36">36</text>
        <text x="225" y="125" class="track" stroke="blue" id="M37">37</text>
        <text x="195" y="175" class="track" stroke="blue" id="M38">38</text>
        <text x="225" y="175" class="track" stroke="blue" id="M39">39</text>
        <text x="160" y="210" class="track" stroke="blue" id="M40">40</text>
        <text x="265" y="210" class="track" stroke="blue" id="M41">41</text>
        <text x="214" y="26" class="track" stroke="blue" id="M42">42</text>
        <text x="507" y="385" class="track" stroke="blue" id="M43">43</text>
      </svg>
    </div>
  </center>
</div style="margin-bottom: 20px;">
<div class="col-12">
  <div class="dropdown-divider"></div>
</div>
<div class="col-md-12">
  <div class="form-group">
    <div class="col-md-12">
      <div class="table-responsive">
        <table id="tabel-data-mukosa-{{$riwayatPasien->id}}" class="display table table-striped" width="100%">
          <thead>
            <th style="text-align: center; width: 100px;">Nomor</th>
            <th style="text-align: left;">Keterangan</th>
            <th style="text-align: center; width: 70px;">Action</th>
          </thead>
          <tbody>
            @foreach($dataMukosa as $dataMukosa1)
              <tr>
                <td style="text-align: center;">
                  <input type="hidden" name="mukosa_nomor[]" value="{{ $dataMukosa1->posisi_gigi }}">
                  {{ $dataMukosa1->posisi_gigi }}
                </td>
                <td>
                    <input type="hidden" name="keterangan_mukosa[]" value="{{ $dataMukosa1->keterangan_odontogram_detail }}">
                    {{ $dataMukosa1->keterangan_odontogram_detail }}</td>
                <td style="text-align: center;">
                  <button id="M{{ $dataMukosa1->posisi_gigi }}" type="button" class="btn btn-danger btn-xs btn-round" onclick="hapus_row_mukosa(this, 'tabel-data-mukosa-{{$riwayatPasien->id}}');">
                    <i class="icon-trash"></i>
                  </button>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<script type="text/javascript">
  $('.track').click(function (obj) {
    var sector = $(obj.target);
    console.log($(this).attr('id'));
    if (sector.attr('stroke') == 'red') {
      if ($(this).attr('id')=='M30' || $(this).attr('id')=='M30a') {
        $('#M30').attr('stroke', 'blue');
        $('#M30a').attr('stroke', 'blue');
      }
      if ($(this).attr('id')=='M31' || $(this).attr('id')=='M31a') {
        $('#M31').attr('stroke', 'blue');
        $('#M31a').attr('stroke', 'blue');
      }
      if ($(this).attr('id')=='M32' || $(this).attr('id')=='M32a') {
        $('#M32').attr('stroke', 'blue');
        $('#M32a').attr('stroke', 'blue');
      }
      sector.attr('stroke', 'blue');
    } else {
      if ($(this).attr('id')=='M30' || $(this).attr('id')=='M30a') {
        $('#M30').attr('stroke', 'red');
        $('#M30a').attr('stroke', 'red');
      }
      if ($(this).attr('id')=='M31' || $(this).attr('id')=='M31a') {
        $('#M31').attr('stroke', 'red');
        $('#M31a').attr('stroke', 'red');
      }
      if ($(this).attr('id')=='M32' || $(this).attr('id')=='M32a') {
        $('#M32').attr('stroke', 'red');
        $('#M32a').attr('stroke', 'red');
      }
      sector.attr('stroke', 'red');
    }
    console.log(sector.attr('stroke'));
    addIntoTableMukosa( {{ $riwayatPasien->id }}, sector.attr('id') );
  });

  @foreach($dataMukosa as $dataMukosa2)
    tag_mukosa('M{{ $dataMukosa2->posisi_gigi }}');
    console.log('M{{ $dataMukosa2->posisi_gigi }}');
  @endforeach

  function addIntoTableMukosa(riwayatId, nomorMukosa) {
    var rows        = document.getElementById("tabel-data-mukosa-{{$riwayatPasien->id}}").rows.length;
    var ketemu      = 0;
    var removeIndex = 0;

    console.log(nomorMukosa);
    
    for (i = 1; i < rows; i++) {
      if (nomorMukosa=='M' + document.getElementById("tabel-data-mukosa-{{$riwayatPasien->id}}").rows[i].cells[0].getElementsByTagName("input")[0].value){
        ketemu++;
        removeIndex = i;
      }
    }

    var resultMukosa  = (nomorMukosa).substr(1,4);
    if (ketemu==0) {
      var action  =   "hapus_row_mukosa(this, 'tabel-data-mukosa-" + riwayatId + "')";
      var tambah 	=   '<tr>' + 
                        '<td style="text-align: center;">' + 
                          '<input type="hidden" name="mukosa_nomor[]" value="' + resultMukosa + '">' + resultMukosa +
                        '</td>'+
                        '<td><input class="form-control input-full" name="keterangan_mukosa[]" rows="2" placeholder="Keterangan"></td>'+
                        '<td style="text-align: center;">'+
                          '<button id="' + nomorMukosa + '" type="button" class="btn btn-danger btn-xs btn-round" onclick="' + action +';">' +
                            '<i class="icon-trash"></i>'+		
                          '</button>'+ 
                        '</td>'+
                      '</tr>';
      $('#tabel-data-mukosa-' + riwayatId).append(tambah);
    } else {
      document.getElementById("tabel-data-mukosa-{{$riwayatPasien->id}}").deleteRow(removeIndex);
    }
  }

  function hapus_row_mukosa(r, tableNameId) {
    var i         = r.parentNode.parentNode.rowIndex;
    var nomorGigi = $(r).attr('id');
    if (nomorGigi=='M30' || nomorGigi=='M30a') {
      $('#M30').attr('stroke', 'blue');
      $('#M30a').attr('stroke', 'blue');
    }
    if (nomorGigi=='M31' || nomorGigi=='M31a') {
      $('#M31').attr('stroke', 'blue');
      $('#M31a').attr('stroke', 'blue');
    }
    if (nomorGigi=='M32' || nomorGigi=='M32a') {
      $('#M32').attr('stroke', 'blue');
      $('#M32a').attr('stroke', 'blue');
    }
    $('#' + nomorGigi).attr('stroke', 'blue');
    document.getElementById(tableNameId).deleteRow(i);
  };

  function tag_mukosa(posisiGigi) {
    $('#' + posisiGigi).attr('stroke', 'red');
  };
</script>