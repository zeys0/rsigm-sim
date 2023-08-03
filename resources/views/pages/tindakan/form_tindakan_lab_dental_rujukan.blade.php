<div class="col-12" style="padding: 0px 30px;">
  <div class="table-responsive">
    <table id="tabel-data-{{$riwayatPasien->id}}" class="display table table-striped" width="100%">
      <thead>
        <th class="text-center" style="width: 50px;">
          <i class="icon-grid"></i>
        </th>
        <th>Tanggal</th>
        <th>Nama Tindakan</th>
        <th class="text-right">Lab Dental Cost</th>
        <th>Tindakan Tambahan</th>
        <th class="text-right">Sub Total</th>
      </thead>
      <tbody>
        @foreach ($logRekamMedis->rujukan_ke->riwayat_pasien_asal->pendaftaran->logTindakan as $tindakan)
          <!-- Menampilkan hanya tindakan yang khusus Lab Dental saja
          Filter by LabCost > 0 -->
          @if($tindakan->lab_cost>0)
          <tr>
            <td class="text-center" style="width: 20px;">
              <button type="button" class="btn btn-xs btn-grey" onclick="getDetailTindakan('{{ $tindakan->tindakan_id }}');"><i class="fas fa-edit"></i></button>
            </td>
            <td>{{ $tindakan->created_at }}</td>
            <td>{{ $tindakan->nama_tindakan }}</td>
            <td class="text-right">{{ number_format($tindakan->lab_cost) }}</td>
            <td>~</td>
            <td class="text-right">{{ number_format($tindakan->lab_cost) }}</td>
          </tr>
          @endif
        @endforeach
      </tbody>
    </table>
    <span style="position: absolute; font-size: 10px; right: 20px; bottom: -8px; color: #b9b0b0;">Tindakan Lab Dental</span>
  </div>
</div>
