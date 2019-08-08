<?php

/* 
 * ***************************************************************
 * Script : list_data.php 
 * Version : 1.0.0
 * Date : Mar 18, 2018 / 10:03:05 PM
 * Author : Pudyasto
 * Email : mr.pudyasto@gmail.com
 * Description : 
 * ***************************************************************
 */

?>
<div class="row">
    <div class="col-lg-12">
        <div class="table-responsive">
            <table class="table table-responsive-sm table-bordered table-hover table-sm DataTables">
                <thead>
                    <tr>
                        <th style="width: 10px;text-align: center;">Kode</th>
                        <th style="width: 100px;text-align: center;">No. Reff</th>
                        <th style="width: 100px;text-align: center;">Tgl. Tran</th>
                        <th style="width: 200px;text-align: center;">Suplier</th>
                        <th style="width: 100px;text-align: center;">Total Harga</th>
                        <th style="text-align: center;">Keterangan</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <th style="width: 10px;text-align: center;">Kode</th>
                        <th style="width: 100px;text-align: center;">No. Reff</th>
                        <th style="width: 100px;text-align: center;">Tgl. Tran</th>
                        <th style="width: 200px;text-align: center;">Suplier</th>
                        <th style="width: 100px;text-align: center;">Total Harga</th>
                        <th style="text-align: center;">Keterangan</th>
                    </tr>
                </tfoot>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>
<script type="text/javascript">
    $(document).ready(function () {
        var column_list = [
            {"data": "kd",
                render: $.fn.dataTable.render.text()
            },
            {"data": "ref_kd",
                render: $.fn.dataTable.render.text()
            },
            {"data": "tgl_trn",
                render: $.fn.dataTable.render.text()
            },
            {"data": "nm_sup",
                render: $.fn.dataTable.render.text()
            },
            {"data": "ttl",
                render: function (data, type, row) {
                    return type === 'export' ? data : numeral(data).format('0,0');
                }

            },
            {"data": "ket",
                render: $.fn.dataTable.render.text()
            }
        ];

        var column_def = [
            {
                "orderable": true,
                "targets": 0
            }
        ];
        
        var order = [[ 0, "desc" ]];
        set_datatable('DataTables', "<?= site_url('trn_beli/json_dgview'); ?>"
        , column_list, column_def, null, order
        , null, null, null, null, null,false);
    });
</script>