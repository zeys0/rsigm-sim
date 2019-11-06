<br><br><br>
<div class="col-md-6 ml-auto mr-auto">
    <div class="row image-gallery">
        @foreach ($radiologi_image as $item)
        <a href="{{ asset('images/radiologi/big/big-') }}{{ $item->image }}" data-fancybox="images"
            class="col-6 col-md-3 mb-4">
            <img src="{{ asset('images/radiologi/small/small-') }}{{ $item->image }}" class="img-fluid" />
        </a>
        @endforeach
    </div>
</div>
