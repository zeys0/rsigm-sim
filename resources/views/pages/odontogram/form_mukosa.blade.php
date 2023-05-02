<style>
  .track_id{{$riwayatPasien->id}} {
    fill: blueviolet;
    stroke-width: 1;
    cursor: pointer;
    font-size: 8pt;
    font-weight:normal;
  }
</style>

<div class="col-md-12">
  <strong>Mukosa</strong>
  <hr>
  <center>
    <div id="svgselect_id{{$riwayatPasien->id}}" style="width: 600px; height: 400px;">
      <svg version="1.1" height="100%" width="100%" style="background-image: url({{ asset('images/mukosa.jpg') }}">
        <text x="45" y="185" class="track_id{{$riwayatPasien->id}}" stroke="blue" id="M1_id{{$riwayatPasien->id}}">1</text>
        <text x="105" y="185" class="track_id{{$riwayatPasien->id}}" stroke="blue" id="M2_id{{$riwayatPasien->id}}">2</text>
        <text x="385" y="185" class="track_id{{$riwayatPasien->id}}" stroke="blue" id="M3_id{{$riwayatPasien->id}}">3</text>
        <text x="330" y="185" class="track_id{{$riwayatPasien->id}}" stroke="blue" id="M4_id{{$riwayatPasien->id}}">4</text>
        <text x="216" y="48" class="track_id{{$riwayatPasien->id}}" stroke="blue" id="M5_id{{$riwayatPasien->id}}">5</text>
        <text x="510" y="363" class="track_id{{$riwayatPasien->id}}" stroke="blue" id="M6_id{{$riwayatPasien->id}}">6</text>
        <text x="163" y="93" class="track_id{{$riwayatPasien->id}}" stroke="blue" id="M7_id{{$riwayatPasien->id}}">7</text>
        <text x="216" y="65" class="track_id{{$riwayatPasien->id}}" stroke="blue" id="M8_id{{$riwayatPasien->id}}">8</text>
        <text x="265" y="95" class="track_id{{$riwayatPasien->id}}" stroke="blue" id="M9_id{{$riwayatPasien->id}}">9</text>
        <text x="450" y="320" class="track_id{{$riwayatPasien->id}}" stroke="blue" id="M10_id{{$riwayatPasien->id}}">10</text>
        <text x="508" y="345" class="track_id{{$riwayatPasien->id}}" stroke="blue" id="M11_id{{$riwayatPasien->id}}">11</text>
        <text x="568" y="325" class="track_id{{$riwayatPasien->id}}" stroke="blue" id="M12_id{{$riwayatPasien->id}}">12</text>
        <text x="164" y="122" class="track_id{{$riwayatPasien->id}}" stroke="blue" id="M13_id{{$riwayatPasien->id}}">13</text>
        <text x="196" y="80" class="track_id{{$riwayatPasien->id}}" stroke="blue" id="M14_id{{$riwayatPasien->id}}">14</text>
        <text x="265" y="129" class="track_id{{$riwayatPasien->id}}" stroke="blue" id="M15_id{{$riwayatPasien->id}}">15</text>
        <text x="446" y="290" class="track_id{{$riwayatPasien->id}}" stroke="blue" id="M16_id{{$riwayatPasien->id}}">16</text>
        <text x="494" y="325" class="track_id{{$riwayatPasien->id}}" stroke="blue" id="M17_id{{$riwayatPasien->id}}">17</text>
        <text x="567" y="290" class="track_id{{$riwayatPasien->id}}" stroke="blue" id="M18_id{{$riwayatPasien->id}}">18</text>
        <text x="177" y="155" class="track_id{{$riwayatPasien->id}}" stroke="blue" id="M19_id{{$riwayatPasien->id}}">19</text>
        <text x="212" y="96" class="track_id{{$riwayatPasien->id}}" stroke="blue" id="M20_id{{$riwayatPasien->id}}">20</text>
        <text x="249" y="155" class="track_id{{$riwayatPasien->id}}" stroke="blue" id="M21_id{{$riwayatPasien->id}}">21</text>
        <text x="458" y="264" class="track_id{{$riwayatPasien->id}}" stroke="blue" id="M22_id{{$riwayatPasien->id}}">22</text>
        <text x="525" y="308" class="track_id{{$riwayatPasien->id}}" stroke="blue" id="M23_id{{$riwayatPasien->id}}">23</text>
        <text x="560" y="264" class="track_id{{$riwayatPasien->id}}" stroke="blue" id="M24_id{{$riwayatPasien->id}}">24</text>
        <text x="480" y="277" class="track_id{{$riwayatPasien->id}}" stroke="blue" id="M25_id{{$riwayatPasien->id}}">25</text>
        <text x="508" y="290" class="track_id{{$riwayatPasien->id}}" stroke="blue" id="M26_id{{$riwayatPasien->id}}">26</text>
        <text x="535" y="277" class="track_id{{$riwayatPasien->id}}" stroke="blue" id="M27_id{{$riwayatPasien->id}}">27</text>
        <text x="495" y="200" class="track_id{{$riwayatPasien->id}}" stroke="blue" id="M28_id{{$riwayatPasien->id}}">28</text>
        <text x="525" y="200" class="track_id{{$riwayatPasien->id}}" stroke="blue" id="M29_id{{$riwayatPasien->id}}">29</text>
        <text x="470" y="175" class="track_id{{$riwayatPasien->id}}" stroke="blue" id="M30_id{{$riwayatPasien->id}}">30</text>
        <text x="547" y="175" class="track_id{{$riwayatPasien->id}}" stroke="blue" id="M31_id{{$riwayatPasien->id}}">31</text>
        <text x="508" y="128" class="track_id{{$riwayatPasien->id}}" stroke="blue" id="M32_id{{$riwayatPasien->id}}">32</text>
          <!-- Untuk 30, 31, 32 view berbeda -->
          <text x="173" y="329" class="track_id{{$riwayatPasien->id}}" stroke="blue" id="M30a_id{{$riwayatPasien->id}}">30</text>
          <text x="254" y="329" class="track_id{{$riwayatPasien->id}}" stroke="blue" id="M31a_id{{$riwayatPasien->id}}">31</text>
          <text x="213" y="373" class="track_id{{$riwayatPasien->id}}" stroke="blue" id="M32a_id{{$riwayatPasien->id}}">32</text>
          <!-- Untuk 30, 31, 32 view berbeda -->
        <text x="195" y="300" class="track_id{{$riwayatPasien->id}}" stroke="blue" id="M33_id{{$riwayatPasien->id}}">33</text>
        <text x="225" y="300" class="track_id{{$riwayatPasien->id}}" stroke="blue" id="M34_id{{$riwayatPasien->id}}">34</text>
        <text x="212" y="240" class="track_id{{$riwayatPasien->id}}" stroke="blue" id="M35_id{{$riwayatPasien->id}}">35</text>
        <text x="195" y="125" class="track_id{{$riwayatPasien->id}}" stroke="blue" id="M36_id{{$riwayatPasien->id}}">36</text>
        <text x="225" y="125" class="track_id{{$riwayatPasien->id}}" stroke="blue" id="M37_id{{$riwayatPasien->id}}">37</text>
        <text x="195" y="175" class="track_id{{$riwayatPasien->id}}" stroke="blue" id="M38_id{{$riwayatPasien->id}}">38</text>
        <text x="225" y="175" class="track_id{{$riwayatPasien->id}}" stroke="blue" id="M39_id{{$riwayatPasien->id}}">39</text>
        <text x="160" y="210" class="track_id{{$riwayatPasien->id}}" stroke="blue" id="M40_id{{$riwayatPasien->id}}">40</text>
        <text x="265" y="210" class="track_id{{$riwayatPasien->id}}" stroke="blue" id="M41_id{{$riwayatPasien->id}}">41</text>
        <text x="214" y="26" class="track_id{{$riwayatPasien->id}}" stroke="blue" id="M42_id{{$riwayatPasien->id}}">42</text>
        <text x="507" y="385" class="track_id{{$riwayatPasien->id}}" stroke="blue" id="M43_id{{$riwayatPasien->id}}">43</text>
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
            <th style="text-align: left; width: 200px;">Apakah Dalam Batas Normal?</th>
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
                <td>
                  @if(!isset($dataMukosa1->is_dbn))
                    <div class="form-check form-check-inline">
                      <label class="form-radio-label">
                        <input class="form-radio-input" type="radio" id="radio_is_dbn-{{ $dataMukosa1->posisi_gigi }}" name="is_dbn-{{ $dataMukosa1->posisi_gigi }}" value="1" onchange="changeDbnVal(this);">
                        <span class="form-radio-sign"> &nbsp;&nbsp;Ya</span>
                      </label>
                      <label class="form-radio-label">
                        <input class="form-radio-input" type="radio" id="radio_is_dbn-{{ $dataMukosa1->posisi_gigi }}" name="is_dbn-{{ $dataMukosa1->posisi_gigi }}" value="0" onchange="changeDbnVal(this);">
                        <span class="form-radio-sign"> &nbsp;&nbsp;Tidak </span>
                      </label>
                    </div>
                    <input type="hidden" id="is_dbn-{{ $dataMukosa1->posisi_gigi }}" name="is_dbn[]" value="">
                  @else
                    <input type="hidden" name="is_dbn[]" value="{{ $dataMukosa1->is_dbn }}">
                    {{ $dataMukosa1->is_dbn == 1 ? "Ya" : "Tidak"}}</td>
                  @endif
                <td style="text-align: center;">
                  <button id="M{{ $dataMukosa1->posisi_gigi }}_id{{$riwayatPasien->id}}" type="button" class="btn btn-danger btn-xs btn-round" onclick="hapus_row_mukosa_id{{$riwayatPasien->id}}(this, 'tabel-data-mukosa-{{$riwayatPasien->id}}');">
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
  $('.track_id{{$riwayatPasien->id}}').click(function (obj) {
    var sector = $(obj.target);
    console.log($(this).attr('id'));
    if (sector.attr('stroke') == 'red') {
      if ($(this).attr('id')=='M30_id{{$riwayatPasien->id}}' || $(this).attr('id')=='M30a_id{{$riwayatPasien->id}}') {
        $('#M30_id{{$riwayatPasien->id}}').attr('stroke', 'blue');
        $('#M30a_id{{$riwayatPasien->id}}').attr('stroke', 'blue');
      }
      if ($(this).attr('id')=='M31_id{{$riwayatPasien->id}}' || $(this).attr('id')=='M31a_id{{$riwayatPasien->id}}') {
        $('#M31_id{{$riwayatPasien->id}}').attr('stroke', 'blue');
        $('#M31a_id{{$riwayatPasien->id}}').attr('stroke', 'blue');
      }
      if ($(this).attr('id')=='M32_id{{$riwayatPasien->id}}' || $(this).attr('id')=='M32a_id{{$riwayatPasien->id}}') {
        $('#M32_id{{$riwayatPasien->id}}').attr('stroke', 'blue');
        $('#M32a_id{{$riwayatPasien->id}}').attr('stroke', 'blue');
      }
      sector.attr('stroke', 'blue');
    } else {
      if ($(this).attr('id')=='M30_id{{$riwayatPasien->id}}' || $(this).attr('id')=='M30a_id{{$riwayatPasien->id}}') {
        $('#M30_id{{$riwayatPasien->id}}').attr('stroke', 'red');
        $('#M30a_id{{$riwayatPasien->id}}').attr('stroke', 'red');
      }
      if ($(this).attr('id')=='M31_id{{$riwayatPasien->id}}' || $(this).attr('id')=='M31a_id{{$riwayatPasien->id}}') {
        $('#M31_id{{$riwayatPasien->id}}').attr('stroke', 'red');
        $('#M31a_id{{$riwayatPasien->id}}').attr('stroke', 'red');
      }
      if ($(this).attr('id')=='M32_id{{$riwayatPasien->id}}' || $(this).attr('id')=='M32a_id{{$riwayatPasien->id}}') {
        $('#M32_id{{$riwayatPasien->id}}').attr('stroke', 'red');
        $('#M32a_id{{$riwayatPasien->id}}').attr('stroke', 'red');
      }
      sector.attr('stroke', 'red');
    }
    console.log(sector.attr('stroke'));
    addIntoTableMukosa_id{{$riwayatPasien->id}}( {{ $riwayatPasien->id }}, sector.attr('id') );
  });

  @foreach($dataMukosa as $dataMukosa2)
    tag_mukosa_id{{$riwayatPasien->id}}('M{{ $dataMukosa2->posisi_gigi }}_id{{$riwayatPasien->id}}');
  @endforeach

  function addIntoTableMukosa_id{{$riwayatPasien->id}}(riwayatId, nomorMukosa) {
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

    var resultMukosa  = ((nomorMukosa).replace('_id{{$riwayatPasien->id}}', '')).substr(1,4);
    if (ketemu==0) {
      var action  =   "hapus_row_mukosa_id{{$riwayatPasien->id}}(this, 'tabel-data-mukosa-" + riwayatId + "')";
      var tambah 	=   '<tr>' +
                        '<td style="text-align: center;">' +
                          '<input type="hidden" name="mukosa_nomor[]" value="' + resultMukosa + '">' + resultMukosa +
                        '</td>'+
                        '<td><input class="form-control input-full" name="keterangan_mukosa[]" rows="2" placeholder="Keterangan"></td>'+
                        '<td>' +
                          '<div class="form-check form-check-inline">' +
                            '<label class="form-radio-label">' +
                              '<input class="form-radio-input" type="radio" id="radio_is_dbn-' + resultMukosa +'" name="is_dbn-' + resultMukosa +'" value="1" onchange="changeDbnVal(this);">' +
                              '<span class="form-radio-sign"> &nbsp;&nbsp;Ya</span>' +
                            '</label>' +
                            '<label class="form-radio-label">' +
                              '<input class="form-radio-input" type="radio" id="radio_is_dbn-' + resultMukosa +'" name="is_dbn-' + resultMukosa +'" value="0" onchange="changeDbnVal(this);">' +
                              '<span class="form-radio-sign"> &nbsp;&nbsp;Tidak </span>' +
                            '</label>' +
                          '</div>' +
                          '<input type="hidden" id="is_dbn-' + resultMukosa +'" name="is_dbn[]" value="">' +
                        '</td>'+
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

  function hapus_row_mukosa_id{{$riwayatPasien->id}}(r, tableNameId) {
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

  function tag_mukosa_id{{$riwayatPasien->id}}(posisiGigi) {
    $('#' + posisiGigi).attr('stroke', 'red');
  };

  function changeDbnVal(src) {
    $('#' + src.name).val(src.value);
  }
</script>
