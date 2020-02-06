<li class="nav-item">
    <a data-toggle="collapse" href="{{ $menu_link }}" class="collapsed" aria-expanded="false">
        <i class="{{ $menu_icon }}"></i>
        <p>{{ $menu_name }}</p>
        <span class="caret"></span>
    </a>
    <div class="collapse" id="{{ str_replace('#', '', $menu_link) }}">
        <ul class="nav nav-collapse">
            @foreach($childs as $child)
            <li>
                <a href="{{ $child->users_menu->menu_link }}">
                    <span class="sub-item">{{ $child->users_menu->menu_name }}</span>
                </a>
            </li>
            @endforeach
        </ul>
    </div>
</li>
