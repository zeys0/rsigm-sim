<div class="form-group form-inline form-check">
    <label class="col-md-4 col-form-label" style="text-align: left;">{{ $label }}</label>
    <div class="col-md-8">
        <input type="file" id="{{ $name }}" name="{{ $name }}[]" class="form-control input-full"
            value="{{ isset($readonly) && $readonly && $value == '' ? '-' : $value }}"
            placeholder="{{ $placeholder ?? $label }}" {{ isset($readonly) && $readonly ? 'readonly' : '' }} multiple />
    </div>
    <br><br><br>
    <div class="col-md-6 ml-auto mr-auto">
        <div class="row image-gallery">
            <a href="https://source.unsplash.com/eWFdaPRFjwE/1500x1000" data-fancybox="images"
                class="col-6 col-md-3 mb-4">
                <img src="https://source.unsplash.com/eWFdaPRFjwE/240x160" class="img-fluid" />
            </a>
            <a href="https://source.unsplash.com/eWFdaPRFjwE/1500x1000" data-fancybox="images"
                class="col-6 col-md-3 mb-4">
                <img src="https://source.unsplash.com/eWFdaPRFjwE/240x160" class="img-fluid" />
            </a>
            <a href="https://source.unsplash.com/eWFdaPRFjwE/1500x1000" data-fancybox="images"
                class="col-6 col-md-3 mb-4">
                <img src="https://source.unsplash.com/eWFdaPRFjwE/240x160" class="img-fluid" />
            </a>
        </div>
    </div>

</div>
