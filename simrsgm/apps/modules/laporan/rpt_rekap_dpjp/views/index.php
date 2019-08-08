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
                    </div>
                    <!--begin: Datatable -->
                    <div class="table-responsive">
                        <table class="table table-sm table-striped- table-bordered table-hover table-checkable dataTable">
                            <thead>
                                <tr>
                                    <th style="width: 60px;text-align: center;">
                                        Tanggal
                                    </th>
                                    <th style="width: 180px;text-align: center;">Nama DPJP</th>
                                    <th style="width: 80px;text-align: center;">No. RM</th>
                                    <th style="width: 140px;text-align: center;">Nama Pasien</th>
                                    <th style="text-align: center;">Nama Terapi</th>
                                    <th style="width: 100px;text-align: center;">Jasa Medis</th>
                                    <th style="width: 100px;text-align: center;">Diskon</th>
                                    <th style="width: 100px;text-align: center;">Sub Total</th>
                                </tr>
                                <tr class="search">
                                    <th>Tanggal</th>
                                    <th>Nama DPJP</th>
                                    <th>No. RM</th>
                                    <th>Nama Pasien</th>
                                    <th>Nama Terapi</th>
                                    <th>Jasa Medis</th>
                                    <th>Diskon</th>
                                    <th>Sub Total</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                            <tfoot>
                                <tr>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th style="text-align: right;">Total</th>
                                    <th style="text-align: right;">0</th>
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
            {"data": "tgl_trn",
                render: function (data, type, row) {
                    return type === 'export' ? data : tgl_id_short(data);
                }
            },
            {"data": "peg_nm",
                render: $.fn.dataTable.render.text()
            },
            {"data": "psn_kd",
                render: $.fn.dataTable.render.text()
            },
            {"data": "psn_nm",
                render: $.fn.dataTable.render.text()
            },
            {"data": "trp_nm",
                render: function (data, type, row) {
                    if(data.substring(0, 1)===","){
                        return data.substring(1, data.length);
                    }else{
                        return data;
                    }
                }
            },
            {"data": "jasmed",
                render: function (data, type, row) {
                    return type === 'export' ? data : numeral(data).format('0,0');
                }
            },
            {"data": "diskon",
                render: function (data, type, row) {
                    return type === 'export' ? data : numeral(data).format('0,0');
                }
            },
            {"data": "jasmed_bersih",
                render: function (data, type, row) {
                    return type === 'export' ? data : numeral(data).format('0,0');
                }
            }
        ];

        var column_def = [
            {
                "orderable": true,
                "targets": 0
            },
            {
                "orderable": true,
                "targets": 3,
                "className": "text-left"
            },
            {
                "orderable": true,
                "targets": 5,
                "className": "text-right"
            },
            {
                "orderable": true,
                "targets": 6,
                "className": "text-right"
            },
            {
                "orderable": true,
                "targets": 7,
                "className": "text-right"
            }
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
            },
            buttons: [
                {
                    extend: 'copy',
                    exportOptions: {orthogonal: 'export'},
                    className: 'btn btn-default btn-sm m-btn m-btn m-btn--icon m-btn--pill'
                },
                {
                    extend: 'excel',
                    exportOptions: {orthogonal: 'export'},
                    footer: true,
                    className: 'btn btn-success btn-sm m-btn m-btn m-btn--icon m-btn--pill bg-success'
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
                        .column(7)
                        .data()
                        .reduce(function (a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);

                // Update footer
                $(api.column(7).footer()).html(
                        numeral(total).format('0,0')
                        );
            },
            "sAjaxSource": "<?= site_url('rpt_rekap_dpjp/json_dgview'); ?>",
            "sDom": "<'row'<'col-sm-6' B><'col-sm-6 text-right' i> r> t <'row'<'col-sm-6' i><'col-sm-6 text-right'>> ",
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

        $('.dataTable .search th').each(function () {
            var title = $('.dataTable .search th').eq($(this).index()).text();
            if (title !== "Aksi" && title !== "ID") {
                $(this).html('<input type="text" class="form-control form-control-sm form-datatable" style="width:100%;border-radius: 0px;" placeholder="Cari ' + title + '" />');
            } else {
                $(this).html('');
            }
        });

        dataTable.columns().every(function () {
            var that = this;
            console.log(this.header());
            $('input',this.header()).on('keyup change', function (ev) {
                that.search(this.value).draw();
            });
        });

        $('#periode_awal').on("changeDate", function (e) {
            dataTable.ajax.reload();
        });
        $('#periode_akhir').on("changeDate", function (e) {
            dataTable.ajax.reload();
        });
        $(".btn-refersh").click(function () {
            dataTable.ajax.reload();
        });
    });
</script>