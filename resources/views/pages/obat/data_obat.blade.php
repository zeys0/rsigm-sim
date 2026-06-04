@extends('layouts.master')

@section('css')
<!-- code css here -->
@endsection

@section('body')
<!-- code body here -->
<div class="panel-header bg-primary-gradient">
    <div class="page-inner py-5">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
            <div>
                <h2 class="text-white pb-2 fw-bold">Data Obat</h2>
            </div>
            <div class="ml-md-auto py-2 py-md-0">
                <button type="button" id="btn-tambah" class="btn btn-white btn-border btn-round mr-2"
                    style="border: 2px solid white !important; margin-bottom: 10px;">
                    Tambah Data
                </button>
            </div>
        </div>
    </div>
</div>

<div class="page-inner mt--5">
    <div class="row mt--2">
        <div class="col-md-12">
            <div class="card full-height">
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="tabel-data" class="display table table-striped" width="100%">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode KFA</th> {{-- [TAMBAH] --}}
                                    <th>Nama Obat</th>
                                    <th>Merek</th> {{-- [TAMBAH] --}}
                                    <th>Kategori</th>
                                    <th>Satuan</th>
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

<div class="modal" id="modal-detail">
    <div class="modal-dialog modal-lg"> {{-- [TAMBAH] modal-lg karena field bertambah --}}
        <div class="modal-content">
            <div id="header-modal" class="modal-header">
                <h4 class="modal-title" id="modal-title">Data Detail</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="form-detail" data-parsley-validate method="POST" action="">
                    {{ csrf_field() }} {{ method_field('POST') }}
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align: left;">Nama Obat</label>
                                <div class="col-md-8 p-0">
                                    <input id="id" name="id" type="hidden">
                                    <input type="text" id="nama_obat" name="nama_obat"
                                        class="form-control input-full required" placeholder="Nama Obat" required
                                        data-parsley-errors-messages-disabled>
                                </div>
                            </div>
                            {{-- [TAMBAH] --}}
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align: left;">Merek</label>
                                <div class="col-md-8 p-0">
                                    <input type="text" id="merek" name="merek" class="form-control input-full required"
                                        placeholder="Merek" required data-parsley-errors-messages-disabled>
                                </div>
                            </div>
                            {{-- [TAMBAH] --}}
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align: left;">Kode KFA</label>
                                <div class="col-md-8 p-0">
                                    <input type="text" id="kode_kfa" name="kode_kfa"
                                        class="form-control input-full required" placeholder="Kode KFA" required
                                        data-parsley-errors-messages-disabled>
                                </div>
                            </div>
                            {{-- [TAMBAH] --}}
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align: left;">Dosis</label>
                                <div class="col-md-8 p-0">
                                    <input type="text" id="dosis" name="dosis" class="form-control input-full required"
                                        placeholder="Dosis (mg/ml)" required data-parsley-errors-messages-disabled>
                                </div>
                            </div>
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align: left;">Satuan</label>
                                <div class="col-md-8 p-0">
                                    <select id="satuan_id" name="satuan_id" class="form-control select2"
                                        style="width: 100%;">
                                        <option value="">-- Pilih Satuan --</option>
                                        @foreach($satuanList as $satuan)
                                        <option value="{{ $satuan->id }}">{{ $satuan->nama_satuan }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align: left;">Kategori</label>
                                <div class="col-md-8 p-0">
                                    <select id="kategori_id" name="kategori_id" class="form-control select2"
                                        style="width: 100%;">
                                        <option value="">-- Pilih Kategori --</option>
                                        @foreach($kategoriList as $kategori)
                                        <option value="{{ $kategori->id }}">{{ $kategori->nama_kategori }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align: left;">Harga Jual</label>
                                <div class="col-md-8 p-0">
                                    <select id="pabrikan_id" name="pabrikan_id" class="form-control select2"
                                        style="width: 100%;">
                                        <option value="">-- Pilih Pabrikan --</option>
                                        @foreach($pabrikanList as $pabrikan)
                                        <option value="{{ $pabrikan->id }}">{{ $pabrikan->nama_pabrikan }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            {{-- [TAMBAH] --}}
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align: left;">Golongan</label>
                                <div class="col-md-8 p-0">
                                    <select id="golongan_id" name="golongan_id" class="form-control select2"
                                        style="width: 100%;">
                                        <option value="">-- Pilih Golongan --</option>
                                        @foreach($golonganList as $golongan)
                                        <option value="{{ $golongan->id }}">{{ $golongan->nama_golongan }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            {{-- [TAMBAH] --}}
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align: left;">Sediaan</label>
                                <div class="col-md-8 p-0">
                                    <select id="sediaan_id" name="sediaan_id" class="form-control select2"
                                        style="width: 100%;">
                                        <option value="">-- Pilih Sediaan --</option>
                                        @foreach($sediaanList as $sediaan)
                                        <option value="{{ $sediaan->id }}">{{ $sediaan->nama_sediaan }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            {{-- [TAMBAH] --}}
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align: left;">Rute Pemberian</label>
                                <div class="col-md-8 p-0">
                                    <select id="rute_id" name="rute_id" class="form-control select2"
                                        style="width: 100%;">
                                        <option value="">-- Pilih Rute Pemberian --</option>
                                        @foreach($ruteList as $rute)
                                        <option value="{{ $rute->id }}">{{ $rute->nama_rute }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            {{-- [TAMBAH] --}}
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align: left;">Penjamin</label>
                                <div class="col-md-8 p-0">
                                    <div class="d-flex flex-column">
                                        <label class="mb-1">
                                            <input type="checkbox" name="penjamin[]" value="umum"> Umum
                                        </label>
                                        <label class="mb-1">
                                            <input type="checkbox" name="penjamin[]" value="asuransi_lain"> Asuransi
                                            Lain
                                        </label>
                                        <label class="mb-1">
                                            <input type="checkbox" name="penjamin[]" value="bpjs"> BPJS
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align: left;">Supplier</label>
                                <div class="col-md-8 p-0">
                                    <select id="supplier_id" name="supplier_id" class="form-control select2"
                                        style="width: 100%;">
                                        <option value="">-- Pilih Supplier --</option>
                                        @foreach($supplierList as $supplier)
                                        <option value="{{ $supplier->id }}">{{ $supplier->nama_supplier }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            {{-- [TAMBAH] --}}
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align: left;">Pabrikan</label>
                                <div class="col-md-8 p-0">
                                    <select id="pabrikan_id" name="pabrikan_id" class="form-control select2"
                                        style="width: 100%;">
                                        <option value="">-- Pilih Pabrikan --</option>
                                        @foreach($pabrikanList as $pabrikan)
                                        <option value="{{ $pabrikan->id }}">{{ $pabrikan->nama_pabrikan }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            {{-- [TAMBAH] --}}
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align: left;">Golongan</label>
                                <div class="col-md-8 p-0">
                                    <select id="golongan_id" name="golongan_id" class="form-control select2"
                                        style="width: 100%;">
                                        <option value="">-- Pilih Golongan --</option>
                                        @foreach($golonganList as $golongan)
                                        <option value="{{ $golongan->id }}">{{ $golongan->nama_golongan }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            {{-- [TAMBAH] --}}
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align: left;">Sediaan</label>
                                <div class="col-md-8 p-0">
                                    <select id="sediaan_id" name="sediaan_id" class="form-control select2"
                                        style="width: 100%;">
                                        <option value="">-- Pilih Sediaan --</option>
                                        @foreach($sediaanList as $sediaan)
                                        <option value="{{ $sediaan->id }}">{{ $sediaan->nama_sediaan }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            {{-- [TAMBAH] --}}
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align: left;">Rute Pemberian</label>
                                <div class="col-md-8 p-0">
                                    <select id="rute_id" name="rute_id" class="form-control select2"
                                        style="width: 100%;">
                                        <option value="">-- Pilih Rute Pemberian --</option>
                                        @foreach($ruteList as $rute)
                                        <option value="{{ $rute->id }}">{{ $rute->nama_rute }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            {{-- [TAMBAH] --}}
                            <div class="form-group form-inline">
                                <label class="col-md-4 col-form-label" style="text-align: left;">Penjamin</label>
                                <div class="col-md-8 p-0">
                                    <div class="d-flex flex-column">
                                        <label class="mb-1">
                                            <input type="checkbox" name="penjamin[]" value="umum"> Umum
                                        </label>
                                        <label class="mb-1">
                                            <input type="checkbox" name="penjamin[]" value="asuransi_lain"> Asuransi
                                            Lain
                                        </label>
                                        <label class="mb-1">
                                            <input type="checkbox" name="penjamin[]" value="bpjs"> BPJS
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Kembali</button>
                <button id="btn-simpan" type="button" class="btn btn-primary">Simpan</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('javascript')
<!-- javascript body here -->
<script type="text/javascript">
    $(document).ready(function () {
        var tabel = $('#tabel-data').DataTable({
            paginate: true,
            info: true,
            sort: true,
            processing: true,
            serverSide: true,
            order: [],
            ajax: {
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                url: "{{ url('admin/masterObat/data') }}",
                method: 'POST',
            },
            columns: [
                { data: 'DT_RowIndex', width: '40px', class: 'text-center', orderable: false, searchable: false },
                { data: 'kode_kfa' },                          // [TAMBAH]
                { data: 'nama_obat' },
                { data: 'merek' },                             // [TAMBAH]
                { data: 'master_obat_kategori.nama_kategori' },
                { data: 'master_obat_satuan.nama_satuan' },
                { data: 'master_obat_supplier.nama_supplier' },
                { data: 'action', width: '50px', class: 'text-center', orderable: false, searchable: false }
            ]
        });

        $('#btn-tambah').click(function () {
            $('#header-modal').css('background-color', '#31CE36');
            $('#header-modal').css('color', '#fff');
            $('#modal-title').html('Tambah Data');
            $('#btn-simpan').html('Simpan');
            $('#btn-simpan').attr('class', 'btn btn-success');
            $('#form-detail').attr('action', '{{url("admin/masterObat/create")}}')
            $('#form-detail')[0].reset();
            $('input[name="penjamin[]"]').prop('checked', false); // [TAMBAH] reset checkbox penjamin
            $('#form-detail').parsley().validate();
            $('#btn-simpan').attr('disabled', 'disabled');
            $('#modal-detail').modal('show');
            $('#nama_obat').select();
            $('#nama_obat').focus();
        });

        $('#tabel-data').on('click', '#btn-ubah', function () {
            $('#header-modal').css('background-color', '#FFAD46');
            $('#header-modal').css('color', '#fff');
            $('#modal-title').html('Edit Data');
            $('#btn-simpan').html('Simpan');
            $('#btn-simpan').attr('class', 'btn btn-warning');
            $('#form-detail').attr('action', '{{ url("admin/masterObat/update") }}')
            $('#id').val($(this).data('id'));
            $('#nama_obat').val($(this).data('nama'));
            $('#harga_jual').val(numeral($(this).data('harga')).format('0,0'));
            $('#harga_jual_asli').val($(this).data('harga'));
            $('#merek').val($(this).data('merek'));           // [TAMBAH]
            $('#kode_kfa').val($(this).data('kode-kfa'));     // [TAMBAH]
            $('#dosis').val($(this).data('dosis'));           // [TAMBAH]
            setSelectedIndex($('#satuan_id'), $(this).data('satuan'));
            setSelectedIndex($('#kategori_id'), $(this).data('kategori'));
            setSelectedIndex($('#supplier_id'), $(this).data('supplier'));
            setSelectedIndex($('#pabrikan_id'), $(this).data('pabrikan')); // [TAMBAH]
            setSelectedIndex($('#golongan_id'), $(this).data('golongan')); // [TAMBAH]
            setSelectedIndex($('#sediaan_id'), $(this).data('sediaan'));  // [TAMBAH]
            setSelectedIndex($('#rute_id'), $(this).data('rute'));     // [TAMBAH]
            // [TAMBAH] set checkbox penjamin
            // jadi ini — safe parse dengan try-catch
            var penjaminRaw = $(this).data('penjamin');
            var penjamin = [];
            if (Array.isArray(penjaminRaw)) {
                penjamin = penjaminRaw;
            } else if (typeof penjaminRaw === 'string' && penjaminRaw !== '') {
                try {
                    penjamin = JSON.parse(penjaminRaw);
                } catch (e) {
                    penjamin = [];
                }
            }
            $('input[name="penjamin[]"]').each(function () {
                $(this).prop('checked', penjamin.includes($(this).val()));
            });

            $('#btn-simpan').removeAttr('disabled');
            $('#form-detail').parsley().validate();
            $('#modal-detail').modal('show');
            $('#nama_obat').select();
            $('#nama_obat').focus();
        });


        $('#tabel-data').on('click', '#btn-hapus', function () {
            swal({
                title: 'Hapus data',
                text: "Apakah anda yakin akan menghapus data ini ?",
                type: 'warning',
                icon: "warning",
                showLoaderOnConfirm: true,
                buttons: {
                    cancel: {
                        visible: true,
                        text: 'Batal',
                        className: 'btn btn-warning'
                    },
                    confirm: {
                        text: 'Hapus',
                        className: 'btn btn-danger'
                    }
                }
            }).then((Delete) => {
                if (Delete) {
                    $('#overlay').show();
                    $.ajax({
                        type: 'ajax',
                        method: 'post',
                        url: '{{ url("admin/masterObat/delete") }}',
                        data: {
                            "_token": "{{ csrf_token() }}",
                            "id": $(this).data('id')
                        },
                        async: true,
                        dataType: 'json',
                        success: function (response) {
                            tabel.ajax.reload();
                            swal({
                                title: response.message,
                                type: 'success',
                                icon: 'success'
                            });
                            $('#overlay').hide();
                        },
                        error: function () {
                            tabel.ajax.reload();
                            swal({
                                title: response.message,
                                type: 'error',
                                icon: 'error'
                            });
                            $('#overlay').hide();
                        }
                    });
                } else {
                    swal.close();
                }
            });
        });

        $('#btn-simpan').on('click', function () {
            if ($('#form-detail').parsley().validate() == true) {
                $('#overlay').show();
                $('#form-detail').ajaxForm({
                    success: function (response) {
                        if (response.status == true) {
                            tabel.ajax.reload();
                            swal({
                                title: response.message,
                                type: 'success',
                                icon: 'success'
                            });
                            $('#form-detail')[0].reset();
                            $('#modal-detail').modal('hide');
                        } else {
                            swal({
                                title: response.message,
                                type: 'error',
                                icon: 'error'
                            });
                        }
                        $('#overlay').hide();
                    },
                    error: function () {
                        swal({
                            title: $('.modal-title').html(),
                            type: 'error',
                            icon: 'error'
                        });
                        $('#overlay').hide();
                    }
                }).submit();
            }
        });

        $('#form-detail').on('keyup', function () {
            var kosong = 0;
            $('.required').each(function (i, obj) {
                if ($(this).val() == '') {
                    kosong = kosong + 1;
                }
            });
            if (kosong > 0) {
                $('#btn-simpan').attr('disabled', 'disabled');
            } else {
                $('#btn-simpan').removeAttr('disabled');
            }
        })
    });

    function number_format() {
        $('#harga_jual_asli').val(numeral($('#harga_jual').val()).value());
    }

    function setSelectedIndex(s, v) {
        s.find('option').each(function (index, element) {
            if (element.value == v) {
                element.selected = true;
            }
        });
        return;
    }


</script>
@endpush
