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

        var pName      = $(this).closest('table').attr('id').replace('table_', '');
        var posisiGigi = $(this).closest('tr').find('input[name*="posisi_gigi"]').val();
        tagTerapiOdontogram(posisiGigi, pName);
        if (data.simbol_odontogram === 'Cabut') {
          tagCabutOdontogram(posisiGigi, pName);
        }
        svgToBase64(`svg_${pName}`, `odontogram_${pName}_base64`);
      });

      $('.select2tindakan').on('select2:unselect select2:clear', function () {
        var pName      = $(this).closest('table').attr('id').replace('table_', '');
        var posisiGigi = $(this).closest('tr').find('input[name*="posisi_gigi"]').val();
        $(this).closest('td').find('input[name*="kode_terapi"]').val('');
        $(this).closest('td').find('input[name*="nama_terapi"]').val('');
        $(this).closest('td').find('input[name*="simbol_terapi"]').val('');
        tagDiagnosaOdontogram(posisiGigi, pName);
        svgToBase64(`svg_${pName}`, `odontogram_${pName}_base64`);
      });
  } else {
    document.getElementById(tableNameId).deleteRow(removeIndex);
  }
  svgToBase64(`svg_${prefixName}`, `odontogram_${prefixName}_base64`);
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

  // Cek apakah masih ada entri cabut lain untuk gigi yang sama
  var remainingRows = document.getElementById(tableNameId).rows;
  var hasCabutRemaining = false;
  for (var j = 1; j < remainingRows.length; j++) {
    var hiddenGigi = remainingRows[j].cells[0].querySelector('input[type="hidden"]');
    var simbolInput = remainingRows[j].querySelector('input[name*="simbol_terapi"]');
    if (hiddenGigi && hiddenGigi.value.substr(0,3) === nomorGigi
        && simbolInput && simbolInput.value === 'Cabut') {
      hasCabutRemaining = true;
      break;
    }
  }
  if (!hasCabutRemaining) {
    var lines = parent.querySelectorAll('line');
    for (let index = 0; index < lines.length; index++) {
      lines[index].attributes['style'].nodeValue = 'stroke:rgb(0,0,0); stroke-width:3; display: none;';
    }
  }

  svgToBase64(`svg_${prefixName}`, `odontogram_${prefixName}_base64`);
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
  svgToBase64(`svg_${prefixName}`, `odontogram_${prefixName}_base64`);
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
  svgToBase64(`svg_${prefixName}`, `odontogram_${prefixName}_base64`);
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
  svgToBase64(`svg_${prefixName}`, `odontogram_${prefixName}_base64`);
};

function norm(str) {
  return (str || '')
    .replace(/[\u200B-\u200D\uFEFF]/g, '') // buang zero-width chars
    .trim();
}

const _svgToBase64Counter = {};

async function svgToBase64(sourceObject, targetObject, scale = 1) {
  _svgToBase64Counter[targetObject] = (_svgToBase64Counter[targetObject] || 0) + 1;
  const myCallId = _svgToBase64Counter[targetObject];

  const svg = document.getElementById(sourceObject);
  const container = svg.parentElement;

  // Prioritas dimensi: viewBox → clientWidth (visible) → style attribute (hidden tab) → fallback
  const width  = svg.viewBox?.baseVal?.width  || svg.clientWidth
                 || parseFloat(container?.style.width)  || 610;
  const height = svg.viewBox?.baseVal?.height || svg.clientHeight
                 || parseFloat(container?.style.height) || 230;

  // Clone agar tidak memodifikasi SVG asli, set dimensi eksplisit
  // sehingga saat dimuat sebagai <img> blob browser tahu ukuran yang benar
  const svgClone = svg.cloneNode(true);
  svgClone.setAttribute('xmlns', 'http://www.w3.org/2000/svg');
  svgClone.setAttribute('width', width);
  svgClone.setAttribute('height', height);

  const serializer = new XMLSerializer();
  const svgStr = serializer.serializeToString(svgClone);

  const svgBlob = new Blob([svgStr], { type: "image/svg+xml;charset=utf-8" });
  const url = URL.createObjectURL(svgBlob);

  const img = new Image();
  await new Promise((resolve, reject) => {
    img.onload = resolve;
    img.onerror = reject;
    img.src = url;
  });

  const canvas = document.createElement("canvas");
  canvas.width  = width * scale;
  canvas.height = height * scale;

  const ctx = canvas.getContext("2d");
  ctx.drawImage(img, 0, 0, canvas.width, canvas.height);

  URL.revokeObjectURL(url);

  // Batalkan jika sudah ada call yang lebih baru
  if (_svgToBase64Counter[targetObject] !== myCallId) return;

  var result = canvas.toDataURL("image/png");
  document.getElementById(targetObject).value = result;
}

function changeColorMukosa(elementMukosa, prefixName) {
  var nomorMukosa = $(elementMukosa).attr('data-surface');
  tagMukosa(nomorMukosa, prefixName);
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
    var action  =  "hapusRowMukosa(this, '" + prefixName + "')";
    var tambah 	=  '<tr>' +
                    '<td style="text-align: center;">' +
                      '<input type="hidden" name="mukosa[' + prefixName + '][posisi_gigi][]" value="' + nomorMukosa + '">' + nomorMukosa +
                    '</td>' +
                    '<td>' +
                      '<input class="form-control input-full" name="mukosa[' + prefixName + '][keterangan_mukosa][]" placeholder="Keterangan">' +
                    '</td>'+
                    '<td style="text-align: center;">' +
                      '<button data-surface="' + nomorMukosa + '" type="button" class="btn btn-danger btn-xs btn-round" onclick="' + action + ';">' +
                        '<i class="icon-trash"></i>' +
                      '</button>'
                    '</td>' +
                  '</tr>';
      $('#' + tableNameId).append(tambah);
  } else {
    document.getElementById(tableNameId).deleteRow(removeIndex);
  }
  svgToBase64(`svg_mukosa_${prefixName}`, `mukosa_${prefixName}_base64`);
}

function tagMukosa(nomorMukosa, prefixName) {
  var parent = document.getElementById(`svg_mukosa_` + prefixName);
  var target = parent.querySelector(`[data-surface="` + nomorMukosa + `"]`);
  if (target.getAttribute('stroke') == 'red') {
    if (nomorMukosa=='M30' || nomorMukosa=='M30a') {
      var target1 = parent.querySelector(`[data-surface="M30"]`);
      var target2 = parent.querySelector(`[data-surface="M30a"]`);
      target1.attributes['stroke'].nodeValue='blue';
      target2.attributes['stroke'].nodeValue='blue';
    }

    if (nomorMukosa=='M31' || nomorMukosa=='M31a') {
      var target1 = parent.querySelector(`[data-surface="M31"]`);
      var target2 = parent.querySelector(`[data-surface="M31a"]`);
      target1.attributes['stroke'].nodeValue='blue';
      target2.attributes['stroke'].nodeValue='blue';
    }

    if (nomorMukosa=='M32' || nomorMukosa=='M32a') {
      var target1 = parent.querySelector(`[data-surface="M32"]`);
      var target2 = parent.querySelector(`[data-surface="M32a"]`);
      target1.attributes['stroke'].nodeValue='blue';
      target2.attributes['stroke'].nodeValue='blue';
    }

    target.attributes['stroke'].nodeValue='blue';
  } else {
    if (nomorMukosa=='M30' || nomorMukosa=='M30a') {
      var target1 = parent.querySelector(`[data-surface="M30"]`);
      var target2 = parent.querySelector(`[data-surface="M30a"]`);
      target1.attributes['stroke'].nodeValue='red';
      target2.attributes['stroke'].nodeValue='red';
    }

    if (nomorMukosa=='M31' || nomorMukosa=='M31a') {
      var target1 = parent.querySelector(`[data-surface="M31"]`);
      var target2 = parent.querySelector(`[data-surface="M31a"]`);
      target1.attributes['stroke'].nodeValue='red';
      target2.attributes['stroke'].nodeValue='red';
    }

    if (nomorMukosa=='M32' || nomorMukosa=='M32a') {
      var target1 = parent.querySelector(`[data-surface="M32"]`);
      var target2 = parent.querySelector(`[data-surface="M32a"]`);
      target1.attributes['stroke'].nodeValue='red';
      target2.attributes['stroke'].nodeValue='red';
    }

    target.attributes['stroke'].nodeValue='red';
  }
};

function hapusRowMukosa(r, prefixName) {
  var tableNameId = 'table_mukosa_' + prefixName;
  var i = r.parentNode.parentNode.rowIndex;
  var nomorMukosa = ($(r).attr('data-surface'));
  tagMukosa(nomorMukosa, prefixName);

  document.getElementById(tableNameId).deleteRow(i);
  svgToBase64(`svg_mukosa_${prefixName}`, `mukosa_${prefixName}_base64`);
};
