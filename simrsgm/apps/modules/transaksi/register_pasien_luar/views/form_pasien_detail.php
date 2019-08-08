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
foreach ($psn as $v_psn) {
    $tgl_trn = $v_psn['tgl_trn'];
    $psn_id = $v_psn['psn_luar_id'];
?>

<div class="m-portlet m-portlet--head-overlay m-portlet--full-height   m-portlet--rounded-force">
    <div class="m-portlet__head m-portlet__head--fit">
        <div class="m-portlet__head-caption">
            <div class="m-portlet__head-title">
                <h3 class="m-portlet__head-text m--font-light">
                    Status Pasien : <?=$v_psn['ket_stat'];?>
                </h3>
            </div>
        </div>
    </div>
    <div class="m-portlet__body">
        <div class="m-widget28">
            <div class="m-widget28__pic m-portlet-fit--sides"></div>
            <div class="m-widget28__container">
                <!-- begin::Nav pills -->
                <ul class="m-widget28__nav-items nav nav-pills nav-fill" role="tablist">
                    <li class="m-widget28__nav-item nav-item">
                        <a class="nav-link active show" data-toggle="pill" href="#menu11">
                            <span>
                                <i class="flaticon-user"></i>
                            </span>
                            <span>
                                Data Pasien
                            </span>
                        </a>
                    </li>
                    <li class="m-widget28__nav-item nav-item">
                        <a class="nav-link" data-toggle="pill" href="#menu21">
                            <span>
                                <i class="flaticon-imac"></i>
                            </span>
                            <span>
                                Poli Yang Dipilih
                            </span>
                        </a>
                    </li>
                    <li class="m-widget28__nav-item nav-item">
                        <a class="nav-link" data-toggle="pill" href="#menu31">
                            <span>
                                <i class="flaticon-list"></i>
                            </span>
                            <span>
                                Riwayat Pasien
                            </span>
                        </a>
                    </li>
                </ul>
                <!-- end::Nav pills --> 
                <!-- begin::Tab Content -->
                <div class="m-widget28__tab tab-content">
                    <div id="menu11" class="m-widget28__tab-container tab-pane active show">
                        <div class="m-widget28__tab-items">
                            <div class="m-widget28__tab-item">
                                <span>
                                    Nama Pasien
                                </span>
                                <span>
                                    <?=$v_psn['nm_psn'];?>
                                </span>
                            </div>
                            <div class="m-widget28__tab-item">
                                <span>
                                    No. RM
                                </span>
                                <span>
                                    <?=$v_psn['kd_psn'];?>
                                </span>
                            </div>
                            <div class="m-widget28__tab-item">
                                <span>
                                    Alamat
                                </span>
                                <span>
                                    <?=$v_psn['almt'];?>
                                </span>
                            </div>
                            <div class="m-widget28__tab-item">
                                <span>
                                    No. Telp
                                </span>
                                <span>
                                    <?=$v_psn['telp'];?>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div id="menu21" class="m-widget28__tab-container tab-pane fade">
                        <div class="m-widget28__tab-items">
                            <div class="m-widget28__tab-item">
                                <span>
                                    No. Pendaftaran
                                </span>
                                <span>
                                    <?=$v_psn['kd_tran'];?>
                                </span>
                            </div>
                            <div class="m-widget28__tab-item">
                                <span>
                                    Nama Poli
                                </span>
                                <span>
                                    <?=$v_psn['nm_poli'];?>
                                </span>
                            </div>
                            <div class="m-widget28__tab-item">
                                <span>
                                    Poli Center - Departemen
                                </span>
                                <span>
                                    <?=$v_psn['nm_poli_center']." - ".$v_psn['nm_poli_dept'];?>
                                </span>
                            </div>
                            <div class="m-widget28__tab-item">
                                <span>
                                    Nama Bangsal
                                </span>
                                <span>
                                    <?=$v_psn['nm_bangsal'];?>
                                </span>
                            </div>
                            <div class="m-widget28__tab-item">
                                <span>
                                    Dokter (Petugas Medis)
                                </span>
                                <span>
                                    <?=$v_psn['nm_peg'];?>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div id="menu31" class="m-widget28__tab-container tab-pane fade">
                        <div class="m-widget28__tab-items">
                            <div class="table-responsive">
                                <table class="table table-sm table-striped- table-bordered table-hover table-checkable table-history">
                                    <thead>
                                        <tr>
                                            <th style="min-width: 100px;width: 100px;text-align: center;">No. Reg</th>
                                            <th style="min-width: 100px;width: 100px;text-align: center;">No. RM</th>
                                            <th style="text-align: center;">Nama Pasien</th>
                                            <th style="min-width: 150px;width: 150px;text-align: center;">Tanggal Kunjung</th>
                                            <th style="min-width: 150px;width: 100px;text-align: center;">Poli</th>
                                            <th style="text-align: center;">Dokter</th>
                                            <th style="min-width: 150px;text-align: center;">Status</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <th>No. Reg</th>
                                            <th>No. RM</th>
                                            <th>Nama Pasien</th>
                                            <th>Tanggal Kunjung</th>
                                            <th>Poli</th>
                                            <th>Dokter</th>
                                            <th>Status</th>
                                        </tr>
                                    </tfoot>
                                    <tbody></tbody>
                                </table> 
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end::Tab Content -->
            </div>
        </div>
    </div>
</div>
<?php
}
?> 

<div class="modal-footer">
    <button type="button" class="btn btn-outline-secondary m-btn--pill btn-sm" data-dismiss="modal" aria-label="Close">
        Batal
    </button>
</div>


<script type="text/javascript">
    $(document).ready(function () {        
        var column_list = [
            {"data": "kd_tran",
                render: function (data, type, row) {
                    return "#"+data;
                }
            },
            {"data": "kd_psn",
                render: $.fn.dataTable.render.text()
            },
            {"data": "nm_psn",
                render: $.fn.dataTable.render.text()
            },
            {"data": "tgl_trn",
                render: $.fn.dataTable.render.text()
            },
            {"data": "nm_poli",
                render: $.fn.dataTable.render.text()
            },
            {"data": "nm_peg",
                render: $.fn.dataTable.render.text()
            },
            {"data": "ket_stat",
                render: function (data, type, row) {
                    if(row.ket_batal){
                        return data+"<br><i><small>"+row.ket_batal+"<small></i>";
                    }else{
                        return data;
                    }
                }
            }
        ];

        var column_def = [
            {
                "orderable": true,
                "targets": 0,
                "width": "10px"
            }
        ];



        table_history = $('.table-history').DataTable({
            "bProcessing": true,
            "bServerSide": true,
            "lengthMenu": [[-1], ["All"]],
            "columnDefs": column_def,
            "columns": column_list,
            "order": [[1, "desc"]],
            "fnServerParams": function (aoData) {
                aoData.push({"name": $('meta[name=csrf]').attr("id")
                    , "value": $('meta[name=csrf]').attr("content")});
                aoData.push({"name": "tgl_trn"
                    , "value": "<?=@$tgl_trn;?>"});
                aoData.push({"name": "psn_id"
                    , "value": "<?=@$psn_id;?>"});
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
                if (aData.debet !== aData.kredit)
                {
                    $('td', nRow).css('background-color', '#f4516c');
                    $('td', nRow).css('font-weight', 'bold');
                }
            },
            "sAjaxSource": "<?= site_url('register_pasien_luar/json_dgview'); ?>",
            "sDom": "<'row'<'col-sm-6' i><'col-sm-6 text-right' > r> t <'row'<'col-sm-6'><'col-sm-6 text-right'>> ",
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

        // Add event listener for opening and closing details
        $('.dataTable tbody').on('click', 'td.details-control', function () {
            var tr = $(this).closest('tr');
            var row = table_history.row(tr);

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

        table_history.columns().every(function () {
            var that = this;
            $('input', this.footer()).on('keyup change', function (ev) {
                //if (ev.keyCode == 13) { //only on enter keypress (code 13)
                that
                        .search(this.value)
                        .draw();
                //}
            });
        });
    });
</script>