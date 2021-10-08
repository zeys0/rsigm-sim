@include('components.admin.sidebars.list')

<div class="sidebar sidebar-style-2">
    <div class="sidebar-wrapper scrollbar scrollbar-inner">
        <div class="sidebar-content">
            <ul id="nav" class="nav nav-primary">
                @foreach($userMenuList as $listSidebar)
                    @if(substr($listSidebar->users_menu->menu_link,0,1)!='#')
                        @component(
                            'components.admin.sidebars.noSubMenu',
                            [
                                'menu_link' => $listSidebar->users_menu->menu_link,
                                'menu_icon' => $listSidebar->users_menu->menu_icon,
                                'menu_name' => $listSidebar->users_menu->menu_name
                            ]
                        )
                        @endcomponent
                    @else
                        @component(
                            'components.admin.sidebars.subMenu',
                                [
                                    'menu_link' => $listSidebar->users_menu->menu_link,
                                    'menu_icon' => $listSidebar->users_menu->menu_icon,
                                    'menu_name' => $listSidebar->users_menu->menu_name,
                                    'childs' => $userSubMenuList[$listSidebar->users_menu->menu_name]
                                ]
                            )
                        @endcomponent
                    @endif
                @endforeach
            </ul>
        </div>
    </div>
</div>
