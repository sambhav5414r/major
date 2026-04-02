
    <!-- Sidebar Brand -->
    <div class="sidebar-brand flex items-center px-6 bg-white border-b border-gray-100 shadow-sm" style="height: 3.5rem;">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 transition-transform duration-300 hover:scale-[1.02] no-underline">
            <div class="w-10 h-10 flex items-center justify-center rounded-full bg-gradient-to-br from-[#173152] to-[#192F51] p-[2px] shadow-sm">
                <div class="w-full h-full rounded-full bg-white flex items-center justify-center">
                    <span class="text-[#173152] font-black text-[9px]">વર્ટેક્ષ</span>
                </div>
            </div>
            <div class="flex flex-col">
                <h1 class="text-lg font-black tracking-tighter leading-none m-0 p-0 flex items-baseline">
                    <span class="text-[#173152]">VER</span>
                    <span class="text-[#F67325]">T</span>
                    <span class="text-[#173152]">EX</span>
                </h1>
                <p class="text-[8px] uppercase tracking-[0.25em] text-[#F67325] font-black m-0 p-0 mt-0.5">Enterprise</p>
            </div>
        </a>
    </div>

    <!-- Sidebar Wrapper -->
    <div class="sidebar-wrapper">
        <nav class="mt-2">
            <ul class="nav sidebar-menu flex-column"
                data-lte-toggle="treeview"
                role="navigation"
                aria-label="Main navigation"
                data-accordion="true">

                <!-- Dashboard -->
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}"
                       class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-speedometer"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <!-- Menus -->
                <li class="nav-item {{ request()->routeIs('admin.menus.*') ? 'menu-open' : '' }}">
                    <a href="#"
                       class="nav-link {{ request()->routeIs('admin.menus.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-list"></i>
                        <p>
                            Menus
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.menus.index') }}"
                               class="nav-link {{ request()->routeIs('admin.menus.index') ? 'active' : '' }}">
                                <p>List All Menu</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.menus.create') }}"
                               class="nav-link {{ request()->routeIs('admin.menus.create') ? 'active' : '' }}">
                                <p>Add New Menu</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Hero Section -->
                <li class="nav-item {{ request()->routeIs('admin.hero.*') ? 'menu-open' : '' }}">
                    <a href="#"
                       class="nav-link {{ request()->routeIs('admin.hero.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-image"></i>
                        <p>
                            Hero Section
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.hero.index') }}"
                               class="nav-link {{ request()->routeIs('admin.hero.index') ? 'active' : '' }}">
                                <p>List All</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.hero.create') }}"
                               class="nav-link {{ request()->routeIs('admin.hero.create') ? 'active' : '' }}">
                                <p>Add New Hero Banner</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Headers -->
                <li class="nav-item {{ request()->routeIs('admin.headers.*') ? 'menu-open' : '' }}">
                    <a href="#"
                       class="nav-link {{ request()->routeIs('admin.headers.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-layout-text-window"></i>
                        <p>
                            Headers
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.headers.index') }}"
                               class="nav-link {{ request()->routeIs('admin.headers.index') ? 'active' : '' }}">
                                <p>List All</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.headers.create') }}"
                               class="nav-link {{ request()->routeIs('admin.headers.create') ? 'active' : '' }}">
                                <p>Add New Header</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Footers -->
                <li class="nav-item {{ request()->routeIs('admin.footers.*') ? 'menu-open' : '' }}">
                    <a href="#"
                       class="nav-link {{ request()->routeIs('admin.footers.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-layout-text-window-reverse"></i>
                        <p>
                            Footers
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.footers.index') }}"
                               class="nav-link {{ request()->routeIs('admin.footers.index') ? 'active' : '' }}">
                                <p>List All</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.footers.create') }}"
                               class="nav-link {{ request()->routeIs('admin.footers.create') ? 'active' : '' }}">
                                <p>Add New Footer</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Categories -->
                <li class="nav-item {{ request()->routeIs('admin.categories.*') ? 'menu-open' : '' }}">
                    <a href="#"
                       class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-folder"></i>
                        <p>
                            Categories
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.categories.index') }}"
                               class="nav-link {{ request()->routeIs('admin.categories.index') ? 'active' : '' }}">
                                <p>List All</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.categories.create') }}"
                               class="nav-link {{ request()->routeIs('admin.categories.create') ? 'active' : '' }}">
                                <p>Add New Category</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Products -->
                <li class="nav-item {{ request()->routeIs('admin.products.*') ? 'menu-open' : '' }}">
                    <a href="#"
                       class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-box-seam"></i>
                        <p>
                            Products
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.products.index') }}"
                               class="nav-link {{ request()->routeIs('admin.products.index') ? 'active' : '' }}">
                                <p>List All Products</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.products.create') }}"
                               class="nav-link {{ request()->routeIs('admin.products.create') ? 'active' : '' }}">
                                <p>Add New Product</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Orders / Payments -->
                <li class="nav-item {{ request()->routeIs('admin.payments.*') || request()->routeIs('admin.orders.*') ? 'menu-open' : '' }}">
                    <a href="#"
                       class="nav-link {{ request()->routeIs('admin.payments.*') || request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-credit-card"></i>
                        <p>
                            Orders
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.orders.all') }}"
                               class="nav-link {{ request()->routeIs('admin.orders.all') ? 'active' : '' }}">
                                <p>All Orders</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.orders.pending') }}"
                               class="nav-link {{ request()->routeIs('admin.orders.pending') ? 'active' : '' }}">
                                <p>Pending Orders</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.orders.completed') }}"
                               class="nav-link {{ request()->routeIs('admin.orders.completed') ? 'active' : '' }}">
                                <p>Completed Orders</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.orders.failed') }}"
                               class="nav-link {{ request()->routeIs('admin.orders.failed') ? 'active' : '' }}">
                                <p>Failed Orders</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.orders.refunded') }}"
                               class="nav-link {{ request()->routeIs('admin.orders.refunded') ? 'active' : '' }}">
                                <p>Refunded Orders</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Contacts -->
                <li class="nav-item">
                    <a href="{{ route('admin.contacts.index') }}"
                       class="nav-link {{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-envelope"></i>
                        <p>Contact Messages</p>
                    </a>
                </li>



            </ul>
        </nav>
    </div>

</aside>
