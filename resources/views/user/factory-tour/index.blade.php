<x-guest-layout>
    @php
        $companyIntroVideoId = 'dQw4w9WgXcQ';
        
        $teamPhotos = [
            'sambhav' => 'center 5%',
            'akshita' => 'center 10%',
            'isha' => 'center 8%',
            'sahaj' => 'center 12%',
            'harshita' => 'center 12%',
            'jonsi' => 'center 12%',
        ];
        
        $teamPhones = [
            'sambhav' => '8200567367',
            'akshita' => '7990598852',
            'isha' => '8320225858',
            'harshita' => '8799551330',
            'jonsi' => '9624344168',
            'sahaj' => '8128148645',
        ];
    @endphp

    <!-- Hero Section -->
    <section class="relative py-16 md:py-24 bg-gradient-to-br from-primary via-primary-dark to-primary overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'1\' fill-rule=\'evenodd\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/svg%3E');"></div>
        </div>
        
        <div class="absolute top-20 left-10 w-20 h-20 bg-secondary/20 rounded-full blur-xl animate-pulse"></div>
        <div class="absolute bottom-20 right-10 w-32 h-32 bg-secondary/20 rounded-full blur-xl animate-pulse"></div>

        <div class="container mx-auto px-4 relative z-10">
            <div class="text-center">
                <div class="inline-flex items-center gap-2 bg-secondary/20 text-secondary px-4 py-2 rounded-full text-sm font-semibold mb-4">
                    <i class="fas fa-industry animate-pulse"></i>
                    <span>Virtual Factory Tour</span>
                </div>
                
                <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-extrabold text-white mb-4 md:mb-6">
                    Experience Our <span class="text-secondary">Manufacturing</span>
                </h1>
                
                <p class="text-lg md:text-xl text-gray-200 max-w-3xl mx-auto mb-8">
                    Take an interactive tour of our state-of-the-art manufacturing facility
                </p>

                <button onclick="openTourModal()" class="group inline-flex items-center gap-3 bg-secondary hover:bg-orange-600 text-white px-8 md:px-12 py-4 md:py-5 rounded-2xl font-bold text-lg md:text-xl shadow-xl hover:shadow-2xl transform hover:-translate-y-1 transition-all duration-300">
                    <i class="fas fa-play text-xl group-hover:scale-110 transition-transform"></i>
                    Start Factory Tour
                </button>

                <div class="flex flex-wrap justify-center gap-4 mt-8">
                    <div class="flex items-center gap-2 bg-white/10 backdrop-blur-sm px-4 py-2 rounded-full">
                        <i class="fas fa-check-circle text-secondary"></i>
                        <span class="text-white text-sm font-medium">Verified Factory</span>
                    </div>
                    <div class="flex items-center gap-2 bg-white/10 backdrop-blur-sm px-4 py-2 rounded-full">
                        <i class="fas fa-certificate text-secondary"></i>
                        <span class="text-white text-sm font-medium">ISO 9001:2015</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="absolute bottom-0 left-0 right-0">
            <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0 120L60 110C120 100 240 80 360 70C480 60 600 60 720 65C840 70 960 80 1080 85C1200 90 1320 90 1380 90L1440 90V120H0Z" fill="white"/>
            </svg>
        </div>
    </section>

    <!-- Factory Stats -->
    <section class="section-padding bg-white">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="text-center p-6 bg-gradient-to-br from-gray-50 to-white rounded-2xl shadow-lg hover:shadow-xl transition-all hover-lift" data-aos="fade-up">
                    <div class="w-16 h-16 bg-primary/10 rounded-2xl flex items-center justify-center text-primary mx-auto mb-4">
                        <i class="fas fa-industry text-2xl"></i>
                    </div>
                    <p class="text-2xl md:text-3xl font-bold text-primary">10,000+</p>
                    <p class="text-sm text-gray-600 font-medium">Monthly Production</p>
                </div>
                <div class="text-center p-6 bg-gradient-to-br from-gray-50 to-white rounded-2xl shadow-lg hover:shadow-xl transition-all hover-lift" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-16 h-16 bg-secondary/10 rounded-2xl flex items-center justify-center text-secondary mx-auto mb-4">
                        <i class="fas fa-users text-2xl"></i>
                    </div>
                    <p class="text-2xl md:text-3xl font-bold text-primary">150+</p>
                    <p class="text-sm text-gray-600 font-medium">Skilled Workers</p>
                </div>
                <div class="text-center p-6 bg-gradient-to-br from-gray-50 to-white rounded-2xl shadow-lg hover:shadow-xl transition-all hover-lift" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-16 h-16 bg-primary/10 rounded-2xl flex items-center justify-center text-primary mx-auto mb-4">
                        <i class="fas fa-calendar-check text-2xl"></i>
                    </div>
                    <p class="text-2xl md:text-3xl font-bold text-primary">12+</p>
                    <p class="text-sm text-gray-600 font-medium">Years Experience</p>
                </div>
                <div class="text-center p-6 bg-gradient-to-br from-gray-50 to-white rounded-2xl shadow-lg hover:shadow-xl transition-all hover-lift" data-aos="fade-up" data-aos-delay="300">
                    <div class="w-16 h-16 bg-secondary/10 rounded-2xl flex items-center justify-center text-secondary mx-auto mb-4">
                        <i class="fas fa-globe text-2xl"></i>
                    </div>
                    <p class="text-2xl md:text-3xl font-bold text-primary">30+</p>
                    <p class="text-sm text-gray-600 font-medium">Countries Served</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Manufacturing Process -->
    <section class="section-padding bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <span class="inline-block text-secondary font-semibold text-sm uppercase tracking-wider mb-2">Our Process</span>
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-primary mb-4">Manufacturing Excellence</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 group" data-aos="fade-up">
                    <div class="relative h-56 overflow-hidden">
                        <img src="{{ asset('assets/images/Product (1).jpg') }}" alt="Raw Material" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-primary/80 to-transparent"></div>
                        <div class="absolute top-4 left-4 w-12 h-12 bg-secondary rounded-full flex items-center justify-center text-white font-bold text-xl">1</div>
                        <div class="absolute bottom-0 left-0 right-0 p-4">
                            <h3 class="text-white font-bold text-xl">Raw Material</h3>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 group" data-aos="fade-up" data-aos-delay="100">
                    <div class="relative h-56 overflow-hidden">
                        <img src="{{ asset('assets/images/Product (2).jpg') }}" alt="Cutting" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-primary/80 to-transparent"></div>
                        <div class="absolute top-4 left-4 w-12 h-12 bg-secondary rounded-full flex items-center justify-center text-white font-bold text-xl">2</div>
                        <div class="absolute bottom-0 left-0 right-0 p-4">
                            <h3 class="text-white font-bold text-xl">Precision Cutting</h3>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 group" data-aos="fade-up" data-aos-delay="200">
                    <div class="relative h-56 overflow-hidden">
                        <img src="{{ asset('assets/images/Product (3).jpg') }}" alt="Assembly" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-primary/80 to-transparent"></div>
                        <div class="absolute top-4 left-4 w-12 h-12 bg-secondary rounded-full flex items-center justify-center text-white font-bold text-xl">3</div>
                        <div class="absolute bottom-0 left-0 right-0 p-4">
                            <h3 class="text-white font-bold text-xl">Assembly</h3>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 group" data-aos="fade-up" data-aos-delay="300">
                    <div class="relative h-56 overflow-hidden">
                        <img src="{{ asset('assets/images/c1.png') }}" alt="Testing" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-primary/80 to-transparent"></div>
                        <div class="absolute top-4 left-4 w-12 h-12 bg-secondary rounded-full flex items-center justify-center text-white font-bold text-xl">4</div>
                        <div class="absolute bottom-0 left-0 right-0 p-4">
                            <h3 class="text-white font-bold text-xl">Quality Testing</h3>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 group" data-aos="fade-up" data-aos-delay="400">
                    <div class="relative h-56 overflow-hidden">
                        <img src="{{ asset('assets/images/c2.png') }}" alt="Packaging" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-primary/80 to-transparent"></div>
                        <div class="absolute top-4 left-4 w-12 h-12 bg-secondary rounded-full flex items-center justify-center text-white font-bold text-xl">5</div>
                        <div class="absolute bottom-0 left-0 right-0 p-4">
                            <h3 class="text-white font-bold text-xl">Packaging</h3>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 group" data-aos="fade-up" data-aos-delay="500">
                    <div class="relative h-56 overflow-hidden">
                        <img src="{{ asset('assets/images/c3.png') }}" alt="Shipping" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-primary/80 to-transparent"></div>
                        <div class="absolute top-4 left-4 w-12 h-12 bg-secondary rounded-full flex items-center justify-center text-white font-bold text-xl">6</div>
                        <div class="absolute bottom-0 left-0 right-0 p-4">
                            <h3 class="text-white font-bold text-xl">Shipping</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Certifications -->
    <section class="section-padding bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <span class="inline-block text-secondary font-semibold text-sm uppercase tracking-wider mb-2">Certifications</span>
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-primary mb-4">Quality Standards</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white p-8 rounded-2xl shadow-lg text-center border-2 border-gray-100" data-aos="fade-up">
                    <div class="w-20 h-20 bg-primary/10 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-certificate text-3xl text-primary"></i>
                    </div>
                    <h3 class="text-xl font-bold text-primary mb-2">ISO 9001:2015</h3>
                    <p class="text-gray-600">Quality Management System</p>
                </div>
                <div class="bg-white p-8 rounded-2xl shadow-lg text-center border-2 border-gray-100" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-20 h-20 bg-secondary/10 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-shield-alt text-3xl text-secondary"></i>
                    </div>
                    <h3 class="text-xl font-bold text-primary mb-2">FDA Approved</h3>
                    <p class="text-gray-600">Food Safety Certification</p>
                </div>
                <div class="bg-white p-8 rounded-2xl shadow-lg text-center border-2 border-gray-100" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-20 h-20 bg-primary/10 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-globe-americas text-3xl text-primary"></i>
                    </div>
                    <h3 class="text-xl font-bold text-primary mb-2">CE Certified</h3>
                    <p class="text-gray-600">European Standards</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="section-padding bg-gray-50">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-primary mb-4">Ready to Partner with Us?</h2>
            <p class="text-gray-600 text-lg max-w-2xl mx-auto mb-8">Contact us today for a personalized quote</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('contact') }}" class="bg-secondary hover:bg-orange-600 text-white px-8 py-4 rounded-xl font-bold text-lg transition shadow-lg">
                    <i class="fas fa-phone-alt mr-2"></i> Contact Us
                </a>
                <a href="{{ route('products') }}" class="bg-primary hover:bg-primary-dark text-white px-8 py-4 rounded-xl font-bold text-lg transition shadow-lg">
                    <i class="fas fa-box mr-2"></i> View Products
                </a>
            </div>
        </div>
    </section>

    <!-- Leadership / We Serve -->
    <section class="section-padding bg-gradient-to-br from-gray-50 via-white to-gray-50 relative overflow-hidden">
        <div class="absolute inset-0 opacity-5">
            <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'%23000000\' fill-opacity=\'1\' fill-rule=\'evenodd\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/svg%3E');"></div>
        </div>

        <div class="container mx-auto px-4 relative z-10">
            <div class="text-center mb-16" data-aos="fade-up">
                <div class="inline-flex items-center gap-2 bg-secondary/10 px-4 py-2 rounded-full mb-4">
                    <span class="w-2 h-2 bg-secondary rounded-full animate-pulse"></span>
                    <span class="text-secondary font-semibold text-sm uppercase tracking-wider">Our Leadership</span>
                </div>
                <h2 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-extrabold text-primary mb-4">We Serve</h2>
                <p class="text-gray-600 text-lg max-w-2xl mx-auto">Meet the team driving VERTEX Enterprise</p>
                <div class="w-24 h-1 bg-gradient-to-r from-secondary to-primary mx-auto mt-6"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @php
                $team = [
                    ['name' => 'Sambhav Italiya', 'role' => 'Founder & CEO', 'img' => 'sambhav-italiya.jpeg', 'key' => 'sambhav'],
                    ['name' => 'Akshita Sondagar', 'role' => 'Co-Founder & CTO', 'img' => 'doremon.jpg', 'key' => 'akshita'],
                    ['name' => 'Isha Sonani', 'role' => 'Managing Director', 'img' => 'isha.jpg', 'key' => 'isha'],
                    ['name' => 'Sahaj Thummar', 'role' => 'Chief Operating Officer', 'img' => 'sahaj.jpg', 'key' => 'sahaj'],
                    ['name' => 'Harshita Buddhdev', 'role' => 'Chief Financial Officer', 'img' => 'harshita.jpg', 'key' => 'harshita'],
                    ['name' => 'Jonsi Savani', 'role' => 'Chief Marketing Officer', 'img' => 'jonsi.jpg', 'key' => 'jonsi'],
                ];
                @endphp
                @foreach($team as $index => $member)
                <div class="group" data-aos="fade-up" data-aos-delay="{{ ($index + 1) * 100 }}">
                    <div class="relative bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500 border border-gray-100">
                        <div class="relative h-72 overflow-hidden">
                            <div class="absolute inset-0 bg-gradient-to-t from-primary/80 via-transparent to-transparent z-10"></div>
                            <img src="{{ asset('assets/images/'.$member['img']) }}" alt="{{ $member['name'] }}"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                                style="object-position: {{ $teamPhotos[$member['key']] }};">
                            <div class="absolute bottom-0 left-0 right-0 p-6 z-20">
                                <h3 class="text-2xl font-bold text-white">{{ $member['name'] }}</h3>
                                <p class="text-secondary-light font-semibold">{{ $member['role'] }}</p>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="flex gap-3">
                                <a href="tel:+91{{ $teamPhones[$member['key']] }}" class="flex-1 bg-primary/5 hover:bg-primary/10 text-primary text-center py-2 rounded-lg text-sm font-semibold">
                                    <i class="fas fa-phone-alt mr-1"></i> Call
                                </a>
                                <a href="https://wa.me/91{{ $teamPhones[$member['key']] }}" target="_blank" class="flex-1 bg-green-500 hover:bg-green-600 text-white text-center py-2 rounded-lg text-sm font-semibold">
                                    <i class="fab fa-whatsapp mr-1"></i> WhatsApp
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Stats -->
    <section class="section-padding bg-gradient-to-br from-primary via-primary-dark to-primary text-white">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div data-aos="zoom-in"><div class="text-3xl md:text-5xl font-extrabold mb-2">500+</div><div class="text-gray-200">Machines</div></div>
                <div data-aos="zoom-in" data-aos-delay="100"><div class="text-3xl md:text-5xl font-extrabold mb-2">250+</div><div class="text-gray-200">Clients</div></div>
                <div data-aos="zoom-in" data-aos-delay="200"><div class="text-3xl md:text-5xl font-extrabold mb-2">12+</div><div class="text-gray-200">Years</div></div>
                <div data-aos="zoom-in" data-aos-delay="300"><div class="text-3xl md:text-5xl font-extrabold mb-2">30+</div><div class="text-gray-200">Countries</div></div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    @if ($footer)
        <section class="section-padding bg-white">
            <div class="container mx-auto px-4 text-center">
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold text-primary mb-6">{{ $footer->title }}</h2>
                <p class="text-gray-600 mb-8 max-w-2xl mx-auto">{{ $footer->description }}</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    @foreach ($footer->links as $link)
                        <a href="{{ str_starts_with($link['url'], 'http') ? $link['url'] : route($link['url']) }}" class="{{ $link['class'] }}">{{ $link['title'] }}</a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Tour Modal -->
    <div id="tour-modal" class="fixed inset-0 z-50 hidden">
        <div class="fixed inset-0 bg-black/90" onclick="closeTourModal()"></div>
        <div class="fixed inset-4 md:inset-8 lg:inset-12 bg-gray-900 rounded-2xl overflow-hidden shadow-2xl flex flex-col">
            <div class="flex justify-between items-center p-4 border-b border-gray-700 bg-gradient-to-r from-primary to-primary-dark">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-secondary/20 rounded-xl flex items-center justify-center">
                        <i class="fas fa-factory text-secondary text-xl"></i>
                    </div>
                    <div>
                        <h2 class="text-lg md:text-xl font-bold text-white">Virtual Factory Tour</h2>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <button onclick="toggleAutoPlay()" id="autoplay-btn" class="p-2.5 bg-white/10 rounded-lg text-white hover:bg-white/20">
                        <i class="fas fa-play"></i>
                    </button>
                    <button onclick="toggleMute()" id="mute-btn" class="p-2.5 bg-white/10 rounded-lg text-white hover:bg-white/20">
                        <i class="fas fa-volume-up"></i>
                    </button>
                    <button onclick="closeTourModal()" class="p-2.5 bg-red-500 rounded-lg text-white hover:bg-red-600">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>

            <div class="px-4 pt-4">
                <div class="bg-gray-700 rounded-full h-2 mb-2">
                    <div id="progress-fill" class="bg-secondary h-2 rounded-full transition-all duration-500" style="width: 16.67%"></div>
                </div>
                <p class="text-sm text-gray-400" id="step-counter">Step 1 of 6</p>
            </div>

            <div class="flex-1 p-4 overflow-hidden">
                <div class="relative h-full bg-gray-800 rounded-xl overflow-hidden">
                    <div class="relative h-48 md:h-64 lg:h-80 bg-gray-700">
                        <img id="step-image" src="" alt="Factory Step" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-black/30"></div>
                        <div id="hotspots-container" class="absolute inset-0"></div>
                        <div class="absolute bottom-0 left-0 right-0 p-4 md:p-6">
                            <span class="inline-block bg-secondary text-white text-xs font-bold px-3 py-1 rounded-full mb-2" id="step-badge">Step 1</span>
                            <h3 id="step-title" class="text-xl md:text-2xl lg:text-3xl font-bold text-white"></h3>
                        </div>
                    </div>
                    <div class="p-4 md:p-6 bg-gray-800">
                        <p id="step-description" class="text-gray-300 text-sm md:text-base leading-relaxed"></p>
                        <p id="step-extra-info" class="text-gray-500 text-xs mt-3 italic border-l-2 border-secondary pl-3"></p>
                    </div>
                </div>
            </div>

            <div class="p-4 border-t border-gray-700 bg-gray-800">
                <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                    <div class="flex items-center gap-2">
                        <button onclick="speakCurrentStep()" class="p-2.5 bg-white/10 rounded-lg text-white hover:bg-white/20">
                            <i class="fas fa-volume-up"></i>
                        </button>
                        <button onclick="stopSpeech()" class="p-2.5 bg-white/10 rounded-lg text-white hover:bg-white/20">
                            <i class="fas fa-stop"></i>
                        </button>
                    </div>
                    <div class="flex items-center gap-3">
                        <button onclick="previousStep()" id="prev-btn" class="px-4 py-2.5 bg-white/10 text-white rounded-lg hover:bg-white/20 disabled:opacity-50">
                            <i class="fas fa-chevron-left mr-1"></i> Previous
                        </button>
                        <button onclick="nextStep()" id="next-btn" class="px-6 py-2.5 bg-secondary text-white rounded-lg hover:bg-orange-600 font-medium">
                            Next <i class="fas fa-chevron-right ml-1"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- End Screen -->
    <div id="end-screen" class="fixed inset-0 z-50 hidden">
        <div class="fixed inset-0 bg-black/90 flex items-center justify-center p-4">
            <div class="text-center">
                <div class="text-6xl md:text-8xl mb-6">🏭✨</div>
                <h2 class="text-3xl md:text-5xl font-extrabold text-white mb-4">Tour Complete!</h2>
                <p class="text-xl text-gray-300 mb-8">Thank you for viewing our facility</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('contact') }}" class="bg-secondary hover:bg-orange-600 text-white px-8 py-4 rounded-xl font-bold">
                        <i class="fas fa-shopping-cart mr-2"></i> Order Now
                    </a>
                    <button onclick="restartTour()" class="bg-white/10 hover:bg-white/20 text-white px-8 py-4 rounded-xl font-bold">
                        <i class="fas fa-redo mr-2"></i> Replay
                    </button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        const tourSteps = [
            { title: 'Raw Material', desc: 'Premium 304-grade stainless steel inspected for quality. All materials meet ISO 9001 standards.', extra: 'Certified suppliers', img: '{{ asset("assets/images/Product (1).jpg") }}' },
            { title: 'Precision Cutting', desc: 'CNC machines cut with 0.1mm accuracy. Laser-guided cutting ensures precision.', extra: '5000 RPM operation', img: '{{ asset("assets/images/Product (2).jpg") }}' },
            { title: 'Expert Assembly', desc: 'Skilled technicians assemble with calibrated tools. 20 quality checks during process.', extra: '10+ years experience', img: '{{ asset("assets/images/Product (3).jpg") }}' },
            { title: 'Quality Testing', desc: '50 test cycles ensure consistency. 48 hours continuous testing before approval.', extra: 'Stress testing', img: '{{ asset("assets/images/c1.png") }}' },
            { title: 'Packaging', desc: 'Export-grade packaging with moisture protection. Reinforced wooden crates.', extra: 'Safe transit', img: '{{ asset("assets/images/c2.png") }}' },
            { title: 'Shipping', desc: 'GPS tracked delivery across India. Real-time tracking available.', extra: 'Pan-India network', img: '{{ asset("assets/images/c3.png") }}' }
        ];

        let currentStep = 0;
        let autoPlay = false;
        let autoPlayInterval = null;
        let isMuted = false;
        let synth = window.speechSynthesis;

        function openTourModal() {
            document.getElementById('tour-modal').classList.remove('hidden');
            currentStep = 0;
            renderStep();
        }

        function closeTourModal() {
            document.getElementById('tour-modal').classList.add('hidden');
            document.getElementById('end-screen').classList.add('hidden');
            stopAutoPlay();
            stopSpeech();
        }

        function renderStep() {
            const step = tourSteps[currentStep];
            document.getElementById('step-image').src = step.img;
            document.getElementById('step-title').textContent = step.title;
            document.getElementById('step-description').textContent = step.desc;
            document.getElementById('step-extra-info').textContent = step.extra;
            document.getElementById('step-badge').textContent = 'Step ' + (currentStep + 1);
            document.getElementById('progress-fill').style.width = ((currentStep + 1) / tourSteps.length * 100) + '%';
            document.getElementById('step-counter').textContent = 'Step ' + (currentStep + 1) + ' of ' + tourSteps.length;
            document.getElementById('prev-btn').disabled = currentStep === 0;
            document.getElementById('next-btn').innerHTML = currentStep === tourSteps.length - 1 ? 'Finish <i class="fas fa-check ml-1"></i>' : 'Next <i class="fas fa-chevron-right ml-1"></i>';
        }

        function nextStep() {
            if (currentStep < tourSteps.length - 1) {
                currentStep++;
                renderStep();
                if (autoPlay) speakCurrentStep();
            } else {
                showEndScreen();
            }
        }

        function previousStep() {
            if (currentStep > 0) {
                currentStep--;
                renderStep();
            }
        }

        function showEndScreen() {
            document.getElementById('end-screen').classList.remove('hidden');
            stopAutoPlay();
        }

        function restartTour() {
            document.getElementById('end-screen').classList.add('hidden');
            currentStep = 0;
            renderStep();
        }

        function toggleAutoPlay() {
            autoPlay = !autoPlay;
            const btn = document.getElementById('autoplay-btn');
            if (autoPlay) {
                btn.classList.add('bg-secondary');
                btn.innerHTML = '<i class="fas fa-pause"></i>';
                autoPlayInterval = setInterval(() => currentStep < tourSteps.length - 1 ? nextStep() : showEndScreen(), 5000);
                speakCurrentStep();
            } else {
                btn.classList.remove('bg-secondary');
                btn.innerHTML = '<i class="fas fa-play"></i>';
                clearInterval(autoPlayInterval);
            }
        }

        function stopAutoPlay() {
            autoPlay = false;
            clearInterval(autoPlayInterval);
            document.getElementById('autoplay-btn').classList.remove('bg-secondary');
            document.getElementById('autoplay-btn').innerHTML = '<i class="fas fa-play"></i>';
        }

        function speakCurrentStep() {
            if (isMuted) return;
            stopSpeech();
            const utterance = new SpeechSynthesisUtterance(tourSteps[currentStep].desc);
            utterance.rate = 0.9;
            synth.speak(utterance);
        }

        function stopSpeech() {
            synth.cancel();
        }

        function toggleMute() {
            isMuted = !isMuted;
            const btn = document.getElementById('mute-btn');
            if (isMuted) {
                stopSpeech();
                btn.innerHTML = '<i class="fas fa-volume-mute"></i>';
                btn.classList.add('text-red-500');
            } else {
                btn.innerHTML = '<i class="fas fa-volume-up"></i>';
                btn.classList.remove('text-red-500');
            }
        }

        document.addEventListener('keydown', function(e) {
            if (!document.getElementById('tour-modal').classList.contains('hidden')) {
                if (e.key === 'ArrowRight') nextStep();
                if (e.key === 'ArrowLeft') previousStep();
                if (e.key === 'Escape') closeTourModal();
            }
        });
    </script>
    @endpush
</x-guest-layout>