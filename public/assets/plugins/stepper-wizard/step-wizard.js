(function($) {

    var form = $("#signup-form");
    form.validate({
        errorPlacement: function errorPlacement(error, element) {
             element.before(error); 
        },
        rules: {
            nik_pasien : {
                required: true,
                minlength: 15,
                maxlength: 17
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
                minlength : "Nomer KTP/SIM/PASSPORT harus berisi minimal 15 angka",
                maxlength : "Nomer KTP/SIM/PASSPORT harus berisi maximal 17 angka"
            },
            nama : {
                required : "nama tidak boleh kosong"
            },
            provinsi_id : {
                required : "nama provinsi tidak boleh kosong"
            },
            kota_id : {
                required : "nama kota tidak boleh kosong"
            },
            kecamatan_id : {
                required : "nama kecamatan tidak boleh kosong"
            },
            kelurahan_id : {
                required : "nama kelurahan tidak boleh kosong"
            },
            alamat : {
                required : "alamat tidak boleh kosong"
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

    form.steps({
        headerTag: "h3",
        bodyTag: "fieldset",
        transitionEffect: "fade",
        labels: {
            previous : 'Previous',
            next : 'Next',
            finish : 'Finish',
            current : ''
        },
        titleTemplate : '<h3 class="title">#title#</h3>',
        onInit : function (event, currentIndex) { 
            // Suppress (skip) "Warning" step if the user is old enough.
            if(currentIndex === 0) {
                form.find('.actions').addClass('test');
            }
        },
        onStepChanging: function (event, currentIndex, newIndex)
        {
            form.validate().settings.ignore = ":disabled,:hidden";
            return form.valid();
        },
        onFinishing: function (event, currentIndex)
        {
            form.validate().settings.ignore = ":disabled";
            return form.valid();
        },
        onFinished: function (event, currentIndex)
        {
            
        },
        onStepChanged: function (event, currentIndex, priorIndex)
        {

         
        }
    });

    jQuery.extend(jQuery.validator.messages, {
        required: "",
        remote: "",
        email: "",
        url: "",
        date: "",
        dateISO: "",
        number: "",
        digits: "",
        creditcard: "",
        equalTo: ""
    });
    
})(jQuery);
function readURL(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();

        reader.onload = function (e) {
            $('.your_picture_image')
                .attr('src', e.target.result);
        };

        reader.readAsDataURL(input.files[0]);
    }
}
