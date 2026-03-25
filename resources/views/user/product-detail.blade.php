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
                        <a href="{{ route('contact') }}" class="bg-white border-2 border-[#F67325] text-[#F67325] px-8 py-3.5 rounded-lg font-semibold hover:bg-[#F67325] hover:text-white transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 text-center">
                            <i class="fas fa-calendar-alt mr-2"></i> Request Demo
                        </a>
                        @if($product->price)
                            <button onclick="openPaymentModal()" class="bg-green-600 hover:bg-green-700 text-white px-8 py-3.5 rounded-lg font-semibold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 text-center">
                                <i class="fas fa-credit-card mr-2"></i> Pay Now
                            </button>
                        @endif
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

    <!-- Payment Modal -->
    <div id="paymentModal" class="fixed inset-0 bg-black/60 z-[9999] hidden items-center justify-center overflow-y-auto py-4 px-2">
        <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full mx-auto my-4 md:my-8 max-h-[95vh] overflow-y-auto">
            <!-- Header -->
            <div class="bg-gradient-to-r from-[#F67325] to-[#D65F14] text-white p-6 rounded-t-2xl">
                <div class="flex justify-between items-center">
                    <div>
                        <h3 class="text-2xl font-bold">Checkout</h3>
                        <p class="text-white/80 text-sm mt-1">Complete your order securely</p>
                    </div>
                    <button onclick="closePaymentModal()" class="text-white/80 hover:text-white text-2xl">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>

            <div class="p-6">
                <!-- Order Summary -->
                <div class="bg-gray-50 rounded-xl p-4 mb-6 border border-gray-200">
                    <h4 class="font-bold text-gray-800 mb-3 flex items-center">
                        <i class="fas fa-shopping-bag mr-2 text-[#F67325]"></i> Order Summary
                    </h4>
                    <div class="flex items-start gap-4">
                        @if($product->image)
                            <img src="{{ Storage::url($product->image) }}" alt="{{ $product->title }}"
                                 class="w-20 h-20 object-cover rounded-lg">
                        @else
                            <div class="w-20 h-20 bg-gray-200 rounded-lg flex items-center justify-center">
                                <i class="fas fa-image text-gray-400 text-2xl"></i>
                            </div>
                        @endif
                        <div class="flex-1">
                            <h5 class="font-semibold text-gray-800">{{ $product->title }}</h5>
                            <p class="text-sm text-gray-500 mt-1">{{ Str::limit($product->description, 80) }}</p>
                        </div>
                    </div>
                    <div class="border-t border-gray-200 mt-4 pt-4">
                        <div class="flex justify-between text-sm mb-2">
                            <span class="text-gray-600">Product Price</span>
                            <span class="text-gray-800">₹{{ number_format($product->price, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-sm mb-2">
                            <span class="text-gray-600">Delivery</span>
                            <span class="text-green-600 font-medium">FREE</span>
                        </div>
                        <div class="flex justify-between text-lg font-bold mt-3 pt-3 border-t border-gray-200">
                            <span class="text-gray-800">Total Amount</span>
                            <span class="text-[#F67325]">₹{{ number_format($product->price, 2) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Form -->
                <form id="paymentForm" onsubmit="return initiatePayment(event)">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    <!-- Contact Information -->
                    <div class="mb-6">
                        <h4 class="font-bold text-gray-800 mb-4 flex items-center">
                            <span class="w-6 h-6 bg-[#F67325] text-white rounded-full text-sm flex items-center justify-center mr-2">1</span>
                            Contact Information
                        </h4>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name <span class="text-red-500">*</span></label>
                                <input type="text" name="name" id="inputName" required minlength="2" maxlength="100"
                                       placeholder="Enter your full name"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F67325] focus:border-transparent transition-all">
                                <small class="text-red-500 error-msg hidden" id="errorName"></small>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Email Address <span class="text-red-500">*</span></label>
                                <input type="email" name="email" id="inputEmail" required placeholder="your@email.com"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F67325] focus:border-transparent transition-all">
                                <small class="text-red-500 error-msg hidden" id="errorEmail"></small>
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number <span class="text-red-500">*</span></label>
                                <div class="flex">
                                    <span class="inline-flex items-center px-4 py-3 bg-gray-100 border border-r-0 border-gray-300 rounded-l-lg text-gray-600">
                                        +91
                                    </span>
                                    <input type="tel" name="contact" id="inputContact" required minlength="10" maxlength="15"
                                           placeholder="Enter 10-digit mobile number"
                                           class="flex-1 px-4 py-3 border border-gray-300 rounded-r-lg focus:ring-2 focus:ring-[#F67325] focus:border-transparent transition-all">
                                </div>
                                <small class="text-red-500 error-msg hidden" id="errorContact"></small>
                            </div>
                        </div>
                    </div>

                    <!-- Delivery Address -->
                    <div class="mb-6">
                        <h4 class="font-bold text-gray-800 mb-4 flex items-center">
                            <span class="w-6 h-6 bg-[#F67325] text-white rounded-full text-sm flex items-center justify-center mr-2">2</span>
                            Delivery Address
                        </h4>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Complete Address <span class="text-red-500">*</span></label>
                            <textarea name="address" id="inputAddress" required minlength="10" maxlength="500" rows="3"
                                      placeholder="Enter your complete delivery address including landmark, city, and PIN code"
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F67325] focus:border-transparent transition-all resize-none"></textarea>
                            <div class="flex justify-between mt-1">
                                <small class="text-red-500 error-msg hidden" id="errorAddress"></small>
                                <small class="text-gray-500 text-xs"><span id="addressCount">0</span>/500</small>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Method -->
                    <div class="mb-6">
                        <h4 class="font-bold text-gray-800 mb-4 flex items-center">
                            <span class="w-6 h-6 bg-[#F67325] text-white rounded-full text-sm flex items-center justify-center mr-2">3</span>
                            Payment Method
                        </h4>

                        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                            <label class="payment-method-card selected cursor-pointer">
                                <input type="radio" name="payment_method" value="upi" checked>
                                <div class="payment-method-content">
                                    <i class="fas fa-mobile-alt text-2xl mb-2 text-[#F67325]"></i>
                                    <span class="font-medium">UPI</span>
                                    <small class="block text-xs text-gray-500 mt-1">GPay, PhonePe, Paytm</small>
                                </div>
                            </label>

                            <label class="payment-method-card cursor-pointer">
                                <input type="radio" name="payment_method" value="card">
                                <div class="payment-method-content">
                                    <i class="fas fa-credit-card text-2xl mb-2 text-gray-500"></i>
                                    <span class="font-medium">Credit/Debit Card</span>
                                    <small class="block text-xs text-gray-500 mt-1">Visa, Mastercard, RuPay</small>
                                </div>
                            </label>

                            <label class="payment-method-card cursor-pointer">
                                <input type="radio" name="payment_method" value="netbanking">
                                <div class="payment-method-content">
                                    <i class="fas fa-university text-2xl mb-2 text-gray-500"></i>
                                    <span class="font-medium">Net Banking</span>
                                    <small class="block text-xs text-gray-500 mt-1">All Major Banks</small>
                                </div>
                            </label>

                            <label class="payment-method-card cursor-pointer">
                                <input type="radio" name="payment_method" value="wallet">
                                <div class="payment-method-content">
                                    <i class="fas fa-wallet text-2xl mb-2 text-gray-500"></i>
                                    <span class="font-medium">Wallet</span>
                                    <small class="block text-xs text-gray-500 mt-1">Paytm, Mobikwik</small>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- UPI Details -->
                    <div id="upiDetails" class="mb-6 p-4 bg-blue-50 rounded-xl border border-blue-200">
                        <h5 class="font-bold text-blue-800 mb-3 flex items-center">
                            <i class="fas fa-mobile-alt mr-2"></i> Enter UPI Details
                        </h5>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">UPI ID <span class="text-red-500">*</span></label>
                            <div class="flex">
                                <input type="text" name="upi_id" id="inputUpiId" placeholder="yourname@upi"
                                       class="flex-1 px-4 py-3 border border-gray-300 rounded-l-lg focus:ring-2 focus:ring-[#F67325] focus:border-transparent">
                                <span class="inline-flex items-center px-4 py-3 bg-gray-100 border border-l-0 border-gray-300 rounded-r-lg text-gray-600">
                                    @upi
                                </span>
                            </div>
                            <small class="text-red-500 error-msg hidden" id="errorUpiId"></small>
                        </div>
                    </div>

                    <!-- Card Details -->
                    <div id="cardDetails" class="mb-6 p-4 bg-purple-50 rounded-xl border border-purple-200 hidden">
                        <h5 class="font-bold text-purple-800 mb-3 flex items-center">
                            <i class="fas fa-credit-card mr-2"></i> Enter Card Details
                        </h5>
                        <div class="mb-3">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Card Number <span class="text-red-500">*</span></label>
                            <input type="text" name="card_number" id="inputCardNumber" placeholder="1234 5678 9012 3456" maxlength="19"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F67325] focus:border-transparent">
                            <small class="text-red-500 error-msg hidden" id="errorCardNumber"></small>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Expiry Date <span class="text-red-500">*</span></label>
                                <input type="text" name="card_expiry" id="inputCardExpiry" placeholder="MM/YY" maxlength="5"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F67325] focus:border-transparent">
                                <small class="text-red-500 error-msg hidden" id="errorCardExpiry"></small>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">CVV <span class="text-red-500">*</span></label>
                                <input type="password" name="card_cvv" id="inputCardCvv" placeholder="123" maxlength="4"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F67325] focus:border-transparent">
                                <small class="text-red-500 error-msg hidden" id="errorCardCvv"></small>
                            </div>
                        </div>
                        <div class="mt-3">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Cardholder Name <span class="text-red-500">*</span></label>
                            <input type="text" name="card_name" id="inputCardName" placeholder="Name on card"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F67325] focus:border-transparent">
                            <small class="text-red-500 error-msg hidden" id="errorCardName"></small>
                        </div>
                    </div>

                    <!-- Net Banking Details -->
                    <div id="netbankingDetails" class="mb-6 p-4 bg-green-50 rounded-xl border border-green-200 hidden">
                        <h5 class="font-bold text-green-800 mb-3 flex items-center">
                            <i class="fas fa-university mr-2"></i> Select Bank
                        </h5>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Select Bank <span class="text-red-500">*</span></label>
                            <select name="bank_name" id="inputBankName"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#F67325] focus:border-transparent">
                                <option value="">-- Select Bank --</option>
                                <option value="sbi">State Bank of India</option>
                                <option value="hdfc">HDFC Bank</option>
                                <option value="icici">ICICI Bank</option>
                                <option value="axis">Axis Bank</option>
                                <option value="pnb">Punjab National Bank</option>
                                <option value="bob">Bank of Baroda</option>
                                <option value="yes">Yes Bank</option>
                                <option value="kotak">Kotak Bank</option>
                                <option value="idbi">IDBI Bank</option>
                                <option value="other">Other Banks</option>
                            </select>
                            <small class="text-red-500 error-msg hidden" id="errorBankName"></small>
                        </div>
                    </div>

                    <!-- Wallet Details -->
                    <div id="walletDetails" class="mb-6 p-4 bg-yellow-50 rounded-xl border border-yellow-200 hidden">
                        <h5 class="font-bold text-yellow-800 mb-3 flex items-center">
                            <i class="fas fa-wallet mr-2"></i> Select Wallet
                        </h5>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                            <label class="wallet-option cursor-pointer">
                                <input type="radio" name="wallet_type" value="paytm" class="hidden">
                                <div class="wallet-option-content">
                                    <img src="https://cdn-icons-png.flaticon.com/128/5968/5968133.png" alt="Paytm" class="w-10 h-10 mx-auto mb-1">
                                    <span class="text-xs font-medium">Paytm</span>
                                </div>
                            </label>
                            <label class="wallet-option cursor-pointer">
                                <input type="radio" name="wallet_type" value="phonepe" class="hidden">
                                <div class="wallet-option-content">
                                    <img src="https://cdn-icons-png.flaticon.com/128/6124/6124998.png" alt="PhonePe" class="w-10 h-10 mx-auto mb-1">
                                    <span class="text-xs font-medium">PhonePe</span>
                                </div>
                            </label>
                            <label class="wallet-option cursor-pointer">
                                <input type="radio" name="wallet_type" value="gpay" class="hidden">
                                <div class="wallet-option-content">
                                    <img src="https://cdn-icons-png.flaticon.com/128/6124/6124997.png" alt="Google Pay" class="w-10 h-10 mx-auto mb-1">
                                    <span class="text-xs font-medium">Google Pay</span>
                                </div>
                            </label>
                            <label class="wallet-option cursor-pointer">
                                <input type="radio" name="wallet_type" value="amazon" class="hidden">
                                <div class="wallet-option-content">
                                    <img src="https://cdn-icons-png.flaticon.com/128/5968/5968848.png" alt="Amazon Pay" class="w-10 h-10 mx-auto mb-1">
                                    <span class="text-xs font-medium">Amazon Pay</span>
                                </div>
                            </label>
                        </div>
                        <small class="text-red-500 error-msg hidden mt-2 block" id="errorWalletType"></small>
                    </div>

                    <!-- Terms -->
                    <div class="mb-6">
                        <label class="flex items-start cursor-pointer">
                            <input type="checkbox" name="terms" id="termsCheckbox" required
                                   class="w-5 h-5 mt-0.5 text-[#F67325] border-gray-300 rounded focus:ring-[#F67325]">
                            <span class="ml-3 text-sm text-gray-600">
                                I agree to the <a href="#" class="text-[#F67325] hover:underline">Terms & Conditions</a>
                                and <a href="#" class="text-[#F67325] hover:underline">Privacy Policy</a>
                            </span>
                        </label>
                    </div>

                    <!-- Error Messages -->
                    <div id="paymentErrors" class="hidden mb-4 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg">
                        <div class="flex items-center mb-2">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            <strong>Please fix the following errors:</strong>
                        </div>
                        <ul class="list-disc list-inside text-sm" id="errorList"></ul>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" id="payButton"
                            class="w-full bg-gradient-to-r from-[#F67325] to-[#D65F14] hover:from-[#D65F14] hover:to-[#F67325] text-white py-4 rounded-xl font-bold text-lg transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 flex items-center justify-center gap-3">
                        <i class="fas fa-lock"></i>
                        <span id="payButtonText">Pay ₹{{ number_format($product->price, 2) }}</span>
                    </button>
                </form>

                <!-- Security Badge -->
                <div class="flex items-center justify-center gap-2 mt-6 text-gray-500 text-sm">
                    <i class="fas fa-shield-alt text-green-500"></i>
                    <span>100% Secure Payment - Your data is encrypted</span>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openPaymentModal() {
            document.getElementById('paymentModal').classList.remove('hidden');
            document.getElementById('paymentModal').classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function closePaymentModal() {
            document.getElementById('paymentModal').classList.add('hidden');
            document.getElementById('paymentModal').classList.remove('flex');
            document.body.style.overflow = 'auto';
            resetForm();
        }

        function resetForm() {
            document.getElementById('paymentForm').reset();
            document.querySelectorAll('.error-msg').forEach(el => {
                el.textContent = '';
                el.classList.add('hidden');
            });
            document.querySelectorAll('.border-red-500').forEach(el => el.classList.remove('border-red-500'));
            document.getElementById('paymentErrors').classList.add('hidden');
            document.getElementById('payButton').disabled = false;
            document.getElementById('payButtonText').textContent = 'Pay ₹{{ number_format($product->price, 2) }}';
            
            // Reset payment method selection
            document.querySelectorAll('.payment-method-card').forEach(card => card.classList.remove('selected'));
            document.querySelector('.payment-method-card input[value="upi"]').closest('.payment-method-card').classList.add('selected');
            
            // Hide all payment details, show UPI by default
            document.getElementById('upiDetails').classList.remove('hidden');
            document.getElementById('cardDetails').classList.add('hidden');
            document.getElementById('netbankingDetails').classList.add('hidden');
            document.getElementById('walletDetails').classList.add('hidden');
            document.querySelectorAll('.wallet-option-content').forEach(el => el.classList.remove('selected-wallet'));
        }

        function validateForm() {
            let isValid = true;
            let errors = [];

            const name = document.getElementById('inputName');
            const email = document.getElementById('inputEmail');
            const contact = document.getElementById('inputContact');
            const address = document.getElementById('inputAddress');
            const terms = document.getElementById('termsCheckbox');

            document.querySelectorAll('.error-msg').forEach(el => {
                el.textContent = '';
                el.classList.add('hidden');
            });
            document.querySelectorAll('.border-red-500').forEach(el => el.classList.remove('border-red-500'));

            if (!name.value.trim() || name.value.trim().length < 2) {
                document.getElementById('errorName').textContent = 'Please enter a valid name (at least 2 characters)';
                document.getElementById('errorName').classList.remove('hidden');
                name.classList.add('border-red-500');
                errors.push('Please enter your full name');
                isValid = false;
            }

            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email.value)) {
                document.getElementById('errorEmail').textContent = 'Please enter a valid email address';
                document.getElementById('errorEmail').classList.remove('hidden');
                email.classList.add('border-red-500');
                errors.push('Please enter a valid email address');
                isValid = false;
            }

            const phoneRegex = /^[0-9]{10,15}$/;
            const cleanPhone = contact.value.replace(/[\s-]/g, '');
            if (!phoneRegex.test(cleanPhone)) {
                document.getElementById('errorContact').textContent = 'Please enter a valid 10-digit phone number';
                document.getElementById('errorContact').classList.remove('hidden');
                contact.classList.add('border-red-500');
                errors.push('Please enter a valid phone number');
                isValid = false;
            }

            if (!address.value.trim() || address.value.trim().length < 10) {
                document.getElementById('errorAddress').textContent = 'Please enter a complete address (at least 10 characters)';
                document.getElementById('errorAddress').classList.remove('hidden');
                address.classList.add('border-red-500');
                errors.push('Please enter your complete delivery address');
                isValid = false;
            }

            // Payment method specific validation
            const paymentMethod = document.querySelector('input[name="payment_method"]:checked')?.value;
            
            if (paymentMethod === 'upi') {
                const upiId = document.getElementById('inputUpiId');
                const upiRegex = /^[a-zA-Z0-9._-]+@[a-zA-Z]{2,}$/;
                if (!upiId.value.trim() || !upiRegex.test(upiId.value.trim())) {
                    document.getElementById('errorUpiId').textContent = 'Please enter a valid UPI ID (e.g., yourname@upi)';
                    document.getElementById('errorUpiId').classList.remove('hidden');
                    upiId.classList.add('border-red-500');
                    errors.push('Please enter a valid UPI ID');
                    isValid = false;
                }
            }
            
            if (paymentMethod === 'card') {
                const cardNumber = document.getElementById('inputCardNumber');
                const cardExpiry = document.getElementById('inputCardExpiry');
                const cardCvv = document.getElementById('inputCardCvv');
                const cardName = document.getElementById('inputCardName');
                
                const cleanCardNumber = cardNumber.value.replace(/\s/g, '');
                if (!cleanCardNumber || cleanCardNumber.length < 16) {
                    document.getElementById('errorCardNumber').textContent = 'Please enter a valid 16-digit card number';
                    document.getElementById('errorCardNumber').classList.remove('hidden');
                    cardNumber.classList.add('border-red-500');
                    errors.push('Please enter a valid card number');
                    isValid = false;
                }
                
                const expiryRegex = /^(0[1-9]|1[0-2])\/([0-9]{2})$/;
                if (!expiryRegex.test(cardExpiry.value)) {
                    document.getElementById('errorCardExpiry').textContent = 'Please enter valid expiry (MM/YY)';
                    document.getElementById('errorCardExpiry').classList.remove('hidden');
                    cardExpiry.classList.add('border-red-500');
                    errors.push('Please enter valid card expiry date');
                    isValid = false;
                }
                
                if (!cardCvv.value || cardCvv.value.length < 3) {
                    document.getElementById('errorCardCvv').textContent = 'Please enter valid CVV';
                    document.getElementById('errorCardCvv').classList.remove('hidden');
                    cardCvv.classList.add('border-red-500');
                    errors.push('Please enter valid CVV');
                    isValid = false;
                }
                
                if (!cardName.value.trim() || cardName.value.trim().length < 2) {
                    document.getElementById('errorCardName').textContent = 'Please enter cardholder name';
                    document.getElementById('errorCardName').classList.remove('hidden');
                    cardName.classList.add('border-red-500');
                    errors.push('Please enter cardholder name');
                    isValid = false;
                }
            }
            
            if (paymentMethod === 'netbanking') {
                const bankName = document.getElementById('inputBankName');
                if (!bankName.value) {
                    document.getElementById('errorBankName').textContent = 'Please select a bank';
                    document.getElementById('errorBankName').classList.remove('hidden');
                    bankName.classList.add('border-red-500');
                    errors.push('Please select a bank');
                    isValid = false;
                }
            }
            
            if (paymentMethod === 'wallet') {
                const walletChecked = document.querySelector('input[name="wallet_type"]:checked');
                if (!walletChecked) {
                    document.getElementById('errorWalletType').textContent = 'Please select a wallet';
                    document.getElementById('errorWalletType').classList.remove('hidden');
                    errors.push('Please select a wallet');
                    isValid = false;
                }
            }

            if (!terms.checked) {
                errors.push('Please accept the Terms & Conditions');
                isValid = false;
            }

            if (errors.length > 0) {
                const errorList = document.getElementById('errorList');
                errorList.innerHTML = errors.map(e => `<li>${e}</li>`).join('');
                document.getElementById('paymentErrors').classList.remove('hidden');
            }

            return isValid;
        }

        async function initiatePayment(e) {
            e.preventDefault();

            if (!validateForm()) {
                return false;
            }

            const form = document.getElementById('paymentForm');
            const formData = new FormData(form);
            const errorsDiv = document.getElementById('paymentErrors');
            const payButton = document.getElementById('payButton');
            const payButtonText = document.getElementById('payButtonText');

            errorsDiv.classList.add('hidden');
            payButton.disabled = true;
            payButtonText.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Processing...';

            try {
                const response = await fetch('{{ route("payment.create-order") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': formData.get('_token'),
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        product_id: formData.get('product_id'),
                        name: formData.get('name'),
                        email: formData.get('email'),
                        contact: formData.get('contact'),
                        address: formData.get('address'),
                        payment_method: formData.get('payment_method'),
                    }),
                });

                const data = await response.json();

                if (data.errors || !response.ok) {
                    let errorMessages = [];
                    if (data.errors) {
                        for (const [field, messages] of Object.entries(data.errors)) {
                            const errorEl = document.getElementById('error' + field.charAt(0).toUpperCase() + field.slice(1));
                            if (errorEl) {
                                errorEl.textContent = messages[0];
                                errorEl.classList.remove('hidden');
                            }
                            const inputEl = document.getElementById('input' + field.charAt(0).toUpperCase() + field.slice(1));
                            if (inputEl) {
                                inputEl.classList.add('border-red-500');
                            }
                            errorMessages.push(messages[0]);
                        }
                    }
                    if (!response.ok) {
                        errorMessages.push(data.error || 'Something went wrong');
                    }
                    const errorList = document.getElementById('errorList');
                    errorList.innerHTML = errorMessages.map(e => `<li>${e}</li>`).join('');
                    errorsDiv.classList.remove('hidden');
                    payButton.disabled = false;
                    payButtonText.innerHTML = 'Pay ₹{{ number_format($product->price, 2) }}';
                    return false;
                }

                if (data.demo_mode) {
                    closePaymentModal();
                    window.location.href = '{{ route("payment.success") }}';
                    return false;
                }

                const options = {
                    key: '{{ config("services.razorpay.key_id") }}',
                    amount: data.amount,
                    currency: data.currency,
                    name: 'VERTEX Enterprise',
                    description: '{{ $product->title }}',
                    order_id: data.order_id,
                    prefill: {
                        name: formData.get('name'),
                        email: formData.get('email'),
                        contact: formData.get('contact'),
                    },
                    theme: {
                        color: '#F67325',
                    },
                    handler: async function(response) {
                        await verifyPayment(response);
                    },
                    modal: {
                        ondismiss: function() {
                            payButton.disabled = false;
                            payButtonText.innerHTML = 'Pay ₹{{ number_format($product->price, 2) }}';
                        }
                    }
                };

                const rzp = new Razorpay(options);
                rzp.on('payment.failed', function() {
                    window.location.href = '{{ route("payment.failed") }}';
                });
                rzp.open();

            } catch (error) {
                const errorList = document.getElementById('errorList');
                errorList.innerHTML = '<li>Something went wrong. Please try again.</li>';
                errorsDiv.classList.remove('hidden');
                payButton.disabled = false;
                payButtonText.innerHTML = 'Pay ₹{{ number_format($product->price, 2) }}';
            }

            return false;
        }

        async function verifyPayment(response) {
            const formData = new FormData();
            formData.append('_token', '{{ csrf_token() }}');
            formData.append('razorpay_payment_id', response.razorpay_payment_id);
            formData.append('razorpay_order_id', response.razorpay_order_id);
            formData.append('razorpay_signature', response.razorpay_signature);

            try {
                const verifyResponse = await fetch('{{ route("payment.verify") }}', {
                    method: 'POST',
                    body: formData,
                });

                const verifyData = await verifyResponse.json();

                if (verifyData.success) {
                    window.location.href = '{{ route("payment.success") }}';
                } else {
                    window.location.href = '{{ route("payment.failed") }}';
                }
            } catch (error) {
                window.location.href = '{{ route("payment.failed") }}';
            }
        }

        document.getElementById('paymentModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closePaymentModal();
            }
        });

        // Payment method change handler
        document.querySelectorAll('.payment-method-card input').forEach(input => {
            input.addEventListener('change', function() {
                // Update selected state
                document.querySelectorAll('.payment-method-card').forEach(card => {
                    card.classList.remove('selected');
                    card.querySelector('i').classList.remove('text-[#F67325]');
                    card.querySelector('i').classList.add('text-gray-500');
                });
                this.closest('.payment-method-card').classList.add('selected');
                this.closest('.payment-method-card').querySelector('i').classList.remove('text-gray-500');
                this.closest('.payment-method-card').querySelector('i').classList.add('text-[#F67325]');
                
                // Show/hide payment method forms
                const method = this.value;
                document.getElementById('upiDetails').classList.add('hidden');
                document.getElementById('cardDetails').classList.add('hidden');
                document.getElementById('netbankingDetails').classList.add('hidden');
                document.getElementById('walletDetails').classList.add('hidden');
                
                if (method === 'upi') {
                    document.getElementById('upiDetails').classList.remove('hidden');
                } else if (method === 'card') {
                    document.getElementById('cardDetails').classList.remove('hidden');
                } else if (method === 'netbanking') {
                    document.getElementById('netbankingDetails').classList.remove('hidden');
                } else if (method === 'wallet') {
                    document.getElementById('walletDetails').classList.remove('hidden');
                }
            });
        });

        // Wallet option selection
        document.querySelectorAll('.wallet-option input').forEach(input => {
            input.addEventListener('change', function() {
                document.querySelectorAll('.wallet-option').forEach(opt => {
                    opt.querySelector('.wallet-option-content').classList.remove('selected-wallet');
                });
                this.closest('.wallet-option').querySelector('.wallet-option-content').classList.add('selected-wallet');
            });
        });

        // Card number formatting
        document.getElementById('inputCardNumber')?.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\s/g, '').replace(/\D/g, '');
            let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
            e.target.value = formattedValue.substring(0, 19);
        });

        // Card expiry formatting
        document.getElementById('inputCardExpiry')?.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length >= 2) {
                value = value.substring(0, 2) + '/' + value.substring(2, 4);
            }
            e.target.value = value;
        });

        // CVV - numbers only
        document.getElementById('inputCardCvv')?.addEventListener('input', function(e) {
            e.target.value = e.target.value.replace(/\D/g, '').substring(0, 4);
        });

        document.getElementById('inputAddress').addEventListener('input', function() {
            document.getElementById('addressCount').textContent = this.value.length;
        });
    </script>
    <style>
        #paymentModal::-webkit-scrollbar {
            width: 8px;
        }
        #paymentModal::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        #paymentModal::-webkit-scrollbar-thumb {
            background: #F67325;
            border-radius: 4px;
        }
        #paymentModal > div:first-child::-webkit-scrollbar {
            width: 8px;
        }
        #paymentModal > div:first-child::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        #paymentModal > div:first-child::-webkit-scrollbar-thumb {
            background: #F67325;
            border-radius: 4px;
        }
        .payment-method-card {
            cursor: pointer;
            display: block;
        }
        .payment-method-card input {
            display: none;
        }
        .payment-method-content {
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            padding: 15px;
            text-align: center;
            transition: all 0.3s ease;
            background: #f9fafb;
        }
        .payment-method-content i {
            font-size: 24px;
            color: #6b7280;
            margin-bottom: 5px;
        }
        .payment-method-content span {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #374151;
        }
        .payment-method-card.selected .payment-method-content {
            border-color: #F67325;
            background: #fff7ed;
        }
        .payment-method-card.selected .payment-method-content i {
            color: #F67325;
        }
        .payment-method-card:hover .payment-method-content {
            border-color: #F67325;
        }
        .border-red-500 {
            border-color: #ef4444 !important;
        }
        .wallet-option-content {
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            padding: 12px 8px;
            text-align: center;
            transition: all 0.3s ease;
            background: #f9fafb;
        }
        .wallet-option-content:hover {
            border-color: #F67325;
        }
        .wallet-option-content.selected-wallet {
            border-color: #F67325;
            background: #fff7ed;
        }
    </style>
</x-guest-layout>
