<x-guest-layout>
    <!-- Page Header -->
    <section
        class="bg-gradient-to-br from-primary via-primary-dark to-primary text-white py-12 md:py-20 relative overflow-hidden">

        <!-- Background Image -->
        <div class="absolute inset-0 opacity-10">
            <div class="absolute inset-0"
                style="background-image: url('{{ $header->image ? Storage::url($header->image) : asset('resources/assets/images/about-hero.png') }}');
                    background-size: cover;
                    background-position: center;">
            </div>
        </div>

        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-3xl">

                {{-- Sub Title --}}
                @if ($header->sub_title)
                    <span
                        class="inline-block bg-secondary/20 text-secondary px-4 py-2 rounded-full text-sm font-semibold mb-2 md:mb-3">
                        {{ $header->sub_title }}
                    </span>
                @endif

                {{-- Title --}}
                <h1
                    class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl xl:text-6xl font-extrabold mb-3 md:mb-4 leading-tight">
                    {{ $header->title ?? 'About VERTEX Enterprise' }}
                </h1>

                {{-- Description --}}
                @if ($header->description)
                    <p class="text-base sm:text-lg md:text-xl lg:text-2xl text-gray-200 font-light mt-2 md:mt-3">
                        {{ $header->description }}
                    </p>
                @endif

            </div>
        </div>
    </section>

    <!-- Company Introduction Video Section -->
    <section class="section-padding bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-8 md:mb-12 animate-on-scroll">
                <span
                    class="inline-block text-secondary font-semibold text-sm uppercase tracking-wider mb-2 md:mb-3">Company
                    Introduction</span>
                <h2 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-extrabold text-primary mb-3 md:mb-4">What
                    is VERTEX
                    Enterprise?</h2>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 md:gap-12 lg:gap-16 items-stretch mb-12">
                <!-- Video Section with Multiple Images -->
                <div class="animate-on-scroll order-2 lg:order-1">
                    <div class="relative h-full min-h-[400px]">
                        <!-- Main Video Area -->
                        <div class="absolute inset-0 rounded-2xl overflow-hidden shadow-2xl bg-gray-900 group">
                            <div class="absolute inset-0 flex items-center justify-center z-20 cursor-pointer">
                                <div
                                    class="text-center text-white p-8 transform group-hover:scale-110 transition-transform duration-300">
                                    <div
                                        class="w-20 h-20 md:w-24 md:h-24 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-white/30 transition-colors">
                                        <i class="fas fa-play text-3xl md:text-4xl ml-1"></i>
                                    </div>
                                    <p class="text-lg md:text-xl font-semibold mb-2">Company Introduction Video</p>
                                    <p class="text-sm md:text-base text-gray-300">Watch our story and journey</p>
                                </div>
                            </div>
                            <img src="{{ Vite::asset('resources/assets/images/Product (1).jpg') }}"
                                alt="VERTEX Enterprise Manufacturing Facility"
                                class="w-full h-full object-cover opacity-60 group-hover:opacity-70 transition-opacity duration-300">
                            <div
                                class="absolute inset-0 bg-gradient-to-br from-primary/40 via-primary/20 to-transparent">
                            </div>
                        </div>
                        <!-- Decorative Small Images -->
                        <div
                            class="absolute -bottom-4 -right-4 w-32 h-32 md:w-40 md:h-40 rounded-xl overflow-hidden shadow-xl z-10 border-4 border-white group">
                            <img src="{{ Vite::asset('resources/assets/images/Product (2).jpg') }}" alt="VERTEX Quality"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        </div>
                        <div
                            class="absolute -top-4 -left-4 w-24 h-24 md:w-32 md:h-32 rounded-lg overflow-hidden shadow-xl z-10 border-4 border-white group">
                            <img src="{{ Vite::asset('resources/assets/images/Product (3).jpg') }}"
                                alt="VERTEX Innovation"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        </div>
                    </div>
                </div>
                <!-- Content -->
                <div class="animate-on-scroll order-1 lg:order-2 flex flex-col justify-center">
                    <h3 class="text-xl sm:text-2xl md:text-4xl font-extrabold text-primary mb-4">Leading Manufacturer of
                        Food
                        Processing Machinery</h3>
                    <p class="text-gray-600 text-lg leading-relaxed mb-4">
                        VERTEX Enterprise is one of the preeminent leading manufacturers of all types of food processing
                        machinery
                        for commercial purposes. The company started its enormous journey in 2012, with small resources
                        but a big
                        vision & mission.
                    </p>
                    <p class="text-gray-600 text-lg leading-relaxed mb-4">
                        It had in its conception the idea to be the market leader in the food processing machinery
                        business. VERTEX
                        Enterprise is the leading company in manufacturing, exporting, and supplying a wide range of
                        Food Processing
                        Machines.
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div
                            class="flex flex-col items-center bg-gradient-to-br from-gray-50 to-white px-4 py-4 rounded-xl shadow-md hover:shadow-lg transition-all duration-300 border border-gray-100">
                            <i class="fas fa-check-circle text-secondary text-2xl mb-2"></i>
                            <span class="text-gray-700 font-semibold text-sm text-center">ISO Certified</span>
                        </div>
                        <div
                            class="flex flex-col items-center bg-gradient-to-br from-gray-50 to-white px-4 py-4 rounded-xl shadow-md hover:shadow-lg transition-all duration-300 border border-gray-100">
                            <i class="fas fa-globe text-secondary text-2xl mb-2"></i>
                            <span class="text-gray-700 font-semibold text-sm text-center">Global Reach</span>
                        </div>
                        <div
                            class="flex flex-col items-center bg-gradient-to-br from-gray-50 to-white px-4 py-4 rounded-xl shadow-md hover:shadow-lg transition-all duration-300 border border-gray-100">
                            <i class="fas fa-award text-secondary text-2xl mb-2"></i>
                            <span class="text-gray-700 font-semibold text-sm text-center">Quality Assured</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How We Started Section -->
    <section class="section-padding bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 md:gap-12 lg:gap-16 items-start">
                <!-- Content -->
                <div class="animate-on-scroll lg:sticky lg:top-24">
                    <div class="space-y-6 md:space-y-8">
                        <div>
                            <span
                                class="inline-block text-secondary font-semibold text-sm md:text-base uppercase tracking-wider mb-3 md:mb-4">Our
                                Journey</span>
                            <h2
                                class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-extrabold text-primary mb-6 md:mb-8 leading-tight">
                                How We Started Our Journey
                            </h2>
                        </div>

                        <div class="space-y-5 md:space-y-6">
                            <p class="text-gray-700 text-base md:text-lg lg:text-xl leading-relaxed">
                                We started this enormous journey in the year 2012, with small resources but a big
                                vision. After all these
                                years of sheer dedication towards our work and providing top quality products, VERTEX
                                Enterprise is
                                acclaimed as a leading company in manufacturing, export, and supply of a wide range of
                                Food Processing
                                Machines.
                            </p>
                            <p class="text-gray-700 text-base md:text-lg lg:text-xl leading-relaxed">
                                Our wide range of machinery includes Roti Making Machines, Khakhra Making Machines,
                                Dough Processing
                                Equipment, and various Food Processing Machines that are extensively used in many Food
                                Industries across
                                India and internationally.
                            </p>
                        </div>

                        <div class="bg-white p-6 md:p-8 rounded-2xl shadow-xl border-l-4 border-secondary mt-6 md:mt-8">
                            <p class="text-gray-800 text-base md:text-lg lg:text-xl font-medium italic leading-relaxed">
                                "Our products are well known for being highly efficient, maintenance-free, portable, and
                                user-friendly.
                                Moreover, we are also engaged in providing customized products, as per the technical
                                specifications
                                provided by clients."
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Image Gallery -->
                <div class="animate-on-scroll">
                    <div class="grid grid-cols-2 gap-4 md:gap-6">
                        <!-- Left Column -->
                        <div class="space-y-4 md:space-y-6">
                            <div class="relative rounded-2xl overflow-hidden shadow-2xl group">
                                <div class="absolute top-4 left-4 z-10">
                                    <span class="text-gray-300 text-xs font-medium uppercase tracking-wide">Making
                                        Machine</span>
                                </div>
                                <img src="{{ Vite::asset('resources/assets/images/Product (2).jpg') }}"
                                    alt="VERTEX Manufacturing Journey"
                                    class="w-full h-full object-cover aspect-[3/4] md:aspect-[4/5] group-hover:scale-110 transition-transform duration-500">
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-primary/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                </div>
                            </div>
                            <div class="relative rounded-2xl overflow-hidden shadow-2xl group">
                                <div class="absolute top-4 left-4 z-10">
                                    <span class="text-gray-300 text-xs font-medium uppercase tracking-wide">Making
                                        Machine</span>
                                </div>
                                <img src="{{ Vite::asset('resources/assets/images/Product (3).jpg') }}"
                                    alt="VERTEX Production"
                                    class="w-full h-full object-cover aspect-square group-hover:scale-110 transition-transform duration-500">
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-secondary/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                </div>
                            </div>
                        </div>

                        <!-- Right Column -->
                        <div class="space-y-4 md:space-y-6 pt-8 md:pt-12">
                            <div class="relative rounded-2xl overflow-hidden shadow-2xl group">
                                <div class="absolute top-4 left-4 z-10">
                                    <span class="text-gray-300 text-xs font-medium uppercase tracking-wide">Khakhra &
                                        Bhakhri</span>
                                </div>
                                <img src="{{ Vite::asset('resources/assets/images/Product (1).jpg') }}"
                                    alt="VERTEX Innovation"
                                    class="w-full h-full object-cover aspect-square group-hover:scale-110 transition-transform duration-500">
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-primary/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                </div>
                            </div>
                            <div
                                class="relative rounded-2xl overflow-hidden shadow-2xl group bg-gradient-to-br from-secondary to-secondary-light p-6 md:p-8 lg:p-10 flex items-center justify-center min-h-[200px] md:min-h-[240px]">
                                <div class="text-center text-white">
                                    <div class="text-5xl md:text-6xl lg:text-7xl font-extrabold mb-2 md:mb-3">12+</div>
                                    <div class="text-lg md:text-xl lg:text-2xl font-semibold">Years of Excellence</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission & Vision -->
    <section class="section-padding bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12 animate-on-scroll">
                <span
                    class="inline-block text-secondary font-semibold text-sm uppercase tracking-wider mb-2 md:mb-3">Our
                    Commitment</span>
                <h2 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-extrabold text-primary mb-3 md:mb-4">
                    Mission &
                    Vision</h2>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 md:gap-12 lg:gap-16">
                <div
                    class="bg-gradient-to-br from-gray-50 to-white p-8 md:p-10 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 animate-on-scroll border-t-4 border-secondary relative overflow-hidden">
                    <div
                        class="absolute top-0 right-0 w-32 h-32 bg-secondary/10 rounded-full -translate-y-16 translate-x-16">
                    </div>
                    <div class="relative z-10">
                        <div
                            class="w-20 h-20 bg-gradient-to-br from-secondary to-secondary-light rounded-2xl flex items-center justify-center mb-6 shadow-lg">
                            <i class="fas fa-bullseye text-4xl text-white"></i>
                        </div>
                        <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-primary mb-6">Our Mission</h2>
                        <p class="text-gray-600 leading-relaxed text-lg mb-4">
                            To establish a new benchmark of quality and customer satisfaction in the world of commercial
                            kitchen
                            equipment.
                        </p>
                        <p class="text-gray-600 leading-relaxed text-lg">
                            We strive to provide high-quality products with higher satisfaction, making manufacturing
                            easy for our
                            clients through innovative solutions and reliable machinery.
                        </p>
                    </div>
                </div>
                <div
                    class="bg-gradient-to-br from-gray-50 to-white p-8 md:p-10 rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 animate-on-scroll border-t-4 border-primary relative overflow-hidden">
                    <div
                        class="absolute top-0 right-0 w-32 h-32 bg-primary/10 rounded-full -translate-y-16 translate-x-16">
                    </div>
                    <div class="relative z-10">
                        <div
                            class="w-20 h-20 bg-gradient-to-br from-primary to-primary-dark rounded-2xl flex items-center justify-center mb-6 shadow-lg">
                            <i class="fas fa-eye text-4xl text-white"></i>
                        </div>
                        <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-primary mb-6">Our Vision</h2>
                        <p class="text-gray-600 leading-relaxed text-lg mb-4">
                            We strive to achieve perfection in creating matchless manufacturing food processing machines
                            through
                            innovative and effective techniques.
                        </p>
                        <p class="text-gray-600 leading-relaxed text-lg">
                            Through our tireless endeavors and adherence to quality, we aspire to be a global leader in
                            food machinery
                            manufacturing, ensuring employee satisfaction and establishing ourselves as an ethically
                            clean
                            organization.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- What We Do Section -->
    <section class="section-padding bg-white">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 md:gap-12 lg:gap-16 items-stretch">
                <!-- Content -->
                <div class="animate-on-scroll flex flex-col justify-center">
                    <span
                        class="inline-block text-secondary font-semibold text-sm uppercase tracking-wider mb-2 md:mb-3">What
                        We
                        Do</span>
                    <h2 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-extrabold text-primary mb-6">
                        Excellence in Food
                        Machinery Manufacturing</h2>
                    <p class="text-gray-600 text-lg leading-relaxed mb-6">
                        VERTEX Enterprise is an establishment of over 12 years of excellence and commitment in the
                        national market
                        as well as international market. VERTEX has a modern and latest manufacturing technology and
                        machinery unit
                        in Gujarat, India.
                    </p>
                    <div class="space-y-4 mb-6">
                        <div
                            class="flex items-start bg-gray-50 p-4 rounded-xl hover:bg-white hover:shadow-md transition-all duration-300">
                            <div
                                class="w-12 h-12 bg-gradient-to-br from-secondary to-secondary-light rounded-lg flex items-center justify-center mr-4 flex-shrink-0 shadow-lg">
                                <i class="fas fa-industry text-white text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-primary text-lg mb-2">State-of-the-Art Manufacturing</h3>
                                <p class="text-gray-600">Modern manufacturing facility equipped with latest technology
                                    and machinery</p>
                            </div>
                        </div>
                        <div
                            class="flex items-start bg-gray-50 p-4 rounded-xl hover:bg-white hover:shadow-md transition-all duration-300">
                            <div
                                class="w-12 h-12 bg-gradient-to-br from-primary to-primary-dark rounded-lg flex items-center justify-center mr-4 flex-shrink-0 shadow-lg">
                                <i class="fas fa-globe-americas text-white text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-primary text-lg mb-2">Global Reach</h3>
                                <p class="text-gray-600">Serving customers across India and internationally with
                                    reliable solutions</p>
                            </div>
                        </div>
                        <div
                            class="flex items-start bg-gray-50 p-4 rounded-xl hover:bg-white hover:shadow-md transition-all duration-300">
                            <div
                                class="w-12 h-12 bg-gradient-to-br from-secondary to-secondary-light rounded-lg flex items-center justify-center mr-4 flex-shrink-0 shadow-lg">
                                <i class="fas fa-cogs text-white text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-primary text-lg mb-2">Customized Solutions</h3>
                                <p class="text-gray-600">Tailored machinery solutions to meet specific customer
                                    requirements</p>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Image Gallery -->
                <div class="animate-on-scroll">
                    <div class="relative h-full min-h-[500px]">
                        <!-- Main Large Image -->
                        <div
                            class="absolute top-0 right-0 w-3/4 h-3/4 rounded-2xl overflow-hidden shadow-2xl z-10 group">
                            <img src="{{ Vite::asset('resources/assets/images/Product (3).jpg') }}"
                                alt="VERTEX Manufacturing Facility"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-primary/70 via-primary/30 to-transparent flex items-end">
                                <div class="p-6 text-white">
                                    <h3 class="text-xl md:text-2xl font-bold mb-1">Modern Manufacturing Unit</h3>
                                    <p class="text-base opacity-90">Gujarat, India</p>
                                </div>
                            </div>
                        </div>
                        <!-- Smaller Overlapping Images -->
                        <div
                            class="absolute bottom-0 left-0 w-2/3 h-2/3 rounded-2xl overflow-hidden shadow-2xl z-0 group">
                            <img src="{{ Vite::asset('resources/assets/images/Product (1).jpg') }}"
                                alt="VERTEX Production Line"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-secondary/60 to-transparent"></div>
                        </div>
                        <!-- Small Decorative Image -->
                        <div
                            class="absolute top-1/2 right-0 w-1/3 h-1/3 rounded-xl overflow-hidden shadow-xl z-20 transform translate-y-1/2 group border-4 border-white">
                            <img src="{{ Vite::asset('resources/assets/images/Product (2).jpg') }}"
                                alt="VERTEX Quality"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Core Principles / Values -->
    <section class="section-padding bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12 animate-on-scroll">
                <span
                    class="inline-block text-secondary font-semibold text-sm uppercase tracking-wider mb-2 md:mb-3">Our
                    Foundation</span>
                <h2 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-extrabold text-primary mb-3 md:mb-4">The
                    Five Core
                    Principles</h2>
                <p class="text-gray-600 text-lg max-w-3xl mx-auto mt-2 md:mt-3">
                    "Energy, Integration, Taste" are the three core principles of VERTEX's service. VERTEX will become
                    not only a
                    food machinery manufacturer, but also a professional consulting company in the ethnic food
                    manufacturing
                    industry.
                </p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8 mb-12">
                <div
                    class="bg-gradient-to-br from-secondary/5 to-white p-6 md:p-8 rounded-2xl border-2 border-secondary/20 hover:border-secondary transition-all duration-300 animate-on-scroll group">
                    <div
                        class="w-16 h-16 bg-gradient-to-br from-secondary to-secondary-light rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 shadow-lg">
                        <i class="fas fa-bolt text-3xl text-white"></i>
                    </div>
                    <h3 class="text-xl md:text-2xl font-bold text-primary mb-4">Energy</h3>
                    <p class="text-gray-600 leading-relaxed">
                        We understand customer needs and market trends, and constantly develop new products and services
                        that
                        generate endless profit momentum.
                    </p>
                </div>
                <div
                    class="bg-gradient-to-br from-primary/5 to-white p-6 md:p-8 rounded-2xl border-2 border-primary/20 hover:border-primary transition-all duration-300 animate-on-scroll group">
                    <div
                        class="w-16 h-16 bg-gradient-to-br from-primary to-primary-dark rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 shadow-lg">
                        <i class="fas fa-puzzle-piece text-3xl text-white"></i>
                    </div>
                    <h3 class="text-xl md:text-2xl font-bold text-primary mb-4">Integration</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Leveraging our wealth of experience, we provide comprehensive integration of plants, production
                        lines, and
                        process planning to design quality and reliable production efficiency.
                    </p>
                </div>
                <div
                    class="bg-gradient-to-br from-secondary/5 to-white p-6 md:p-8 rounded-2xl border-2 border-secondary/20 hover:border-secondary transition-all duration-300 animate-on-scroll group">
                    <div
                        class="w-16 h-16 bg-gradient-to-br from-secondary to-secondary-light rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 shadow-lg">
                        <i class="fas fa-utensils text-3xl text-white"></i>
                    </div>
                    <h3 class="text-xl md:text-2xl font-bold text-primary mb-4">Taste</h3>
                    <p class="text-gray-600 leading-relaxed">
                        With the only ethnic recipe library in the industry, and supported by professional recipe
                        specialists, we
                        offer the most suitable recipe consulting services for machines.
                    </p>
                </div>
                <div
                    class="bg-gradient-to-br from-primary/5 to-white p-6 md:p-8 rounded-2xl border-2 border-primary/20 hover:border-primary transition-all duration-300 animate-on-scroll group">
                    <div
                        class="w-16 h-16 bg-gradient-to-br from-primary to-primary-dark rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 shadow-lg">
                        <i class="fas fa-lightbulb text-3xl text-white"></i>
                    </div>
                    <h3 class="text-xl md:text-2xl font-bold text-primary mb-4">Innovation</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Continuous improvement and innovation in our products and services to stay ahead in the food
                        machinery
                        industry.
                    </p>
                </div>
                <div
                    class="bg-gradient-to-br from-secondary/5 to-white p-6 md:p-8 rounded-2xl border-2 border-secondary/20 hover:border-secondary transition-all duration-300 animate-on-scroll group">
                    <div
                        class="w-16 h-16 bg-gradient-to-br from-secondary to-secondary-light rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 shadow-lg">
                        <i class="fas fa-handshake text-3xl text-white"></i>
                    </div>
                    <h3 class="text-xl md:text-2xl font-bold text-primary mb-4">Accountability</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Taking responsibility for our commitments and ensuring we deliver on our promises to clients
                        with
                        transparency and integrity.
                    </p>
                </div>
                <div
                    class="bg-gradient-to-br from-primary/5 to-white p-6 md:p-8 rounded-2xl border-2 border-primary/20 hover:border-primary transition-all duration-300 animate-on-scroll group">
                    <div
                        class="w-16 h-16 bg-gradient-to-br from-primary to-primary-dark rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 shadow-lg">
                        <i class="fas fa-heart text-3xl text-white"></i>
                    </div>
                    <h3 class="text-xl md:text-2xl font-bold text-primary mb-4">Passion</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Driven by passion for excellence, we implement our corporate ideals and pass on our substantial
                        market
                        experience to provide comprehensive solutions.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Providing Premium Solutions -->
    <section class="section-padding bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12 animate-on-scroll">
                <span
                    class="inline-block text-secondary font-semibold text-sm uppercase tracking-wider mb-2 md:mb-3">Our
                    Services</span>
                <h2 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-extrabold text-primary mb-3 md:mb-4">
                    Providing
                    Premium Food Production Solutions</h2>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 md:gap-12 lg:gap-16 items-stretch">
                <!-- Image Gallery with Modern Layout -->
                <div class="animate-on-scroll order-2 lg:order-1">
                    <div class="grid grid-cols-2 gap-4 h-full">
                        <!-- Large Featured Image -->
                        <div class="col-span-2 relative rounded-2xl overflow-hidden shadow-2xl group">
                            <img src="{{ Vite::asset('resources/assets/images/Product (1).jpg') }}"
                                alt="Premium Food Production Solutions"
                                class="w-full h-full object-cover aspect-[16/10] group-hover:scale-110 transition-transform duration-500">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-primary/80 via-primary/40 to-transparent flex items-end">
                                <div class="p-6 text-white">
                                    <h3 class="text-xl md:text-2xl font-bold mb-1">Turnkey Solutions</h3>
                                    <p class="text-base opacity-90">Complete Production Line Design</p>
                                </div>
                            </div>
                        </div>
                        <!-- Two Smaller Images -->
                        <div class="relative rounded-xl overflow-hidden shadow-xl group">
                            <img src="{{ Vite::asset('resources/assets/images/Product (2).jpg') }}"
                                alt="Production Line Planning"
                                class="w-full h-full object-cover aspect-square group-hover:scale-110 transition-transform duration-500">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-secondary/70 to-transparent flex items-end">
                                <div class="p-4 text-white">
                                    <p class="text-sm font-semibold">Production Planning</p>
                                </div>
                            </div>
                        </div>
                        <div class="relative rounded-xl overflow-hidden shadow-xl group">
                            <img src="{{ Vite::asset('resources/assets/images/Product (3).jpg') }}"
                                alt="Quality Assurance"
                                class="w-full h-full object-cover aspect-square group-hover:scale-110 transition-transform duration-500">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-primary/70 to-transparent flex items-end">
                                <div class="p-4 text-white">
                                    <p class="text-sm font-semibold">Quality Assurance</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Content -->
                <div class="animate-on-scroll order-1 lg:order-2 flex flex-col justify-center">
                    <div class="bg-white p-8 md:p-10 rounded-2xl shadow-xl h-full flex flex-col">
                        <p class="text-gray-600 text-lg leading-relaxed mb-6 flex-grow">
                            With VERTEX's promised mission and vision, global customers trust the solutions that we
                            provide which in
                            turn help customers achieve more goals. We continue to contribute actively in central
                            kitchens and food
                            manufacturing plants around the world.
                        </p>
                        <p class="text-gray-600 text-lg leading-relaxed mb-6 flex-grow">
                            Whether it's manual to automatic conversion, production line development, or productivity
                            and quality
                            improvement, we always implement our corporate ideals of "innovation, accountability, and
                            passion,"
                            passing on our substantial market experience and high-standard techniques, providing
                            comprehensive
                            solutions to our customers, and offering better business solutions and turnkey planning
                            anytime and
                            anywhere.
                        </p>
                        <div
                            class="bg-gradient-to-br from-secondary/10 to-secondary/5 p-6 rounded-xl border-l-4 border-secondary mt-auto">
                            <div class="flex items-start">
                                <i class="fas fa-lightbulb text-secondary text-2xl mr-4 flex-shrink-0 mt-1"></i>
                                <p class="text-gray-700 text-lg font-semibold">
                                    In addition, we offer turnkey designing services for plants and production lines,
                                    which comprise of a
                                    variety of services and equipment from raw material processing, production line
                                    planning, production
                                    process optimization, to new product research and development customization.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Production Process / Team -->
    <section class="section-padding bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16 animate-on-scroll">
                <span
                    class="inline-block text-secondary font-semibold text-sm uppercase tracking-wider mb-2 md:mb-3">Manufacturing
                    Process</span>
                <h2 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-extrabold text-primary mb-3 md:mb-4">From
                    Design to
                    Delivery</h2>
                <p class="text-gray-600 text-lg max-w-2xl mx-auto mt-2 md:mt-3">We ensure excellence at every step of
                    our
                    manufacturing process</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
                <div
                    class="text-center p-4 md:p-6 bg-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 animate-on-scroll group">
                    <div
                        class="w-20 h-20 bg-gradient-to-br from-secondary to-secondary-light text-white rounded-2xl flex items-center justify-center mx-auto mb-6 text-3xl font-extrabold shadow-lg group-hover:scale-110 transition-transform duration-300">
                        1</div>
                    <h3 class="text-xl font-bold text-primary mb-3">Design & R&D</h3>
                    <p class="text-gray-600">Innovative design and continuous research for better solutions</p>
                </div>
                <div
                    class="text-center p-4 md:p-6 bg-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 animate-on-scroll group">
                    <div
                        class="w-20 h-20 bg-gradient-to-br from-primary to-primary-dark text-white rounded-2xl flex items-center justify-center mx-auto mb-6 text-3xl font-extrabold shadow-lg group-hover:scale-110 transition-transform duration-300">
                        2</div>
                    <h3 class="text-xl font-bold text-primary mb-3">Manufacturing</h3>
                    <p class="text-gray-600">State-of-the-art manufacturing with quality materials</p>
                </div>
                <div
                    class="text-center p-4 md:p-6 bg-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 animate-on-scroll group">
                    <div
                        class="w-20 h-20 bg-gradient-to-br from-secondary to-secondary-light text-white rounded-2xl flex items-center justify-center mx-auto mb-6 text-3xl font-extrabold shadow-lg group-hover:scale-110 transition-transform duration-300">
                        3</div>
                    <h3 class="text-xl font-bold text-primary mb-3">Quality Testing</h3>
                    <p class="text-gray-600">Rigorous testing to ensure reliability and performance</p>
                </div>
                <div
                    class="text-center p-4 md:p-6 bg-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 animate-on-scroll group">
                    <div
                        class="w-20 h-20 bg-gradient-to-br from-primary to-primary-dark text-white rounded-2xl flex items-center justify-center mx-auto mb-6 text-3xl font-extrabold shadow-lg group-hover:scale-110 transition-transform duration-300">
                        4</div>
                    <h3 class="text-xl font-bold text-primary mb-3">Delivery & Support</h3>
                    <p class="text-gray-600">Timely delivery and comprehensive after-sales support</p>
                </div>
            </div>
        </div>
        </div>
    </section>

    <!-- Leadership -->
    <section class="section-padding bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12 animate-on-scroll">
                <span
                    class="inline-block text-secondary font-semibold text-sm uppercase tracking-wider mb-2 md:mb-3">Leadership</span>
                <h2 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-extrabold text-primary mb-3 md:mb-4">We
                    Serve</h2>
                <p class="text-gray-600 text-lg max-w-2xl mx-auto mt-2 md:mt-3">Experienced leadership committed to
                    excellence
                    and innovation</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 lg:gap-12">
                <!-- Founder/CEO -->
                <div
                    class="bg-white rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 animate-on-scroll overflow-hidden border border-gray-100">
                    <div class="bg-gradient-to-br from-primary via-primary-dark to-primary p-8 text-center">
                        <div
                            class="w-32 h-32 rounded-full overflow-hidden border-4 border-white shadow-2xl mx-auto mb-4">
                            <img src="https://i.pravatar.cc/300?img=12" alt="Vishal Kareliya"
                                class="w-full h-full object-cover">
                        </div>
                        <h3 class="text-2xl md:text-3xl font-extrabold text-white mb-2">Vishal Kareliya</h3>
                        <p class="text-gray-200 text-lg font-semibold">Founder & CEO</p>
                    </div>
                    <div class="p-6 md:p-8">
                        <p class="text-gray-600 leading-relaxed text-lg">
                            It was 2012 when a young entrepreneur set out on a mission to build a brand that made food
                            processing
                            simple, innovative and convenient. With a clear vision and dedication, the path led to
                            establishing VERTEX
                            Enterprise.
                        </p>
                        <p class="text-gray-600 leading-relaxed text-lg mt-4">
                            After many years of hard work, today the world witnesses the top-tier food machinery our
                            company has been
                            producing and supplying not just in India, but to other countries as well. We intend to
                            scale our
                            production even higher and add more value to the food industry.
                        </p>
                    </div>
                </div>
                <!-- Director/Team -->
                <div
                    class="bg-white rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 animate-on-scroll overflow-hidden border border-gray-100">
                    <div class="bg-gradient-to-br from-secondary to-secondary-light p-8 text-center">
                        <div
                            class="w-32 h-32 rounded-full overflow-hidden border-4 border-white shadow-2xl mx-auto mb-4">
                            <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=300&h=300&fit=crop"
                                alt="VERTEX Team" class="w-full h-full object-cover">
                        </div>
                        <h3 class="text-2xl md:text-3xl font-extrabold text-white mb-2">VERTEX Team</h3>
                        <p class="text-gray-100 text-lg font-semibold">Expert Engineers & Technicians</p>
                    </div>
                    <div class="p-6 md:p-8">
                        <p class="text-gray-600 leading-relaxed text-lg">
                            Our team brings energy and a fresh perspective into the manufacturing process. The vision is
                            to carry
                            forward the legacy with a growth-oriented and futuristic outlook.
                        </p>
                        <p class="text-gray-600 leading-relaxed text-lg mt-4">
                            The mission being making company's food machinery reach every corner of India, right from
                            metro cities to
                            remote villages, and keep expanding the foreign trade network as well. With firm planning
                            and strategies,
                            we are determined to make the company ascend to greater heights.
                        </p>
                    </div>
                </div>
                <!-- Quality & Innovation Team -->
                <div
                    class="bg-white rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-300 animate-on-scroll overflow-hidden border border-gray-100">
                    <div class="bg-gradient-to-br from-primary to-primary-dark p-8 text-center">
                        <div
                            class="w-32 h-32 rounded-full overflow-hidden border-4 border-white shadow-2xl mx-auto mb-4">
                            <img src="https://images.unsplash.com/photo-1551434678-e076c223a692?w=300&h=300&fit=crop"
                                alt="Quality Excellence Team" class="w-full h-full object-cover">
                        </div>
                        <h3 class="text-2xl md:text-3xl font-extrabold text-white mb-2">Quality Excellence</h3>
                        <p class="text-gray-200 text-lg font-semibold">R&D & Quality Assurance</p>
                    </div>
                    <div class="p-6 md:p-8">
                        <p class="text-gray-600 leading-relaxed text-lg">
                            Our dedicated Research & Development team continuously works on innovating and improving our
                            machinery to
                            meet the evolving needs of the food industry. We invest heavily in quality assurance to
                            ensure every
                            machine meets the highest standards.
                        </p>
                        <p class="text-gray-600 leading-relaxed text-lg mt-4">
                            Through rigorous testing, quality control measures, and customer feedback integration, we
                            ensure that
                            every product leaving our facility is reliable, efficient, and built to last. Our commitment
                            to quality
                            has earned us the trust of customers worldwide.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section
        class="section-padding bg-gradient-to-br from-primary via-primary-dark to-primary text-white relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute inset-0"
                style="background-image: url('{{ Vite::asset('resources/assets/images/about-state-bg.png') }}'); background-size: cover; background-position: center;">
            </div>
        </div>
        <div class="container mx-auto px-4 relative z-10">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div class="animate-on-scroll p-6 bg-white/10 backdrop-blur-sm rounded-xl">
                    <div class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-extrabold mb-3">500+</div>
                    <div class="text-gray-200 font-medium">Machines Installed</div>
                </div>
                <div class="animate-on-scroll p-6 bg-white/10 backdrop-blur-sm rounded-xl">
                    <div class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-extrabold mb-3">250+</div>
                    <div class="text-gray-200 font-medium">Satisfied Clients</div>
                </div>
                <div class="animate-on-scroll p-6 bg-white/10 backdrop-blur-sm rounded-xl">
                    <div class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-extrabold mb-3">12+</div>
                    <div class="text-gray-200 font-medium">Years Experience</div>
                </div>
                <div class="animate-on-scroll p-6 bg-white/10 backdrop-blur-sm rounded-xl">
                    <div class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-extrabold mb-3">100%</div>
                    <div class="text-gray-200 font-medium">Quality Assured</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    @if ($footer)
        <section class="section-padding bg-white">
            <div class="container mx-auto px-4 text-center">

                {{-- Title --}}
                <h2 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-extrabold text-primary mb-6">
                    {{ $footer->title }}
                </h2>

                {{-- Description --}}
                <p class="text-base sm:text-lg md:text-xl text-gray-600 mb-6 md:mb-8 max-w-2xl mx-auto">
                    {{ $footer->description }}
                </p>

                {{-- Links --}}
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    @foreach ($footer->links as $index => $link)
                        <a href="{{ str_starts_with($link['url'], 'http') || str_starts_with($link['url'], 'tel:') ? $link['url'] : route($link['url']) }}" class="{{ $link['class'] }}">
                            {{ $link['title'] }}
                        </a>
                    @endforeach
                </div>

            </div>
        </section>
    @endif
</x-guest-layout>
