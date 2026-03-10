function apbEstimasiOperasi() {
  var s = $('[name=apb_jam_mulai]').val();
  var e = $('[name=apb_jam_selesai]').val();
  if (s && e) {
    var d = moment(e, 'HH:mm').diff(moment(s, 'HH:mm'), 'minutes', true);
    $('[name=apb_lama]').val(d > 0 ? d.toFixed(0) : '');
  }
}

$('[name=apb_jam_mulai],[name=apb_jam_selesai]').on('change', apbEstimasiOperasi);

function lpTindakanOperasi() {
  var s = $('[name=lp_jam_mulai]').val();
  var e = $('[name=lp_jam_selesai]').val();
  if (s && e) {
    var d = moment(e, 'HH:mm').diff(moment(s, 'HH:mm'), 'minutes', true);
    $('[name=lp_lama]').val(d > 0 ? d.toFixed(0) : '');
  }
}

$('[name=lp_jam_mulai],[name=lp_jam_selesai]').on('change', lpTindakanOperasi);

function ibs7TindakanAnestesi() {
  var s = $('[name=ibs7_jam_mulai]').val();
  var e = $('[name=ibs7_jam_selesai]').val();
  if (s && e) {
    var d = moment(e, 'HH:mm').diff(moment(s, 'HH:mm'), 'minutes', true);
    $('[name=ibs7_lama]').val(d > 0 ? d.toFixed(0) : '');
  }
}

$('[name=ibs7_jam_mulai],[name=ibs7_jam_selesai]').on('change', ibs7TindakanAnestesi);
