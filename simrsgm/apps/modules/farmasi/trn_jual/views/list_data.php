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
                        <th style="width: 200px;text-align: center;">Pelanggan</th>
                        <th style="width: 100px;text-align: center;">Total Harga</th>
                        <th style="text-align: center;">Keterangan</th>
                        <th style="min-width: 50px;width: 50px;text-align: center;">
                            <i class="fa fa-th"></i>
                        </th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <th style="width: 10px;text-align: center;">Kode</th>
                        <th style="width: 100px;text-align: center;">No. Reff</th>
                        <th style="width: 100px;text-align: center;">Tgl. Tran</th>
                        <th style="width: 200px;text-align: center;">Pelanggan</th>
                        <th style="width: 100px;text-align: center;">Total Harga</th>
                        <th style="text-align: center;">Keterangan</th>
                        <th>Aksi</th>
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
            {"data": "nm_pel",
                render: $.fn.dataTable.render.text()
            },
            {"data": "ttl",
                render: function (data, type, row) {
                    return type === 'export' ? data : numeral(data).format('0,0');
                }

            },
            {"data": "ket",
                render: $.fn.dataTable.render.text()
            },  
            {"data": "id",
                render: function (data, type, row) {
                    var btn = '<center>' +
                            '<button class="btn btn-outline-danger btn-sm"' +
                            ' onclick="hapus(\'' + data + '\');"' +
                            ' type="button">' +
                            '<i class="fa fa-trash"></i>' + 
                            '</button>'+
                            '</center>';
                    return btn;
                }
            }
        ];

        var column_def = [
            {
                "orderable": true,
                "targets": 0
            }
        ];
        
        var order = [[ 0, "desc" ]];
        set_datatable('DataTables', "<?= site_url('trn_jual/json_dgview'); ?>"
        , column_list, column_def, null, order
        , null, null, null, null, null,false);
    });
    
    function hapus(id){
        swal({
            title: "Lanjutkan menghapus data ?",
            text: "Data yang dihapus tidak dapat dikembalikan lagi!",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Ya, Lanjutkan!",
            cancelButtonText: "Tidak, Batalkan Saja!",
            closeOnConfirm: false
        }).then((result) => {
            if (result.value) {
                var submit = "<?= site_url('trn_jual/hapus');?>"; 
                $.ajax({
                    type: "POST",
                    url: submit,
                    data: {"id":id,"stat":"delete",
                    "<?= $this->security->get_csrf_token_name(); ?>": $('meta[name=csrf]').attr("content")
                    },
                    success: function(resp){   
                        var obj = jQuery.parseJSON(resp);
                        update_csrf(obj);
                        if(obj.state==="1"){
                            swal("Deleted!", "Data berhasil di hapus.", "success");
                            table.ajax.reload();
                        }else{
                            swal("Deleted!", obj.msg, "error");
                        }
                    },
                    error:function(event, textStatus, errorThrown) {
                        swal("Error !", 'Error Message: ' + textStatus + ' , HTTP Error: ' + errorThrown, "error");
                    }
                });
            }
        });
    }
</script>