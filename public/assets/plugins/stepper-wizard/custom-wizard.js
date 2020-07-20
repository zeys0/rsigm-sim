function allowTab(curPos) {
    $('#steps-1').addClass('text-success');
    $('#steps-' + (curPos - 1)).addClass('text-success');
    $('#steps-' + (curPos + 1)).removeClass('text-success');

    $('#steps-' + (curPos - 1)).prop('disabled', false);
    $('#steps-' + (curPos + 1)).prop('disabled', true);
    $('#steps-' + (curPos + 2)).prop('disabled', true);
    $('#steps-' + (curPos + 3)).prop('disabled', true);
}

function validate() {
    var form = $("#form-pendaftaran");
    form.validate({
        errorPlacement: function errorPlacement(error, element) {
            if(element.hasClass('select2')) {
                error.insertAfter(element.next('.select2-container'));
            } else {
                error.insertAfter(element); 
            }
        },
        rules: {
            nik_pasien : {
                required: true,
            },
            nama : {
                required: true,
            },
            provinsi_id : {
                required: true,
            },
            kota_id : {
                required: true,
            },
            kecamatan_id : {
                required: true,
            },
            kelurahan_id : {
                required: true,
            },
            alamat : {
                required: true,
            },
            telp : {
                required: true,
            },
            alergi : {
                required: true,
            }
        },
        messages: {
            nik_pasien : {
                required : "Nomer KTP/SIM/PASSPORT tidak boleh kosong",
            },
            nama : {
                required : "Nama tidak boleh kosong"
            },
            provinsi_id : {
                required : "Nama provinsi tidak boleh kosong"
            },
            kota_id : {
                required : "Nama kota tidak boleh kosong"
            },
            kecamatan_id : {
                required : "Nama kecamatan tidak boleh kosong"
            },
            kelurahan_id : {
                required : "Nama kelurahan tidak boleh kosong"
            },
            alamat : {
                required : "Alamat tidak boleh kosong"
            },
            telp : {
                required : "No telp tidak boleh kosong"
            },
            alergi : {
                required : "Alergi tidak boleh kosong"
            }
        },
        onfocusout: function(element) {
            $(element).valid();
        },
        highlight : function(element, errorClass, validClass) {
            $(element).parent().parent().find('.form-group').addClass('form-error');
            $(element).removeClass('valid');
            $(element).addClass('error');
        },
        unhighlight: function(element, errorClass, validClass) {
            $(element).parent().parent().find('.form-group').removeClass('form-error');
            $(element).removeClass('error');
            $(element).addClass('valid');
        }
    });

    return form.valid();
}

$('.select2').on('change', function() {
    validate();
});

$('#btn-prev').on('click', function () {
    var curPos = $('ul#form-wizard li h4.active').data('pos');
    if (curPos != 1) {
        if (curPos == 2) {
            $('#maincardfooter').attr('style', 'display: none !important');
            $('#btn-prev').hide();
            $('#btn-next').hide();
            $('#form-pendaftaran')[0].reset();
            $('.nik_telah_tercatat').hide();
            $('.nik_belum_tercatat').hide();
            $('.nik_telah_terdaftar').hide();
        } else {
            $('#btn-next').show();
        }
        --curPos;
        $('#steps-' + curPos).tab('show');
        $('#btn-daftar').hide();
        // $('#btn-next').show();
        $('#btn-cetak').hide();

    }

    allowTab(curPos);
});

$('#btn-next').on('click', function () {
    var curPos = $('ul#form-wizard li h4.active').data('pos');
    if (curPos != 4) {
        if (curPos == 3) {
            $('#btn-next').hide();
            $('#btn-daftar').show();
        } else if (curPos == 2) {
            var validasi = validate();
            if (!validasi) {
                return 0;
            }
        } else {
            $('#btn-daftar').hide();
            $('#btn-next').show();
        }
        ++curPos;
        $('#steps-' + curPos).tab('show');
        $('#btn-cetak').hide();
    }
    allowTab(curPos);
});

$(document).ready(function () {
    $('#preloader').hide();
    allowTab(1);
});

$('#btn-pasien-lama').on('click', function () {
    $('#maincardfooter').attr('style', 'display: block');
    $('#tab2-pasien-lama').attr('style', 'display: block');
    $('#tab3-pasien').attr('style', 'display: block');
    $('#tab4-pasien-lama').attr('style', 'display: block');
    $('#tab2-pasien-baru').attr('style', 'display: none !important');
    $('#tab4-pasien-baru').attr('style', 'display: none !important');
    $('#steps-2').tab('show');
    $('#btn-prev').show();
});

$('#btn-pasien-baru').on('click', function () {
    $('#maincardfooter').attr('style', 'display: block');
    $('#tab2-pasien-lama').attr('style', 'display: none !important');
    $('#tab3-pasien').attr('style', 'display: block');
    $('#tab4-pasien-lama').attr('style', 'display: none !important');
    $('#tab2-pasien-baru').attr('style', 'display: block');
    $('#tab4-pasien-baru').attr('style', 'display: block');
    $('#steps-2').tab('show');
    $('#btn-prev').show();
    $('#btn-next').show();
});

function mobile() {
    $('#steps-1').html('Daftar');
    $('#steps-2').html('Biodata');
    $('#steps-3').html('Poli/Unit');
    $('#steps-4').html('Konfirmasi');
    $('#maincard').removeClass('card');
    $('#maincardbody').removeClass('card-body');
    $('#maincardbody').removeClass('py-5');
    $('#maincardfooter').removeClass('card-footer');
    $('#maincardfooter').removeClass('py-5');
    $('#cardsuccess').removeClass('card');
    $('#cardbodysuccess').removeClass('card-body');
    $('#cardbodysuccess').removeClass('p-5');
    $('#cardfootersuccess').removeClass('card-footer');
}

function desktop() {
    $('#maincard').addClass('card');
    $('#maincardbody').addClass('card-body');
    $('#maincardbody').addClass('py-5');
    $('#maincardfooter').addClass('card-footer');
    $('#maincardfooter').addClass('py-5');
    $('#steps-1').html('Daftar Pasien');
    $('#steps-2').html('Biodata Pasien');
    $('#steps-3').html('Pilih Poli/Unit');
    $('#steps-4').html('Konfirmasi Pendaftaran');
    $('#cardsuccess').addClass('card');
    $('#cardbodysuccess').addClass('card-body');
    $('#cardbodysuccess').addClass('p-5');
    $('#cardfootersuccess').addClass('card-footer');
}

function doResponsive() {
    var width = $(window).width();
    if (width < 1000){
        mobile();
    } else {
        desktop();
    }
}

$(function() {
    doResponsive();
});

$(window).resize(function() {
    doResponsive();
})


