<!-- Modal Assign/Verifikasi Tab -->
<div class="modal" id="modal-assign-tab" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="modal-assign-tab-title" style="width: 100%; text-align: center;"></h2>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-12">
                        <input type="hidden" id="modal-assign-tab-prefix" value=""/>
                        <input type="hidden" id="modal-assign-tab-id" value=""/>
                        <input type="hidden" id="modal-assign-tab-type" value=""/>
                        <div class="form-group">
                            <label class="col-form-label text-center col-12">Password</label>
                            <input type="password" id="modal-assign-tab-pass" class="form-control text-center col-12" autocomplete="off"/>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-warning" data-dismiss="modal" onclick="$('#modal-assign-tab').modal('hide');">Batal</button>
                <button type="button" id="btn-simpan-assign-tab" class="btn btn-info">Simpan</button>
            </div>
        </div>
    </div>
</div>
<!-- End Modal Assign/Verifikasi Tab -->

@push('javascript')
<script>
function setAssignPenulis(name, detailId) {
    $('#modal-assign-tab-title').text('Assign Penulis : {{ Auth::user()->name }}');
    $('#modal-assign-tab-prefix').val(name);
    $('#modal-assign-tab-id').val(detailId);
    $('#modal-assign-tab-type').val('ASSIGN_TAB');
    $('#modal-assign-tab-pass').val('');
    $('#modal-assign-tab').modal('show');
}

function setVerificationTab(name, detailId) {
    $('#modal-assign-tab-title').text('Verifikasi : {{ Auth::user()->name }}');
    $('#modal-assign-tab-prefix').val(name);
    $('#modal-assign-tab-id').val(detailId);
    $('#modal-assign-tab-type').val('VERIF_TAB');
    $('#modal-assign-tab-pass').val('');
    $('#modal-assign-tab').modal('show');
}

$(document).ready(function() {
    $('#btn-simpan-assign-tab').on('click', function() {
        var pass = $('#modal-assign-tab-pass').val();
        if (!pass) { alert('Password harus diisi!'); return; }
        $('#overlay').show();
        $.ajax({
            url: "{{ url('verification') }}",
            type: "POST",
            data: {
                verification_id:   $('#modal-assign-tab-id').val(),
                verification_type: $('#modal-assign-tab-type').val(),
                tab_prefix:        $('#modal-assign-tab-prefix').val(),
                verification_pass: pass,
                _token: "{{ csrf_token() }}"
            },
            success: function(response) {
                $('#overlay').hide();
                $('#modal-assign-tab').modal('hide');
                if (response.status) {
                    swal({ title: response.message, type: 'success', icon: 'success' });
                    location.reload();
                } else {
                    swal({ title: response.message, type: 'error', icon: 'error' });
                }
            },
            error: function() {
                $('#overlay').hide();
                swal({ title: 'Terjadi kesalahan pada server!', type: 'error', icon: 'error' });
            }
        });
    });
});
</script>
@endpush
