<?php
/*
 * ***************************************************************
 * Script : 
 * Version : 
 * Date :
 * Author : Pudyasto Adi W.
 * Email : mr.pudyasto@gmail.com
 * Description : 
 * ***************************************************************
 */
?>
<div class="animated fadeIn">
    <div class="row">
        <div class="col-md-12">
            <div class="m-portlet m-portlet--mobile">
                <div class="m-portlet__head">
                    <div class="m-portlet__head-caption">
                        <div class="m-portlet__head-title">
                            <h3 class="m-portlet__head-text card-title">-</h3>
                        </div>
                    </div>
                    <div class="m-portlet__head-tools">
                        <ul class="m-portlet__nav">
                            <li class="m-portlet__nav-item">
                                <a href="javascript:void(0);" class="m-portlet__nav-link btn btn-outline-primary m-btn--icon m-btn--icon-only m-btn--pill btn-form">
                                    <i class="la la-plus-square"></i>
                                </a>
                            </li>
                            <li class="m-portlet__nav-item">
                                <a href="javascript:void(0);" class="m-portlet__nav-link btn btn-outline-dark m-btn--icon m-btn--icon-only m-btn--pill btn-refersh">
                                    <i class="la la-refresh"></i>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="m-portlet__body">
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="form-group row">
                                <?php
                                echo form_label("Periode", '', array('class' => 'col-sm-12 col-form-label',));
                                echo '<div class="col-sm-12">';
                                echo '<div class="input-group input-group-sm">';
                                echo form_input($input['tgl_trn_awal']);
                                echo '<div class="input-group-append">';
                                echo '<span class="input-group-text" id="basic-addon2">';
                                echo 'S/D';
                                echo '</span>';
                                echo '</div>';
                                echo form_input($input['tgl_trn_akhir']);
                                echo '</div>';
                                echo form_error('tgl_trn_awal', '<div class="note">', '</div>');
                                echo '</div>';
                                ?>
                            </div>
                        </div>
                    </div>
                    <!--begin: Datatable -->
                    <div class="table-responsive">
                        <table class="table table-sm table-striped- table-bordered table-hover table-checkable dataTable">
                            <thead>
                                <tr>
                                    <th style="text-align: center;"></th>
                                    <th style="width: 80px;text-align: center;">Kode Reg</th>
                                    <th style="text-align: center;">Tanggal</th>
                                    <th style="text-align: center;">Nama Pasien</th>
                                    <th style="text-align: center;">Dokter</th>
                                    <th style="text-align: center;">Keterangan</th>
                                    <th style="text-align: center;">Status</th>
                                    <th style="width: 100px;text-align: center;">
                                        <i class="fa fa-th"></i>
                                    </th>
                                </tr>
                            </thead>
                            <tfoot>
                                <tr>
                                    <th>ID</th>
                                    <th>Kode Referensi</th>
                                    <th>Tanggal</th>
                                    <th>Nama Pasien</th>
                                    <th>Dokter</th>
                                    <th>Keterangan</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </tfoot>
                            <tbody></tbody>
                        </table> 
                    </div>
                    <!--end: Datatable -->
                </div>
            </div>
        </div>
        <!--/.col-->
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function () {
        $(".btn-form").click(function () {
            load_url("<?= $form; ?>", "<?= $msg_main ?>", "<?= $msg_detail ?>");
        });
        var column_list = [
            {
                "className": 'details-control',
                "orderable": false,
                "data": null,
                "defaultContent": ''
            },
            {"data": "ref_kd",
                render: $.fn.dataTable.render.text()
            },
            {"data": "tgl_trn",
                render: $.fn.dataTable.render.text()
            },
            {"data": "nm_psn",
                render: $.fn.dataTable.render.text()
            },
            {"data": "nm_dokter",
                render: $.fn.dataTable.render.text()
            },
            {"data": "ket",
                render: $.fn.dataTable.render.text()
            },
            {"data": "ket_aktif",
                render: $.fn.dataTable.render.text()
            },
            {"data": "id",
                render: function (data, type, row) {
                    if (row.s_aktif === "3") {
                        var btn = '<center>' +
                                '<a class="m-portlet__nav-link  btn m-btn m-btn--hover-brand m-btn--icon m-btn--icon-only m-btn--pill"' +
                                'target="_blank"' +
                                'href="<?= site_url("trn_trm_resep/rpt_label/?id="); ?>' + data + '">' +
                                '<i class="fa fa-print"></i>' +
                                '</a>' +
                                '</center>';
                        return btn;
                    } else {
                        var btn = '<center>' +
                                '<a class="btn m-btn btn-outline-info  m-btn--icon m-btn--icon-only m-btn--pill"' +
                                ' onclick="load_url(\'<?= $form; ?>/?id=' + row.id + '\', \'<?= $msg_main ?>\', \'<?= $msg_detail ?>\')"' +
                                'href="javascript:void(0);">' +
                                '<i class="fa fa-file"></i>' +
                                '</a>' +
                                ' | ' +
                                '<a class="btn m-btn btn-outline-danger m-btn--icon m-btn--icon-only m-btn--pill"' +
                                ' onclick="batal_resep(\'' + row.id + '\')"' +
                                'href="javascript:void(0);">' +
                                '<i class="fa fa-times"></i>' +
                                '</a>' +
                                '</center>';
                        return btn;
                    }
                }
            }
        ];
        var column_def = [
            {
                "orderable": false,
                "targets": 0,
                "width": "10px"
            },
            {
                "targets": 7,
                "orderData": [1, 0]
            },
            {
                "orderable": false,
                "targets": 6
            }
        ];

        table_resep = $('.dataTable').DataTable({
            "bProcessing": true,
            "bServerSide": true,
            "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
            "columnDefs": column_def,
            "columns": column_list,
            "order": [[2, "desc"]],
            "fnServerParams": function (aoData) {
                aoData.push({"name": $('meta[name=csrf]').attr("id")
                    , "value": $('meta[name=csrf]').attr("content")});
                aoData.push({"name": "tgl_trn_awal"
                    , "value": $("#tgl_trn_awal").val()});
                aoData.push({"name": "tgl_trn_akhir"
                    , "value": $("#tgl_trn_akhir").val()});
            },
            "fnServerData": function (sSource, aoData, fnCallback) {
                $.ajax({
                    "dataType": 'json',
                    "type": "POST",
                    "url": sSource,
                    "data": aoData,
                    "beforeSend": function () {
                        $(".btn").addClass('disabled');
                    },
                    "success": function (resp) {
                        $(".btn").removeClass('disabled');
                        update_csrf(resp);
                        fnCallback(resp);
                    },
                    "error": function (event, textStatus, errorThrown) {
                        $(".btn").removeClass('disabled');
                        swal({
                            title: "Kesalahan!",
                            html: 'Pesan: Tidak dapat menerima token, halaman akan di reload',
                            type: "info"
                        }).then((result) => {
                            if (result.value) {
                                location.reload();
                            }
                        });
                    }
                });
            },
            "fnRowCallback": function (nRow, aData, iDisplayIndex, iDisplayIndexFull) {
                if (aData.s_aktif === "2")
                {
                    $('td', nRow).css('background-color', 'yellow');
//                    $('td', nRow).css('font-weight', 'bold');
                }
            },
            "sAjaxSource": "<?= site_url('trn_trm_resep/json_dgview'); ?>",
            "sDom": "<'row'<'col-sm-6' ><'col-sm-6 text-right' l> r> t <'row'<'col-sm-6' i><'col-sm-6 text-right' p>> ",
            "oLanguage": {
                "sLengthMenu": "_MENU_",
                "sZeroRecords": "-",
                "sProcessing": "<i class=\"m-loader m-loader--brand\"></i> <span style=\"padding-left: 15px;\">Silahkan Tunggu</span>",
                "sInfo": "_START_ - _END_ / _TOTAL_",
                "sInfoEmpty": "0 - 0 / 0",
                "infoFiltered": "(_MAX_)",
                "oPaginate": {
                    "sPrevious": "<i class='fa fa-angle-double-left'></i>",
                    "sNext": "<i class='fa fa-angle-double-right'></i>"
                }
            }
        });

        $('.dataTable').tooltip({
            selector: "[data-toggle=tooltip]",
            container: "body"
        });

        // Add event listener for opening and closing details
        $('.dataTable tbody').on('click', 'td.details-control', function () {
            var tr = $(this).closest('tr');
            var row = table_resep.row(tr);
//            console.log(row.data());
            if (row.child.isShown()) {
                // This row is already open - close it
                row.child.hide();
                tr.removeClass('shown');
            } else {
                // Open this row
                row.child(format(row.data())).show();
                //format(row.data());
                tr.addClass('shown');
            }
        });

        $('.dataTable tfoot th').each(function () {
            var title = $('.dataTable tfoot th').eq($(this).index()).text();
            if (title !== "Aksi" && title !== "ID") {
                $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
            } else {
                $(this).html('');
            }
        });

        table_resep.columns().every(function () {
            var that = this;
            $('input', this.footer()).on('keyup change', function (ev) {
                //if (ev.keyCode == 13) { //only on enter keypress (code 13)
                that
                        .search(this.value)
                        .draw();
                //}
            });
        });

        $(".btn-refersh").click(function () {
            table_resep.ajax.reload();
        });

        $('#tgl_trn_awal').on("changeDate", function (e) {
            table_resep.ajax.reload();
        });

        $('#tgl_trn_akhir').on("changeDate", function (e) {
            table_resep.ajax.reload();
        });

        function format(d) {
            var tdetail = '<div style="margin-left: 35px;"><table class="table table-bordered table-hover" >' +
                    '<thead>' +
                    '<tr style="background-color: #5867dd;color: #fff;">' +
                    '<th style="text-align: center;width:10px;">No.</th>' +
                    '<th style="text-align: center;width:10px;">Racikan</th>' +
                    '<th style="text-align: center;">Nama Obat</th>' +
                    '<th style="text-align: center;width:80px;">Qty</th>' +
                    '<th style="text-align: center;width:200px;">Aturan Minum</th>' +
                    '<th style="text-align: center;width:200px;">Dosis</th>' +
                    '</tr>' +
                    '</thead><tbody>';
            var no = 1;
            if (d.detail.length > 0) {
                $.each(d.detail, function (key, data) {
                    tdetail += '<tr>' +
                            '<td style="text-align: left;">' + no + '</td>' +
                            '<td style="text-align: left;">' + data.is_racikan + '</td>' +
                            '<td style="text-align: left;">' + data.nm_brg + '</td>' +
                            '<td style="text-align: right;">' + numeral(data.qty).format('0,0') + ' ' + data.sat_kd + '</td>' +
                            '<td style="text-align: left;">' + data.aturan + '</td>' +
                            '<td style="text-align: left;">' + data.dosis + '</td>' +
                            '<td style="text-align: center;"></td>' +
                            '</tr>';
                    no++;
                });

            }
            return tdetail;
        }
    });
    

        function batal_resep(id) {
            swal({
                title: "Konfirmasi Batal Resep",
                text: "Data yang dibatalkan, tidak dapat dikembalikan!",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#c9302c",
                confirmButtonText: "Ya, Lanjutkan",
                cancelButtonText: "Tidak, Batalkan"
            }).then((result) => {
                if (result.value) {
                    $.ajax({
                        type: "POST",
                        url: "<?=site_url("trn_trm_resep/batal_resep");?>",
                        data: {"id": id
                            , "stat": "cancel"
                            , "<?= $this->security->get_csrf_token_name(); ?>": $('meta[name=csrf]').attr("content")
                        },
                        success: function (resp) {
                            var obj = jQuery.parseJSON(resp);
                            update_csrf(obj);
                            if (obj.state === "1") {
                                table_resep.ajax.reload();
                                swal({
                                    title: obj.title,
                                    html: obj.msg,
                                    type: "success"
                                }).then((result) => {
                                    if (result.value) {

                                    }
                                });
                            } else {
                                swal({
                                    title: obj.title,
                                    html: obj.msg,
                                    type: "error"
                                }).then((result) => {
                                    if (result.value) {

                                    }
                                });
                            }
                        },
                        error: function (event, textStatus, errorThrown) {
                            swal({
                                title: "Kesalahan!",
                                html: 'Pesan: ' + textStatus + ' , HTTP: ' + errorThrown,
                                type: "error"
                            }).then((result) => {
                                if (result.value) {
                                    //location.reload();
                                }
                            });
                        }
                    });
                }
            });
        }
</script>