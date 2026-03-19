<x-guest-layout>
    <!-- Page Header -->
    <section
        class="bg-gradient-to-br from-primary via-primary-dark to-primary text-white py-12 md:py-20 relative overflow-hidden">

        <!-- Background Image -->
        <div class="absolute inset-0 opacity-10">
            <div class="absolute inset-0"
                style="background-image: url('{{ !empty($header?->image) ? Storage::url($header->image) : asset('resources/assets/images/about-hero.png') }}');
                    background-size: cover;
                    background-position: center;">
            </div>
        </div>

        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-3xl">

                @if (!empty($header?->sub_title))
                    <span
                        class="inline-block bg-secondary/20 text-secondary px-4 py-2 rounded-full text-sm font-semibold mb-2 md:mb-3">
                        {{ $header->sub_title }}
                    </span>
                @endif

                <h1
                    class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl xl:text-6xl font-extrabold mb-3 md:mb-4 leading-tight">
                    {{ $header->title ?? 'Our Products' }}
                </h1>

                @if (!empty($header?->description))
                    <p class="text-base sm:text-lg md:text-xl lg:text-2xl text-gray-200 font-light mt-2 md:mt-3">
                        {{ $header->description }}
                    </p>
                @else
                    <p class="text-base sm:text-lg md:text-xl lg:text-2xl text-gray-200 font-light mt-2 md:mt-3">
                        High-quality food machinery for your production needs
                    </p>
                @endif

            </div>
        </div>
    </section>


    <!-- Products Grid -->
    <section class="section-padding bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
                <!-- Product 1: Khakhra Making Machine -->
                <div
                    class="bg-white rounded-lg shadow-md overflow-hidden animate-on-scroll group hover:shadow-xl hover:-translate-y-2.5 transition-all duration-300">
                    <div class="relative h-64 bg-gray-100 overflow-hidden">
                        <!-- Diagonal Banner -->
                        <div
                            class="absolute top-0 left-0 z-10 bg-gray-200/90 backdrop-blur-sm px-4 py-2 transform -skew-x-12 -translate-x-2">
                            <span class="text-secondary font-bold text-xs uppercase tracking-wide">KHAKHRA MAKING
                                MACHINE</span>
                        </div>
                        <!-- Product Image -->
                        <img src="{{ Vite::asset('resources/assets/images/Product (3).jpg') }}"
                            alt="Khakhra Making Machine"
                            class="w-full h-full object-contain p-4 group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl md:text-2xl font-bold text-primary mb-2">Khakhra Making Machine</h3>
                        <p class="text-gray-600 text-sm mb-4">Stainless Steel Automatic Khakhra Making Machine</p>
                        <a href="{{ route('product-detail', $id = 1) }}"
                            class="text-secondary font-semibold hover:underline inline-flex items-center group">
                            View Product
                            <i
                                class="fas fa-arrow-right ml-2 text-sm transform group-hover:translate-x-1 transition-transform"></i>
                        </a>
                    </div>
                </div>

                <!-- Product 2: Khakhra & Bhakhri Making Machine -->
                <div
                    class="bg-white rounded-lg shadow-md overflow-hidden animate-on-scroll group hover:shadow-xl hover:-translate-y-2.5 transition-all duration-300">
                    <div class="relative h-64 bg-gray-100 overflow-hidden">
                        <!-- Diagonal Banner -->
                        <div
                            class="absolute top-0 left-0 z-10 bg-gray-200/90 backdrop-blur-sm px-4 py-2 transform -skew-x-12 -translate-x-2">
                            <span class="text-secondary font-bold text-xs uppercase tracking-wide">KHAKHRA & BHAKHRI
                                MAKING MACHINE</span>
                        </div>
                        <!-- Product Image -->
                        <img src="{{ Vite::asset('resources/assets/images/Product (4).png') }}"
                            alt="Khakhra & Bhakhri Making Machine"
                            class="w-full h-full object-contain p-4 group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl md:text-2xl font-bold text-primary mb-2">Khakhra & Bhakhri Making Machine
                        </h3>
                        <p class="text-gray-600 text-sm mb-4">Stainless Steel Automatic Khakhra & Bhakhri Making Machine
                        </p>
                        <a href="{{ route('product-detail', $id = 2) }}"
                            class="text-secondary font-semibold hover:underline inline-flex items-center group">
                            View Product
                            <i
                                class="fas fa-arrow-right ml-2 text-sm transform group-hover:translate-x-1 transition-transform"></i>
                        </a>
                    </div>
                </div>

                <!-- Product 3: Roti Making Machine 900 Roti/HR -->
                <div
                    class="bg-white rounded-lg shadow-md overflow-hidden animate-on-scroll group hover:shadow-xl hover:-translate-y-2.5 transition-all duration-300">
                    <div class="relative h-64 bg-gray-100 overflow-hidden">
                        <!-- Diagonal Banner -->
                        <div
                            class="absolute top-0 left-0 z-10 bg-gray-200/90 backdrop-blur-sm px-4 py-2 transform -skew-x-12 -translate-x-2">
                            <span class="text-secondary font-bold text-xs uppercase tracking-wide">ROTI MAKING
                                MACHINE</span>
                        </div>
                        <!-- Product Image -->
                        <img src="{{ Vite::asset('resources/assets/images/Product (1).jpg') }}"
                            alt="Roti Making Machine 900 Roti/HR"
                            class="w-full h-full object-contain p-4 group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl md:text-2xl font-bold text-primary mb-2">Roti Making Machine 900 Roti/HR</h3>
                        <p class="text-gray-600 text-sm mb-4">Stainless Steel Automatic Roti Machine<br>900 Roti in one
                            Hours</p>
                        <a href="{{ route('product-detail', $id = 3) }}"
                            class="text-secondary font-semibold hover:underline inline-flex items-center group">
                            View Product
                            <i
                                class="fas fa-arrow-right ml-2 text-sm transform group-hover:translate-x-1 transition-transform"></i>
                        </a>
                    </div>
                </div>

                <!-- Product 4: Roti Making Machine 300 Roti/HR -->
                <div
                    class="bg-white rounded-lg shadow-md overflow-hidden animate-on-scroll group hover:shadow-xl hover:-translate-y-2.5 transition-all duration-300">
                    <div class="relative h-64 bg-gray-100 overflow-hidden">
                        <!-- Diagonal Banner -->
                        <div
                            class="absolute top-0 left-0 z-10 bg-gray-200/90 backdrop-blur-sm px-4 py-2 transform -skew-x-12 -translate-x-2">
                            <span class="text-secondary font-bold text-xs uppercase tracking-wide">ROTI MAKING
                                MACHINE</span>
                        </div>
                        <!-- Product Image -->
                        <img src="{{ Vite::asset('resources/assets/images/Product (2).jpg') }}"
                            alt="Roti Making Machine 300 Roti/HR"
                            class="w-full h-full object-contain p-4 group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl md:text-2xl font-bold text-primary mb-2">Roti Making Machine 300 Roti/HR</h3>
                        <p class="text-gray-600 text-sm mb-4">Stainless Steel Automatic Roti Machine<br>300 Roti in one
                            Hours</p>
                        <a href="{{ route('product-detail', $id = 4) }}"
                            class="text-secondary font-semibold hover:underline inline-flex items-center group">
                            View Product
                            <i
                                class="fas fa-arrow-right ml-2 text-sm transform group-hover:translate-x-1 transition-transform"></i>
                        </a>
                    </div>
                </div>

                <!-- Product 5: Dough Divider Machine -->
                <div
                    class="bg-white rounded-lg shadow-md overflow-hidden animate-on-scroll group hover:shadow-xl hover:-translate-y-2.5 transition-all duration-300">
                    <div class="relative h-64 bg-gray-100 overflow-hidden">
                        <!-- Diagonal Banner -->
                        <div
                            class="absolute top-0 left-0 z-10 bg-gray-200/90 backdrop-blur-sm px-4 py-2 transform -skew-x-12 -translate-x-2">
                            <span class="text-secondary font-bold text-xs uppercase tracking-wide">DOUGH PROCESSING
                                MACHINE</span>
                        </div>
                        <!-- Product Image -->
                        <img src="{{ Vite::asset('resources/assets/images/Product (5).png') }}"
                            alt="Dough Divider Machine"
                            class="w-full h-full object-contain p-4 group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl md:text-2xl font-bold text-primary mb-2">Dough Divider Machine</h3>
                        <p class="text-gray-600 text-sm mb-4">Stainless Steel Automatic Dough Processing Machine</p>
                        <a href="{{ route('product-detail', $id = 5) }}"
                            class="text-secondary font-semibold hover:underline inline-flex items-center group">
                            View Product
                            <i
                                class="fas fa-arrow-right ml-2 text-sm transform group-hover:translate-x-1 transition-transform"></i>
                        </a>
                    </div>
                </div>

                <!-- Product 6: Flour Kneading Machine -->
                <div
                    class="bg-white rounded-lg shadow-md overflow-hidden animate-on-scroll group hover:shadow-xl hover:-translate-y-2.5 transition-all duration-300">
                    <div class="relative h-64 bg-gray-100 overflow-hidden">
                        <!-- Diagonal Banner -->
                        <div
                            class="absolute top-0 left-0 z-10 bg-gray-200/90 backdrop-blur-sm px-4 py-2 transform -skew-x-12 -translate-x-2">
                            <span class="text-secondary font-bold text-xs uppercase tracking-wide">DOUGH PROCESSING
                                MACHINE</span>
                        </div>
                        <!-- Product Image -->
                        <img src="{{ Vite::asset('resources/assets/images/Product (6).png') }}"
                            alt="Flour Kneading Machine"
                            class="w-full h-full object-contain p-4 group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl md:text-2xl font-bold text-primary mb-2">Flour Kneading Machine</h3>
                        <p class="text-gray-600 text-sm mb-4">Stainless Steel Automatic Flour Kneading Machine</p>
                        <a href="{{ route('product-detail', $id = 6) }}"
                            class="text-secondary font-semibold hover:underline inline-flex items-center group">
                            View Product
                            <i
                                class="fas fa-arrow-right ml-2 text-sm transform group-hover:translate-x-1 transition-transform"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    @if ($footer)
        <section class="section-padding bg-gradient-to-r from-[#173152] to-[#1a2d5a] text-white">
            <div class="container mx-auto px-4 text-center">

                {{-- Title --}}
                <h2 class="text-4xl font-bold mb-6">
                    {{ $footer->title }}
                </h2>

                {{-- Description --}}
                <p class="text-xl mb-8 text-gray-200">
                    {{ $footer->description }}
                </p>

                {{-- Single Button --}}
                @if (!empty($footer->links[0]))
                    <a href="{{ str_starts_with($footer->links[0]['url'], 'http') || str_starts_with($footer->links[0]['url'], 'tel:')
                        ? $footer->links[0]['url']
                        : route($footer->links[0]['url']) }}"
                        class="{{ $footer->links[0]['class'] }}">
                        {{ $footer->links[0]['title'] }}
                    </a>
                @endif

            </div>
        </section>
    @endif
</x-guest-layout>
