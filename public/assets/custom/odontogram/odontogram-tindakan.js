function gambarGigiOdonTindak(svg, parentGroup, gigi, penerapanRawatGigi) {
    if (!gigi)
        throw new Error('Kesalahan gigi tidak ditentukan.');

    var x = gigi.x || 0,
            y = gigi.y || 7;

    var defaultPolygon = {fill: 'white', stroke: 'black', strokeWidth: 0.5};
    var grupGigi = svg.group(parentGroup, {transform: 'translate(' + x + ',' + y + ')'});

    var sisiAtas = "";
    var sisiBawah = "";
    var sisiKanan = "";
    var sisiKiri = "";
    var sisiTengah = "";
    var sisiSeluruh = "";

    if (gigi.id == 11 || gigi.id == 12 || gigi.id == 13
            || gigi.id == 21 || gigi.id == 22 || gigi.id == 23
            || gigi.id == 31 || gigi.id == 32 || gigi.id == 33
            || gigi.id == 41 || gigi.id == 42 || gigi.id == 43
            || gigi.id == 51 || gigi.id == 52 || gigi.id == 53
            || gigi.id == 61 || gigi.id == 62 || gigi.id == 63
            || gigi.id == 71 || gigi.id == 72 || gigi.id == 73
            || gigi.id == 81 || gigi.id == 82 || gigi.id == 83
            ) {
        //console.log(svg);
        //console.log(parentGroup);
        //console.log(gigi.id);

        sisiAtas = svg.polygon(grupGigi,
                [[0, 0], [20, 0], [15, 10], [5, 10]],
                defaultPolygon);
        sisiAtas = $(sisiAtas).data('bagian', 'atas');

        sisiBawah = svg.polygon(grupGigi,
                [[5, 10], [15, 10], [20, 20], [0, 20]],
                defaultPolygon);
        sisiBawah = $(sisiBawah).data('bagian', 'bawah');

        sisiKanan = svg.polygon(grupGigi,
                [[15, 10], [20, 0], [20, 20], [15, 10]],
                defaultPolygon);
        sisiKanan = $(sisiKanan).data('bagian', 'kanan');

        sisiKiri = svg.polygon(grupGigi,
                [[0, 0], [5, 10], [5, 10], [0, 20]],
                defaultPolygon);
        sisiKiri = $(sisiKiri).data('bagian', 'kiri');

        sisiTengah = $(sisiTengah).data('bagian', 'tengah');

    } else {
        sisiAtas = svg.polygon(grupGigi,
                [[0, 0], [20, 0], [15, 5], [5, 5]],
                defaultPolygon);
        sisiAtas = $(sisiAtas).data('bagian', 'atas');

        sisiBawah = svg.polygon(grupGigi,
                [[5, 15], [15, 15], [20, 20], [0, 20]],
                defaultPolygon);
        sisiBawah = $(sisiBawah).data('bagian', 'bawah');

        sisiKanan = svg.polygon(grupGigi,
                [[15, 5], [20, 0], [20, 20], [15, 15]],
                defaultPolygon);
        sisiKanan = $(sisiKanan).data('bagian', 'kanan');

        sisiKiri = svg.polygon(grupGigi,
                [[0, 0], [5, 5], [5, 15], [0, 20]],
                defaultPolygon);
        sisiKiri = $(sisiKiri).data('bagian', 'kiri');

        sisiTengah = svg.polygon(grupGigi,
                [[5, 5], [15, 5], [15, 15], [5, 15]],
                defaultPolygon);
        sisiTengah = $(sisiTengah).data('bagian', 'tengah');
    }

    sisiSeluruh = svg.text(grupGigi, 6, 35, gigi.id.toString(),
            {fill: 'black', stroke: 'black', strokeWidth: 0.1, style: 'font-size: 6pt;font-weight:normal'});
    sisiSeluruh = $(sisiSeluruh).data('bagian', 'semua');

    //Saya mencari perawatan yang diterapkan pada gigi
    // var penerapanRawatGigi = ko.utils.arrayFilter(vm.perawatanDilipih(), function (t) {
    // 	return t.gigi.id == gigi.id;
    // });

    var sisiWajah = [];
    sisiWajah['atas'] = sisiAtas;
    sisiWajah['tengah'] = sisiTengah;
    sisiWajah['semua'] = sisiSeluruh;
    sisiWajah['kiri'] = sisiKiri;
    sisiWajah['kanan'] = sisiKanan;
    sisiWajah['bawah'] = sisiBawah;

    if (penerapanRawatGigi) {
        $.each(penerapanRawatGigi, function (key, v) {
            if (Number(v.elemen_gigi) === Number(gigi.id)) {
//                console.log(v.nm_trp_gigi.toLowerCase().indexOf("exo"));
                if(v.nm_trp_gigi.toLowerCase().indexOf("exo") > -1){
//                    sisiWajah[v.posisi].attr('fill', 'red');
                    mis();
                }else if(v.posisi==="semua"){
                    sisiWajah['atas'].attr('fill', 'red');
                    sisiWajah['tengah'].attr('fill', 'red');
                    sisiWajah['semua'].attr('fill', 'red');
                    sisiWajah['kiri'].attr('fill', 'red');
                    sisiWajah['kanan'].attr('fill', 'red');
                    sisiWajah['bawah'].attr('fill', 'red');
                }else{
                    sisiWajah[v.posisi].attr('fill', 'red');
                }
                //sisiWajah[v.posisi].attr('fill', 'red');
            }
        });
    }
//     for (var i = penerapanRawatGigi.length - 1; i >= 0; i--) {
//     	var t = penerapanRawatGigi[i];
//     	sisiWajah[t.bagian].attr('fill', 'red');
//     };

    if (gigi.id == 24) {
//			ano();
    }

    if (gigi.id == 48) {
//			car();
    }

    if (gigi.id == 47) {
//			cfr();
    }

    if (gigi.id == 46) {
//			amfrct();
    }

    if (gigi.id == 45) {
//			fmc();
    }

    if (gigi.id == 44) {
//			fmcrct();
    }

    if (gigi.id == 85) {
//			pocrct();
    }

    if (gigi.id == 84) {
//			poc();
    }

    if (gigi.id == 55) {
//			rrx();
    }

    if (gigi.id == 74) {
//			mis();
    }

    if (gigi.id == 75) {
//			frdfld();
    }


    if (gigi.id == 34) {
//			ipxpoc();
    }

    if (gigi.id == 28) {
//			non();
    }

    if (gigi.id == 27) {
//			une();
    }

    if (gigi.id == 64) {
//			pre();
    }

    if (gigi.id == 15) {
//			nvt();
    }

    if (gigi.id == 14) {
//			rct();
    }


    if (gigi.id == 18) {
//			amf();
    }

    if (gigi.id == 17) {
//			cofgreen();
    }

    if (gigi.id == 11) {
//			cofwhite();
    }

    if (gigi.id == 16) {
//			fis();
    }

    $.each([sisiTengah, sisiKiri, sisiKanan, sisiBawah, sisiAtas, sisiSeluruh], function (index, value) {
        value.click(function () {
            var me = $(this);
            var bagian = me.data('bagian');
            //console.log(vm.valPengobatan());

//            if(!$("#oa_sisi_gigi").val()){
////                alert('Anda harus memilih sisi gigi.');	
//                swal({
//                    title: "Perhatian",
//                    html: 'Anda harus memilih sisi gigi.',
//                    type: "warning"
//                }).then((result) => {
//                    if (result.value) {
//                        return false;
//                    }
//                });
//                return false;
//            } 
//            
//            if(!$("#oa_diag_id").val()){
////                alert('Anda harus memilih diagnosa.');		
//                swal({
//                    title: "Perhatian",
//                    html: 'Anda harus memilih diagnosa.',
//                    type: "warning"
//                }).then((result) => {
//                    if (result.value) {
//                        return false;
//                    }
//                });
//                return false;
//            }
//            
//            if(!$("#oa_trp_gigi_id").val()){
////                alert('Anda harus memilih terapi.');		
//                swal({
//                    title: "Perhatian",
//                    html: 'Anda harus memilih terapi.',
//                    type: "warning"
//                }).then((result) => {
//                    if (result.value) {
//                        return false;
//                    }
//                });
//                return false;
//            }

            //Validasi
            //Validasi perawatan
            //var perawatan = vm.valPengobatan();
            //console.log(perawatan.gigi);
            /* if(bagian == 'semua' && !perawatan.gigi){
             alert('Perawatan yang dipilih tidak dapat diterapkan ke semua bagian.');
             return false;
             } */
            //console.log(perawatan.wajah);
            /* if(bagian != 'semua' && !perawatan.wajah){
             alert('Perawatan yang dipilih tidak dapat diterapkan ke satu sisi.');
             return false;
             }  */
            //TODO: Validasi apakah wajah memiliki perawatan atau tidak, dll....
//            console.log(gigi);
//            console.log(bagian);
            if ((
                    (gigi.id >= 11 && gigi.id <= 18)
                    || (gigi.id >= 51 && gigi.id <= 55)
                    || (gigi.id >= 81 && gigi.id <= 85)
                    || (gigi.id >= 41 && gigi.id <= 48)
                    )
                    && bagian === "kanan") {
//                console.log("mesial");
            } else if ((
                    (gigi.id >= 11 && gigi.id <= 18)
                    || (gigi.id >= 51 && gigi.id <= 55)
                    || (gigi.id >= 81 && gigi.id <= 85)
                    || (gigi.id >= 41 && gigi.id <= 48)
                    )
                    && bagian === "kiri") {
//                console.log("distal");
            }
            submit_odon_tindak(gigi.id, bagian, gigi.x, gigi.y);
            /* vm.perawatanDilipih.push({gigi: gigi, bagian: bagian, perawatan: perawatan}); */
            vm.valPengobatan(null);

            //Actualizo el SVG
            renderSvgOdonTindak();
        }).mouseenter(function () {
            var me = $(this);
            me.data('oldFill', me.attr('fill'));
            me.attr('fill', 'yellow');
        }).mouseleave(function () {
            var me = $(this);
            me.attr('fill', me.data('oldFill'));
        });
    });

    // Tambalan Amalgam = amf
    function amf(sisi) {
        if (sisi == "semua") {
            sisiWajah['atas'].attr('fill', 'black');
            sisiWajah['bawah'].attr('fill', 'black');
            sisiWajah['tengah'].attr('fill', 'black');
            sisiWajah['kiri'].attr('fill', 'black');
            sisiWajah['kanan'].attr('fill', 'black');
        } else {
            sisiWajah[sisi].attr('fill', 'black');
        }
    }

    // Tambalan Composite (di arsir) (cof-green)
    function cofgreen() {
        sisiWajah['tengah'].attr('fill', 'url(#cof-green)');
    }

    // Tambalan Composite (di arsir) (cof-white)
    function cofwhite() {
        sisiWajah['bawah'].attr('fill', 'url(#cof-white)');
    }

    //pit dan ﬁ ssure sealant = (ﬁs)
    function fis() {
        sisiWajah['tengah'].attr('fill', 'url(#fis)');
    }

    //gigi non-vital (nvt)
    function nvt() {
        sisiNVT = svg.polygon(grupGigi,
                [[10, 25], [10, 25], [20, 20], [0, 20]],
                defaultPolygon);
        sisiNVT = $(sisiNVT).data('bagian', 'bawah');
        sisiWajah['nvt'] = sisiNVT;
        sisiWajah['nvt'].attr('fill', 'white');
    }

    //Perawatan Saluran Akar (rct)		
    function rct() {
        sisiRCT = svg.polygon(grupGigi,
                [[10, 25], [10, 25], [20, 20], [0, 20]],
                defaultPolygon);
        sisiRCT = $(sisiRCT).data('bagian', 'bawah');
        sisiWajah['rct'] = sisiRCT;
        sisiWajah['rct'].attr('fill', 'black');
    }

    // gigi Ɵ dak ada, Ɵ dak diketahui ada atau Ɵ dak ada. (non)
    function non() {
        svg.text(grupGigi, 1, 0, "NON", {fill: 'black', stroke: 'black', strokeWidth: 0.1, style: 'font-size: 6pt;font-weight:bold'});
    }

    // Un-Erupted  (une)
    function une() {
        svg.text(grupGigi, 1, 0, "UNE", {fill: 'black', stroke: 'black', strokeWidth: 0.1, style: 'font-size: 6pt;font-weight:bold'});
    }

    // ParƟ al Erupt (pre)
    function pre() {
        svg.text(grupGigi, 1, 0, "PRE", {fill: 'black', stroke: 'black', strokeWidth: 0.1, style: 'font-size: 6pt;font-weight:bold'});
    }

    // Anomali (ano)  Pegshaped, micro, fusi, etc
    function ano() {
        svg.text(grupGigi, 1, 0, "ANO", {fill: 'black', stroke: 'black', strokeWidth: 0.1, style: 'font-size: 6pt;font-weight:bold'});
    }

    //Caries = Tambalan sementara (car)   
    //(garis batas caries dibuat sesuai posisi caries, dan di posisi caries ditulis di tabel, misal O-car)
    function car() {
        sisiWajah['tengah'].attr('stroke-width', '1.5');
    }

    // fracture (cfr)
    function cfr() {
        svg.text(grupGigi, 5, 17, "#", {fill: 'black', stroke: 'black', strokeWidth: 0.1, style: 'font-size: 15pt;font-weight:bold'});
    }

    // Tambalan Amalgam pada gigi non vital = Root Canal Filling ( ..... amf - rct)
    function amfrct() {
        sisiWajah['tengah'].attr('fill', 'black');
        sisiRCT = svg.polygon(grupGigi,
                [[10, 25], [10, 25], [20, 20], [0, 20]],
                defaultPolygon);
        sisiRCT = $(sisiRCT).data('bagian', 'bawah');
        sisiWajah['rct'] = sisiRCT;
        sisiWajah['rct'].attr('fill', 'black');
    }

    // Full metal crown pada gigi vital (fmc)
    function fmc() {
        sisiFMC = svg.polygon(grupGigi,
                [[0, 0], [20, 0], [20, 20], [0, 20]],
                defaultPolygon);
        sisiFMC = $(sisiFMC).data('bagian', 'bawah');
        sisiWajah['fmc'] = sisiFMC;
        sisiWajah['fmc'].attr('stroke-width', '2');
        sisiWajah['fmc'].attr('fill', 'transparent');
    }

    //Full metal crown pada gigi non-vital  (fmc-rct) 
    function fmcrct() {
        sisiFMC = svg.polygon(grupGigi,
                [[0, 0], [20, 0], [20, 20], [0, 20]],
                defaultPolygon);
        sisiFMC = $(sisiFMC).data('bagian', 'bawah');
        sisiWajah['fmc'] = sisiFMC;
        sisiWajah['fmc'].attr('stroke-width', '2');
        sisiWajah['fmc'].attr('fill', 'transparent');
        sisiRCT = svg.polygon(grupGigi,
                [[10, 25], [10, 25], [20, 20], [0, 20]],
                defaultPolygon);
        sisiRCT = $(sisiRCT).data('bagian', 'bawah');
        sisiWajah['rct'] = sisiRCT;
        sisiWajah['rct'].attr('fill', 'black');
    }

    // Porcelain crown pada gigi non vital (poc-rct)
    function pocrct() {
        sisiFMC = svg.polygon(grupGigi,
                [[0, 0], [20, 0], [20, 20], [0, 20]],
                defaultPolygon);
        sisiFMC = $(sisiFMC).data('bagian', 'bawah');
        sisiWajah['fmc'] = sisiFMC;
        sisiWajah['fmc'].attr('stroke-width', '2');
        sisiWajah['fmc'].attr('fill', 'transparent');

        sisiRCT = svg.polygon(grupGigi,
                [[10, 25], [10, 25], [20, 20], [0, 20]],
                defaultPolygon);
        sisiRCT = $(sisiRCT).data('bagian', 'bawah');
        sisiWajah['rct'] = sisiRCT;
        sisiWajah['rct'].attr('fill', 'black');

        sisiWajah['atas'].attr('fill', 'url(#poc)');
        sisiWajah['bawah'].attr('fill', 'url(#poc)');
        sisiWajah['tengah'].attr('fill', 'url(#poc)');
        sisiWajah['kiri'].attr('fill', 'url(#poc)');
        sisiWajah['kanan'].attr('fill', 'url(#poc)');
    }

    // Porcelain crown pada gigi vital (poc)
    function poc() {
        sisiFMC = svg.polygon(grupGigi,
                [[0, 0], [20, 0], [20, 20], [0, 20]],
                defaultPolygon);
        sisiFMC = $(sisiFMC).data('bagian', 'bawah');
        sisiWajah['fmc'] = sisiFMC;
        sisiWajah['fmc'].attr('stroke-width', '2');
        sisiWajah['fmc'].attr('fill', 'transparent');

        sisiWajah['atas'].attr('fill', 'url(#poc)');
        sisiWajah['bawah'].attr('fill', 'url(#poc)');
        sisiWajah['tengah'].attr('fill', 'url(#poc)');
        sisiWajah['kiri'].attr('fill', 'url(#poc)');
        sisiWajah['kanan'].attr('fill', 'url(#poc)');
    }

    // Implant + Porcelain crown  (ipx - poc)
    function ipxpoc() {
        sisiFMC = svg.polygon(grupGigi,
                [[0, 0], [20, 0], [20, 20], [0, 20]],
                defaultPolygon);
        sisiFMC = $(sisiFMC).data('bagian', 'bawah');
        sisiWajah['fmc'] = sisiFMC;
        sisiWajah['fmc'].attr('stroke-width', '2');
        sisiWajah['fmc'].attr('fill', 'transparent');

        sisiWajah['atas'].attr('fill', 'url(#poc)');
        sisiWajah['bawah'].attr('fill', 'url(#poc)');
        sisiWajah['tengah'].attr('fill', 'url(#poc)');
        sisiWajah['kiri'].attr('fill', 'url(#poc)');
        sisiWajah['kanan'].attr('fill', 'url(#poc)');

        sisiNON = svg.text(grupGigi, 4, 27, "IPX",
                {fill: 'black', stroke: 'black', strokeWidth: 0.1, style: 'font-size: 6pt;font-weight:bold'});
    }

    // Sisa Akar  (rrx)
    function rrx() {
        sisiRRX = svg.polyline(grupGigi,
                [[5, 5], [10, 25], [15, 0]],
                defaultPolygon);
        sisiRRX = $(sisiRRX).data('bagian', 'bawah');
        sisiWajah['rrx'] = sisiRRX;
        sisiWajah['rrx'].attr('stroke-width', '2');
        sisiWajah['rrx'].attr('fill', 'transparent');
    }

    // Gigi hilang (mis)
    function mis() {
        sisiMIS = svg.polyline(grupGigi,
                [[5, 2], [15, 17]],
                defaultPolygon);
        sisiMIS = $(sisiMIS).data('bagian', 'bawah');
        sisiWajah['mis'] = sisiMIS;
        sisiWajah['mis'].attr('stroke-width', '2');
        sisiWajah['mis'].attr('fill', 'transparent');


        sisiMIS = svg.polyline(grupGigi,
                [[5, 17], [15, 2]],
                defaultPolygon);
        sisiMIS = $(sisiMIS).data('bagian', 'bawah');
        sisiWajah['mis'] = sisiMIS;
        sisiWajah['mis'].attr('stroke-width', '2');
        sisiWajah['mis'].attr('fill', 'transparent');

//        sisiMIS = svg.polyline(grupGigi,
//                [[4, 0], [16, 20]],
//                defaultPolygon);
//        sisiMIS = $(sisiMIS).data('bagian', 'bawah');
//        sisiWajah['mis'] = sisiMIS;
//        sisiWajah['mis'].attr('stroke-width', '2');
//        sisiWajah['mis'].attr('fill', 'transparent');
//
//
//        sisiMIS = svg.polyline(grupGigi,
//                [[4, 20], [16, 0]],
//                defaultPolygon);
//        sisiMIS = $(sisiMIS).data('bagian', 'bawah');
//        sisiWajah['mis'] = sisiMIS;
//        sisiWajah['mis'].attr('stroke-width', '2');
//        sisiWajah['mis'].attr('fill', 'transparent');
    }

    // ParƟ al Denture/ Full Denture (frm =Frame;  acr = Acrylic)
    function frdfld() {
        sisiMIS = svg.polyline(grupGigi,
                [[5, 2], [15, 17]],
                defaultPolygon);
        sisiMIS = $(sisiMIS).data('bagian', 'bawah');
        sisiWajah['mis'] = sisiMIS;
        sisiWajah['mis'].attr('stroke-width', '2');
        sisiWajah['mis'].attr('fill', 'transparent');


        sisiMIS = svg.polyline(grupGigi,
                [[5, 17], [15, 2]],
                defaultPolygon);
        sisiMIS = $(sisiMIS).data('bagian', 'bawah');
        sisiWajah['mis'] = sisiMIS;
        sisiWajah['mis'].attr('stroke-width', '2');
        sisiWajah['mis'].attr('fill', 'transparent');

        svg.text(grupGigi, 0, 25, "FRD/FLD", {fill: 'black', stroke: 'black', strokeWidth: 0.1, style: 'font-size: 3.7pt;font-weight:bold'});
    }
}
;

function renderSvgOdonTindak() {
    //console.log('update render');
//    var aoData = [];
    var penerapanRawatGigi = [];
//    aoData.push({"name": $('meta[name=csrf]').attr("id")
//        , "value": $('meta[name=csrf]').attr("content")});
//    aoData.push({"name": "psn_id"
//        , "value": $("#psn_id").val()});
//    aoData.push({"name": "id"
//        , "value": $("#id").val()});
//    $.ajax({
//        type: "POST",
//        url: base_url('trn_poli_sp/get_trn_odon_tindak'),
//        data: aoData,
//        success: function (resp) {
//            var obj = jQuery.parseJSON(resp);
//            update_csrf(obj);
//            penerapanRawatGigi = obj.data;
////            console.log(penerapanRawatGigi);
//            var svg = $('#odontogram-tindakan').svg('get').clear();
//            var parentGroup = svg.group({transform: 'scale(1.5)'});
//            var dtGigi = vm.dtGigi();
//            for (var i = dtGigi.length - 1; i >= 0; i--) {
//                var gigi = dtGigi[i];
//                var gigiUnwrap = ko.utils.unwrapObservable(gigi);
//                gambarGigiOdonTindak(svg, parentGroup, gigiUnwrap, penerapanRawatGigi);
//            };
//        },
//        error: function (event, textStatus, errorThrown) {
//            swal({
//                title: "Kesalahan!",
//                html: 'Pesan: ' + textStatus + ' , HTTP: ' + errorThrown + " <br> odontogram-tindakan.js",
//                type: "error"
//            }).then((result) => {
//                if (result.value) {
//                    //location.reload();
//                }
//            });
//        }
//    });
    
    penerapanRawatGigi = table_odon_tindak.rows().data();
//    console.log(penerapanRawatGigi);
    var svg = $('#odontogram-tindakan').svg('get').clear();
    var parentGroup = svg.group({transform: 'scale(1.5)'});
    var dtGigi = vm.dtGigi();
    for (var i = dtGigi.length - 1; i >= 0; i--) {
        var gigi = dtGigi[i];
        var gigiUnwrap = ko.utils.unwrapObservable(gigi);
        gambarGigiOdonTindak(svg, parentGroup, gigiUnwrap, penerapanRawatGigi);
    };
}

//View Models
function modelGigiOdonTindak(id, x, y) {
    var self = this;
    //console.log(self);
    self.id = id;
    self.x = x;
    self.y = y;
}
;

function ViewModelOdonTindak() {
    var self = this;

    self.optPengobatan = ko.observableArray([]);
    self.valPengobatan = ko.observable(null);
    self.perawatanDilipih = ko.observableArray([]);

    self.perawatanDihapus = function (perawatan) {
        self.perawatanDilipih.remove(perawatan);
        renderSvgOdonTindak();
    };

    //Mengisi dtGigi
    var dtGigi = [];
    //Gigi kiri
    for (var i = 0; i < 8; i++) {
        dtGigi.push(new modelGigiOdonTindak(18 - i, i * 25, 0));
    }
    for (var i = 3; i < 8; i++) {
        dtGigi.push(new modelGigiOdonTindak(58 - i, i * 25, 1 * 50));
    }
    for (var i = 3; i < 8; i++) {
        dtGigi.push(new modelGigiOdonTindak(88 - i, i * 25, 2 * 50));
    }
    for (var i = 0; i < 8; i++) {
        dtGigi.push(new modelGigiOdonTindak(48 - i, i * 25, 3 * 50));
    }

    //Gigi kanan
    for (var i = 0; i < 8; i++) {
        dtGigi.push(new modelGigiOdonTindak(21 + i, i * 25 + 210, 0));
    }
    for (var i = 0; i < 5; i++) {
        dtGigi.push(new modelGigiOdonTindak(61 + i, i * 25 + 210, 1 * 50));
    }
    for (var i = 0; i < 5; i++) {
        dtGigi.push(new modelGigiOdonTindak(71 + i, i * 25 + 210, 2 * 50));
    }
    for (var i = 0; i < 8; i++) {
        dtGigi.push(new modelGigiOdonTindak(31 + i, i * 25 + 210, 3 * 50));
    }

    self.dtGigi = ko.observableArray(dtGigi);
}
;

vm = new ViewModelOdonTindak();



ko.applyBindings(vm);