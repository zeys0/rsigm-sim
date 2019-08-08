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
                                <a href="javascript:void(0);" class="m-portlet__nav-link btn btn-sm btn-secondary m-btn m-btn--pill btn-sm btn-refersh">
                                    <i class="flaticon-refresh"></i> Refresh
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
                                echo form_input($form['periode_awal']);
                                echo '<div class="input-group-append">';
                                echo '<span class="input-group-text" id="basic-addon2">';
                                echo 'S/D';
                                echo '</span>';
                                echo '</div>';
                                echo form_input($form['periode_akhir']);
                                echo '</div>';
                                echo form_error('periode_awal', '<div class="note">', '</div>');
                                echo '</div>';
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group row">
                                <?php
                                echo form_label($form['peg_id']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                                echo '<div class="col-sm-12">';
                                echo form_dropdown($form['peg_id']['name']
                                        , $form['peg_id']['data']
                                        , $form['peg_id']['value']
                                        , $form['peg_id']['attr']);
                                echo form_error('peg_id', '<div class="note">', '</div>');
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
                                    <th style="width: 10px;text-align: center;">Kd Reff.</th>
                                    <th style="width: 130px;text-align: center;">Tanggal</th>
                                    <th style="width: 90px;text-align: center;">No. RM</th>
                                    <th style="width: 250px;text-align: center;">Nama Pasien</th>
                                    <th style="text-align: center;">Tindakan</th>
                                    <th style="width: 130px;text-align: center;">Nama Dokter</th>
                                    <th style="width: 70px;text-align: center;">Jasmed</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                            <tfoot>
                                <tr>
                                    <th></th>
                                    <th></th>                                    
                                    <th></th>
                                    <th></th>
                                    <th style="text-align: right;">Total Sebelum PPh</th>
                                    <th></th>
                                    <th style="text-align: right;" id="total_kotor"></th>
                                </tr>
                                <tr>
                                    <th></th>
                                    <th></th>                                    
                                    <th></th>
                                    <th></th>
                                    <th style="text-align: right;">DPP</th>
                                    <th></th>
                                    <th style="text-align: right;" id="rupiah_dpp"></th>
                                </tr>
                                <tr>
                                    <th></th>
                                    <th></th>                                    
                                    <th></th>
                                    <th></th>
                                    <th style="text-align: right;">PPh 5%</th>
                                    <th></th>
                                    <th style="text-align: right;" id="rupiah_pph"></th>
                                </tr>
                                <tr>
                                    <th></th>
                                    <th></th>                                    
                                    <th></th>
                                    <th></th>
                                    <th style="text-align: right;">Total Setelah PPh</th>
                                    <th></th>
                                    <th style="text-align: right;" id="total_bersih"></th>
                                </tr>
                            </tfoot>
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
        var column_list = [
            {"data": "kd_tran",
                render: $.fn.dataTable.render.text()
            },
            {"data": "tgl_trn",
                "searchable": false,
                render: function (data, type, row) {
                    return type === 'export' ? data : tgl_id_short(data);
                }
            },
            {"data": "kd_psn",
                render: $.fn.dataTable.render.text()
            },
            {"data": "nm_psn",
                render: $.fn.dataTable.render.text()
            },
            {"data": "item_nm",
                render: $.fn.dataTable.render.text()
            },
            {"data": "nm",
                render: $.fn.dataTable.render.text()
            },
            {"data": "jasmed",
                "searchable": false,
                render: function (data, type, row) {
                    return type === 'export' ? data : numeral(data).format('0,0');
                }
            },
        ];

        var column_def = [
            {
                "orderable": false,
                "targets": 0
            },
            {
                "targets": 1,
            },
            {
                "targets": 3,
                "className": "text-left"
            },
            {
                "targets": 5,
                "className": "text-right"
            },
            {
                "targets": 6,
                "className": "text-right"
            },
        ];

        dataTable = $('.dataTable').DataTable({
            "bProcessing": true,
            "bServerSide": true,
            "lengthMenu": [[-1], ["All"]],
            "columnDefs": column_def,
            "columns": column_list,
            "order": [[1, "asc"], [0, "asc"]],
            "fnServerParams": function (aoData) {
                aoData.push({"name": $('meta[name=csrf]').attr("id")
                    , "value": $('meta[name=csrf]').attr("content")});
                aoData.push({"name": "periode_awal", "value": $("#periode_awal").val()});
                aoData.push({"name": "periode_akhir", "value": $("#periode_akhir").val()});
                aoData.push({"name": "peg_id", "value": $("#peg_id").val()});
            },
            buttons: [
                {
                    extend: 'copy',
                    exportOptions: {orthogonal: 'export'},
                    className: 'btn btn-default btn-sm m-btn m-btn m-btn--icon m-btn--pill'
                },
                {
                    text: 'Excel',
                    className: 'btn btn-success btn-sm m-btn m-btn m-btn--icon m-btn--pill bg-success',
                    action: function (e, dt, node, config) {
                        submit();
                    }
                }
            ],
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
                if (aData.debet !== aData.kredit)
                {
                    $('td', nRow).css('background-color', '#f4516c');
                    $('td', nRow).css('font-weight', 'bold');
                }
            },
            "footerCallback": function (row, data, start, end, display) {
                var api = this.api(), data;

                // Remove the formatting to get integer data for summation
                var intVal = function (i) {
                    return typeof i === 'string' ?
                            i.replace(/[\$,]/g, '') * 1 :
                            typeof i === 'number' ?
                            i : 0;
                };

                // Total over all pages
                total = api
                        .column(6)
                        .data()
                        .reduce(function (a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);

                // Update footer
                $("#total_kotor").html(numeral(total).format('0,0'));
                var rupiah_dpp = 0;
                var rupiah_pph = 0;
                if (total <= 50000000) {
                    rupiah_dpp = (50 / 100) * total;
                } else {
                    rupiah_dpp = (5 / 100) * total;
                }
                
                if (total <= 50000000) {
                    rupiah_pph = (5 / 100) * rupiah_dpp;
                } else {
                    rupiah_pph = (5 / 100) * rupiah_dpp;
                }
                
                $("#rupiah_dpp").html(numeral(rupiah_dpp).format('0,0'));
                
                $("#rupiah_pph").html(numeral(rupiah_pph).format('0,0'));
                $("#total_bersih").html(numeral(Number(total) - Number(rupiah_pph)).format('0,0'));

            },
            "sAjaxSource": "<?= site_url('rpt_pendapatan_radiologi/json_dgview'); ?>",
            "sDom": "<'row'<'col-sm-6' B><'col-sm-6 text-right' f> r> t <'row'<'col-sm-6' i><'col-sm-6 text-right'>> ",
            "oLanguage": {
                "sLengthMenu": "_MENU_",
                "sZeroRecords": "Tidak ada data",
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

        $('#periode_awal').on("changeDate", function (e) {
            dataTable.ajax.reload();
        });
        $('#periode_akhir').on("changeDate", function (e) {
            dataTable.ajax.reload();
        });
        $('#peg_id').change(function (e) {
            dataTable.ajax.reload();
        });
        $(".btn-refersh").click(function () {
            dataTable.ajax.reload();
        });

        function submit() {
            var periode_awal = $("#periode_awal").val();
            var periode_akhir = $("#periode_akhir").val();
            
            $.ajax({
                type: "POST",
                url: "<?= site_url('rpt_pendapatan_radiologi/submit'); ?>",
                data: {"periode_awal": periode_awal
                    , "periode_akhir": periode_akhir
                    , "<?= $this->security->get_csrf_token_name(); ?>": $('meta[name=csrf]').attr("content")},
                beforeSend: function () {
                    $('.btn').attr('disabled', true);
                },
                success: function (resp) {
                    $('.btn').attr('disabled', false);
                    var obj = jQuery.parseJSON(resp);
                    update_csrf(obj);
                    if (obj.state === "1") {
                        swal({
                            title: obj.title,
                            html: obj.msg,
                            type: "success"
                        }).then((result) => {
                            if (result.value) {
                                var win = window.open(base_url("files/" + obj.filename), '_blank');
                                if (win) {
                                    //Browser has allowed it to be opened
                                    win.focus();
                                } else {
                                    //Browser has blocked it
                                    alert('Please allow popups for this website');
                                }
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
                    $('.btn').attr('disabled', false);
                    swal({
                        title: "Kesalahan!",
                        html: 'Pesan: ' + textStatus + ' , HTTP: ' + errorThrown,
                        type: "error"
                    }).then((result) => {
                        if (result.value) {

                        }
                    });
                }
            });
        }
    });
</script>