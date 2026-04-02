{{-- Top Bar --}}
@php
    $normalizeMenuUrl = function ($value) {
        if (blank($value)) {
            return '#';
        }

        if (\Illuminate\Support\Str::startsWith($value, ['http://', 'https://', '/', '#'])) {
            return $value;
        }

        return url($value);
    };

    $hasHomeMenu = $menus->contains(function ($menu) {
        return strcasecmp(trim((string) $menu->title), 'Home') === 0;
    });

    $hasChatbotSupportLink = function ($menu) {
        if (strcasecmp(trim((string) $menu->title), 'Support') !== 0) {
            return false;
        }

        return $menu->items->contains(function ($item) {
            return strcasecmp(trim((string) $item->title), 'Chatbot') === 0;
        });
    };
@endphp

<div class="hidden sm:block bg-primary text-white py-2.5">
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap justify-between items-center text-sm">
          <div class="flex items-center space-x-6">
            <a href="https://wa.me/918128148645" target="_blank" class="flex items-center hover:text-[#F67325] transition-colors duration-300">
              <i class="fab fa-whatsapp w-4 mr-2 text-green-400"></i>
              <span class="font-medium">+91 8128148645</span>
            </a>
            <a href="https://mail.google.com/mail/?view=cm&fs=1&to=hello.vertexenterprise@gmail.com" target="_blank" class="flex items-center hover:text-[#F67325] transition-colors duration-300">
              <i class="fas fa-envelope w-4 mr-2"></i>
              <span class="font-medium">hello.vertexenterprise@gmail.com</span>
            </a>
          </div>

          <div class="hidden md:flex items-center space-x-4">
            <span class="text-xs bg-white/10 px-3 py-1 rounded">GST: 24ABCD1234ABCD1Z5</span>
          </div>
        </div>
    </div>
</div>

{{-- Main Header --}}
<header class="bg-white shadow-lg sticky top-0 z-50 backdrop-blur-sm bg-white/95">
    <nav class="container mx-auto px-4">
        <div class="flex items-center justify-between h-24">
          <!-- Logo -->
          <a href="{{ url('/') }}" class="flex-shrink-0 flex items-center group mr-8">
            <div class="flex items-center space-x-3">
                <div class="w-12 h-12 flex items-center justify-center border-2 border-[#173152] rounded-full group-hover:border-[#F67325] transition-all duration-300 transform group-hover:scale-110 shadow-sm bg-white">
                    <span class="text-[#173152] font-bold text-lg">વર્ટેક્ષ</span>
                </div>
                <div class="hidden sm:block leading-tight">
                    <h1 class="text-xl lg:text-2xl font-black tracking-tighter">
                        <span class="text-[#173152]">VER</span><span class="text-[#F67325]">T</span><span class="text-[#173152]">EX</span>
                    </h1>
                    <p class="text-[9px] uppercase tracking-[0.2em] text-[#F67325] font-extrabold m-0">Innovation For Life</p>
                </div>
            </div>
          </a>

          <!-- Desktop Menu - Centered -->
          <div class="hidden lg:flex flex-1 justify-center">
            <ul class="flex items-center space-x-8 xl:space-x-12">
              @if(!$hasHomeMenu)
                  @php
                      $homeUrl = route('home');
                      $isHomeActive = request()->url() === $homeUrl;
                  @endphp
                  <li>
                      <a href="{{ $homeUrl }}" class="text-[#173152] font-bold hover:text-[#F67325] transition-colors duration-300 text-sm xl:text-base relative group tracking-tight">
                          Home
                          <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-[#F67325] transition-all duration-300 group-hover:w-full {{ $isHomeActive ? 'w-full' : '' }}"></span>
                      </a>
                  </li>
              @endif
              @foreach($menus as $menu)
                  @php
                      $menuUrl = $normalizeMenuUrl($menu->url);
                      $isActive = $menuUrl !== '#' && request()->url() === $menuUrl;
                  @endphp
                  @if($menu->items->count())
                      <li class="relative group py-8">
                          <button class="flex items-center text-[#173152] font-bold hover:text-[#F67325] transition-colors duration-300 text-sm xl:text-base tracking-tight">
                              {{ $menu->title }}
                              <i class="fas fa-chevron-down ml-2 text-[8px] transition-transform duration-300 group-hover:rotate-180"></i>
                          </button>
                          <ul class="absolute left-1/2 -translate-x-1/2 mt-0 w-56 bg-white rounded-2xl shadow-2xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50 border border-gray-100 p-2 transform origin-top scale-95 group-hover:scale-100">
                              @foreach($menu->items as $item)
                                  <li>
                                      <a href="{{ $normalizeMenuUrl($item->url) }}" class="block px-4 py-3 text-sm font-semibold text-[#173152] hover:bg-orange-50 hover:text-[#F67325] transition-all duration-200 rounded-xl">
                                          {{ $item->title }}
                                      </a>
                                  </li>
                              @endforeach
                              @if(strcasecmp(trim((string) $menu->title), 'Support') === 0 && !$hasChatbotSupportLink($menu))
                                  <li>
                                      <a href="#chatbot" class="open-chatbot-link block px-4 py-3 text-sm font-semibold text-[#173152] hover:bg-orange-50 hover:text-[#F67325] transition-all duration-200 rounded-xl">
                                          Chatbot
                                      </a>
                                  </li>
                              @endif
                          </ul>
                      </li>
                  @else
                      <li>
                          <a href="{{ $menuUrl }}" class="text-[#173152] font-bold hover:text-[#F67325] transition-colors duration-300 text-sm xl:text-base relative group tracking-tight">
                              {{ $menu->title }}
                              <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-[#F67325] transition-all duration-300 group-hover:w-full {{ $isActive ? 'w-full' : '' }}"></span>
                          </a>
                      </li>
                  @endif
              @endforeach
            </ul>
          </div>
          
          <!-- Actions: Search & Profile -->
          <div class="hidden lg:flex items-center space-x-6 ml-8">
            <!-- Search Bar -->
            <form action="{{ route('search') }}" method="GET" class="relative group">
              <input type="text" name="query" placeholder="Search..." 
                class="w-36 xl:w-48 bg-gray-100 border-0 rounded-full py-2.5 pl-5 pr-10 focus:w-64 focus:bg-white focus:ring-2 focus:ring-secondary/10 transition-all duration-500 text-sm outline-none shadow-inner">
              <button type="submit" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-secondary transition-colors">
                <i class="fas fa-search"></i>
              </button>
            </form>

            @auth
            <!-- Wishlist Icon -->
            <a href="{{ route('wishlist.index') }}" class="relative group p-2 text-gray-500 hover:text-secondary transition-all">
              <i class="fas fa-heart text-xl"></i>
              @php $wishlistCount = Auth::user()->wishlists()->count(); @endphp
              @if($wishlistCount > 0)
                <span class="absolute -top-1 -right-1 bg-secondary text-white text-[10px] font-bold w-5 h-5 flex items-center justify-center rounded-full shadow-lg border-2 border-white animate-pulse">
                  {{ $wishlistCount }}
                </span>
              @endif
            </a>

            <!-- Cart Icon -->
            <a href="{{ route('cart.index') }}" class="relative group p-2 text-gray-500 hover:text-secondary transition-all">
              <i class="fas fa-shopping-cart text-xl"></i>
              @php $cartCount = Auth::user()->carts()->sum('quantity'); @endphp
              @if($cartCount > 0)
                <span class="absolute -top-1 -right-1 bg-primary text-white text-[10px] font-bold w-5 h-5 flex items-center justify-center rounded-full shadow-lg border-2 border-white">
                  {{ $cartCount }}
                </span>
              @endif
            </a>
            @endauth

            @auth
              <!-- Profile Dropdown -->
              <div class="relative group py-2">
                <button class="flex items-center space-x-3 p-1 rounded-full hover:bg-gray-50 transition-all duration-300 border border-transparent hover:border-gray-100">
                  <div class="w-10 h-10 rounded-full bg-gradient-to-br from-primary to-primary-dark flex items-center justify-center text-white font-bold shadow-md">
                    {{ substr(Auth::user()->name, 0, 1) }}
                  </div>
                  <i class="fas fa-chevron-down text-[10px] text-gray-400 group-hover:text-secondary transition-colors"></i>
                </button>
                
                <div class="absolute right-0 mt-2 w-72 bg-white rounded-3xl shadow-2xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50 border border-gray-50 overflow-hidden transform origin-top-right scale-95 group-hover:scale-100">
                  <div class="p-6 bg-gradient-to-br from-gray-50 to-white border-b border-gray-100">
                    <div class="flex items-center space-x-4">
                      <div class="w-12 h-12 rounded-full bg-secondary flex items-center justify-center text-white text-xl font-bold shadow-inner">
                        {{ substr(Auth::user()->name, 0, 1) }}
                      </div>
                      <div>
                        <p class="font-bold text-primary truncate w-40">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-gray-500 truncate w-40">{{ Auth::user()->email }}</p>
                      </div>
                    </div>
                  </div>
                  
                  <div class="p-2">
                    <a href="{{ route('user.orders') }}" class="flex items-center space-x-3 px-4 py-3 text-sm text-gray-600 hover:bg-orange-50 hover:text-secondary rounded-2xl transition-all duration-200">
                      <div class="w-8 h-8 rounded-lg bg-orange-100 flex items-center justify-center text-secondary">
                        <i class="fas fa-shopping-bag"></i>
                      </div>
                      <span class="font-semibold">My Orders</span>
                    </a>

                    <a href="{{ route('user.profile') }}" class="flex items-center space-x-3 px-4 py-3 text-sm text-gray-600 hover:bg-orange-50 hover:text-secondary rounded-2xl transition-all duration-200">
                      <div class="w-8 h-8 rounded-lg bg-orange-100 flex items-center justify-center text-secondary">
                        <i class="fas fa-user-cog"></i>
                      </div>
                      <span class="font-semibold">Profile Settings</span>
                    </a>
                    
                    @if(Auth::user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 px-4 py-3 text-sm text-gray-600 hover:bg-blue-50 hover:text-primary rounded-2xl transition-all duration-200">
                      <div class="w-8 h-8 rounded-lg bg-blue-100 flex items-center justify-center text-primary">
                        <i class="fas fa-user-shield"></i>
                      </div>
                      <span class="font-semibold">Admin Panel</span>
                    </a>
                    @endif

                    <div class="border-t border-gray-100 my-2 mx-4"></div>

                    <a href="{{ route('logout') }}"
                       data-logout-form="logout-form-nav"
                       class="logout-btn flex items-center space-x-3 px-4 py-3 text-sm text-red-500 hover:bg-red-50 rounded-2xl transition-all duration-200">
                      <div class="w-8 h-8 rounded-lg bg-red-100 flex items-center justify-center text-red-500">
                        <i class="fas fa-sign-out-alt"></i>
                      </div>
                      <span class="font-semibold">Logout</span>
                    </a>
                    <form id="logout-form-nav" action="{{ route('logout') }}" method="POST" class="hidden">
                      @csrf
                    </form>
                  </div>
                </div>
              </div>
            @else
              <a href="{{ route('login') }}" class="bg-primary hover:bg-primary-dark text-white px-6 py-2.5 rounded-full font-bold text-sm shadow-lg hover:shadow-primary/30 transition-all duration-300 hover:-translate-y-0.5">
                Sign In
              </a>
            @endauth
          </div>

          <!-- Mobile Menu Button -->
          <button id="mobile-menu-btn" class="lg:hidden text-[#173152] focus:outline-none p-2 hover:bg-gray-100 rounded-lg transition-colors" aria-label="Toggle mobile menu">
            <i id="mobile-menu-icon" class="fas fa-bars text-2xl"></i>
          </button>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden lg:hidden border-t border-gray-100 bg-white/98 backdrop-blur-md pb-8">
            <div class="p-6">
              <!-- Mobile Search -->
              <form action="{{ route('search') }}" method="GET" class="relative mb-8">
                <input type="text" name="query" placeholder="Search products..." 
                  class="w-full bg-gray-50 border border-gray-100 rounded-2xl py-3.5 pl-5 pr-12 focus:ring-2 focus:ring-secondary/20 focus:border-secondary transition-all text-sm outline-none">
                <button type="submit" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400">
                  <i class="fas fa-search"></i>
                </button>
              </form>

              @auth
              <!-- Mobile Cart & Wishlist -->
              <div class="grid grid-cols-2 gap-4 mb-8">
                <a href="{{ route('cart.index') }}" class="flex items-center justify-center space-x-3 bg-white border border-gray-100 py-4 rounded-2xl text-primary font-bold shadow-sm relative">
                  <i class="fas fa-shopping-cart text-secondary"></i>
                  <span>Cart</span>
                  @php $cartCount = Auth::user()->carts()->sum('quantity'); @endphp
                  @if($cartCount > 0)
                    <span class="absolute top-2 right-2 bg-primary text-white text-[8px] w-4 h-4 flex items-center justify-center rounded-full">{{ $cartCount }}</span>
                  @endif
                </a>
                <a href="{{ route('wishlist.index') }}" class="flex items-center justify-center space-x-3 bg-white border border-gray-100 py-4 rounded-2xl text-primary font-bold shadow-sm relative">
                  <i class="fas fa-heart text-secondary"></i>
                  <span>Wishlist</span>
                  @php $wishlistCount = Auth::user()->wishlists()->count(); @endphp
                  @if($wishlistCount > 0)
                    <span class="absolute top-2 right-2 bg-secondary text-white text-[8px] w-4 h-4 flex items-center justify-center rounded-full">{{ $wishlistCount }}</span>
                  @endif
                </a>
              </div>
              @endauth

              <!-- User Profile (Mobile) -->
              @auth
              <div class="bg-gradient-to-br from-gray-50 to-white rounded-3xl p-6 border border-gray-100 mb-8 shadow-sm">
                <div class="flex items-center space-x-4 mb-6">
                  <div class="w-14 h-14 rounded-full bg-secondary flex items-center justify-center text-white text-2xl font-bold shadow-lg">
                    {{ substr(Auth::user()->name, 0, 1) }}
                  </div>
                  <div class="flex-1 min-w-0">
                    <p class="font-bold text-primary text-lg truncate">{{ Auth::user()->name }}</p>
                    <p class="text-sm text-gray-500 truncate">{{ Auth::user()->email }}</p>
                  </div>
                </div>
                
                <div class="grid grid-cols-2 gap-3">
                  <a href="{{ route('user.orders') }}" class="flex items-center justify-center space-x-2 bg-white border border-gray-100 py-3 rounded-2xl text-primary font-bold text-sm hover:bg-orange-50 hover:text-secondary transition-all shadow-sm">
                    <i class="fas fa-shopping-bag text-xs"></i>
                    <span>Orders</span>
                  </a>
                  <a href="{{ route('user.profile') }}" class="flex items-center justify-center space-x-2 bg-white border border-gray-100 py-3 rounded-2xl text-primary font-bold text-sm hover:bg-orange-50 hover:text-secondary transition-all shadow-sm">
                    <i class="fas fa-user-cog text-xs"></i>
                    <span>Profile</span>
                  </a>
                  <a href="{{ route('logout') }}" data-logout-form="logout-form-nav-mobile" class="logout-btn flex items-center justify-center space-x-2 bg-red-50 py-3 rounded-2xl text-red-500 font-bold text-sm hover:bg-red-100 transition-all">
                    <i class="fas fa-sign-out-alt text-xs"></i>
                    <span>Logout</span>
                  </a>
                  <form id="logout-form-nav-mobile" action="{{ route('logout') }}" method="POST" class="hidden">
                    @csrf
                  </form>
                </div>
              </div>
              @else
              <div class="grid grid-cols-2 gap-4 mb-8">
                <a href="{{ route('login') }}" class="flex items-center justify-center bg-primary text-white py-4 rounded-2xl font-bold text-sm shadow-lg shadow-primary/20">
                  <i class="fas fa-sign-in-alt mr-2"></i>
                  Sign In
                </a>
                <a href="{{ route('register') }}" class="flex items-center justify-center bg-white border-2 border-primary text-primary py-4 rounded-2xl font-bold text-sm">
                  <i class="fas fa-user-plus mr-2"></i>
                  Register
                </a>
              </div>
              @endauth

              <!-- Mobile Nav Links -->
              <nav>
                <ul class="space-y-2">
                  @if(!$hasHomeMenu)
                    @php
                      $homeUrl = route('home');
                      $isHomeActive = request()->url() === $homeUrl;
                    @endphp
                    <li>
                      <a href="{{ $homeUrl }}" class="flex items-center p-4 rounded-2xl font-bold transition-all {{ $isHomeActive ? 'bg-orange-50 text-secondary' : 'text-primary hover:bg-gray-50' }}">
                        <i class="fas fa-house mr-3 opacity-50 text-sm"></i>
                        Home
                      </a>
                    </li>
                  @endif
                  @foreach($menus as $menu)
                    @php
                      $menuUrl = $normalizeMenuUrl($menu->url);
                      $isActive = $menuUrl !== '#' && request()->url() === $menuUrl;
                    @endphp
                    @if($menu->items->count())
                      <li>
                        <button class="mobile-parent-toggle w-full flex items-center justify-between p-4 rounded-2xl text-primary font-bold hover:bg-gray-50 transition-all">
                          <span class="flex items-center">
                            <i class="fas fa-folder-open mr-3 text-secondary text-sm"></i>
                            {{ $menu->title }}
                          </span>
                          <i class="fas fa-chevron-down text-xs transition-transform duration-300"></i>
                        </button>
                        <ul class="mobile-submenu hidden mt-2 ml-4 space-y-1 border-l-2 border-gray-50 pl-4">
                          @foreach($menu->items as $item)
                            <li>
                              <a href="{{ $normalizeMenuUrl($item->url) }}" class="block p-3 text-gray-600 font-medium hover:text-secondary hover:translate-x-1 transition-all">
                                {{ $item->title }}
                              </a>
                            </li>
                          @endforeach
                          @if(strcasecmp(trim((string) $menu->title), 'Support') === 0 && !$hasChatbotSupportLink($menu))
                            <li>
                              <a href="#chatbot" class="open-chatbot-link block p-3 text-gray-600 font-medium hover:text-secondary hover:translate-x-1 transition-all">
                                Chatbot
                              </a>
                            </li>
                          @endif
                        </ul>
                      </li>
                    @else
                      <li>
                        <a href="{{ $menuUrl }}" class="flex items-center p-4 rounded-2xl font-bold transition-all {{ $isActive ? 'bg-orange-50 text-secondary' : 'text-primary hover:bg-gray-50' }}">
                          <i class="fas fa-link mr-3 opacity-50 text-sm"></i>
                          {{ $menu->title }}
                        </a>
                      </li>
                    @endif
                  @endforeach
                </ul>
              </nav>
            </div>
        </div>
    </nav>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        // Mobile Menu Toggle
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const mobileMenuIcon = document.getElementById('mobile-menu-icon');

        if (mobileMenuBtn && mobileMenu) {
            mobileMenuBtn.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
                mobileMenu.classList.toggle('animate-fade-in-down');
                
                if (mobileMenuIcon) {
                    mobileMenuIcon.classList.toggle('fa-bars');
                    mobileMenuIcon.classList.toggle('fa-times');
                    mobileMenuIcon.classList.toggle('rotate-90');
                }
            });
        }

        // Mobile Submenu Accordion
        document.querySelectorAll('.mobile-parent-toggle').forEach(button => {
            button.addEventListener('click', () => {
                const submenu = button.nextElementSibling;
                const icon = button.querySelector('.fa-chevron-down');

                if (submenu) submenu.classList.toggle('hidden');
                if (icon) {
                    icon.classList.toggle('rotate-180');
                }
                
                // Close other submenus
                document.querySelectorAll('.mobile-submenu').forEach(other => {
                    if (other !== submenu) {
                        other.classList.add('hidden');
                        const otherIcon = other.previousElementSibling.querySelector('.fa-chevron-down');
                        if (otherIcon) otherIcon.classList.remove('rotate-180');
                    }
                });
            });
        });

        document.querySelectorAll('.open-chatbot-link').forEach(link => {
            link.addEventListener('click', function (event) {
                event.preventDefault();

                const chatToggle = document.getElementById('chat-toggle');
                const chatbotRoot = document.getElementById('chatbot-root');

                if (chatToggle && chatbotRoot && chatbotRoot.classList.contains('pointer-events-none')) {
                    chatToggle.click();
                }

                if (mobileMenu && !mobileMenu.classList.contains('hidden')) {
                    mobileMenu.classList.add('hidden');

                    if (mobileMenuIcon) {
                        mobileMenuIcon.classList.remove('fa-times', 'rotate-90');
                        mobileMenuIcon.classList.add('fa-bars');
                    }
                }
            });
        });
    });
    </script>
</header>
