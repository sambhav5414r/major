<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="light">

    <!-- Sidebar Brand -->
    <div class="sidebar-brand">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 group">
            <div class="w-14 h-14 flex items-center justify-center border-2 border-[#173152]
                        rounded-full group-hover:border-[#F67325] transition-colors duration-300">
                <span class="text-[#173152] font-bold text-xl">વર્ટેક્ષ</span>
            </div>
            <div>
                <h1 class="text-3xl font-extrabold tracking-tight">
                    <span class="text-[#173152]">VER</span>
                    <span class="text-[#F67325]">T</span>
                    <span class="text-[#173152]">EX</span>
                </h1>
                <p class="text-xs text-gray-600 font-medium">Enterprise</p>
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
                <li class="nav-item {{ request()->routeIs('menus.*') ? 'menu-open' : '' }}">
                    <a href="#"
                       class="nav-link {{ request()->routeIs('menus.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-list"></i>
                        <p>
                            Menus
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('menus.index') }}"
                               class="nav-link {{ request()->routeIs('menus.index') ? 'active' : '' }}">
                                <p>List All Menu</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('menus.create') }}"
                               class="nav-link {{ request()->routeIs('menus.create') ? 'active' : '' }}">
                                <p>Add New Menu</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Hero Section -->
                <li class="nav-item {{ request()->routeIs('hero.*') ? 'menu-open' : '' }}">
                    <a href="#"
                       class="nav-link {{ request()->routeIs('hero.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-image"></i>
                        <p>
                            Hero Section
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('hero.index') }}"
                               class="nav-link {{ request()->routeIs('hero.index') ? 'active' : '' }}">
                                <p>List All</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('hero.create') }}"
                               class="nav-link {{ request()->routeIs('hero.create') ? 'active' : '' }}">
                                <p>Add New Hero Banner</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Headers -->
                <li class="nav-item {{ request()->routeIs('headers.*') ? 'menu-open' : '' }}">
                    <a href="#"
                       class="nav-link {{ request()->routeIs('headers.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-layout-text-window"></i>
                        <p>
                            Headers
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('headers.index') }}"
                               class="nav-link {{ request()->routeIs('headers.index') ? 'active' : '' }}">
                                <p>List All</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('headers.create') }}"
                               class="nav-link {{ request()->routeIs('headers.create') ? 'active' : '' }}">
                                <p>Add New Header</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Footers -->
                <li class="nav-item {{ request()->routeIs('footers.*') ? 'menu-open' : '' }}">
                    <a href="#"
                       class="nav-link {{ request()->routeIs('footers.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-layout-text-window-reverse"></i>
                        <p>
                            Footers
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('footers.index') }}"
                               class="nav-link {{ request()->routeIs('footers.index') ? 'active' : '' }}">
                                <p>List All</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('footers.create') }}"
                               class="nav-link {{ request()->routeIs('footers.create') ? 'active' : '' }}">
                                <p>Add New Footer</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Contacts -->
                <li class="nav-item {{ request()->routeIs('contacts.*') ? 'menu-open' : '' }}">
                    <a href="{{ route('contacts.index') }}"
                       class="nav-link {{ request()->routeIs('contacts.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-envelope"></i>
                        <p>Contact Messages</p>
                    </a>
                </li>

                <!-- Products -->
                <li class="nav-item {{ request()->routeIs('products.*') ? 'menu-open' : '' }}">
                    <a href="#"
                       class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-box-seam"></i>
                        <p>
                            Products
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('products.index') }}"
                               class="nav-link {{ request()->routeIs('products.index') ? 'active' : '' }}">
                                <p>List All Products</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('products.create') }}"
                               class="nav-link {{ request()->routeIs('products.create') ? 'active' : '' }}">
                                <p>Add New Product</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Payments -->
                <li class="nav-item {{ request()->routeIs('payments.*') ? 'menu-open' : '' }}">
                    <a href="#"
                       class="nav-link {{ request()->routeIs('payments.*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-credit-card"></i>
                        <p>
                            Payments
                            <i class="nav-arrow bi bi-chevron-right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('payments.index') }}"
                               class="nav-link {{ request()->routeIs('payments.index') ? 'active' : '' }}">
                                <p>All Payments</p>
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>

            </ul>
        </nav>
    </div>

</aside>
