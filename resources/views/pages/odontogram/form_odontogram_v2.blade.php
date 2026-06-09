<div class="col-md-12">
  <strong>Odontogram</strong>
  <hr>
  <center>
  <div id="odontogram_{{ $name }}" style="width: 610px; height: 230px;">
    <svg version="1.1" id="svg_{{ $name }}" height="100%" width="100%" xmlns="http://www.w3.org/2000/svg">
      <g transform="scale(1.5)" id="gmain">
        <polygon points="0,74 410,74" fill="white" stroke="navy" stroke-width="1" opacity="1"></polygon>
        <polygon points="203,0 203,150" fill="white" stroke="navy" stroke-width="1" opacity="1"></polygon>
        <g data-tooth="P18">
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="1" data-surface="BUKAL/LABIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="PALATAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="1" data-surface="MESIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="DISTAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="1" data-surface="OKLUSAL/INSISAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.5" style="font-size: 6pt;font-weight:normal">18</text>
        </g>
        <g data-tooth="P17" transform="translate(25,0)">
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="1" data-surface="OKLUSAL/INSISAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="1" data-surface="BUKAL/LABIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="PALATAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="1" data-surface="MESIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="DISTAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.5" style="font-size: 6pt;font-weight:normal">17</text>
        </g>
        <g data-tooth="P16" transform="translate(50,0)">
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="1" data-surface="OKLUSAL/INSISAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="1" data-surface="BUKAL/LABIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="PALATAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="1" data-surface="MESIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="DISTAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.5" style="font-size: 6pt;font-weight:normal">16</text>
        </g>
        <g data-tooth="P15" transform="translate(75,0)">
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="1" data-surface="OKLUSAL/INSISAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="1" data-surface="BUKAL/LABIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="PALATAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="1" data-surface="MESIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="DISTAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.5" style="font-size: 6pt;font-weight:normal">15</text>
        </g>
        <g data-tooth="P14" transform="translate(100,0)">
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="1" data-surface="OKLUSAL/INSISAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="1" data-surface="BUKAL/LABIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="PALATAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="1" data-surface="MESIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="DISTAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.5" style="font-size: 6pt;font-weight:normal">14</text>
        </g>
        <g data-tooth="P13" transform="translate(125,0)">
          <polygon points="0,0 	20,0 	15,10 	5,10" fill="white" stroke="navy" stroke-width="1" data-surface="BUKAL/LABIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="5,10 	15,10 	20,20 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="PALATAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="15,10 	20,0 	20,20" fill="white" stroke="navy" stroke-width="1" data-surface="MESIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	5,10 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="DISTAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.5" style="font-size: 6pt;font-weight:normal">13</text>
        </g>
        <g data-tooth="P12" transform="translate(150,0)">
          <polygon points="0,0 	20,0 	15,10 	5,10" fill="white" stroke="navy" stroke-width="1" data-surface="BUKAL/LABIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="5,10 	15,10 	20,20 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="PALATAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="15,10 	20,0 	20,20" fill="white" stroke="navy" stroke-width="1" data-surface="MESIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	5,10 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="DISTAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.5" style="font-size: 6pt;font-weight:normal">12</text>
        </g>
        <g data-tooth="P11" transform="translate(175,0)">
          <polygon points="0,0 	20,0 	15,10 	5,10" fill="white" stroke="navy" stroke-width="1" data-surface="BUKAL/LABIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="5,10 	15,10 	20,20 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="PALATAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="15,10 	20,0 	20,20" fill="white" stroke="navy" stroke-width="1" data-surface="MESIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	5,10 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="DISTAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.5" style="font-size: 6pt;font-weight:normal">11</text>
        </g>

        <!-- Izquierda segunda fila -->

        <g data-tooth="P55" transform="translate(75,40)">
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="1" data-surface="OKLUSAL/INSISAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="1" data-surface="BUKAL/LABIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="PALATAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="1" data-surface="MESIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="DISTAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.5" style="font-size: 6pt;font-weight:normal">55</text>
        </g>
        <g data-tooth="P54" transform="translate(100,40)">
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="1" data-surface="OKLUSAL/INSISAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="1" data-surface="BUKAL/LABIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="PALATAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="1" data-surface="MESIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="DISTAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.5" style="font-size: 6pt;font-weight:normal">54</text>
        </g>
        <g data-tooth="P53" transform="translate(125,40)">
          <polygon points="0,0 	20,0 	15,10 	5,10" fill="white" stroke="navy" stroke-width="1" data-surface="BUKAL/LABIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="5,10 	15,10 	20,20 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="PALATAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="15,10 	20,0 	20,20" fill="white" stroke="navy" stroke-width="1" data-surface="MESIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	5,10 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="DISTAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.5" style="font-size: 6pt;font-weight:normal">53</text>
        </g>
        <g data-tooth="P52" transform="translate(150,40)">
          <polygon points="0,0 	20,0 	15,10 	5,10" fill="white" stroke="navy" stroke-width="1" data-surface="BUKAL/LABIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="5,10 	15,10 	20,20 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="PALATAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="15,10 	20,0 	20,20" fill="white" stroke="navy" stroke-width="1" data-surface="MESIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	5,10 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="DISTAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.5" style="font-size: 6pt;font-weight:normal">52</text>
        </g>
        <g data-tooth="P51" transform="translate(175,40)">
          <polygon points="0,0 	20,0 	15,10 	5,10" fill="white" stroke="navy" stroke-width="1" data-surface="BUKAL/LABIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="5,10 	15,10 	20,20 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="PALATAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="15,10 	20,0 	20,20" fill="white" stroke="navy" stroke-width="1" data-surface="MESIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	5,10 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="DISTAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.5" style="font-size: 6pt;font-weight:normal">51</text>
        </g>

        <!-- Izquierda tercer fila -->

        <g data-tooth="P85" transform="translate(75,80)">
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="1" data-surface="OKLUSAL/INSISAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="1" data-surface="LINGUAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="LABIAL/BUKAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="1" data-surface="MESIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="DISTAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.5" style="font-size: 6pt;font-weight:normal">85</text>
        </g>
        <g data-tooth="P84" transform="translate(100,80)">
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="1" data-surface="OKLUSAL/INSISAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="1" data-surface="LINGUAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="LABIAL/BUKAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="1" data-surface="MESIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="DISTAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.5" style="font-size: 6pt;font-weight:normal">84</text>
        </g>
        <g data-tooth="P83" transform="translate(125,80)">
          <polygon points="0,0 	20,0 	15,10 	5,10" fill="white" stroke="navy" stroke-width="1" data-surface="LINGUAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="5,10 	15,10 	20,20 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="LABIAL/BUKAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="15,10 	20,0 	20,20" fill="white" stroke="navy" stroke-width="1" data-surface="MESIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	5,10 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="DISTAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.5" style="font-size: 6pt;font-weight:normal">83</text>
        </g>
        <g data-tooth="P82" transform="translate(150,80)">
          <polygon points="0,0 	20,0 	15,10 	5,10" fill="white" stroke="navy" stroke-width="1" data-surface="LINGUAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="5,10 	15,10 	20,20 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="LABIAL/BUKAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="15,10 	20,0 	20,20" fill="white" stroke="navy" stroke-width="1" data-surface="MESIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	5,10 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="DISTAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.5" style="font-size: 6pt;font-weight:normal">82</text>
        </g>
        <g data-tooth="P81" transform="translate(175,80)">
          <polygon points="0,0 	20,0 	15,10 	5,10" fill="white" stroke="navy" stroke-width="1" data-surface="LINGUAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="5,10 	15,10 	20,20 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="LABIAL/BUKAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="15,10 	20,0 	20,20" fill="white" stroke="navy" stroke-width="1" data-surface="MESIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	5,10 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="DISTAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.5" style="font-size: 6pt;font-weight:normal">81</text>
        </g>

        <!-- Izquierda cuarta fila -->

        <g data-tooth="P48" transform="translate(0,120)">
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="1" data-surface="OKLUSAL/INSISAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="1" data-surface="LINGUAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="LABIAL/BUKAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="1" data-surface="MESIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="DISTAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.5" style="font-size: 6pt;font-weight:normal">48</text>
        </g>
        <g data-tooth="P47" transform="translate(25,120)">
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="1" data-surface="OKLUSAL/INSISAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="1" data-surface="LINGUAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="LABIAL/BUKAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="1" data-surface="MESIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="DISTAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.5" style="font-size: 6pt;font-weight:normal">47</text>
        </g>
        <g data-tooth="P46" transform="translate(50,120)">
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="1" data-surface="OKLUSAL/INSISAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="1" data-surface="LINGUAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="LABIAL/BUKAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="1" data-surface="MESIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="DISTAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.5" style="font-size: 6pt;font-weight:normal">46</text>
        </g>
        <g data-tooth="P45" transform="translate(75,120)">
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="1" data-surface="OKLUSAL/INSISAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="1" data-surface="LINGUAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="LABIAL/BUKAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="1" data-surface="MESIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="DISTAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.5" style="font-size: 6pt;font-weight:normal">45</text>
        </g>
        <g data-tooth="P44" transform="translate(100,120)">
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="1" data-surface="OKLUSAL/INSISAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="1" data-surface="LINGUAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="LABIAL/BUKAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="1" data-surface="MESIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="DISTAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.5" style="font-size: 6pt;font-weight:normal">44</text>
        </g>
        <g data-tooth="P43" transform="translate(125,120)">
          <polygon points="0,0 	20,0 	15,10 	5,10" fill="white" stroke="navy" stroke-width="1" data-surface="LINGUAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="5,10 	15,10 	20,20 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="LABIAL/BUKAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="15,10 	20,0 	20,20" fill="white" stroke="navy" stroke-width="1" data-surface="MESIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	5,10 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="DISTAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.5" style="font-size: 6pt;font-weight:normal">43</text>
        </g>
        <g data-tooth="P42" transform="translate(150,120)">
          <polygon points="0,0 	20,0 	15,10 	5,10" fill="white" stroke="navy" stroke-width="1" data-surface="LINGUAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="5,10 	15,10 	20,20 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="LABIAL/BUKAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="15,10 	20,0 	20,20" fill="white" stroke="navy" stroke-width="1" data-surface="MESIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	5,10 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="DISTAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.5" style="font-size: 6pt;font-weight:normal">42</text>
        </g>
        <g data-tooth="P41" transform="translate(175,120)">
          <polygon points="0,0 	20,0 	15,10 	5,10" fill="white" stroke="navy" stroke-width="1" data-surface="LINGUAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="5,10 	15,10 	20,20 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="LABIAL/BUKAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="15,10 	20,0 	20,20" fill="white" stroke="navy" stroke-width="1" data-surface="MESIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	5,10 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="DISTAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.5" style="font-size: 6pt;font-weight:normal">41</text>
        </g>

        <!-- Derecha primer fila -->

        <g data-tooth="P21" transform="translate(210,0)">
          <polygon points="0,0 	20,0 	15,10 	5,10" fill="white" stroke="navy" stroke-width="1" data-surface="BUKAL/LABIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="5,10 	15,10 	20,20 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="PALATAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="15,10 	20,0 	20,20" fill="white" stroke="navy" stroke-width="1" data-surface="DISTAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	5,10 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="MESIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.5" style="font-size: 6pt;font-weight:normal">21</text>
        </g>
        <g data-tooth="P22" transform="translate(235,0)">
          <polygon points="0,0 	20,0 	15,10 	5,10" fill="white" stroke="navy" stroke-width="1" data-surface="BUKAL/LABIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="5,10 	15,10 	20,20 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="PALATAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="15,10 	20,0 	20,20" fill="white" stroke="navy" stroke-width="1" data-surface="DISTAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	5,10 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="MESIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.5" style="font-size: 6pt;font-weight:normal">22</text>
        </g>
        <g data-tooth="P23" transform="translate(260,0)">
          <polygon points="0,0 	20,0 	15,10 	5,10" fill="white" stroke="navy" stroke-width="1" data-surface="BUKAL/LABIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="5,10 	15,10 	20,20 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="PALATAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="15,10 	20,0 	20,20" fill="white" stroke="navy" stroke-width="1" data-surface="DISTAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	5,10 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="MESIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.5" style="font-size: 6pt;font-weight:normal">23</text>
        </g>
        <g data-tooth="P24" transform="translate(285,0)">
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="1" data-surface="OKLUSAL/INSISAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="1" data-surface="BUKAL/LABIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="PALATAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="1" data-surface="DISTAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="MESIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.5" style="font-size: 6pt;font-weight:normal">24</text>
        </g>
        <g data-tooth="P25" transform="translate(310,0)">
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="1" data-surface="OKLUSAL/INSISAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="1" data-surface="BUKAL/LABIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="PALATAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="1" data-surface="DISTAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="MESIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.5" style="font-size: 6pt;font-weight:normal">25</text>
        </g>
        <g data-tooth="P26" transform="translate(335,0)">
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="1" data-surface="OKLUSAL/INSISAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="1" data-surface="BUKAL/LABIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="PALATAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="1" data-surface="DISTAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="MESIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.5" style="font-size: 6pt;font-weight:normal">26</text>
        </g>
        <g data-tooth="P27" transform="translate(360,0)">
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="1" data-surface="OKLUSAL/INSISAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="1" data-surface="BUKAL/LABIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="PALATAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="1" data-surface="DISTAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="MESIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.5" style="font-size: 6pt;font-weight:normal">27</text>
        </g>
        <g data-tooth="P28" transform="translate(385,0)">
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="1" data-surface="OKLUSAL/INSISAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="1" data-surface="BUKAL/LABIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="PALATAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="1" data-surface="DISTAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="MESIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.5" style="font-size: 6pt;font-weight:normal">28</text>
        </g>

        <!-- Derecha segunda fila -->

        <g data-tooth="P61" transform="translate(210,40)">
          <polygon points="0,0 	20,0 	15,10 	5,10" fill="white" stroke="navy" stroke-width="1" data-surface="BUKAL/LABIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="5,10 	15,10 	20,20 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="PALATAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="15,10 	20,0 	20,20" fill="white" stroke="navy" stroke-width="1" data-surface="DISTAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	5,10 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="MESIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.5" style="font-size: 6pt;font-weight:normal">61</text>
        </g>
        <g data-tooth="P62" transform="translate(235,40)">
          <polygon points="0,0 	20,0 	15,10 	5,10" fill="white" stroke="navy" stroke-width="1" data-surface="BUKAL/LABIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="5,10 	15,10 	20,20 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="PALATAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="15,10 	20,0 	20,20" fill="white" stroke="navy" stroke-width="1" data-surface="DISTAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	5,10 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="MESIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.5" style="font-size: 6pt;font-weight:normal">62</text>
        </g>
        <g data-tooth="P63" transform="translate(260,40)">
          <polygon points="0,0 	20,0 	15,10 	5,10" fill="white" stroke="navy" stroke-width="1" data-surface="BUKAL/LABIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="5,10 	15,10 	20,20 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="PALATAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="15,10 	20,0 	20,20" fill="white" stroke="navy" stroke-width="1" data-surface="DISTAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	5,10 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="MESIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.5" style="font-size: 6pt;font-weight:normal">63</text>
        </g>
        <g data-tooth="P64" transform="translate(285,40)">
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="1" data-surface="OKLUSAL/INSISAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="1" data-surface="BUKAL/LABIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="PALATAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="1" data-surface="DISTAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="MESIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.5" style="font-size: 6pt;font-weight:normal">64</text>
        </g>
        <g data-tooth="P65" transform="translate(310,40)">
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="1" data-surface="OKLUSAL/INSISAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="1" data-surface="BUKAL/LABIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="PALATAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="1" data-surface="DISTAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="MESIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.5" style="font-size: 6pt;font-weight:normal">65</text>
        </g>

        <!-- Derecha tercer fila -->

        <g data-tooth="P71" transform="translate(210,80)">
          <polygon points="0,0 	20,0 	15,10 	5,10" fill="white" stroke="navy" stroke-width="1" data-surface="LINGUAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="5,10 	15,10 	20,20 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="LABIAL/BUKAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="15,10 	20,0 	20,20" fill="white" stroke="navy" stroke-width="1" data-surface="DISTAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	5,10 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="MESIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.5" style="font-size: 6pt;font-weight:normal">71</text>
        </g>
        <g data-tooth="P72" transform="translate(235,80)">
          <polygon points="0,0 	20,0 	15,10 	5,10" fill="white" stroke="navy" stroke-width="1" data-surface="LINGUAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="5,10 	15,10 	20,20 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="LABIAL/BUKAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="15,10 	20,0 	20,20" fill="white" stroke="navy" stroke-width="1" data-surface="DISTAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	5,10 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="MESIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.5" style="font-size: 6pt;font-weight:normal">72</text>
        </g>
        <g data-tooth="P73" transform="translate(260,80)">
          <polygon points="0,0 	20,0 	15,10 	5,10" fill="white" stroke="navy" stroke-width="1" data-surface="LINGUAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="5,10 	15,10 	20,20 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="LABIAL/BUKAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="15,10 	20,0 	20,20" fill="white" stroke="navy" stroke-width="1" data-surface="DISTAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	5,10 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="MESIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.5" style="font-size: 6pt;font-weight:normal">73</text>
        </g>
        <g data-tooth="P74" transform="translate(285,80)">
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="1" data-surface="OKLUSAL/INSISAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="1" data-surface="LINGUAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="LABIAL/BUKAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="1" data-surface="DISTAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="MESIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.5" style="font-size: 6pt;font-weight:normal">74</text>
        </g>
        <g data-tooth="P75" transform="translate(310,80)">
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="1" data-surface="OKLUSAL/INSISAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="1" data-surface="LINGUAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="LABIAL/BUKAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="1" data-surface="DISTAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="MESIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.5" style="font-size: 6pt;font-weight:normal">75</text>
        </g>

        <!-- Derecha cuarta fila -->

        <g data-tooth="P31" transform="translate(210,120)">
          <polygon points="0,0 	20,0 	15,10 	5,10" fill="white" stroke="navy" stroke-width="1" data-surface="LINGUAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="5,10 	15,10 	20,20 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="LABIAL/BUKAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="15,10 	20,0 	20,20" fill="white" stroke="navy" stroke-width="1" data-surface="DISTAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	5,10 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="MESIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.5" style="font-size: 6pt;font-weight:normal">31</text>
        </g>
        <g data-tooth="P32" transform="translate(235,120)">
          <polygon points="0,0 	20,0 	15,10 	5,10" fill="white" stroke="navy" stroke-width="1" data-surface="LINGUAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="5,10 	15,10 	20,20 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="LABIAL/BUKAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="15,10 	20,0 	20,20" fill="white" stroke="navy" stroke-width="1" data-surface="DISTAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	5,10 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="MESIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" /><line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />

          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.5" style="font-size: 6pt;font-weight:normal">32</text>
        </g>
        <g data-tooth="P33" transform="translate(260,120)">
          <polygon points="0,0 	20,0 	15,10 	5,10" fill="white" stroke="navy" stroke-width="1" data-surface="LINGUAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="5,10 	15,10 	20,20 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="LABIAL/BUKAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="15,10 	20,0 	20,20" fill="white" stroke="navy" stroke-width="1" data-surface="DISTAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	5,10 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="MESIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" /><line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />

          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.5" style="font-size: 6pt;font-weight:normal">33</text>
        </g>
        <g data-tooth="P34" transform="translate(285,120)">
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="1" data-surface="OKLUSAL/INSISAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="1" data-surface="LINGUAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="LABIAL/BUKAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="1" data-surface="DISTAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="MESIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" /><line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />

          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.5" style="font-size: 6pt;font-weight:normal">34</text>
        </g>
        <g data-tooth="P35" transform="translate(310,120)">
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="1" data-surface="OKLUSAL/INSISAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="1" data-surface="LINGUAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="LABIAL/BUKAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="1" data-surface="DISTAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="MESIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.5" style="font-size: 6pt;font-weight:normal">35</text>
        </g>
        <g data-tooth="P36" transform="translate(335,120)">
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="1" data-surface="OKLUSAL/INSISAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="1" data-surface="LINGUAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="LABIAL/BUKAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="1" data-surface="DISTAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="MESIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.5" style="font-size: 6pt;font-weight:normal">36</text>
        </g>
        <g data-tooth="P37" transform="translate(360,120)">
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="1" data-surface="OKLUSAL/INSISAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="1" data-surface="LINGUAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="LABIAL/BUKAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="1" data-surface="DISTAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="MESIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.5" style="font-size: 6pt;font-weight:normal">37</text>
        </g>
        <g data-tooth="P38" transform="translate(385,120)">
          <polygon points="5,5 	15,5 	15,15 	5,15" fill="white" stroke="navy" stroke-width="1" data-surface="OKLUSAL/INSISAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	20,0 	15,5 	5,5" fill="white" stroke="navy" stroke-width="1" data-surface="LINGUAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="5,15 	15,15 	20,20 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="LABIAL/BUKAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="15,5 	20,0 	20,20 	15,15" fill="white" stroke="navy" stroke-width="1" data-surface="DISTAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <polygon points="0,0 	5,5 	5,15 	0,20" fill="white" stroke="navy" stroke-width="1" data-surface="MESIAL" opacity="1" onclick="changeColorOdontogram(this, `{{ $name }}`);"></polygon>
          <line data-surface="CABUT1" x1="5" y1="0" x2="15" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <line data-surface="CABUT2" x1="15" y1="0" x2="5" y2="20" style="stroke:rgb(0,0,0); stroke-width:3; display: none;" />
          <text x="6" y="30" stroke="navy" fill="navy" stroke-width="0.5" style="font-size: 6pt;font-weight:normal">38</text>
        </g>
      </g>
    </svg>
  </div>
  <input type="hidden" id="odontogram_{{ $name }}_base64" name="odontogram_{{ $name }}_base64" value="{{ $data['odontogram_' . $name . '_base64'] ?? '' }}"/>
  </center>
</div style="margin-bottom: 20px;">
<div class="col-12">
  <div class="dropdown-divider"></div>
</div>

<div class="col-md-12">
  <div class="form-group">
    <div class="col-md-12">
      <!-- <input type="file"> -->
      <div class="table-responsive">
        <table id="table_{{ $name }}" class="display table table-striped" width="100%">
          <thead>
            <th style="text-align: left; width: 200px;">Element - Lokasi</th>
            <th style="text-align: left;">Diagnosis</th>
            @if (substr($riwayatPasien->tipe, 0, 14) != "Oral Screening")
              <th style="text-align: left;">Terapi</th>
            @endif
            <th style="text-align: center; width: 70px;">Action</th>
          </thead>
          <tbody>
            @if($dataOdontogram!=null)
              @foreach($dataOdontogram->odontogram_detail as $dataOdontogram1)
                <tr>
                  <td style="text-align: left; width: 30%;">
                    <input type="hidden" name="odontogram[{{ $name }}][posisi_gigi][]" value="{{ $dataOdontogram1->posisi_gigi }}">
                    {{ $dataOdontogram1->posisi_gigi }}
                  </td>
                  @if (substr($riwayatPasien->tipe, 0, 14) == "Oral Screening")
                    <td style="width: 60%;">
                      {{ $dataOdontogram1->diagnosa }}
                      <input type="hidden" name="odontogram[{{ $name }}][diagnosa_id][]" value="{{ $dataOdontogram1->diagnosa_id }}"/>
                      <input type="hidden" name="odontogram[{{ $name }}][kode_diagnosa][]" value="{{ $dataOdontogram1->kode_diagnosa }}"/>
                      <input type="hidden" name="odontogram[{{ $name }}][nama_diagnosa][]" value="{{ $dataOdontogram1->diagnosa }}"/>
                    </td>
                  @else
                    <td style="width: 30%;">
                      {{ $dataOdontogram1->diagnosa }}
                      <input type="hidden" name="odontogram[{{ $name }}][diagnosa_id][]" value="{{ $dataOdontogram1->diagnosa_id }}"/>
                      <input type="hidden" name="odontogram[{{ $name }}][kode_diagnosa][]" value="{{ $dataOdontogram1->kode_diagnosa }}"/>
                      <input type="hidden" name="odontogram[{{ $name }}][nama_diagnosa][]" value="{{ $dataOdontogram1->diagnosa }}"/>
                    </td>
                    <td style="width: 30%;">
                      @if ($dataOdontogram1->tindakan != null)
                        {{ $dataOdontogram1->tindakan }}
                        <input type="hidden" name="odontogram[{{ $name }}][terapi_id][]" value="{{ $dataOdontogram1->tindakan_id }}">
                        <input type="hidden" name="odontogram[{{ $name }}][kode_terapi][]" value="{{ $dataOdontogram1->kode_tindakan }}"/>
                        <input type="hidden" name="odontogram[{{ $name }}][nama_terapi][]" value="{{ $dataOdontogram1->tindakan }}"/>
                        <input type="hidden" name="odontogram[{{ $name }}][simbol_terapi][]" value="{{ $dataOdontogram1->simbol_odontogram }}"/>
                      @else
                        <select name="odontogram[{{ $name }}][terapi_id][]" class="form-control select2tindakan" style="width: 100%" required data-parsley-errors-messages-disabled>
                        </select>
                        <input type="hidden" name="odontogram[{{ $name }}][kode_terapi][]" value=""/>
                        <input type="hidden" name="odontogram[{{ $name }}][nama_terapi][]" value=""/>
                        <input type="hidden" name="odontogram[{{ $name }}][simbol_terapi][]" value=""/>
                      @endif
                    </td>
                  @endif
                  <td style="text-align: center; width: 10%;">
                    <button data-gigi="{{ $dataOdontogram1->posisi_gigi }}" type="button" class="btn btn-danger btn-xs btn-round" onclick="deleteRowTableOdontogram(this, `{{ $name }}`);">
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
    <div class="col-md-12 text-right" style="font-size: 10px; color: #c1c1c1;">
      Odontogram V2
    </div>
  </div>
</div>

<script src="{{ asset('js/pages/odontogram.js') }}" type="text/javascript"></script>

<script type="text/javascript">
  function convertSvgToImage() {
    var canvas = document.getElementById("mycanvas");
    var img    = canvas.toDataURL("image/png");
  }
</script>
@if($dataOdontogram!=null)
  @foreach($dataOdontogram->odontogram_detail as $dataOdontogram2)
    @if (!empty($dataOdontogram2->tindakan_id))
      @if ($dataOdontogram2->simbol_odontogram=='Cabut')
        <script>tagCabutOdontogram('{{ $dataOdontogram2->posisi_gigi }}', '{{ $dataOdontogram->form_id }}');</script>
      @else
        <script>tagTerapiOdontogram('{{ $dataOdontogram2->posisi_gigi }}', '{{ $dataOdontogram->form_id }}');</script>
      @endif
    @else
      <script>tagDiagnosaOdontogram('{{ $dataOdontogram2->posisi_gigi }}', '{{ $dataOdontogram->form_id }}');</script>
    @endif
  @endforeach

  {{-- Init Select2 untuk baris existing yang belum punya tindakan --}}
  <script>
    $(document).ready(function () {
      var tableId = '#table_{{ $name }}';
      $(tableId + ' .select2tindakan').select2({
        ajax: {
          url: '/select2/tindakan',
          dataType: 'json',
          type: 'GET',
          delay: 500,
          data: function (params) {
            return { q: params.term, page: params.page || 30 };
          },
          processResults: function (data) {
            return { results: data };
          },
          cache: true
        },
        placeholder: 'Pilih Terapi',
        minimumInputLength: 2,
        allowClear: true
      });

      $(tableId + ' .select2tindakan').on('select2:select', function (e) {
        var data = e.params.data;
        $(this).closest('td').find('input[name*="kode_terapi"]').val(data.kode_tindakan);
        $(this).closest('td').find('input[name*="nama_terapi"]').val(data.tindakan);
        $(this).closest('td').find('input[name*="simbol_terapi"]').val(data.simbol_odontogram);
      });
    });
  </script>
@endif



