@extends('layouts.master')

@section('css')
<style>
    .badge-stok-rendah {
        background-color: #f9a825;
        color: #fff;
    }

    .badge-stok-habis {
        background-color: #e53935;
        color: #fff;
    }

    .badge-stok-aman {
        background-color: #43a047;
        color: #fff;
    }

    #tabel-data td[rowspan] {
        vertical-align: middle !important;
        font-weight: 600;
        background: #fafafa;
    }
</style>
@endsection

@section('body')

<div class="panel-header bg-primary-gradient">
    <div class="page-inner py-5">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
            <div>
                <h2 class="text-white pb-2 fw-bold">Stock Opname</h2>
            </div>
        </div>
    </div>
</div>

<div class="page-inner mt--5">
    <div class="row mt--2">
        <div class="col-md-12">
            <div class="card full-height">
                <div class="card-body">

                    <!-- Filter -->
                    <div class="mb-3">
                        <label class="font-weight-bold d-block mb-2">Stock</label>
                        <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">

                            <select id="filter-stock" class="form-control" style="width:120px;">
                                <option value="tersedia">Masih</option>
                                <option value="kosong">Kosong</option>
                            </select>

                            <button id="btn-filter" class="btn btn-outline-success">
                                <i class="icon-magnifier"></i> Cari
                            </button>

                            <div class="ml-auto">
                                <button type="button" id="btn-export-tbl" class="btn btn-success mr-2"
                                    style="width:180px;">
                                    <i class="fas fa-file-excel"></i> Export to Excel
                                </button>
                            </div>

                        </div>
                    </div>

                    <div class="table-responsive">
                        <table id="tabel-data" class="display table cell-border" width="100%">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Tanggal</th>
                                    <th>Nama Barang</th>
                                    <th>Merk</th>
                                    <th>Total Stock</th>
                                    <th>No. Batch</th>
                                    <th>Satuan</th>
                                    <th>Jumlah</th>
                                    <th>Kategori</th>
                                    <th>Exp. Date</th>
                                    <th>Supplier</th>
                                    <th><i class="icon-grid"></i></th>
                                </tr>
                            </thead>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Update Stock Opname + Riwayat (satu modal) -->
<div class="modal fade" id="modal-update-opname" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">

            <div class="modal-header" style="background-color:#31CE36; color:#fff;">
                <h4 class="modal-title fw-bold">Update Stock Opname</h4>
                <button type="button" class="close" data-dismiss="modal">
                    <span style="color:#fff;">×</span>
                </button>
            </div>

            <div class="modal-body">

                <!-- FORM UPDATE -->
                <form id="form-opname" data-parsley-validate>
                    {{ csrf_field() }}

                    <!-- Tanggal -->
                    <div class="form-group">
                        <label class="font-weight-bold">Tanggal</label>
                        <div class="input-group" style="max-width:220px;">
                            <input type="text" id="opn-tanggal" class="form-control" readonly>
                            <div class="input-group-append">
                                <span class="input-group-text"><i class="icon-calendar"></i></span>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="font-weight-bold">Nama Barang</label>
                                <input type="text" id="opn-nama-obat" class="form-control bg-light" readonly>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="font-weight-bold">Merk</label>
                                <input type="text" id="opn-merek" class="form-control bg-light" readonly>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="font-weight-bold">No. Batch</label>
                                <input type="text" id="opn-batch" class="form-control bg-light" readonly>
                                <input type="hidden" id="opn-master-obat-id">
                                <input type="hidden" id="opn-nomor-batch">
                                <input type="hidden" id="opn-expired-date">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="font-weight-bold">Supplier</label>
                                <input type="text" id="opn-supplier" class="form-control bg-light" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold">Stock Sebelumnya</label>
                                <input type="text" id="opn-stock-sebelumnya" class="form-control bg-light" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold">
                                    Stock Saat Ini <span class="text-danger">*</span>
                                </label>
                                <input type="number" id="opn-stock-fisik" class="form-control" min="0"
                                    placeholder="Masukkan jumlah fisik hasil hitung" required
                                    data-parsley-errors-messages-disabled>
                                <small class="text-muted mt-1 d-block">
                                    Selisih: <strong id="opn-selisih" class="ml-1">-</strong>
                                </small>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Notes</label>
                        <textarea id="opn-notes" class="form-control" rows="2"
                            placeholder="Keterangan tambahan (opsional)"></textarea>
                    </div>

                </form>

                <div class="d-flex justify-content-end mb-4 ml-2 ">

                    <button type="button" class="btn btn-dark mr-2" data-dismiss="modal">Kembali</button>

                    <button type="button" id="btn-simpan-opname" class="btn btn-success px-4" disabled>
                        Simpan
                    </button>
                </div>

                <hr>

                <!-- TABEL RIWAYAT -->
                <h5 class="font-weight-bold mb-3">Riwayat Stock Opname</h5>
                <div class="table-responsive">
                    <table id="tabel-riwayat" class="display table table-bordered table-sm" width="100%">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Tanggal</th>
                                <th>Stock Sebelumnya</th>
                                <th>Stock Setelahnya</th>
                                <th>Notes</th>
                                <th>Aktivitas Barang</th>
                            </tr>
                        </thead>
                    </table>
                </div>

            </div>

        </div>
    </div>
</div>

@endsection

@push('javascript')
<script type="text/javascript">

    $(document).ready(function () {

        var tabel = $('#tabel-data').DataTable({
            paginate: true,
            info: true,
            sort: true,
            processing: true,
            serverSide: true,
            order: [[2, 'asc']],

            ajax: {
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{ url('admin/stock/data') }}",
                method: 'POST',
                data: function (d) {
                    d.filter_stock = $('#filter-stock').val();
                }
            },

            columns: [
                {
                    data: 'DT_RowIndex',
                    width: '40px',
                    class: 'text-center',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'last_update',
                    searchable: false,
                    render: function (d) {
                        return d ? d.substring(0, 10) : '-';
                    }
                },
                { data: 'nama_obat', searchable: false, defaultContent: '-' },
                { data: 'merek', searchable: false, defaultContent: '-' },
                {
                    data: 'total_stok',
                    searchable: false,
                    class: 'text-center',
                    render: function (d) {

                        var cls = d <= 0
                            ? 'badge-stok-habis'
                            : d <= 10
                                ? 'badge-stok-rendah'
                                : 'badge-stok-aman';

                        return '<span class="badge ' + cls + ' px-2 py-1">' + d + '</span>';
                    }
                },

                { data: 'nomor_batch', searchable: false, defaultContent: '-' },
                { data: 'nama_satuan', searchable: false, defaultContent: '-' },
                { data: 'jumlah_batch', class: 'text-center', searchable: false, defaultContent: '-' },
                { data: 'nama_kategori', searchable: false, defaultContent: '-' },
                {
                    data: 'expired_date',
                    defaultContent: '-',
                    searchable: false,
                    render: function (d) {
                        if (!d || d === '-') return '-';

                        var today = new Date();
                        today.setHours(0, 0, 0, 0);

                        var expDate = new Date(d);
                        expDate.setHours(0, 0, 0, 0);

                        // Selisih hari
                        var diffMs = expDate - today;
                        var diffDays = Math.ceil(diffMs / (1000 * 60 * 60 * 24));

                        // Format tanggal: dd-mm-yyyy
                        var parts = d.substring(0, 10).split('-');
                        var label = parts[2] + '-' + parts[1] + '-' + parts[0];

                        if (diffDays < 0) {
                            // Sudah expired → merah
                            return '<span class="badge badge-danger px-2 py-1" title="Sudah Kadaluarsa">'
                                + label + '</span>';
                        } else if (diffDays <= 90) {
                            // Akan expired ≤ 3 bulan → kuning
                            return '<span class="badge badge-warning px-2 py-1" title="Mendekati Kadaluarsa (' + diffDays + ' hari lagi)">'
                                + label + '</span>';
                        } else {
                            // Aman
                            return '<span class="badge badge-success px-2 py-1" title="Aman (' + diffDays + ' hari lagi)">'
                                + label + '</span>';
                        }
                    }
                },
                { data: 'nama_supplier', searchable: false, defaultContent: '-' },

                {
                    data: 'action',
                    width: '80px',
                    class: 'text-center',
                    orderable: false,
                    searchable: false
                }
            ],

            drawCallback: function () {

                var api = this.api();
                var rows = api.rows({ page: 'current' }).nodes();

                // GROUP NAMA OBAT
                var lastNamaObat = null;
                var rowspanNamaObat = 1;
                var firstRowNamaObat = null;


                // GROUP MERK
                var lastMerk = null;
                var rowspanMerk = 1;
                var firstRowMerk = null;

                api.rows({ page: 'current' }).every(function (rowIdx) {

                    var data = this.data();

                    var namaObat = data.nama_obat;
                    var merk = data.merek;


                    // GROUP NAMA OBAT
                    // kolom index 2
                    if (lastNamaObat !== namaObat) {

                        if (rowspanNamaObat > 1) {
                            $(firstRowNamaObat)
                                .find('td:eq(2)')
                                .attr('rowspan', rowspanNamaObat)
                                .css('vertical-align', 'middle');
                        }

                        lastNamaObat = namaObat;
                        rowspanNamaObat = 1;
                        firstRowNamaObat = rows[rowIdx];

                    } else {

                        rowspanNamaObat++;

                        $(rows[rowIdx])
                            .find('td:eq(2)')
                            .hide();
                    }

                    // RESET GROUP MERK
                    // jika nama obat berubah
                    if (rowIdx === 0 || lastNamaObat !== namaObat) {

                        if (rowspanMerk > 1) {
                            $(firstRowMerk)
                                .find('td:eq(3)')
                                .attr('rowspan', rowspanMerk)
                                .css('vertical-align', 'middle');
                        }

                        lastMerk = null;
                        rowspanMerk = 1;
                        firstRowMerk = null;
                    }

                    // GROUP MERK
                    // kolom index 3
                    if (lastMerk !== merk) {

                        if (rowspanMerk > 1 && firstRowMerk) {
                            $(firstRowMerk)
                                .find('td:eq(3)')
                                .attr('rowspan', rowspanMerk)
                                .css('vertical-align', 'middle');
                        }

                        lastMerk = merk;
                        rowspanMerk = 1;
                        firstRowMerk = rows[rowIdx];

                    } else {

                        rowspanMerk++;

                        $(rows[rowIdx])
                            .find('td:eq(3)')
                            .hide();
                    }

                });

                // FINALIZE NAMA OBAT
                if (rowspanNamaObat > 1) {
                    $(firstRowNamaObat)
                        .find('td:eq(2)')
                        .attr('rowspan', rowspanNamaObat)
                        .css('vertical-align', 'middle');
                }

                // FINALIZE MERK
                if (rowspanMerk > 1 && firstRowMerk) {
                    $(firstRowMerk)
                        .find('td:eq(3)')
                        .attr('rowspan', rowspanMerk)
                        .css('vertical-align', 'middle');
                }
            }
        });

        // ===== Filter =====
        $('#btn-filter').on('click', function () { tabel.ajax.reload(); });

        // ===== Export =====
        $('#btn-export, #btn-export-tbl').on('click', function () {
            window.location.href = "{{ url('admin/stock/export') }}";
        });

        var tabelRiwayat = null;

        function initTabelRiwayat() {
            if (tabelRiwayat !== null) {
                tabelRiwayat.ajax.reload();
                return;
            }

            tabelRiwayat = $('#tabel-riwayat').DataTable({
                processing: true,
                serverSide: true,
                searching: false,
                pageLength: 5,
                order: [[1, 'desc']],
                ajax: {
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    url: "{{ url('admin/stock/riwayat') }}",
                    method: 'GET',
                    data: function (d) {
                        d.master_obat_id = $('#opn-master-obat-id').val();
                        d.nomor_batch = $('#opn-nomor-batch').val();
                        d.expired_date = $('#opn-expired-date').val(); // ← BARU
                    }
                },
                columns: [
                    {
                        data: 'DT_RowIndex', width: '40px', class: 'text-center',
                        orderable: false, searchable: false
                    },
                    {
                        data: 'created_at',
                        render: function (d) {
                            if (!d) return '-';
                            var date = new Date(d);
                            return date.toLocaleDateString('id-ID', {
                                day: 'numeric', month: 'long', year: 'numeric'
                            }) + ' ' + date.toLocaleTimeString('id-ID', {
                                hour: '2-digit', minute: '2-digit', second: '2-digit'
                            }).replace(/\./g, ':');
                        }
                    },
                    { data: 'stock_sebelumnya', class: 'text-center' },
                    { data: 'stock_setelahnya', class: 'text-center' },
                    { data: 'notes', defaultContent: '-' },
                    {
                        data: 'tipe_pergerakan',
                        render: function (d) {
                            var map = {
                                'pembelian': 'Pembelian',
                                'penyesuaian': 'Stock Opname',
                                'penjualan': 'Penjualan',
                                'pemusnahan': 'Pemusnahan',
                                'retur_pembelian': 'Retur Pembelian',
                                'retur_penjualan': 'Retur Penjualan',
                            };
                            return map[d] || d;
                        }
                    },
                ]
            });
        }

        // Buka modal Update Stock Opname
        $('#tabel-data').on('click', '.btn-update-opname', function () {
            var btn = $(this);

            $('#opn-tanggal').val("{{ now()->format('d/m/Y') }}");
            $('#opn-expired-date').val(btn.data('expired-date'));
            $('#opn-nama-obat').val(btn.data('nama-obat'));
            $('#opn-merek').val(btn.data('merek'));
            $('#opn-batch').val(btn.data('batch'));
            $('#opn-supplier').val(btn.data('supplier'));
            $('#opn-stock-sebelumnya').val(btn.data('stok'));
            $('#opn-master-obat-id').val(btn.data('obat-id'));
            $('#opn-nomor-batch').val(btn.data('batch'));

            $('#opn-stock-fisik').val('');
            $('#opn-notes').val('');
            $('#opn-selisih').text('-')
                .removeClass('text-danger text-success text-warning');
            $('#btn-simpan-opname').prop('disabled', true);

            initTabelRiwayat();

            $('#modal-update-opname').modal('show');
            setTimeout(function () { $('#opn-stock-fisik').focus(); }, 500);
        });

        // Hitung selisih real-time
        $('#opn-stock-fisik').on('input', function () {
            var sebelumnya = parseFloat($('#opn-stock-sebelumnya').val()) || 0;
            var fisik = parseFloat($(this).val());

            if (isNaN(fisik) || $(this).val() === '') {
                $('#opn-selisih').text('-').removeClass('text-danger text-success text-warning');
                validasiOpname();
                return;
            }

            var selisih = fisik - sebelumnya;
            var label = (selisih > 0 ? '+' : '') + selisih;

            $('#opn-selisih')
                .text(label)
                .removeClass('text-danger text-success text-warning')
                .addClass(selisih < 0 ? 'text-danger' : selisih === 0 ? 'text-warning' : 'text-success');

            validasiOpname();
        });

        $('#opn-alasan').on('change', function () { validasiOpname(); });

        function validasiOpname() {
            var fisik = $('#opn-stock-fisik').val();
            $('#btn-simpan-opname').prop('disabled', fisik === '');
        }

        // Simpan opname
        $('#btn-simpan-opname').on('click', function () {
            var sebelumnya = parseFloat($('#opn-stock-sebelumnya').val()) || 0;
            var fisik = parseFloat($('#opn-stock-fisik').val());
            var selisih = fisik - sebelumnya;

            if (selisih === 0) {
                swal({
                    title: 'Tidak ada perubahan',
                    text: 'Stok fisik sama dengan stok sistem.',
                    icon: 'warning'
                });
                return;
            }

            swal({
                title: 'Konfirmasi Update Stok',
                text: 'Selisih stok: ' + (selisih > 0 ? '+' : '') + selisih + '. Lanjutkan?',
                icon: 'warning',
                buttons: {
                    cancel: { visible: true, text: 'Batal', className: 'btn-default' },
                    confirm: { text: 'Simpan', className: 'btn-success' }
                }
            }).then(function (ok) {
                if (!ok) return;

                $('#overlay').show();
                $.ajax({
                    type: 'POST',
                    url: '{{ url("admin/stock/opname/create") }}',
                    data: {
                        "_token": "{{ csrf_token() }}",
                        "master_obat_id": $('#opn-master-obat-id').val(),
                        "nomor_batch": $('#opn-nomor-batch').val(),
                        "expired_date": $('#opn-expired-date').val(),
                        "alasan_penyesuaian": 'Stok Opname',
                        "kuantitas": selisih,
                        "notes": $('#opn-notes').val(),
                    },
                    dataType: 'json',
                    beforeSend: function (xhr, settings) {
                        console.log("AJAX request about to be sent.");
                        console.log("URL:", settings.url);
                        console.log("Type:", settings.type);
                    },
                    success: function (response) {
                        if (response.status) {
                            // Update stock sebelumnya ke nilai fisik baru
                            $('#opn-stock-sebelumnya').val(fisik);
                            $('#opn-stock-fisik').val('');
                            $('#opn-selisih').text('-').removeClass('text-danger text-success text-warning');
                            $('#btn-simpan-opname').prop('disabled', true);

                            // Reload riwayat & tabel utama
                            tabelRiwayat.ajax.reload();
                            tabel.ajax.reload(null, false);

                            swal({ title: response.message, icon: 'success' });
                        } else {
                            swal({ title: response.message, icon: 'error' });
                        }
                        $('#overlay').hide();
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        console.error("AJAX Error:", textStatus, errorThrown);
                        console.error("Response Text:", jqXHR.responseText);
                        swal({ title: 'Terjadi kesalahan server.', text: 'Lihat console browser untuk detail.', icon: 'error' });
                        $('#overlay').hide();
                    }
                });
            });
        });

    });

</script>
@endpush
