<div class="form-group form-inline form-check">
    <label class="col-md-4 col-form-label" style="text-align: left;">{{ $label }}</label>
    <div class="col-md-8">
        <input
            type="text"
            id="{{ $name }}"
            name="{{ $name }}"
            class="form-control input-full"
            value="{{ isset($readonly) && $readonly && $value == '' ? '-' : $value }}"
            placeholder="{{ $placeholder ?? $label }}"
            {{ isset($readonly) && $readonly ? 'readonly' : '' }}
        />
    </div>
</div>
