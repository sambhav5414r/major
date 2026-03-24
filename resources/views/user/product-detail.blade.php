<x-guest-layout>
    <!-- Page Header -->
    <section class="bg-gradient-to-br from-primary via-primary-dark to-primary text-white py-12 md:py-20 relative overflow-hidden">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute inset-0" style="background-image: url('{{ Vite::asset('resources/assets/images/about-hero.png') }}'); background-size: cover; background-position: center;"></div>
        </div>
        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-3xl">
                <nav class="text-sm mb-6" aria-label="Breadcrumb">
                    <ol class="flex items-center space-x-2 text-gray-300">
                        <li><a href="index.html" class="hover:text-[#F67325] transition-colors">Home</a></li>
                        <li><span class="mx-2">/</span></li>
                        <li><a href="products.html" class="hover:text-[#F67325] transition-colors">Products</a></li>
                        <li><span class="mx-2">/</span></li>
                        <li class="text-white" id="product-name-breadcrumb">Product Details</li>
                    </ol>
                </nav>
                <span class="inline-block bg-secondary/20 text-secondary px-4 py-2 rounded-full text-sm font-semibold mb-2 md:mb-3">Product Details</span>
                <h1 id="product-title-header" class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl xl:text-6xl font-extrabold mb-3 md:mb-4 leading-tight">Product Details</h1>
                <p class="text-base sm:text-lg md:text-xl lg:text-2xl text-gray-200 font-light mt-2 md:mt-3">Explore our premium food machinery solutions</p>
            </div>
        </div>
    </section>
     <!-- Breadcrumb -->
    <section class="bg-white border-b border-gray-200 py-4">
        <div class="container mx-auto px-4">
            <nav class="text-sm">
                <ol class="flex items-center space-x-2">
                    <li><a href="{{ route('home') }}" class="text-gray-500 hover:text-secondary transition-colors">Home</a></li>
                    <li><i class="fas fa-chevron-right text-gray-400 text-xs mx-2"></i></li>
                    <li><a href="{{ route('products') }}" class="text-gray-500 hover:text-secondary transition-colors">Products</a></li>
                    <li><i class="fas fa-chevron-right text-gray-400 text-xs mx-2"></i></li>
                    <li class="text-primary font-semibold">
                        {{ $product['title'] }}
                    </li>
                </ol>
            </nav>
        </div>
    </section>

    <!-- Product Hero Section -->
    <section class="section-padding bg-white">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
                <!-- Product Image -->
                <div class="animate-on-scroll">
                    <div class="bg-gray-50 rounded-xl p-8 shadow-lg">
                        <img id="product-image"
                            src="{{ str_starts_with($product->image, 'products/') ? Storage::url($product->image) : Vite::asset('resources/assets/images/' . $product->image) }}"
                            alt="{{ $product->title }}"
                            class="w-full h-auto object-contain rounded-lg">
                    </div>
                </div>

                <!-- Product Info -->
                <div class="animate-on-scroll">
                    <h1 id="product-title"
                        class="text-4xl md:text-5xl font-extrabold text-primary mb-6 leading-tight">
                        {{ $product->title }}
                    </h1>
                    @if($product->price)
                    <div class="mb-8 p-4 bg-gradient-to-r from-green-50 to-emerald-50 border-l-4 border-green-500 rounded-lg shadow-md">
                        <div class="flex items-baseline justify-between">
                            <div>
                                <span class="text-sm font-semibold text-gray-600 uppercase tracking-wide">Starting Price</span>
                                <div class="text-4xl md:text-5xl font-black text-green-600 mt-1">₹{{ number_format($product->price, 0) }}</div>
                            </div>
                            <div class="text-right">
                                <span class="block text-2xl font-bold text-green-500">Inclusive</span>
                                <span class="text-xs text-gray-500">GST & Installation</span>
                            </div>
                        </div>
                    </div>
                    @endif
                    <p id="product-description" class="text-gray-600 text-lg mb-8 leading-relaxed">
                        With decades of expertise, VERTEX presents the world's finest Semi-Automatic Roti Making Machine. Crafted through meticulous research and innovative engineering, this compact yet powerful solution redefines efficiency with its advanced three-conveyor system and 360° roti baking technology. Designed for seamless operation, it features a precision-engineered motor and gearbox for optimal output and minimal maintenance, while superior-grade heating components ensure exceptional insulation and consistently flawless performance.
                    </p>

                    <!-- CTA Buttons -->
                    <div class="flex flex-col sm:flex-row gap-4 mb-8">
                        <a href="{{ route('contact') }}" class="bg-[#F67325] hover:bg-[#D65F14] text-white px-8 py-3.5 rounded-lg font-semibold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 text-center">
                            <i class="fas fa-phone mr-2"></i> Get Quote
                        </a>
                        <a href="#" class="bg-[#173152] hover:bg-[#192F51] text-white px-8 py-3.5 rounded-lg font-semibold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 text-center">
                            <i class="fas fa-download mr-2"></i> Download Brochure
                        </a>
                        <a href="{{ route('contact') }}" class="bg-white border-2 border-[#F67325] text-[#F67325] px-8 py-3.5 rounded-lg font-semibold hover:bg-[#F67325] hover:text-white transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 text-center">
                            <i class="fas fa-calendar-alt mr-2"></i> Request Demo
                        </a>
                    </div>

                    <!-- Quick Features -->
                    <div class="grid grid-cols-2 gap-4 mb-8">
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="text-3xl font-extrabold text-secondary mb-1" id="product-capacity">900</div>
                            <div class="text-gray-600 text-sm">Roti/Hour</div>
                        </div>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="text-3xl font-extrabold text-secondary mb-1">360°</div>
                            <div class="text-gray-600 text-sm">Baking Technology</div>
                        </div>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="text-3xl font-extrabold text-secondary mb-1">SS304</div>
                            <div class="text-gray-600 text-sm">Stainless Steel</div>
                        </div>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="text-3xl font-extrabold text-secondary mb-1">Auto</div>
                            <div class="text-gray-600 text-sm">Fully Automatic</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Product USPs Section -->
    <section class="section-padding bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12 animate-on-scroll">
                <span class="inline-block text-secondary font-semibold text-sm uppercase tracking-wider mb-4">Product Features</span>
                <h2 class="text-4xl md:text-5xl font-extrabold text-primary mb-6">Why Choose This Product?</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
                <!-- USP 1 -->
                <div class="bg-white p-8 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 animate-on-scroll">
                    <div class="w-16 h-16 bg-gradient-to-br from-secondary to-secondary-light rounded-xl flex items-center justify-center mb-6">
                        <i class="fas fa-fire text-3xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-primary mb-4">360° Uniform Roti Baking</h3>
                    <p class="text-gray-600 leading-relaxed">Unlike conventional machines that heat rotis from only two sides, VERTEX's revolutionary 360° baking technology ensures uniform heat distribution from all angles. This guarantees perfectly cooked rotis with enhanced texture, taste, and consistency.</p>
                </div>

                <!-- USP 2 -->
                <div class="bg-white p-8 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 animate-on-scroll">
                    <div class="w-16 h-16 bg-gradient-to-br from-primary to-primary-dark rounded-xl flex items-center justify-center mb-6">
                        <i class="fas fa-truck text-3xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-primary mb-4">Portable & Ideal for Hotels & Caterers</h3>
                    <p class="text-gray-600 leading-relaxed">Designed for hotels, restaurants, and caterers, this machine offers unparalleled mobility. Its lightweight, compact structure allows for easy transportation, even to remote locations, making it a perfect fit for businesses where space and flexibility are paramount.</p>
                </div>

                <!-- USP 3 -->
                <div class="bg-white p-8 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 animate-on-scroll">
                    <div class="w-16 h-16 bg-gradient-to-br from-secondary to-secondary-light rounded-xl flex items-center justify-center mb-6">
                        <i class="fas fa-tools text-3xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-primary mb-4">Low Maintenance</h3>
                    <p class="text-gray-600 leading-relaxed">Built for seamless operation, this machine features fewer moving parts, reducing noise, vibration, and maintenance efforts. With 50% fewer burners and electrical components than traditional models, it ensures long-lasting performance with minimal upkeep.</p>
                </div>
            </div>

            <!-- Additional Features Grid -->
            <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-lg text-center hover:shadow-lg transition-all duration-300 animate-on-scroll">
                    <div class="w-12 h-12 bg-primary/10 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-compress-arrows-alt text-2xl text-secondary"></i>
                    </div>
                    <h4 class="font-bold text-primary mb-2">Compact Design</h4>
                </div>
                <div class="bg-white p-6 rounded-lg text-center hover:shadow-lg transition-all duration-300 animate-on-scroll">
                    <div class="w-12 h-12 bg-primary/10 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-bolt text-2xl text-secondary"></i>
                    </div>
                    <h4 class="font-bold text-primary mb-2">Up to 50% Electricity Savings</h4>
                </div>
                <div class="bg-white p-6 rounded-lg text-center hover:shadow-lg transition-all duration-300 animate-on-scroll">
                    <div class="w-12 h-12 bg-primary/10 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-gas-pump text-2xl text-secondary"></i>
                    </div>
                    <h4 class="font-bold text-primary mb-2">Up to 50% Gas Efficiency</h4>
                </div>
            </div>
        </div>
    </section>

    <!-- Technical Specifications -->
    <section class="section-padding bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12 animate-on-scroll">
                <span class="inline-block text-secondary font-semibold text-sm uppercase tracking-wider mb-4">Specifications</span>
                <h2 class="text-4xl md:text-5xl font-extrabold text-primary mb-6">Technical Specifications</h2>
            </div>

            <div class="max-w-5xl mx-auto">
                <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-primary text-white">
                                <tr>
                                    <th class="px-6 py-4 text-left font-semibold">Specification</th>
                                    <th class="px-6 py-4 text-left font-semibold">Details</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-primary">Model No.</td>
                                    <td class="px-6 py-4 text-gray-600" id="spec-model">ARM900</td>
                                </tr>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-primary">Production Capacity</td>
                                    <td class="px-6 py-4 text-gray-600" id="spec-capacity">900 Roti/Hour</td>
                                </tr>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-primary">Roti Size</td>
                                    <td class="px-6 py-4 text-gray-600">Adjustable 2" to 7.5"</td>
                                </tr>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-primary">Roti Thickness</td>
                                    <td class="px-6 py-4 text-gray-600">Adjustable 1.2 to 3mm</td>
                                </tr>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-primary">Roti Weight</td>
                                    <td class="px-6 py-4 text-gray-600">Adjustable 15 to 60 Gms.</td>
                                </tr>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-primary">Pressing Technology</td>
                                    <td class="px-6 py-4 text-gray-600">Inclined</td>
                                </tr>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-primary">Hot Press</td>
                                    <td class="px-6 py-4 text-gray-600">Yes</td>
                                </tr>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-primary">Electric Supply</td>
                                    <td class="px-6 py-4 text-gray-600">230 Volt 1 Phase</td>
                                </tr>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-primary">Electric Load Required</td>
                                    <td class="px-6 py-4 text-gray-600">5 HP / 3.75 kW</td>
                                </tr>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-primary">Gas Connection</td>
                                    <td class="px-6 py-4 text-gray-600">LPG or PNG</td>
                                </tr>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-primary">Gas Consumption</td>
                                    <td class="px-6 py-4 text-gray-600">1.8 to 2 Kg. / Hr.</td>
                                </tr>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-primary">Gas Pressure Required</td>
                                    <td class="px-6 py-4 text-gray-600">7 psi.</td>
                                </tr>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-primary">All Contact Parts</td>
                                    <td class="px-6 py-4 text-gray-600">SS304 or Food Grade</td>
                                </tr>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-primary">All Guards</td>
                                    <td class="px-6 py-4 text-gray-600">SS304</td>
                                </tr>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-primary">Chassis & Panel</td>
                                    <td class="px-6 py-4 text-gray-600">MS</td>
                                </tr>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-primary">Motor</td>
                                    <td class="px-6 py-4 text-gray-600">Godrej / Crompton / Equivalent</td>
                                </tr>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-primary">Gear Box</td>
                                    <td class="px-6 py-4 text-gray-600">Elecon or HST</td>
                                </tr>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-primary">Machine Size</td>
                                    <td class="px-6 py-4 text-gray-600">5' 9" (L) x 2' 8" (W) x 4' 9" (H) Ft.</td>
                                </tr>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-primary">Machine Weight</td>
                                    <td class="px-6 py-4 text-gray-600">380 Kg.</td>
                                </tr>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-primary">Packing Size</td>
                                    <td class="px-6 py-4 text-gray-600">6' 2" (L) x 3' 2" (W) x 5' 2" (H) Ft.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Video Section (Optional) -->
    <section class="section-padding bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto animate-on-scroll">
                <div class="text-center mb-8">
                    <span class="inline-block text-secondary font-semibold text-sm uppercase tracking-wider mb-4">Watch It In Action</span>
                    <h2 class="text-3xl md:text-4xl font-extrabold text-primary mb-6">Product Demonstration</h2>
                </div>
                <div class="bg-white rounded-xl shadow-lg overflow-hidden p-4">
                    <div class="aspect-video bg-gray-900 rounded-lg flex items-center justify-center">
                        <div class="text-center text-white">
                            <i class="fas fa-play-circle text-6xl mb-4 opacity-50"></i>
                            <p class="text-lg">Video Coming Soon</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="section-padding bg-gradient-to-br from-primary via-primary-dark to-primary text-white">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-4xl md:text-5xl font-extrabold mb-6 animate-on-scroll">Ready to Transform Your Production?</h2>
            <p class="text-xl mb-10 text-gray-200 animate-on-scroll max-w-2xl mx-auto">Get in touch with us today for a customized solution tailored to your business needs</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center animate-on-scroll">
                <a href="{{ route('contact') }}" class="bg-secondary text-white px-10 py-4 rounded-lg text-lg font-semibold hover:bg-secondary-light transition-all duration-300 shadow-xl hover:shadow-2xl transform hover:-translate-y-1">Contact Us</a>
                <a href="{{ route('products') }}" class="bg-white/10 backdrop-blur-sm text-white border-2 border-white/30 px-10 py-4 rounded-lg text-lg font-semibold hover:bg-white/20 transition-all duration-300">View All Products</a>
            </div>
        </div>
    </section>
</x-guest-layout>
