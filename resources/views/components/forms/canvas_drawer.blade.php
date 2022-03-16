<div class="form-group form-inline form-check">
  <label class="col-md-4 col-form-label" style="text-align: left;">{{ $label }}</label>
  <div class="col-md-8">
    <img id="{{ $name . '_preview' }}" src="" style="border: 1px solid black; width: 100%; height: auto;">
    <br>
    <input type="hidden" id="{{ $name }}" name="{{ $name }}" value="{{ $value }}">
    <button type="button" class="btn btn-sm" style="border: solid 1px black; margin-top: 5px; font-weight: bold; background-color: white;" data-toggle="modal" data-target="#myModal">Edit Gambar</button>
  </div>
</div>

<div class="modal" id="myModal">
  <div class="modal-dialog" style="margin: 0px;">
      <div class="modal-content" style="width: 535px;">
          <div class="modal-body">
            <canvas id="can" class="drawer" width="{{ $width }}" height="{{ $height }}" style="border:2px solid;"></canvas>
            <div>Pilih Warna</div>
            <div class="form-inline">
              <div style="width:20px; height:20px; background:green; cursor: pointer; margin: 2px;" id="green" onclick="color(this)"></div>
              <div style="width:20px; height:20px; background:blue; cursor: pointer; margin: 2px;" id="blue" onclick="color(this)"></div>
              <div style="width:20px; height:20px; background:red; cursor: pointer; margin: 2px;" id="red" onclick="color(this)"></div>
              <div style="width:20px; height:20px; background:yellow; cursor: pointer; margin: 2px;" id="yellow" onclick="color(this)"></div>
              <div style="width:20px; height:20px; background:orange; cursor: pointer; margin: 2px;" id="orange" onclick="color(this)"></div>
              <div style="width:20px; height:20px; background:black; cursor: pointer; margin: 2px;" id="black" onclick="color(this)"></div>
            </div>
            <div>Hapus</div>
            <div style="width:20px;height:20px;background:white;border:2px solid; cursor: pointer; margin: 2px;" id="white" onclick="color(this)"></div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Batal</button>
            <button type="button" class="btn btn-warning pull-left" onclick="erase()">Bersihkan</button>
              <button type="button" class="btn btn-success" data-dismiss="modal" onclick="save()">Simpan</button>
          </div>
      </div>
  </div>
</div>


<script>
  var canvas, canvasDrawer, flag = false,
      prevX = 0,
      currX = 0,
      prevY = 0,
      currY = 0,
      dot_flag = false;

  var x = "black",
      y = 2;

  function init() {
    document.getElementById("{{ $name . '_preview' }}").src = '{{ $value }}';
      canvas = document.getElementById('can');
      canvasDrawer = canvas.getContext("2d");

      var img = new Image;

      img.src = "{{ asset('/images/orthodontik-lepasan.png') }}"
      img.onload = function () {
        canvasDrawer.drawImage(img, (canvas.width / 2) - (img.width / 2), 0, img.width, canvas.height);
      }

      w = canvas.width;
      h = canvas.height;

      canvas.addEventListener("mousemove", function (e) {
          findxy('move', e)
      }, false);
      canvas.addEventListener("mousedown", function (e) {
          findxy('down', e)
      }, false);
      canvas.addEventListener("mouseup", function (e) {
          findxy('up', e)
      }, false);
      canvas.addEventListener("mouseout", function (e) {
          findxy('out', e)
      }, false);
  }

  function color(obj) {
    switch (obj.id) {
      case "green":
        x = "green";
        break;
      case "blue":
        x = "blue";
        break;
      case "red":
        x = "red";
        break;
      case "yellow":
        x = "yellow";
        break;
      case "orange":
        x = "orange";
        break;
      case "black":
        x = "black";
        break;
      case "white":
        x = "white";
        break;
    }
    if (x == "white") y = 14;
    else y = 2;
  }

  function draw() {
      canvasDrawer.beginPath();
      canvasDrawer.moveTo(prevX, prevY);
      canvasDrawer.lineTo(currX, currY);
      canvasDrawer.strokeStyle = x;
      canvasDrawer.lineWidth = y;
      canvasDrawer.stroke();
      canvasDrawer.closePath();
      let titik = {
        'prevX' : prevX,
        'prevY' : prevY
      }
  }

  function erase() {
      init();
  }

  function save() {
    document.getElementById("{{ $name }}").style.border = "2px solid";
    var dataURL = canvas.toDataURL('image/png');
    document.getElementById("{{ $name . '_preview' }}").src = dataURL;
    console.log(dataURL);
    document.getElementById("{{ $name }}").style.display = "inline";

    document.getElementById('{{ $name }}').value = canvas.toDataURL('image/png');
  }

  function findxy(res, e) {
      if (res == 'down') {
          prevX = currX;
          prevY = currY;
          currX = e.clientX - canvas.offsetLeft;
          currY = e.clientY - canvas.offsetTop;

          flag = true;
          dot_flag = true;
          if (dot_flag) {
              canvasDrawer.beginPath();
              canvasDrawer.fillStyle = x;
              canvasDrawer.fillRect(currX, currY, 2, 2);
              canvasDrawer.closePath();
              dot_flag = false;
          }
      }
      if (res == 'up' || res == "out") {
          flag = false;
      }
      if (res == 'move') {
          if (flag) {
              prevX = currX;
              prevY = currY;
              currX = e.clientX - canvas.offsetLeft;
              currY = e.clientY - canvas.offsetTop;
              draw();
          }
      }
  }

  function load( key, url ,callback ) {
      if(resource[key]) {
          callback( resource[key] );
          return ;
      }
      else {
          var img = new Image();
          img.onload = function() {
              resource[key] = img;
              callback( resource[key] );
          };
          resource[key] = false;
          img.src = url;
      }
  }

  init();
</script>
