  function changeColorOdontogram(elementOdontogram, tableNameId, odontogramId) {
    console.log('Function changeColorOdontogram called');
    if (elementOdontogram.getAttribute("fill") != "red") {
      elementOdontogram.setAttribute("fill", "red");
    } else {
      elementOdontogram.setAttribute("fill", "white");
    }
    addRowIntoTableOdontogram(elementOdontogram.parentNode.getAttribute("data-tooth") + ' - ' + elementOdontogram.getAttribute("data-surface"), tableNameId, odontogramId);
  }

  function addRowIntoTableOdontogram(nomorGigi, tableNameId, odontogramId) {
    console.log('Function addRowIntoTableOdontogram called');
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
      var action  =   "deleteRowTableOdontogram(this, '" + tableNameId + "', '" + odontogramId + "')";
      var tambah 	=   '<tr>' +
                        '<td style="text-align: left;">' +
                          '<input type="hidden" name="posisi_gigi[]" value="' + nomorGigi + '">' + nomorGigi +
                        '</td>'+
                        '<td>{!! $selectDiagnosa !!}</td>'+
                        '{!! $selectTindakan !!}'+
                        '<td style="text-align: center;">'+
                          '<button data-gigi="' + nomorGigi + '" type="button" class="btn btn-danger btn-xs btn-round" onclick="' + action +';">' +
                            '<i class="icon-trash"></i>'+
                          '</button>'+
                        '</td>'+
                      '</tr>';
      console.log(tambah);
      $('#' + tableNameId).append(tambah);
    } else {
      document.getElementById(tableNameId).deleteRow(removeIndex);
    }
  }

  function deleteRowTableOdontogram(r, tableNameId, odontogramId) {
    console.log('Function deleteRowTableOdontogram called');
    let i           = r.parentNode.parentNode.rowIndex;
    let lenOfText   = ($(r).attr('data-gigi')).length;
    let nomorGigi       = ($(r).attr('data-gigi')).substr(0,3);
    let sisiGigi        = ($(r).attr('data-gigi')).substr(5, lenOfText-4);
    let odontogramMain = document.getElementById(odontogramId);
    let parent = odontogramMain.querySelector(`[data-tooth="${nomorGigi}"]`);
    let children = parent.querySelectorAll('polygon');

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
