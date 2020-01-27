<div class="col-md-2 col-12">
  <ul class="nav flex-column nav-pills nav-secondary" id="pills-tab" role="tablist" aria-orientation="vertical">
    @foreach ($form as $tabName => $tab)
      <li class="nav-item" style="background-color: white;">
        <a
            class="nav-link {{ $loop->first ? 'active' : '' }}"
            id="btn-tab-{{ $loop->index }}-{{ $riwayatPasien->id }}"
            data-toggle="pill"
            href="#area-tab-{{ $loop->index }}-{{ $riwayatPasien->id }}"
            role="tab"
            style="text-align: left; padding-left: 5px;"
            onclick="setButtonActive(this);"
        >
          {{ $tabName }}
        </a>
      </li>
    @endforeach
  </ul>
</div>
