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
                                echo '<div class="col-sm-12">';
                                echo '<label class="m-checkbox  m-checkbox--focus">';
                                echo form_input($form['stok']);
                                echo $form['stok']['placeholder'];
                                echo '<span></span>';
                                echo '</label>';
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
                                    <th style="width: 100px;text-align: center;">
                                        Kode Barang
                                    </th>
                                    <th style="text-align: center;">Nama Barang</th>
                                    <th style="width: 130px;text-align: center;">Kategori</th>
                                    <th style="width: 80px;text-align: center;">Tgl. Exp</th>
                                    <th style="width: 70px;text-align: center;">Jumlah</th>
                                    <th style="width: 80px;text-align: center;">Satuan</th>
                                    <th style="width: 120px;text-align: center;">Harga Satuan Bersih</th>
                                </tr>
                            </thead>
                            <tfoot>
                                <tr>
                                    <th>Kode Barang</th>
                                    <th>Nama Barang</th>
                                    <th>Kategori</th>
                                    <th>Tgl. Exp</th>
                                    <th>Jumlah</th>
                                    <th>Satuan</th>
                                    <th>Harga Satuan Bersih</th>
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
        glob_where_datatable = "";
        var column_list = [
            {"data": "kd",
                render: $.fn.dataTable.render.text()
            },
            {"data": "nm",
                render: $.fn.dataTable.render.text()
            },
            {"data": "ktg_nm",
                render: $.fn.dataTable.render.text()
            },
            {"data": "tgl_exp",
                render: function (data, type, row) {
                    if(data!==null){
                        return tgl_id_short(data);
                    }else{
                        return '-';
                    }
                }
            },
            {"data": "qty",
                render: function (data, type, row) {
                    return type === 'export' ? data : numeral(data).format('0,0');
                }
            },
            {"data": "sat_kd",
                render: $.fn.dataTable.render.text()
            },
            {"data": "hrg_stp",
                render: function (data, type, row) {
                    return type === 'export' ? data : numeral(data).format('0,0') + "/" + row.sat_kd;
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
                "className": "text-center"
            },
            {
                "orderable": true,
                "targets": 4,
                "className": "text-right"
            },
            {
                "orderable": true,
                "targets": 5
            },
            {
                "orderable": true,
                "targets": 6,
                "className": "text-right"
            }
        ];
        var order = [[0, "asc"]];
        set_datatable('dataTable'
                , "<?= site_url('rpt_stok/json_dgview'); ?>"
                , column_list
                , column_def
                , null
                , order
                , null
                , null
                , null
                , null
                , null
                , false
                );
        
        $('#stok').click(function(){
            get_data_table();
        });
        $(".btn-refersh").click(function () {
            get_data_table();
        });
        get_data_table();
        function get_data_table() {
             var stok = "";
            if ($('#stok').is(':checked')) {
                stok = true;
            };
            glob_where_datatable = [
                {"name": "stok", "value": stok}
            ];
            table.ajax.reload();
        }
    });
</script>