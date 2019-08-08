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
                                echo form_label($form['brg_id']['placeholder'], '', array('class' => 'col-sm-12 col-form-label',));
                                echo '<div class="col-sm-12">';
                                echo '<div class="input-group input-group-sm">';
                                echo form_dropdown($form['brg_id']['name'], $form['brg_id']['data']
                                        , $form['brg_id']['value'], $form['brg_id']['attr']);
                                echo '<div class="input-group-append">';
                                    echo '<button class="btn btn-primary btn-sm btn-refersh" type="button">Cari</button>';
                                echo '</div>';
                                echo '</div>';
                                echo form_error('brg_id', '<div class="note">', '</div>');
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
                                    <th style="width: 70px;text-align: center;">Masuk</th>
                                    <th style="width: 70px;text-align: center;">Keluar</th>
                                    <th style="width: 70px;text-align: center;">Sisa</th>
                                    <th style="width: 80px;text-align: center;">Satuan</th>
                                    <th style="text-align: center;">Keterangan</th>
                                </tr>
                            </thead>
                            <tfoot>
                                <tr>
                                    <th>Kode Barang</th>
                                    <th>Nama Barang</th>
                                    <th>Kategori</th>
                                    <th>Tgl. Exp</th>
                                    <th>Masuk</th>
                                    <th>Keluar</th>
                                    <th>Sisa</th>
                                    <th>Satuan</th>
                                    <th>Keterangan</th>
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
        $("#brg_id").select2({
            placeholder: 'Pencarian Barang',
            dropdownAutoWidth: false,
            width: '350px',
            ajax: {
                url: "<?= site_url('r_data/get_m_brg'); ?>",
                type: 'get',
                dataType: 'json',
                delay: 500,
                data: function (params) {
                    var query = {
                        q: params.term,
                        page: params.page || 1,
                        limit: 10
                    };
                    return query;
                },
                processResults: function (data, params) {
                    update_csrf(data);
                    params.page = params.page || 1;

                    return {
                        results: data.items,
                        pagination: {
                            more: (params.page * 5) < data.total_count
                        }
                    };
                },
                cache: true
            },
            escapeMarkup: function (markup) {
                return markup;
            }, // let our custom formatter work
            minimumInputLength: 0,
            templateResult: format_barang, // omitted for brevity, see the source of this page
            templateSelection: format_barang_terpilih // omitted for brevity, see the source of this page
        });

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
                    if(type === 'export'){
                        if (data !== null) {
                            return data;
                        } else {
                            return '';
                        }
                    }else{
                        if (data !== null) {
                            return tgl_id_short(data);
                        } else {
                            return '-';
                        }
                    }
                }
            },
            {"data": "msk",
                render: function (data, type, row) {
                    return type === 'export' ? data : numeral(data).format('0,0');
                }
            },
            {"data": "klr",
                render: function (data, type, row) {
                    return type === 'export' ? data : numeral(data).format('0,0');
                }
            },
            {"data": "sisa",
                render: function (data, type, row) {
                    return type === 'export' ? data : numeral(data).format('0,0');
                }
            },
            {"data": "sat_kd",
                render: $.fn.dataTable.render.text()
            },
            {"data": "ket",
                render: $.fn.dataTable.render.text()
            }
        ];

        var column_def = [
            {
                "orderable": true,
                "targets": 0,
                "visible": false
            },
            {
                "orderable": true,
                "targets": 1,
                "className": "text-center",
                "visible": false
            },
            {
                "orderable": true,
                "targets": 2,
                "className": "text-center",
                "visible": false
            },
            {
                "orderable": true,
                "targets": 3,
                "className": "text-center",
                "visible": true
            },
            {
                "orderable": true,
                "targets": 4,
                "className": "text-right"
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
        ];
        var order = [[0, "asc"]];
        set_datatable('dataTable'
                , "<?= site_url('rpt_stok_opname/json_dgview'); ?>"
                , column_list
                , column_def
                , null
                , order
                , 3
                , null
                , null
                , null
                , false
                , false
                );
        
        $(".btn-refersh").click(function () {
            get_data_table();
        });
        get_data_table();
        function get_data_table() {
            glob_where_datatable = [
                {"name": "brg_id", "value": $('#brg_id').val()}
            ];
            table.ajax.reload();
        }
    });

    function format_barang_terpilih(repo) {
        return repo.text;
    }

    function format_barang(repo) {
        if (repo.loading)
            return "Mencari data ... ";


        var markup = "<div class='select2-result-repository clearfix'>" +
                "<div class='select2-result-repository__meta'>" +
                "<div class='select2-result-repository__title'><b style='font-size: 12px;'>" + repo.text + "</b></div>";

        markup += "<div class='select2-result-repository__statistics'>" +
                "<div class='select2-result-repository__stargazers'> <i class='fa fa-barcode'></i> " + repo.kd + " </div>" +
                "<div class='select2-result-repository__forks'> <i class='fa fa-tag'></i> " + repo.nm_ktg + " | <i class='fa fa-star'></i> " + repo.nm_jns + " </div>" +
                "</div>" +
                "</div></div>";
        return markup;
    }
</script>