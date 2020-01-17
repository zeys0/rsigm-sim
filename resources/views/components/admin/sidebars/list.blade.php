@component('components.admin.sidebars.base')
  @php($mains = array())
  @php($mains_id = array())
  @php($submenus = array())

  @foreach($userMenuList as $menu)
    @if($menu->menu_is_main != 0)
      @php($submenus[] = $menu)
      @if(!in_array($menu->menu_is_main, $mains_id))
        @php($mains_id[] = $menu->menu_is_main)
      @endif
    @else
        @php($mains[] = $menu)
    @endif
  @endforeach

  @foreach($mains as $main)
    @if(in_array($main->id, $mains_id))
      <li class="nav-item">
        <a data-toggle="collapse" href="{{ $main->menu_link }}" class="collapsed" aria-expanded="false">
            <i class="{{ $main->menu_icon }}"></i>
            <p>{{ $main->menu_name }}</p>
            <span class="caret"></span>
        </a>
        <div class="collapse" id="{{ substr($main->menu_link, 1) }}">
          <ul class="nav nav-collapse">
          @foreach($submenus as $submenu)
            <li>
              <a href="{{ $submenu->menu_link }}">
                <span class="sub-item">{{ $submenu->menu_name }}</span>
              </a>
            </li>
          @endforeach
          </ul>
        </div>
      </li>
    @else
      <li class="nav-item">
        <a href="{{ $main->menu_link }}">
            <i class="{{ $main->menu_icon }}"></i>
            <p>{{ $main->menu_name }}</p>
        </a>
      </li>
    @endif
  @endforeach

@endcomponent