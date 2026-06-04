@extends('layouts.master')

@section('css')
<style>
    .table-detail thead th {
        background-color: #f4f4f4;
    }

    #tabel-item-pembelian th,
    #tabel-item-pembelian td {
        vertical-align: middle;
    }

    .btn-export {
        min-width: 180px;
        margin-left: auto;
    }

    @media (max-width: 576px) {
        .btn-export {
            width: 100% !important;
            margin-left: 0;
        }

        #filter-tanggal-awal,
        #filter-tanggal-akhir {
            width: 100% !important;
        }

        #filter-tanggal-awal~*,
        .input-group {
            width: 100% !important;
        }

        #btn-filter {
            width: 100% !important;
        }

        .ml-auto.d-flex {
            width: 100%;
            margin-left: 0 !important;
        }

        .ml-auto.d-flex .btn {
            flex: 1;
        }
    }

</style>
@endsection

@section('body')
<div class="panel-header bg-primary-gradient">
    <div class="page-inner py-5">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
            <div>
                <h2 class="text-white pb-2 fw-bold">Tambah Pembelian Barang</h2>
            </div>
        </div>
    </div>
</div>

<div class="page-inner mt--5">
    <div class="row mt--2">
        <div class="col-md-12">
            <div class="card full-height">
                <div class="card-body">

                    <!-- Filter Tanggal -->
                    <div class="mb-3">
                        <label class="font-weight-bold d-block mb-2">
                            Filter Tanggal
                        </label>

                        <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">

                            <!-- Input tanggal awal -->
                            <div class="input-group" style="width: 200px;">
                                <input type="date" id="filter-tanggal-awal" class="form-control form-control-md"
                                    value="{{ date('Y-m-01') }}">
                            </div>

                            <!-- Input tanggal akhir -->
                            <div class="input-group" style="width: 200px;">
                                <input type="date" id="filter-tanggal-akhir" class="form-control form-control-md"
                                    value="{{ date('Y-m-d') }}">
                            </div>

                            <!-- Tombol Cari -->
                            <button id="btn-filter" class="btn btn-md btn-outline-success" style="width: 100px;">
                                <i class="icon-magnifier"></i> Cari
                            </button>

                            <div class="d-flex ml-auto" style="gap: 8px;">
                                <button type="button" id="btn-refresh" class="btn btn-success btn-border  btn-export"
                                    onclick="exportExcel();">
                                    <i class="fas fa-file-excel"></i> Export to Excel
                                </button>

                                <button type="button" id="btn-tambah" class="btn btn-success   btn-export">
                                    Tambah Pembelian Barang
                                </button>
                            </div>

                        </div>
                    </div>

                    <div class="table-responsive">
                        <table id="tabel-data" class="display table table-striped" width="100%">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>No. Invoice</th>
                                    <th>Tgl Pembelian</th>
                                    <th>Jenis Pembayaran</th>
                                    <th>Tgl Jatuh Tempo</th>
                                    <th>Supplier</th>
                                    <th>Jumlah Item</th>
                                    <th>Total Nilai</th>
                                    <th>Penanggung Jawab</th>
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

<!-- Modal Tambah Pembelian -->
<div class="modal" id="modal-detail">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div id="header-modal" class="modal-header">
                <h4 class="modal-title" id="modal-title">Tambah Pembelian Barang</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="form-detail" data-parsley-validate method="POST" action="">
                    {{ csrf_field() }}

                    <!-- Header Pembelian -->
                    <div class="d-flex justify-content-between align-items-center mb-2 ">
                        <h5 class="mb-0 fw-bold">Informasi Pembelian</h5>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align:left;">No. Invoice</label>
                                <div class="col-md-8 p-0">
                                    <input type="text" id="nomor_invoice" name="nomor_invoice"
                                        class="form-control input-full required" placeholder="Nomor Invoice" required
                                        data-parsley-errors-messages-disabled>
                                </div>
                            </div>
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align:left;">Tgl Pembelian</label>
                                <div class="col-md-8 p-0">
                                    <input type="date" id="tanggal_pembelian" name="tanggal_pembelian"
                                        class="form-control input-full required" required
                                        data-parsley-errors-messages-disabled>
                                </div>
                            </div>
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align:left;">Tgl Jatuh Tempo</label>
                                <div class="col-md-8 p-0">
                                    <input type="date" id="tanggal_jatuh_tempo" name="tanggal_jatuh_tempo"
                                        class="form-control input-full"
                                        data-parsley-errors-messages-disabled>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align:left;">Supplier</label>
                                <div class="col-md-8 p-0">
                                    <select id="supplier_id" name="supplier_id" class="form-control select2"
                                        style="width:100%;">
                                        <option value="">-- Pilih Supplier --</option>
                                        @foreach($supplierList as $supplier)
                                        <option value="{{ $supplier->id }}">{{ $supplier->nama_supplier }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align:left;">Jenis Pembayaran</label>
                                <div class="col-md-8 p-0">
                                    <select id="jenis_pembayaran" name="jenis_pembayaran" class="form-control required"
                                        required data-parsley-errors-messages-disabled>
                                        <option value="">-- Pilih --</option>
                                        <option value="CASH">CASH</option>
                                        <option value="COD">COD</option>
                                        <option value="JUST IN TIME">JUST IN TIME</option>
                                        <option value="TEMPO">TEMPO</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <!-- Detail Item -->
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 class="mb-0 fw-bold">Detail Pembelian Barang</h5>
                        <button type="button" id="btn-tambah-item" class="btn btn-sm btn-success">
                            <i class="icon-plus"></i> Tambah Barang
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table id="tabel-item-pembelian" class="table table-bordered table-sm">
                            <thead>
                                <tr class="text-center">
                                    <th style="min-width:180px;">Nama Obat</th>
                                    <th style="min-width:80px;">Satuan</th>
                                    <th style="min-width:130px;">No. Batch</th>
                                    <th style="min-width:130px;">Expired Date</th>
                                    <th style="min-width:90px;">Jumlah</th>
                                    <th style="min-width:130px;">Harga Beli</th>
                                    <th style="min-width:120px;">Subtotal</th>
                                    <th style="min-width:160px;">Notes</th>
                                    <th style="width:50px;"></th>
                                </tr>
                            </thead>
                            <tbody id="tbody-item">
                                <!-- Baris item akan di-append via JS -->
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="6" class="text-right font-weight-bold">Total Nilai :</td>
                                    <td id="total-nilai" class="font-weight-bold text-right">Rp 0</td>
                                    <td colspan="2"></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <!-- Hidden serialized detail -->
                    <input type="hidden" id="detail-json" name="detail_json">

                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Kembali</button>
                <button id="btn-simpan" type="button" class="btn btn-success" disabled>Simpan</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail Invoice (view only) -->
<div class="modal" id="modal-view-detail">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info" style="color:#fff;">
                <h4 class="modal-title">Detail Invoice : <span id="label-invoice"></span></h4>
                <button type="button" class="close" data-dismiss="modal">
                    <span style="color:#fff;">×</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-sm table-detail">
                        <thead>
                            <tr class="text-center">
                                <th>No</th>
                                <th>Nama Obat</th>
                                <th>No. Batch</th>
                                <th>Expired Date</th>
                                <th>Jumlah</th>
                                <th>Satuan</th>
                                <th>Harga Beli</th>
                                <th>Subtotal</th>
                                <th>Notes</th>
                            </tr>
                        </thead>
                        <tbody id="tbody-view-detail">
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('javascript')
<script type="text/javascript">

    // Template baris item pembelian
    var rowIndex = 0;

    function templateRow(idx) {
        var obatOptions = '<option value="">-- Pilih --</option>';
        @foreach($obatList as $obat)
        obatOptions += '<option value="{{ $obat->id }}" data-nama="{{ $obat->nama_obat }}" data-satuan="{{ $obat->nama_satuan }}">{{ $obat->nama_obat }} - {{ $obat->merek }}</option>';
        @endforeach

        return `
        <tr id="row-${idx}">
            <td>
                <select name="detail[${idx}][master_obat_id]" class="form-control form-control-sm select2-obat" style="width:100%;" required>
                    ${obatOptions}
                </select>
            </td>
            <td class="text-center align-middle">
                <span class="satuan-display">-</span>
            </td>
            <td><input type="text" name="detail[${idx}][nomor_batch]" class="form-control form-control-sm" placeholder="No. Batch" required></td>
            <td><input type="date" name="detail[${idx}][expired_date]" class="form-control form-control-sm" required></td>
            <td><input type="number" name="detail[${idx}][jumlah]" class="form-control form-control-sm jumlah-item" min="1" placeholder="0" required></td>
            <td>
                <input type="hidden" name="detail[${idx}][harga_beli]" class="harga-beli-asli" value="0">
                <input type="text" class="form-control form-control-sm harga-beli-display rupiah" placeholder="0" required>
            </td>
            <td class="text-right subtotal-col align-middle">Rp 0</td>
            <td><input type="text" name="detail[${idx}][notes]" class="form-control form-control-sm" placeholder="Opsional"></td>
            <td class="text-center align-middle">
                <button type="button" class="btn btn-sm btn-danger btn-hapus-row" data-idx="${idx}">
                    <i class="icon-trash"></i>
                </button>
            </td>
        </tr>`;
    }

    function hitungTotal() {
        var total = 0;
        $('#tbody-item tr').each(function () {
            var jumlah = parseFloat($(this).find('.jumlah-item').val()) || 0;
            var harga = parseFloat($(this).find('.harga-beli-asli').val()) || 0;
            var sub = jumlah * harga;
            $(this).find('.subtotal-col').text('Rp ' + numeral(sub).format('0,0'));
            total += sub;
        });
        $('#total-nilai').text('Rp ' + numeral(total).format('0,0'));
        validasiSimpan();
    }

    function validasiSimpan() {
        var valid = true;
        if ($('#nomor_invoice').val() == '') valid = false;
        if ($('#tanggal_pembelian').val() == '') valid = false;
        if ($('#tanggal_jatuh_tempo').val() == '') valid = false;
        if ($('#supplier_id').val() == '' || $('#supplier_id').val() == null) valid = false;
        if ($('#jenis_pembayaran').val() == '') valid = false;
        if ($('#tbody-item tr').length == 0) valid = false;
        $('#btn-simpan').prop('disabled', !valid);
    }

    function exportExcel() {
            var awal   = $('#filter-tanggal-awal').val();
            var akhir  = $('#filter-tanggal-akhir').val();
            var url    = '{{ url("admin/pembelian/export") }}?tanggal_awal=' + awal + '&tanggal_akhir=' + akhir;
            window.location.href = url;
    }

    $(document).ready(function () {

        // DataTable
        var tabel = $('#tabel-data').DataTable({
            paginate: true,
            info: true,
            sort: true,
            processing: true,
            serverSide: true,
            order: [],
            ajax: {
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                url: "{{ url('admin/pembelian/data') }}",
                method: 'POST',
                data: function (d) {
                    d.tanggal_awal = $('#filter-tanggal-awal').val();
                    d.tanggal_akhir = $('#filter-tanggal-akhir').val();
                }
            },
            columns: [
                { data: 'DT_RowIndex', width: '40px', class: 'text-center', orderable: false, searchable: false },
                { data: 'nomor_invoice' },
                { data: 'tanggal_pembelian' },
                { data: 'jenis_pembayaran' },
                { data: 'tanggal_jatuh_tempo', defaultContent: '-' },
                { data: 'supplier.nama_supplier', defaultContent: '-' },
                { data: 'detail_count', class: 'text-center', searchable: false },
                {
                    data: 'total_nilai',
                    render: function (d) { return 'Rp ' + numeral(d).format('0,0'); }
                },
                { data: 'user.name', defaultContent: '-' },
                { data: 'action', width: '80px', class: 'text-center', orderable: false, searchable: false }
            ]
        });

       

        // Filter Tanggal 
        $('#btn-filter').on('click', function () {
            tabel.ajax.reload();
        });
        

        // Buka modal tambah
        $('#btn-tambah').click(function () {
            $('#header-modal').css({ 'background-color': '#31CE36', 'color': '#fff' });
            $('#modal-title').html('Tambah Pembelian Barang');
            $('#form-detail')[0].reset();
            $('#tbody-item').empty();
            rowIndex = 0;
            hitungTotal();
            $('.select2').val(null).trigger('change');
            $('#modal-detail').modal('show');
        });

        // Tambah baris item
        $('#btn-tambah-item').on('click', function () {
            $('#tbody-item').append(templateRow(rowIndex));
            // init select2 untuk baris baru
            $('#row-' + rowIndex + ' .select2-obat').select2({ width: '100%', dropdownParent: $('#modal-detail') });
            rowIndex++;
            validasiSimpan();
        });

        // Auto-isi satuan saat pilih obat
        $('#tbody-item').on('change', '.select2-obat', function () {
            var satuan = $(this).find(':selected').data('satuan') || '-';
            $(this).closest('tr').find('.satuan-display').text(satuan);
            hitungTotal();
        });

        // Hapus baris item
        $('#tbody-item').on('click', '.btn-hapus-row', function () {
            var idx = $(this).data('idx');
            $('#row-' + idx).remove();
            hitungTotal();
        });

        // Hitung subtotal saat jumlah berubah
        $('#tbody-item').on('input', '.jumlah-item', function () {
            hitungTotal();
        });

        // Format rupiah harga beli
        $('#tbody-item').on('keyup', '.harga-beli-display', function () {
            var raw = numeral($(this).val()).value() || 0;
            $(this).val(numeral(raw).format('0,0'));
            $(this).closest('tr').find('.harga-beli-asli').val(raw);
            hitungTotal();
        });

        // Validasi real-time header
        $('#nomor_invoice, #tanggal_pembelian, #jenis_pembayaran').on('input change', function () {
            validasiSimpan();
        });
        $('#supplier_id').on('change', function () { validasiSimpan(); });
// Simpan pembelian 
$('#btn-simpan').on('click', function () {
    // Bangun array detail dari baris tabel
    var detail = [];
    var valid = true;
    $('#tbody-item tr').each(function () {
        var obatId = $(this).find('select[name*="master_obat_id"]').val();
        var batch  = $(this).find('input[name*="nomor_batch"]').val();
        var exp    = $(this).find('input[name*="expired_date"]').val();
        var jumlah = $(this).find('.jumlah-item').val();
        var harga  = $(this).find('.harga-beli-asli').val();
        var notes  = $(this).find('input[name*="notes"]').val();

        if (!obatId || !batch || !exp || !jumlah || !harga) {
            valid = false;
            return false;
        }

        detail.push({
            master_obat_id : obatId,
            nomor_batch    : batch,
            expired_date   : exp,
            jumlah         : jumlah,
            harga_beli     : harga,
            notes          : notes
        });
    });

    if (!valid || detail.length === 0) {
        swal({ title: 'Lengkapi semua kolom item pembelian.', icon: 'warning' });
        return;
    }

    // Konfirmasi sebelum simpan 
    swal({
        title  : 'Data yang sudah disimpan tidak bisa diubah',
        icon   : 'warning',
        buttons: {
            cancel: {
                text    : 'Kembali',
                visible : true,
                className: 'btn-default',
            },
            confirm: {
                text    : 'Lanjutkan',
                className: 'btn-success',
            }
        },
        dangerMode: true,
    }).then(function (confirmed) {
        if (!confirmed) return; // klik Kembali → batal

        // Proses simpan
        $('#overlay').show();
        $.ajax({
            type    : 'POST',
            url     : '{{ url("admin/pembelian/create") }}',
            data    : {
                "_token"            : "{{ csrf_token() }}",
                "nomor_invoice"     : $('#nomor_invoice').val(),
                "tanggal_pembelian" : $('#tanggal_pembelian').val(),
                "tanggal_jatuh_tempo" : $('#tanggal_jatuh_tempo').val(),
                "jenis_pembayaran"  : $('#jenis_pembayaran').val(),
                "supplier_id"       : $('#supplier_id').val(),
                "detail"            : detail
            },
            dataType: 'json',
            success : function (response) {
                if (response.status) {
                    tabel.ajax.reload();
                    swal({ title: response.message, icon: 'success' });
                    $('#form-detail')[0].reset();
                    $('#tbody-item').empty();
                    rowIndex = 0;
                    hitungTotal();
                    $('#modal-detail').modal('hide');
                } else {
                    swal({ title: response.message, icon: 'error' });
                }
                $('#overlay').hide();
            },
            error   : function () {
                swal({ title: 'Terjadi kesalahan server.', icon: 'error' });
                $('#overlay').hide();
            }
        });
    });
});
        // Lihat detail invoice
        $('#tabel-data').on('click', '#btn-detail', function () {
            var id = $(this).data('id');
            var invoice = $(this).data('invoice');
            $('#label-invoice').text(invoice);
            $('#tbody-view-detail').html('<tr><td colspan="9" class="text-center">Memuat...</td></tr>');
            $('#modal-view-detail').modal('show');

            $.ajax({
                type: 'GET',
                url: '{{ url("admin/pembelian/detail") }}',
                data: { "_token": "{{ csrf_token() }}", "id": id },
                dataType: 'json',
                success: function (data) {
                    var html = '';
                    if (data.length === 0) {
                        html = '<tr><td colspan="9" class="text-center">Tidak ada data.</td></tr>';
                    } else {
                        $.each(data, function (i, item) {
                            var sub    = item.jumlah * item.harga_beli;
                            var satuan = (item.obat && item.obat.nama_satuan) ? item.obat.nama_satuan : '-';
                            html += `<tr>
                                <td class="text-center">${i + 1}</td>
                                <td>${item.obat ? item.obat.nama_obat + ' - ' + item.obat.merek : '-'}</td>
                                <td class="text-center">${satuan}</td>
                                <td>${item.nomor_batch}</td>
                                <td>${item.expired_date ? item.expired_date.substring(0, 10) : '-'}</td>
                                <td class="text-center">${item.jumlah}</td>
                                <td class="text-right">Rp ${numeral(item.harga_beli).format('0,0')}</td>
                                <td class="text-right">Rp ${numeral(sub).format('0,0')}</td>
                                <td>${item.notes ?? '-'}</td>
                            </tr>`;
                        });
                    }
                    $('#tbody-view-detail').html(html);
                },
                error: function () {
                    $('#tbody-view-detail').html('<tr><td colspan="9" class="text-center text-danger">Gagal memuat data.</td></tr>');
                }
            });
        });

    }); 
</script>
@endpush