@component('components.admin.sidebars.base')
  @foreach($userMenuList as $menu)  
    <li class="nav-item">
      <a href="{{ $menu->menu_link }}">
          <i class="{{ $menu->menu_icon }}"></i>
          <p>{{ $menu->menu_name }}</p>
      </a>
    </li>
  @endforeach
@endcomponent