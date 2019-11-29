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
      <!-- <text x="27" y="35" class="track" stroke="blue">1</text> -->
      <!-- <polygon class="track round" points="25,20 20,25 20,35 25,40 35,40 35,40 40,35 40,25 35,20" fill-opacity="0.4"></polygon> -->

      <text x="45" y="185" class="track" stroke="blue">1</text>
      <text x="105" y="185" class="track" stroke="blue">2</text>
      <text x="385" y="185" class="track" stroke="blue">3</text>
      <text x="330" y="185" class="track" stroke="blue">4</text>
      <text x="216" y="48" class="track" stroke="blue">5</text>
      <text x="510" y="363" class="track" stroke="blue">6</text>
      <text x="163" y="93" class="track" stroke="blue">7</text>
      <text x="216" y="65" class="track" stroke="blue">8</text>
      <text x="265" y="95" class="track" stroke="blue">9</text>
      <text x="450" y="320" class="track" stroke="blue">10</text>
      <text x="508" y="345" class="track" stroke="blue">11</text>
      <text x="568" y="325" class="track" stroke="blue">12</text>
      <text x="164" y="122" class="track" stroke="blue">13</text>
      <text x="196" y="80" class="track" stroke="blue">14</text>
      <text x="265" y="129" class="track" stroke="blue">15</text>
      <text x="446" y="290" class="track" stroke="blue">16</text>
      <text x="494" y="325" class="track" stroke="blue">17</text>
      <text x="567" y="290" class="track" stroke="blue">18</text>
      <text x="177" y="155" class="track" stroke="blue">19</text>
      <text x="212" y="96" class="track" stroke="blue">20</text>
      <text x="249" y="155" class="track" stroke="blue">21</text>
      <text x="458" y="264" class="track" stroke="blue">22</text>
      <text x="525" y="308" class="track" stroke="blue">23</text>
      <text x="560" y="264" class="track" stroke="blue">24</text>
      <text x="480" y="277" class="track" stroke="blue">25</text>
      <text x="508" y="290" class="track" stroke="blue">26</text>
      <text x="535" y="277" class="track" stroke="blue">27</text>
      <text x="495" y="200" class="track" stroke="blue">28</text>
      <text x="525" y="200" class="track" stroke="blue">29</text>
      <text x="470" y="175" class="track" stroke="blue">30</text>
      <text x="547" y="175" class="track" stroke="blue">31</text>
      <text x="508" y="128" class="track" stroke="blue">32</text>
        <!-- Untuk 30, 31, 32 view berbeda -->
        <text x="173" y="329" class="track" stroke="blue">30</text>
        <text x="254" y="329" class="track" stroke="blue">31</text>
        <text x="213" y="373" class="track" stroke="blue">32</text>
        <!-- Untuk 30, 31, 32 view berbeda -->
      <text x="195" y="300" class="track" stroke="blue">33</text>
      <text x="225" y="300" class="track" stroke="blue">34</text>
      <text x="212" y="240" class="track" stroke="blue">35</text>
      <text x="195" y="125" class="track" stroke="blue">36</text>
      <text x="225" y="125" class="track" stroke="blue">37</text>
      <text x="195" y="175" class="track" stroke="blue">38</text>
      <text x="225" y="175" class="track" stroke="blue">39</text>
      <text x="160" y="210" class="track" stroke="blue">40</text>
      <text x="265" y="210" class="track" stroke="blue">41</text>
      <text x="214" y="26" class="track" stroke="blue">42</text>
      <text x="507" y="385" class="track" stroke="blue">43</text>
    </svg>
  </div>
  </center>
</div style="margin-bottom: 20px;">

<script type="text/javascript">
  $('.track').click(function (obj) {
    var sector = $(obj.target);
    if (sector.attr('stroke') == 'red') {
      sector.attr('stroke', 'blue');
    } else {
      sector.attr('stroke', 'red');
    }
  });
</script>