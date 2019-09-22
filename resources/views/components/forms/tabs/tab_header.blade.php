<ul class="nav nav-pills nav-secondary" id="pills-tab" role="tablist" style="padding-left: 20px;">
  @foreach ($form as $tabName => $tab)
    <li class="nav-item" style="background-color: white;">
      <a class="nav-link {{ $loop->first ? 'active' : '' }}" id="btn-tab-{{ $loop->index }}" data-toggle="pill" href="#area-tab-{{ $loop->index }}" role="tab">
        {{ $tabName }}
      </a>
    </li>
  @endforeach
</ul>
