<div class="row">
    @foreach($options as $option)
      <div class="col-{{ $option['col'] }}">
          <img width="100%" src="{{ asset($option['src']) }}" alt="">
      </div>
    @endforeach
</div>