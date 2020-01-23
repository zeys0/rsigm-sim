<!-- Kunjungan Finalize Modal -->
<div class="modal fade" id="kunjungan-finalize-modal-{{ $riwayatId }}">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header card-success text-center" style="font-size: 20px;">
                <div class="modal-title" style="font-size: 20px;">
                    Finalisasi Data {{ $unit }} - {{ $pasienName }}
                </div>
            </div>
            <div class="modal-body">
                <table class="table table-borderless">
                    <tbody>
                        <tr>
                            <th scope="row">Nama Pasien</th>
                            <td>: {{ $pasienName }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Nama Dokter</th>
                            <td>: {{ isset($dokterName) ? $dokterName : "Belum diisi" }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Nama Perawat</th>
                            <td>: Ny. Aliana</td>
                        </tr>
                        <tr>
                            <th scope="row">Tindakan</th>
                            <td>: -</td>
                        </tr>
                        <tr>
                            <th scope="row">Daftar Resep Obat</th>
                            <td>: Panadon</td>
                        </tr>
                        <tr>
                            <th scope="row">Total Biaya</th>
                            <td class="table-info">: Rp500.000</td>
                        </tr>
                    </tbody>
                </table>
                <div class="text-center">
                    <div class="alert alert-warning" role="alert">Setelah finalisasi, data tidak dapat diubah lagi.
                        Apakah anda yakin untuk melakukan finalisasi?
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-success" data-dismiss="modal"
                    onclick="finalize('form-{{ $riwayatId }}')">Finalisasi</button>
            </div>
        </div>
    </div>
</div>
<!-- Kunjungan Finalize Modal -->
