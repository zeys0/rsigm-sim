@include('components.admin.sidebars.list')
<div class="sidebar sidebar-style-2">
  <div class="sidebar-wrapper scrollbar scrollbar-inner">
      <div class="sidebar-content">
        <ul id="nav" class="nav nav-primary">
          <li class="nav-item">
          @foreach($userMenuList as $listSidebar)
            @if(substr($listSidebar->users_menu->menu_link,0,1)=='#')
              <li class="nav-item">
                <a href="{{ $listSidebar->users_menu->menu_link }}">
                    <i class="{{ $listSidebar->users_menu->menu_icon }}"></i>
                    <p>{{ $listSidebar->users_menu->menu_name }}</p>
                </a>
              </li>
            @else 
              <a data-toggle="collapse" href="{{ $listSidebar->users_menu->menu_link }}" class="collapsed" aria-expanded="false">
                <i class="{{ $listSidebar->users_menu->menu_icon }}"></i>
                <p>{{ $listSidebar->users_menu->menu_name }}</p>
                <span class="caret"></span>
              </a>
            @endif
          @endforeach
          </li>
        </ul>
      </div>
  </div>
</div>