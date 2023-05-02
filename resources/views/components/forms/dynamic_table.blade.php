<div class="col-md-12">
  <div class="form-group">
    <div class="col-md-12">
      <div class="table-responsive">
        <table id="tabel-data-{{$riwayatPasien->id}}" class="display table table-striped" width="100%">
          <thead>
            @foreach ($headerTable as $headerTable)
            <th style="text-align: {{ $headerTable['align'] }};" @if(isset($headerTable['colspan'])) colspan="{{ $headerTable['colspan'] }}" @endif>{!! $headerTable['name'] !!}</th>
            @endforeach
          </thead>

          <tbody>
            @php
            $total = 0;
            @endphp

            @foreach ($data as $dataDetail)
            <tr>
              <td style="width: 130px;">{{ date('Y-m-d H:i', strtotime($dataDetail->created_at)) }}</td>
              <td>{{ $dataDetail->nama_tindakan }} (*{{ $dataDetail->jumlah }})</td>
              <td>
                @foreach ($dataDetail->tenaga_medis as $tenagaMedis)
                  {{ $tenagaMedis->karyawan->name ?? 'Data belum tersedia' }}  ({{ $tenagaMedis->sebagai }})<br>
                @endforeach
              </td>
              <td style="text-align: left;" @if($dataDetail->log_type == 'Spesialis') colspan='2' @endif>{{ $dataDetail->keterangan ?? '-' }}</td>
              @if (Auth()->user()->tipe != 'Mahasiswa')
              <td class="text-center">
                <!-- delete tindakan button -->
                <button type="button" @if(strtolower($status) != 'done') onclick="deleteTindakan({{$dataDetail->id}}, {{$riwayatPasien->log_pendaftaran_id}})" @endif class="btn btn-danger btn-xs" @if((strtolower($status) == 'done') || ($dataDetail->status_tindakan == 'Done')) disabled='disabled' @endif><i class="icon-trash"></i></button>
              </td>
              @endif
              @php
              if($dataDetail->total_tarif == 0){
                $total += $dataDetail->tarif_pembulatan;
              } else {
                $total += $dataDetail->total_tarif;
              }
              @endphp
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
