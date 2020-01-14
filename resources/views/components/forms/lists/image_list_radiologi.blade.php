<br><br><br>
<div class="col-md-6 ml-auto mr-auto">
    <div class="row image-gallery">
        @if($radiologiImage->isEmpty())
        <h2>Foto Radiologi Belum Di Upload</h2>
        @else
        @foreach ($radiologiImage as $item)
        <div class="row row-cols-1 row-cols-md-4">
            <div class="col clearfix">
                @if($item->log_radiologi->status == 'Ready')
                <button type="button" data-id="{{ $item->id }}" name="btn-hapus"
                    style="top:-5px; right:15px; color:red; background-color: transparent !important; border: none;"
                    class=" btn btn-hapus btn-sm btn-danger position-absolute float-right"><i
                        class="fas fa-trash"></i></button>
                @endif
                <a href="{{ asset('images/radiologi/big/big-') }}{{ $item->image }}" data-fancybox="images">
                    <img src="{{ asset('images/radiologi/small/small-') }}{{ $item->image }}"
                        class="img-fluid card-img-top mr-2" style="width:120px !important" />
                </a>
            </div>
        </div>
        @endforeach
        @endif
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
