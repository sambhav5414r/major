<x-guest-layout>
    <!-- Hero Banner with Carousel -->

    @if (isset($heros) && $heros->count())
        <section class="hero-carousel owl-carousel owl-theme relative">
            @foreach ($heros as $hero)
                @php
                    $heroLinks = is_array($hero->links) ? $hero->links : [];
                    $heroImageUrl = null;

                    if (!empty($hero->image)) {
                        $heroImageName = basename((string) $hero->image);
                        $defaultHeroImages = [
                            'hero-image-1.jpg',
                            'hero-image-2.jpg',
                            'hero-image-3.jpg',
                            'hero-image-4.jpg',
                        ];
                        $carouselImageByOrder = [
                            1 => 'carosel1.png',
                            2 => 'carosel2.png',
                            3 => 'carosel3.png',
                            4 => 'carosel4.png',
                            5 => 'carosel1.png',
                            6 => 'carosel2.png',
                        ];
                        $heroOrder = $loop->iteration;

                        if (in_array($heroImageName, $defaultHeroImages, true) && isset($carouselImageByOrder[$heroOrder])) {
                            $heroImageUrl = asset('assets/images/images/' . $carouselImageByOrder[$heroOrder]);
                        } else {
                            $heroImageUrl = Storage::url($hero->image);
                        }
                    }

                    if (empty($heroLinks) && trim((string) $hero->title) === 'Make Manufacturing Easy') {
                        $heroLinks = [
                            [
                                'url' => route('products'),
                                'title' => 'Explore Products',
                                'class' => 'primary',
                            ],
                            [
                                'url' => route('video'),
                                'title' => 'Watch Video',
                                'class' => 'primary',
                            ],
                        ];
                    }
                @endphp
                <div
                    class="item {{ $hero->gradient_class ?? 'bg-gradient-to-br from-primary via-primary-dark to-primary' }}
                text-white py-20 md:py-32 lg:py-40 relative overflow-hidden">

                    @if ($hero->image)
                        <div class="absolute inset-0 opacity-10">
                            <div class="absolute inset-0"
                                style="background-image: url('{{ $heroImageUrl }}'); background-size: cover; background-position: center;">
                            </div>
                        </div>
                    @endif

                    <div class="container mx-auto px-4 text-center relative z-10">
                        <div class="max-w-4xl mx-auto">

                            @if ($hero->subtitle)
                                <span
                                    class="inline-block px-4 py-2 rounded-full text-sm font-semibold mb-6
                                {{ $hero->subtitle_class ?? 'bg-secondary/20 text-secondary' }}">
                                    {{ $hero->subtitle }}
                                </span>
                            @endif

                            <h1 class="text-3xl md:text-7xl font-extrabold mb-6 leading-tight">
                                {{ $hero->title }}
                            </h1>

                            @if ($hero->description)
                                <p class="text-xl md:text-2xl mb-10 text-gray-200 font-light">
                                    {{ $hero->description }}
                                </p>
                            @endif

                            @if (!empty($heroLinks))
                                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                                    @foreach ($heroLinks as $link)
                                        @php
                                            $linkUrl = $link['url'] ?? '#';

                                            if (!blank($linkUrl) && !\Illuminate\Support\Str::startsWith($linkUrl, ['http://', 'https://', '/', '#'])) {
                                                $linkUrl = url($linkUrl);
                                            }
                                        @endphp
                                        <a href="{{ $linkUrl }}"
                                            class="
                                        {{ ($link['class'] ?? '') === 'secondary'
                                            ? 'bg-white/10 backdrop-blur-sm text-white border-2 border-white/30 hover:bg-white/20'
                                            : 'bg-[#F67325] hover:bg-[#D65F14] text-white' }}
                                        sm:text-lg text-base sm:px-10 px-6 sm:py-4 py-2.5
                                        font-semibold rounded-lg transition-all duration-300
                                        flex items-center justify-center max-sm:h-10">
                                            {{ $link['title'] ?? 'Learn More' }}
                                        </a>
                                    @endforeach
                                </div>
                            @endif

                        </div>
                    </div>
                </div>
            @endforeach
        </section>
    @endif
    <!-- Stats Bar -->
    <section class="bg-white border-b border-gray-200 py-8">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div data-aos="fade-up" data-aos-delay="100">
                    <div class="text-4xl md:text-5xl font-extrabold text-primary mb-2">500+</div>
                    <div class="text-gray-600 font-medium">Machines Installed</div>
                </div>
                <div data-aos="fade-up" data-aos-delay="200">
                    <div class="text-4xl md:text-5xl font-extrabold text-secondary mb-2">12+</div>
                    <div class="text-gray-600 font-medium">Years Experience</div>
                </div>
                <div data-aos="fade-up" data-aos-delay="300">
                    <div class="text-4xl md:text-5xl font-extrabold text-primary mb-2">250+</div>
                    <div class="text-gray-600 font-medium">Satisfied Clients</div>
                </div>
                <div data-aos="fade-up" data-aos-delay="400">
                    <div class="text-4xl md:text-5xl font-extrabold text-secondary mb-2">100%</div>
                    <div class="text-gray-600 font-medium">Quality Assured</div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Preview Section -->
    <section class="section-padding bg-white">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div data-aos="fade-right">
                    <span class="inline-block text-secondary font-semibold text-sm uppercase tracking-wider mb-4">About
                        Us</span>
                    <h2 class="text-4xl md:text-5xl font-extrabold text-primary mb-6 leading-tight">Welcome to VERTEX
                        Enterprise</h2>
                    <p class="text-gray-600 text-lg mb-6 leading-relaxed">
                        We are a leading manufacturer of food machinery, specializing in roti making machines, khakhra
                        making machines, and dough processing equipment. Our mission is to make manufacturing easy with
                        innovative solutions and quality products.
                    </p>
                    <p class="text-gray-600 text-lg mb-8 leading-relaxed">
                        With years of experience in the industry, we understand the needs of food manufacturers and
                        provide reliable, efficient, and cost-effective machinery solutions that transform production
                        capabilities.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="{{ route('about') }}"
                            class="bg-[#F67325] hover:bg-[#D65F14] text-white px-8 py-3.5 font-semibold rounded-lg shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-300 inline-block text-center hover:scale-105 active:scale-95">Learn
                            More About Us</a>
                        <a href="{{ route('contact') }}"
                            class="bg-transparent text-[#173152] border-2 border-[#173152] hover:bg-[#173152] hover:text-white px-8 py-3.5 font-semibold rounded-lg shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-300 inline-block text-center hover:scale-105 active:scale-95">Get
                            in Touch</a>
                    </div>
                </div>
                <div data-aos="fade-left">
                    <div class="relative">
                        <!-- Top Banner Text -->
                        <div class="mb-4">
                            <h3 class="text-4xl md:text-5xl font-extrabold leading-tight">
                                <span class="text-secondary">ULTRA MODERN</span>
                                <span class="text-gray-700"> MACHINE</span>
                            </h3>
                        </div>

                        <!-- Main Promotional Image -->
                        <div class="relative overflow-hidden rounded-lg shadow-2xl mb-4">
                            <div class="relative h-[250px] md:h-[350px]">
                                <img src="{{ asset('assets/images/Product (1).jpg') }}"
                                    alt="Ultra Modern Food Machinery" class="w-full h-full object-cover">

                                <!-- Red Diagonal Overlay -->
                                <div
                                    class="absolute inset-0 bg-gradient-to-br from-secondary/20 via-transparent to-transparent">
                                </div>
                                <div
                                    class="absolute top-0 right-0 w-64 h-64 bg-secondary/30 transform rotate-45 translate-x-32 -translate-y-32">
                                </div>

                                <!-- Company Logo Overlay (Optional) -->
                                <div class="absolute bottom-20 left-6 opacity-90">
                                    <div class="bg-white/90 backdrop-blur-sm px-4 py-2 rounded-lg shadow-lg">
                                        <div class="flex items-center space-x-2">
                                            <div class="w-10 h-10 flex items-center justify-center border-2 border-primary rounded-full">
                                                <span class="text-primary font-bold">વર્ટેક્ષ</span>
                                            </div>
                                            <div>
                                                <h4 class="font-bold text-primary text-sm">
                                                    <span>VER</span><span class="text-secondary">T</span><span>EX</span>
                                                </h4>
                                                <p class="text-xs text-gray-600">Enterprise</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Red Banner with Experience -->
                        <div class="bg-secondary rounded-lg shadow-xl overflow-hidden">
                            <div class="flex items-center justify-center py-4 px-6">
                                <div class="text-5xl md:text-6xl font-extrabold text-white mr-4">12</div>
                                <div class="text-white">
                                    <div class="text-base md:text-lg font-bold">Years Of</div>
                                    <div class="text-base md:text-lg font-bold">Experiences</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Product Categories Preview -->
    <section class="section-padding bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16" data-aos="fade-down">
                <span class="inline-block text-secondary font-semibold text-sm uppercase tracking-wider mb-4">Our
                    Products</span>
                <h2 class="text-4xl md:text-5xl font-extrabold text-primary mb-6">High Quality Range of Food Machinery
                </h2>
                <p class="text-gray-600 text-lg max-w-2xl mx-auto">World's most successful Roti & Khakhra Making
                    Machines with innovative technology</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Product Card 1: Roti Making Machine - 900 Roti/HR -->
                <a href="{{ route('product-detail', 'roti-making-machine-900') }}"
                    class="block bg-white rounded-lg shadow-md overflow-hidden group hover-lift transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-secondary focus:ring-offset-2" data-aos="zoom-in" data-aos-delay="100">
                    <!-- Header Banner -->
                    <div class="bg-gray-200 py-2 px-4 group-hover:bg-primary group-hover:text-white transition-colors duration-300">
                        <span class="font-bold text-sm uppercase tracking-wide">ROTI MAKING MACHINE</span>
                    </div>
                    <!-- Product Image -->
                    <div class="relative bg-gray-50 h-64 flex items-center justify-center overflow-hidden">
                        <img src="{{ asset('assets/images/Product (1).jpg') }}"
                            alt="Roti Making Machine ARM900"
                            class="w-full h-full object-contain p-4 group-hover:scale-110 transition-transform duration-500">
                    </div>
                    <!-- Model Label -->
                    <div class="pt-4 px-4 mb-3">
                        <span
                            class="inline-block bg-secondary text-white px-4 py-1.5 text-sm font-bold rounded pulse-primary">ARM900</span>
                    </div>
                    <!-- Product Details -->
                    <div class="px-4 pb-4">
                        <h3 class="text-lg font-bold text-primary mb-2 group-hover:text-secondary transition-colors duration-300">Roti Making Machine - 900 Roti/HR</h3>
                        <span class="text-secondary font-semibold inline-flex items-center text-sm mt-2">
                            Read More
                            <i
                                class="fas fa-arrow-right ml-1 text-xs transform group-hover:translate-x-2 transition-transform"></i>
                        </span>
                    </div>
                </a>

                <!-- Product Card 2: Roti Making Machine - 300 Roti/HR -->
                <a href="{{ route('product-detail', 'roti-making-machine-300') }}"
                    class="block bg-white rounded-lg shadow-md overflow-hidden group hover-lift transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-secondary focus:ring-offset-2" data-aos="zoom-in" data-aos-delay="200">
                    <!-- Header Banner -->
                    <div class="bg-gray-200 py-2 px-4 group-hover:bg-primary group-hover:text-white transition-colors duration-300">
                        <span class="font-bold text-sm uppercase tracking-wide">ROTI MAKING MACHINE</span>
                    </div>
                    <!-- Product Image -->
                    <div class="relative bg-gray-50 h-64 flex items-center justify-center overflow-hidden">
                        <img src="{{ asset('assets/images/Product (2).jpg') }}"
                            alt="Roti Making Machine ARM300"
                            class="w-full h-full object-contain p-4 group-hover:scale-110 transition-transform duration-500">
                    </div>
                    <!-- Model Label -->
                    <div class="pt-4 px-4 mb-3">
                        <span
                            class="inline-block bg-secondary text-white px-4 py-1.5 text-sm font-bold rounded pulse-primary">ARM300</span>
                    </div>
                    <!-- Product Details -->
                    <div class="px-4 pb-4">
                        <h3 class="text-lg font-bold text-primary mb-2 group-hover:text-secondary transition-colors duration-300">Roti Making Machine - 300 Roti/HR</h3>
                        <span class="text-secondary font-semibold inline-flex items-center text-sm mt-2">
                            Read More
                            <i
                                class="fas fa-arrow-right ml-1 text-xs transform group-hover:translate-x-2 transition-transform"></i>
                        </span>
                    </div>
                </a>

                <!-- Product Card 3: Khakhra Making Machine -->
                <a href="{{ route('product-detail', 'khakhra-making-machine') }}"
                    class="block bg-white rounded-lg shadow-md overflow-hidden group hover-lift transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-secondary focus:ring-offset-2" data-aos="zoom-in" data-aos-delay="300">
                    <!-- Header Banner -->
                    <div class="bg-gray-200 py-2 px-4 group-hover:bg-primary group-hover:text-white transition-colors duration-300">
                        <span class="font-bold text-sm uppercase tracking-wide">KHAKHRA MAKING
                            MACHINE</span>
                    </div>
                    <!-- Product Image -->
                    <div class="relative bg-gray-50 h-64 flex items-center justify-center overflow-hidden">
                        <img src="{{ asset('assets/images/Product (3).jpg') }}"
                            alt="Khakhra Making Machine SZ05M"
                            class="w-full h-full object-contain p-4 group-hover:scale-110 transition-transform duration-500">
                    </div>
                    <!-- Model Label -->
                    <div class="pt-4 px-4 mb-3">
                        <span
                            class="inline-block bg-secondary text-white px-4 py-1.5 text-sm font-bold rounded pulse-primary">SZ05M</span>
                    </div>
                    <!-- Product Details -->
                    <div class="px-4 pb-4">
                        <h3 class="text-lg font-bold text-primary mb-2 group-hover:text-secondary transition-colors duration-300">Khakhara Making Machine</h3>
                        <span class="text-secondary font-semibold inline-flex items-center text-sm mt-2">
                            Read More
                            <i
                                class="fas fa-arrow-right ml-1 text-xs transform group-hover:translate-x-2 transition-transform"></i>
                        </span>
                    </div>
                </a>
            </div>
            <div class="text-center mt-12">
                <a href="{{ route('products') }}"
                    class="bg-transparent text-[#173152] border-2 border-[#173152] hover:bg-[#173152] hover:text-white text-lg px-10 py-4 font-semibold rounded-lg transform hover:-translate-y-1 transition-all duration-300 inline-block">View
                    All Products</a>
            </div>
        </div>
    </section>

    <!-- Key Features / Why Choose Us -->
    <section class="section-padding bg-white overflow-hidden">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16" data-aos="fade-up">
                <span class="inline-block text-secondary font-semibold text-sm uppercase tracking-wider mb-4">Unique
                    Features</span>
                <h2 class="text-4xl md:text-5xl font-extrabold text-primary mb-6">Why Choose VERTEX?</h2>
                <p class="text-gray-600 text-lg max-w-2xl mx-auto">World class problem solving products with unique
                    features</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div
                    class="text-center p-8 bg-gray-50 rounded-xl hover:bg-white hover-lift transition-all duration-300 group" data-aos="fade-up" data-aos-delay="100">
                    <div
                        class="w-20 h-20 bg-gradient-to-br from-secondary to-secondary-light rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:rotate-12 transition-transform duration-300 shadow-lg pulse-primary">
                        <i class="fas fa-bolt text-4xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-primary mb-3">Energy Efficient</h3>
                    <p class="text-gray-600">Less gas and electric consumption for cost-effective operations</p>
                </div>
                <div
                    class="text-center p-8 bg-gray-50 rounded-xl hover:bg-white hover-lift transition-all duration-300 group" data-aos="fade-up" data-aos-delay="200">
                    <div
                        class="w-20 h-20 bg-gradient-to-br from-primary to-primary-dark rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:rotate-12 transition-transform duration-300 shadow-lg pulse-primary">
                        <i class="fas fa-plus text-4xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-primary mb-3">Single Operator</h3>
                    <p class="text-gray-600">Easy to operate with minimal manpower requirements</p>
                </div>
                <div
                    class="text-center p-8 bg-gray-50 rounded-xl hover:bg-white hover-lift transition-all duration-300 group" data-aos="fade-up" data-aos-delay="300">
                    <div
                        class="w-20 h-20 bg-gradient-to-br from-secondary to-secondary-light rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:rotate-12 transition-transform duration-300 shadow-lg pulse-primary">
                        <i class="fas fa-check-circle text-4xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-primary mb-3">Quality Assured</h3>
                    <p class="text-gray-600">100% quality assurance with rigorous testing</p>
                </div>
                <div
                    class="text-center p-8 bg-gray-50 rounded-xl hover:bg-white hover-lift transition-all duration-300 group" data-aos="fade-up" data-aos-delay="400">
                    <div
                        class="w-20 h-20 bg-gradient-to-br from-primary to-primary-dark rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:rotate-12 transition-transform duration-300 shadow-lg pulse-primary">
                        <i class="fas fa-cog text-4xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-primary mb-3">Easy Maintenance</h3>
                    <p class="text-gray-600">Low maintenance requirements for hassle-free operations</p>
                </div>
                <div
                    class="text-center p-8 bg-gray-50 rounded-xl hover:bg-white hover-lift transition-all duration-300 group" data-aos="fade-up" data-aos-delay="500">
                    <div
                        class="w-20 h-20 bg-gradient-to-br from-secondary to-secondary-light rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:rotate-12 transition-transform duration-300 shadow-lg pulse-primary">
                        <i class="fas fa-dollar-sign text-4xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-primary mb-3">Fast ROI</h3>
                    <p class="text-gray-600">Quick return on investment with increased productivity</p>
                </div>
                <div
                    class="text-center p-8 bg-gray-50 rounded-xl hover:bg-white hover-lift transition-all duration-300 group" data-aos="fade-up" data-aos-delay="600">
                    <div
                        class="w-20 h-20 bg-gradient-to-br from-primary to-primary-dark rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:rotate-12 transition-transform duration-300 shadow-lg pulse-primary">
                        <i class="fas fa-flask text-4xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-primary mb-3">In-House R&D</h3>
                    <p class="text-gray-600">Continuous innovation through our research facility</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Client Testimonials -->
    <section class="section-padding bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16" data-aos="fade-up">
                <span
                    class="inline-block text-secondary font-semibold text-sm uppercase tracking-wider mb-4">Testimonials</span>
                <h2 class="text-4xl md:text-5xl font-extrabold text-primary mb-6">What Our Clients Say</h2>
                <p class="text-gray-600 text-lg">Trusted by industry leaders worldwide</p>
            </div>
            <div class="testimonials-carousel owl-carousel owl-theme" data-aos="fade-up" data-aos-delay="200">
                <div class="item">
                    <div class="bg-white p-8 rounded-xl shadow-lg h-full">
                        <div class="flex items-center mb-6">
                            <div class="text-secondary text-5xl font-bold">"</div>
                            <div class="flex gap-1 text-yellow-400 ml-auto text-xl">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                        <p class="text-gray-600 mb-6 leading-relaxed text-lg line-clamp-3">Wonderful machines and very
                            good after sales support. I strongly recommend this brand VERTEX to all.</p>
                        <div class="flex items-center pt-6 border-t border-gray-200">
                            <div
                                class="w-14 h-14 bg-gradient-to-br from-primary to-primary-dark rounded-full flex items-center justify-center text-white font-bold mr-4 text-lg">
                                AB
                            </div>
                            <div>
                                <h4 class="font-bold text-primary text-lg">Atul Bakery</h4>
                                <p class="text-sm text-gray-500">Food Manufacturer</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="item">
                    <div class="bg-white p-8 rounded-xl shadow-lg h-full">
                        <div class="flex items-center mb-6">
                            <div class="text-secondary text-5xl font-bold">"</div>
                            <div class="flex gap-1 text-yellow-400 ml-auto text-xl">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                        <p class="text-gray-600 mb-6 leading-relaxed text-lg line-clamp-3">VERTEX automatic machines
                            are very good. Best in class product and excellent after sales support.</p>
                        <div class="flex items-center pt-6 border-t border-gray-200">
                            <div
                                class="w-14 h-14 bg-gradient-to-br from-secondary to-secondary-light rounded-full flex items-center justify-center text-white font-bold mr-4 text-lg">
                                EF
                            </div>
                            <div>
                                <h4 class="font-bold text-primary text-lg">Euro Foods</h4>
                                <p class="text-sm text-gray-500">Food Processing Company</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="item">
                    <div class="bg-white p-8 rounded-xl shadow-lg h-full">
                        <div class="flex items-center mb-6">
                            <div class="text-secondary text-5xl font-bold">"</div>
                            <div class="flex gap-1 text-yellow-400 ml-auto text-xl">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                        <p class="text-gray-600 mb-6 leading-relaxed text-lg line-clamp-3">Very satisfied due to
                            excellent product quality and prompt after sales support. Well done VERTEX.</p>
                        <div class="flex items-center pt-6 border-t border-gray-200">
                            <div
                                class="w-14 h-14 bg-gradient-to-br from-primary to-primary-dark rounded-full flex items-center justify-center text-white font-bold mr-4 text-lg">
                                MP
                            </div>
                            <div>
                                <h4 class="font-bold text-primary text-lg">Mapro</h4>
                                <p class="text-sm text-gray-500">Food Products Manufacturer</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="item">
                    <div class="bg-white p-8 rounded-xl shadow-lg h-full">
                        <div class="flex items-center mb-6">
                            <div class="text-secondary text-5xl font-bold">"</div>
                            <div class="flex gap-1 text-yellow-400 ml-auto text-xl">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                        <p class="text-gray-600 mb-6 leading-relaxed text-lg line-clamp-3">Good project management and
                            well organized executives. You have given me a lot of information on kitchen equipment which
                            no one does so far.</p>
                        <div class="flex items-center pt-6 border-t border-gray-200">
                            <div
                                class="w-14 h-14 bg-gradient-to-br from-secondary to-secondary-light rounded-full flex items-center justify-center text-white font-bold mr-4 text-lg">
                                MG
                            </div>
                            <div>
                                <h4 class="font-bold text-primary text-lg">Miraj Group</h4>
                                <p class="text-sm text-gray-500">Hospitality Group</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    @if ($footer)
        <section
            class="section-padding bg-gradient-to-br from-primary via-primary-dark to-primary text-white relative overflow-hidden">
            <div class="absolute inset-0 opacity-10"></div>

            <div class="container mx-auto px-4 text-center relative z-10">
                {{-- Title --}}
                <h2 class="text-4xl md:text-5xl font-extrabold mb-6" data-aos="zoom-in">
                    {{ $footer->title ?? 'Ready to Transform Your Production?' }}
                </h2>
                
                {{-- Description --}}
                @if ($footer->description)
                    <p class="text-xl mb-10 text-gray-200" data-aos="fade-up" data-aos-delay="100" max-w-2xl mx-auto>
                        {{ $footer->description }}
                    </p>
                @endif

                {{-- Links --}}
                @if ($footer->links && count($footer->links) > 0)
                    <div class="flex flex-col sm:flex-row gap-4 justify-center" data-aos="fade-up" data-aos-delay="200">
                        @foreach ($footer->links as $link)
                            <a href="{{ $link['url'] ?? '#' }}"
                                class="{{ $link['class'] ?? 'bg-secondary text-white px-10 py-4 rounded-lg text-lg font-semibold hover:bg-secondary-light transition-all duration-300 shadow-xl hover:shadow-2xl transform hover:-translate-y-1 hover:scale-105 active:scale-95' }}">
                                {{ $link['title'] ?? 'Button' }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    @endif

    <!-- Client Logos Section -->
    <section class="section-padding bg-white border-t border-gray-100 overflow-hidden">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16" data-aos="fade-up">
                <span class="inline-block text-secondary font-semibold text-sm uppercase tracking-wider mb-4">Our
                    Clients</span>
                <h2 class="text-4xl md:text-5xl font-extrabold text-primary mb-6">A Legacy of Satisfied Clients</h2>
                <p class="text-gray-600 text-lg max-w-2xl mx-auto">Trusted by leading food manufacturers and industry
                    leaders worldwide</p>
            </div>

            <!-- Client Logos Grid -->
            <div
                class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-7 gap-4 md:gap-6 lg:gap-8 items-center justify-items-center">
                <!-- Client Logo 1 -->
                <div
                    class="group w-full h-28 md:h-32 flex items-center justify-center p-3 md:p-4 bg-gray-50 rounded-lg hover:bg-white hover:shadow-lg transition-all duration-300 border border-gray-100" data-aos="fade-up" data-aos-delay="50">
                    <img src="{{ asset('assets/images/c1.png') }}" alt="Client Logo 1"
                        class="max-w-full max-h-full object-contain grayscale group-hover:grayscale-0 transition-all duration-300 ease-linear opacity-70 group-hover:opacity-100 group-hover:scale-110">
                </div>

                <!-- Client Logo 2 -->
                <div
                    class="group w-full h-28 md:h-32 flex items-center justify-center p-3 md:p-4 bg-gray-50 rounded-lg hover:bg-white hover:shadow-lg transition-all duration-300 border border-gray-100" data-aos="fade-up" data-aos-delay="100">
                    <img src="{{ asset('assets/images/c2.png') }}" alt="Client Logo 2"
                        class="max-w-full max-h-full object-contain grayscale group-hover:grayscale-0 transition-all duration-300 ease-linear opacity-70 group-hover:opacity-100 group-hover:scale-110">
                </div>

                <!-- Client Logo 3 -->
                <div
                    class="group w-full h-28 md:h-32 flex items-center justify-center p-3 md:p-4 bg-gray-50 rounded-lg hover:bg-white hover:shadow-lg transition-all duration-300 border border-gray-100" data-aos="fade-up" data-aos-delay="150">
                    <img src="{{ asset('assets/images/c3.png') }}" alt="Client Logo 3"
                        class="max-w-full max-h-full object-contain grayscale group-hover:grayscale-0 transition-all duration-300 ease-linear opacity-70 group-hover:opacity-100 group-hover:scale-110">
                </div>

                <!-- Client Logo 4 -->
                <div
                    class="group w-full h-28 md:h-32 flex items-center justify-center p-3 md:p-4 bg-gray-50 rounded-lg hover:bg-white hover:shadow-lg transition-all duration-300 border border-gray-100" data-aos="fade-up" data-aos-delay="200">
                    <img src="{{ asset('assets/images/c4.png') }}" alt="Client Logo 4"
                        class="max-w-full max-h-full object-contain grayscale group-hover:grayscale-0 transition-all duration-300 ease-linear opacity-70 group-hover:opacity-100 group-hover:scale-110">
                </div>

                <!-- Client Logo 5 -->
                <div
                    class="group w-full h-28 md:h-32 flex items-center justify-center p-3 md:p-4 bg-gray-50 rounded-lg hover:bg-white hover:shadow-lg transition-all duration-300 border border-gray-100" data-aos="fade-up" data-aos-delay="250">
                    <img src="{{ asset('assets/images/c5.png') }}" alt="Client Logo 5"
                        class="max-w-full max-h-full object-contain grayscale group-hover:grayscale-0 transition-all duration-300 ease-linear opacity-70 group-hover:opacity-100 group-hover:scale-110">
                </div>

                <!-- Client Logo 6 -->
                <div
                    class="group w-full h-28 md:h-32 flex items-center justify-center p-3 md:p-4 bg-gray-50 rounded-lg hover:bg-white hover:shadow-lg transition-all duration-300 border border-gray-100" data-aos="fade-up" data-aos-delay="300">
                    <img src="{{ asset('assets/images/c6.png') }}" alt="Client Logo 6"
                        class="max-w-full max-h-full object-contain grayscale group-hover:grayscale-0 transition-all duration-300 ease-linear opacity-70 group-hover:opacity-100 group-hover:scale-110">
                </div>

                <!-- Client Logo 7 -->
                <div
                    class="group w-full h-28 md:h-32 flex items-center justify-center p-3 md:p-4 bg-gray-50 rounded-lg hover:bg-white hover:shadow-lg transition-all duration-300 border border-gray-100" data-aos="fade-up" data-aos-delay="350">
                    <img src="{{ asset('assets/images/c7.png') }}" alt="Client Logo 7"
                        class="max-w-full max-h-full object-contain grayscale group-hover:grayscale-0 transition-all duration-300 ease-linear opacity-70 group-hover:opacity-100 group-hover:scale-110">
                </div>
            </div>
        </div>
    </section>
</x-guest-layout>
