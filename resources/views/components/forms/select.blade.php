<div class="form-group form-inline">
    <label class="col-md-4 col-form-label" style="text-align: left;">{{ $label }}</label>
    <div class="col-md-8">
        <select
          id="{{ $name }}" 
          name="{{ $name }}"
          class="form-group input-full required select2" 
          style="width: 100%;"
          {{ isset($readonly) ? 'disabled' : '' }}>
            @foreach($options as $option)
              <option value="{{ $option['value'] }}">{{ $option['label'] }}</option>
            @endforeach
        </select>
    </div>
</div>
