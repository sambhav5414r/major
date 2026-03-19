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

                {{-- Sub Title --}}
                @if (!empty($header?->sub_title))
                    <span
                        class="inline-block bg-secondary/20 text-secondary px-4 py-2 rounded-full text-sm font-semibold mb-2 md:mb-3">
                        {{ $header->sub_title }}
                    </span>
                @endif

                {{-- Title --}}
                <h1
                    class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl xl:text-6xl font-extrabold mb-3 md:mb-4 leading-tight">
                    {{ $header->title ?? 'Our Gallery' }}
                </h1>

                {{-- Description --}}
                @if (!empty($header?->description))
                    <p class="text-base sm:text-lg md:text-xl lg:text-2xl text-gray-200 font-light mt-2 md:mt-3">
                        {{ $header->description }}
                    </p>
                @else
                    <p class="text-base sm:text-lg md:text-xl lg:text-2xl text-gray-200 font-light mt-2 md:mt-3">
                        Explore our products, installations, and manufacturing facility
                    </p>
                @endif

            </div>
        </div>
    </section>

    <!-- Filter Buttons -->
    <section class="bg-white border-b border-gray-200 py-6 sticky top-[96px] z-40 backdrop-blur-sm bg-white/95">
        <div class="container mx-auto px-4">
            <div class="flex flex-wrap justify-center gap-3">
                <button
                    class="filter-btn active px-6 py-2.5 rounded-lg font-semibold transition-all duration-300 bg-[#F67325] text-white hover:bg-[#D65F14] shadow-lg"
                    data-filter="all">
                    <i class="fas fa-th mr-2"></i>All
                </button>
                <button
                    class="filter-btn px-6 py-2.5 rounded-lg font-semibold transition-all duration-300 bg-gray-100 text-[#173152] hover:bg-gray-200"
                    data-filter="products">
                    <i class="fas fa-industry mr-2"></i>Products
                </button>
                <button
                    class="filter-btn px-6 py-2.5 rounded-lg font-semibold transition-all duration-300 bg-gray-100 text-[#173152] hover:bg-gray-200"
                    data-filter="exhibitions">
                    <i class="fas fa-calendar-alt mr-2"></i>Exhibitions
                </button>
                <button
                    class="filter-btn px-6 py-2.5 rounded-lg font-semibold transition-all duration-300 bg-gray-100 text-[#173152] hover:bg-gray-200"
                    data-filter="manufacturing">
                    <i class="fas fa-cogs mr-2"></i>Manufacturing
                </button>
            </div>
        </div>
    </section>

    <!-- Gallery Content -->
    <section class="section-padding bg-gray-50">
        <div class="container mx-auto px-4">
            <!-- Products Section -->
            <div class="gallery-section mb-16" data-category="products">
                <div class="text-center mb-12 animate-on-scroll">
                    <span class="inline-block text-secondary font-semibold text-sm uppercase tracking-wider mb-4">Our
                        Products</span>
                    <h2 class="text-3xl md:text-4xl font-extrabold text-primary mb-4">Product Showcase</h2>
                    <p class="text-gray-600 max-w-2xl mx-auto">High-quality food machinery designed for efficiency and
                        reliability</p>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    <div class="gallery-item group animate-on-scroll overflow-hidden rounded-xl shadow-lg cursor-pointer bg-white hover:shadow-2xl transition-all duration-300"
                        data-category="products">
                        <div class="relative overflow-hidden">
                            <img src="{{ Vite::asset('resources/assets/images/Product (1).jpg') }}"
                                alt="Roti Making Machine 900 Roti/HR"
                                class="w-full h-64 object-cover transition-transform duration-500 group-hover:scale-110">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-primary/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            </div>
                            <div
                                class="absolute bottom-4 left-4 right-4 transform translate-y-4 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-300">
                                <h3 class="text-white font-bold text-lg mb-1">Roti Making Machine</h3>
                                <p class="text-white/90 text-sm">900 Roti/Hour</p>
                            </div>
                        </div>
                    </div>
                    <div class="gallery-item group animate-on-scroll overflow-hidden rounded-xl shadow-lg cursor-pointer bg-white hover:shadow-2xl transition-all duration-300"
                        data-category="products">
                        <div class="relative overflow-hidden">
                            <img src="{{ Vite::asset('resources/assets/images/Product (2).jpg') }}"
                                alt="Roti Making Machine 300 Roti/HR"
                                class="w-full h-64 object-cover transition-transform duration-500 group-hover:scale-110">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-primary/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            </div>
                            <div
                                class="absolute bottom-4 left-4 right-4 transform translate-y-4 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-300">
                                <h3 class="text-white font-bold text-lg mb-1">Roti Making Machine</h3>
                                <p class="text-white/90 text-sm">300 Roti/Hour</p>
                            </div>
                        </div>
                    </div>
                    <div class="gallery-item group animate-on-scroll overflow-hidden rounded-xl shadow-lg cursor-pointer bg-white hover:shadow-2xl transition-all duration-300"
                        data-category="products">
                        <div class="relative overflow-hidden">
                            <img src="{{ Vite::asset('resources/assets/images/Product (3).jpg') }}"
                                alt="Khakhra Making Machine"
                                class="w-full h-64 object-cover transition-transform duration-500 group-hover:scale-110">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-primary/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            </div>
                            <div
                                class="absolute bottom-4 left-4 right-4 transform translate-y-4 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-300">
                                <h3 class="text-white font-bold text-lg mb-1">Khakhra Making Machine</h3>
                                <p class="text-white/90 text-sm">Fully Automatic</p>
                            </div>
                        </div>
                    </div>
                    <div class="gallery-item group animate-on-scroll overflow-hidden rounded-xl shadow-lg cursor-pointer bg-white hover:shadow-2xl transition-all duration-300"
                        data-category="products">
                        <div class="relative overflow-hidden">
                            <img src="{{ Vite::asset('resources/assets/images/Product (4).png') }}"
                                alt="Khakhra & Bhakhri Making Machine"
                                class="w-full h-64 object-cover transition-transform duration-500 group-hover:scale-110">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-primary/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            </div>
                            <div
                                class="absolute bottom-4 left-4 right-4 transform translate-y-4 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-300">
                                <h3 class="text-white font-bold text-lg mb-1">Khakhra & Bhakhri Machine</h3>
                                <p class="text-white/90 text-sm">Dual Function</p>
                            </div>
                        </div>
                    </div>
                    <div class="gallery-item group animate-on-scroll overflow-hidden rounded-xl shadow-lg cursor-pointer bg-white hover:shadow-2xl transition-all duration-300"
                        data-category="products">
                        <div class="relative overflow-hidden">
                            <img src="{{ Vite::asset('resources/assets/images/Product (5).png') }}"
                                alt="Dough Divider Machine"
                                class="w-full h-64 object-cover transition-transform duration-500 group-hover:scale-110">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-primary/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            </div>
                            <div
                                class="absolute bottom-4 left-4 right-4 transform translate-y-4 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-300">
                                <h3 class="text-white font-bold text-lg mb-1">Dough Divider Machine</h3>
                                <p class="text-white/90 text-sm">Precision Division</p>
                            </div>
                        </div>
                    </div>
                    <div class="gallery-item group animate-on-scroll overflow-hidden rounded-xl shadow-lg cursor-pointer bg-white hover:shadow-2xl transition-all duration-300"
                        data-category="products">
                        <div class="relative overflow-hidden">
                            <img src="{{ Vite::asset('resources/assets/images/Product (6).png') }}"
                                alt="Flour Kneading Machine"
                                class="w-full h-64 object-cover transition-transform duration-500 group-hover:scale-110">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-primary/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            </div>
                            <div
                                class="absolute bottom-4 left-4 right-4 transform translate-y-4 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-300">
                                <h3 class="text-white font-bold text-lg mb-1">Flour Kneading Machine</h3>
                                <p class="text-white/90 text-sm">Consistent Dough</p>
                            </div>
                        </div>
                    </div>
                    <div class="gallery-item group animate-on-scroll overflow-hidden rounded-xl shadow-lg cursor-pointer bg-white hover:shadow-2xl transition-all duration-300"
                        data-category="products">
                        <div class="relative overflow-hidden">
                            <img src="{{ Vite::asset('resources/assets/images/Product (7).png') }}"
                                alt="Food Processing Equipment"
                                class="w-full h-64 object-cover transition-transform duration-500 group-hover:scale-110">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-primary/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            </div>
                            <div
                                class="absolute bottom-4 left-4 right-4 transform translate-y-4 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-300">
                                <h3 class="text-white font-bold text-lg mb-1">Food Processing Equipment</h3>
                                <p class="text-white/90 text-sm">Industrial Grade</p>
                            </div>
                        </div>
                    </div>
                    <div class="gallery-item group animate-on-scroll overflow-hidden rounded-xl shadow-lg cursor-pointer bg-white hover:shadow-2xl transition-all duration-300"
                        data-category="products">
                        <div class="relative overflow-hidden">
                            <img src="{{ Vite::asset('resources/assets/images/Product (8).jpg') }}"
                                alt="Food Machinery"
                                class="w-full h-64 object-cover transition-transform duration-500 group-hover:scale-110">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-primary/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            </div>
                            <div
                                class="absolute bottom-4 left-4 right-4 transform translate-y-4 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-300">
                                <h3 class="text-white font-bold text-lg mb-1">Food Machinery</h3>
                                <p class="text-white/90 text-sm">Premium Quality</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Exhibitions Section -->
            <div class="gallery-section mb-16" data-category="exhibitions">
                <div class="text-center mb-12 animate-on-scroll">
                    <span
                        class="inline-block text-secondary font-semibold text-sm uppercase tracking-wider mb-4">Events
                        & Exhibitions</span>
                    <h2 class="text-3xl md:text-4xl font-extrabold text-primary mb-4">Our Participation</h2>
                    <p class="text-gray-600 max-w-2xl mx-auto">Showcasing innovation at leading food industry
                        exhibitions</p>
                </div>

                <!-- Exhibition Event 1 -->
                <div class="mb-12 bg-white rounded-xl shadow-lg overflow-hidden animate-on-scroll"
                    data-category="exhibitions">
                    <div class="md:flex">
                        <div class="md:w-1/3">
                            <img src="{{ Vite::asset('resources/assets/images/Product (1).jpg') }}"
                                alt="Aahar Expo 2024" class="w-full h-full object-cover min-h-[300px]">
                        </div>
                        <div class="md:w-2/3 p-8">
                            <div class="flex items-center mb-4">
                                <div class="bg-secondary text-white px-4 py-2 rounded-lg font-bold text-sm mr-4">2024
                                </div>
                                <h3 class="text-2xl font-extrabold text-primary">Aahar Expo 2024</h3>
                            </div>
                            <div class="flex items-center text-gray-600 mb-4">
                                <i class="fas fa-calendar-alt text-secondary mr-2"></i>
                                <span class="font-semibold">7th - 11th March, 2024</span>
                            </div>
                            <div class="flex items-center text-gray-600 mb-6">
                                <i class="fas fa-map-marker-alt text-secondary mr-2"></i>
                                <span>Pragati Maidan, New Delhi</span>
                            </div>
                            <p class="text-gray-600 leading-relaxed mb-6">We proudly participated in India's biggest
                                food industry expo, showcasing our latest innovations in roti and khakhra making
                                machinery. It was a great experience interacting with customers and industry
                                professionals.</p>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                                <div class="gallery-item cursor-pointer overflow-hidden rounded-lg">
                                    <img src="{{ Vite::asset('resources/assets/images/Product (1).jpg') }}"
                                        alt="Exhibition Image 1"
                                        class="w-full h-32 object-cover hover:scale-110 transition-transform duration-300">
                                </div>
                                <div class="gallery-item cursor-pointer overflow-hidden rounded-lg">
                                    <img src="{{ Vite::asset('resources/assets/images/Product (2).jpg') }}"
                                        alt="Exhibition Image 2"
                                        class="w-full h-32 object-cover hover:scale-110 transition-transform duration-300">
                                </div>
                                <div class="gallery-item cursor-pointer overflow-hidden rounded-lg">
                                    <img src="{{ Vite::asset('resources/assets/images/Product (3).jpg') }}"
                                        alt="Exhibition Image 3"
                                        class="w-full h-32 object-cover hover:scale-110 transition-transform duration-300">
                                </div>
                                <div class="gallery-item cursor-pointer overflow-hidden rounded-lg">
                                    <img src="{{ Vite::asset('resources/assets/images/Product (4).png') }}"
                                        alt="Exhibition Image 4"
                                        class="w-full h-32 object-cover hover:scale-110 transition-transform duration-300">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Exhibition Event 2 -->
                <div class="mb-12 bg-white rounded-xl shadow-lg overflow-hidden animate-on-scroll"
                    data-category="exhibitions">
                    <div class="md:flex">
                        <div class="md:w-1/3">
                            <img src="{{ Vite::asset('resources/assets/images/Product (2).jpg') }}"
                                alt="Khadhya Khurakh Exhibition 2023"
                                class="w-full h-full object-cover min-h-[300px]">
                        </div>
                        <div class="md:w-2/3 p-8">
                            <div class="flex items-center mb-4">
                                <div class="bg-secondary text-white px-4 py-2 rounded-lg font-bold text-sm mr-4">2023
                                </div>
                                <h3 class="text-2xl font-extrabold text-primary">Khadhya Khurakh Exhibition 2023</h3>
                            </div>
                            <div class="flex items-center text-gray-600 mb-4">
                                <i class="fas fa-calendar-alt text-secondary mr-2"></i>
                                <span class="font-semibold">19th - 22nd December, 2023</span>
                            </div>
                            <div class="flex items-center text-gray-600 mb-6">
                                <i class="fas fa-map-marker-alt text-secondary mr-2"></i>
                                <span>Exhibition Center, Helipad Ground, Gandhinagar, Gujarat</span>
                            </div>
                            <p class="text-gray-600 leading-relaxed mb-6">Showcasing our innovative food machinery
                                solutions at Gujarat's premier food exhibition. Connected with local manufacturers and
                                industry leaders.</p>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                                <div class="gallery-item cursor-pointer overflow-hidden rounded-lg">
                                    <img src="{{ Vite::asset('resources/assets/images/Product (5).png') }}"
                                        alt="Exhibition Image 1"
                                        class="w-full h-32 object-cover hover:scale-110 transition-transform duration-300">
                                </div>
                                <div class="gallery-item cursor-pointer overflow-hidden rounded-lg">
                                    <img src="{{ Vite::asset('resources/assets/images/Product (6).png') }}"
                                        alt="Exhibition Image 2"
                                        class="w-full h-32 object-cover hover:scale-110 transition-transform duration-300">
                                </div>
                                <div class="gallery-item cursor-pointer overflow-hidden rounded-lg">
                                    <img src="{{ Vite::asset('resources/assets/images/Product (7).png') }}"
                                        alt="Exhibition Image 3"
                                        class="w-full h-32 object-cover hover:scale-110 transition-transform duration-300">
                                </div>
                                <div class="gallery-item cursor-pointer overflow-hidden rounded-lg">
                                    <img src="{{ Vite::asset('resources/assets/images/Product (8).jpg') }}"
                                        alt="Exhibition Image 4"
                                        class="w-full h-32 object-cover hover:scale-110 transition-transform duration-300">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Manufacturing Section -->
            <div class="gallery-section" data-category="manufacturing">
                <div class="text-center mb-12 animate-on-scroll">
                    <span
                        class="inline-block text-secondary font-semibold text-sm uppercase tracking-wider mb-4">Manufacturing</span>
                    <h2 class="text-3xl md:text-4xl font-extrabold text-primary mb-4">Our Facility</h2>
                    <p class="text-gray-600 max-w-2xl mx-auto">State-of-the-art manufacturing facility ensuring quality
                        and precision</p>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div class="gallery-item group animate-on-scroll overflow-hidden rounded-xl shadow-lg cursor-pointer bg-white hover:shadow-2xl transition-all duration-300"
                        data-category="manufacturing">
                        <div class="relative overflow-hidden">
                            <img src="{{ Vite::asset('resources/assets/images/Product (1).jpg') }}"
                                alt="Manufacturing Facility"
                                class="w-full h-64 object-cover transition-transform duration-500 group-hover:scale-110">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-primary/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            </div>
                            <div
                                class="absolute bottom-4 left-4 right-4 transform translate-y-4 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-300">
                                <h3 class="text-white font-bold text-lg">Production Line</h3>
                            </div>
                        </div>
                    </div>
                    <div class="gallery-item group animate-on-scroll overflow-hidden rounded-xl shadow-lg cursor-pointer bg-white hover:shadow-2xl transition-all duration-300"
                        data-category="manufacturing">
                        <div class="relative overflow-hidden">
                            <img src="{{ Vite::asset('resources/assets/images/Product (2).jpg') }}"
                                alt="Quality Control"
                                class="w-full h-64 object-cover transition-transform duration-500 group-hover:scale-110">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-primary/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            </div>
                            <div
                                class="absolute bottom-4 left-4 right-4 transform translate-y-4 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-300">
                                <h3 class="text-white font-bold text-lg">Quality Control</h3>
                            </div>
                        </div>
                    </div>
                    <div class="gallery-item group animate-on-scroll overflow-hidden rounded-xl shadow-lg cursor-pointer bg-white hover:shadow-2xl transition-all duration-300"
                        data-category="manufacturing">
                        <div class="relative overflow-hidden">
                            <img src="{{ Vite::asset('resources/assets/images/Product (3).jpg') }}"
                                alt="Assembly Area"
                                class="w-full h-64 object-cover transition-transform duration-500 group-hover:scale-110">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-primary/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            </div>
                            <div
                                class="absolute bottom-4 left-4 right-4 transform translate-y-4 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-300">
                                <h3 class="text-white font-bold text-lg">Assembly Area</h3>
                            </div>
                        </div>
                    </div>
                    <div class="gallery-item group animate-on-scroll overflow-hidden rounded-xl shadow-lg cursor-pointer bg-white hover:shadow-2xl transition-all duration-300"
                        data-category="manufacturing">
                        <div class="relative overflow-hidden">
                            <img src="{{ Vite::asset('resources/assets/images/Product (4).png') }}"
                                alt="Testing Facility"
                                class="w-full h-64 object-cover transition-transform duration-500 group-hover:scale-110">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-primary/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            </div>
                            <div
                                class="absolute bottom-4 left-4 right-4 transform translate-y-4 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-300">
                                <h3 class="text-white font-bold text-lg">Testing Facility</h3>
                            </div>
                        </div>
                    </div>
                    <div class="gallery-item group animate-on-scroll overflow-hidden rounded-xl shadow-lg cursor-pointer bg-white hover:shadow-2xl transition-all duration-300"
                        data-category="manufacturing">
                        <div class="relative overflow-hidden">
                            <img src="{{ Vite::asset('resources/assets/images/Product (5).png') }}"
                                alt="R&D Department"
                                class="w-full h-64 object-cover transition-transform duration-500 group-hover:scale-110">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-primary/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            </div>
                            <div
                                class="absolute bottom-4 left-4 right-4 transform translate-y-4 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-300">
                                <h3 class="text-white font-bold text-lg">R&D Department</h3>
                            </div>
                        </div>
                    </div>
                    <div class="gallery-item group animate-on-scroll overflow-hidden rounded-xl shadow-lg cursor-pointer bg-white hover:shadow-2xl transition-all duration-300"
                        data-category="manufacturing">
                        <div class="relative overflow-hidden">
                            <img src="{{ Vite::asset('resources/assets/images/Product (6).png') }}" alt="Warehouse"
                                class="w-full h-64 object-cover transition-transform duration-500 group-hover:scale-110">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-primary/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            </div>
                            <div
                                class="absolute bottom-4 left-4 right-4 transform translate-y-4 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-300">
                                <h3 class="text-white font-bold text-lg">Warehouse</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Lightbox -->
    <div id="lightbox" class="lightbox">
        <div class="lightbox-content">
            <button id="lightbox-close" class="lightbox-close">
                <i class="fas fa-times text-2xl"></i>
            </button>
            <button id="lightbox-prev" class="lightbox-prev">
                <i class="fas fa-chevron-left text-2xl"></i>
            </button>
            <img id="lightbox-img" src="" alt="">
            <button id="lightbox-next" class="lightbox-next">
                <i class="fas fa-chevron-right text-2xl"></i>
            </button>
        </div>
    </div>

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
