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
        <div class="input-group-append">
            <button class="btn btn-outline-info" type="button"
                style="border-radius: 0px 5px 5px 0px;"
                onclick="setAssignPenulis('{{ $name }}', '{{ $detailId }}')">
                Assign Penulis
            </button>
        </div>
    </div>

    @if($writtenByName)
    <label class="col-md-4 col-form-label">Diverifikasi Oleh</label>
    <div class="input-group col-md-8" style="margin-bottom: 5px;">
        <input type="text" class="form-control" readonly
            value="{{ $verifiedByName ? $verifiedByName . ($verifiedAt ? ' — ' . $verifiedAt : '') : '' }}"
            placeholder="Belum diverifikasi">
        <div class="input-group-append">
            <button class="btn btn-outline-primary" type="button"
                style="border-radius: 0px 5px 5px 0px;"
                onclick="setVerificationTab('{{ $name }}', '{{ $detailId }}')">
                Verifikasi
            </button>
        </div>
    </div>
    @endif
</div>
