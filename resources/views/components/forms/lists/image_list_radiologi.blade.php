<br><br>
<div class="col-md-11 mx-auto">
    <div class="row">
        <table id="tabel-data" class="table table-responsive-sm table-striped" width="100%">
            <thead>
                <tr>
                    <th style="text-align: left; vertical-align: middle;">Nama File</th>
                    <th style="text-align: left; vertical-align: middle;">Size</th>
                    <th style="text-align: center; vertical-align: middle;">Tanggal Upload</th>
                    <th style="text-align: center; vertical-align: middle;"><i class="icon-grid"></i></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($radiologiImage as $item)
                <tr>
                    <td>{{$item->image}}</td>
                    <td>{{number_format($item->file_size / 1048576, 2)}} MB</td>
                    <td style="text-align: center;">{{$item->created_at->format('d M Y')}}</td>
                    <td style="text-align: center;">
                        <div class="btn-group">
                            <button onclick="window.open(`{{ asset('images/radiologi/full/full-') }}{{ $item->image }}`)" type="button" class="btn btn-primary btn-xs"><i class="icon-note"></i></button>
                            @if($item->log_radiologi->status == 'Ready')
                            <button type="button" data-id="{{ $item->id }}" name="btn-hapus" class="btn btn-danger btn-xs btn-hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center"> Foto Radiologi Belum Di Upload </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>

<script>
    $(document).ready(function () {

        $('.btn-hapus').click(function () {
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
                        url: '{{ url("radiologi/deleteImage") }}',
                        data: {
                            "_token": "{{ csrf_token() }}",
                            "id": $(this).data('id')
                        },
                        async: true,
                        dataType: 'json',
                        success: function (response) {
                            swal({
                                title: response.message,
                                type: 'success',
                                icon: 'success'
                            });
                            $('#overlay').hide();
                            location.reload();
                        },
                        error: function () {
                            swal({
                                title: response.message,
                                type: 'error',
                                icon: 'error'
                            });
                            $('#overlay').hide();
                            location.reload();
                        }
                    });
                } else {
                    swal.close();
                }
            });
        });
    });

</script>
