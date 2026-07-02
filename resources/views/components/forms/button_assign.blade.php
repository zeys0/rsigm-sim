@php
    $writtenByName  = $data[$name . '_written_by_name'] ?? null;
    $writtenAt      = $data[$name . '_written_at'] ?? null;
    $verifiedByName = $data[$name . '_verified_by_name'] ?? null;
    $verifiedAt     = $data[$name . '_verified_at'] ?? null;
    $detailId       = $detail->id ?? '';
@endphp
<div class="form-group form-inline col-12">
    <label class="col-md-4 col-form-label">Ditulis Oleh</label>
    <div class="input-group col-md-8" style="margin-bottom: 5px;">
        <input type="text" class="form-control" readonly
            value="{{ $writtenByName ? $writtenByName . ($writtenAt ? ' — ' . $writtenAt : '') : '' }}"
            placeholder="Belum ada penulis">
        @if($detail->status != 'Done')
        <div class="input-group-append">
            <button class="btn btn-outline-info" type="button"
                style="border-radius: 0px 5px 5px 0px;"
                onclick="setAssignPenulis('{{ $name }}', '{{ $detailId }}')">
                Assign Penulis
            </button>
        </div>
        @endif
    </div>

    @if($writtenByName)
    <label class="col-md-4 col-form-label">Diverifikasi Oleh</label>
    <div class="col-md-8" style="margin-bottom: 5px;">
        @if($verifiedByName)
            <div class="alert alert-info py-2 mb-0" role="alert">
                <i class="fas fa-check-circle text-info mr-2"></i>
                <strong>Dokumen telah diverifikasi oleh {{ $verifiedByName }}
                pada {{ \Carbon\Carbon::parse($verifiedAt)->translatedFormat('d F Y') }}
                pukul {{ \Carbon\Carbon::parse($verifiedAt)->format('H:i:s') }}</strong>
            </div>
        @else
            <div class="input-group">
                <input type="text" class="form-control" readonly placeholder="Belum diverifikasi">
                @if($detail->status == 'Done')
                <div class="input-group-append">
                    <button class="btn btn-outline-primary" type="button"
                        style="border-radius: 0px 5px 5px 0px;"
                        onclick="setVerificationTab('{{ $name }}', '{{ $detailId }}')">
                        Verifikasi
                    </button>
                </div>
                @endif
            </div>
        @endif
    </div>
    @endif
</div>
