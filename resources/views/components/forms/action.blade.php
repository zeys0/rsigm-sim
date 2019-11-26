<div class="row">
    <div class="col-md-6">
        <div class="form-group form-inline">
            <div class="btn-group" style="margin-top: 20px;">
                <button
                    id="btn-batal" 
                    type="button"
                    class="btn btn-lg btn-warning"
                    >Batal</button>
                <button 
                    id="btn-simpan" 
                    type="button"
                    class="btn btn-lg btn-success"
                    onclick="submit_form('form-{{ $riwayatId }}');"
                    >Simpan</button>
            </div>
        </div>
    </div>
</div>