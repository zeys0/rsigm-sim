<?php
                            $menu_app = $this->rbac->menu_app('main');
                            if (is_array($menu_app)) {
                                foreach ($menu_app['menus'] as $mn) {
                                    if (!empty($mn['menu_name']) && $mn['link'] == "#") {
                                        if ($mn['sub']['submenu']) {
                                            ?>

                                            <li class="m-menu__item  m-menu__item--submenu" aria-haspopup="true"  m-menu-submenu-toggle="hover">
                                                <a  href="#" class="m-menu__link m-menu__toggle" title="<?php echo $mn['description']; ?>">
                                                    <i class="m-menu__link-icon <?php echo $mn['icon']; ?>"></i>
                                                    <span class="m-menu__link-text">
                                                        <?php echo $mn['menu_name']; ?>
                                                    </span>
                                                    <i class="m-menu__ver-arrow la la-angle-right"></i>
                                                </a>
                                                <div class="m-menu__submenu ">
                                                    <span class="m-menu__arrow"></span>
                                                    <ul class="m-menu__subnav">
                                                        <li class="m-menu__item  m-menu__item--parent" aria-haspopup="true" >
                                                            <span class="m-menu__link">
                                                                <span class="m-menu__link-text"><?php echo $mn['menu_name']; ?></span>
                                                            </span>
                                                        </li>

                                                        <?php
                                                        foreach ($mn['sub']['submenu'] as $submn) {
                                                            if ($submn) {
                                                                ?>
                                                                <li class="m-menu__item " aria-haspopup="true" >
                                                                    <a  href="<?= site_url($submn['link']) }}" title="<?= $submn['description']; ?>" class="m-menu__link ">
                                                                        <i class="m-menu__link-bullet m-menu__link-bullet--dot">
                                                                            <span></span>
                                                                        </i>
                                                                        <span class="m-menu__link-text">
                                                                            <?= $submn['menu_name']; ?>
                                                                        </span>
                                                                    </a>
                                                                </li>
                                                                <?php
                                                            }
                                                        }
                                                        ?>                                                        
                                                    </ul>
                                                </div>
                                            </li>
                                            <?php
                                        }
                                    } else {
                                        ?>

                                        <li class="m-menu__item" aria-haspopup="true" >
                                            <a title="<?php echo $mn['description']; ?>" href="<?php echo site_url($mn['link']) }}" class="m-menu__link ">
                                                <i class="m-menu__link-icon <?php echo $mn['icon']; ?>"></i>
                                                <span class="m-menu__link-title">
                                                    <span class="m-menu__link-wrap">
                                                        <span class="m-menu__link-text">
                                                            <?php echo $mn['menu_name']; ?>
                                                        </span>
                                                    </span>
                                                </span>
                                            </a>
                                        </li>
                                        <?php
                                    }
                                }
                            }
                            ?> 