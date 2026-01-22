function changeColorOdontogram(elementOdontogram, prefixName) {
  if (elementOdontogram.getAttribute("fill") != "red") {
    elementOdontogram.setAttribute("fill", "red");
  } else {
    elementOdontogram.setAttribute("fill", "white");
  }
  addRowIntoTableOdontogram(elementOdontogram.parentNode.getAttribute("data-tooth") + ' - ' + elementOdontogram.getAttribute("data-surface"), prefixName);
}

function addRowIntoTableOdontogram(nomorGigi, prefixName) {
  var tableNameId = 'table_' + prefixName;
  var rows        = document.getElementById(tableNameId).rows.length;
  var ketemu      = 0;
  var removeIndex = 0;

  for (i = 1; i < rows; i++) {
    if (nomorGigi==document.getElementById(tableNameId).rows[i].cells[0].getElementsByTagName("input")[0].value){
      ketemu++;
      removeIndex = i;
    }
  }

  if (ketemu==0) {
    var action  =  "deleteRowTableOdontogram(this, '" + prefixName + "')";
    var tambah 	=  '<tr>' +
                    '<td style="text-align: left;">' +
                      '<input type="hidden" name="odontogram[' + prefixName + '][posisi_gigi][]" value="' + nomorGigi + '">' + nomorGigi +
                    '</td>' +
                    '<td>' +
                      '<select name="odontogram[' + prefixName + '][diagnosa_id][]" class="form-control select2diagnosa" style="width: 100%" required data-parsley-errors-messages-disabled>' +
                      '</select>' +
                      '<input type="hidden" name="odontogram[' + prefixName + '][kode_diagnosa][]" value=""/>' +
                      '<input type="hidden" name="odontogram[' + prefixName + '][nama_diagnosa][]" value=""/>' +
                    '</td>' +
                    '<td>' +
                      '<select name="odontogram[' + prefixName + '][terapi_id][]" class="form-control select2tindakan" style="width: 100%" required data-parsley-errors-messages-disabled>' +
                      '</select>' +
                      '<input type="hidden" name="odontogram[' + prefixName + '][kode_terapi][]" value=""/>' +
                      '<input type="hidden" name="odontogram[' + prefixName + '][nama_terapi][]" value=""/>' +
                      '<input type="hidden" name="odontogram[' + prefixName + '][simbol_terapi][]" value=""/>' +
                    '</td>' +
                    '<td style="text-align: center;">' +
                      '<button data-gigi="' + nomorGigi + '" type="button" class="btn btn-danger btn-xs btn-round" onclick="' + action + ';">' +
                      '<i class="icon-trash"></i>' +
                      '</button>' +
                    '</td>' +
                  '</tr>';
      $('#' + tableNameId).append(tambah);

      $('.select2diagnosa').select2({
        ajax: {
          url: '/select2/diagnosa',
          dataType: 'json',
          type: 'GET',
          delay: 500,
          data: function (params) {
            return {
              q: params.term,
              page: params.page || 30
            };
          },
          processResults: function (data, params) {
            return {
              results: data
            }
          },
          cache: true
        },
        placeholder: "Pilih Diagnosa",
        minimumInputLength: 2,
        allowClear: true
      });

      $('.select2tindakan').select2({
        ajax: {
          url: '/select2/tindakan',
          dataType: 'json',
          type: 'GET',
          delay: 500,
          data: function (params) {
            return {
              q: params.term,
              page: params.page || 30
            };
          },
          processResults: function (data, params) {
            return {
              results: data
            }
          },
          cache: true
        },
        placeholder: "Pilih Terapi",
        minimumInputLength: 2,
        allowClear: true
      });

      $('.select2diagnosa').on('select2:select', function (e) {
        var data = e.params.data;
        $(this).closest('td').find('input[name*="kode_diagnosa"]').val(data.kode_diagnosa);
        $(this).closest('td').find('input[name*="nama_diagnosa"]').val(data.diagnosa);
      });

      $('.select2tindakan').on('select2:select', function (e) {
        var data = e.params.data;
        $(this).closest('td').find('input[name*="kode_terapi"]').val(data.kode_tindakan);
        $(this).closest('td').find('input[name*="nama_terapi"]').val(data.tindakan);
        $(this).closest('td').find('input[name*="simbol_terapi"]').val(data.simbol_odontogram);
      });
  } else {
    document.getElementById(tableNameId).deleteRow(removeIndex);
  }
  svgToBase64(prefixName);
}

function deleteRowTableOdontogram(r, prefixName) {
  var tableNameId = 'table_' + prefixName;
  var odontogramId = 'odontogram_' + prefixName;
  var i = r.parentNode.parentNode.rowIndex;
  var lenOfText = ($(r).attr('data-gigi')).length;
  var nomorGigi = ($(r).attr('data-gigi')).substr(0,3);
  var sisiGigi = ($(r).attr('data-gigi')).substr(5, lenOfText-4);
  var odontogramMain = document.getElementById(odontogramId);
  var parent = odontogramMain.querySelector(`[data-tooth="${nomorGigi}"]`);
  var children = parent.querySelectorAll('polygon');

  for (let index = 0; index < children.length; index++) {
    if (norm(children[index].getAttribute('data-surface')) == norm(sisiGigi)){
      children[index].attributes['fill'].nodeValue='white';
    }
  }
  document.getElementById(tableNameId).deleteRow(i);
  svgToBase64(prefixName);
};

function tagDiagnosaOdontogram(elementOdontogram, prefixName) {
  var odontogramId = 'odontogram_' + prefixName;
  var lenOfText   = (elementOdontogram).length;
  nomorGigi       = (elementOdontogram).substr(0,3) + '';
  sisiGigi        = (elementOdontogram).substr(5, lenOfText-4);
  var odontogramMain = document.getElementById(odontogramId);
  var parent = odontogramMain.querySelector(`[data-tooth="${nomorGigi}"]`);
  var children = parent.querySelectorAll('polygon');
  for (let index = 0; index < children.length; index++) {
    if (norm(children[index].getAttribute('data-surface')) == norm(sisiGigi)){
      children[index].attributes['fill'].nodeValue='red';
    }
  }
  svgToBase64(prefixName);
};

function tagTerapiOdontogram(elementOdontogram, prefixName) {
  var odontogramId = 'odontogram_' + prefixName;
  var lenOfText   = (elementOdontogram).length;
  nomorGigi       = (elementOdontogram).substr(0,3) + '';
  sisiGigi        = (elementOdontogram).substr(5, lenOfText-4);
  var odontogramMain = document.getElementById(odontogramId);
  var parent = odontogramMain.querySelector(`[data-tooth="${nomorGigi}"]`);
  var children = parent.querySelectorAll('polygon');
  for (let index = 0; index < children.length; index++) {
    if (norm(children[index].getAttribute('data-surface')) == norm(sisiGigi)){
      children[index].attributes['fill'].nodeValue='#8d9498';
    }
  }
  svgToBase64(prefixName);
};

function tagCabutOdontogram(elementOdontogram, prefixName) {
  var odontogramId = 'odontogram_' + prefixName;
  var lenOfText   = (elementOdontogram).length;
  nomorGigi       = (elementOdontogram).substr(0,3) + '';
  sisiGigi        = (elementOdontogram).substr(5, lenOfText-4);
  var odontogramMain = document.getElementById(odontogramId);
  var parent = odontogramMain.querySelector(`[data-tooth="${nomorGigi}"]`);
  children        = parent.querySelectorAll('line');
  for (let index = 0; index < children.length; index++) {
    children[index].attributes['style'].nodeValue='stroke:rgb(0,0,0); stroke-width:3; display: block;';
  }
  svgToBase64(prefixName);
};

function norm(str) {
  return (str || '')
    .replace(/[\u200B-\u200D\uFEFF]/g, '') // buang zero-width chars
    .trim();
}

async function svgToBase64(prefixName, scale = 1) {
  // const svg = document.getElementById(svgId);
  const svg = document.getElementById(`svg_${prefixName}`);

  // pastikan xmlns ada
  if (!svg.getAttribute("xmlns")) {
    svg.setAttribute("xmlns", "http://www.w3.org/2000/svg");
  }

  // serialize SVG
  const serializer = new XMLSerializer();
  const svgStr = serializer.serializeToString(svg);

  // SVG → Image
  const svgBlob = new Blob([svgStr], { type: "image/svg+xml;charset=utf-8" });
  const url = URL.createObjectURL(svgBlob);

  const img = new Image();
  await new Promise((resolve, reject) => {
    img.onload = resolve;
    img.onerror = reject;
    img.src = url;
  });

  // tentukan ukuran
  const width  = svg.viewBox?.baseVal?.width  || svg.clientWidth  || 800;
  const height = svg.viewBox?.baseVal?.height || svg.clientHeight || 400;

  // Image → Canvas
  const canvas = document.createElement("canvas");
  canvas.width  = width * scale;
  canvas.height = height * scale;

  const ctx = canvas.getContext("2d");
  ctx.drawImage(img, 0, 0, canvas.width, canvas.height);

  URL.revokeObjectURL(url);

  // return canvas.toDataURL("image/png");
  var result = canvas.toDataURL("image/png");
  console.log(result);
  document.getElementById(`odontogram_${prefixName}_base64`).value = result;
}

function changeColorMukosa(elementMukosa, prefixName) {
  var nomorMukosa = $(elementMukosa).attr('data-surface');
  var sector = $(elementMukosa);
  var parent = elementMukosa.parentNode;
  console.log($(this).attr('data-surface'));
  if ($(elementMukosa).attr('stroke') == 'red') {
    if (nomorMukosa=='M30' || nomorMukosa=='M30a') {
      var target1 = parent.querySelector(`[data-surface="M30"]`);
      var target2 = parent.querySelector(`[data-surface="M30a"]`);
      $(target1).attr('stroke', 'blue');
      $(target2).attr('stroke', 'blue');
    }

    if (nomorMukosa=='M31' || nomorMukosa=='M31a') {
      var target1 = parent.querySelector(`[data-surface="M31"]`);
      var target2 = parent.querySelector(`[data-surface="M31a"]`);
      $(target1).attr('stroke', 'blue');
      $(target2).attr('stroke', 'blue');
    }

    if (nomorMukosa=='M32' || nomorMukosa=='M32a') {
      var target1 = parent.querySelector(`[data-surface="M32"]`);
      var target2 = parent.querySelector(`[data-surface="M32a"]`);
      $(target1).attr('stroke', 'blue');
      $(target2).attr('stroke', 'blue');
    }

    sector.attr('stroke', 'blue');
  } else {
    if (nomorMukosa=='M30' || nomorMukosa=='M30a') {
      var target1 = parent.querySelector(`[data-surface="M30"]`);
      var target2 = parent.querySelector(`[data-surface="M30a"]`);
      $(target1).attr('stroke', 'red');
      $(target2).attr('stroke', 'red');
    }

    if (nomorMukosa=='M31' || nomorMukosa=='M31a') {
      var target1 = parent.querySelector(`[data-surface="M31"]`);
      var target2 = parent.querySelector(`[data-surface="M31a"]`);
      $(target1).attr('stroke', 'red');
      $(target2).attr('stroke', 'red');
    }

    if (nomorMukosa=='M32' || nomorMukosa=='M32a') {
      var target1 = parent.querySelector(`[data-surface="M32"]`);
      var target2 = parent.querySelector(`[data-surface="M32a"]`);
      $(target1).attr('stroke', 'red');
      $(target2).attr('stroke', 'red');
    }

    sector.attr('stroke', 'red');
  }
  addRowIntoTableMukosa(nomorMukosa, prefixName);
}

function addRowIntoTableMukosa(nomorMukosa, prefixName) {
  var tableNameId = 'table_mukosa_' + prefixName;
  var rows        = document.getElementById(tableNameId).rows.length;
  var ketemu      = 0;
  var removeIndex = 0;

  for (i = 1; i < rows; i++) {
    if (nomorMukosa==document.getElementById(tableNameId).rows[i].cells[0].getElementsByTagName("input")[0].value){
      ketemu++;
      removeIndex = i;
    }
  }

  if (ketemu==0) {
    var action  =  "deleteRowTableMukosa(this, '" + prefixName + "')";
    var tambah 	=  '<tr>' +
                    '<td style="text-align: left;">' +
                      '<input type="hidden" name="mukosa[' + prefixName + '][posisi_gigi][]" value="' + nomorMukosa + '">' + nomorMukosa +
                    '</td>' +
                    '<td>' +
                      '<input class="form-control input-full" name="mukosa[' + prefixName + '][keterangan_mukosa][]" placeholder="Keterangan">' +
                    '</td>'+
                    '<td style="text-align: center;">' +
                      '<button data-gigi="' + nomorMukosa + '" type="button" class="btn btn-danger btn-xs btn-round" onclick="' + action + ';">' +
                      '<i class="icon-trash"></i>' +
                      '</button>' +
                    '</td>' +
                  '</tr>';
      $('#' + tableNameId).append(tambah);
  } else {
    document.getElementById(tableNameId).deleteRow(removeIndex);
  }
  svgToBase64(prefixName);
}
