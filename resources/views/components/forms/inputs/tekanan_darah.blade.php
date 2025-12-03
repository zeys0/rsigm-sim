<div class="form-group form-inline {{ $formClass ?? 'col-12' }}">
  <label class="col-md-4 col-form-label" style="text-align: left;">
    {{ $label }} @if(isset($required) && $required)<span class="text-danger" style="margin-left: 5px">*</span>@endif
  </label>
  <div class="col-md-8">
    <div class="input-group">
      <input
        type="text"
        id="{{ $items[0]['name'] }}"
        name="{{ $items[0]['name'] }}"
        class="form-control"
        placeholder="{{ $items[0]['label'] ?? 'Sistole' }}"
        value="{{ $data[$items[0]['name']] ?? '' }}"
        {{ isset($required) && $required ? 'required' : '' }}
        data-parsley-errors-messages-disabled
      />
      <div class="input-group-append input-group-prepend">
        <span class="input-group-text" style="padding: 4px;">{{ $separator ?? '/' }}</span>
      </div>
      <input
        type="text"
        id="{{ $items[1]['name'] }}"
        name="{{ $items[1]['name'] }}"
        class="form-control"
        placeholder="{{ $items[1]['label'] ?? 'Sistole' }}"
        value="{{ $data[$items[1]['name']] ?? '' }}"
        {{ isset($required) && $required ? 'required' : '' }}
        data-parsley-errors-messages-disabled
      />
      <div class="input-group-append">
        <span class="input-group-text">{!! $unit !!}</span>
      </div>
    </div>
  </div>
</div>
