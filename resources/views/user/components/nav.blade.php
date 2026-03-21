{{-- Top Bar --}}
<div class="hidden sm:block bg-primary text-white py-2.5">
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap justify-between items-center text-sm">
          <div class="flex items-center space-x-6">
            <a href="tel:+918128148645" class="flex items-center hover:text-[#F67325] transition-colors duration-300">
              <i class="fas fa-phone w-4 mr-2"></i>
              <span class="font-medium">+91 8128148645</span>
            </a>
            <a href="mailto:hello.vertexenterprise@gmail.com" class="flex items-center hover:text-[#F67325] transition-colors duration-300">
              <i class="fas fa-envelope w-4 mr-2"></i>
              <span class="font-medium">hello.vertexenterprise@gmail.com</span>
            </a>
          </div>

          <div class="hidden md:flex items-center space-x-4">
            <span class="text-xs bg-white/10 px-3 py-1 rounded">GST: 24ABCDE1234F1Z2</span>

            @auth
            <div class="flex items-center space-x-3">
              <span class="text-xs bg-white/20 text-white px-3 py-1 rounded font-medium">Hi, {{ Auth::user()->name }}</span>
              <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form-nav').submit();" class="flex items-center bg-[#F67325] hover:bg-red-500 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-0.5">
                <i class="fas fa-sign-out-alt mr-2"></i>
                Logout
              </a>
              <form id="logout-form-nav" action="{{ route('logout') }}" method="POST" class="hidden">
                @csrf
              </form>
            </div>
            @endauth

          </div>

        </div>
    </div>
</div>

{{-- Main Header --}}
<header class="bg-white shadow-lg sticky top-0 z-50 backdrop-blur-sm bg-white/95">
    <nav class="container mx-auto px-4">
        <div class="flex items-center justify-between h-24">
          <!-- Logo -->
          <a href="{{ url('/') }}" class="flex items-center space-x-3 group">
            <div class="w-14 h-14 flex items-center justify-center border-2 border-[#173152] rounded-full group-hover:border-[#F67325] transition-colors duration-300">
              <span class="text-[#173152] font-bold text-xl">વર્ટેક્ષ</span>
            </div>
            <div>
              <h1 class="text-3xl font-extrabold tracking-tight">
                <span class="text-[#173152]">VER</span><span class="text-[#F67325]">T</span><span class="text-[#173152]">EX</span>
              </h1>
              <p class="text-xs text-gray-600 font-medium">Enterprise</p>
            </div>
          </a>

          <!-- Desktop Menu -->
          <ul class="hidden lg:flex items-center space-x-8">
            @foreach($menus as $menu)
                @if($menu->items->count())
                    <li class="relative group">
                        <a href="{{ $menu->url ?? '#' }}" class="{{ $menu->class ?? 'text-[#173152] font-semibold hover:text-[#F67325] transition-colors duration-300 relative group' }}">
                            {{ $menu->title }}
                            <svg class="inline-block ml-1 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </a>
                        <ul class="absolute left-0 mt-2 w-48 bg-white rounded-lg shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50 border border-gray-100">
                            @foreach($menu->items as $item)
                                <li>
                                    <a href="{{ $item->url }}" class="{{ $item->class ?? 'block px-4 py-3 text-[#173152] hover:bg-[#F67325] hover:text-white transition-colors duration-300 rounded-lg' }}">
                                        {{ $item->title }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </li>
                @else
                    <!-- Single menu -->
                    <li>
                        <a href="{{ $menu->url }}" class="{{ $menu->class ?? 'text-[#173152] font-semibold hover:text-[#F67325] transition-colors duration-300 relative group' }}">
                            {{ $menu->title }}
                        </a>
                    </li>
                @endif
            @endforeach
          </ul>

          <!-- Mobile Menu Button -->
          <button id="mobile-menu-btn" class="lg:hidden text-[#173152] focus:outline-none p-2 hover:bg-gray-100 rounded-lg transition-colors" aria-label="Toggle mobile menu">
            <i id="mobile-menu-icon" class="fas fa-bars text-2xl"></i>
          </button>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden lg:hidden pb-6 border-t border-gray-200 mt-4">
            <ul class="flex flex-col space-y-4 pt-4">

            @foreach($menus as $menu)
                @if($menu->items->count())
                    <li>
                        <button
                            class="mobile-parent-toggle {{ $menu->class ?? 'w-full text-left text-[#173152] font-semibold hover:text-[#F67325] transition-colors py-2 flex items-center justify-between' }}"
                        >
                            {{ $menu->title }}
                            <svg class="w-4 h-4 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>

                        <ul class="mobile-submenu hidden pl-4 space-y-2 mt-2">
                            @foreach($menu->items as $item)
                                <li>
                                    <a
                                        href="{{ $item->url ?? '#' }}"
                                        class="{{ $item->class ?? 'block text-[#173152] font-medium hover:text-[#F67325] transition-colors py-2' }}"
                                    >
                                        {{ $item->title }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </li>
                @else
                    <li>
                        <a
                            href="{{ $menu->url ?? '#' }}"
                            class="{{ $menu->class ?? 'block text-[#173152] font-semibold hover:text-[#F67325] transition-colors py-2' }}"
                        >
                            {{ $menu->title }}
                        </a>
                    </li>
                @endif
            @endforeach
            </ul>
        </div>
    </nav>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.mobile-parent-toggle').forEach(button => {
            button.addEventListener('click', () => {
                const submenu = button.nextElementSibling;
                const icon = button.querySelector('svg');

                submenu.classList.toggle('hidden');
                icon.classList.toggle('rotate-180');
            });
        });
    });
    </script>
</header>
