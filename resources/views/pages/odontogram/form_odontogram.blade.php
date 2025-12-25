<script src="{{ asset('odontogram/odontogram-master/old/odontograma_archivos/jquery-1.js') }}" type="text/javascript"></script>
<script src="{{ asset('odontogram/odontogram-master/old/odontograma_archivos/jquery.js') }}" type="text/javascript"></script>
<script src="{{ asset('odontogram/odontogram-master/old/odontograma_archivos/jquery_002.js') }}" type="text/javascript"></script>
<script src="{{ asset('odontogram/odontogram-master/old/odontograma_archivos/jquery_004.js') }}" type="text/javascript"></script>
<script src="{{ asset('odontogram/odontogram-master/old/odontograma_archivos/jquery_003.js') }}" type="text/javascript"></script>

<div class="col-md-12">
  <strong>Odontogram</strong>
  <hr>
  <center>
  <div id="svgselect_id{{$riwayatPasien->id}}" style="width: 610px; height: 230px;"> <!-- background-color:red -->
    <svg version="1.1" height="100%" width="100%">
      <g transform="scale(1.5)" id="gmain_id{{$riwayatPasien->id}}">
        <polygon points="0,74 410,74" fill="white" stroke="navy" stroke-width="0.3" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
        <polygon points="203,0 203,150" fill="white" stroke="navy" stroke-width="0.3" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
        <g id="P18_id{{$riwayatPasien->id}}">
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="0.5" id="BUKAL/LABIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="PALATAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="0.5" id="MESIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="DISTAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="0.5" id="OKLUSAL/INSISAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">18</text>
        </g>
        <g id="P17_id{{$riwayatPasien->id}}" transform="translate(25,0)">
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="0.5" id="OKLUSAL/INSISAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="0.5" id="BUKAL/LABIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="PALATAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="0.5" id="MESIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="DISTAL" opacity="1" onclick="ganti_id{{ $riwayatPasien->id }}(this);"></polygon>
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">17</text>
        </g>
        <g id="P16_id{{$riwayatPasien->id}}" transform="translate(50,0)">
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="0.5" id="OKLUSAL/INSISAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="0.5" id="BUKAL/LABIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="PALATAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="0.5" id="MESIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="DISTAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">16</text>
        </g>
        <g id="P15_id{{$riwayatPasien->id}}" transform="translate(75,0)">
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="0.5" id="OKLUSAL/INSISAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="0.5" id="BUKAL/LABIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="PALATAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="0.5" id="MESIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="DISTAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">15</text>
        </g>
        <g id="P14_id{{$riwayatPasien->id}}" transform="translate(100,0)">
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="0.5" id="OKLUSAL/INSISAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="0.5" id="BUKAL/LABIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="PALATAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="0.5" id="MESIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="DISTAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">14</text>
        </g>
        <g id="P13_id{{$riwayatPasien->id}}" transform="translate(125,0)">
          <polygon points="0,0 	20,0 	15,10 	5,10" fill="white" stroke="navy" stroke-width="0.5" id="BUKAL/LABIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="5,10 	15,10 	20,20 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="PALATAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="15,10 	20,0 	20,20" fill="white" stroke="navy" stroke-width="0.5" id="MESIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	5,10 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="DISTAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">13</text>
        </g>
        <g id="P12_id{{$riwayatPasien->id}}" transform="translate(150,0)">
          <polygon points="0,0 	20,0 	15,10 	5,10" fill="white" stroke="navy" stroke-width="0.5" id="BUKAL/LABIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="5,10 	15,10 	20,20 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="PALATAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="15,10 	20,0 	20,20" fill="white" stroke="navy" stroke-width="0.5" id="MESIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	5,10 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="DISTAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">12</text>
        </g>
        <g id="P11_id{{$riwayatPasien->id}}" transform="translate(175,0)">
          <polygon points="0,0 	20,0 	15,10 	5,10" fill="white" stroke="navy" stroke-width="0.5" id="BUKAL/LABIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="5,10 	15,10 	20,20 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="PALATAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="15,10 	20,0 	20,20" fill="white" stroke="navy" stroke-width="0.5" id="MESIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	5,10 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="DISTAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">11</text>
        </g>

        <!-- Izquierda segunda fila -->

        <g id="P55_id{{$riwayatPasien->id}}" transform="translate(75,40)">
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="0.5" id="OKLUSAL/INSISAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="0.5" id="BUKAL/LABIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="PALATAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="0.5" id="MESIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="DISTAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">55</text>
        </g>
        <g id="P54_id{{$riwayatPasien->id}}" transform="translate(100,40)">
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="0.5" id="OKLUSAL/INSISAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="0.5" id="BUKAL/LABIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="PALATAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="0.5" id="MESIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="DISTAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">54</text>
        </g>
        <g id="P53_id{{$riwayatPasien->id}}" transform="translate(125,40)">
          <polygon points="0,0 	20,0 	15,10 	5,10" fill="white" stroke="navy" stroke-width="0.5" id="BUKAL/LABIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="5,10 	15,10 	20,20 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="PALATAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="15,10 	20,0 	20,20" fill="white" stroke="navy" stroke-width="0.5" id="MESIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	5,10 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="DISTAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">53</text>
        </g>
        <g id="P52_id{{$riwayatPasien->id}}" transform="translate(150,40)">
          <polygon points="0,0 	20,0 	15,10 	5,10" fill="white" stroke="navy" stroke-width="0.5" id="BUKAL/LABIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="5,10 	15,10 	20,20 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="PALATAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="15,10 	20,0 	20,20" fill="white" stroke="navy" stroke-width="0.5" id="MESIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	5,10 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="DISTAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">52</text>
        </g>
        <g id="P51_id{{$riwayatPasien->id}}" transform="translate(175,40)">
          <polygon points="0,0 	20,0 	15,10 	5,10" fill="white" stroke="navy" stroke-width="0.5" id="BUKAL/LABIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="5,10 	15,10 	20,20 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="PALATAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="15,10 	20,0 	20,20" fill="white" stroke="navy" stroke-width="0.5" id="MESIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	5,10 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="DISTAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">51</text>
        </g>

        <!-- Izquierda tercer fila -->

        <g id="P85_id{{$riwayatPasien->id}}" transform="translate(75,80)">
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="0.5" id="OKLUSAL/INSISAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="0.5" id="LINGUAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="LABIAL/BUKAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="0.5" id="MESIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="DISTAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">85</text>
        </g>
        <g id="P84_id{{$riwayatPasien->id}}" transform="translate(100,80)">
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="0.5" id="OKLUSAL/INSISAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="0.5" id="LINGUAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="LABIAL/BUKAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="0.5" id="MESIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="DISTAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">84</text>
        </g>
        <g id="P83_id{{$riwayatPasien->id}}" transform="translate(125,80)">
          <polygon points="0,0 	20,0 	15,10 	5,10" fill="white" stroke="navy" stroke-width="0.5" id="LINGUAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="5,10 	15,10 	20,20 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="LABIAL/BUKAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="15,10 	20,0 	20,20" fill="white" stroke="navy" stroke-width="0.5" id="MESIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	5,10 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="DISTAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">83</text>
        </g>
        <g id="P82_id{{$riwayatPasien->id}}" transform="translate(150,80)">
          <polygon points="0,0 	20,0 	15,10 	5,10" fill="white" stroke="navy" stroke-width="0.5" id="LINGUAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="5,10 	15,10 	20,20 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="LABIAL/BUKAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="15,10 	20,0 	20,20" fill="white" stroke="navy" stroke-width="0.5" id="MESIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	5,10 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="DISTAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">82</text>
        </g>
        <g id="P81_id{{$riwayatPasien->id}}" transform="translate(175,80)">
          <polygon points="0,0 	20,0 	15,10 	5,10" fill="white" stroke="navy" stroke-width="0.5" id="LINGUAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="5,10 	15,10 	20,20 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="LABIAL/BUKAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="15,10 	20,0 	20,20" fill="white" stroke="navy" stroke-width="0.5" id="MESIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	5,10 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="DISTAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">81</text>
        </g>

        <!-- Izquierda cuarta fila -->

        <g id="P48_id{{$riwayatPasien->id}}" transform="translate(0,120)">
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="0.5" id="OKLUSAL/INSISAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="0.5" id="LINGUAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="LABIAL/BUKAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="0.5" id="MESIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="DISTAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">48</text>
        </g>
        <g id="P47_id{{$riwayatPasien->id}}" transform="translate(25,120)">
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="0.5" id="OKLUSAL/INSISAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="0.5" id="LINGUAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="LABIAL/BUKAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="0.5" id="MESIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="DISTAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">47</text>
        </g>
        <g id="P46_id{{$riwayatPasien->id}}" transform="translate(50,120)">
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="0.5" id="OKLUSAL/INSISAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="0.5" id="LINGUAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="LABIAL/BUKAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="0.5" id="MESIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="DISTAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">46</text>
        </g>
        <g id="P45_id{{$riwayatPasien->id}}" transform="translate(75,120)">
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="0.5" id="OKLUSAL/INSISAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="0.5" id="LINGUAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="LABIAL/BUKAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="0.5" id="MESIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="DISTAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">45</text>
        </g>
        <g id="P44_id{{$riwayatPasien->id}}" transform="translate(100,120)">
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="0.5" id="OKLUSAL/INSISAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="0.5" id="LINGUAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="LABIAL/BUKAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="0.5" id="MESIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="DISTAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">44</text>
        </g>
        <g id="P43_id{{$riwayatPasien->id}}" transform="translate(125,120)">
          <polygon points="0,0 	20,0 	15,10 	5,10" fill="white" stroke="navy" stroke-width="0.5" id="LINGUAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="5,10 	15,10 	20,20 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="LABIAL/BUKAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="15,10 	20,0 	20,20" fill="white" stroke="navy" stroke-width="0.5" id="MESIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	5,10 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="DISTAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">43</text>
        </g>
        <g id="P42_id{{$riwayatPasien->id}}" transform="translate(150,120)">
          <polygon points="0,0 	20,0 	15,10 	5,10" fill="white" stroke="navy" stroke-width="0.5" id="LINGUAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="5,10 	15,10 	20,20 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="LABIAL/BUKAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="15,10 	20,0 	20,20" fill="white" stroke="navy" stroke-width="0.5" id="MESIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	5,10 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="DISTAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">42</text>
        </g>
        <g id="P41_id{{$riwayatPasien->id}}" transform="translate(175,120)">
          <polygon points="0,0 	20,0 	15,10 	5,10" fill="white" stroke="navy" stroke-width="0.5" id="LINGUAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="5,10 	15,10 	20,20 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="LABIAL/BUKAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="15,10 	20,0 	20,20" fill="white" stroke="navy" stroke-width="0.5" id="MESIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	5,10 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="DISTAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">41</text>
        </g>

        <!-- Derecha primer fila -->

        <g id="P21_id{{$riwayatPasien->id}}" transform="translate(210,0)">
          <polygon points="0,0 	20,0 	15,10 	5,10" fill="white" stroke="navy" stroke-width="0.5" id="BUKAL/LABIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="5,10 	15,10 	20,20 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="PALATAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="15,10 	20,0 	20,20" fill="white" stroke="navy" stroke-width="0.5" id="DISTAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	5,10 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="MESIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">21</text>
        </g>
        <g id="P22_id{{$riwayatPasien->id}}" transform="translate(235,0)">
          <polygon points="0,0 	20,0 	15,10 	5,10" fill="white" stroke="navy" stroke-width="0.5" id="BUKAL/LABIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="5,10 	15,10 	20,20 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="PALATAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="15,10 	20,0 	20,20" fill="white" stroke="navy" stroke-width="0.5" id="DISTAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	5,10 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="MESIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">22</text>
        </g>
        <g id="P23_id{{$riwayatPasien->id}}" transform="translate(260,0)">
          <polygon points="0,0 	20,0 	15,10 	5,10" fill="white" stroke="navy" stroke-width="0.5" id="BUKAL/LABIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="5,10 	15,10 	20,20 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="PALATAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="15,10 	20,0 	20,20" fill="white" stroke="navy" stroke-width="0.5" id="DISTAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	5,10 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="MESIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">23</text>
        </g>
        <g id="P24_id{{$riwayatPasien->id}}" transform="translate(285,0)">
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="0.5" id="OKLUSAL/INSISAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="0.5" id="BUKAL/LABIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="PALATAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="0.5" id="DISTAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="MESIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">24</text>
        </g>
        <g id="P25_id{{$riwayatPasien->id}}" transform="translate(310,0)">
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="0.5" id="OKLUSAL/INSISAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="0.5" id="BUKAL/LABIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="PALATAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="0.5" id="DISTAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="MESIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">25</text>
        </g>
        <g id="P26_id{{$riwayatPasien->id}}" transform="translate(335,0)">
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="0.5" id="OKLUSAL/INSISAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="0.5" id="BUKAL/LABIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="PALATAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="0.5" id="DISTAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="MESIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">26</text>
        </g>
        <g id="P27_id{{$riwayatPasien->id}}" transform="translate(360,0)">
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="0.5" id="OKLUSAL/INSISAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="0.5" id="BUKAL/LABIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="PALATAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="0.5" id="DISTAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="MESIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">27</text>
        </g>
        <g id="P28_id{{$riwayatPasien->id}}" transform="translate(385,0)">
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="0.5" id="OKLUSAL/INSISAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="0.5" id="BUKAL/LABIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="PALATAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="0.5" id="DISTAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="MESIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">28</text>
        </g>

        <!-- Derecha segunda fila -->

        <g id="P61_id{{$riwayatPasien->id}}" transform="translate(210,40)">
          <polygon points="0,0 	20,0 	15,10 	5,10" fill="white" stroke="navy" stroke-width="0.5" id="BUKAL/LABIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="5,10 	15,10 	20,20 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="PALATAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="15,10 	20,0 	20,20" fill="white" stroke="navy" stroke-width="0.5" id="DISTAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	5,10 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="MESIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">61</text>
        </g>
        <g id="P62_id{{$riwayatPasien->id}}" transform="translate(235,40)">
          <polygon points="0,0 	20,0 	15,10 	5,10" fill="white" stroke="navy" stroke-width="0.5" id="BUKAL/LABIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="5,10 	15,10 	20,20 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="PALATAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="15,10 	20,0 	20,20" fill="white" stroke="navy" stroke-width="0.5" id="DISTAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	5,10 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="MESIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">62</text>
        </g>
        <g id="P63_id{{$riwayatPasien->id}}" transform="translate(260,40)">
          <polygon points="0,0 	20,0 	15,10 	5,10" fill="white" stroke="navy" stroke-width="0.5" id="BUKAL/LABIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="5,10 	15,10 	20,20 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="PALATAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="15,10 	20,0 	20,20" fill="white" stroke="navy" stroke-width="0.5" id="DISTAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	5,10 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="MESIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">63</text>
        </g>
        <g id="P64_id{{$riwayatPasien->id}}" transform="translate(285,40)">
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="0.5" id="OKLUSAL/INSISAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="0.5" id="BUKAL/LABIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="PALATAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="0.5" id="DISTAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="MESIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">64</text>
        </g>
        <g id="P65_id{{$riwayatPasien->id}}" transform="translate(310,40)">
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="0.5" id="OKLUSAL/INSISAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="0.5" id="BUKAL/LABIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="PALATAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="0.5" id="DISTAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="MESIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">65</text>
        </g>

        <!-- Derecha tercer fila -->

        <g id="P71_id{{$riwayatPasien->id}}" transform="translate(210,80)">
          <polygon points="0,0 	20,0 	15,10 	5,10" fill="white" stroke="navy" stroke-width="0.5" id="LINGUAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="5,10 	15,10 	20,20 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="LABIAL/BUKAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="15,10 	20,0 	20,20" fill="white" stroke="navy" stroke-width="0.5" id="DISTAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	5,10 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="MESIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">71</text>
        </g>
        <g id="P72_id{{$riwayatPasien->id}}" transform="translate(235,80)">
          <polygon points="0,0 	20,0 	15,10 	5,10" fill="white" stroke="navy" stroke-width="0.5" id="LINGUAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="5,10 	15,10 	20,20 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="LABIAL/BUKAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="15,10 	20,0 	20,20" fill="white" stroke="navy" stroke-width="0.5" id="DISTAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	5,10 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="MESIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">72</text>
        </g>
        <g id="P73_id{{$riwayatPasien->id}}" transform="translate(260,80)">
          <polygon points="0,0 	20,0 	15,10 	5,10" fill="white" stroke="navy" stroke-width="0.5" id="LINGUAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="5,10 	15,10 	20,20 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="LABIAL/BUKAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="15,10 	20,0 	20,20" fill="white" stroke="navy" stroke-width="0.5" id="DISTAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	5,10 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="MESIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">73</text>
        </g>
        <g id="P74_id{{$riwayatPasien->id}}" transform="translate(285,80)">
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="0.5" id="OKLUSAL/INSISAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="0.5" id="LINGUAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="LABIAL/BUKAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="0.5" id="DISTAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="MESIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">74</text>
        </g>
        <g id="P75_id{{$riwayatPasien->id}}" transform="translate(310,80)">
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="0.5" id="OKLUSAL/INSISAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="0.5" id="LINGUAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="LABIAL/BUKAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="0.5" id="DISTAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="MESIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">75</text>
        </g>

        <!-- Derecha cuarta fila -->

        <g id="P31_id{{$riwayatPasien->id}}" transform="translate(210,120)">
          <polygon points="0,0 	20,0 	15,10 	5,10" fill="white" stroke="navy" stroke-width="0.5" id="LINGUAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="5,10 	15,10 	20,20 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="LABIAL/BUKAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="15,10 	20,0 	20,20" fill="white" stroke="navy" stroke-width="0.5" id="DISTAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	5,10 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="MESIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">31</text>
        </g>
        <g id="P32_id{{$riwayatPasien->id}}" transform="translate(235,120)">
          <polygon points="0,0 	20,0 	15,10 	5,10" fill="white" stroke="navy" stroke-width="0.5" id="LINGUAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="5,10 	15,10 	20,20 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="LABIAL/BUKAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="15,10 	20,0 	20,20" fill="white" stroke="navy" stroke-width="0.5" id="DISTAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	5,10 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="MESIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" /><line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />

          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">32</text>
        </g>
        <g id="P33_id{{$riwayatPasien->id}}" transform="translate(260,120)">
          <polygon points="0,0 	20,0 	15,10 	5,10" fill="white" stroke="navy" stroke-width="0.5" id="LINGUAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="5,10 	15,10 	20,20 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="LABIAL/BUKAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="15,10 	20,0 	20,20" fill="white" stroke="navy" stroke-width="0.5" id="DISTAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	5,10 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="MESIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" /><line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />

          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">33</text>
        </g>
        <g id="P34_id{{$riwayatPasien->id}}" transform="translate(285,120)">
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="0.5" id="OKLUSAL/INSISAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="0.5" id="LINGUAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="LABIAL/BUKAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="0.5" id="DISTAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="MESIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" /><line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />

          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">34</text>
        </g>
        <g id="P35_id{{$riwayatPasien->id}}" transform="translate(310,120)">
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="0.5" id="OKLUSAL/INSISAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="0.5" id="LINGUAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="LABIAL/BUKAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="0.5" id="DISTAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="MESIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">35</text>
        </g>
        <g id="P36_id{{$riwayatPasien->id}}" transform="translate(335,120)">
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="0.5" id="OKLUSAL/INSISAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="0.5" id="LINGUAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="LABIAL/BUKAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="0.5" id="DISTAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="MESIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">36</text>
        </g>
        <g id="P37_id{{$riwayatPasien->id}}" transform="translate(360,120)">
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="0.5" id="OKLUSAL/INSISAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="0.5" id="LINGUAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="LABIAL/BUKAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="0.5" id="DISTAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="MESIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">37</text>
        </g>
        <g id="P38_id{{$riwayatPasien->id}}" transform="translate(385,120)">
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="0.5" id="OKLUSAL/INSISAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="0.5" id="LINGUAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="LABIAL/BUKAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="0.5" id="DISTAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="0.5" id="MESIAL" opacity="1" onclick="ganti_id{{$riwayatPasien->id}}(this);"></polygon>
          <line id="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line id="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.1" style="font-size: 6pt;font-weight:normal">38</text>
        </g>
      </g>
    </svg>
  </div>
  </center>
</div style="margin-bottom: 20px;">
<div class="col-12">
  <div class="dropdown-divider"></div>
</div>

@php
  $selectDiagnosa   = '<select class="form-control" name="diagnosa_id[]" onchange="getDiagnosa(this)">';
    $selectDiagnosa .= '<option value="" selected>-- Pilih Diagnosa --</option>';
    foreach ($diagnosaList as $diagnosaList1) {
      $selectDiagnosa .= '<option value="' . $diagnosaList1->id . '">' . $diagnosaList1->diagnosa . '</option>';
    }
  $selectDiagnosa   .= '</select>';
@endphp

@if ($riwayatPasien->log_type != "Oral Screening")
  @php
    $selectTindakan   = '<select class="form-control" name="terapi_id[]" onchange="getTindakan(this)">';
      $selectTindakan .= '<option value="" selected>-- Pilih Terapi --</option>';
      foreach ($tindakanList as $tindakanList1) {
        $selectTindakan .= '<option value="' . $tindakanList1->id . '">' . $tindakanList1->tindakan . '</option>';
      }
    $selectTindakan   .= '</select>';
  @endphp
@else
  @php
    $selectTindakan   = '';
  @endphp
@endif

<div class="col-md-12">
  <div class="form-group">
    <div class="col-md-12">
      <!-- <input type="file"> -->
      <div class="table-responsive">
        <table id="tabel-data-{{$riwayatPasien->id}}" class="display table table-striped" width="100%">
          <thead>
            <th style="text-align: left; width: 200px;">Element - Lokasi</th>
            <th style="text-align: left;">Diagnosis</th>
            @if ($riwayatPasien->log_type != "Oral Screening")
              <th style="text-align: left;">Terapi</th>
            @endif
            <th style="text-align: center; width: 70px;">Action</th>
          </thead>
          <tbody>
            @foreach($dataOdontogram as $dataOdontogram1)
              <tr>
                <td style="text-align: left;">
                  <input type="hidden" name="posisi_gigi[]" value="{{ $dataOdontogram1->posisi_gigi }}">
                  {{ $dataOdontogram1->posisi_gigi }}
                </td>
                <td>
                  {{  $dataOdontogram1->kode_diagnosa . ' - ' . $dataOdontogram1->diagnosa }}
                  <input type="hidden" name="diagnosa_id[]" value="{{ $dataOdontogram1->diagnosa_id }}">
                  <input type="hidden" name="kode_diagnosa[]" value="{{ $dataOdontogram1->kode_diagnosa }}">
                  <input type="hidden" name="nama_diagnosa[]" value="{{ $dataOdontogram1->diagnosa }}">
                </td>
                @if ($riwayatPasien->log_type != "Oral Screening")
                  @if ($dataOdontogram1->tindakan_id != null)
                  <td>
                    <input type="hidden" name="terapi_id[]" value="{{ $dataOdontogram1->tindakan_id }}">
                    <input type="hidden" name="kode_terapi[]" value="{{ $dataOdontogram1->kode_tindakan }}">
                    <input type="hidden" name="nama_terapi[]" value="{{ $dataOdontogram1->tindakan }}">
                    <input type="hidden" name="simbol_terapi[]" value="{{ $dataOdontogram1->simbol_odontogram }}">
                    {{ $dataOdontogram1->kode_tindakan . ' - ' . $dataOdontogram1->tindakan }}
                  </td>
                  @else
                  <td>
                    {!! $selectTindakan !!}
                    <input type="hidden" name="kode_terapi[]" value="-"/>
                    <input type="hidden" name="nama_terapi[]" value="-"/>
                    <input type="hidden" name="simbol_terapi[]" value="-"/>
                  </td>
                  @endif
                @endif
                <td style="text-align: center;">
                  <button data-gigi="{{ $dataOdontogram1->posisi_gigi }}" type="button" class="btn btn-danger btn-xs btn-round" onclick="hapus_row_odontogram_id{{$riwayatPasien->id}}(this, 'tabel-data-{{$riwayatPasien->id}}');">
                    <i class="icon-trash"></i>
                  </button>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
    <div class="col-md-12 text-right" style="font-size: 10px; color: #c1c1c1;">
      Odontogram V1
    </div>
  </div>
</div>

<script type="text/javascript">
  $('polygon').click(function (evt) {
    var sector = $(evt.target);
    var strdebug = (sector.parent().attr('id')).substr(1,2) + ' - ' + sector.attr('id');
    addIntoTableOdontogram_id{{$riwayatPasien->id}}( {{ $riwayatPasien->id }}, strdebug );
  });

  function ganti_id{{$riwayatPasien->id}}(a){
    if ($(a).attr('fill') != 'red'){
      $(a).attr('fill', 'red');
    } else {
      $(a).attr('fill', 'white');
    }
  }



  function addIntoTableOdontogram_id{{$riwayatPasien->id}}(riwayatId, nomorGigi) {
    var rows        = document.getElementById("tabel-data-{{$riwayatPasien->id}}").rows.length;
    var ketemu      = 0;
    var removeIndex = 0;

    for (i = 1; i < rows; i++) {
      if (nomorGigi==document.getElementById("tabel-data-{{$riwayatPasien->id}}").rows[i].cells[0].getElementsByTagName("input")[0].value){
        ketemu++;
        removeIndex = i;
      }
    }

    if (ketemu==0) {
      var action  =   "hapus_row_odontogram_id{{$riwayatPasien->id}}(this, 'tabel-data-" + riwayatId + "')";
      var tambah 	=   '<tr>' +
                        '<td style="text-align: left;">' +
                          '<input type="hidden" name="posisi_gigi[]" value="' + nomorGigi + '">' + nomorGigi +
                        '</td>' +
                        '<td>' +
                          '{!! $selectDiagnosa !!}'+
                          '<input type="hidden" name="kode_diagnosa[]" value="-"/>' +
                          '<input type="hidden" name="nama_diagnosa[]" value="-"/>' +
                        '</td>'+
                        '<td>'+
                          '{!! $selectTindakan !!}'+
                          '<input type="hidden" name="kode_terapi[]" value="-"/>' +
                          '<input type="hidden" name="nama_terapi[]" value="-"/>' +
                          '<input type="hidden" name="simbol_terapi[]" value="-"/>' +
                        '</td>'+
                        '<td style="text-align: center;">'+
                          '<button data-gigi="' + nomorGigi + '" type="button" class="btn btn-danger btn-xs btn-round" onclick="' + action +';">' +
                            '<i class="icon-trash"></i>'+
                          '</button>'+
                        '</td>'+
                      '</tr>';
      $('#tabel-data-' + riwayatId).append(tambah);
    } else {
      document.getElementById("tabel-data-{{$riwayatPasien->id}}").deleteRow(removeIndex);
    }
  }

  function hapus_row_odontogram_id{{$riwayatPasien->id}}(r, tableNameId) {
    var i           = r.parentNode.parentNode.rowIndex;
    var lenOfText   = ($(r).attr('data-gigi')).length;
    nomorGigi       = 'P' + ($(r).attr('data-gigi')).substr(0,2) + '_id{{$riwayatPasien->id}}';
    sisiGigi        = ($(r).attr('data-gigi')).substr(5, lenOfText-4);
    parent          = document.getElementById(nomorGigi);
    children        = parent.querySelectorAll('polygon');
    for (let index = 0; index < children.length; index++) {
      if (children[index].id==sisiGigi){
        children[index].attributes['fill'].nodeValue='white';
      }
    }
    document.getElementById(tableNameId).deleteRow(i);
  };

  function tag_odontogram_id{{$riwayatPasien->id}}(posisiGigi) {
    var lenOfText   = (posisiGigi).length;
    nomorGigi       = 'P' + (posisiGigi).substr(0,2) + '_id{{$riwayatPasien->id}}';
    sisiGigi        = (posisiGigi).substr(5, lenOfText-4);
    parent          = document.getElementById(nomorGigi);
    children        = parent.querySelectorAll('polygon');
    for (let index = 0; index < children.length; index++) {
      if (children[index].id==sisiGigi){
        children[index].attributes['fill'].nodeValue='red';
      }
    }
  };

  function tag_odontogram_id_terapi{{$riwayatPasien->id}}(posisiGigi) {
    var lenOfText   = (posisiGigi).length;
    nomorGigi       = 'P' + (posisiGigi).substr(0,2) + '_id{{$riwayatPasien->id}}';
    sisiGigi        = (posisiGigi).substr(5, lenOfText-4);
    parent          = document.getElementById(nomorGigi);
    children        = parent.querySelectorAll('polygon');
    for (let index = 0; index < children.length; index++) {
      if (children[index].id==sisiGigi){
        children[index].attributes['fill'].nodeValue='#8d9498';
      }
    }
  };

  function tag_odontogram_id_cabut{{$riwayatPasien->id}}(posisiGigi) {
    var lenOfText   = (posisiGigi).length;
    nomorGigi       = 'P' + (posisiGigi).substr(0,2) + '_id{{$riwayatPasien->id}}';
    sisiGigi        = (posisiGigi).substr(5, lenOfText-4);
    parent          = document.getElementById(nomorGigi);
    children        = parent.querySelectorAll('line');
    for (let index = 0; index < children.length; index++) {
      if (children[index].id=='CABUT1'){
        children[index].attributes['style'].nodeValue='stroke:rgb(0,0,0); stroke-width:3; display: block;';
      }
      if (children[index].id=='CABUT2'){
        children[index].attributes['style'].nodeValue='stroke:rgb(0,0,0); stroke-width:3; display: block;';
      }
    }
  };

  function convertSvgToImage() {
    var canvas = document.getElementById("mycanvas");
    var img    = canvas.toDataURL("image/png");
  }

  function getDiagnosa(a) {
    var parent = a.parentNode;
    $.ajax({
      type: "ajax",
      method: 'GET',
      url: "{{ url('getDiagnosaDetail') }}/" + $(a).val(),
      success: function(response) {
        parent.getElementsByTagName("input")[0].value = response.kode_diagnosa;
        parent.getElementsByTagName("input")[1].value = response.diagnosa;
      },
      error: function() {
      }
    });
  };

  function getTindakan(a) {
    var parent = a.parentNode;
    $.ajax({
      type: "ajax",
      method: 'GET',
      url: "{{ url('getTindakanDetail') }}/" + $(a).val(),
      success: function(response) {
        parent.getElementsByTagName("input")[0].value = response.kode_tindakan;
        parent.getElementsByTagName("input")[1].value = response.tindakan;
        parent.getElementsByTagName("input")[2].value = response.simbol_odontogram;
      },
      error: function() {
      }
    });
  };

  @foreach($dataOdontogram as $dataOdontogram2)
    @if (!empty($dataOdontogram2->tindakan_id))
      @if($dataOdontogram2->tindakan != null)
        @if ($dataOdontogram2->simbol_odontogram=='Cabut')
          tag_odontogram_id_cabut{{$riwayatPasien->id}}('{{ $dataOdontogram2->posisi_gigi }}');
        @else
          tag_odontogram_id_terapi{{$riwayatPasien->id}}('{{ $dataOdontogram2->posisi_gigi }}');
        @endif
      @endif
    @else
      tag_odontogram_id{{$riwayatPasien->id}}('{{ $dataOdontogram2->posisi_gigi }}');
    @endif
  @endforeach

</script>
