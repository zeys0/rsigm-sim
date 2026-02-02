<div class="col-12 text-right my-4">
  <button
    type="button"
    id="{{ $name }}"
    data-name="{{ $name }}"
    data-id="{{ $data['id'] ?? '' }}"
    data-pendaftaran="{{ $data['log_pendaftaran_id'] ?? '' }}"
    class="{{ isset($class) ? $class : 'btn btn-default btn-border' }}"
    onclick="window.open(`{{ $url }}{{ $data['log_pendaftaran_id'] ?? '' }}/{{ $name }}`, '_blank')"
  >{{ $label }}</button>
</div>
