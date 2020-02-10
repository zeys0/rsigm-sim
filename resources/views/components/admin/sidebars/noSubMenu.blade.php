<li class="nav-item @if($menu_link == substr(url()->current(), strrpos(url()->current(), '/'))) active @endif">
    <a href="{{ $menu_link }}">
        <i class="{{ $menu_icon }}"></i>
        <p>{{ $menu_name }}</p>
    </a>
</li>
