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
      var action  =   "deleteRowTableOdontogram(this, '" + prefixName + "')";
      var tambah 	=   '<tr>' +
                  '<td style="text-align: left;">' +
                    '<input type="hidden" name="odontogram[' + prefixName + '][posisi_gigi][]" value="' + nomorGigi + '">' + nomorGigi +
                  '</td>'+
                  '<td>'+
                    '<select name="odontogram[' + prefixName + '][diagnosa_id][]" class="form-control select2diagnosa" style="width: 100%">' +
                    '</select>'+
                  '</td>'+
                  '<td>'+
                    '<select name="odontogram[' + prefixName + '][terapi_id][]" class="form-control select2tindakan" style="width: 100%">' +
                    '</select>'+
                  '</td>'+
                  '<td style="text-align: center;">'+
                    '<button data-gigi="' + nomorGigi + '" type="button" class="btn btn-danger btn-xs btn-round" onclick="' + action +';">' +
                    '<i class="icon-trash"></i>'+
                    '</button>'+
                  '</td>'+
                  '</tr>';  $('#' + tableNameId).append(tambah);

        $('.select2diagnosa').select2({
          ajax: {
            url: '/dataIcd/getIcd10',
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
            url: '/dataIcd/getIcd9',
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
    } else {
      document.getElementById(tableNameId).deleteRow(removeIndex);
    }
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
  };

  function tag_odontogram(posisiGigi) {
    console.log(posisiGigi);
    var lenOfText   = (posisiGigi).length;
    nomorGigi       = 'P' + (posisiGigi).substr(0,2) + '';
    sisiGigi        = (posisiGigi).substr(5, lenOfText-4);
    parent          = document.getElementById(nomorGigi);
    console.log(parent);
    children        = parent.querySelectorAll('polygon');
    for (let index = 0; index < children.length; index++) {
      if (children[index].id==sisiGigi){
        children[index].attributes['fill'].nodeValue='red';
      }
    }
  };

  function tag_odontogram_id_terapi(posisiGigi) {
    var lenOfText   = (posisiGigi).length;
    nomorGigi       = 'P' + (posisiGigi).substr(0,2) + '';
    sisiGigi        = (posisiGigi).substr(5, lenOfText-4);
    parent          = document.getElementById(nomorGigi);
    children        = parent.querySelectorAll('polygon');
    for (let index = 0; index < children.length; index++) {
      if (children[index].id==sisiGigi){
        children[index].attributes['fill'].nodeValue='#8d9498';
      }
    }
  };

  function tag_odontogram_id_cabut(posisiGigi) {
    var lenOfText   = (posisiGigi).length;
    nomorGigi       = 'P' + (posisiGigi).substr(0,2) + '';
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

  function norm(str) {
    return (str || '')
      .replace(/[\u200B-\u200D\uFEFF]/g, '') // buang zero-width chars
      .trim();
  }

  function convertSvgToImage() {
    var canvas = document.getElementById("mycanvas");
    var img    = canvas.toDataURL("image/png");
  }
