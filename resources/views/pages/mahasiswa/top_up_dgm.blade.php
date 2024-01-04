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
                <h2 class="text-white pb-2 fw-bold">Top Up Saldo DGM</h2>
            </div>
        </div>
    </div>
</div>

<div class="page-inner mt--5">
    <div class="row mt--2">
        <div class="col-md-6">
            <div class="card ">
                <div class="card-body">
                    <form id="saldo-form" data-parsley-validate>
                        <div class="row ">
                            {{ csrf_field() }}
                            <div class="col-md-12">
                                <div class="form-group form-inline">
                                    <label class="col-md-4 col-form-label" style="text-align: left;">Nama Mahasiswa</label>
                                    <div class="col-md-8 p-0">
                                        <input id="id" name="id" type="hidden">
                                            <select name="nama_mahasiswa" id="nama_mahasiswa" class="form-group input-full select2" style="width: 100%;">
                                            </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group form-inline">
                                    <label class="col-md-4 col-form-label" style="text-align: left;">Nomor Mahasiswa</label>
                                    <div class="col-md-8 p-0">
                                        <input type="text" disabled value="" id="nomor_mahasiswa" style="width: 100%;" class="form-control input-full">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group form-inline">
                                    <label class="col-md-4 col-form-label" style="text-align: left;">Email Mahasiswa</label>
                                    <div class="col-md-8 p-0">
                                        <input type="text" disabled value="" id="email_mahaiswa" style="width: 100%;" class="form-control input-full">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group form-inline">
                                    <label class="col-md-4 col-form-label" style="text-align: left;">Saldo</label>
                                    <div class="col-md-8 p-0">
                                        <input type="text" disabled id="saldo_mahasiswa" style="width: 100%;" class="form-control input-full rupiah">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group form-inline">
                                    <label class="col-md-4 col-form-label" style="text-align: left;">Nilai Top-Up </label>
                                    <div class="col-md-8 p-0">
                                        <input type="input" value="0" name="saldo" id="saldo" style="width: 100%;" class="form-control rupiah" required
                                        data-parsley-errors-messages-disabled>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 pt-5">
                                <div class="button-group text-right">
                                    <a href="{{ url('/billing') }}"><button type="button" class="btn btn-warning">Batal</button></a>
                                    <button id="btn-simpan" type="button" class="btn btn-success">Simpan</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card full-height">
                <div class="card-header">
                    <h3>10 Transaksi Terakhir</h3>
                </div>
                <div class="card-body">
                    <div class="table-responseive">
                        <table class="table" id="table_transaksi">
                            <thead>
                                <th>No</th>
                                <th class="text-center">Tanggal</th>
                                <th>List tindakan</th>
                                <th class='text-right'>Masuk</th>
                                <th class='text-right'>Keluar</th>
                                <th class='text-right'>Saldo</th>
                            </thead>
                            <tbody id="transaksi_terakhir">
                                <tr>
                                    <td colspan="6" style="text-align: center;">Belum ada data</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection

@push('javascript')
<script type="text/javascript">
    var hasil;
    $(document).ready(function(){
        $('#saldo-form').parsley().validate();
    });

    $('#nama_mahasiswa').select2({
        placeholder: "Pilih Nama Mahasiswa" ,
        ajax: {
            url: '{{ url("/master/optionMahasiswa") }}',
            dataType: 'json',
            delay: 500,
            data: function (params) {
                return {
                    q: params.term,
                    page: 30
                };
            },
            processResults: function (data, params) {
                params.page = params.page || 1;

                return {
                    results: data.items,
                };
            },
            cache: true
        },
        minimumInputLength: 0,
        templateResult: formatRepo,
        templateSelection: formatRepoSelection
    });
    function formatRepo(repo) {
        if (repo.loading) {
            return repo.text;
        }

        var $container = $(
            "<div class='select2-result-repository clearfix'>" +
            "<div class='select2-result-repository__meta'>" +
            "<div class='select2-result-repository__title' style='font-weight: bold;'></div>" +
            "<div class='select2-result-repository__statistics'>" +
            "<div class='select2-result-repository__number'>NIM: </div>" +
            "<div class='select2-result-repository__money'><i class='fas fa-money-bill'></i> </div>" +
            "</div>" +
            "</div>" +
            "</div>"
        );
        $container.find(".select2-result-repository__title").text(repo.name);
        $container.find(".select2-result-repository__number").append(repo.username);
        $container.find(".select2-result-repository__money").append('Rp. ' + numeral(repo.deposit).format('0,0'));
        return $container;
    }

    function formatRepoSelection(repo) {
        hasil = repo;
        return repo.name || repo.name;
    }

    function formatDate(date) {
        var month = new Array();
            month[0] = "Jan";
            month[1] = "Febr";
            month[2] = "Mar";
            month[3] = "Apr";
            month[4] = "Mei";
            month[5] = "Jun";
            month[6] = "Jul";
            month[7] = "Aug";
            month[8] = "Sep";
            month[9] = "Okt";
            month[10] = "Nov";
            month[11] = "Des";

        var d = new Date(date),
            month = month[d.getMonth()],
            day = d.getDate(),
            year = d.getFullYear();

        if (month.length < 2) month = '0' + month;
        if (day.length < 2) day = '0' + day;

        return [day, month, year ].join(' ');
    }

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    function getTransaksi(id) {
      $('#overlay').show();

        $.ajax({
            type:'POST',
            url: "{{ url('billing/transaksi/terakhir') }}/"+ id ,
            success:function(data){
                var table, i;
                if(data.dataTransaksi !== 0){
                    for (i = 0; i < data.dataTransaksi.length; i++){
                        let tindakan = '';
                        data.dataTransaksi[i].tindakan.split(',').forEach((item) => {
                            tindakan += `- ${item}<br/>`;
                        });
                        table += "<tr>" +
                                "<td>"+(i+1)+"</td>"+
                                "<td class='text-center'>"+formatDate(data.dataTransaksi[i].tanggal)+"</td>"+
                                "<td>"+ tindakan +"</td>"+
                                "<td class='text-right'>"+numeral(data.dataTransaksi[i].deposit_in).format('0,0')+"</td>"+
                                "<td class='text-right'>"+numeral(data.dataTransaksi[i].deposit_out).format('0,0')+"</td>"+
                                "<td class='text-right'>"+numeral(data.dataTransaksi[i].sisa_saldo).format('0,0')+"</td>"+
                                "</tr>";
                    }
                    $('#transaksi_terakhir').html(table);
                    $('#table_transaksi').DataTable(
                      {
                        paginate: true,
                        info: true,
                        sort: true,
                        processing: true,
                        pageLength: 5
                      }
                    );
                } else {
                    table = '<tr>' +
                        '<td colspan="6" style="text-align: center;">Belum ada data</td>' +
                        '</tr>';
                    $('#transaksi_terakhir').html(table);
                }
                $('#overlay').hide();
            }
        });
    }

    $('#nama_mahasiswa').change( function () {
        $('#saldo_mahasiswa').val(numeral(hasil.deposit).format('0,0'));
        detailMahasiswa();
    });

    function detailMahasiswa(){
        $('#email_mahaiswa').val(hasil.email);
        $('#id').val(hasil.id);
        $('#saldo').val('0');
        $('#nomor_mahasiswa').val(hasil.username);
        getTransaksi(hasil.id);
    }

    $('#btn-simpan').click(function() {
        swal({
            title: "Apakah Anda yakin menyimpan data?",
            text: "Data yang sudah tersimpan sudah tidak bisa diedit lagi",
            icon: "warning",
            type: "warning",
            showCancelButton: true,
            showLoaderOnConfirm: true,
            buttons: {
                cancel: {
                    visible: true,
                    text: 'Batal',
                    className: 'btn btn-warning'
                },
                confirm: {
                    text: 'Simpan',
                    className: 'btn btn-success'
                }
            }
        }).then((Confirm)=>{
            if(Confirm) {
                $('#overlay').show();
                var form_data = $('#saldo-form').serialize();
                $.ajax({
                    url: "{{ url('billing/deposit') }}",
                    method: "POST",
                    data: form_data,
                    success: function (response) {
                        if (response.status) {
                            $('#overlay').hide();
                            swal({
                                title: response.message,
                                type: 'success',
                                icon: 'success'
                            });

                            var saldo = $('#saldo_mahasiswa').val().replace(/,/g, '');
                            var top_up = $('#saldo').val().replace(/,/g, '');
                            var total = parseInt(saldo) + parseInt(top_up);
                            console.log(total, saldo, top_up);

                            $('#saldo_mahasiswa').val(numeral(total).format('0,0'));

                            detailMahasiswa();
                        } else {
                            $('#overlay').hide();
                            swal({
                                title: response.message,
                                type: 'error',
                                icon: 'error'
                            });

                        }
                    }
                })
            }

        })
    });

</script>
@endpush
